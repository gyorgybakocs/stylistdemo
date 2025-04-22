/**
 * Appends a message bubble to the chat output area,
 * rendering Markdown from 'assistant' or 'error' roles and sanitizing HTML.
 * REQUIRES Marked.js and DOMPurify libraries to be loaded globally (e.g., via CDN).
 * @param {string} text - The message text (may contain Markdown).
 * @param {'user' | 'assistant' | 'error'} role - The role of the sender.
 */
function appendMessageToChat(text, role) {
    const chatOutputArea = document.getElementById('chat-output-area');
    if (!chatOutputArea) {
        console.error("Chat output area ('chat-output-area') not found.");
        return;
    }
    const placeholder = chatOutputArea.querySelector('p.text-muted');
    if (placeholder) placeholder.remove();

    const messageWrapper = document.createElement('div');
    messageWrapper.classList.add('mb-2', 'chat-message', role);

    let badgeText = '', badgeBg = 'bg-secondary', bubbleBg = 'bg-light', bubbleClasses = 'p-2 rounded d-inline-block';

    if (role === 'user') {
        badgeText = 'You'; badgeBg = 'bg-primary'; bubbleBg = 'bg-primary-subtle'; messageWrapper.classList.add('text-end');
    } else if (role === 'assistant') {
        badgeText = 'AI (Stylist)';
    } else { // error
        badgeText = 'System'; badgeBg = 'bg-danger'; bubbleBg = 'bg-danger-subtle'; text = `Error: ${text}`;
    }

    const badgeSpan = document.createElement('span');
    badgeSpan.className = `badge ${badgeBg}`;
    badgeSpan.textContent = badgeText;

    const textBubble = document.createElement('div');
    textBubble.className = `${bubbleClasses} ${bubbleBg}`;

    // --- Markdown to HTML Conversion & Sanitization ---
    if (role === 'assistant' || role === 'error') { // Only parse Markdown for AI/Error messages
        try {
            // Check if libraries are loaded (they should be if CDN links are correct)
            if (window.marked && typeof window.marked.parse === 'function' &&
                window.DOMPurify && typeof window.DOMPurify.sanitize === 'function') {
                // Convert Markdown to HTML using Marked.js
                const rawHtml = marked.parse(text);
                // Sanitize the generated HTML using DOMPurify
                const cleanHtml = DOMPurify.sanitize(rawHtml);
                textBubble.innerHTML = cleanHtml; // Insert the SAFE, rendered HTML
            } else {
                console.warn('Marked.js or DOMPurify not loaded. Displaying raw text with line breaks.');
                // Fallback: just replace newlines if libraries are missing
                textBubble.innerHTML = text.replace(/\n/g, '<br>');
            }
        } catch (e) {
            console.error('Error parsing Markdown or sanitizing HTML:', e);
            textBubble.textContent = text; // Fallback to raw text on error
        }
    } else {
        // For 'user' messages, just display plain text (no Markdown processing needed)
        // Using textContent is safer for user input
        textBubble.textContent = text;
    }
    // --- End Conversion & Sanitization ---

    // Assemble elements
    if (role === 'user') {
        messageWrapper.appendChild(textBubble); messageWrapper.appendChild(document.createTextNode(' ')); messageWrapper.appendChild(badgeSpan);
    } else {
        messageWrapper.appendChild(badgeSpan); messageWrapper.appendChild(document.createTextNode(' ')); messageWrapper.appendChild(textBubble);
    }

    chatOutputArea.appendChild(messageWrapper);
    chatOutputArea.scrollTop = chatOutputArea.scrollHeight; // Scroll to bottom
}


// --- sendMessage Function (mostly unchanged, but now calls the updated appendMessageToChat) ---
function sendMessage() {
    const chatTextarea = document.querySelector('.chat-textarea');
    if (!chatTextarea) return;
    const messageText = chatTextarea.value.trim();

    if (messageText === '') return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const url = window.chatSendUrl || '/chat/send'; // Ensure chatSendUrl is globally defined

    console.log('Sending message:', messageText);

    // Display user message using the updated function
    appendMessageToChat(messageText, 'user');

    // Clear textarea
    chatTextarea.value = '';
    chatTextarea.style.height = '38px';

    // TODO: Show loading indicator using appendMessageToChat if needed

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ message: messageText })
    })
        .then(response => {
            // TODO: Remove loading indicator
            if (!response.ok) {
                return response.json().catch(() => null).then(errorData => {
                    const errorMessage = errorData?.message || `Server error (${response.status})`;
                    console.error('Server error:', errorMessage);
                    appendMessageToChat(errorMessage, 'error'); // Display error
                    throw new Error(errorMessage);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.reply) {
                console.log('AI Reply:', data.reply);
                // Display AI reply using the updated function (will render Markdown)
                appendMessageToChat(data.reply, 'assistant');
            } else {
                console.error('Received no reply content.');
                appendMessageToChat('Received no reply content.', 'error'); // Display error
            }
        })
        .catch(error => {
            // TODO: Remove loading indicator
            console.error('Fetch error:', error);
            const chatOutputArea = document.getElementById('chat-output-area');
            if (chatOutputArea && !chatOutputArea.querySelector('.chat-message.error')) {
                appendMessageToChat(error.message || 'Error sending message. Please try again.', 'error');
            }
        });
} // End of sendMessage

// Ensure sendMessage is globally available if called via inline onclick
// window.sendMessage = sendMessage;

// Alternatively, use event listener (recommended) if you add an ID to the button
/*
document.addEventListener('DOMContentLoaded', function() {
    const sendButton = document.getElementById('send-chat-button'); // Assuming button has this ID now
    if (sendButton) {
        sendButton.addEventListener('click', sendMessage);
    }
});
*/
