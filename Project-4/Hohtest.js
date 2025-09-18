    function toggleEmailInput() {
        const emailContainer = document.getElementById("email-container");
        const emailInput = document.getElementById("email-confirmation");
    
        emailContainer.style.display = emailInput.checked ? "block" : "none";
    }
    const emailCheckbox = document.getElementById("email-confirmation");
    emailCheckbox.addEventListener("click", toggleEmailInput);


    const form = document.getElementById("form");


   function resetForm() {
    document.getElementById("form").reset();
}

    document.getElementById("resetButton").addEventListener("click", resetForm);




