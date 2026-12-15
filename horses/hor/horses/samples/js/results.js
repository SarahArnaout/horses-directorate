const detailsModal = document.getElementById("detailsModal");
const detailsClose = document.getElementById("detailsClose");
const detailsGrid = document.getElementById("detailsGrid");
const detailsTitle = document.getElementById("detailsTitle");

function escapeHtml(value) {
    return String(value ?? "—")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function detailCard(label, value, full = false) {
    const v =
        value === null ||
        value === undefined ||
        String(value).trim() === ""
            ? "—"
            : String(value);

    return `
        <div class="detail-card ${full ? "full" : ""}">
            <span>${escapeHtml(label)}</span>
            <strong>${escapeHtml(v)}</strong>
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
    return value === "M" ? "ذكر" : value === "F" ? "أنثى" : "—";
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

function openDetailsModal(row) {

    detailsTitle.textContent =
        `تفاصيل ${row.arabic_name || "الخيل"}`;

    detailsGrid.innerHTML =
        detailSection("معلومات الخيل")
        + detailCard("الاسم العربي", row.arabic_name)
        + detailCard("الاسم الإنكليزي", row.english_name)
        + detailCard("رقم العينة", row.sample_number)
        + detailCard("رقم المختبر", row.lab_number)
        + detailCard("النتيجة", resultTextJs(row.laboratory_result))
        + detailCard("حالة الوشم", tattooTextJs(row.tattoo_status))
        + detailCard("رقم الوشم", row.tattoo_number)
        + detailCard("رقم الطرد", row.parcel_number)
        + detailCard("الجنس", genderTextJs(row.gender))
        + detailCard("تاريخ الميلاد", row.birth_date)
        + detailCard("اللون", row.color)
        + detailCard("النوع", row.horse_type)
        + detailCard("UELN", row.ueln)
        + detailCard("المحافظة", row.governorate_name)

        + detailSection("النسب")
        + detailCard("اسم الأب", row.father_name)
        + detailCard("اسم الأب بالإنكليزي", row.father_name_en)
        + detailCard("عينة الأب", row.father_sample_number)
        + detailCard("وشم الأب", row.father_tattoo_number)
        + detailCard("اسم الأم", row.mother_name)
        + detailCard("اسم الأم بالإنكليزي", row.mother_name_en)
        + detailCard("عينة الأم", row.mother_sample_number)
        + detailCard("وشم الأم", row.mother_tattoo_number)

        + detailSection("الملاحظات")
        + detailCard("ملاحظات العينة", row.sample_notes, true)
        + detailCard("ملاحظات الخيل", row.horse_notes, true)
        + detailCard("آخر تحديث", row.updated_at);

    detailsModal.classList.add("show");
    document.body.style.overflow = "hidden";
}

function closeDetailsModal() {
    detailsModal.classList.remove("show");
    document.body.style.overflow = "";
}

document.querySelectorAll(".view-btn").forEach(btn => {
    btn.addEventListener("click", () => {

        try {
            const row = JSON.parse(btn.dataset.row);
            openDetailsModal(row);
        } catch {
            alert("تعذر عرض التفاصيل.");
        }
    });
});

detailsClose.addEventListener("click", closeDetailsModal);

detailsModal.addEventListener("click", e => {
    if (e.target === detailsModal) {
        closeDetailsModal();
    }
});


const modal = document.getElementById("resultModal");
const form = document.getElementById("resultForm");
const closeBtn = document.getElementById("modalClose");
const cancelBtn = document.getElementById("modalCancel");
const saveBtn = document.getElementById("modalSave");
const resultSelect = document.getElementById("modalResult");
const warning = document.getElementById("resultWarning");
const toast = document.getElementById("toast");

document.querySelectorAll(".edit-btn").forEach(btn => {
    btn.addEventListener("click", () => {

        document.getElementById("modalSampleId").value = btn.dataset.sampleId;
        document.getElementById("modalLabNumber").value = btn.dataset.labNumber || "";
        document.getElementById("modalNotes").value = btn.dataset.notes || "";
        resultSelect.value = btn.dataset.result || "UNDER_TEST";

        document.getElementById("summaryHorse").textContent = btn.dataset.horseName || "—";
        document.getElementById("summarySample").textContent = btn.dataset.sampleNumber || "—";
        document.getElementById("summaryFather").textContent =
            `${btn.dataset.fatherName || "—"} — ${btn.dataset.fatherSample || "—"}`;
        document.getElementById("summaryMother").textContent =
            `${btn.dataset.motherName || "—"} — ${btn.dataset.motherSample || "—"}`;

        updateWarning();

        modal.classList.add("show");
        document.body.style.overflow = "hidden";
    });
});

function updateWarning() {
    const excluded = [
        "MOTHER_EXCLUDED",
        "FATHER_EXCLUDED",
        "BOTH_PARENTS_EXCLUDED"
    ];
    warning.classList.toggle("show", excluded.includes(resultSelect.value));
}

resultSelect.addEventListener("change", updateWarning);

function closeModal() {
    modal.classList.remove("show");
    document.body.style.overflow = "";
}

closeBtn.addEventListener("click", closeModal);
cancelBtn.addEventListener("click", closeModal);

modal.addEventListener("click", e => {
    if (e.target === modal) closeModal();
});

document.addEventListener("keydown", e => {

    if (e.key !== "Escape") {
        return;
    }

    if (modal.classList.contains("show")) {
        closeModal();
    }

    if (detailsModal.classList.contains("show")) {
        closeDetailsModal();
    }
});

let toastTimer;

function showToast(message, type="success") {
    clearTimeout(toastTimer);
    toast.textContent = message;
    toast.className = `toast ${type} show`;

    toastTimer = setTimeout(() => {
        toast.classList.remove("show");
    }, 3500);
}


document.querySelectorAll(".pdf-input").forEach(input => {
    input.addEventListener("change", () => {
        const name = input.files?.[0]?.name || "لم يتم اختيار ملف";
        const label = input.closest(".pdf-tools")?.querySelector(".pdf-name");
        if (label) label.textContent = name;
    });
});

document.querySelectorAll(".inline-lab-form").forEach(inlineForm => {
    inlineForm.addEventListener("submit", async e => {
        e.preventDefault();
        const button = inlineForm.querySelector('button[type="submit"]');
        const oldText = button ? button.textContent : "";
        if (button) { button.disabled = true; button.textContent = "حفظ..."; }

        try {
            const response = await fetch(window.location.href, {
                method: "POST",
                body: new FormData(inlineForm),
                headers: {"X-Requested-With":"XMLHttpRequest"}
            });
            const data = await response.json().catch(() => null);
            if (!response.ok || !data?.ok) throw new Error(data?.message || "تعذر الحفظ.");
            showToast(data.message || "تم الحفظ.", "success");
            setTimeout(() => window.location.reload(), 500);
        } catch (err) {
            showToast(err.message || "تعذر الحفظ.", "error");
            if (button) { button.disabled = false; button.textContent = oldText; }
        }
    });
});

form.addEventListener("submit", async e => {
    e.preventDefault();

    saveBtn.disabled = true;
    saveBtn.textContent = "جاري الحفظ...";

    try {
        const response = await fetch(window.location.href, {
            method: "POST",
            body: new FormData(form),
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        let data;

        try {
            data = await response.json();
        } catch {
            throw new Error("استجابة الخادم غير صحيحة.");
        }

        if (!response.ok || !data.ok) {
            throw new Error(data.message || "تعذر حفظ النتيجة.");
        }

        closeModal();
        showToast(data.message, "success");

        setTimeout(() => {
            window.location.reload();
        }, 650);

    } catch (err) {
        showToast(err.message, "error");
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = "حفظ النتيجة";
    }
});
