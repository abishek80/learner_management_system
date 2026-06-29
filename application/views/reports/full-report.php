<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex align-items-center mb-3">
            <a href="<?php echo $back_link; ?>" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
            <h4 class="fw-bold mb-0 text-black">
                <?php if (!empty($course_name)): ?>
                    Consolidated Course Report: <span class="text-primary"><?php echo htmlspecialchars($course_name); ?></span>
                <?php else: ?>
                    Full Consolidated Project Report
                <?php endif; ?>
            </h4>
        </div>
        <div class="card p-3" id="full_report_card">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1 text-black">
                        <?php if (!empty($course_name)): ?>
                            <?php echo htmlspecialchars($course_name); ?> Records List
                        <?php else: ?>
                            Entire Project Records List
                        <?php endif; ?>
                    </h5>
                    <p class="text-muted mb-0">Consolidated financial overview of categories, courses, learners, and payments.</p>
                </div>
                <div class="d-flex gap-2">
                    <?php 
                        $export_filename = !empty($course_name) ? 'Consolidated_Report_' . str_replace(' ', '_', $course_name) : 'Full_Project_Financial_Report';
                    ?>
                    <button onclick="exportReportToExcel('full_report_table', '<?php echo $export_filename; ?>')" class="btn btn-success btn-sm px-3 rounded"><i class="bx bx-file me-1"></i> Export Excel</button>
                    <button onclick="exportReportToPDF('full_report_card', '<?php echo $export_filename; ?>.pdf')" class="btn btn-danger btn-sm px-3 rounded"><i class="bx bx-pdf-document me-1"></i> Export PDF</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="full_report_table" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Category</th>
                            <th>Course Name</th>
                            <th>Counselor</th>
                            <th>Student First Name</th>
                            <th>Student Last Name</th>
                            <th>Phone No</th>
                            <th>Email ID</th>
                            <th>Country</th>
                            <th>Total Fees</th>
                            <th>Total Fees in USD</th>
                            <th>Amount Paid</th>
                            <th>Amount Paid in $ USD</th>
                            <th>Remaining Amount Pending</th>
                            <th>Remaining Amount Pending in USD$</th>
                            <th class="text-center">EMI</th>
                            <?php for ($k = 1; $k <= $max_emi; $k++) { ?>
                                <th>EMI-<?php echo $k; ?></th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i = 1;
                            foreach ($records as $row) {
                                // Split name
                                $parts = explode(' ', trim($row->learner_name));
                                $first_name = $parts[0];
                                $last_name = (count($parts) > 1) ? implode(' ', array_slice($parts, 1)) : '';
                                
                                $remaining_local = $row->total_fees_local - $row->paid_local;
                                $remaining_usd = $row->total_fees_usd - $row->paid_usd;
                                
                                $currency_symbol = ($row->prefer_currency == 'USD') ? '$' : $row->prefer_currency . ' ';
                                
                                $total_fees_formatted = $currency_symbol . number_format($row->total_fees_local, 2);
                                $amount_paid_formatted = number_format($row->paid_local, 2);
                                $remaining_local_formatted = ($remaining_local > 0) ? $currency_symbol . number_format($remaining_local, 2) : '';
                                
                                // Format USD amounts without decimals if they are integer (matches sample output, e.g. "499")
                                $total_usd_val = ($row->total_fees_usd == (int)$row->total_fees_usd) ? (int)$row->total_fees_usd : number_format($row->total_fees_usd, 2);
                                $paid_usd_val = ($row->paid_usd == (int)$row->paid_usd) ? (int)$row->paid_usd : number_format($row->paid_usd, 2);
                                $remaining_usd_val = ($remaining_usd == (int)$remaining_usd) ? (int)$remaining_usd : number_format($remaining_usd, 2);
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize text-muted"><?php echo htmlspecialchars($row->category_name); ?></td>
                            <td class="text-capitalize text-dark fw-semibold"><?php echo htmlspecialchars($row->course_name); ?></td>
                            <td class="text-capitalize text-muted"><?php echo htmlspecialchars($row->counselor_name ?? 'None'); ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo htmlspecialchars($first_name); ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo htmlspecialchars($last_name); ?></td>
                            <td><?php echo htmlspecialchars($row->phone_number); ?></td>
                            <td class="text-lowercase"><?php echo htmlspecialchars(strtolower($row->email)); ?></td>
                            <td class="text-capitalize"><?php echo htmlspecialchars($row->country); ?></td>
                            <td class="fw-semibold text-dark"><?php echo $total_fees_formatted; ?></td>
                            <td class="text-center"><?php echo $total_usd_val; ?></td>
                            <td class="fw-semibold text-success"><?php echo $amount_paid_formatted; ?></td>
                            <td class="text-center fw-bold text-success"><?php echo $paid_usd_val; ?></td>
                            <td class="fw-bold text-danger"><?php echo $remaining_local_formatted; ?></td>
                            <td class="text-center fw-bold text-danger"><?php echo $remaining_usd_val; ?></td>
                            <td class="text-center fw-semibold"><?php echo $row->emi_count; ?></td>
                            <?php for ($k = 0; $k < $max_emi; $k++) { ?>
                                <td><?php echo htmlspecialchars($row->emi_dates[$k] ?? ''); ?></td>
                            <?php } ?>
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
    
    var dataType = 'application/vnd.ms-excel';
    var tableHTML = tableCopy.outerHTML;
    
    var excelHTML = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    excelHTML += '<head><meta charset="utf-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Full Consolidated Report</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>';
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

function exportReportToPDF(elementID, filename = 'report.pdf') {
    var element = document.getElementById(elementID);
    
    // Hide buttons dynamically for clean PDF
    var excludeElements = element.querySelectorAll('.btn');
    excludeElements.forEach(function(el) {
        el.style.display = 'none';
    });
    
    var opt = {
        margin:       0.2,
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
