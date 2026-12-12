import "./bootstrap";
// Import Chart.js globally so your Blade components can see it
import Chart from "chart.js/auto";
import Swal from "sweetalert2";

window.Swal = Swal;
window.Chart = Chart;

// Import and start Alpine.js
import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

//SweetAlert

const removePhotoForm = document.getElementById("removePhotoForm");
if (removePhotoForm) {
    removePhotoForm.addEventListener("submit", function (e) {
        e.preventDefault();

        Swal.fire({
            title: "Remove Profile Picture?",
            text: "Are you sure you want to remove your profile picture?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc2626",
            cancelButtonColor: "#64748b",
            confirmButtonText: "Yes, Remove it",
            cancelButtonText: "Cancel",
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
}

// Success Notification
const successMessage = document.querySelector(
    'meta[name="success-message"]',
)?.content;

if (successMessage) {
    Swal.fire({
        toast: true,
        position: "bottom-end",
        icon: "success",
        title: successMessage,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: "#15803d", // Tailwind blue-800
        color: "#ffffff",
        iconColor: "#ffffff",
        customClass: {
            popup: "rounded-xl shadow-lg",
            timerProgressBar: "bg-blue-300",
        },
    });
}
