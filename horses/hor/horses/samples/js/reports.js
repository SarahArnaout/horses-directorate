/* =========================================================
   HORSE DETAILS MODAL
========================================================= */

const horseModal =
    document.getElementById(
        "horseModal"
    );

const horseModalClose =
    document.getElementById(
        "horseModalClose"
    );

const horseModalTitle =
    document.getElementById(
        "horseModalTitle"
    );

const horseDetailsGrid =
    document.getElementById(
        "horseDetailsGrid"
    );


function escapeHtml(value) {

    return String(value ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}


function valueOrDash(value) {

    if (
        value === null
        || value === undefined
        || String(value).trim() === ""
    ) {
        return "—";
    }

    return String(value);
}


function detailItem(
    label,
    value,
    full = false
) {

    return `
        <div class="detail-item ${full ? "full" : ""}">
            <span>${escapeHtml(label)}</span>
            <strong>${escapeHtml(valueOrDash(value))}</strong>
        </div>
    `;
}


function detailSection(title) {

    return `
        <div class="detail-section">
            ${escapeHtml(title)}
        </div>
    `;
}


function genderTextJs(value) {

    if (value === "M") {
        return "ذكر";
    }

    if (value === "F") {
        return "أنثى";
    }

    return "—";
}


function resultTextJs(value) {

    const map = {
        UNDER_TEST: "قيد الاختبار",
        BOTH_PARENTS_MATCH: "مطابق للطرفين",
        MOTHER_EXCLUDED: "مستبعد الأم",
        FATHER_EXCLUDED: "مستبعد الأب",
        BOTH_PARENTS_EXCLUDED: "مستبعد الطرفين"
    };

    return map[value] || "—";
}


function tattooTextJs(value) {

    const map = {
        NOT_TATTOOED: "لم يتم الوشم",
        PENDING_TATTOO: "قيد الوشم",
        TATTOOED: "تم الوشم"
    };

    return map[value] || "—";
}


function originTypeTextJs(value) {

    const map = {
        ARABIC: "عربي",
        FOREIGN: "أجنبي"
    };

    return map[value] || "—";
}


function openHorseModal(horse) {

    horseModalTitle.textContent =
        "معلومات الخيل - "
        + valueOrDash(
            horse.arabic_name
        );


    horseDetailsGrid.innerHTML =

        detailSection(
            "المعلومات الأساسية"
        )

        + detailItem(
            "الاسم العربي",
            horse.arabic_name
        )

        + detailItem(
            "الاسم الإنكليزي",
            horse.english_name
        )

        + detailItem(
            "رقم العينة",
            horse.sample_number
        )

        + detailItem(
            "رقم الطرد",
            horse.parcel_number
        )

        + detailItem(
            "الجنس",
            genderTextJs(
                horse.gender
            )
        )

        + detailItem(
            "تاريخ الميلاد",
            horse.birth_date
        )

        + detailItem(
            "اللون",
            horse.color
        )

        + detailItem(
            "النوع",
            horse.horse_type
        )

        + detailItem(
            "التصنيف",
            originTypeTextJs(
                horse.origin_type
            )
        )

        + detailItem(
            "المحافظة",
            horse.governorate_name
        )


        + detailSection(
            "المالك والمولد والرسن"
        )

        + detailItem(
            "المالك",
            horse.owner_name
        )

        + detailItem(
            "Owner",
            horse.owner_name_en
        )

        + detailItem(
            "هاتف المالك",
            horse.owner_phone
        )

        + detailItem(
            "عنوان المالك",
            horse.owner_address
        )

        + detailItem(
            "المولد",
            horse.breeder_name
        )

        + detailItem(
            "Breeder",
            horse.breeder_name_en
        )

        + detailItem(
            "هاتف المولد",
            horse.breeder_phone
        )

        + detailItem(
            "عنوان المولد",
            horse.breeder_address
        )

        + detailItem(
            "الرسن",
            horse.halter_name
        )

        + detailItem(
            "Strain",
            horse.halter_name_en
        )


        + detailSection(
            "النسب"
        )

        + detailItem(
            "الأب",
            horse.father_name
        )

        + detailItem(
            "اسم الأب بالإنكليزي",
            horse.father_name_en
        )

        + detailItem(
            "رقم عينة الأب",
            horse.father_sample_number
        )

        + detailItem(
            "رقم وشم الأب",
            horse.father_tattoo_number
        )

        + detailItem(
            "الأم",
            horse.mother_name
        )

        + detailItem(
            "اسم الأم بالإنكليزي",
            horse.mother_name_en
        )

        + detailItem(
            "رقم عينة الأم",
            horse.mother_sample_number
        )

        + detailItem(
            "رقم وشم الأم",
            horse.mother_tattoo_number
        )


        + detailSection(
            "المختبر والوشم"
        )

        + detailItem(
            "رقم المختبر",
            horse.lab_number
        )

        + detailItem(
            "نتيجة المختبر",
            resultTextJs(
                horse.laboratory_result
            )
        )

        + detailItem(
            "رقم الوشم",
            horse.tattoo_number
        )

        + detailItem(
            "حالة الوشم",
            tattooTextJs(
                horse.tattoo_status
            )
        )

        + detailItem(
            "UELN",
            horse.ueln
        )


        + detailSection(
            "الملاحظات والسجل"
        )

        + detailItem(
            "ملاحظات العينة",
            horse.sample_notes,
            true
        )

        + detailItem(
            "ملاحظات الخيل",
            horse.horse_notes,
            true
        )

        + detailItem(
            "تاريخ الإنشاء",
            horse.created_at
        )

        + detailItem(
            "آخر تحديث",
            horse.updated_at
        );


    horseModal.classList.add(
        "show"
    );

    document.body.style.overflow =
        "hidden";
}


function closeHorseModal() {

    horseModal.classList.remove(
        "show"
    );

    document.body.style.overflow =
        "";
}


document
    .querySelectorAll(
        ".view-btn"
    )
    .forEach(button => {

        button.addEventListener(
            "click",
            function() {

                try {

                    const horse =
                        JSON.parse(
                            this.dataset.horse
                        );

                    openHorseModal(
                        horse
                    );

                } catch (error) {

                    alert(
                        "تعذر عرض معلومات الخيل."
                    );
                }
            }
        );
    });


horseModalClose.addEventListener(
    "click",
    closeHorseModal
);


horseModal.addEventListener(
    "click",
    event => {

        if (
            event.target
            === horseModal
        ) {
            closeHorseModal();
        }
    }
);


document.addEventListener(
    "keydown",
    event => {

        if (
            event.key === "Escape"
            && horseModal.classList.contains(
                "show"
            )
        ) {
            closeHorseModal();
        }
    }
);


/* =========================================================
   PRINT
========================================================= */

const printButton =
    document.getElementById("printReportBtn");

printButton.addEventListener("click", () => {
    window.print();
});


/* =========================================================
   PREVENT DOUBLE SUBMIT
========================================================= */

const reportFilterForm =
    document.getElementById("reportFilterForm");

if (reportFilterForm) {

    reportFilterForm.addEventListener(
        "submit",
        () => {

            const submit =
                reportFilterForm.querySelector(
                    'button[type="submit"]'
                );

            if (submit) {
                submit.disabled = true;
                submit.textContent = "جاري إنشاء التقرير...";
            }

        }
    );
}
