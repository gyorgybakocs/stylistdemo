@php
    $currentKey = $activePersonaKey ?? 'default';
@endphp
<x-layout title="Stylist AI App">
    @auth
        <button class="admin-btn btn btn-outline-secondary btn-lg"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adminPanel"
                aria-controls="adminPanel"
                >
            <i class="bi bi-sliders"></i>
        </button>

        <x-admin-panel :activePersonaKey="$activePersonaKey"/>
    @endauth

    <div class="row">
        <div class="col-sm-1">

        </div>
        <div class="col-sm-2">
            <x-card title="Recommendations" id="recommendations-card">
                <x-product-recommendations />
            </x-card>
        </div>
        <div class="col-sm-6">
            <x-chat.chat />
        </div>
        <div class="col-sm-2">
            <div id="image-preview" class="mb-2" style="display: none; position: relative; width: 100%;">
                <img id="preview-img" src="" class="img-thumbnail" style="width: 100%;">
                <button type="button" id="remove-image" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0" style="border-radius: 50%; width: 24px; height: 24px;">×</button>
            </div>
        </div>
    </div>

</x-layout>

<script>
    window.addEventListener('load', function() {
        const chatElement = document.getElementById('style-chat');
        const recommendationsCard = document.getElementById('recommendations-card');
        const recommendationsList = document.getElementById('recommendations-list');

        if (chatElement && recommendationsCard && recommendationsList) {
            function updateRecommendationsHeight() {
                recommendationsCard.style.height = `${chatElement.offsetHeight}px`;

                const cardHeader = recommendationsCard.querySelector('.card-header');
                const cardBody = recommendationsCard.querySelector('.card-body');

                if (cardHeader && cardBody) {
                    const headerHeight = cardHeader.offsetHeight;
                    const bodyPaddingTop = parseInt(window.getComputedStyle(cardBody).paddingTop);
                    const bodyPaddingBottom = parseInt(window.getComputedStyle(cardBody).paddingBottom);
                    const availableHeight = chatElement.offsetHeight - headerHeight - bodyPaddingTop - bodyPaddingBottom;
                    recommendationsList.style.maxHeight = `${availableHeight}px`;
                    recommendationsList.style.height = `${availableHeight}px`;
                }
            }

            updateRecommendationsHeight();

            const observer = new MutationObserver((mutations) => {
                updateRecommendationsHeight();
            });

            observer.observe(chatElement, {
                childList: true,
                subtree: true,
                attributes: true
            });
        }
    });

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
