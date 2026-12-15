const toast = document.getElementById("toast");
let toastTimer = null;

function showToast(message, type = "success") {
    clearTimeout(toastTimer);

    toast.textContent = message;
    toast.className = `toast ${type} show`;

    toastTimer = setTimeout(() => {
        toast.classList.remove("show");
    }, 3500);
}

/* =========================================================
   IMAGE LIGHTBOX
========================================================= */
const lightbox = document.getElementById("lightbox");
const lightboxImage = document.getElementById("lightboxImage");
const lightboxClose = document.getElementById("lightboxClose");

document.querySelectorAll(".open-image").forEach(item => {
    item.addEventListener("click", () => {
        const full =
            item.dataset.full
            || item.getAttribute("src");

        if (!full) return;

        lightboxImage.src = full;
        lightbox.classList.add("show");
        document.body.style.overflow = "hidden";
    });
});

function closeLightbox() {
    lightbox.classList.remove("show");
    lightboxImage.src = "";
    document.body.style.overflow = "";
}

lightboxClose.addEventListener("click", closeLightbox);

lightbox.addEventListener("click", event => {
    if (event.target === lightbox) {
        closeLightbox();
    }
});

/* =========================================================
   REGISTRATION: EDIT PROFILE
========================================================= */

const editProfileModal =
    document.getElementById(
        "editProfileModal"
    );

const openEditProfileModal =
    document.getElementById(
        "openEditProfileModal"
    );


if (
    editProfileModal
    && openEditProfileModal
) {

    const editProfileModalClose =
        document.getElementById(
            "editProfileModalClose"
        );

    const editProfileCancel =
        document.getElementById(
            "editProfileCancel"
        );

    const editProfileForm =
        document.getElementById(
            "editProfileForm"
        );

    const saveEditProfileBtn =
        document.getElementById(
            "saveEditProfileBtn"
        );


    function openHorseEditModal() {

        editProfileModal.classList.add(
            "show"
        );

        document.body.style.overflow =
            "hidden";
    }


    function closeHorseEditModal() {

        editProfileModal.classList.remove(
            "show"
        );

        document.body.style.overflow =
            "";
    }


    openEditProfileModal.addEventListener(
        "click",
        openHorseEditModal
    );


    editProfileModalClose.addEventListener(
        "click",
        closeHorseEditModal
    );


    editProfileCancel.addEventListener(
        "click",
        closeHorseEditModal
    );


    editProfileModal.addEventListener(
        "click",
        event => {

            if (
                event.target
                === editProfileModal
            ) {

                closeHorseEditModal();
            }
        }
    );


    editProfileForm.addEventListener(
        "submit",
        async event => {

            event.preventDefault();


            if (
                !editProfileForm.checkValidity()
            ) {

                editProfileForm.reportValidity();

                return;
            }


            saveEditProfileBtn.disabled =
                true;

            saveEditProfileBtn.textContent =
                "جاري الحفظ...";


            try {

                const response =
                    await fetch(
                        window.location.href,
                        {
                            method:"POST",

                            body:
                                new FormData(
                                    editProfileForm
                                ),

                            headers:{
                                "Accept":
                                    "application/json",

                                "X-Requested-With":
                                    "XMLHttpRequest"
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
                        || "تعذر تحديث ذاتية الخيل."
                    );
                }


                showToast(
                    data.message,
                    "success"
                );


                closeHorseEditModal();


                setTimeout(
                    () => {

                        window.location.reload();

                    },
                    650
                );


            } catch (error) {

                showToast(
                    error.message,
                    "error"
                );


            } finally {

                saveEditProfileBtn.disabled =
                    false;

                saveEditProfileBtn.textContent =
                    "حفظ التعديلات";
            }
        }
    );
}


/* =========================================================
   TATTOO
========================================================= */
const tattooModal = document.getElementById("tattooModal");
const openTattooModal = document.getElementById("openTattooModal");

if (tattooModal && openTattooModal && !openTattooModal.disabled) {

    const tattooModalClose =
        document.getElementById("tattooModalClose");

    const tattooCancel =
        document.getElementById("tattooCancel");

    const tattooForm =
        document.getElementById("tattooForm");

    const tattooInput =
        document.getElementById("tattooInput");

    const uelnPreview =
        document.getElementById("uelnPreview");

    const saveTattooBtn =
        document.getElementById("saveTattooBtn");

    openTattooModal.addEventListener("click", () => {
        tattooModal.classList.add("show");
        document.body.style.overflow = "hidden";

        setTimeout(() => {
            tattooInput.focus();
            tattooInput.select();
        }, 100);
    });

    function closeTattooModal() {
        tattooModal.classList.remove("show");
        document.body.style.overflow = "";
    }

    tattooModalClose.addEventListener("click", closeTattooModal);
    tattooCancel.addEventListener("click", closeTattooModal);

    tattooModal.addEventListener("click", event => {
        if (event.target === tattooModal) {
            closeTattooModal();
        }
    });

    tattooInput.addEventListener("input", () => {
        const value = tattooInput.value.trim();

        uelnPreview.textContent =
            value
                ? `7600010000${value}`
                : "7600010000...";
    });

    tattooForm.addEventListener("submit", async event => {

        event.preventDefault();

        saveTattooBtn.disabled = true;
        saveTattooBtn.textContent = "جاري الحفظ...";

        try {

            const response = await fetch(window.location.href, {
                method:"POST",
                body:new FormData(tattooForm),
                headers:{
                    "Accept":"application/json",
                    "X-Requested-With":"XMLHttpRequest"
                }
            });

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(
                    data.message || "تعذر حفظ الوشم."
                );
            }

            document.getElementById("tattooValue").textContent =
                data.tattoo_number;

            document.getElementById("heroTattoo").textContent =
                data.tattoo_number;

            document.getElementById("uelnValue").textContent =
                data.ueln;

            document.getElementById("heroUeln").textContent =
                data.ueln;

            document.getElementById("tattooStatusValue").textContent =
                data.tattoo_status_text;

            openTattooModal.textContent =
                "تعديل رقم الوشم";

            closeTattooModal();

            showToast(
                data.message,
                "success"
            );

        } catch (error) {

            showToast(
                error.message,
                "error"
            );

        } finally {

            saveTattooBtn.disabled = false;
            saveTattooBtn.textContent = "حفظ الوشم";
        }
    });
}

/* =========================================================
   NOTES
========================================================= */
const notesForm = document.getElementById("notesForm");

if (notesForm) {

    const saveNotesBtn =
        document.getElementById("saveNotesBtn");

    notesForm.addEventListener("submit", async event => {

        event.preventDefault();

        saveNotesBtn.disabled = true;
        saveNotesBtn.textContent = "جاري الحفظ...";

        try {

            const response = await fetch(window.location.href, {
                method:"POST",
                body:new FormData(notesForm),
                headers:{
                    "Accept":"application/json",
                    "X-Requested-With":"XMLHttpRequest"
                }
            });

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(
                    data.message || "تعذر حفظ الملاحظات."
                );
            }

            showToast(
                data.message,
                "success"
            );

        } catch (error) {

            showToast(
                error.message,
                "error"
            );

        } finally {

            saveNotesBtn.disabled = false;
            saveNotesBtn.textContent = "حفظ الملاحظات";
        }
    });
}

/* =========================================================
   DETAILS TABS
   عرض قسم واحد فقط بعد ملاحظات الخيل
========================================================= */

const detailsTabs =
    document.querySelectorAll(".details-tab");

const detailsPanels =
    document.querySelectorAll(".details-panel");


function openDetailsPanel(targetId) {

    detailsTabs.forEach(tab => {

        const isActive =
            tab.dataset.target === targetId;

        tab.classList.toggle(
            "active",
            isActive
        );

        tab.setAttribute(
            "aria-selected",
            isActive ? "true" : "false"
        );
    });


    detailsPanels.forEach(panel => {

        panel.classList.toggle(
            "active",
            panel.id === targetId
        );
    });



    try {
        localStorage.setItem(
            "horseProfileActiveTab",
            targetId
        );
    } catch (error) {

    }
}


detailsTabs.forEach(tab => {

    tab.addEventListener(
        "click",
        () => {

            openDetailsPanel(
                tab.dataset.target
            );
        }
    );
});

if (
    detailsTabs.length
    && detailsPanels.length
) {

    let savedTab = null;

    try {
        savedTab =
            localStorage.getItem(
                "horseProfileActiveTab"
            );
    } catch (error) {
        savedTab = null;
    }


    const validSavedTab =
        savedTab
        && document.getElementById(
            savedTab
        );


    if (validSavedTab) {

        openDetailsPanel(
            savedTab
        );

    } else {

        openDetailsPanel(
            "samplesPanel"
        );
    }
}

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        closeLightbox();

        if (tattooModal) {
            tattooModal.classList.remove("show");
            document.body.style.overflow = "";
        }

        if (editProfileModal) {
            editProfileModal.classList.remove("show");
            document.body.style.overflow = "";
        }
    }
});
