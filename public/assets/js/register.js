function showPasswordConditions() {
    var passwordConditions = document.getElementById('password-conditions');
    passwordConditions.style.display = 'block';
}
function validatePassword() {
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm-password').value;

    // Password validation criteria
    var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

    if (password !== confirmPassword || !passwordPattern.test(password)) {
        // Passwords do not match or do not meet the criteria
        alert("Passwords must match and meet the specified criteria.");
        document.getElementById('password').value = "";
        document.getElementById('confirm-password').value = "";
        return false;
    }

    // Continue with form submission if passwords match and meet the criteria
    return true;
}