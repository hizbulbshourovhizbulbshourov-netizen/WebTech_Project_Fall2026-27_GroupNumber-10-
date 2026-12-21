
function validateForm() {

    let fullname = document.getElementById("fullname").value.trim();
    let username = document.getElementById("username").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let empid = document.getElementById("empid").value.trim();
    let department = document.getElementById("department").value;
    let joindate = document.getElementById("joindate").value;
    let password = document.getElementById("password").value;
    let cpassword = document.getElementById("cpassword").value;
    let access = document.querySelector('input[name="access"]:checked');
    let permissions = document.querySelectorAll('input[name="permissions[]"]:checked');
    let terms = document.getElementById("terms").checked;

    let namePattern = /^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/;

    if (fullname == "") {
        document.getElementById("adminMessage").innerHTML = "Full name cannot be empty.";
        return false;
    }

    if (!namePattern.test(fullname)) {
        document.getElementById("adminMessage").innerHTML = "Name should contain only letters.";
        return false;
    }

    if (username == "") {
        document.getElementById("adminMessage").innerHTML = "Username cannot be empty.";
        return false;
    }

    if (username.length < 3) {
        document.getElementById("adminMessage").innerHTML = "Username must contain at least 3 characters.";
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email == "") {
        document.getElementById("adminMessage").innerHTML = "Email cannot be empty.";
        return false;
    }

    if (!emailPattern.test(email)) {
        document.getElementById("adminMessage").innerHTML = "Enter a valid email address.";
        return false;
    }

    let phonePattern = /^01[3-9][0-9]{8}$/;

    if (phone == "") {
        document.getElementById("adminMessage").innerHTML = "Phone number cannot be empty.";
        return false;
    }

    if (!phonePattern.test(phone)) {
        document.getElementById("adminMessage").innerHTML = "Enter a valid Bangladeshi phone number.";
        return false;
    }

    if (empid == "") {
        document.getElementById("adminMessage").innerHTML = "Employee ID cannot be empty.";
        return false;
    }

    if (department == "") {
        document.getElementById("adminMessage").innerHTML = "Please select a department.";
        return false;
    }

    if (joindate == "") {
        document.getElementById("adminMessage").innerHTML = "Please select joining date.";
        return false;
    }

    if (access == null) {
        document.getElementById("adminMessage").innerHTML = "Please select an access level.";
        return false;
    }

    if (permissions.length == 0) {
        document.getElementById("adminMessage").innerHTML = "Please select at least one permission.";
        return false;
    }

    if (password == "") {
        document.getElementById("adminMessage").innerHTML = "Password cannot be empty.";
        return false;
    }

    if (password.length < 6) {
        document.getElementById("adminMessage").innerHTML = "Password must contain at least 6 characters.";
        return false;
    }

    if (!/[0-9]/.test(password)) {
        document.getElementById("adminMessage").innerHTML = "Password must contain at least one number.";
        return false;
    }

    if (cpassword == "") {
        document.getElementById("adminMessage").innerHTML = "Please confirm your password.";
        return false;
    }

    if (password != cpassword) {
        document.getElementById("adminMessage").innerHTML = "Passwords do not match.";
        return false;
    }

    if (!terms) {
        document.getElementById("adminMessage").innerHTML = "Please accept the authorization confirmation.";
        return false;
    }

    return true;
}

document.getElementById("adminForm").addEventListener("reset", function() {

    document.getElementById("adminMessage").innerHTML = "";

});