import "./bootstrap";
// Import Chart.js globally so your Blade components can see it
import Chart from "chart.js/auto";
import Swal from "sweetalert2";

window.Chart = Chart;

// Import and start Alpine.js
import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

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
