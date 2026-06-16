<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card p-3" id="report_content_card">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-black">Financial Reports by Category</h4>
                    <p class="text-muted mb-0">Overview of departments, courses count, and financial collections.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button onclick="exportReportToExcel('category_report_table', 'Category_Financial_Report')" class="btn btn-outline-success btn-sm px-3 rounded"><i class="bx bx-file me-1"></i> Export Category Excel</button>
                    <button onclick="exportReportToPDF('report_content_card', 'Category_Financial_Report.pdf')" class="btn btn-outline-danger btn-sm px-3 rounded"><i class="bx bx-pdf-document me-1"></i> Export Category PDF</button>
                    
                    <button onclick="exportFullProjectExcel('full_project_report_table', 'Full_Project_Financial_Report')" class="btn btn-success btn-sm px-3 rounded text-white fw-bold"><i class="bx bx-export me-1"></i> Export Full Excel</button>
                    <button onclick="exportFullProjectPDF('full_project_report_wrapper', 'Full_Project_Financial_Report.pdf')" class="btn btn-danger btn-sm px-3 rounded text-white fw-bold"><i class="bx bx-printer me-1"></i> Export Full PDF</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="zero_config table table-striped table-bordered" id="category_report_table">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Category / Department Name</th>
                            <th class="text-center">Courses Count</th>
                            <th>Overall Amount (USD)</th>
                            <th>Paid Amount (USD)</th>
                            <th>Unpaid (Pending) (USD)</th>
                            <th>Balance (USD)</th>
                            <th class="text-center w-min-100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i = 1;
                            foreach ($categories as $row) {
                                $balance = $row->total_amount - $row->paid_amount;
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo $row->department_name; ?></td>
                            <td class="text-center fw-bold text-dark"><?php echo $row->course_count; ?></td>
                            <td class="fw-semibold text-dark">$<?php echo number_format($row->total_amount, 2); ?></td>
                            <td class="fw-bold text-success">$<?php echo number_format($row->paid_amount, 2); ?></td>
                            <td class="fw-semibold text-warning">$<?php echo number_format($row->unpaid_amount, 2); ?></td>
                            <td class="fw-bold text-danger">$<?php echo number_format($balance, 2); ?></td>
                            <td class="text-center">
                                <a href="<?php echo base_url(); ?>reports-course/<?php echo $row->category_id; ?>" class="btn btn-primary btn-sm px-3 rounded text-white">
                                    <i class="bx bx-show-alt me-1"></i> View Courses
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Hidden Container for Full Detailed Project Report Export -->
<div id="full_project_report_wrapper" style="display: none; padding: 20px; background: #fff;">
    <h3 style="text-align: center; margin-bottom: 5px; font-weight: bold; color: #000;">Learner Management System</h3>
    <h4 style="text-align: center; margin-bottom: 25px; color: #555;">Full Project Financial Summary Report</h4>
    <table id="full_project_report_table" border="1" style="border-collapse: collapse; width: 100%; font-family: sans-serif; font-size: 13px;">
        <thead>
            <tr style="background-color: #4e73df; color: #fff; font-weight: bold; text-align: left;">
                <th style="padding: 8px; border: 1px solid #ddd;">S. No</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Learner Name</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Email</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Phone</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Category (Department)</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Course Name</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Schedule Type</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Classes Count</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Total Enrolled Amount (USD)</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Paid Amount (USD)</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Pending Amount (USD)</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Balance (USD)</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $index = 1;
                foreach ($full_records as $row) {
                    $balance = $row->total_amount - $row->paid_amount;
            ?>
            <tr style="color: #333;">
                <td style="padding: 8px; border: 1px solid #ddd;"><?php echo $index++; ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: 600; text-transform: capitalize;"><?php echo htmlspecialchars($row->learner_name); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row->learner_email); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?php echo htmlspecialchars($row->learner_phone); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo htmlspecialchars($row->category_name); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo htmlspecialchars($row->course_name); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row->classes_type; ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?php echo $row->classes_count; ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;">$<?php echo number_format($row->total_amount, 2); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #2e7d32;">$<?php echo number_format($row->paid_amount, 2); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; color: #f57c00;">$<?php echo number_format($row->unpaid_amount, 2); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #c62828;">$<?php echo number_format($balance, 2); ?></td>
                <td style="padding: 8px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row->enrollment_status; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
function exportReportToExcel(tableID, filename = '') {
    var tableSelect = document.getElementById(tableID);
    var tableCopy = tableSelect.cloneNode(true);
    
    // Remove last column (Actions) from headers and rows
    var rows = tableCopy.rows;
    for (var i = 0; i < rows.length; i++) {
        if (rows[i].cells.length > 0) {
            rows[i].deleteCell(rows[i].cells.length - 1);
        }
    }
    
    var dataType = 'application/vnd.ms-excel';
    var tableHTML = tableCopy.outerHTML;
    
    var excelHTML = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    excelHTML += '<head><meta charset="utf-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Sheet1</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>';
    excelHTML += '<body>' + tableHTML + '</body>';
    excelHTML += '</html>';
    
    filename = filename ? filename + '.xls' : 'report.xls';
    
    var blob = new Blob(['\ufeff' + excelHTML], {
        type: dataType
    });
    
    if (navigator.msSaveOrOpenBlob) {
        navigator.msSaveOrOpenBlob(blob, filename);
    } else {
        var downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        downloadLink.href = URL.createObjectURL(blob);
        downloadLink.download = filename;
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
}

function exportReportToPDF(elementID, filename = 'report.pdf') {
    var element = document.getElementById(elementID);
    
    // Hide buttons and actions column dynamically
    var excludeElements = element.querySelectorAll('.btn, th:last-child, td:last-child');
    excludeElements.forEach(function(el) {
        el.style.display = 'none';
    });
    
    var opt = {
        margin:       0.3,
        filename:     filename,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    
    html2pdf().set(opt).from(element).save().then(function() {
        // Restore visibility
        excludeElements.forEach(function(el) {
            el.style.display = '';
        });
    });
}

function exportFullProjectExcel(tableID, filename = '') {
    var tableSelect = document.getElementById(tableID);
    var dataType = 'application/vnd.ms-excel';
    var tableHTML = tableSelect.outerHTML;
    
    var excelHTML = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    excelHTML += '<head><meta charset="utf-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Full Report</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>';
    excelHTML += '<body>' + tableHTML + '</body>';
    excelHTML += '</html>';
    
    filename = filename ? filename + '.xls' : 'full_report.xls';
    
    var blob = new Blob(['\ufeff' + excelHTML], {
        type: dataType
    });
    
    if (navigator.msSaveOrOpenBlob) {
        navigator.msSaveOrOpenBlob(blob, filename);
    } else {
        var downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        downloadLink.href = URL.createObjectURL(blob);
        downloadLink.download = filename;
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
}

function exportFullProjectPDF(elementID, filename = 'full_report.pdf') {
    var element = document.getElementById(elementID);
    
    // Temporarily make the wrapper block visible
    element.style.display = 'block';
    
    var opt = {
        margin:       0.3,
        filename:     filename,
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    
    html2pdf().set(opt).from(element).save().then(function() {
        // Hide wrapper again
        element.style.display = 'none';
    });
}
</script>
