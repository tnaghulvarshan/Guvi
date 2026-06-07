$(document).ready(function() {
    Auth.requireAuth();
    
    // Auto-fetch profile on page load
    fetchProfile();

    function fetchProfile() {
        $.ajax({
            url: 'api/get_profile.php',
            type: 'GET',
            headers: { 'Authorization': 'Bearer ' + Auth.getToken() },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    const data = res.data;
                    $('#display-name').text(data.first_name + ' ' + data.last_name);
                    $('#display-email').text(data.email);
                    
                    if (data.profile) {
                        $('#age').val(data.profile.age);
                        $('#dob').val(data.profile.dob);
                        $('#contact').val(data.profile.contact);
                        $('#address').val(data.profile.address);
                    }
                } else {
                    if (res.message === 'Unauthorized') Auth.logout();
                }
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    Auth.logout();
                }
            }
        });
    }

    $('#profile-form').on('submit', function(e) {
        e.preventDefault();
        
        const btn = $('#update-btn');
        const spinner = btn.find('.spinner-border');
        const alertBox = $('#profile-alert');
        
        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        alertBox.addClass('d-none');

        const formData = {
            age: $('#age').val(),
            dob: $('#dob').val(),
            contact: $('#contact').val(),
            address: $('#address').val()
        };

        $.ajax({
            url: 'api/update_profile.php',
            type: 'POST',
            headers: { 'Authorization': 'Bearer ' + Auth.getToken() },
            data: formData,
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    alertBox.removeClass('alert-danger d-none').addClass('alert-success').text('Profile updated successfully!').show();
                } else {
                    alertBox.removeClass('alert-success d-none').addClass('alert-danger').text(res.message).show();
                    if (res.message === 'Unauthorized') Auth.logout();
                }
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    Auth.logout();
                } else {
                    alertBox.removeClass('alert-success d-none').addClass('alert-danger').text('Failed to update profile.').show();
                }
            },
            complete: function() {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                setTimeout(() => alertBox.fadeOut('slow', function(){ $(this).addClass('d-none').show(); }), 3000);
            }
        });
    });
});
