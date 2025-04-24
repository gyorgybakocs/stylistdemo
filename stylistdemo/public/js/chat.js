/**
 * Appends a message bubble to the chat output area,
 * rendering Markdown from 'assistant' or 'error' roles and sanitizing HTML.
 * REQUIRES Marked.js and DOMPurify libraries to be loaded globally.
 * Stores a reference to the last assistant message bubble's content element if needed for streaming updates.
 * @param {string} text - The message text (may contain Markdown).
 * @param {string} personaName - Persona name.
 * @param {'user' | 'assistant' | 'error'} role - The role of the sender.
 * @param {string|null} [messageId=null] - Optional unique ID for the message bubble wrapper.
 * @returns {HTMLElement|null} The content element of the created bubble, or null on error.
 */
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

    // --- Markdown to HTML Conversion & Sanitization ---
    if (role === 'user') {
        textBubble.textContent = text;
    } else {
        if (window.marked && typeof window.marked.parse === 'function' &&
            window.DOMPurify && typeof window.DOMPurify.sanitize === 'function') {
            try {
                textBubble.innerHTML = DOMPurify.sanitize(marked.parse(text));
            } catch (e) {
                console.error('Error parsing Markdown or sanitizing HTML:', e);
                textBubble.textContent = text; // Fallback to raw text on error
            }
        } else {
            console.warn('Marked.js or DOMPurify not loaded. Displaying raw text (potential Markdown not rendered).');
            textBubble.innerHTML = text.replace(/\n/g, '<br>');
        }
    }
    // --- End Conversion & Sanitization ---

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

/**
 * Sends a message using the standard Fetch API, expecting a single JSON response.
 * This is used when streaming is disabled.
*/
function sendMessageFetch() {
    console.log('Executing sendMessageFetch (non-streaming)');
    const chatTextarea = document.getElementById('chat-textarea'); // Use ID added to textarea
    if (!chatTextarea) {
        console.error('Chat textarea not found');
        window.streamControl.endStream();
        return;
    }
    const messageText = chatTextarea.value.trim();
    if (messageText === '') {
        window.streamControl.endStream();
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const url = window.chatSendUrl || '/chat/send';

    appendMessageToChat(messageText, 'You', 'user');
    chatTextarea.value = '';
    chatTextarea.style.height = '38px';

    // TODO: Add a loading indicator if desired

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
                    const errorMessage = errorData?.message || errorData?.error || `Server error (${response.status})`;
                    throw new Error(errorMessage);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.reply) {
                console.log('AI Persona:', data.personaName);
                appendMessageToChat(data.reply, data.personaName, 'General Assistant');
            } else if (data.error) {
                console.error('Received error:', data.error);
                appendMessageToChat(data.error, null, 'error');
            } else {
                console.error('Received unexpected data structure:', data);
                appendMessageToChat('Received an unexpected response from the server.', null, 'error');
            }
            window.streamControl.endStream();
        })
        .catch(error => {
            // TODO: Remove loading indicator
            console.error('Fetch error:', error);
            const chatOutputArea = document.getElementById('chat-output-area');
            if (chatOutputArea && !chatOutputArea.querySelector('.chat-message.error:last-child')) { // Check if last message isn't already an error
                appendMessageToChat(error.message || 'Error sending message. Please try again.', null, 'error');
            }
            window.streamControl.endStream();
        });
}

/**
 * Sends a message using Server-Sent Events (EventSource) for streaming responses.
 * This is used when streaming is enabled.
 */
function sendMessageStream() {
    console.log('Executing sendMessageStream');
    const chatTextarea = document.getElementById('chat-textarea'); // Use ID
    if (!chatTextarea) {
        console.error('Chat textarea not found');
        window.streamControl.endStream();
        return;
    }
    const messageText = chatTextarea.value.trim();
    if (messageText === '') {
        window.streamControl.endStream();
        return;
    }

    const baseUrl = window.chatSendUrl || '/chat/send';
    const url = new URL(baseUrl, window.location.origin);
    url.searchParams.append('message', messageText);

    appendMessageToChat(messageText, 'You', 'user');
    chatTextarea.value = '';
    chatTextarea.style.height = '38px';

    const responseId = 'ai-response-' + Date.now();
    let chatPersonaName = 'General Assistant';
    let assistantBubbleContentElement = appendMessageToChat('...', chatPersonaName, 'assistant', responseId);
    let fullResponseText = '';

    if (!window.EventSource) {
        console.error('EventSource not supported in this browser');
        appendMessageToChat('Streaming not supported in your browser. Please try again with a modern browser.', 'System', 'error');
        window.streamControl.endStream();
        return;
    }

    console.log('Connecting to SSE endpoint:', url.toString());
    const eventSource = new EventSource(url.toString());
    let firstMessageReceived = false;

    eventSource.onopen = function() {
        console.log('SSE connection opened.');
    };

    eventSource.onopen = function(event) {
        console.log('SSE connection opened.');
        if (event.target.readyState !== 1) {
            console.error('SSE connection failed to open properly');
            eventSource.close();
            window.streamControl.endStream(); // Add this
            appendMessageToChat('Failed to establish connection. Please try again.', 'System', 'error');
        }
    };

    // Listener for the custom 'persona' event
    eventSource.addEventListener('persona', function(event) {
        try {
            const eventData = JSON.parse(event.data);
            if (eventData.name) {
                chatPersonaName = eventData.name;
                const bubbleWrapper = document.getElementById(responseId);
                if (bubbleWrapper) {
                    const badgeSpan = bubbleWrapper.querySelector('.badge');
                    if (badgeSpan) {
                        badgeSpan.textContent = chatPersonaName;
                    }
                }
            }
        } catch (e) {
            console.error('Error parsing persona event data:', e);
            eventSource.close();
            window.streamControl.endStream();
            appendMessageToChat('Error processing response. Please try again.', 'System', 'error');
        }
    });

    eventSource.onmessage = function(event) {
        const data = event.data;

        if (data === '[DONE]') {
            console.log('SSE stream finished signal received.');
            eventSource.close(); // Close the connection
            window.streamControl.endStream();
            // --- Option A: Render once at the end ---
            // try {
            //     if (window.marked && window.DOMPurify && assistantBubbleContentElement) {
            //         if (fullResponseText.trim() !== '') {
            //             const finalHtml = DOMPurify.sanitize(marked.parse(fullResponseText));
            //             assistantBubbleContentElement.innerHTML = finalHtml;
            //         } else {
            //             assistantBubbleContentElement.innerHTML = '<i>(Empty response)</i>';
            //         }
            //     } else if (assistantBubbleContentElement) {
            //         if (fullResponseText.trim() === '') {
            //             assistantBubbleContentElement.innerHTML = '<i>(Empty response)</i>';
            //         }
            //     }
            // } catch (e) {
            //     console.error("Error rendering final Markdown:", e);
            //     if (assistantBubbleContentElement) {
            //         assistantBubbleContentElement.textContent = fullResponseText;
            //     }
            // }
            // --- End Option A ---
            return; // Stop processing after [DONE]
        }

        try {
            const parsedData = JSON.parse(data);

            if (!firstMessageReceived && (parsedData.choices?.[0]?.delta?.content || parsedData.choices?.[0]?.message?.content)) {
                firstMessageReceived = true;
                window.streamControl.hideSpinner();
            }


            const contentDelta = parsedData.choices?.[0]?.delta?.content;
            const initialContent = parsedData.choices?.[0]?.message?.content;

            let textChunk = '';
            if (contentDelta) {
                textChunk = contentDelta;
            } else if (initialContent && fullResponseText === '') {
                textChunk = initialContent;
            }

            if (textChunk) {
                fullResponseText += textChunk;

                // --- Option A: Render once at the end ---
                // if (assistantBubbleContentElement) {
                //     if (assistantBubbleContentElement.textContent === '...') {
                //         assistantBubbleContentElement.textContent = textChunk;
                //     } else {
                //         assistantBubbleContentElement.textContent += textChunk;
                //     }
                //     const chatOutputArea = document.getElementById('chat-output-area');
                //     if(chatOutputArea) chatOutputArea.scrollTop = chatOutputArea.scrollHeight;
                // }
                // --- End Option A ---

                // --- Option B: Re-render Markdown on every chunk ---
                if (assistantBubbleContentElement && window.marked && window.DOMPurify) {
                    try {
                        const currentHtml = DOMPurify.sanitize(marked.parse(fullResponseText));
                        assistantBubbleContentElement.innerHTML = currentHtml;
                        const chatOutputArea = document.getElementById('chat-output-area');
                        const isScrolledToBottom = chatOutputArea.scrollHeight - chatOutputArea.clientHeight <= chatOutputArea.scrollTop + 10;
                        if (chatOutputArea && isScrolledToBottom) {
                            chatOutputArea.scrollTop = chatOutputArea.scrollHeight;
                        }
                    } catch (e) {
                        console.error("Error rendering intermediate Markdown:", e);
                        assistantBubbleContentElement.textContent = fullResponseText;
                    }
                } else if (assistantBubbleContentElement) {
                    assistantBubbleContentElement.textContent = fullResponseText;
                    const chatOutputArea = document.getElementById('chat-output-area');
                    if(chatOutputArea) chatOutputArea.scrollTop = chatOutputArea.scrollHeight;
                }
                // --- End Option B ---
            }
            else {
                console.log("Received chunk without text content:", parsedData);
            }

        } catch (e) {
            console.error('Error parsing SSE JSON data:', e);
            console.error('Problematic data received:', data);
            window.streamControl.endStream();
            // Consider how to handle parsing errors - maybe display an error in chat?
            // appendMessageToChat(`Error parsing message chunk.`, 'System', 'error');
            // Depending on severity, you might want to close the connection:
            // eventSource.close();
        }
    };

    eventSource.onerror = function(err) {
        console.error('EventSource failed:', err);
        eventSource.close();
        window.streamControl.endStream();
        appendMessageToChat('Connection error or stream interrupted. Please try sending your message again.', 'System', 'error');

        if (assistantBubbleContentElement && assistantBubbleContentElement.textContent === '...') {
            const wrapperToRemove = document.getElementById(responseId);
            if (wrapperToRemove) wrapperToRemove.remove();
        }
    };
}


/**
 * Determines whether to call the streaming or non-streaming send function
 * based on the configuration passed from the backend via Blade.
 */
function handleSendMessageClick() {
    if (window.streamControl && window.streamControl.isActive()) {
        console.log('Stream is already active, ignoring click');
        return;
    }

    window.streamControl.startStream();

    if (window.appConfig && window.appConfig.streamingEnabled) {
        sendMessageStream();
    } else {
        sendMessageFetch();
    }
}

// --- Event Listener Setup (Recommended over inline onclick) ---
// document.addEventListener('DOMContentLoaded', function() {
//     const sendButton = document.getElementById('send-chat-button');
//     if (sendButton) {
//         sendButton.addEventListener('click', handleSendMessageClick);
//     } else {
//         console.warn('Send button with ID "send-chat-button" not found.');
//     }
//
//     const chatForm = document.getElementById('chat-form');
//     if (chatForm) {
//         chatForm.addEventListener('submit', function(event) {
//             event.preventDefault();
//             handleSendMessageClick();
//         });
//     } else {
//         console.warn('Chat form with ID "chat-form" not found. Submit event not bound.');
//     }
//
//     const chatTextarea = document.getElementById('chat-textarea');
//     if (chatTextarea) {
//         chatTextarea.addEventListener('keydown', function(event) {
//             if (event.key === 'Enter' && !event.shiftKey) {
//                 event.preventDefault();
//                 handleSendMessageClick();
//             }
//         });
//     } else {
//         console.warn('Chat textarea with ID "chat-textarea" not found. Enter key submission not bound.');
//     }
// });
