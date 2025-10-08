document.addEventListener('DOMContentLoaded', function() {
    const signupForm = document.getElementById('signupForm');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    
    if (signupForm) {
        passwordInput.addEventListener('input', function() {
            if (this.value.length < 6 && this.value.length > 0) {
                passwordError.textContent = 'Password must be at least 6 characters long.';
            } else {
                passwordError.textContent = '';
            }
        });

        confirmPasswordInput.addEventListener('input', function() {
            if (this.value !== passwordInput.value && this.value.length > 0) {
                confirmPasswordError.textContent = 'Passwords do not match.';
                } else {
                confirmPasswordError.textContent = '';
            }
        });

        signupForm.addEventListener('submit', function(e) {
            let isValid = true;

            if (passwordInput.value.length < 6) {
                e.preventDefault();
                passwordError.textContent = 'Password must be at least 6 characters long.';
                isValid = false;
            }

            if (confirmPasswordInput.value !== passwordInput.value) {
                e.preventDefault();
                confirmPasswordError.textContent = 'Passwords do not match.';
                isValid = false;
            }

            if (!isValid) {
                return false;
            }
        });
    }
});