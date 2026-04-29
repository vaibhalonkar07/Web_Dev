const form = document.getElementById("f");

form.onsubmit = function(e) {
    e.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let mobile = document.getElementById("mobile").value;

    // Regular expressions
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let mobilePattern = /^[6-9]\d{9}$/;

    if (name === "") {
        alert("Name is required");
        return;
    }

    if (!emailPattern.test(email)) {
        alert("Invalid Email");
        return;
    }

    if (!mobilePattern.test(mobile)) {
        alert("Invalid Mobile Number");
        return;
    }

    alert("Form Submitted Successfully!");
    form.reset();
};