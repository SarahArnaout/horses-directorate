const baseUrl = document.currentScript.dataset.baseUrl;

const modal = document.getElementById("replaceModal");
const form = document.getElementById("replaceForm");
const closeBtn = document.getElementById("modalClose");
const cancelBtn = document.getElementById("modalCancel");
const saveBtn = document.getElementById("modalSave");
const newSampleInput = document.getElementById("modalNewSample");
const lookupStatus = document.getElementById("lookupStatus");
const newParentPreview = document.getElementById("newParentPreview");
const toast = document.getElementById("toast");

let lookupTimer = null;
let validNewSample = false;

document.querySelectorAll(".replace-btn:not([disabled])").forEach(button => {
    button.addEventListener("click", () => {

        document.getElementById("modalHorseId").value =
            button.dataset.horseId;

        document.getElementById("modalParentType").value =
            button.dataset.parentType;

        document.getElementById("modalParentLabel").textContent =
            button.dataset.parentLabel;

        document.getElementById("modalOldSample").value =
            button.dataset.oldSample || "";

        document.getElementById("modalSummary").textContent =
            `الخيل: ${button.dataset.horseName} — ${button.dataset.parentLabel} الحالي: ${button.dataset.oldParent || "—"}`;

        newSampleInput.value = "";
        document.getElementById("modalReason").value = "";

        lookupStatus.textContent = "";
        lookupStatus.className = "lookup-status";

        newParentPreview.textContent = "";
        newParentPreview.classList.remove("show");

        validNewSample = false;

        modal.classList.add("show");
        document.body.style.overflow = "hidden";

        setTimeout(() => newSampleInput.focus(), 100);
    });
});

function closeModal() {
    modal.classList.remove("show");
    document.body.style.overflow = "";
}

closeBtn.addEventListener("click", closeModal);
cancelBtn.addEventListener("click", closeModal);

modal.addEventListener("click", event => {
    if (event.target === modal) closeModal();
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape" && modal.classList.contains("show")) {
        closeModal();
    }
});

/* تحقق من العينة الجديدة عبر API الموجود مسبقاً */
newSampleInput.addEventListener("input", () => {

    clearTimeout(lookupTimer);

    validNewSample = false;

    lookupStatus.textContent = "";
    lookupStatus.className = "lookup-status";

    newParentPreview.textContent = "";
    newParentPreview.classList.remove("show");

    const sampleNumber = newSampleInput.value.trim();

    if (!sampleNumber) return;

    lookupTimer = setTimeout(async () => {

        const parentType =
            document.getElementById("modalParentType").value;

        lookupStatus.textContent = "جاري التحقق...";
        lookupStatus.className = "lookup-status";

        try {

            const response = await fetch(
                `${baseUrl}/api/horse_by_sample.php?sample_number=${encodeURIComponent(sampleNumber)}&parent_type=${encodeURIComponent(parentType)}`,
                {
                    headers:{
                        "Accept":"application/json",
                        "X-Requested-With":"XMLHttpRequest"
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(data.message || "العينة غير صحيحة.");
            }

            validNewSample = true;

            lookupStatus.textContent = "العينة صالحة.";
            lookupStatus.className = "lookup-status success";

            const horse = data.horse;

            newParentPreview.textContent =
                `الخيل المرتبط بالعينة الجديدة: ${horse.arabic_name || "—"} / ${horse.english_name || "—"} — الوشم: ${horse.tattoo_number || "—"}`;

            newParentPreview.classList.add("show");

        } catch (error) {

            validNewSample = false;

            lookupStatus.textContent = error.message;
            lookupStatus.className = "lookup-status error";
        }

    }, 450);
});

let toastTimer = null;

function showToast(message, type = "success") {

    clearTimeout(toastTimer);

    toast.textContent = message;
    toast.className = `toast ${type} show`;

    toastTimer = setTimeout(() => {
        toast.classList.remove("show");
    }, 3500);
}

form.addEventListener("submit", async event => {

    event.preventDefault();

    if (!validNewSample) {
        showToast("يجب إدخال رقم عينة جديد صحيح والتحقق منه أولاً.", "error");
        return;
    }

    saveBtn.disabled = true;
    saveBtn.textContent = "جاري الحفظ...";

    try {

        const response = await fetch(window.location.href, {
            method:"POST",
            body:new FormData(form),
            headers:{
                "X-Requested-With":"XMLHttpRequest",
                "Accept":"application/json"
            }
        });

        let data;

        try {
            data = await response.json();
        } catch {
            throw new Error("استجابة الخادم غير صحيحة.");
        }

        if (!response.ok || !data.ok) {
            throw new Error(data.message || "تعذر حفظ التغيير.");
        }

        closeModal();
        showToast(data.message, "success");

        setTimeout(() => {
            window.location.reload();
        }, 750);

    } catch (error) {

        showToast(error.message, "error");

    } finally {

        saveBtn.disabled = false;
        saveBtn.textContent = "حفظ العينة الجديدة";
    }
});

/* طباعة بطاقة الحالة الحالية */
function printHorseCard(button) {

    const card = button.closest(".excluded-card");

    if (!card) return;

    const printWindow = window.open("", "_blank", "width=1000,height=750");

    if (!printWindow) {
        showToast("المتصفح منع نافذة الطباعة. اسمح بالنوافذ المنبثقة.", "error");
        return;
    }

    printWindow.document.write(`
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>إعادة إرسالية للمخبر</title>
            <link rel="stylesheet" href="${baseUrl}/samples/css/excluded-print.css">
        </head>
        <body>
            <h1>نموذج إعادة إرسالية للمخبر</h1>
            ${card.outerHTML}
            <script src="${baseUrl}/samples/js/excluded-print.js"><\/script>
        </body>
        </html>
    `);

    printWindow.document.close();
}

document.querySelectorAll("[data-print-horse]").forEach(button => button.addEventListener("click", () => printHorseCard(button)));
