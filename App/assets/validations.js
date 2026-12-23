function validateRegistration() {

    // Get all form fields
    let username = document.getElementById("username").value.trim();
    let firstName = document.getElementById("first_name").value.trim();
    let lastName = document.getElementById("last_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let address = document.getElementById("shipping_address").value.trim();

    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    // Check empty fields
    if (
        username === "" || firstName === "" ||
        lastName === "" || email === "" ||
        phone === "" || address === "" ||
        password === "" || confirmPassword === ""
    ) {
        alert("Please fill in all fields.");
        return false;
    }

    // Check email format
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Check password confirmation
    if (password !== confirmPassword) {
        alert("Passwords do not match.");
        return false;
    }
    if (password.length < 8) {
    alert("Password must be at least 8 characters.");
    return false;
    }

    return true;
}