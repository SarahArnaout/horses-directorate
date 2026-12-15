

const modal =
    document.getElementById(
        "halterModal"
    );

const openButton =
    document.getElementById(
        "openAddHalterModal"
    );

const closeButton =
    document.getElementById(
        "closeHalterModal"
    );

const cancelButton =
    document.getElementById(
        "cancelHalterModal"
    );

const halterForm =
    document.getElementById(
        "halterForm"
    );

const saveButton =
    document.getElementById(
        "saveHalterBtn"
    );


function openModal() {

    modal.classList.add(
        "show"
    );

    document.body.style.overflow =
        "hidden";


    setTimeout(
        () => {

            modal
                .querySelector(
                    'input[name="arabic_name"]'
                )
                ?.focus();

        },
        100
    );
}


function closeModal() {

    modal.classList.remove(
        "show"
    );

    document.body.style.overflow =
        "";
}


openButton.addEventListener(
    "click",
    openModal
);


closeButton.addEventListener(
    "click",
    closeModal
);


cancelButton.addEventListener(
    "click",
    closeModal
);


modal.addEventListener(
    "click",
    event => {

        if (
            event.target === modal
        ) {

            closeModal();
        }
    }
);


document.addEventListener(
    "keydown",
    event => {

        if (
            event.key === "Escape"
            && modal.classList.contains(
                "show"
            )
        ) {

            closeModal();
        }
    }
);


if (
    modal.classList.contains(
        "show"
    )
) {

    document.body.style.overflow =
        "hidden";
}


halterForm.addEventListener(
    "submit",
    event => {

        if (
            !halterForm.checkValidity()
        ) {

            event.preventDefault();

            halterForm.reportValidity();

            return;
        }


        saveButton.disabled =
            true;

        saveButton.textContent =
            "جاري الحفظ...";
    }
);

