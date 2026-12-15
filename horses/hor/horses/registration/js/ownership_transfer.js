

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

const newStableSelect = document.getElementById("new_stable_id");
const newStableHelp = document.getElementById("newStableHelp");

async function loadNewOwnerStables(){
    if (!newStableSelect) return;
    const ownerId = newOwnerSelect.value;
    newStableSelect.disabled = true;
    newStableSelect.innerHTML = '<option value="">جاري التحميل...</option>';
    if(!ownerId){
        newStableSelect.innerHTML = '<option value="">اختر المالك الجديد أولاً</option>';
        return;
    }
    try{
        const response = await fetch(`${baseUrl}/api/owner_stables.php?owner_id=${encodeURIComponent(ownerId)}`, {
            headers:{"Accept":"application/json","X-Requested-With":"XMLHttpRequest"}
        });
        const data = await response.json();
        if(!response.ok || !data.ok) throw new Error(data.message || "تعذر جلب الإسطبلات.");
        newStableSelect.innerHTML = '<option value="">اختر المربط / الإسطبل</option>';
        (data.stables || []).forEach(stable=>{
            const option=document.createElement("option");
            option.value=stable.id;
            option.textContent=stable.trade_name + (stable.location ? " - "+stable.location : "");
            newStableSelect.appendChild(option);
        });
        if(!data.stables || !data.stables.length){
            newStableSelect.innerHTML='<option value="">لا يوجد إسطبل لهذا المالك</option>';
            if(newStableHelp)newStableHelp.textContent='أضف إسطبلاً للمالك أولاً من صفحة المالكين.';
            return;
        }
        newStableSelect.disabled=false;
        if(newStableHelp)newStableHelp.textContent='اختر الإسطبل الذي سينتقل إليه الخيل.';
    }catch(error){
        newStableSelect.innerHTML='<option value="">تعذر تحميل الإسطبلات</option>';
        if(newStableHelp)newStableHelp.textContent=error.message;
    }
}
newOwnerSelect.addEventListener("change", loadNewOwnerStables);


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
        document.getElementById("expected_owner_id").value = horse.current_owner_id ?? 0;
        document.getElementById("expected_ownership_date").value = horse.current_ownership_date ?? "";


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

        setText(
            "previewColor",
            horse.color
        );

        setText(
            "previewBirthDate",
            horse.birth_date
        );

        setText(
            "previewFather",
            horse.father_display
        );

        setText(
            "previewMother",
            horse.mother_display
        );

        setText(
            "previewOwnershipDate",
            horse.current_ownership_date
        );

        setText(
            "previewGovernorate",
            horse.governorate_name
        );

        const governorateSelect =
            document.getElementById("new_governorate_id");

        if (governorateSelect && horse.governorate_id) {
            governorateSelect.value =
                String(horse.governorate_id);
        }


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
        if (newStableSelect) {
            newStableSelect.disabled = true;
            newStableSelect.innerHTML = '<option value="">اختر المالك الجديد أولاً</option>';
        }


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


// Load the rejected proposal only after fresh horse and stable lookups.
(async function restoreRejectedOwnership(){
 const el=document.getElementById('ownershipCorrection'); if(!el)return;
 const d=JSON.parse(el.dataset.values);
 sampleInput.value=d.sample_number;
 await lookupHorse();
 if(String(horseIdInput.value)!==String(d.horse_id)){horseIdInput.value='';return;}
 const owner=Array.from(newOwnerSelect.options).find(o=>o.value===String(d.owner_id)&&!o.disabled);
 if(owner){newOwnerSelect.value=owner.value;await loadNewOwnerStables();if(!newStableSelect.disabled)newStableSelect.value=String(d.stable_id??'');}
 document.getElementById('new_governorate_id').value=String(d.governorate_id??'');
 document.getElementById('ownership_date').value=d.ownership_date??'';
 document.getElementById('transfer_notes').value=d.notes??'';
})();
