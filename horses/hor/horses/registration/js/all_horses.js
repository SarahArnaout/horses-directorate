
const filtersForm =
    document.getElementById(
        "filtersForm"
    );


if (filtersForm) {

    filtersForm.addEventListener(
        "submit",
        () => {

            const button =
                filtersForm.querySelector(
                    ".filter-btn"
                );

            if (button) {

                button.disabled = true;

                button.textContent =
                    "جاري البحث...";
            }
        }
    );
}


const horseDetailsModal =
    document.getElementById("horseDetailsModal");

const closeHorseDetails =
    document.getElementById("closeHorseDetails");

const modalHorseImage =
    document.getElementById("modalHorseImage");


function setModalText(id, value) {

    const element =
        document.getElementById(id);

    if (!element) {
        return;
    }

    element.textContent =
        value && String(value).trim() !== ""
            ? value
            : "—";
}


function openHorseDetails(horse) {

    currentHorseForEdit = horse;

    setModalText(
        "modalArabicName",
        horse.arabic_name
    );

    setModalText(
        "modalEnglishName",
        horse.english_name
    );

    setModalText(
        "modalSampleNumber",
        horse.sample_number
    );

    setModalText(
        "modalParcelNumber",
        horse.parcel_number
    );

    setModalText(
        "modalGender",
        horse.gender === "M"
            ? "ذكر"
            : horse.gender === "F"
                ? "أنثى"
                : "—"
    );

    setModalText(
        "modalBirthDate",
        horse.birth_date
    );

    setModalText(
        "modalColor",
        horse.color
    );

    setModalText(
        "modalHorseType",
        horse.horse_type
    );

    setModalText(
        "modalOriginType",
        horse.origin_type
    );

    setModalText(
        "modalGovernorate",
        horse.governorate_name
    );

    setModalText(
        "modalOwner",
        horse.owner_name
    );

    setModalText(
        "modalBreeder",
        horse.breeder_name
    );

    setModalText(
        "modalHalter",
        horse.halter_name
    );

    setModalText(
        "modalTattooNumber",
        horse.tattoo_number
    );

    setModalText(
        "modalUeln",
        horse.ueln
    );

    setModalText(
        "modalTattooStatus",
        horse.tattoo_status
    );

    setModalText(
        "modalLabNumber",
        horse.lab_number
    );

    setModalText(
        "modalLabResult",
        horse.laboratory_result
    );

    setModalText(
        "modalDeceased",
        Number(horse.is_deceased) === 1
            ? "نافقة"
            : "غير نافقة"
    );

    setModalText(
        "modalFather",
        horse.father_name
    );

    setModalText(
        "modalFatherSample",
        horse.father_sample_number
    );

    setModalText(
        "modalMother",
        horse.mother_name
    );

    setModalText(
        "modalMotherSample",
        horse.mother_sample_number
    );

    setModalText(
        "modalNotes",
        horse.notes
    );


    if (
        horse.main_image
        && String(horse.main_image).trim() !== ""
    ) {

        modalHorseImage.src =
            document.getElementById("registration-content").dataset.baseUrl
            + "/"
            + horse.main_image;

        modalHorseImage.style.display =
            "block";

    } else {

        modalHorseImage.src = "";

        modalHorseImage.style.display =
            "none";
    }


    horseDetailsModal.classList.add(
        "show"
    );

    document.body.style.overflow =
        "hidden";
}


let currentHorseForEdit = null;

const editHorseModal =
    document.getElementById("editHorseModal");

const closeEditHorse =
    document.getElementById("closeEditHorse");

const cancelEditHorse =
    document.getElementById("cancelEditHorse");

const editHorseFromDetails =
    document.getElementById("editHorseFromDetails");


function fillEditForm(horse) {

    document.getElementById("editHorseId").value =
        horse.id ?? "";

    document.getElementById("editSampleNumber").value =
        horse.sample_number ?? "";

    document.getElementById("editParcelNumber").value =
        horse.parcel_number ?? "";

    document.getElementById("editTattooNumber").value =
        horse.tattoo_number ?? "";

    document.getElementById("editArabicName").value =
        horse.arabic_name ?? "";

    document.getElementById("editEnglishName").value =
        horse.english_name ?? "";

    document.getElementById("editGender").value =
        horse.gender ?? "M";

    document.getElementById("editBirthDate").value =
        horse.birth_date ?? "";

    document.getElementById("editColor").value =
        horse.color ?? "";

    document.getElementById("editGovernorateId").value =
        horse.governorate_id ?? "";

    document.getElementById("editOwnerId").value =
        horse.owner_id ?? "";

    document.getElementById("editBreederId").value =
        horse.breeder_id ?? "";

    document.getElementById("editHalterId").value =
        horse.halter_id ?? "";

    document.getElementById("editHorseType").value =
        horse.horse_type ?? "A";

    document.getElementById("editOriginType").value =
        horse.origin_type_raw ?? "ARABIC";

    document.getElementById("editUeln").value =
        horse.ueln ?? "";

    document.getElementById("editTattooStatus").value =
        horse.tattoo_status_raw ?? "NOT_TATTOOED";

    document.getElementById("editFatherId").value =
        horse.father_horse_id ?? "";

    document.getElementById("editFatherSearch").value =
        horse.father_name ?? "";

    document.getElementById("editFatherSample").value =
        horse.father_sample_number ?? "";

    document.getElementById("editMotherId").value =
        horse.mother_horse_id ?? "";

    document.getElementById("editMotherSearch").value =
        horse.mother_name ?? "";

    document.getElementById("editMotherSample").value =
        horse.mother_sample_number ?? "";

    document.getElementById("editIsDeceased").checked =
        Number(horse.is_deceased) === 1;

    document.getElementById("editNotes").value =
        horse.notes ?? "";
}


function openEditHorseModal(horse) {

    fillEditForm(horse);

    horseDetailsModal.classList.remove("show");

    editHorseModal.classList.add("show");

    document.body.style.overflow =
        "hidden";
}


function closeEditHorseModal() {

    editHorseModal.classList.remove("show");

    document.body.style.overflow =
        "";
}


editHorseFromDetails.addEventListener(
    "click",
    () => {

        if (!currentHorseForEdit) {
            return;
        }

        openEditHorseModal(
            currentHorseForEdit
        );
    }
);


closeEditHorse.addEventListener(
    "click",
    closeEditHorseModal
);


cancelEditHorse.addEventListener(
    "click",
    closeEditHorseModal
);


editHorseModal.addEventListener(
    "click",
    event => {

        if (event.target === editHorseModal) {
            closeEditHorseModal();
        }
    }
);


function setupParentSearch(
    inputId,
    hiddenId,
    resultsId
) {

    const input =
        document.getElementById(inputId);

    const hidden =
        document.getElementById(hiddenId);

    const results =
        document.getElementById(resultsId);

    let timer = null;
    let controller = null;

    input.addEventListener(
        "input",
        () => {

            hidden.value = "";

            const q =
                input.value.trim();

            clearTimeout(timer);

            if (q.length < 2) {
                results.innerHTML = "";
                results.classList.remove("show");
                return;
            }

            timer = setTimeout(
                async () => {

                    if (controller) {
                        controller.abort();
                    }

                    controller =
                        new AbortController();

                    try {

                        const url =
                            new URL(
                                window.location.href
                            );

                        url.search = "";

                        url.searchParams.set(
                            "ajax_horse_search",
                            "1"
                        );

                        url.searchParams.set(
                            "q",
                            q
                        );

                        url.searchParams.set(
                            "exclude_id",
                            document
                                .getElementById(
                                    "editHorseId"
                                )
                                .value
                        );

                        const response =
                            await fetch(
                                url.toString(),
                                {
                                    signal:
                                        controller.signal
                                }
                            );

                        const data =
                            await response.json();

                        const horses =
                            Array.isArray(
                                data.horses
                            )
                                ? data.horses
                                : [];

                        if (!horses.length) {
                            results.innerHTML =
                                '<div class="parent-result">لا توجد نتائج</div>';

                            results.classList.add(
                                "show"
                            );

                            return;
                        }

                        results.innerHTML =
                            horses.map(h => `
                                <div
                                    class="parent-result"
                                    data-id="${Number(h.id)}"
                                    data-name="${String(h.arabic_name ?? '').replaceAll('"','&quot;')}"
                                >
                                    <strong>${h.arabic_name ?? '—'}</strong>
                                    ${h.english_name ? ' - ' + h.english_name : ''}
                                    ${h.tattoo_number ? ' | الوشم: ' + h.tattoo_number : ''}
                                </div>
                            `).join("");

                        results.classList.add(
                            "show"
                        );

                        results
                            .querySelectorAll(
                                ".parent-result[data-id]"
                            )
                            .forEach(item => {

                                item.addEventListener(
                                    "click",
                                    () => {

                                        hidden.value =
                                            item.dataset.id;

                                        input.value =
                                            item.dataset.name;

                                        results.classList.remove(
                                            "show"
                                        );
                                    }
                                );
                            });

                    } catch (error) {

                        if (
                            error.name
                            !== "AbortError"
                        ) {
                            results.classList.remove(
                                "show"
                            );
                        }
                    }
                },
                250
            );
        }
    );
}


setupParentSearch(
    "editFatherSearch",
    "editFatherId",
    "editFatherResults"
);

setupParentSearch(
    "editMotherSearch",
    "editMotherId",
    "editMotherResults"
);


function closeHorseModal() {

    horseDetailsModal.classList.remove(
        "show"
    );

    document.body.style.overflow =
        "";
}


document
    .querySelectorAll(".view-btn[data-horse]")
    .forEach(button => {

        button.addEventListener(
            "click",
            () => {

                try {

                    const horse =
                        JSON.parse(
                            button.dataset.horse
                        );

                    openHorseDetails(
                        horse
                    );

                } catch (error) {

                    alert(
                        "تعذر فتح بيانات الخيل."
                    );
                }
            }
        );
    });


closeHorseDetails.addEventListener(
    "click",
    closeHorseModal
);


horseDetailsModal.addEventListener(
    "click",
    event => {

        if (
            event.target === horseDetailsModal
        ) {

            closeHorseModal();
        }
    }
);


document.addEventListener(
    "keydown",
    event => {

        if (event.key !== "Escape") {
            return;
        }

        if (
            horseDetailsModal.classList.contains(
                "show"
            )
        ) {
            closeHorseModal();
        }

        if (
            editHorseModal.classList.contains(
                "show"
            )
        ) {
            closeEditHorseModal();
        }
    }
);

