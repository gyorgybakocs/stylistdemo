<div class="card shadow-sm mb-4" {{ $attributes }}>
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0 fw-bold">{{ $title }}</h5>

            @if(isset($showChatControls) && $showChatControls)
                <div class="d-flex gap-2">
                    @auth
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" id="load-chat-btn" onclick="getAllUserChats()" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-folder-symlink"></i> Load
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="load-chat-btn" id="conversation-list-dropdown">
                                <li><span class="dropdown-item text-muted">Loading...</span></li>
                            </ul>
                        </div>
                    @endguest

                    <button type="button" class="btn btn-sm btn-outline-danger" id="clear-chat-btn" onclick="handleClearChatClick()">
                        <i class="bi bi-trash"></i> Clear
                    </button>
                </div>
            @endif
        </div>
    </div>
    <div class="card-body">
        {{ $slot }}
    </div>
</div>

<script src="{{ asset('js/chat.js') }}" defer></script>

