<!-- Bootstrap JS -->
<script src="<?php echo BASE_URL; ?>js/bootstrap.bundle.min.js"></script>

<!-- Signature Pad JS -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
<script src="<?php echo BASE_URL; ?>js/signature.js"></script>

<!--
NEW: Add jQuery library from a CDN
-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!--
NEW: Add the dynamic search script
-->
<script>
// Function to handle the admin's "Approve" click
function validateRequest(requestId) {
    if (!confirm('Are you sure you want to approve this request?')) {
        return;
    }

    $.ajax({
        url: '<?php echo BASE_URL; ?>ajax_validate_request.php',
        type: 'POST',
        data: {
            request_id: requestId
        },
        success: function(response) {
            if (response === 'success') {
                // Find the table row for this request
                var row = $('#request-row-' + requestId);
                
                // Update the status cell
                row.find('.status-cell').text('Validated');
                
                // Remove the approve button
                row.find('.approve-btn').remove();
                
                // Add a temporary success highlight
                row.addClass('table-success');
                setTimeout(function() {
                    row.removeClass('table-success');
                }, 2000);
            } else {
                alert('An error occurred while validating the request.');
            }
        }
    });
}

// Existing search functionality
$(document).ready(function() {
    $('#requestSearchInput').on('keyup', function() {
        var searchTerm = $(this).val();
        
        $.ajax({
            url: '<?php echo BASE_URL; ?>ajax_search_requests.php',
            type: 'POST',
            data: {
                searchTerm: searchTerm
            },
            success: function(response) {
                $('#requestsTableBody').html(response);
            },
            error: function() {
                $('#requestsTableBody').html('<tr><td colspan="5" class="text-center text-danger">An error occurred.</td></tr>');
            }
        });
    });
});
</script>

</body>
</html>