// /**
//  * ShipEngine Frontend JS
//  * Uses delegated events and .off().on() to avoid duplicate bindings.
//  */
jQuery(document).ready(function($) {

    // Helper to show result
    function showResult(selector, success, content) {
        var container = $(selector);
        container.show();
        container.removeClass('success error');
        container.addClass(success ? 'success' : 'error');
        container.html(content);
    }

    // New handler for the combined form
    $(document).off('submit.shipengine', '#shipengine-combined-form').on('submit.shipengine', '#shipengine-combined-form', function(e) {
        e.preventDefault();
        handleCombinedFormSubmit($(this), 'shipengine_create_shipment_and_label', '#shipengine-combined-result');
    });


    function handleCombinedFormSubmit($form, action, resultSelector) {
        // Prevent multiple submissions
        if ($form.data('processing')) {
            return;
        }

        $form.data('processing', true);
        var $btn = $form.find('.shipengine-submit-btn');
        var originalText = $btn.text();
        $btn.prop('disabled', true).text('Processing...');

        // Clear previous results
        showResult(resultSelector, false, '');

        var formData = $form.serialize();

        // Check if the global shipengine_ajax object exists and contains the nonce
        if (typeof shipengine_ajax !== 'undefined' && shipengine_ajax.nonce) {
            // Append the nonce directly to the form data
            formData += '&_wpnonce=' + shipengine_ajax.nonce;
        }

        $.ajax({
            url: shipengine_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=' + action,
            dataType: 'json',
            success: function(resp) {
                if (resp.success) {
                    var shipmentId = resp.data.shipment_id;
                    var labelUrl = resp.data.label_download?.href;
                    var resultHtml = '<h3>Success!</h3>';
                    resultHtml += '<p>Shipment created with ID: <code>' + shipmentId + '</code></p>';
                    if (labelUrl) {
                        resultHtml += '<p>Label created. <a href="' + labelUrl + '" target="_blank" class="shipengine-download-link">Download Label</a></p>';
                    }
                    showResult(resultSelector, true, resultHtml);
                } else {
                    showResult(resultSelector, false, '<pre>Error: ' + (resp.data || 'Unknown error') + '</pre>');
                }
            },
            error: function(xhr, status, error) {
                var body = xhr.responseText ? JSON.parse(xhr.responseText).data : 'No response from server.';
                showResult(resultSelector, false, '<pre>Error: ' + xhr.status + ' - ' + body + '</pre>');
            },
            complete: function() {
                $form.data('processing', false);
                $btn.prop('disabled', false).text(originalText);
            }
        });
    }

    // Dashboard loading logic (unchanged)
    function loadDashboard() {
        $.post(shipengine_ajax.ajax_url, {
            action: 'shipengine_get_shipments',
            _wpnonce: shipengine_ajax.nonce
        }, function(resp) {
            var $body = $('#shipengine-dashboard-body');
            $body.empty();

            if (resp.success && resp.data.length) {
                $.each(resp.data, function(i, row) {
                    $body.append(
                        '<tr>' +
                          '<td>'+row.shipment_id+'</td>' +
                          '<td>'+row.service_code+'</td>' +
                          '<td>'+row.from_name+'</td>' +
                          '<td>'+row.to_name+'</td>' +
                          '<td>'+row.status+'</td>' +
                          '<td>'+(row.label_url ? '<a href="'+row.label_url+'" target="_blank">Download</a>' : '-')+'</td>' +
                        '</tr>'
                    );
                });
            } else {
                $body.append('<tr><td colspan="6">No shipments found.</td></tr>');
            }
        });
    }

    // Call this if a dashboard shortcode exists on the page
    if ($('#shipengine-dashboard-body').length) {
        loadDashboard();
    }
});
