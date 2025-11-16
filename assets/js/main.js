// Main JavaScript file for Transport Management System

$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    $('.alert').delay(5000).fadeOut('slow');
    
    // Confirm delete actions
    $('.confirm-delete').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
            return false;
        }
    });
    
    // Form validation
    $('form').on('submit', function(e) {
        const form = $(this);
        if (form[0].checkValidity() === false) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.addClass('was-validated');
    });
    
    // Phone number formatting
    $('#phone').on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        if (value.startsWith('254')) {
            value = '0' + value.substring(3);
        }
        $(this).val(value);
    });
    
    // Real-time form updates
    $('input[type="number"]').on('input', function() {
        $(this).val($(this).val().replace(/[^0-9.]/g, ''));
    });
});

// AJAX helper function
function makeAjaxRequest(url, method, data, successCallback, errorCallback) {
    $.ajax({
        url: url,
        method: method,
        data: data,
        dataType: 'json',
        success: function(response) {
            if (successCallback) successCallback(response);
        },
        error: function(xhr, status, error) {
            if (errorCallback) {
                errorCallback(xhr, status, error);
            } else {
                alert('An error occurred: ' + error);
            }
        }
    });
}

// Update trip status
function updateTripStatus(tripId, status) {
    makeAjaxRequest(
        BASE_URL + '/api/tracking.php',
        'POST',
        { trip_id: tripId, status: status },
        function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert(response.message || 'Failed to update status');
            }
        }
    );
}

// Calculate distance (placeholder - would integrate with Google Maps API)
function calculateDistance(origin, destination, callback) {
    // This would typically use Google Maps Distance Matrix API
    // For now, return a placeholder
    if (callback) callback(0);
}

