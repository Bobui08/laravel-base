document.addEventListener("DOMContentLoaded", function () {
    console.log("Admin JS loaded");

    const alerts = document.querySelectorAll(".alert:not(.alert-permanent)");
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll(
        'button[type="submit"][class*="danger"], form[method="POST"] button.btn-danger',
    );
    deleteButtons.forEach((button) => {
        button.closest("form")?.addEventListener("submit", function (e) {
            if (!confirm("Bạn có chắc chắn muốn xóa?")) {
                e.preventDefault();
            }
        });
    });

    // Sidebar toggle for mobile
    const sidebarToggle = document.getElementById("sidebarToggle");
    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", function () {
            document.querySelector(".sidebar")?.classList.toggle("show");
        });
    }
});
