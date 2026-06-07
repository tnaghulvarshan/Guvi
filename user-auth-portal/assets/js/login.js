$(document).ready(function() {
    Auth.requireGuest();

    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        Validation.hideAlert('login-form');
        
        const email = $('#email').val().trim();
        const password = $('#password').val();
        const btn = $('#login-btn');
        const spinner = btn.find('.spinner-border');

        if (!email || !password) {
            Validation.showError('login-form', 'All fields are required.');
            return;
        }

        btn.prop('disabled', true);
        spinner.removeClass('d-none');

        $.ajax({
            url: 'api/login_api.php',
            type: 'POST',
            data: { email, password },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    Auth.setToken(res.token);
                    window.location.href = 'profile.php';
                } else {
                    Validation.showError('login-form', res.message);
                    btn.prop('disabled', false);
                    spinner.addClass('d-none');
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred during login.';
                Validation.showError('login-form', msg);
                btn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
});
