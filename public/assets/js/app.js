// ===== SCRIPT UNTUK SIDEBAR TOGGLE (Mobile) =====
document.addEventListener("DOMContentLoaded", function () {
    // Auto close alert setelah 5 detik
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Confirm delete
    const deleteButtons = document.querySelectorAll(".delete-confirm");
    deleteButtons.forEach((btn) => {
        btn.addEventListener("click", function (e) {
            if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                e.preventDefault();
            }
        });
    });
});

// ===== FUNGSI UTILITY =====
function formatDate(date) {
    const d = new Date(date);
    return d.toLocaleDateString("id-ID", {
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
    });
}

function formatTime(date) {
    const d = new Date(date);
    return d.toLocaleTimeString("id-ID", {
        hour: "2-digit",
        minute: "2-digit",
    });
}
