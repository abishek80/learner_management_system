<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex align-items-center mb-3">
            <a href="<?php echo base_url(); ?>reports-batch/<?php echo $course->id; ?>" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
            <h4 class="fw-bold mb-0 text-black">Learner Details for Batch: <span class="text-primary"><?php echo htmlspecialchars($batch->batch_name); ?></span> <small class="text-muted">(<?php echo htmlspecialchars($course->course_name); ?>)</small></h4>
        </div>
        <div class="card p-3" id="report_content_card">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1 text-black">Enrolled Learners Financials</h5>
                    <p class="text-muted mb-0">List of learners enrolled in this batch and their payments status.</p>
                </div>
                <div class="d-flex gap-2">
                    <?php 
                        $file_title = str_replace(' ', '_', $course->course_name) . '_' . str_replace(' ', '_', $batch->batch_name);
                    ?>
                    <button onclick="exportReportToExcel('learner_report_table', 'Learners_Financial_Report_<?php echo $file_title; ?>')" class="btn btn-outline-success btn-sm px-3 rounded"><i class="bx bx-file me-1"></i> Export Excel</button>
                    <button onclick="exportReportToPDF('report_content_card', 'Learners_Financial_Report_<?php echo $file_title; ?>.pdf')" class="btn btn-outline-danger btn-sm px-3 rounded"><i class="bx bx-pdf-document me-1"></i> Export PDF</button>
                    
                    <a href="<?php echo base_url(); ?>reports-all/<?php echo $course->id; ?>/<?php echo $batch->id; ?>" target="_blank" class="btn btn-success btn-sm px-3 rounded text-white fw-bold"><i class="bx bx-bar-chart-square me-1"></i> View & Export Full Report</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="zero_config table table-striped table-bordered" id="learner_report_table">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Learner Name</th>
                            <th>Phone No</th>
                            <th>Email ID</th>
                            <th>Location</th>
                            <th>Total Amount (USD)</th>
                            <th>Paid Amount (USD)</th>
                            <th>Unpaid (Pending) (USD)</th>
                            <th>Balance (USD)</th>
                            <th class="text-center w-min-100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i = 1;
                            foreach ($learners as $row) {
                                $balance = $row->total_amount - $row->paid_amount;
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo htmlspecialchars($row->learner_name); ?></td>
                            <td><?php echo htmlspecialchars($row->phone_number); ?></td>
                            <td class="text-lowercase"><?php echo htmlspecialchars(strtolower($row->email)); ?></td>
                            <td class="text-capitalize"><?php echo htmlspecialchars($row->country); ?></td>
                            <td class="fw-semibold text-dark">$<?php echo number_format($row->total_amount, 2); ?></td>
                            <td class="fw-bold text-success">$<?php echo number_format($row->paid_amount, 2); ?></td>
                            <td class="fw-semibold text-warning">$<?php echo number_format($row->unpaid_amount, 2); ?></td>
                            <td class="fw-bold text-danger">$<?php echo number_format($balance, 2); ?></td>
                            <td class="text-center">
                                <a href="<?php echo base_url(); ?>learner-details/<?php echo $row->learner_id; ?>" class="btn btn-info btn-sm px-3 rounded text-white">
                                    <i class="bx bx-user me-1"></i> Profile Details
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
</script>
