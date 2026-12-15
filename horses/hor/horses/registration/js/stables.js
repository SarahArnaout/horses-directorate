document.querySelectorAll('.toggle').forEach((button) => {

        button.addEventListener('click', () => {

            const horsesContainer = button.nextElementSibling;

            if (!horsesContainer) {
                return;
            }

            horsesContainer.classList.toggle('show');

        });

    });


    /*
    |--------------------------------------------------------------------------
    | تكبير صورة الختم
    |--------------------------------------------------------------------------
    */

    const lightbox = document.getElementById('light');
    const lightboxImage = document.getElementById('lightImg');

    document.querySelectorAll('.zoom').forEach((image) => {

        image.addEventListener('click', () => {

            lightboxImage.src = image.src;
            lightbox.classList.add('show');

        });

    });


    /*
    |--------------------------------------------------------------------------
    | إغلاق عارض الصورة
    |--------------------------------------------------------------------------
    */

    lightbox.addEventListener('click', () => {

        lightbox.classList.remove('show');
        lightboxImage.src = '';

    });

