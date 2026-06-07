const Validation = {
    showError: function(formId, message) {
        const alertBox = $(`#${formId}`).parent().find('.alert');
        alertBox.removeClass('alert-success d-none').addClass('alert-danger').html(message).show();
    },
    showSuccess: function(formId, message) {
        const alertBox = $(`#${formId}`).parent().find('.alert');
        alertBox.removeClass('alert-danger d-none').addClass('alert-success').html(message).show();
    },
    hideAlert: function(formId) {
        const alertBox = $(`#${formId}`).parent().find('.alert');
        alertBox.addClass('d-none').hide();
    },
    validateEmail: function(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
};
