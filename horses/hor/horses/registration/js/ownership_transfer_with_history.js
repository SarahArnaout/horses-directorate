

const baseUrl =
    document.getElementById("registration-content").dataset.baseUrl;

const sampleInput =
    document.getElementById(
        "sample_number"
    );

const lookupButton =
    document.getElementById(
        "lookupHorseBtn"
    );

const horseIdInput =
    document.getElementById(
        "horse_id"
    );

const lookupMessage =
    document.getElementById(
        "horseLookupMessage"
    );

const horsePreview =
    document.getElementById(
        "horsePreview"
    );

const newOwnerSelect =
    document.getElementById(
        "new_owner_id"
    );


function setText(id,value){

    const element =
        document.getElementById(id);

    if (!element) {
        return;
    }

    element.textContent =
        value || "—";
}


async function lookupHorse(){

    const sample =
        sampleInput.value.trim();

    horseIdInput.value =
        "";

    horsePreview.classList.remove(
        "show"
    );

    if (!sample) {

        lookupMessage.textContent =
            "أدخل رقم العينة أولاً.";

        lookupMessage.className =
            "lookup-message error";

        return;
    }


    lookupMessage.textContent =
        "جاري البحث...";

    lookupMessage.className =
        "lookup-message";


    try {

        const response =
            await fetch(
                `${baseUrl}/registration/ownership_horse.php?sample_number=${encodeURIComponent(sample)}`,
                {
                    headers:{
                        "Accept":"application/json",
                        "X-Requested-With":"XMLHttpRequest"
                    }
                }
            );


        const data =
            await response.json();


        if (
            !response.ok
            || !data.ok
        ) {

            throw new Error(
                data.message
                || "لم يتم العثور على الخيل."
            );
        }


        const horse =
            data.horse;


        horseIdInput.value =
            horse.id;


        setText(
            "previewHorseName",
            horse.arabic_name
        );

        setText(
            "previewHorseNameEn",
            horse.english_name
        );

        setText(
            "previewTattoo",
            horse.tattoo_number
        );

        setText(
            "previewCurrentOwner",
            horse.owner_name
        );


        newOwnerSelect
            .querySelectorAll("option")
            .forEach(option => {

                option.disabled =
                    option.value !== ""
                    && String(option.value)
                        === String(
                            horse.current_owner_id
                        );
            });


        newOwnerSelect.value =
            "";


        horsePreview.classList.add(
            "show"
        );


        lookupMessage.textContent =
            "تم العثور على الخيل.";

        lookupMessage.className =
            "lookup-message success";


    } catch(error) {

        horseIdInput.value =
            "";

        lookupMessage.textContent =
            error.message
            || "حدث خطأ أثناء البحث.";

        lookupMessage.className =
            "lookup-message error";
    }
}


lookupButton.addEventListener(
    "click",
    lookupHorse
);


sampleInput.addEventListener(
    "change",
    () => {

        if (
            sampleInput.value.trim()
        ) {
            lookupHorse();
        }
    }
);


/* صورة الإجراء */

const procedureInput =
    document.getElementById(
        "procedure_image"
    );

const procedurePreview =
    document.getElementById(
        "procedurePreview"
    );


procedureInput.addEventListener(
    "change",
    () => {

        procedurePreview.innerHTML =
            "";

        const file =
            procedureInput.files?.[0];

        if (!file) {
            return;
        }


        const allowed = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];


        if (
            !allowed.includes(
                file.type
            )
        ) {

            alert(
                "صيغة الصورة غير مسموحة."
            );

            procedureInput.value =
                "";

            return;
        }


        if (
            file.size >
            5 * 1024 * 1024
        ) {

            alert(
                "حجم الصورة يجب ألا يتجاوز 5MB."
            );

            procedureInput.value =
                "";

            return;
        }


        const reader =
            new FileReader();


        reader.onload =
            event => {

                const img =
                    document.createElement(
                        "img"
                    );

                img.src =
                    event.target.result;

                procedurePreview.appendChild(
                    img
                );
            };


        reader.readAsDataURL(
            file
        );
    }
);


/* FORM */

const form =
    document.getElementById(
        "ownershipForm"
    );

const saveButton =
    document.getElementById(
        "saveOwnershipBtn"
    );


form.addEventListener(
    "submit",
    event => {

        if (!horseIdInput.value) {

            event.preventDefault();

            lookupMessage.textContent =
                "يجب جلب الخيل والتحقق منه قبل الحفظ.";

            lookupMessage.className =
                "lookup-message error";

            return;
        }


        if (
            !form.checkValidity()
        ) {

            event.preventDefault();

            form.reportValidity();

            return;
        }


        saveButton.disabled =
            true;

        saveButton.textContent =
            "جاري الحفظ...";
    }
);


/* LIGHTBOX */

const lightbox =
    document.getElementById(
        "lightbox"
    );

const lightboxImage =
    document.getElementById(
        "lightboxImage"
    );


document
    .querySelectorAll(
        ".procedure-image"
    )
    .forEach(image => {

        image.addEventListener(
            "click",
            () => {

                lightboxImage.src =
                    image.dataset.full;

                lightbox.classList.add(
                    "show"
                );

                document.body.style.overflow =
                    "hidden";
            }
        );
    });


function closeLightbox(){

    lightbox.classList.remove(
        "show"
    );

    lightboxImage.src =
        "";

    document.body.style.overflow =
        "";
}


document
    .getElementById(
        "lightboxClose"
    )
    .addEventListener(
        "click",
        closeLightbox
    );


lightbox.addEventListener(
    "click",
    event => {

        if (
            event.target
            === lightbox
        ) {
            closeLightbox();
        }
    }
);


/* Date max today */

const ownershipDate =
    document.getElementById(
        "ownership_date"
    );

ownershipDate.max =
    new Date()
        .toISOString()
        .split("T")[0];

