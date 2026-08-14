// ================= THEME TOGGLE (Light / Dark Mode) =================
(function () {
    var toggleBtn = document.getElementById("themeToggle");
    if (!toggleBtn) return;

    function applyTheme(theme) {
        document.documentElement.setAttribute("data-theme", theme);
        localStorage.setItem("theme", theme);
    }

    toggleBtn.addEventListener("click", function () {
        var current = document.documentElement.getAttribute("data-theme") === "dark" ? "dark" : "light";
        applyTheme(current === "dark" ? "light" : "dark");
    });
})();
