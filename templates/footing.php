<script>
    document.getElementById("menuToggle").addEventListener("click", () => {
        document.getElementById("sidebar").style.left = "0";
    });

    document.getElementById("closeSidebar").addEventListener("click", () => {
        document.getElementById("sidebar").style.left = "-250px";
    });

    document.addEventListener("DOMContentLoaded", function () {
        let errors = document.querySelectorAll(".text-danger");
        let hasErrors = false;

        errors.forEach(error => {
            if (error.innerText.trim() !== "") {
                hasErrors = true;
            }
        });

        if (hasErrors) {
            let taskModal = new bootstrap.Modal(document.getElementById('taskModal'));
            taskModal.show();
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>