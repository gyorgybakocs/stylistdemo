(function() {
    let socket = null;
    let state = 'closed';
    let socketId = null;
    let channelName = null;
    let reconnectTimer = null;
    let reconnectAttempts = 0;
    let currentChannelIdentifier = null;
    const MAX_RECONNECT_ATTEMPTS = 5;
    const RECONNECT_BASE_DELAY = 3000;

    function getConfig() {
        if (!window.pusherConfig ||
            !window.pusherConfig.key ||
            !window.pusherConfig.host ||
            !window.pusherConfig.port ||
            !window.pusherConfig.scheme ||
            !window.pusherConfig.cluster ||
            !window.pusherConfig.authEndpoint) {
            return null;
        }
        channelName = `private-chat.${currentChannelIdentifier}`;
        return window.pusherConfig;
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || null;
    }

    function _connect() {
        if (socket && state !== 'closed') {
            console.warn('WebSocket already connecting or open.');
            return;
        }

        const config = getConfig();
        if (!config) {
            state = 'closed';
            return;
        }

        clearTimeout(reconnectTimer);

        const scheme = config.scheme === 'https' ? 'wss' : 'ws';
        const host = config.host;
        const port = parseInt(config.port, 10);
        const portString = (port && !((scheme === 'ws' && port === 80) || (scheme === 'wss' && port === 443))) ? `:${port}` : '';
        const wsUrl = `${scheme}://${host}${portString}/app/${config.key}`;

        console.log(`[WebSocket] Connecting to: ${wsUrl}`);
        state = 'connecting';

        try {
            socket = new WebSocket(wsUrl);
            socket.onopen = _handleOpen;
            socket.onmessage = _handleMessage;
            socket.onerror = _handleError;
            socket.onclose = _handleClose;
        } catch (error) {
            console.error("[WebSocket] Connection failed:", error);
            state = 'closed';
            _attemptReconnect();
        }
    }

    function _handleOpen(event) {
        console.log('[WebSocket] Connection opened.');
        state = 'open';
        reconnectAttempts = 0;
    }

    function _handleError(error) {
        console.error('[WebSocket] Error:', error);
    }

    function _handleClose(event) {
        console.log(`[WebSocket] Connection closed. Code: ${event.code}, Reason: ${event.reason}`);
        socket = null;
        socketId = null;
        state = 'closed';
        if (window.streamControl?.isActive()) {
            console.log('[WebSocket] Ending stream control due to connection close.');
            window.streamControl.endStream();
        }
        _attemptReconnect();
    }

    function _attemptReconnect() {
        if (reconnectAttempts >= MAX_RECONNECT_ATTEMPTS) {
            console.error(`[WebSocket] Max reconnection attempts (${MAX_RECONNECT_ATTEMPTS}) reached. Giving up.`);
            return;
        }
        reconnectAttempts++;
        const delay = Math.min(RECONNECT_BASE_DELAY * Math.pow(2, reconnectAttempts - 1), 60000);
        console.log(`[WebSocket] Attempting reconnection in ${delay / 1000}s (Attempt ${reconnectAttempts}/${MAX_RECONNECT_ATTEMPTS})`);
        clearTimeout(reconnectTimer);
        reconnectTimer = setTimeout(() => {
            if (state === 'closed') {
                _connect();
            }
        }, delay);
    }

    function _handleMessage(event) {
        console.debug('[WebSocket] Raw Message:', event.data);
        try {
            const messageData = JSON.parse(event.data);
            let payload = null;

            if (typeof messageData.data === 'string') {
                try {
                    payload = JSON.parse(messageData.data);
                } catch (e) {
                    console.error('[WebSocket] Error parsing inner data field:', e, messageData.data);
                }
            } else {
                payload = messageData.data;
            }

            if (messageData.event === 'pusher:connection_established') {
                if (payload && payload.socket_id) {
                    socketId = payload.socket_id;
                    console.log('[WebSocket] Received socket_id:', socketId);
                    if (socketId && channelName) {
                        _authenticateAndSubscribe();
                    } else {
                        console.error('[WebSocket] Could not get socket_id or channelName is missing.');
                        socket?.close();
                    }
                } else {
                    console.error('[WebSocket] Invalid pusher:connection_established payload:', payload);
                    socket?.close();
                }
            }
            else if (messageData.event === 'pusher_internal:subscription_succeeded' && messageData.channel === channelName) {
                console.log(`[WebSocket] Successfully subscribed to ${channelName}`);
            }
            else if (messageData.event === 'pusher:error') {
                console.error('[WebSocket] Pusher error received:', messageData.data);
            }
            else if (messageData.event === 'message.chunk.received' && messageData.channel === channelName) {
                console.log('[WebSocket] Received message.chunk.received event');
                if (payload && typeof window.handleChatMessageUpdateInternal === 'function') {
                    window.handleChatMessageUpdateInternal(payload);
                } else if (!payload) {
                    console.error('[WebSocket] Payload missing or invalid for message.chunk.received', messageData.data);
                } else {
                    console.error('Error: UI update function (handleChatMessageUpdateInternal) not found globally.');
                }
            }
            else if (messageData.event === 'message.stream.end' && messageData.channel === channelName) {
                console.log('[WebSocket] Received message.stream.end event');
                if (payload && typeof window.handleChatMessageUpdateInternal === 'function') {
                    window.handleChatMessageUpdateInternal(payload);
                } else if (!payload) {
                    console.error('[WebSocket] Payload missing or invalid for message.stream.end', messageData.data);
                } else {
                    console.error('Error: UI update function (handleChatMessageUpdateInternal) not found globally.');
                    window.streamControl?.endStream();
                }
            }
            else if (messageData.event === 'message.stream.error' && messageData.channel === channelName) {
                console.log('[WebSocket] Received message.stream.error event');
                if (payload && typeof window.handleChatMessageUpdateInternal === 'function') {
                    window.handleChatMessageUpdateInternal(payload);
                } else if (!payload) {
                    console.error('[WebSocket] Payload missing or invalid for message.stream.error', messageData.data);
                } else {
                    console.error('Error: UI update function (handleChatMessageUpdateInternal) not found globally.');
                    window.streamControl?.endStream();
                }
            }
            else if (messageData.event === 'message.updated' && messageData.channel === channelName) {
                console.log('[WebSocket] Received legacy message.updated event');
                if (payload && typeof window.handleChatMessageUpdateInternal === 'function') {
                    if (!payload.type) payload.type = 'legacy_update';
                    window.handleChatMessageUpdateInternal(payload);
                } else if (!payload) {
                    console.error('[WebSocket] Payload missing or invalid for message.updated', messageData.data);
                } else {
                    console.error('Error: UI update function (handleChatMessageUpdateInternal) not found globally.');
                }
            } else if (messageData.event === 'message.info' && messageData.channel === channelName) {
                console.log('[WebSocket] Received message.info event');
                if (payload && typeof window.handleChatMessageUpdateInternal === 'function') {
                    window.handleChatMessageUpdateInternal(payload);
                } else if (!payload) {
                    console.error('[WebSocket] Payload missing or invalid for message.info', messageData.data);
                } else {
                    console.error('Error: UI update function (handleChatMessageUpdateInternal) not found globally.');
                }
            }
            else if (messageData.event === 'product.recommendations' && messageData.channel === channelName) {
                console.log('[WebSocket] Received product.recommendations event');
                if (payload && payload.products && typeof window.handleProductRecommendations === 'function') {
                    window.handleProductRecommendations(payload.products);
                } else if (!payload || !payload.products) {
                    console.error('[WebSocket] Payload or products missing for product.recommendations', messageData.data);
                } else {
                    console.error('[WebSocket] Error: Product recommendation handler function (handleProductRecommendations) not found globally.');
                }
            }
            else {
                console.log('[WebSocket] Received unhandled event type:', messageData.event, 'on channel:', messageData.channel);
            }

        } catch (e) {
            console.error('[WebSocket] Error parsing or handling incoming message:', e, event.data);
        }
    }

    async function _authenticateAndSubscribe() {
        const config = getConfig();
        const csrfToken = getCsrfToken();

        if (!config || !channelName || !config.authEndpoint || !socketId || !csrfToken) {
            console.error('[WebSocket] Missing data for authentication/subscription.');
            return;
        }

        console.log(`[WebSocket] Authenticating for ${channelName} with socket_id ${socketId}`);

        try {
            const formData = new FormData();
            formData.append('socket_id', socketId);
            formData.append('channel_name', channelName);

            const response = await fetch(config.authEndpoint, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: formData
            });

            if (!response.ok) {
                console.error('[WebSocket] Broadcasting auth request failed:', response.status, await response.text());
                socket?.close();
                return;
            }

            const authData = await response.json();
            const authSignature = authData?.auth;

            if (!authSignature) {
                console.error('[WebSocket] No auth signature received.');
                socket?.close();
                return;
            }

            console.log('[WebSocket] Authentication successful, sending subscribe message.');

            const subscribeMessage = JSON.stringify({
                event: 'pusher:subscribe',
                data: { channel: channelName, auth: authSignature }
            });
            if (socket && state === 'open') {
                socket.send(subscribeMessage);
            } else {
                console.warn('[WebSocket] Cannot send subscribe message, socket not open.');
            }

        } catch (error) {
            console.error('[WebSocket] Error during broadcasting auth/sub:', error);
            socket?.close();
        }
    }

    /**
     * UI Update Function (must exist globally or be passed).
     * This is just a placeholder structure - the actual implementation
     * from the previous turn should be used (or placed in chat.js).
     */
    function handleChatMessageUpdate(payload) {
        console.log('[WebSocket] Received payload to update UI:', payload);
        if (typeof window.handleChatMessageUpdateInternal === 'function') {
            window.handleChatMessageUpdateInternal(payload);
        } else {
            console.error('Error: UI update function (handleChatMessageUpdateInternal) not found globally.');
            window.streamControl?.endStream();
        }
    }

    window.webSocketManager = {
        connect: function(channelIdentifier) {
            if (!channelIdentifier) {
                console.error("[WebSocket] Connect called without an identifier!");
                return;
            }
            currentChannelIdentifier = channelIdentifier
            if (state === 'closed') {
                _connect();
            } else {
                console.log(`[WebSocket] Connect called but state is ${state}.`);
            }
        },
        disconnect: function() {
            clearTimeout(reconnectTimer);
            reconnectAttempts = 0;
            if (socket) {
                state = 'closing';
                socket.close();
            }
        },
        getState: function() {
            return state;
        }
    };

})();
