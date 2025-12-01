(function () {
    const STORAGE_KEY = "edumasters-theme";

    function applyTheme(theme) {
        if (!theme) theme = "light";
        document.documentElement.setAttribute("data-theme", theme);
    }

    function loadTheme() {
        const saved = localStorage.getItem(STORAGE_KEY);
        applyTheme(saved || "light");
        return saved || "light";
    }

    function toggleTheme() {
        const current = document.documentElement.getAttribute("data-theme") || "light";
        const next = current === "light" ? "dark" : "light";
        applyTheme(next);
        localStorage.setItem(STORAGE_KEY, next);
        updateToggleButton(next);
    }

    function updateToggleButton(theme) {
        const btn = document.getElementById("theme-toggle-btn");
        if (!btn) return;
        if (theme === "dark") {
            btn.textContent = "Switch to Light";
        } else {
            btn.textContent = "Switch to Dark";
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        const theme = loadTheme();
        updateToggleButton(theme);
        const btn = document.getElementById("theme-toggle-btn");
        if (btn) {
            btn.addEventListener("click", toggleTheme);
        }
    });
})();
