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

            uploadImage(file);
        }
    });

    removeBtn.addEventListener('click', function () {
        previewImg.src = '';
        imageInput.value = '';
        previewWrapper.style.display = 'none';
    });

    function uploadImage(file) {
        const formData = new FormData();
        formData.append('image', file);

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/upload-image', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token
            },
            body: formData
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Image uploaded successfully:', data.filename);
                if (previewImg) {
                    previewImg.dataset.filename = data.filename;
                }
            })
            .catch(error => {
                console.error('Error uploading image:', error);
            });
    }
});
