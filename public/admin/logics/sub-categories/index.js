$('#create-sub-category').on('submit', function(e) {
    e.preventDefault();

    // Clear messages
    $('.error').html('');
    $('.success').html('');
    $('.general_error').html('');
 
    const form = $(this)[0]; // get DOM element
    const formData = new FormData(form); // create FormData object from form
  const submitButton = $(this).find('button[type="submit"]');
    submitButton.prop('disabled', true).text('Please wait...');
    $.ajax({
            url: saveCategoryUrl, // or use route
        type: "POST",
        data: formData,
        contentType: false,  // Don't set content type manually
        processData: false,  // Prevent jQuery from processing data
        cache: false,
        success: function(response) {
     
            
            $('#create-sub-category')[0].reset();
 
 
             
            if (response.redirect) {
            window.location.href = response.redirect;
            }

        },
        error: function(xhr) {
            const response = xhr.responseJSON;
    
        // Check if the error response includes your JSON error structure.
        if (xhr.status === 422 && xhr.responseJSON) {
            Swal.fire({
                icon: 'error',
                title: xhr.responseJSON.title,
                html: xhr.responseJSON.message, // .html to use HTML markup
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Upload Error',
                text: 'An unexpected error occurred. Please try again.',
            });
        }
    
            if (xhr.status === 422) {
                // Laravel validation errors
                if (response && response.errors) {
                    for (let field in response.errors) {
                        $('.' + field + '_error').html(response.errors[field][0]);
                    }
                }

                $('.general_error').html(response.message || 'Please correct the highlighted errors.');

            } else if (xhr.status === 401) {
                $('.general_error').html(response.message || 'Invalid email or password.');

                if (response && response.errors) {
                    for (let field in response.errors) {
                        $('.' + field + '_error').html(response.errors[field][0]);
                    }
                }

            } else if (xhr.status === 419) {
                window.location.reload();
                $('.general_error').html('Session expired. Please refresh the page and try again.');

            } else {
                $('.general_error').html('An unexpected error occurred. Please try again later.');
            }
        },
         complete: function() {
            submitButton.prop('disabled', false).text('Submit');
        }
    });
});

