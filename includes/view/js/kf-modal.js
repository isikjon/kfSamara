document.addEventListener("DOMContentLoaded", () => {
    const modalOverlay = document.querySelector(".kf-modal__overlay");
    const closeButton = document.querySelector(".kf-modal__close");

    if (!modalOverlay || !closeButton) return;

    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
    }

    function setCookie(name, value, hours) {
        const date = new Date();
        date.setTime(date.getTime() + (hours * 60 * 60 * 1000)); 
        document.cookie = `${name}=${value}; expires=${date.toUTCString()}; path=/`;
    }

    const isModalShown = getCookie("modalShown");

    if (isModalShown) {
        modalOverlay.style.display = "none";
        return;
    }

    modalOverlay.style.display = "none";

    const modalTimeout = setTimeout(() => {
        modalOverlay.style.display = "flex";
    }, 2000);

    function closeModal() {
        modalOverlay.style.display = "none";
        clearTimeout(modalTimeout);
        setCookie("modalShown", "true", 1);
    }

    closeButton.addEventListener("click", closeModal);

    modalOverlay.addEventListener("click", (event) => {
        if (event.target === modalOverlay) {
            closeModal();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeModal();
        }
    });
});
