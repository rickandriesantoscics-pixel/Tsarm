document.addEventListener("DOMContentLoaded", function () {
    var inputFirstName = document.getElementById("txtFirstName");
    var inputLastName = document.getElementById("txtLastName");
    var inputSuffix = document.getElementById("txtSuffix");
    var inputNumber = document.getElementById("txtPhone");

    if (inputFirstName) {
        inputFirstName.addEventListener("input", function () {
            allowOnlyLetters(this);
        });
    }

    if (inputLastName) {
        inputLastName.addEventListener("input", function () {
            allowOnlyLetters(this);
        });
    }

    if (inputSuffix) {
        inputSuffix.addEventListener("input", function () {
            allowOnlySuffix(this);
        });
    }

    if (inputNumber) {
        inputNumber.addEventListener("input", function () {
            allowOnlyNumber(this);
        });
    }
});

function allowOnlyNumber(element) {
    element.value = element.value.replace(/[^0-9]/g, "");
}

function allowOnlyLetters(element) {
    element.value = element.value
        .replace(/[^A-Za-z ]/g, "")
        .replace(/\s{2,}/g, " ");
}

function allowOnlySuffix(element) {
    element.value = element.value
        .replace(/[^A-Za-z.]/g, "")
        .replace(/\.{2,}/g, ".");
}

function addFunc() {
    
    var fName = document.getElementById("txtFirstName").value;
    var lName = document.getElementById("txtLastName").value;
    var suffix = document.getElementById("txtSuffix").value;
    var email = document.getElementById("txtEmail").value;
    var phoneNumber = document.getElementById("txtPhone").value;
    var password = document.getElementById("txtPassword").value;
    var confirmPassword = document.getElementById("txtConfirmPassword").value;
    var birthdate = document.getElementById("txtBirthday").value;
    var houseNumStreet = document.getElementById("txtStreet").value;
    var barangay = document.getElementById("txtBarangay").value;
    var cityMunicipality = document.getElementById("txtCity").value;

    if (fName === "" || lName === "" || email === "" || phoneNumber === "" || password === "" || confirmPassword === "" || houseNumStreet === "" || barangay === "" || cityMunicipality === "") {
        Swal.fire({
            icon: "warning",
            title: "Incomplete Form",
            text: "Please fill out all the required fields (First Name, Last Name, Email, Phone Number, Password, Confirm Password, Street, Barangay, City).",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    if (!/^\d{11}$/.test(phoneNumber)) {
        Swal.fire({
            icon: "warning",
            title: "Invalid Phone Number",
            text: "Phone number must be exactly 11 digits (numbers only).",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    if (!phoneNumber.startsWith("09")) {
        Swal.fire({
            icon: "warning",
            title: "Invalid Phone Number",
            text: "Phone number must start with 09.",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    if (password.length < 9) {
        Swal.fire({
            icon: "warning",
            title: "Weak Password",
            text: "Password must be at least 9 characters long.",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    var uppercasePattern = /[A-Z]/;
    var uniqueCharPattern = /[^A-Za-z0-9]/;

    if (!uppercasePattern.test(password) || !uniqueCharPattern.test(password)) {
        Swal.fire({
            icon: "warning",
            title: "Weak Password",
            text: "Password must include at least one uppercase letter and one special character.",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    if (password !== confirmPassword) {
        Swal.fire({
            icon: "warning",
            title: "Password Mismatch",
            text: "Passwords do not match. Please try again.",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    $.ajax({
        url: "../Controllers/UserController.php",
        type: 'POST',
        data: {
            fName: fName,
            lName: lName,
            suffix: suffix,
            email: email,
            password: password,
            phoneNumber: phoneNumber,
            birthdate: birthdate,
            houseNumStreet: houseNumStreet,
            barangay: barangay,
            cityMunicipality: cityMunicipality
        },
        success: function (returnedData) {
            Swal.fire({
                title: "Welcome!",
                text: "Account created successfully.",
                icon: "success",
                confirmButtonText: "Enter the Atelier",
                confirmButtonColor: "#c29849",
                background: "#faf9f6",
                color: "#301216",
                iconColor: "#c29849"
            }).then((result) => {
                if (result.isConfirmed) {
                    redirectFunc(1); 
                }
            });
        },
        error: function (xhr) {
            Swal.fire("Error", "Could not complete registration. " + xhr.status, "error");
        }
    });
}

function redirectFunc(redirectID) {
    if (redirectID == 1) {
        window.location.href = "../Views/LoginPage.php";
    } else if (redirectID == 2) {
        window.location.href = "../Views/Home.php";
    } else if (redirectID == 3) {
        window.location.href = "../Views/Registration.php";
    }
}

function loginFunc() {
    var loginEmail = document.getElementById("txtEmail").value;
    var loginPassword = document.getElementById("txtPassword").value;

    if (loginEmail === "" || loginPassword === "") {
        Swal.fire({
            title: "Required",
            text: "Please provide your email and password to log in.",
            icon: "warning",
            confirmButtonColor: "#c29849",
            background: "#faf9f6",
            color: "#301216",
            iconColor: "#c29849"
        });
        return;
    }

    $.ajax({
        url: "../Controllers/UserController.php",
        type: 'POST',
        data: {
            lEmail: loginEmail,
            lPassword: loginPassword
        },
        success: function (returnedData) {
            if (returnedData== "true") {
                redirectFunc(2); 
            } else {
                Swal.fire({
                    title: "Access Denied",
                    text: "Incorrect email or password. Please try again.",
                    icon: "error",
                    confirmButtonColor: "#c29849",
                    background: "#faf9f6",
                    color: "#301216",
                    iconColor: "#ba1a1a"
                });
            }
        },
        error: function (xhr) {
            Swal.fire("Error", xhr.status + " : " + xhr.responseText, "error");
        }
    });
}

function togglePasswordVisibility(inputId, iconId) {
    var input = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "visibility";
    } else {
        input.type = "password";
        icon.textContent = "visibility_off";
    }
}

$(document).ready( function () {
    // for calendar, restrict date selection to today and past dates only
    $('#txtBirthday').datepicker({
        maxDate: new Date(),
        format: 'yyyy-mm-dd',
        autoclose: true,
        dateFormat: 'yy-mm-dd'
    });

    if ($('#myTable').length) {
        $('#myTable').DataTable();
    }
});