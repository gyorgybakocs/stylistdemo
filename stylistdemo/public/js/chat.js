function handleClearChatClick() {
    fetch('/chat/clear', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (response.ok) {
                clearChatUI();
            } else {
                console.error('Failed to clear chat history on server');
            }
        })
        .catch(error => {
            console.error('Error clearing chat history:', error);
        });
}

function clearChatUI() {
    const chatOutputArea = document.getElementById('chat-output-area');
    if (chatOutputArea) {
        const messagesToRemove = chatOutputArea.querySelectorAll('.chat-message');

        let messageRemoved = false;
        messagesToRemove.forEach(messageElement => {
            messageElement.remove();
            messageRemoved = true;
        });

        const placeholder = chatOutputArea.querySelector('p.text-muted.small.text-center');
        if (!placeholder && messageRemoved) {
            const p = document.createElement('p');
            p.className = 'text-muted small text-center mt-3';
            p.textContent = 'Conversation will appear here...';
            chatOutputArea.appendChild(p);
        }
    }
}

async function getAllUserChats() {
    console.log('getAllUserChats called - Fetching conversation list...');
    const dropdownList = document.getElementById('conversation-list-dropdown');
    if (!dropdownList) {
        console.error('Dropdown list element (#conversation-list-dropdown) not found.');
        return;
    }

    dropdownList.innerHTML = '<li><span class="dropdown-item text-muted"><div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Loading...</span></li>';

    try {
        const response = await fetch('/chat/conversations', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });

        if (!response.ok) {
            console.error('Failed to fetch conversations:', response.status, response.statusText);
            let errorMsg = 'Error loading conversations.';
            try { const errorData = await response.json(); errorMsg = errorData.error || errorMsg; } catch(e) {}
            dropdownList.innerHTML = `<li><span class="dropdown-item text-danger">${escapeHtml(errorMsg)}</span></li>`;
            return;
        }

        const conversations = await response.json();

        dropdownList.innerHTML = '';

        if (conversations && conversations.length > 0) {
            console.log(`Found ${conversations.length} conversations.`);
            conversations.forEach(conversation => {
                const listItem = document.createElement('li');
                const link = document.createElement('a');
                link.href = '#';
                link.classList.add('dropdown-item');
                link.textContent = conversation.display_title || `Chat (${conversation.uuid.substring(0, 8)})`;
                link.dataset.conversationUuid = conversation.uuid;

                link.onclick = function(event) {
                    event.preventDefault();
                    loadSelectedConversation(this.dataset.conversationUuid);
                    const dropdownBtn = document.getElementById('load-chat-btn');
                    const dropdownInstance = bootstrap.Dropdown.getInstance(dropdownBtn);
                    if (dropdownInstance) { dropdownInstance.hide(); }
                };

                listItem.appendChild(link);
                dropdownList.appendChild(listItem);
            });
        } else {
            console.log('No conversations found.');
            dropdownList.innerHTML = '<li><span class="dropdown-item text-muted">No saved conversations found.</span></li>';
        }

    } catch (error) {
        console.error('Error fetching or processing conversations:', error);
        dropdownList.innerHTML = '<li><span class="dropdown-item text-danger">Error loading list.</span></li>';
    }
}

async function loadSelectedConversation(conversationUuid) {
    console.log(`Load conversation requested for UUID: ${conversationUuid}`);

    const chatOutputArea = document.getElementById('chat-output-area');
    const spinner = document.getElementById('chat-loading-spinner');

    if (!chatOutputArea) {
        console.error('Chat output area (#chat-output-area) not found!');
        return;
    }
    if (!conversationUuid) {
        console.error('No conversation UUID provided to loadSelectedConversation.');
        return;
    }

    clearChatUI();

    if (spinner) spinner.style.display = 'block';

    try {
        const response = await fetch(`/chat/conversations/${conversationUuid}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });

        if (spinner) spinner.style.display = 'none';

        if (!response.ok) {
            console.error('Failed to load conversation details:', response.status, response.statusText);
            let errorMsg = 'Error loading conversation.';
            try {
                const errorData = await response.json();
                errorMsg = errorData.error || errorData.message || errorMsg;
            } catch(e) {
                console.warn("Could not parse error response from backend.");
            }
            if (typeof appendMessageToChat === 'function') {
                appendMessageToChat(errorMsg, 'System', 'error');
            } else {
                chatOutputArea.innerHTML += `<p class="text-danger">${escapeHtml(errorMsg)}</p>`;
            }
            return;
        }

        const messages = await response.json();

        if (messages && Array.isArray(messages) && messages.length > 0) {
            console.log(`Loading ${messages.length} messages into chat area.`);
            messages.forEach(message => {
                if (typeof appendMessageToChat === 'function') {
                    appendMessageToChat(
                        message.text || '',
                        message.personaName || (message.role === 'user' ? 'You' : 'Assistant'),
                        message.role || 'assistant'
                    );
                } else {
                    console.error('appendMessageToChat function is not defined!');
                    const p = document.createElement('p');
                    p.textContent = `[${message.role || 'msg'}] ${message.text || ''}`;
                    chatOutputArea.appendChild(p);
                }
            });
            chatOutputArea.scrollTop = chatOutputArea.scrollHeight;
            console.log('Conversation loaded successfully.');

        } else if (messages && messages.length === 0) {
            console.log('Conversation loaded but contained no messages.');
            if (typeof appendMessageToChat === 'function') {
                appendMessageToChat('This conversation is empty.', 'System', 'info');
            } else {
                chatOutputArea.innerHTML += `<p class="text-muted">Empty conversation.</p>`;
            }
        } else {
            console.warn('Received empty or invalid message list for conversation.');
            if (typeof appendMessageToChat === 'function') {
                appendMessageToChat('Could not load messages for this conversation.', 'System', 'error');
            } else {
                chatOutputArea.innerHTML += `<p class="text-danger">Could not load messages.</p>`;
            }
        }

    } catch (error) {
        console.error('Error loading selected conversation:', error);
        if (spinner) spinner.style.display = 'none';
        if (typeof appendMessageToChat === 'function') {
            appendMessageToChat(`Error loading conversation: ${error.message}`, 'System', 'error');
        } else {
            chatOutputArea.innerHTML += `<p class="text-danger">Error loading conversation: ${escapeHtml(error.message)}</p>`;
        }
    }
}

function escapeHtml(unsafe) {
    if (typeof unsafe !== 'string') return '';
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
