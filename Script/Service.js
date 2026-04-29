document.addEventListener("DOMContentLoaded", function () {
    var inputNumber = document.getElementById("txtPhone");

    if (inputNumber) {
        inputNumber.addEventListener("input", function () {
            allowOnlyNumber(this);
        });
    }
});

function allowOnlyNumber(element) {
    element.value = element.value.replace(/[^0-9]/g, "");
}

function addFunc() {
    
    var fName = document.getElementById("txtFirstName").value;
    var lName = document.getElementById("txtLastName").value;
    var suffix = document.getElementById("txtSuffix").value;
    var email = document.getElementById("txtEmail").value;
    var phoneNumber = document.getElementById("txtPhone").value;
    var password = document.getElementById("txtPassword").value;
    var birthdate = document.getElementById("txtBirthday").value;
    var houseNumStreet = document.getElementById("txtStreet").value;
    var barangay = document.getElementById("txtBarangay").value;
    var cityMunicipality = document.getElementById("txtCity").value;

    if (fName === "" || lName === "" || email === "" || password === "") {
        Swal.fire({
            icon: "warning",
            title: "Incomplete Form",
            text: "Please fill out all the required fields (First Name, Last Name, Email, Password).",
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