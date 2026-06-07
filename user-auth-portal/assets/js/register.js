$(document).ready(function() {
    Auth.requireGuest();

    $('#register-form').on('submit', function(e) {
        e.preventDefault();
        Validation.hideAlert('register-form');
        
        const firstName = $('#first_name').val().trim();
        const lastName = $('#last_name').val().trim();
        const email = $('#email').val().trim();
        const password = $('#password').val();
        const confirmPassword = $('#confirm_password').val();
        
        const btn = $('#register-btn');
        const spinner = btn.find('.spinner-border');

        if (!Validation.validateEmail(email)) {
            Validation.showError('register-form', 'Invalid email address.');
            return;
        }

        if (password.length < 6) {
            Validation.showError('register-form', 'Password must be at least 6 characters.');
            return;
        }

        if (password !== confirmPassword) {
            Validation.showError('register-form', 'Passwords do not match.');
            return;
        }

        btn.prop('disabled', true);
        spinner.removeClass('d-none');

        $.ajax({
            url: 'api/register_api.php',
            type: 'POST',
            data: { 
                first_name: firstName, 
                last_name: lastName, 
                email: email, 
                password: password 
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    Validation.showSuccess('register-form', 'Registration successful! Redirecting...');
                    setTimeout(() => window.location.href = 'login.php', 1500);
                } else {
                    Validation.showError('register-form', res.message);
                    btn.prop('disabled', false);
                    spinner.addClass('d-none');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Registration failed. Please try again.';
                Validation.showError('register-form', msg);
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
});
