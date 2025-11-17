$('#login').on('submit', function(e) {
    e.preventDefault();

    // Clear all messages
    $('.error').html('');
    $('.success').html('');
    $('.general_error').html('');

    const form = $(this);

    $.ajax({
        url: "submit-form", // or use: "{{ route('login.submit') }}"
        type: "POST",
        data: form.serialize(),
        success: function(response) {
            $('.success').html(response.message);
            $('#login')[0].reset();

            // Optional: Redirect if provided
            if (response.redirect) {
                      window.location.href = "";
 
            }
        },
        error: function(xhr) {
            console.error('Login error:', xhr);

            const response = xhr.responseJSON;

            if (xhr.status === 422) {
                // ✅ Validation errors (Laravel)
                if (response && response.errors) {
                    for (let field in response.errors) {
                        if ($('.' + field + '_error').length) {
                            $('.' + field + '_error').html(response.errors[field][0]);
                        }
                    }
                }

                $('.general_error').html(response.message || 'Please correct the highlighted errors.');

            } else if (xhr.status === 401) {
                // ✅ Unauthorized (wrong credentials)
                if (response && response.message) {
                    $('.general_error').html(response.message);
                } else {
                    $('.general_error').html('Invalid email or password.');
                }

                // Also handle field-level errors, if returned
                if (response && response.errors) {
                    for (let field in response.errors) {
                        if ($('.' + field + '_error').length) {
                            $('.' + field + '_error').html(response.errors[field][0]);
                        }
                    }
                }

            } else if (xhr.status === 419) {
                // ✅ CSRF token mismatch / session expired
                            window.location.reload();
                $('.general_error').html('Session expired. Please refresh the page and try again.');

            } else {
                // ✅ Other unexpected errors (500, network, etc.)
                $('.general_error').html('An unexpected error occurred. Please try again later.');
            }
        }
    });
});
