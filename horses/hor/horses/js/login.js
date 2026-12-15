const pageData = Array.from({length:1}, (_, i) => JSON.parse(document.getElementById("index-data").getAttribute("data-v"+i)));

document.addEventListener("DOMContentLoaded", function () {
    const tabButtons = document.querySelectorAll(".tab-btn");
    const forms = document.querySelectorAll(".auth-form");
    const stage = document.querySelector(".forms-stage");
    const authWrapper = document.querySelector(".auth-wrapper");

   function openTab(targetId) {

    tabButtons.forEach(function (button) {
        button.classList.toggle(
            "active",
            button.dataset.target === targetId
        );
    });

    forms.forEach(function (form) {
        form.classList.toggle(
            "active",
            form.id === targetId
        );
    });

    /* توسيع البوكس عند إنشاء حساب */
    if (authWrapper) {
        authWrapper.classList.toggle(
            "register-mode",
            targetId === "registerForm"
        );
    }

    if (stage) {
        stage.style.minHeight =
            targetId === "registerForm"
                ? "390px"
                : "395px";
    }
}

    tabButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            openTab(button.dataset.target);
        });
    });

    document.querySelectorAll(".toggle-password").forEach(function (button) {
        button.addEventListener("click", function () {
            const wrapper = button.closest(".password-field");
            const input = wrapper ? wrapper.querySelector("input") : null;

            if (!input) return;

            const hidden = input.type === "password";
            input.type = hidden ? "text" : "password";
            button.textContent = hidden ? "إخفاء" : "إظهار";
        });
    });

    openTab(pageData[0]);
});
