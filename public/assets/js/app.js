document.querySelectorAll("[data-confirm]").forEach((element) => {
    element.addEventListener("click", (event) => {
        const message = element.getAttribute("data-confirm") || "Devam etmek istiyor musunuz?";

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});
