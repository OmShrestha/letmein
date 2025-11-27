let url = $('#appointmentForm').data('url');
$(document).ready(function () {
    console.log('hello');
    $('#appointmentForm').on('submit', function (e) {
    e.preventDefault();

    let form = $(this);
    let formData = form.serialize();
    let responseBox = $('#responseMessage');

    responseBox.html('<span class="text-info">Submitting...</span>');

    $.ajax({
        url: url,
        method: "POST",
        data: formData,
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // ✅ Important for Laravel POSTs
        },
        success: function (res) {
            if (res.success) {
                responseBox.html('<span class="text-success">' + res.message + '</span>');
                form[0].reset();
            } else {
                responseBox.html('<span class="text-danger">Something went wrong. Try again.</span>');
            }
        },
        error: function (xhr) {
            let errorMsg = 'Something went wrong.';
            if (xhr.responseJSON?.errors) {
                errorMsg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join('<br>');
            } else if (xhr.responseJSON?.message) {
                errorMsg = xhr.responseJSON.message;
            }
            responseBox.html('<span class="text-danger">' + errorMsg + '</span>');
        }
    });
});
});