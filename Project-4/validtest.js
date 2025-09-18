function validateForm() {
    const firstName = document.getElementById("first-name").value.trim();
    const lastName = document.getElementById("last-name").value.trim();
    const password = document.getElementById("password").value.trim();
    const phoneNumber = document.getElementById("phone").value.trim();
    const id = document.getElementById("receptionist-id").value.trim();
    const emailConfirmation = document.getElementById("email-confirmation").checked;
    const email = document.getElementById("email").value.trim();

    // Regular expressions for validation
    const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&!])[A-Za-z\d@#$%^&!]{8,16}$/;
    const idPattern = /^\d{4}$/;
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,5}$/;
    const phonePattern = /^(\()?\d{3}(\))?(-|\s)?\d{3}(-|\s)\d{4}$/

    // Validation checks
    if (!firstName) {
        alert("Please enter receptionist's first name");
        document.getElementById("first-name").focus();
        return false;
    }

    if (!lastName) {
        alert("Please enter receptionist's last name");
        document.getElementById("last-name").focus();
        return false;
    }

    if (!passwordPattern.test(password)) {
        alert("Password must contain 8-16 characters with at least 1 uppercase letter, 1 special character, and 1 numeric character");
        document.getElementById("password").focus();
        return false;
    }

    if (!idPattern.test(id)) {
        alert("Receptionist's ID should contain a 4-digit number");
        document.getElementById("receptionist-id").focus();
        return false;
    }

    if (!phonePattern.test(phoneNumber)) {
        alert("Receptionist's phone number should consist of 10 digits which can be delineated either by spaces or dashes");
        document.getElementById("phone").focus();
        return false;
    }

    if (emailConfirmation && !emailPattern.test(email)) {
        alert("Invalid email address format");
        document.getElementById("email").focus();
        return false;
    }

    return true; // Form validated successfully
}

function toggleEmailInput() {
    const emailContainer = document.getElementById("email-container");
    const emailInput = document.getElementById("email-confirmation");

    emailContainer.style.display = emailInput.checked ? "block" : "none";
}

// Event listener for form submission
document.getElementById("form").addEventListener("submit", function(event) {
    if (!validateForm()) {
        event.preventDefault(); // Prevent form submission if validation fails
    }
});

function resetForm() {
    document.getElementById("form").reset(); // Reset the form
}

// Event listener for reset button click
document.getElementById("resetButton").addEventListener("click", resetForm);