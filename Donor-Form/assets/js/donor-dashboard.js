document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.phone-donations-nav-tab');
    const exportButton = document.getElementById('export-button');

    const labels = {
        'drop_off_location': 'Drop-off Donations',
        'phone': 'Phone Donations',
        'money': 'Money Donations',
        'welcome_kit': 'Welcome Kit Donations'
    };

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            const selectedTab = this.getAttribute('data-tab');

            // Set export button function
            exportButton.setAttribute('onclick', `phoneDonationsExport('${selectedTab}')`);

            // Set export button label
            exportButton.innerHTML = ` <img src="http://cellphonefostg.wpenginepowered.com/wp-content/uploads/2025/07/download.svg" alt="🔻"> Export ${labels[selectedTab] || 'Donations'}`;

            // Switch active class
            tabButtons.forEach(btn => btn.classList.remove('phone-donations-nav-tab-active'));
            this.classList.add('phone-donations-nav-tab-active');
        });
    });
});

function exportDonations(type) {
    const nonce = "<?php echo wp_create_nonce('phone_donations_nonce'); ?>";
    const url = "<?php echo admin_url('admin-ajax.php'); ?>" +
        "?action=export_donations" +
        "&donation_type=" + encodeURIComponent(type) +
        "&nonce=" + nonce;

    window.location.href = url;
}


document.querySelectorAll('.phone-donations-nav-tab').forEach(button => {
    button.addEventListener('click', function () {
        const selectedTab = this.getAttribute('data-tab');

        // Update active tab button styles
        document.querySelectorAll('.phone-donations-nav-tab').forEach(btn => {
            btn.classList.toggle('phone-donations-nav-tab-active', btn === this);
        });

        // Show the selected tab content, hide others
        document.querySelectorAll('.phone-donations-tab-content .tab-pane').forEach(pane => {
            pane.style.display = (pane.getAttribute('data-tab') === selectedTab) ? 'block' : 'none';
        });
    });
});


jQuery(document).ready(function ($) {
    // Handle status changes
    $(document).on('change', '.phone-donations-status-select', function () {
        const donationId = $(this).data('id');
        const newStatus = $(this).val();
        const selectElement = $(this);

        selectElement.prop('disabled', true);

        $.ajax({
            url: phone_donations_ajax.ajax_url,
            method: 'POST',
            data: {
                action: 'update_donation_status',
                donation_id: donationId,
                status: newStatus,
                nonce: phone_donations_ajax.nonce
            },
            success: function (response) {
                if (response.success) {
                    phoneDonationsShowNotice('Status updated successfully', 'success');
                    selectElement.data('previous-value', newStatus);
                } else {
                    phoneDonationsShowNotice('Failed to update status', 'error');
                    // Reset select to previous value
                    selectElement.val(selectElement.data('previous-value'));
                }
            },
            error: function () {
                phoneDonationsShowNotice('Error updating status', 'error');
                selectElement.val(selectElement.data('previous-value'));
            },
            complete: function () {
                selectElement.prop('disabled', false);
            }
        });
    });

    // Store initial value of select elements
    $('.phone-donations-status-select').each(function () {
        $(this).data('previous-value', $(this).val());
    });

    // Handle donation deletion
    $(document).on('click', '.phone-donations-delete-donation', function (e) {
        e.preventDefault();

        if (!confirm('Are you sure you want to delete this donation? This action cannot be undone.')) {
            return;
        }

        const donationId = $(this).data('id');
        const row = $(this).closest('tr');

        row.addClass('phone-donations-loading');

        $.ajax({
            url: phone_donations_ajax.ajax_url,
            method: 'POST',
            data: {
                action: 'delete_donation',
                donation_id: donationId,
                nonce: phone_donations_ajax.nonce
            },
            success: function (response) {
                if (response.success) {
                    row.fadeOut(300, function () {
                        $(this).remove();
                    });
                    phoneDonationsShowNotice('Donation deleted successfully', 'success');
                } else {
                    phoneDonationsShowNotice('Failed to delete donation', 'error');
                    row.removeClass('phone-donations-loading');
                }
            },
            error: function () {
                phoneDonationsShowNotice('Error deleting donation', 'error');
                row.removeClass('phone-donations-loading');
            }
        });
    });

    // Handle view details
    $(document).on('click', '.phone-donations-view-details', function (e) {
        e.preventDefault();
        const donationId = $(this).data('id');
        phoneDonationsShowDetails(donationId);
    });

    // Modal close functionality
    $(document).on('click', '.phone-donations-close', function () {
        $('.phone-donations-modal').hide();
    });

    // Close modal when clicking outside
    $(window).on('click', function (e) {
        if ($(e.target).hasClass('phone-donations-modal')) {
            $('.phone-donations-modal').hide();
        }
    });

    // Close modal on Escape key
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            $('.phone-donations-modal').hide();
        }
    });
});

/**
 * Export donations function
 */
function phoneDonationsExport(type = null) {
    if (typeof phone_donations_ajax === 'undefined') {
        alert("Ajax object not found. Make sure wp_localize_script is loaded.");
        return;
    }
    const button = event.target;
    const originalText = button.textContent;

    button.classList.add('phone-donations-export-loading');
    button.textContent = 'Exporting...';
    button.disabled = true;

    // Create a download link instead of form submission
    const exportUrl = new URL(phone_donations_ajax.ajax_url);
    exportUrl.searchParams.append('action', 'export_donations');
    exportUrl.searchParams.append('nonce', phone_donations_ajax.nonce);
    exportUrl.searchParams.append('donation_type', type || '');

    // Create a temporary iframe for the download
    const iframe = document.createElement('iframe');
    iframe.style.display = 'none';
    iframe.src = exportUrl.toString();
    document.body.appendChild(iframe);

    // Reset button after a delay
    setTimeout(() => {
        button.classList.remove('phone-donations-export-loading');
        button.textContent = originalText;
        button.disabled = false;
        document.body.removeChild(iframe);
    }, 2000);
}

/**
 * Show donation details in modal
 */
function phoneDonationsShowDetails(donationId) {
    // Show loading state
    $('#phone-donations-modal-content').html('<div class="phone-donations-loading"></div>');
    $('.phone-donations-modal').show();

    // Fetch detailed donation data via AJAX
    jQuery.ajax({
        url: phone_donations_ajax.ajax_url,
        method: 'POST',
        data: {
            action: 'get_donation_details',
            donation_id: donationId,
            nonce: phone_donations_ajax.nonce
        },
        success: function (response) {
            if (response.success) {
                const donation = response.data;
                const modalContent = phoneDonationsGenerateModalContent(donation);
                $('#phone-donations-modal-content').html(modalContent);
            } else {
                $('#phone-donations-modal-content').html('<div class="phone-donations-error">Failed to load donation details</div>');
            }
        },
        error: function () {
            $('#phone-donations-modal-content').html('<div class="phone-donations-error">Error loading donation details</div>');
        }
    });
}

/**
 * Generate modal content based on donation data
 */
function phoneDonationsGenerateModalContent(donation) {
    let content = `
                <div class="detail-group">
                    <h4>Personal Information</h4>
                    <div class="detail-item">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value">${donation.first_name} ${donation.last_name}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">${donation.email}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value">${donation.phone}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value">${donation.street_address}, ${donation.city}, ${donation.state} ${donation.postal_code}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Donation Type:</span>
                        <span class="detail-value">${donation.donation_type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">${donation.status.charAt(0).toUpperCase() + donation.status.slice(1)}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date:</span>
                        <span class="detail-value">${new Date(donation.submission_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</span>
                    </div>
                </div>
            `;

    // Add type-specific details
    if (donation.donation_type === 'drop_off_location') {
        content += `
                    <div class="detail-group">
                        <h4>Drop-off Location Details</h4>
                        <div class="detail-item">
                            <span class="detail-label">Location Name:</span>
                            <span class="detail-value">${donation.location_name || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Location Phone:</span>
                            <span class="detail-value">${donation.location_phone || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Boxes Requested:</span>
                            <span class="detail-value">${donation.boxes_requested || '0'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Business Hours:</span>
                            <span class="detail-value">${donation.business_hours || 'N/A'}</span>
                        </div>
                    </div>
                `;
    } else if (donation.donation_type === 'phone') {
        content += `
                    <div class="detail-group">
                        <h4>Device Details</h4>
                        <div class="detail-item">
                            <span class="detail-label">Device Type:</span>
                            <span class="detail-value">${donation.device_type || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Device Brand:</span>
                            <span class="detail-value">${donation.device_brand || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Device Model:</span>
                            <span class="detail-value">${donation.device_model || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Quantity:</span>
                            <span class="detail-value">${donation.device_quantity || '1'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Manufacture Year:</span>
                            <span class="detail-value">${donation.manufacture_year || 'N/A'}</span>
                        </div>
                    </div>
                `;
    } else if (donation.donation_type === 'money') {
        const amount = donation.selected_amount || donation.custom_amount || '0';
        content += `
                    <div class="detail-group">
                        <h4>Donation Details</h4>
                        <div class="detail-item">
                            <span class="detail-label">Amount:</span>
                            <span class="detail-value">$${parseFloat(amount).toFixed(2)}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Monthly Donation:</span>
                            <span class="detail-value">${donation.monthly_donation ? 'Yes' : 'No'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Payment Method:</span>
                            <span class="detail-value">${donation.payment_method || 'N/A'}</span>
                        </div>
                    </div>
                `;
    } else if (donation.donation_type === 'welcome_kit') {
        content += `
                    <div class="detail-group">
                        <h4>Welcome Kit Details</h4>
                        <div class="detail-item">
                            <span class="detail-label">Location:</span>
                            <span class="detail-value">${donation.Welcome_kit_location || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Address Type:</span>
                            <span class="detail-value">${donation.Welcome_kit_address_type || 'N/A'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Quantity:</span>
                            <span class="detail-value">${donation['Welcome _kit quantity'] || '1'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Hours:</span>
                            <span class="detail-value">${donation.Welcome_kit_hours || 'Not specified'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Instructions:</span>
                            <span class="detail-value">${donation._Welcome_kit_instructions || 'None'}</span>
                        </div>
                    </div>
                `;
    }

    // Add additional notes if available
    if (donation.additional_notes) {
        content += `
                    <div class="detail-group">
                        <h4>Additional Notes</h4>
                        <div class="detail-item">
                            <span class="detail-value">${donation.additional_notes}</span>
                        </div>
                    </div>
                `;
    }

    return content;
}

/**
 * Show notification message
 */
function phoneDonationsShowNotice(message, type = 'success') {
    const notice = jQuery(`
                <div class="notice notice-${type} is-dismissible" style="position: fixed; top: 20px; right: 20px; z-index: 100001;">
                    <p>${message}</p>
                </div>
            `);

    jQuery('body').append(notice);

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        notice.fadeOut(300, function () {
            jQuery(this).remove();
        });
    }, 5000);

    // Allow manual dismiss
    notice.on('click', function () {
        jQuery(this).remove();
    });
}
