@php
    $currentKey = $activePersonaKey ?? 'default';
@endphp
<x-layout title="Stylist AI App">
    {{-- Trigger Button for Admin Panel (Fixed Top Left) --}}
    @auth
        {{-- This button uses fixed positioning to stay in the top-left corner --}}
        {{-- The 'top' and 'left' values might need slight adjustment based on your navbar height --}}
        <button class="admin-btn btn btn-outline-secondary btn-lg" {{-- Button style --}}
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminPanel"
                aria-controls="adminPanel"
                >
            <i class="bi bi-sliders"></i> {{-- Icon only --}}
        </button>

        {{-- The Offcanvas Admin Panel Component itself MUST also be present --}}
        <x-admin-panel :activePersonaKey="$activePersonaKey"/>
    @endauth

    {{-- Main Content Area (Chat and Image Upload) --}}
    <div class="row wtf">
        <div class="col-lg-2">

        </div>
        {{-- Chat Area --}}
        <div class="col-lg-8">
            <x-chat.chat />
        </div>
    </div>

</x-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function clearChatOnLoad() {
            fetch('{{ route("chat.clear") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        console.error('Failed to clear chat history');
                    }
                })
                .catch(error => {
                    console.error('Error clearing chat history:', error);
                });
        }

        clearChatOnLoad();
    });
</script>
