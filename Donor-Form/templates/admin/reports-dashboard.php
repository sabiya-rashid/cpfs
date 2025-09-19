<div class="aseef-dashboard">
    <!-- Tabs Navigation -->
    <div class="aseef-tabs">
        <!--<button class="tab-button " data-tab="all">All Requests</button>-->
        <button class="tab-button active" data-tab="phone-requests">Phone Requests (<?php echo count($phone_requests); ?>)</button>
        <button class="tab-button" data-tab="calling-cards">Calling Cards (<?php echo count($calling_card_requests); ?>)</button>
        <button class="tab-button" data-tab="helping-heroes">Helping Heroes (<?php echo count($helping_hero_requests); ?>)</button>
    </div>

    <!-- Shared Summary Cards -->
    <div id="dynamic-summary-cards" class="summary-cards" style="margin: 1rem 0;"></div>

    <!-- All Tab Content -->
    <div id="all" class="tab-content ">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h2>All Submissions</h2>
            <div class="download-dropdown">
                <button id="downloadBtn">Download ▼</button>
                <div id="downloadMenu" class="download-dropdown-menu">
                    <a href="#" id="downloadPDF">PDF</a>
                    <a href="#" onclick="exportCSV();return false;">CSV</a>
                    <a href="#" onclick="exportExcel();return false;">Excel</a>
                </div>
            </div>
        </div>


        <div style="margin-bottom:20px; position:relative;">
            <img decoding="async" style="position:absolute; top:20%; left:10px;"
                src="http://cellphonefostg.wpenginepowered.com/wp-content/uploads/2025/07/search.svg" alt="🔍">
            <input type="text" id="searchInput" placeholder="Search any detail..."
                style="padding:10px 10px 10px 40px;width:100%;max-width:500px;border:1px solid #ccc;border-radius:4px;">
        </div>

        <div class="table-container" style="display:none;">
            <table id="submissionTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Street-1</th>
                        <th>Street-2</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Zip</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <!--<th>Sponsor Type</th>-->
                        <!--<th>Years/Branch</th><th>Income</th><th>Low Income Programs</th><th>Discharge Type</th>-->
                        <!--<th>Discharge Explain</th><th>IEME Code</th><th>New Phone Numbers</th><th>Batch</th>-->
                        <!--<th>Start Date</th><th>Stop Date</th><th>Program</th><th>Phone Service</th>-->
                        <!--<th>Phone Carrier</th><th>Voice</th><th>Texts</th><th>Data</th><th>OEM</th>-->
                        <!--<th>Memory</th><th>Color</th><th>DD214</th>-->
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($records as $index => $sub):
                        $u = json_decode($sub->user_data);
                        $a = json_decode($sub->additional_fields);
                        $service_type = strtolower($u->service_type ?? '');
                    ?>
                        <!--<tr data-service-type="<?= esc_attr($service_type) ?>">-->
                        <tr data-service-type="<?= esc_attr($service_type) ?>"
                            data-status="<?= esc_attr(strtolower($sub->status)) ?>">

                            <td><?= esc_html($index + 1) ?></td>
                            <td><?= esc_html($u->FirstName ?? ''); ?></td>
                            <td><?= esc_html($u->LastName ?? ''); ?></td>
                            <td><?= esc_html($u->Address1 ?? ''); ?></td>
                            <td><?= esc_html($u->Address1 ?? ''); ?></td>
                            <td><?= esc_html($u->City ?? ''); ?></td>
                            <td><?= esc_html($u->State ?? ''); ?></td>
                            <td><?= esc_html($u->ZipCode ?? ''); ?></td>
                            <td><?= esc_html($u->EmailAddress ?? ''); ?></td>
                            <td><?= esc_html($u->PhoneNumber ?? ''); ?></td>
                            <td><?= esc_html($u->service_type ?? ''); ?></td>
                            <td><span
                                    class="badge <?= esc_attr(strtolower($sub->status)); ?>"><?= esc_html(ucfirst($sub->status)); ?></span>
                            </td>
                            <!--<td><?= esc_html($u->Sponsor ?? ''); ?></td>-->
                            <!--<td><?= esc_html($u->years_served_branch ?? ''); ?></td>-->
                            <!--<td><?= esc_html($u->self_declared_income ?? ''); ?></td>-->
                            <!--<td><?= esc_html($u->income_program ?? ''); ?></td>-->
                            <!--<td><?= esc_html($u->type_of_discharge ?? ''); ?></td>-->
                            <!--<td><?= esc_html($u->dd214_explanation ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->{'IEME Code'} ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->{'New Phone Numbers'} ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Batch ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->{'Start Date'} ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->{'Stop Date'} ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Program ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->{'Phone Service'} ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->{'Phone Carrier'} ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Voice ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Texts ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Data ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->OEM ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Memory ?? ''); ?></td>-->
                            <!--<td><?= esc_html($a->Color ?? ''); ?></td>-->
                            <!--<td><a target="_blank" href="<?= esc_url($u->dd214 ?? ''); ?>">View</a></td>-->
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phone Requests Tab Content -->
    <div id="phone-requests" class="tab-content active">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h2>Phone Requests</h2>
            <div class="download-dropdown">
                <button class="downloadBtn" data-tab="phone-requests">Download ▼</button>
                <div class="download-dropdown-menu">
                    <a href="#" class="downloadPDF" data-tab="phone-requests">PDF</a>
                    <a href="#" onclick="exportCSV('phone-requests');return false;">CSV</a>
                    <a href="#" onclick="exportExcel('phone-requests');return false;">Excel</a>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="filtered-table" data-tab="phone-requests">
                <thead>
                    <!--<tr>-->
                    <!--    <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Phone</th>-->
                    <!--    <th>Service Type</th><th>Status</th><th>IEME Code</th><th>Phone Service</th>-->
                    <!--    <th>Phone Carrier</th><th>DD214</th>-->
                    <!--</tr>-->
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Street-1</th>
                        <th>Street-2</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Zip</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date Of Birth</th>
                        <th>SSN</th>
                        <th>Program ID</th>
                        <th>Reference Charity</th>
                        <th>Service Type</th>
                        <th>Sponsor Type</th>
                        <th>Years/Branch</th>
                        <th>Income</th>
                        <th>Low Income Programs</th>
                        <th>Discharge Type</th>
                        <th>Discharge Explain</th>
                        <th>Status</th>
                        <th>IEME Code</th>
                        <th>New Phone Numbers</th>
                        <th>Batch</th>
                        <th>Start Date</th>
                        <th>Stop Date</th>
                        <th>Program</th>
                        <th>Phone Service</th>
                        <th>Phone Carrier</th>
                        <th>Voice</th>
                        <th>Texts</th>
                        <th>Data</th>
                        <th>OEM</th>
                        <th>Memory</th>
                        <th>Color</th>
                        <th>DD214</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $index => $sub):
                        $u = json_decode($sub->user_data);
                        $a = json_decode($sub->additional_fields);
                        $service_type = strtolower($u->service_type ?? '');
                        if (strpos($service_type, 'phone') !== false): ?>
                            <!--<tr>-->
                            <!--    <td><?= esc_html($index + 1) ?></td>-->
                            <!--    <td><?= esc_html($u->FirstName ?? ''); ?></td>-->
                            <!--    <td><?= esc_html($u->LastName ?? ''); ?></td>-->
                            <!--    <td><?= esc_html($u->EmailAddress ?? ''); ?></td>-->
                            <!--    <td><?= esc_html($u->PhoneNumber ?? ''); ?></td>-->
                            <!--    <td><?= esc_html($u->service_type ?? ''); ?></td>-->
                            <!--    <td><span class="badge <?= esc_attr(strtolower($sub->status)); ?>"><?= esc_html(ucfirst($sub->status)); ?></span></td>-->
                            <!--    <td><?= esc_html($a->{'IEME Code'} ?? ''); ?></td>-->
                            <!--    <td><?= esc_html($a->{'Phone Service'} ?? ''); ?></td>-->
                            <!--    <td><?= esc_html($a->{'Phone Carrier'} ?? ''); ?></td>-->
                            <!--    <td><a target="_blank" href="<?= esc_url($u->dd214 ?? ''); ?>">View</a></td>-->
                            <!--</tr>-->
                            <tr data-service-type="<?= esc_attr($service_type) ?>"
                                data-status="<?= esc_attr(strtolower($sub->status)) ?>">

                                <td><?= esc_html($index + 1) ?></td>
                                <td><?= esc_html($u->FirstName ?? ''); ?></td>
                                <td><?= esc_html($u->LastName ?? ''); ?></td>
                                <td><?= esc_html($u->Address1 ?? ''); ?></td>
                                <td><?= esc_html($u->Address1 ?? ''); ?></td>
                                <td><?= esc_html($u->City ?? ''); ?></td>
                                <td><?= esc_html($u->State ?? ''); ?></td>
                                <td><?= esc_html($u->ZipCode ?? ''); ?></td>
                                <td><?= esc_html($u->EmailAddress ?? ''); ?></td>
                                <td><?= esc_html($u->PhoneNumber ?? ''); ?></td>
                                <td><?= esc_html($u->DateOfBirth ?? ''); ?></td>
                                <td><?= esc_html($u->SSN ?? ''); ?></td>
                                <td><?= esc_html($u->ProgramID ?? ''); ?></td>
                                <td><?= esc_html($u->ReferenceCharity ?? ''); ?></td>
                                <td><?= esc_html($u->service_type ?? ''); ?></td>
                                <td><?= esc_html($u->Sponsor ?? ''); ?></td>
                                <td><?= esc_html($u->years_served_branch ?? ''); ?></td>
                                <td><?= esc_html($u->self_declared_income ?? ''); ?></td>
                                <td><?= esc_html($u->income_program ?? ''); ?></td>
                                <td><?= esc_html($u->type_of_discharge ?? ''); ?></td>
                                <td><?= esc_html($u->dd214_explanation ?? ''); ?></td>
                                <td><span
                                        class="badge <?= esc_attr(strtolower($sub->status)); ?>"><?= esc_html(ucfirst($sub->status)); ?></span>
                                </td>
                                <td><?= esc_html($a->{'IEME Code'} ?? ''); ?></td>
                                <td><?= esc_html($a->{'New Phone Numbers'} ?? ''); ?></td>
                                <td><?= esc_html($a->Batch ?? ''); ?></td>
                                <td><?= esc_html($a->{'Start Date'} ?? ''); ?></td>
                                <td><?= esc_html($a->{'Stop Date'} ?? ''); ?></td>
                                <td><?= esc_html($a->Program ?? ''); ?></td>
                                <td><?= esc_html($a->{'Phone Service'} ?? ''); ?></td>
                                <td><?= esc_html($a->{'Phone Carrier'} ?? ''); ?></td>
                                <td><?= esc_html($a->Voice ?? ''); ?></td>
                                <td><?= esc_html($a->Texts ?? ''); ?></td>
                                <td><?= esc_html($a->Data ?? ''); ?></td>
                                <td><?= esc_html($a->OEM ?? ''); ?></td>
                                <td><?= esc_html($a->Memory ?? ''); ?></td>
                                <td><?= esc_html($a->Color ?? ''); ?></td>
                                <!--<td><a target="_blank" href="<?= esc_url($u->dd214 ?? ''); ?>">View</a></td>-->
                                <?php $dd214 = $u->dd214 ?? ''; ?>
                                <td>
                                    <?php if (!empty($dd214)): ?>
                                        <a target="_blank" href="<?= esc_url($dd214); ?>">View</a>
                                    <?php else: ?>
                                        <span
                                            style="color: #999; pointer-events: none; text-decoration: none; cursor: not-allowed;">N/A</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                    <?php endif;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Calling Cards Tab Content -->
    <div id="calling-cards" class="tab-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h2>Calling Cards</h2>
            <div class="download-dropdown">
                <button class="downloadBtn" data-tab="calling-cards">Download ▼</button>
                <div class="download-dropdown-menu">
                    <a href="#" class="downloadPDF" data-tab="calling-cards">PDF</a>
                    <a href="#" onclick="exportCSV('calling-cards');return false;">CSV</a>
                    <a href="#" onclick="exportExcel('calling-cards');return false;">Excel</a>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="filtered-table" data-tab="calling-cards">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <!--<th>Card Quantity</th>-->
                        <th>Cards Requested</th>
                        <th>Address Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $index => $sub):
                        $u = json_decode($sub->user_data);
                        $a = json_decode($sub->additional_fields);
                        $service_type = strtolower($u->service_type ?? '');

                        if (strpos($service_type, 'calling') !== false): ?>

                            <tr data-service-type="<?= esc_attr($service_type) ?>"
                                data-status="<?= esc_attr(strtolower($sub->status)) ?>">

                                <td><?= esc_html($index + 1) ?></td>
                                <td><?= esc_html($u->FirstName ?? ''); ?></td>
                                <td><?= esc_html($u->LastName ?? ''); ?></td>
                                <td><?= esc_html($u->EmailAddress ?? ''); ?></td>
                                <td><?= esc_html($u->PhoneNumber ?? ''); ?></td>
                                <td><?= esc_html($u->service_type ?? ''); ?></td>
                                <td><span
                                        class="badge <?= esc_attr(strtolower($sub->status)); ?>"><?= esc_html(ucfirst($sub->status)); ?></span>
                                </td>
                                <td><?= esc_html($u->card_quantity ?? ''); ?></td>
                                <td><?= esc_html($u->address_type ?? ''); ?></td>
                            </tr>
                    <?php endif;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Helping Heroes Tab Content -->
    <div id="helping-heroes" class="tab-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h2>Helping Heroes</h2>
            <div class="download-dropdown">
                <button class="downloadBtn" data-tab="helping-heroes">Download ▼</button>
                <div class="download-dropdown-menu">
                    <a href="#" class="downloadPDF" data-tab="helping-heroes">PDF</a>
                    <a href="#" onclick="exportCSV('helping-heroes');return false;">CSV</a>
                    <a href="#" onclick="exportExcel('helping-heroes');return false;">Excel</a>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="filtered-table" data-tab="helping-heroes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service Type</th>
                        <th>Total Cost</th>
                        <!--<th>Card Quantity</th>-->
                        <!--<th>Address Type</th>-->
                        <th>Description</th>
                        <th>Status</th>
                        <!--<th>Assistance Type</th><th>Details</th>-->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $index => $sub):
                        $u = json_decode($sub->user_data);
                        $a = json_decode($sub->additional_fields);
                        $service_type = strtolower($u->service_type ?? '');


                        if (strpos($service_type, 'helping') !== false): ?>
                            <tr data-service-type="<?= esc_attr($service_type) ?>"
                                data-status="<?= esc_attr(strtolower($sub->status)) ?>">

                                <td><?= esc_html($index + 1) ?></td>
                                <td><?= esc_html($u->FirstName ?? ''); ?></td>
                                <td><?= esc_html($u->LastName ?? ''); ?></td>
                                <td><?= esc_html($u->EmailAddress ?? ''); ?></td>
                                <td><?= esc_html($u->PhoneNumber ?? ''); ?></td>
                                <td><?= esc_html($u->service_type ?? ''); ?></td>
                                <td><?= esc_html($u->help_card_quantity ?? ''); ?></td>
                                <!--<td><?= esc_html($u->help_address_type ?? ''); ?></td>-->
                                <td><?= esc_html($u->help_description ?? ''); ?></td>
                                <td><span
                                        class="badge <?= esc_attr(strtolower($sub->status)); ?>"><?= esc_html(ucfirst($sub->status)); ?></span>
                                </td>
                                <!--<td><?= esc_html($a->{'Assistance Type'} ?? ''); ?></td>-->
                                <!--<td><?= esc_html($a->Details ?? ''); ?></td>-->
                            </tr>
                    <?php endif;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Include required libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="<?php echo plugins_url('assets/js/form-script.js', dirname(__DIR__, 2) . '/donor-form.php'); ?>"></script>