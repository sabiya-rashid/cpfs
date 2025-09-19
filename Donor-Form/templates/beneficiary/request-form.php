     <div class="aseef-form-wrapper">
         <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
             <div class="heading-User-form-details">
                 <h2>User Form Details #<?php echo esc_html($submission_id); ?></h2>

                 <div class="flex">
                     <p>
                         Submitted On:
                     </p>

                     <div class="submission-status <?php echo esc_attr($submission->status); ?>">
                         <?php
                            printf(
                                __('Current Status: %s'),
                                '<strong>' . esc_html(ucfirst($submission->status)) . '</strong>'
                            );
                            ?>
                     </div>

                 </div>
             </div>

             <p class="details-heading">
                 Personal Details
             </p>
             <?php wp_nonce_field('my_plugin_edit_submission', 'my_plugin_edit_submission_nonce'); ?>
             <input type="hidden" name="action" value="my_plugin_edit_submission">
             <input type="hidden" name="id" value="<?php echo esc_attr($submission_id); ?>">


             <?php
                // First, check if we have at least 8 items for the first section
                $firstSectionFields = array_slice($user_data, 0, 8, true);
                $remainingFields = array_slice($user_data, 8, null, true);


                echo "<script>console.log('First Section:', " . json_encode($firstSectionFields) . ");</script>";
                echo "<script>console.log('Remaining Section:', " . json_encode($remainingFields) . ");</script>";
                ?>

             <!-- First section with specific grid layout -->
             <div class="form-section first-section-grid">

                 <?php
                    $count = 1;
                    foreach ($firstSectionFields as $key => $value): ?>
                     <div class="form-field pos-<?php echo $count; ?>">
                         <label><?php echo esc_html(ucwords(str_replace('_', ' ', $key))); ?></label>
                         <?php if ($key === 'dd214'): ?>
                             <a href="<?php echo esc_url($value); ?>" target="_blank">View Document</a>
                             <input type="hidden" name="user_data[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>">
                         <?php else: ?>
                             <input type="text" name="user_data[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>">
                         <?php endif; ?>
                     </div>
                     <?php $count++; ?>
                 <?php endforeach; ?>
             </div>
             <?php
                $serviceType = strtolower($user_data['service_type'] ?? '');

                $allowedFieldsByService = [
                    'phone request' => [
                        'service_type',
                        'DateOfBirth',
                        'SSN',
                        'ProgramID',
                        'ReferenceCharity',
                        'sponsor',
                        'years_served_branch',
                        'self_declared_income',
                        'income_program',
                        'type_of_discharge',
                        'dd214_explanation',
                        'dd214',
                    ],
                    'calling card request' => [
                        'service_type',
                        'money',
                        'address_type',
                    ],
                    'helping hero request' => [
                        'service_type',
                        'help_card_quantity',
                        'help_description',
                    ]
                ];


                // Filter $remainingFields based on allowed fields for current service type
                if (isset($allowedFieldsByService[$serviceType])) {
                    $allowedKeysLower = array_map('strtolower', $allowedFieldsByService[$serviceType]);
                    $remainingFields = array_filter(
                        $remainingFields,
                        fn($key) => in_array(strtolower($key), $allowedKeysLower),
                        ARRAY_FILTER_USE_KEY
                    );
                }

                //    Second section 
                if (!empty($remainingFields)): ?>
                 <h2 class="details-heading">Professional Details</h2>
                 <div class="form-section professional-grid">
                     <?php
                        $profCount = 1;
                        foreach ($remainingFields as $key => $value): ?>
                         <div class="form-field prof-pos-<?php echo $profCount; ?>">
                             <label><?php echo esc_html(ucwords(str_replace('_', ' ', $key))); ?></label>
                             <?php if ($key === 'dd214'): ?>
                                 <a href="<?php echo esc_url($value); ?>" target="_blank">View Document</a>
                                 <input type="hidden" name="user_data[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>">
                             <?php else: ?>
                                 <input type="text" name="user_data[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>">
                             <?php endif; ?>
                         </div>
                         <?php $profCount++; ?>
                     <?php endforeach; ?>
                 </div>
             <?php endif; ?>



             <?php if ($submission->status === "approved"): ?>
                 <p class="details-heading">
                     Add Additional Details (<?php echo esc_html(ucfirst($service_type)); ?> Service)
                 </p>
                 <div class="form-section parent">
                     <?php
                        $grid_classes = [
                            'div1',
                            'div2',
                            'div3',
                            'div4',
                            'div5',
                            'div6',
                            'div7',
                            'div8',
                            'div9',
                            'div10',
                            'div11',
                            'div12',
                            'div13',
                            'div14'
                        ];
                        $i = 0;
                        foreach ($additional_fields as $key => $value):
                            // Get the appropriate class, or use default if we run out of predefined classes
                            $class = isset($grid_classes[$i]) ? $grid_classes[$i] : '';
                            $i++;
                        ?>
                         <div class="form-field <?php echo esc_attr($class); ?>">
                             <label><?php echo esc_html($key); ?></label>
                             <input type="text" name="additional_fields[<?php echo esc_attr($key); ?>]"
                                 value="<?php echo esc_attr($value); ?>">
                         </div>
                     <?php endforeach; ?>
                 <?php endif ?>
                 </div>

                 <div class="form-actions">
                     <?php
                        // Show Save only when already approved or already rejected:
                        if (in_array($submission->status, ['approved', 'rejected'], true)): ?>

                         <!-- Save Button -->
                         <button type="submit" name="action_type" value="save" class="btn btn-primary" id="saveButton">
                             Save Changes
                         </button>

                         <div id="popupOverlay" class="popup-overlay"></div>

                         <!-- Enhanced popup with better styling -->
                         <div id="savePopup" class="popup">
                             <h3 class="popup-title">Save Changes?</h3>
                             <p class="popup-message">Your changes will be permanently saved. Are you sure you want to continue?
                             </p>
                             <div class="btn-container">
                                 <button id="closePopup" class="btn btn-primary" type="button">Ok</button>
                                 <button id="popUpButton" class="btn btn-secondary" type="button">Cancel</button>
                             </div>
                         </div>

                         <script>
                             document.getElementById('saveButton').addEventListener('click', function(event) {
                                 event.preventDefault();
                                 document.getElementById('savePopup').style.display = 'block';
                                 document.getElementById('popupOverlay').style.display = 'block';
                             });

                             document.getElementById('closePopup').addEventListener('click', function(event) {
                                 event.preventDefault();

                                 // Select ONLY your plugin form (target by action="admin-post.php")
                                 const form = document.querySelector('form[action*="admin-post.php"]');
                                 if (!form) {
                                     console.error("❌ Could not find plugin form");
                                     return;
                                 }

                                 // Force action_type to "save"
                                 let actionInput = form.querySelector('input[name="action_type"]');
                                 if (!actionInput) {
                                     actionInput = document.createElement('input');
                                     actionInput.type = 'hidden';
                                     actionInput.name = 'action_type';
                                     actionInput.value = 'save';
                                     form.appendChild(actionInput);
                                 } else {
                                     actionInput.value = 'save';
                                 }

                                 // Debug – log payload before submit
                                 const fd = new FormData(form);
                                 for (let [key, value] of fd.entries()) {
                                     console.log("📦", key, "=", value);
                                 }

                                 console.log("✅ Submitting plugin form");
                                 form.submit();
                             });

                             // Cancel button closes popup
                             document.getElementById('popUpButton').addEventListener('click', function(event) {
                                 event.preventDefault();
                                 document.getElementById('savePopup').style.display = 'none';
                                 document.getElementById('popupOverlay').style.display = 'none';
                             });

                             document.addEventListener("DOMContentLoaded", function() {
                                 // Check if the section is rendered (i.e., only when status is 'approved')
                                 const detailsHeading = document.querySelector(".div14");

                                 if (detailsHeading) {
                                     // Give the browser time to fully render it (optional but safer)
                                     setTimeout(() => {
                                         detailsHeading.scrollIntoView({
                                             behavior: "smooth"
                                         });
                                     }, 300);
                                 }
                             });
                         </script>

                     <?php
                        // Otherwise (i.e. status is 'pending'), show Approve + Reject:
                        elseif ($submission->status === 'pending'): ?>
                         <div class="margin">
                             <!-- <button type="submit" name="action_type" value="approve" class="btn inVIEW btn-primary">
                                 <?php //esc_html_e('Approve Submission'); 
                                    ?>
                             </button>
                             <button type="submit" name="action_type" value="reject" class="btn btn-secondary">
                                 <?php //esc_html_e('Reject Submission'); 
                                    ?>
                             </button> -->
                             <button type="submit" name="action_type" value="approve" class="btn btn-primary">
                                 Approve Submission
                             </button>
                             <button type="submit" name="action_type" value="reject" class="btn btn-secondary">
                                 Reject Submission
                             </button>
                         <?php endif; ?>

                         <a href="<?php echo esc_url(get_permalink()); ?>" class="btn btn-secondary">
                             <?php esc_html_e('Cancel'); ?>
                         </a>

                         </div>
                 </div>
         </form>

     </div>
     <?php wp_footer(); ?>