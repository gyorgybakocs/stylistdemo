{{-- This component holds the input field and send button --}}
{{-- Needs JS/AJAX or Livewire for actual message sending --}}
<div class="chat-wrapper mb-3">
    <div id="image-preview" class="mb-2" style="display: none; position: relative; width: 80px;">
        <img id="preview-img" src="" class="img-thumbnail" style="width: 100%;">
        <button type="button" id="remove-image" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0" style="border-radius: 50%; width: 24px; height: 24px;">×</button>
    </div>

    <textarea id="chat-textarea"
              class="chat-textarea"
              rows="1"
              placeholder="Type here your message!"
              oninput="this.style.height='38px'; this.style.height = this.scrollHeight + 'px';"></textarea>

    @auth
        <button class="chat-btn chat-btn-left" type="button"
            onclick="document.getElementById('image-input').click()">
            <i class="bi bi-image"></i>
        </button>
    @endauth
    @guest
        <a href="{{ route('login') }}" class="chat-btn chat-btn-left" title="Login required!">
            <i class="bi bi-image"></i>
        </a>
    @endguest

    <input type="file" accept="image/*" id="image-input" style="display: none;">

    <button class="chat-btn chat-btn-right" type="button"
            onclick="handleSendMessageClick()">
        <i class="bi bi-send"></i>
    </button>
</div>

<script>
    window.pusherConfig = {
        key: '{{ config('broadcasting.connections.pusher.key') }}',
        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
        authEndpoint: '/broadcasting/auth',
        channelIdentifier: '{{ Auth::id() ?? ($guestToken ?? null) }}',
        forceTLS: ('{{ config('broadcasting.connections.pusher.options.scheme') }}' === 'https' || '{{ request()->getScheme() }}' === 'https')
    };

    window.appConfig = window.appConfig || {};
    window.appConfig.streamingEnabled = @json(config('deepseek.streaming_enabled', false));
</script>

<script src="{{ asset('js/stream-control.js') }}" defer></script>
<script src="{{ asset('js/img_upload.js') }}" defer></script>
<script src="{{ asset('js/chat.js') }}" defer></script>

