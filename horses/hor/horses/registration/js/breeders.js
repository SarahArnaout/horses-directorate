

const baseUrl =
    document.getElementById("registration-content").dataset.baseUrl;

/* =========================================================
   ADD MODAL
========================================================= */

const addModal =
    document.getElementById(
        'addModal'
    );

const openAddModalButton =
    document.getElementById(
        'openAddModal'
    );


function openAddModal(){

    addModal.classList.add(
        'show'
    );

    document.body.style.overflow =
        'hidden';
}


function closeAddModal(){

    addModal.classList.remove(
        'show'
    );

    document.body.style.overflow =
        '';
}


openAddModalButton.addEventListener(
    'click',
    openAddModal
);


document
    .getElementById(
        'closeAddModal'
    )
    .addEventListener(
        'click',
        closeAddModal
    );


document
    .getElementById(
        'cancelAdd'
    )
    .addEventListener(
        'click',
        closeAddModal
    );


addModal.addEventListener(
    'click',
    event => {

        if (
            event.target
            === addModal
        ) {
            closeAddModal();
        }
    }
);


/* =========================================================
   EDIT MODAL
========================================================= */

const editModal =
    document.getElementById(
        'editModal'
    );

const editBreederId =
    document.getElementById(
        'editBreederId'
    );

const editArabicName =
    document.getElementById(
        'editArabicName'
    );

const editEnglishName =
    document.getElementById(
        'editEnglishName'
    );

const editIdentityNumber =
    document.getElementById(
        'editIdentityNumber'
    );

const editPhone =
    document.getElementById(
        'editPhone'
    );

const editAddress =
    document.getElementById(
        'editAddress'
    );

const currentEditImage =
    document.getElementById(
        'currentEditImage'
    );


function openEditModal(breeder){

    editBreederId.value =
        breeder.id || '';

    editArabicName.value =
        breeder.arabic_name || '';

    editEnglishName.value =
        breeder.english_name || '';

    editIdentityNumber.value =
        breeder.identity_number || '';

    editPhone.value =
        breeder.phone || '';

    editAddress.value =
        breeder.address || '';


    if (
        breeder.identity_image
        && String(
            breeder.identity_image
        ).trim() !== ''
    ) {

        currentEditImage.src =
            baseUrl
            + '/document?path='
            + encodeURIComponent(breeder.identity_image);

        currentEditImage.classList.add(
            'show'
        );

    } else {

        currentEditImage.src =
            '';

        currentEditImage.classList.remove(
            'show'
        );
    }


    editModal.classList.add(
        'show'
    );

    document.body.style.overflow =
        'hidden';
}


function closeEditModal(){

    editModal.classList.remove(
        'show'
    );

    document.body.style.overflow =
        '';
}


document
    .querySelectorAll(
        '.edit-btn'
    )
    .forEach(button => {

        button.addEventListener(
            'click',
            function(){

                try {

                    const breeder =
                        JSON.parse(
                            this.dataset.breeder
                        );

                    openEditModal(
                        breeder
                    );

                } catch(error) {

                    alert(
                        'تعذر فتح بيانات المولد.'
                    );
                }
            }
        );
    });


document
    .getElementById(
        'closeEditModal'
    )
    .addEventListener(
        'click',
        closeEditModal
    );


document
    .getElementById(
        'cancelEdit'
    )
    .addEventListener(
        'click',
        closeEditModal
    );


editModal.addEventListener(
    'click',
    event => {

        if (
            event.target
            === editModal
        ) {
            closeEditModal();
        }
    }
);


/* =========================================================
   IMAGE PREVIEW
========================================================= */

function imagePreview(
    input,
    preview
){

    input.addEventListener(
        'change',
        () => {

            preview.src = '';

            preview.classList.remove(
                'show'
            );

            const file =
                input.files?.[0];

            if (!file) {
                return;
            }


            if (
                file.size
                > 5 * 1024 * 1024
            ) {

                alert(
                    'حجم الصورة يجب ألا يتجاوز 5MB.'
                );

                input.value =
                    '';

                return;
            }


            const allowed = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];


            if (
                file.type
                && !allowed.includes(
                    file.type
                )
            ) {

                alert(
                    'صيغة الصورة غير مسموحة.'
                );

                input.value =
                    '';

                return;
            }


            const reader =
                new FileReader();


            reader.onload =
                event => {

                    preview.src =
                        event.target.result;

                    preview.classList.add(
                        'show'
                    );
                };


            reader.readAsDataURL(
                file
            );
        }
    );
}


imagePreview(
    document.getElementById(
        'addImageInput'
    ),
    document.getElementById(
        'addPreview'
    )
);


imagePreview(
    document.getElementById(
        'editImageInput'
    ),
    document.getElementById(
        'editPreview'
    )
);


/* =========================================================
   FORM BUTTONS
========================================================= */

document
    .getElementById(
        'addForm'
    )
    .addEventListener(
        'submit',
        function(event){

            if (!this.checkValidity()) {

                event.preventDefault();

                this.reportValidity();

                return;
            }


            const button =
                document.getElementById(
                    'saveAdd'
                );

            button.disabled =
                true;

            button.textContent =
                'جاري الحفظ...';
        }
    );


document
    .getElementById(
        'editForm'
    )
    .addEventListener(
        'submit',
        function(event){

            if (!this.checkValidity()) {

                event.preventDefault();

                this.reportValidity();

                return;
            }


            const button =
                document.getElementById(
                    'saveEdit'
                );

            button.disabled =
                true;

            button.textContent =
                'جاري الحفظ...';
        }
    );


/* =========================================================
   LIGHTBOX
========================================================= */

const lightbox =
    document.getElementById(
        'lightbox'
    );

const lightboxImage =
    document.getElementById(
        'lightboxImage'
    );


document
    .querySelectorAll(
        '.identity-image'
    )
    .forEach(image => {

        image.addEventListener(
            'click',
            () => {

                lightboxImage.src =
                    image.dataset.full;

                lightbox.classList.add(
                    'show'
                );

                document.body.style.overflow =
                    'hidden';
            }
        );
    });


function closeLightbox(){

    lightbox.classList.remove(
        'show'
    );

    lightboxImage.src = '';

    document.body.style.overflow =
        '';
}


document
    .getElementById(
        'lightboxClose'
    )
    .addEventListener(
        'click',
        closeLightbox
    );


lightbox.addEventListener(
    'click',
    event => {

        if (
            event.target
            === lightbox
        ) {
            closeLightbox();
        }
    }
);


/* =========================================================
   ESC
========================================================= */

document.addEventListener(
    'keydown',
    event => {

        if (
            event.key
            !== 'Escape'
        ) {
            return;
        }

        if (
            addModal.classList.contains(
                'show'
            )
        ) {
            closeAddModal();
        }

        if (
            editModal.classList.contains(
                'show'
            )
        ) {
            closeEditModal();
        }

        if (
            lightbox.classList.contains(
                'show'
            )
        ) {
            closeLightbox();
        }
    }
);


/* =========================================================
   KEEP ERROR MODAL OPEN
========================================================= */

if (document.getElementById("registration-content").dataset.errorModal === "1") {

document.body.style.overflow =
    'hidden';

}

