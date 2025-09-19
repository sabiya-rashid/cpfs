<div class="aseef-dashboard">
    <h2>CPFS Applications</h2>
    <div style="display: flex; justify-content:space-between; margin-bottom: 20px;">
        <div class="tab-buttons">
            <button class="tab-button active" data-tab="phone-request">Phone Request</button>
            <button class="tab-button" data-tab="calling-card">Calling Card Request</button>
            <button class="tab-button" data-tab="helping-hero">Helping Hero Request</button>
        </div>
        <div style="position:relative;">
            <img style="position:absolute; top:28%; left:10px;" src="http://cellphonefostg.wpenginepowered.com/wp-content/uploads/2025/07/search.svg" alt="🔍" />
            <input type="text" id="searchInput" placeholder="Search any detail..." style="padding: 16px 16px 16px 40px; width: 100%; min-width:350px; height: 100%; max-width: 500px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
    </div>
    <div class="summary-cards-wrapper">
        <div class="summary-cards tab-summary" id="summary-phone-request">
            <?php foreach ($phone_counts as $status => $count): ?>
                <div class="summary-card" data-status="<?= esc_attr($status) ?>">
                    <p><?= ucfirst($status === 'all' ? 'Total Submissions' : $status) ?></p>
                    <p><?= esc_html($count) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary-cards tab-summary" id="summary-calling-card" style="display:none;">
            <?php foreach ($card_counts as $status => $count): ?>
                <div class="summary-card" data-status="<?= esc_attr($status) ?>">
                    <p><?= ucfirst($status === 'all' ? 'Total Submissions' : $status) ?></p>
                    <p><?= esc_html($count) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary-cards tab-summary" id="summary-helping-hero" style="display:none;">
            <?php foreach ($hero_counts as $status => $count): ?>
                <div class="summary-card" data-status="<?= esc_attr($status) ?>">
                    <p><?= ucfirst($status === 'all' ? 'Total Submissions' : $status) ?></p>
                    <p><?= esc_html($count) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <!-- Tabs Navigation -->
    <div class="tabs-container">
        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Phone Request Tab - Your existing code goes here -->
            <div class="tab-pane active" id="phone-request">
                <div class="table-container">
                    <table id="submissionTable" class="table">
                        <thead>
                            <tr>
                                <th>Serial no.</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>State</th>
                                <th>CPFS Approval</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($phone_requests as $index => $sub): $user_data = json_decode($sub->user_data); ?>
                                <tr>
                                    <td><?= esc_html($index + 1) ?></td>
                                    <td><?= esc_html(trim(($user_data->FirstName ?? '') . ' ' . ($user_data->LastName ?? ''))) ?></td>
                                    <td><?= esc_html($user_data->EmailAddress ?? '') ?></td>
                                    <td><?= esc_html($user_data->PhoneNumber ?? '') ?></td>
                                    <td><?= esc_html($user_data->State ?? '') ?></td>
                                    <td><span class="badge <?= esc_attr(strtolower($sub->status)) ?>"><?= esc_html(ucfirst($sub->status)) ?></span></td>
                                    <td><a href="<?= esc_url($sub->edit_link) ?>">View/Edit</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="pagination" class="pagination-container"></div>
            </div>

            <!-- Calling Card Request Tab -->
            <div class="tab-pane" id="calling-card">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Serial no.</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Card Quantity</th>

                                <!--<th>State</th>-->
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($calling_card_requests as $index => $sub): $user_data = json_decode($sub->user_data); ?>

                                <tr>
                                    <td><?= esc_html($index + 1) ?></td>
                                    <td><?= esc_html(trim(($user_data->FirstName ?? '') . ' ' . ($user_data->LastName ?? ''))) ?></td>
                                    <td><?= esc_html($user_data->EmailAddress ?? '') ?></td>
                                    <td><?= esc_html($user_data->card_quantity ?? '') ?></td>
                                    <td><span class="badge <?= esc_attr(strtolower($sub->status)) ?>"><?= esc_html(ucfirst($sub->status)) ?></span></td>
                                    <td><a href="<?= esc_url($sub->edit_link) ?>">View/Edit</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="pagination-calling" class="pagination-container"></div>
            </div>


            <!-- Helping Hero Request Tab -->
            <div class="tab-pane" id="helping-hero">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Serial no.</th>
                                <th>Full Name</th>
                                <th>Total Cost</th>
                                <th>Description</th>
                                <th>CPFS Approval</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($helping_hero_requests as $index => $sub): $user_data = json_decode($sub->user_data); ?>
                                <tr>
                                    <td><?= esc_html($index + 1) ?></td>
                                    <td><?= esc_html(trim(($user_data->FirstName ?? '') . ' ' . ($user_data->LastName ?? ''))) ?></td>
                                    <td><?= esc_html($user_data->help_card_quantity ?? '') ?></td>
                                    <td><?= esc_html($user_data->help_description ?? '') ?></td>
                                    <td><span class="badge <?= esc_attr(strtolower($sub->status)) ?>"><?= esc_html(ucfirst($sub->status)) ?></span></td>
                                    <td><a href="<?= esc_url($sub->edit_link) ?>">View/Edit</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="pagination-hero" class="pagination-container"></div>
            </div>
        </div>
    </div>

    <style>
        .summary-card[data-status="all"] {
            background-color: #f3f4f6;
            /* light gray for "all" */
            /*  */
        }

        .summary-card[data-status="approved"] {
            background-color: #d1f7e4;
            /* mint-green for approved */
            /*  */
        }

        .summary-card[data-status="pending"] {
            background-color: #fff9db;
            /* light yellow for pending */
            /* :contentReference[oaicite:2]{index=2} */
        }

        .summary-card[data-status="rejected"] {
            background-color: #ffebee;
            /* very light red for rejected */
            /*  */
        }

        .summary-card {
            cursor: pointer;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-weight: 500;
            display: inline-block;
            text-transform: capitalize;
        }

        .badge.approved {
            background-color: #d1f7e4;
            color: #007f4e;
        }

        .badge.rejected {
            background-color: #ffd6d6;
            color: #d8000c;
        }

        .badge.pending {
            background-color: #fff0cc;
            color: #a67c00;
        }

        .pagination-container {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 20px;
        }

        .pagination-container button {
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            background-color: #f3f4f6;
            color: #4b5563;
            font-weight: 500;
            cursor: pointer;
            min-width: 40px;
        }

        .pagination-container button.active {
            background-color: #6366f1;
            color: #ffffff;
        }

        .pagination-container button:hover {
            background-color: #e5e7eb;
        }

        /* Only adding tab styles - keeping everything else the same */
        .tabs-container {
            margin-top: 20px;
        }

        .tab-buttons {
            display: flex;
            gap: 12px;
            background-color: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 8px 8px 0 0;
        }

        .tab-button {
            text-wrap: nowrap;
            flex: 1;
            padding: 15px 20px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-weight: 500;
            color: #6b7280;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-button:hover {
            background-color: #f3f4f6;
            color: #374151;
        }

        .tab-button.active {
            background-color: #ffffff;
            color: #6366f1;
            font-weight: 600;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #6366f1;
        }

        .tab-content {
            background: #ffffff;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #374151;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const searchInput = document.getElementById("searchInput");
            const rowsPerPage = 10;
            let currentPage = 1;
            let originalRows = {}; // Store original rows for each tab

            const tabButtons = document.querySelectorAll('.tab-button');
            const tabPanes = document.querySelectorAll('.tab-pane');

            // Store original rows for each tab on initialization
            function storeOriginalRows() {
                tabPanes.forEach(pane => {
                    const tabId = pane.id;
                    const table = pane.querySelector("table");
                    if (table) {
                        const tbody = table.querySelector("tbody");
                        originalRows[tabId] = Array.from(tbody.querySelectorAll("tr")).map(row => row.cloneNode(true));
                    }
                });
            }

            // Initialize original rows storage
            storeOriginalRows();

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.dataset.tab;

                    // Switch active tab button
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    // Switch active pane
                    tabPanes.forEach(pane => pane.classList.remove('active'));
                    document.getElementById(targetTab).classList.add('active');

                    // Switch summary cards visibility
                    document.querySelectorAll('.tab-summary').forEach(s => s.style.display = 'none');
                    const summaryElement = document.getElementById(`summary-${targetTab}`);
                    if (summaryElement) {
                        summaryElement.style.display = 'flex';
                    }

                    // Reset pagination & search
                    currentPage = 1;
                    renderFilteredRows();
                });
            });

            function getActiveStatus() {
                return document.querySelector('.summary-card.active')?.dataset.status || 'all';
            }

            function getCurrentTableElements() {
                const activePane = document.querySelector('.tab-pane.active');
                const table = activePane.querySelector("table");
                const tbody = table.querySelector("tbody");
                return {
                    tbody,
                    table
                };
            }

            function getCurrentPaginationContainer() {
                const activePane = document.querySelector('.tab-pane.active');
                return activePane.querySelector(".pagination-container");
            }

            function getOriginalRowsForCurrentTab() {
                const activePane = document.querySelector('.tab-pane.active');
                const tabId = activePane.id;
                return originalRows[tabId] || [];
            }

            function renderFilteredRows() {
                const query = searchInput.value.toLowerCase().trim();
                const activeStatus = getActiveStatus();
                const {
                    tbody
                } = getCurrentTableElements();

                // Always work with original rows to avoid DOM manipulation issues
                const allRows = getOriginalRowsForCurrentTab();

                const filteredRows = allRows.filter(row => {
                    // Create a temporary element to check content without affecting DOM
                    const tempRow = row.cloneNode(true);
                    const textMatch = Array.from(tempRow.cells).some(cell =>
                        cell.textContent.toLowerCase().includes(query)
                    );

                    const statusBadge = tempRow.querySelector('.badge');
                    const status = statusBadge ? statusBadge.textContent.toLowerCase() : '';
                    const statusMatch = (activeStatus === 'all' || status === activeStatus);

                    return textMatch && statusMatch;
                });

                renderTable(filteredRows, tbody);
                renderPagination(filteredRows.length, filteredRows, tbody);
            }

            function renderTable(rows, tbody) {
                tbody.innerHTML = "";
                const start = (currentPage - 1) * rowsPerPage;
                const end = start + rowsPerPage;

                // Clone rows to avoid reference issues
                rows.slice(start, end).forEach(row => {
                    tbody.appendChild(row.cloneNode(true));
                });
            }

            function renderPagination(totalRows, rows, tbody) {
                const pagination = getCurrentPaginationContainer();
                const totalPages = Math.ceil(totalRows / rowsPerPage);
                pagination.innerHTML = "";

                if (totalPages <= 1) return; // Don't show pagination for single page

                const addButton = (page, label = null) => {
                    const button = document.createElement("button");
                    button.textContent = label || String(page).padStart(2, '0');
                    button.classList.toggle("active", page === currentPage);
                    button.onclick = () => {
                        currentPage = page;
                        renderTable(rows, tbody);
                        renderPagination(totalRows, rows, tbody);
                    };
                    pagination.appendChild(button);
                };

                if (currentPage > 1) addButton(currentPage - 1, "<");

                if (totalPages <= 7) {
                    for (let i = 1; i <= totalPages; i++) addButton(i);
                } else {
                    addButton(1);
                    if (currentPage > 4) pagination.appendChild(document.createTextNode("..."));
                    for (let i = Math.max(2, currentPage - 1); i <= Math.min(totalPages - 1, currentPage + 1); i++) addButton(i);
                    if (currentPage < totalPages - 3) pagination.appendChild(document.createTextNode("..."));
                    addButton(totalPages);
                }

                if (currentPage < totalPages) addButton(currentPage + 1, ">");
            }

            // Enhanced search event listeners
            searchInput.addEventListener("input", () => {
                currentPage = 1;
                renderFilteredRows();
            });

            searchInput.addEventListener("keyup", () => {
                currentPage = 1;
                renderFilteredRows();
            });

            searchInput.addEventListener("keydown", () => {
                // Small delay to ensure the input value is updated
                setTimeout(() => {
                    currentPage = 1;
                    renderFilteredRows();
                }, 1);
            });

            // Handle paste events
            searchInput.addEventListener("paste", () => {
                setTimeout(() => {
                    currentPage = 1;
                    renderFilteredRows();
                }, 1);
            });

            document.querySelectorAll(".summary-card").forEach(card => {
                card.addEventListener("click", () => {
                    document.querySelectorAll(".summary-card").forEach(c => c.classList.remove("active"));
                    card.classList.add("active");
                    currentPage = 1;
                    renderFilteredRows();
                });
            });

            // Initial render on load
            renderFilteredRows();
        });
    </script>