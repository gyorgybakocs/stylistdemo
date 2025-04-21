document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('image-input');
    const previewWrapper = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeBtn = document.getElementById('remove-image');

    if (!imageInput || !previewWrapper || !previewImg || !removeBtn) {
        return;
    }

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrapper.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    removeBtn.addEventListener('click', function () {
        previewImg.src = '';
        imageInput.value = '';
        previewWrapper.style.display = 'none';
    });
});
