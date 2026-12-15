const params =
    new URLSearchParams(
        window.location.search
    );

if (params.get("autoprint") === "1") {

    window.addEventListener(
        "load",
        () => {
            window.print();
        }
    );
}

document.querySelectorAll("[data-print-page]").forEach(button => button.addEventListener("click", () => window.print()));
