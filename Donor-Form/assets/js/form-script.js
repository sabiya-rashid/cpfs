

document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.tab-button');

    // Get the initially active tab (phone-requests)
    const activeTab = document.querySelector('.tab-button.active').getAttribute('data-tab');

    // Update summary cards for the active tab initially
    updateSummaryCards(activeTab);

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            const tabId = this.getAttribute('data-tab');
            updateSummaryCards(tabId); // Update summary when tab changes
        });
    });

    //     function updateSummaryCards(tabId) {
    //     let table;
    //     if (tabId === 'all') {
    //         table = document.getElementById('submissionTable');
    //     } else {
    //         table = document.querySelector(`.filtered-table[data-tab="${tabId}"]`);
    //     }

    //     const rows = table.querySelectorAll('tbody tr');
    //     let approved = 0, pending = 0, rejected = 0;

    //     rows.forEach(row => {
    //         const status = row.getAttribute('data-status');
    //         if (!status) return;
    //         if (status === 'approved') approved++;
    //         else if (status === 'pending') pending++;
    //         else if (status === 'rejected') rejected++;
    //     });

    //     const summaryHTML = `
    //         <div class="summary-card">
    //             <p>Total Submissions</p>
    //             <p>${rows.length}</p>
    //         </div>
    //         <div class="summary-card">
    //             <p>Approved</p>
    //             <p>${approved}</p>
    //         </div>
    //         <div class="summary-card">
    //             <p>Pending</p>
    //             <p>${pending}</p>
    //         </div>
    //         <div class="summary-card">
    //             <p>Rejected</p>
    //             <p>${rejected}</p>
    //         </div>
    //     `;

    //     document.getElementById('dynamic-summary-cards').innerHTML = summaryHTML;
    // }
    function updateSummaryCards(tabId) {
        const summaryContainer = document.getElementById('dynamic-summary-cards');

        // Show loader first
        summaryContainer.innerHTML = `
                            <div class="summary-loader">
                                <span class="spinner"></span> Calculating summary...
                            </div>
                        `;

        // Let browser render the loader first
        requestAnimationFrame(() => {
            setTimeout(() => {
                let table;
                if (tabId === 'all') {
                    table = document.getElementById('submissionTable');
                } else {
                    table = document.querySelector(`.filtered-table[data-tab="${tabId}"]`);
                }

                const rows = table.querySelectorAll('tbody tr');
                let approved = 0, pending = 0, rejected = 0;

                rows.forEach(row => {
                    const status = row.getAttribute('data-status');
                    if (!status) return;
                    if (status === 'approved') approved++;
                    else if (status === 'pending') pending++;
                    else if (status === 'rejected') rejected++;
                });

                const summaryHTML = `
                            <div class="summary-card">
                                <p>Total Submissions</p>
                                <p>${rows.length}</p>
                            </div>
                            <div class="summary-card">
                                <p>Approved</p>
                                <p>${approved}</p>
                            </div>
                            <div class="summary-card">
                                <p>Pending</p>
                                <p>${pending}</p>
                            </div>
                            <div class="summary-card">
                                <p>Rejected</p>
                                <p>${rejected}</p>
                            </div>
                        `;

                summaryContainer.innerHTML = summaryHTML;
            }, 100);
        });
    }


});




document.addEventListener('DOMContentLoaded', function () {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');

    tabButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Remove active class from all buttons and content
            document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Add active class to clicked button
            this.classList.add('active');

            // Show corresponding content
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // Search functionality for main table
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#submissionTable tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // Download dropdown toggle
    document.querySelectorAll('.downloadBtn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const tab = this.getAttribute('data-tab');
            const menu = this.nextElementSibling;
            document.querySelectorAll('.download-dropdown-menu').forEach(m => {
                if (m !== menu) m.style.display = 'none';
            });
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.download-dropdown')) {
            document.querySelectorAll('.download-dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        }
    });
});

// Export functions
function exportExcel(tab = 'all') {
    let table;
    if (tab === 'all') {
        table = document.getElementById('submissionTable');
    } else {
        table = document.querySelector(`.filtered-table[data-tab="${tab}"]`);
    }

    const wb = XLSX.utils.table_to_book(table, { sheet: 'Submissions' });
    XLSX.writeFile(wb, `${tab}-submissions.xlsx`);
}

function exportCSV(tab = 'all') {
    let table;
    if (tab === 'all') {
        table = document.getElementById('submissionTable');
    } else {
        table = document.querySelector(`.filtered-table[data-tab="${tab}"]`);
    }

    const wb = XLSX.utils.table_to_book(table, { sheet: 'Submissions' });
    const csv = XLSX.utils.sheet_to_csv(wb.Sheets[wb.SheetNames[0]]);
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    saveAs(blob, `${tab}-submissions.csv`);
}

// PDF export
document.querySelectorAll('.downloadPDF').forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();
        const tab = this.getAttribute('data-tab');
        let table;

        if (tab === 'all') {
        } else {
            table = document.querySelector(`.filtered-table[data-tab="${tab}"]`);
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'landscape',
            unit: 'pt'
        });

        doc.autoTable({
            html: table,
            startY: 20,
            theme: 'grid',
            styles: {
                fontSize: 8,
                overflow: 'linebreak',
                cellWidth: 'wrap',
            },
            headStyles: {
                fillColor: [41, 128, 185],
                textColor: 255,
                halign: 'center',
            },
            bodyStyles: {
                halign: 'center',
            },
            didDrawPage: function (data) {
                doc.text(`${tab.charAt(0).toUpperCase() + tab.slice(1)} Submissions`, 40, 10);
            },
        });

        doc.save(`${tab}-submissions.pdf`);
    });
});
