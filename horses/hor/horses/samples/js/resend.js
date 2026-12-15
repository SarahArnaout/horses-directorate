const checks = [...document.querySelectorAll(".row-check")];
const selectAll = document.getElementById("selectAll");
const selectedCount = document.getElementById("selectedCount");
const createBatchBtn = document.getElementById("createBatchBtn");
const clearSelectionBtn = document.getElementById("clearSelection");

const modal = document.getElementById("batchModal");
const modalClose = document.getElementById("modalClose");
const modalCancel = document.getElementById("modalCancel");
const modalSave = document.getElementById("modalSave");
const batchForm = document.getElementById("batchForm");
const selectedInputs = document.getElementById("selectedInputs");
const modalSelectedCount = document.getElementById("modalSelectedCount");
const toast = document.getElementById("toast");

function selectedIds() {
    return checks
        .filter(check => check.checked)
        .map(check => check.value);
}

function refreshSelection() {
    const ids = selectedIds();

    selectedCount.textContent = ids.length;
    createBatchBtn.disabled = ids.length === 0;

    checks.forEach(check => {
        const row = check.closest("tr");
        row?.classList.toggle("selected", check.checked);
    });

    if (selectAll) {
        selectAll.checked =
            checks.length > 0
            && ids.length === checks.length;

        selectAll.indeterminate =
            ids.length > 0
            && ids.length < checks.length;
    }
}

checks.forEach(check => {
    check.addEventListener("change", refreshSelection);
});

if (selectAll) {
    selectAll.addEventListener("change", () => {
        checks.forEach(check => {
            check.checked = selectAll.checked;
        });

        refreshSelection();
    });
}

clearSelectionBtn.addEventListener("click", () => {
    checks.forEach(check => {
        check.checked = false;
    });

    refreshSelection();
});

function openBatchModal() {
    const ids = selectedIds();

    if (!ids.length) return;

    selectedInputs.innerHTML = "";

    ids.forEach(id => {
        const input = document.createElement("input");

        input.type = "hidden";
        input.name = "replacement_ids[]";
        input.value = id;

        selectedInputs.appendChild(input);
    });

    modalSelectedCount.textContent = ids.length;

    modal.classList.add("show");
    document.body.style.overflow = "hidden";
}

createBatchBtn.addEventListener("click", openBatchModal);

/* زر "تحديد وطباعة" لسطر واحد */
document.querySelectorAll(".row-print").forEach(button => {
    button.addEventListener("click", () => {

        checks.forEach(check => {
            check.checked =
                check.value === button.dataset.id;
        });

        refreshSelection();
        openBatchModal();
    });
});

function closeModal() {
    modal.classList.remove("show");
    document.body.style.overflow = "";
}

modalClose.addEventListener("click", closeModal);
modalCancel.addEventListener("click", closeModal);

modal.addEventListener("click", event => {
    if (event.target === modal) {
        closeModal();
    }
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape" && modal.classList.contains("show")) {
        closeModal();
    }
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

batchForm.addEventListener("submit", async event => {

    event.preventDefault();

    modalSave.disabled = true;
    modalSave.textContent = "جاري إنشاء الإرسالية...";

    try {

        const response = await fetch(window.location.href, {
            method:"POST",
            body:new FormData(batchForm),
            headers:{
                "Accept":"application/json",
                "X-Requested-With":"XMLHttpRequest"
            }
        });

        let data;

        try {
            data = await response.json();
        } catch {
            throw new Error("استجابة الخادم غير صحيحة.");
        }

        if (!response.ok || !data.ok) {
            throw new Error(data.message || "تعذر إنشاء الإرسالية.");
        }

        closeModal();

        showToast(
            `${data.message} رقم الإرسالية: ${data.batch_code}`,
            "success"
        );

        /*
         * افتح نموذج الطباعة في تبويب مستقل.
         */
        window.open(
            data.print_url + "&autoprint=1",
            "_blank"
        );

        setTimeout(() => {
            window.location.reload();
        }, 900);

    } catch (error) {

        showToast(
            error.message,
            "error"
        );

    } finally {

        modalSave.disabled = false;
        modalSave.textContent = "إنشاء وطباعة";
    }
});

refreshSelection();
