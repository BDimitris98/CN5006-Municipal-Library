const form = document.getElementById('registerForm');

if (form) {

    form.noValidate = true;

    form.addEventListener('submit', function (event) {

        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email');
        const password = document.getElementById('password').value;
        const role = document.getElementById('role_id').value;
        const code = document.getElementById('registration_code').value.trim();

        const errorBox = document.getElementById('client-error');

        let error = "";

        if (!/^[a-zA-Z0-9_]{5,20}$/.test(username)) {
            error = "Username must contain 5-20 valid characters.";

        } else if (!email.validity.valid) {
            error = "Please enter a valid email address.";

        } else if (Array.from(password).length < 8 ||
                   new TextEncoder().encode(password).length > 72) {
            error = "Password must have at least 8 characters and at most 72 bytes.";

        } else if (role !== "1" && role !== "2") {
            error = "Please select a role.";

        } else if (code === "") {
            error = "Please enter your registration code.";
        }

        if (error !== "") {
            event.preventDefault();

            errorBox.textContent = error;
            errorBox.hidden = false;
        } else {
            errorBox.hidden = true;
        }

    });

}
