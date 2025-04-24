(function() {
    window.streamControl = {
        active: false,
        startStream: function() {
            this.active = true;
            this.toggleControls(true);
            const spinner = document.getElementById('chat-loading-spinner');
            if (spinner) spinner.style.display = 'block';
            console.log('Stream started, controls disabled, spinner shown');
        },
        endStream: function() {
            this.active = false;
            this.toggleControls(false);
            this.hideSpinner();
            console.log('Stream ended, controls enabled, spinner hidden');

        },
        hideSpinner: function() {
            const spinner = document.getElementById('chat-loading-spinner');
            if (spinner) spinner.style.display = 'none';
            console.log('Spinner hidden');
        },

        toggleControls: function(disabled) {
            const adminBtn = document.querySelector('.admin-btn');
            if (adminBtn) {
                if (disabled) {
                    adminBtn.setAttribute('disabled', 'disabled');
                } else {
                    adminBtn.removeAttribute('disabled');
                }
            }

            const sendBtn = document.querySelector('.chat-btn-right');
            if (sendBtn) sendBtn.disabled = disabled;

            const uploadBtn = document.querySelector('.chat-btn-left');
            if (uploadBtn) uploadBtn.disabled = disabled;

            const textarea = document.getElementById('chat-textarea');
            if (textarea) textarea.disabled = disabled;
        },

        isActive: function() {
            return this.active;
        }
    };
})();
