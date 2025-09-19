<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo plugin_dir_url(__FILE__) . '../../assets/css/donor-dashboard.css'; ?>">
    <title>Donation Details #<?php echo $donation->id; ?></title>
</head>
<!-- <pre><?php print_r($donation); ?></pre> -->

<body>
    <?php
    // Fetch device details for this donation
    global $wpdb;
    $device_table = $wpdb->prefix . 'donated_device_details';
    $device_details = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $device_table WHERE donation_id = %d ORDER BY id ASC",
        $donation->id
    ));
    ?>

    <div class="phone-donation-container">
        <div class="phone-donation-header">
            <h1>Donation Details #<?php echo $donation->id; ?></h1>
            <a href="<?php echo esc_url(wp_get_referer() ?: home_url()); ?>" class="back-button">
                &larr; Back to Dashboard
            </a>
        </div>

        <h2>Personal Information</h2>
        <div class="details-section">
            <?php if (!empty($donation->first_name) || !empty($donation->last_name)): ?>
                <div class="detail-row">
                    <span class="detail-label">Name:</span>
                    <span class="detail-value"><?php echo esc_html(trim($donation->first_name . ' ' . $donation->last_name)); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($donation->email)): ?>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo esc_html($donation->email); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($donation->phone)): ?>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value"><?php echo esc_html($donation->phone); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($donation->street_address) || !empty($donation->city) || !empty($donation->state) || !empty($donation->postal_code)): ?>
                <div class="detail-row">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value">
                        <?php echo esc_html($donation->street_address); ?><br>
                        <?php echo esc_html(trim($donation->city . ', ' . $donation->state . ' ' . $donation->postal_code)); ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if (!empty($donation->donation_type)): ?>
                <div class="detail-row">
                    <span class="detail-label">Donation Type:</span>
                    <span class="detail-value"><?php echo esc_html(ucwords(str_replace('_', ' ', $donation->donation_type))); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($donation->status)): ?>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value"><?php echo esc_html(ucfirst($donation->status)); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($donation->submission_date)): ?>
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value"><?php echo date('M j, Y g:i a', strtotime($donation->submission_date)); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($donation->donation_type === 'drop_off_location'): ?>
            <h2>Drop-off Location Details</h2>
            <div class="details-section">
                <?php if (!empty($donation->location_name)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Location Name:</span>
                        <span class="detail-value"><?php echo esc_html($donation->location_name); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->location_phone)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Remarks:</span>
                        <span class="detail-value"><?php echo esc_html($donation->location_phone); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->boxes_requested)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Boxes Requested:</span>
                        <span class="detail-value"><?php echo esc_html($donation->boxes_requested); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->business_hours)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Business Hours:</span>
                        <span class="detail-value"><?php echo esc_html($donation->business_hours); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->is_apo)): ?>
                    <div class="detail-row">
                        <span class="detail-label">APO Location:</span>
                        <span class="detail-value"><?php echo $donation->is_apo ? 'Yes' : 'No'; ?></span>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($donation->donation_type === 'phone'): ?>
            <h2>Phone Donation Details</h2>
            <div class="details-section">
                <?php if (!empty($donation->device_quantity)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Device Quantity:</span>
                        <span class="detail-value"><?php echo esc_html($donation->device_quantity); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->pay_shipping)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Willing to Pay Shipping:</span>
                        <span class="detail-value"><?php echo esc_html($donation->pay_shipping); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->cpfs_shipping)): ?>
                    <div class="detail-row">
                        <span class="detail-label">CPFS Shipping:</span>
                        <span class="detail-value"><?php echo esc_html($donation->cpfs_shipping); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->pickup_address)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Pickup Address:</span>
                        <span class="detail-value"><?php echo nl2br(esc_html($donation->pickup_address)); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Device Details Section -->
            <?php if (!empty($device_details)): ?>
                <h2>Device Details</h2>
                <div class="details-section">
                    <?php foreach ($device_details as $index => $device): ?>
                        <div class="device-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; background-color: #f9f9f9;">
                            <h3 style="margin-top: 0; color: #333; font-size: 16px;">Device #<?php echo ($index + 1); ?></h3>

                            <?php if (!empty($device->device_type)): ?>
                                <div class="detail-row">
                                    <span class="detail-label">Device Type:</span>
                                    <span class="detail-value"><?php echo esc_html($device->device_type); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($device->device_brand)): ?>
                                <div class="detail-row">
                                    <span class="detail-label">Device Brand:</span>
                                    <span class="detail-value"><?php echo esc_html($device->device_brand); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($device->device_model)): ?>
                                <div class="detail-row">
                                    <span class="detail-label">Device Model:</span>
                                    <span class="detail-value"><?php echo esc_html($device->device_model); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($device->manufacture_year)): ?>
                                <div class="detail-row">
                                    <span class="detail-label">Manufacture Year:</span>
                                    <span class="detail-value"><?php echo esc_html($device->manufacture_year); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($device->quantity)): ?>
                                <div class="detail-row">
                                    <span class="detail-label">Quantity:</span>
                                    <span class="detail-value"><?php echo esc_html($device->quantity); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- Fallback: Show device details from main table if no separate device records exist -->
                <?php if (!empty($donation->device_type)): ?>
                    <h2>Device Details</h2>
                    <div class="details-section">
                        <div class="detail-row">
                            <span class="detail-label">Device Type:</span>
                            <span class="detail-value"><?php echo esc_html($donation->device_type); ?></span>
                        </div>
                        <?php if (!empty($donation->device_brand)): ?>
                            <div class="detail-row">
                                <span class="detail-label">Device Brand:</span>
                                <span class="detail-value"><?php echo esc_html($donation->device_brand); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($donation->device_model)): ?>
                            <div class="detail-row">
                                <span class="detail-label">Device Model:</span>
                                <span class="detail-value"><?php echo esc_html($donation->device_model); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($donation->manufacture_year)): ?>
                            <div class="detail-row">
                                <span class="detail-label">Manufacture Year:</span>
                                <span class="detail-value"><?php echo esc_html($donation->manufacture_year); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        <?php elseif ($donation->donation_type === 'welcome_kit'): ?>
            <h2>Welcome Kit Details</h2>
            <div class="details-section">
                <?php if (!empty($donation->welcome_kit_location)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Location:</span>
                        <span class="detail-value"><?php echo esc_html($donation->welcome_kit_location); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->welcome_kit_address_type)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Address Type:</span>
                        <span class="detail-value"><?php echo esc_html($donation->welcome_kit_address_type); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->{'welcome_kit_quantity'})): ?>
                    <div class="detail-row">
                        <span class="detail-label">Number of Kits Requested:</span>
                        <span class="detail-value"><?php echo esc_html($donation->{'welcome_kit_quantity'}); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->welcome_kit_hours)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Hours:</span>
                        <span class="detail-value"><?php echo esc_html($donation->welcome_kit_hours); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->welcome_kit_instructions)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Instructions:</span>
                        <span class="detail-value"><?php echo esc_html($donation->welcome_kit_instructions); ?></span>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($donation->donation_type === 'money'): ?>
            <h2>Money Donation Details</h2>
            <div class="details-section">
                <?php if (!empty($donation->selected_amount)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Selected Amount:</span>
                        <span class="detail-value"><?php echo '$' . number_format($donation->selected_amount, 2); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->custom_amount)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Custom Amount:</span>
                        <span class="detail-value"><?php echo '$' . number_format($donation->custom_amount, 2); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->cover_fees)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Cover Processing Fees:</span>
                        <span class="detail-value"><?php echo $donation->cover_fees ? 'Yes' : 'No'; ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->monthly_donation)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Monthly Donation:</span>
                        <span class="detail-value"><?php echo $donation->monthly_donation ? 'Yes' : 'No'; ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($donation->payment_method)): ?>
                    <div class="detail-row">
                        <span class="detail-label">Payment Method:</span>
                        <span class="detail-value"><?php echo esc_html($donation->payment_method); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($donation->additional_notes)): ?>
            <div class="details-section">
                <h2>Additional Notes</h2>
                <div class="detail-notes">
                    <?php echo wpautop(esc_html($donation->additional_notes)); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>