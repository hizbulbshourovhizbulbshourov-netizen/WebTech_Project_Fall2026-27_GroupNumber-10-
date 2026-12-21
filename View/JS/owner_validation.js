
function validateForm() {

    let ownername = document.getElementById("ownername").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let nid = document.getElementById("nid").value.trim();
    let restname = document.getElementById("restname").value.trim();
    let cuisine = document.getElementById("cuisine").value;
    let area = document.getElementById("area").value;
    let opentime = document.getElementById("opentime").value;
    let closetime = document.getElementById("closetime").value;
    let mindelivery = document.getElementById("mindelivery").value.trim();
    let paymethod = document.getElementById("paymethod").value;
    let password = document.getElementById("password").value;
    let cpassword = document.getElementById("cpassword").value;
    let services = document.querySelectorAll('input[name="services[]"]:checked');
    let logo = document.getElementById("logo");

    let namePattern = /^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let phonePattern = /^01[3-9][0-9]{8}$/;

    if (ownername == "") {
        document.getElementById("ownerMessage").innerHTML = "Owner name cannot be empty.";
        return false;
    }

    if (!namePattern.test(ownername)) {
        document.getElementById("ownerMessage").innerHTML = "Name should contain only letters.";
        return false;
    }

    if (email == "") {
        document.getElementById("ownerMessage").innerHTML = "Email cannot be empty.";
        return false;
    }

    if (!emailPattern.test(email)) {
        document.getElementById("ownerMessage").innerHTML = "Enter a valid email address.";
        return false;
    }

    if (phone == "") {
        document.getElementById("ownerMessage").innerHTML = "Phone number cannot be empty.";
        return false;
    }

    if (!phonePattern.test(phone)) {
        document.getElementById("ownerMessage").innerHTML = "Enter a valid Bangladeshi phone number.";
        return false;
    }

    if (nid == "") {
        document.getElementById("ownerMessage").innerHTML = "NID number cannot be empty.";
        return false;
    }

    if (!/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/.test(nid)) {
        document.getElementById("ownerMessage").innerHTML = "NID must be 10, 13 or 17 digits.";
        return false;
    }

    if (restname == "") {
        document.getElementById("ownerMessage").innerHTML = "Restaurant name cannot be empty.";
        return false;
    }

    if (!/^[A-Za-z0-9][A-Za-z0-9 &.'-]{1,59}$/.test(restname)) {
        document.getElementById("ownerMessage").innerHTML = "Enter a valid restaurant name (2-60 characters).";
        return false;
    }

    if (cuisine == "") {
        document.getElementById("ownerMessage").innerHTML = "Please select a cuisine type.";
        return false;
    }

    if (services.length == 0) {
        document.getElementById("ownerMessage").innerHTML = "Please select at least one service.";
        return false;
    }

    if (area == "") {
        document.getElementById("ownerMessage").innerHTML = "Please select an area.";
        return false;
    }

    if (opentime == "") {
        document.getElementById("ownerMessage").innerHTML = "Please select opening time.";
        return false;
    }

    if (closetime == "") {
        document.getElementById("ownerMessage").innerHTML = "Please select closing time.";
        return false;
    }

    if (closetime == opentime) {
        document.getElementById("ownerMessage").innerHTML = "Closing time must be different from opening time.";
        return false;
    }

    if (mindelivery == "") {
        document.getElementById("ownerMessage").innerHTML = "Minimum order amount cannot be empty.";
        return false;
    }

    if (!/^[0-9]{1,7}$/.test(mindelivery)) {
        document.getElementById("ownerMessage").innerHTML = "Enter a valid amount (0 or more).";
        return false;
    }

    if (logo.files.length == 0) {
        document.getElementById("ownerMessage").innerHTML = "Please upload the restaurant logo.";
        return false;
    }

    if (!/\.(jpg|jpeg|png|gif)$/i.test(logo.files[0].name)) {
        document.getElementById("ownerMessage").innerHTML = "Only jpg, jpeg, png or gif files are allowed.";
        return false;
    }

    if (paymethod == "") {
        document.getElementById("ownerMessage").innerHTML = "Please select a payout method.";
        return false;
    }

    if (password == "") {
        document.getElementById("ownerMessage").innerHTML = "Password cannot be empty.";
        return false;
    }

    if (password.length < 6) {
        document.getElementById("ownerMessage").innerHTML = "Password must contain at least 6 characters.";
        return false;
    }

    if (!/[0-9]/.test(password)) {
        document.getElementById("ownerMessage").innerHTML = "Password must contain at least one number.";
        return false;
    }

    if (cpassword == "") {
        document.getElementById("ownerMessage").innerHTML = "Please confirm your password.";
        return false;
    }

    if (password != cpassword) {
        document.getElementById("ownerMessage").innerHTML = "Passwords do not match.";
        return false;
    }

    return true;
}

document.getElementById("ownerForm").addEventListener("reset", function() {

    document.getElementById("ownerMessage").innerHTML = "";

});