async function handleSendMessageClickAsync() {
    if (window.streamControl && window.streamControl.isActive()) {
        console.log('Async process already active, ignoring click');
        return;
    }

    const chatTextarea = document.getElementById('chat-textarea');
    if (!chatTextarea) {
        console.error('Chat textarea (#chat-textarea) not found');
        return;
    }
    const messageText = chatTextarea.value.trim();
    if (messageText === '') {
        return;
    }

    window.streamControl?.startStream();

    const userName = 'You';
    appendMessageToChat(messageText, userName, 'user');

    const originalHeight = chatTextarea.style.height || '38px';
    chatTextarea.value = '';
    chatTextarea.style.height = originalHeight;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const url = '/chat/async-message';

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ question: messageText })
        });

        if (!response.ok || response.status !== 202) {
            let errorMessage = `Server error (${response.status})`;
            try {
                const errorData = await response.json();
                errorMessage = errorData?.error || errorData?.message || errorMessage;
            } catch (e) {}
            console.error('Failed to start async message:', errorMessage);
            appendMessageToChat(errorMessage, 'System', 'error');
            window.streamControl?.endStream();
            return;
        }

        const data = await response.json();
        const messageId = data.message_id;
        const channelIdentifier = data.channel_identifier;

        if (!messageId) {
            console.error('No message_id received from server.');
            appendMessageToChat('Error: Did not receive a message identifier from the server.', 'System', 'error');
            window.streamControl?.endStream();
            return;
        }

        console.log('Async request sent. Message ID:', messageId);

        const responseElementId = `response-${messageId}`;
        let initialPersonaName = 'Assistant';
        let placeholderContent = '<span class="placeholder col-8"></span>';

        const aiBubbleContentElement = appendMessageToChat(placeholderContent, initialPersonaName, 'assistant', responseElementId);

        if (aiBubbleContentElement) {
            aiBubbleContentElement.closest('.chat-message')?.classList.add('pending-response'); // Adjunk hozzá egyedi class-t
        }

        ensureWebSocketConnectionAndListen(channelIdentifier);
    } catch (error) {
        console.error('Network or other error sending async message:', error);
        appendMessageToChat(`Network error: ${error.message}`, 'System', 'error');
        window.streamControl?.endStream();
    }
}

function ensureWebSocketConnectionAndListen(channelIdentifier) {
    if (window.webSocketManager && typeof window.webSocketManager.connect === 'function') {
        console.log('[ensureWebSocketConnectionAndListen] Calling webSocketManager.connect().');
        window.webSocketManager.connect(channelIdentifier);
    } else {
        console.error('WebSocket Manager (websocket.js) not loaded or initialized correctly!');
        window.streamControl?.endStream();
        appendMessageToChat('Error initializing real-time component.', 'System', 'error');
    }
}

const messageBuffers = {};

window.handleChatMessageUpdateInternal = function(payload) {
    console.log('[UI Update] Received payload:', JSON.stringify(payload, null, 2));
    if (payload) {
        console.log(`[UI Update] Payload type: '${payload.type}', typeof: ${typeof payload.type}`);
    }

    if (!payload || !payload.messageId || typeof payload.type !== 'string') {
        console.warn('[UI Update] Received invalid payload structure...', payload);
        if (payload && (payload.type === 'end' || payload.type === 'error')) {
            window.streamControl?.endStream();
        }
        return;
    }

    const messageId = payload.messageId;
    const payloadType = payload.type.trim();
    const responseElementId = `response-${messageId}`;

    console.log(`[UI Update] Handling messageId: ${messageId} with effective type: '${payloadType}' for wrapper ID: ${responseElementId}`);

    const messageWrapper = document.getElementById(responseElementId);

    if (!messageWrapper) {
        console.warn(`[UI Update] Could not find message WRAPPER for messageId: ${messageId}. ID: ${responseElementId}`);
        if (payloadType === 'end' || payloadType === 'error') {
            console.log(`[UI Update] Force ending stream control for missing element ${messageId}`);
            window.streamControl?.endStream();
            delete messageBuffers[messageId];
        }
        return;
    }

    const badgeElement = messageWrapper.querySelector('.badge');
    const contentDiv = messageWrapper.querySelector('[data-message-content="true"]');

    if (!contentDiv) {
        console.error(`[UI Update] Could not find contentDiv inside wrapper for messageId: ${messageId}. Cannot update content.`);
        if (payloadType === 'end' || payloadType === 'error') {
            window.streamControl?.endStream();
            delete messageBuffers[messageId];
        }
        return;
    }

    try {
        if (payloadType === 'info') {
            console.log(`[UI Update] Processing 'info' for ${messageId}: ${payload.personaName}`);
            if (badgeElement && payload.personaName) {
                badgeElement.textContent = payload.personaName;
                console.log(`[UI Update] Badge updated for ${messageId} to: ${payload.personaName}`);
            } else if (!badgeElement) {
                console.warn(`[UI Update] Badge element not found for ${messageId} during 'info' processing.`);
            }

        } else if (payloadType === 'chunk') {
            console.debug(`[UI Update] Processing 'chunk' for ${messageId}`);

            if (messageBuffers[messageId] === undefined) {
                messageBuffers[messageId] = '';
                window.streamControl?.hideSpinner();
                messageWrapper.classList.add('streaming-active');
                messageWrapper.classList.remove('pending-response');
            }

            if (typeof payload.chunk === 'string') {
                messageBuffers[messageId] += payload.chunk;
            }

            const currentBuffer = messageBuffers[messageId];
            if (typeof currentBuffer === 'string' && window.marked && window.DOMPurify) {
                contentDiv.innerHTML = DOMPurify.sanitize(marked.parse(currentBuffer || ''));
            } else if (typeof currentBuffer === 'string') {
                contentDiv.textContent = currentBuffer;
            } else {
                console.warn(`[UI Update] Buffer for ${messageId} is not a string during chunk processing:`, currentBuffer);
            }

        } else if (payloadType === 'end') {
            console.log(`[UI Update] Processing 'end' for ${messageId}`);
            const finalBuffer = messageBuffers[messageId];
            if (finalBuffer !== undefined && contentDiv.innerHTML === '' && window.marked && window.DOMPurify) {
                console.log(`[UI Update] Rendering final content for ${messageId} on 'end' event.`);
                contentDiv.innerHTML = DOMPurify.sanitize(marked.parse(finalBuffer || ''));
            } else if (finalBuffer !== undefined && contentDiv.innerHTML === '') {
                contentDiv.textContent = finalBuffer || '';
            }

            messageWrapper.classList.remove('streaming-active');
            console.log(`[UI Update] Calling endStream for completed message ${messageId}`);
            window.streamControl?.endStream();
            delete messageBuffers[messageId];

        } else if (payloadType === 'error') {
            console.error(`[UI Update] Processing 'error' for ${messageId}: ${payload.errorMessage}`);
            const errorMessage = payload.errorMessage || 'Unknown error occurred';
            contentDiv.innerHTML = `<span class="text-danger">Error: ${escapeHtml(errorMessage)}</span>`;
            messageWrapper.classList.remove('assistant', 'pending-response', 'streaming-active');
            messageWrapper.classList.add('error');

            console.log(`[UI Update] Calling endStream for failed message ${messageId}`);
            window.streamControl?.endStream();
            delete messageBuffers[messageId];

        } else if (payloadType === 'legacy_update') {
            console.log(`[UI Update] Processing 'legacy_update' for ${messageId} with status: ${payload.status}`);
            if (messageBuffers[messageId] === undefined) {
                if (payload.status === 'completed' && payload.response !== null) {
                    console.log(`[UI Update] Rendering legacy completed response for ${messageId}.`);
                    // A legacy választ is a contentDiv-be
                    if (window.marked && window.DOMPurify) {
                        contentDiv.innerHTML = DOMPurify.sanitize(marked.parse(payload.response || ''));
                    } else {
                        contentDiv.textContent = payload.response || '';
                    }
                    messageWrapper.classList.remove('pending-response');
                    window.streamControl?.endStream();
                } else if (payload.status === 'error') {
                    console.log(`[UI Update] Rendering legacy error state for ${messageId}.`);
                    const legacyErrorMessage = payload.errorMessage || 'Unknown error occurred';
                    contentDiv.innerHTML = `<span class="text-danger">Error: ${escapeHtml(legacyErrorMessage)}</span>`;
                    messageWrapper.classList.remove('assistant', 'pending-response');
                    messageWrapper.classList.add('error');
                    window.streamControl?.endStream();
                } else {
                    console.log(`[UI Update] Ignoring legacy update with status: ${payload.status}`);
                }
            } else {
                console.log(`[UI Update] Ignoring legacy update for ${messageId} because stream buffer exists.`);
            }
        } else {
            console.warn(`[UI Update] Received unhandled payload type '${payloadType}' for messageId: ${messageId}`);
        }

    } catch (e) {
        console.error("[UI Update] Error updating UI for message:", messageId, e);
        if(contentDiv) {
            contentDiv.innerHTML = `<span class="text-danger">[UI Error processing update]</span>`;
        }
        window.streamControl?.endStream();
        delete messageBuffers[messageId];
    }

    if (payloadType === 'chunk') {
        const chatOutputArea = document.getElementById('chat-output-area');
        if (chatOutputArea) {
            const isScrolledNearBottom = chatOutputArea.scrollHeight - chatOutputArea.clientHeight <= chatOutputArea.scrollTop + 60;
            if (isScrolledNearBottom) {
                chatOutputArea.scrollTop = chatOutputArea.scrollHeight;
            }
        }
    }
};

function escapeHtml(unsafe) {
    if (typeof unsafe !== 'string') return '';
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function appendMessageToChat(text, personaName, role, messageId = null) {
    const chatOutputArea = document.getElementById('chat-output-area');
    if (!chatOutputArea) {
        console.error("Chat output area ('chat-output-area') not found.");
        return null;
    }
    const placeholder = chatOutputArea.querySelector('p.text-muted');
    if (placeholder) placeholder.remove();

    const messageWrapper = document.createElement('div');
    messageWrapper.classList.add('mb-2', 'chat-message', role);
    if (messageId) {
        messageWrapper.id = messageId;
    }

    let badgeText = '', badgeBg = 'bg-secondary', bubbleBg = 'bg-light', bubbleClasses = 'p-2 rounded d-inline-block text-start';

    if (role === 'user') {
        badgeText = personaName;
        badgeBg = 'bg-primary';
        bubbleBg = 'bg-primary-subtle';
        messageWrapper.classList.add('text-end');
    } else if (role === 'assistant') {
        badgeText = personaName || 'Assistant';
    } else {
        badgeText = 'System';
        badgeBg = 'bg-danger';
        bubbleBg = 'bg-danger-subtle';
        text = `Error: ${text}`;
    }

    const badgeSpan = document.createElement('span');
    badgeSpan.className = `badge ${badgeBg}`;
    badgeSpan.textContent = badgeText;

    const textBubble = document.createElement('div');
    textBubble.className = `${bubbleClasses} ${bubbleBg}`;
    textBubble.setAttribute('data-message-content', 'true');

    if (role === 'user') {
        textBubble.textContent = text;
    } else {
        if (window.marked && typeof window.marked.parse === 'function' &&
            window.DOMPurify && typeof window.DOMPurify.sanitize === 'function') {
            try {
                textBubble.innerHTML = DOMPurify.sanitize(marked.parse(text));
            } catch (e) {
                console.error('Error parsing Markdown or sanitizing HTML:', e);
                textBubble.textContent = text;
            }
        } else {
            console.warn('Marked.js or DOMPurify not loaded. Displaying raw text (potential Markdown not rendered).');
            textBubble.innerHTML = text.replace(/\n/g, '<br>');
        }
    }

    if (role === 'user') {
        messageWrapper.appendChild(textBubble);
        messageWrapper.appendChild(document.createTextNode(' ')); // Spacer
        messageWrapper.appendChild(badgeSpan);
    } else {
        messageWrapper.appendChild(badgeSpan);
        messageWrapper.appendChild(document.createTextNode(' ')); // Spacer
        messageWrapper.appendChild(textBubble);
    }
    chatOutputArea.appendChild(messageWrapper);
    chatOutputArea.scrollTop = chatOutputArea.scrollHeight;

    return textBubble;
}
