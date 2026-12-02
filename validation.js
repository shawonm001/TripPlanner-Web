// Validate forms before submitting to the server
document.querySelectorAll("form").forEach(function(form) {

    form.addEventListener("submit", function(event) {

        const fields = form.querySelectorAll("[required]");

        for (const field of fields) {
            if (field.value.trim() === "") {
                alert("Please fill in all fields.");
                event.preventDefault();
                return;
            }
        }

        const start = form.querySelector('[name="start_date"]');
        const end = form.querySelector('[name="end_date"]');

        // Validate travel dates
        if (start && end && end.value < start.value) {
            alert("End date cannot be before start date.");
            event.preventDefault();
            return;
        }

        const password = form.querySelector('[name="password"]');

        // Validate registration password
        if (form.id === "registerForm" &&
            password && password.value.length < 8) {
            alert("Password must contain at least 8 characters.");
            event.preventDefault();
        }
    });
});