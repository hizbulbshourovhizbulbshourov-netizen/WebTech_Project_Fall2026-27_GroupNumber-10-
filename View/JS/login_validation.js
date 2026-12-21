
function validateForm() {

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let userType = document.querySelector('input[name="user_type"]:checked');

    if (email == "") {
        document.getElementById("loginMessage").innerHTML = "Username / Email cannot be empty.";
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email.includes("@") && !emailPattern.test(email)) {
        document.getElementById("loginMessage").innerHTML = "Enter a valid email address.";
        return false;
    }

    if (password == "") {
        document.getElementById("loginMessage").innerHTML = "Password cannot be empty.";
        return false;
    }

    if (password.length < 6) {
        document.getElementById("loginMessage").innerHTML = "Password must contain at least 6 characters.";
        return false;
    }

    if (userType == null) {
        document.getElementById("loginMessage").innerHTML = "Please select a user type.";
        return false;
    }

    return true;
}

document.getElementById("loginForm").addEventListener("reset", function() {

    document.getElementById("loginMessage").innerHTML = "";

});