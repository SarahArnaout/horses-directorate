window.addEventListener("load", () => {
    const params = new URLSearchParams(window.location.search);
    if (params.get("autoprint") === "1") {
        window.print();
    }
});

document.querySelectorAll("[data-print-page]").forEach(button => button.addEventListener("click", () => window.print()));
