<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex flex-wrap gap-2 gap-md-3 mb-3">
            <a href="<?php echo base_url(); ?>payment-list" class="<?php echo ($activeLink == '') ? 'bg-primary text-white' : 'bg-white text-primary'; ?> px-4 py-2 px-md-5 shadow shadow-sm fw-bold lh-1 rounded-2 border-primary border border-3 border-end-0 border-start-0 border-top-0">All</a>
            <a href="<?php echo base_url(); ?>payment-list/paid" class="<?php echo ($activeLink == 'paid') ? 'bg-success text-white' : 'bg-white text-success'; ?> px-4 py-2 px-md-5 shadow shadow-sm fw-bold lh-1 rounded-2 border-success border border-3 border-end-0 border-start-0 border-top-0">Paid</a>
            <a href="<?php echo base_url(); ?>payment-list/pending" class="<?php echo ($activeLink == 'pending') ? 'bg-warning text-white' : 'bg-white text-warning'; ?> px-4 py-2 px-md-5 shadow shadow-sm fw-bold lh-1 rounded-2 border-warning border border-3 border-end-0 border-start-0 border-top-0">Pending</a>
        </div>
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <h4 class="fw-bold mb-0 text-black">Payment Details Log</h4>
                <a href="<?php echo base_url(); ?>payment-add" class="btn btn-primary px-4 py-2 rounded text-white">Add Payment</a>
            </div>
            <div class="table-responsive">
                <table class="zero_config table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Learner Name</th>
                            <th>Course Name</th>
                            <th>Amount (Local)</th>
                            <th>Amount (USD)</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th class="w-min-50">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i=1;
                            foreach ($paymentList as $row) { 
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo $row->learner_name; ?></td>
                            <td class="text-capitalize text-dark"><?php echo $row->course_name; ?></td>
                            <td class="fw-bold text-dark amount-format"><?php echo number_format($row->amount_local, 2); ?></td>
                            <td class="fw-bold text-primary">$<?php echo number_format($row->amount_usd, 2); ?></td>
                            <td><?php echo date('d-M-Y', strtotime($row->payment_date)); ?></td>
                            <td><?php echo $row->payment_method; ?></td>
                            <td>
                                <?php if($row->payment_status == 'paid') { ?>
                                    <span class="badge bg-label-success">Paid</span>
                                <?php } elseif($row->payment_status == 'pending') { ?>
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        <span class="badge bg-label-warning">Pending</span>
                                        <a href="javascript:void(0);" data-value="paid" data-tablename="payment" data-rowid="<?php echo $row->id; ?>" data-link="<?php echo base_url(); ?>payment-list" class="btn btn-success btn-xs px-2 py-0 fw-bold changeStatus" style="font-size: 10px; line-height: 1.5;" data-toggle="tooltip" data-placement="top" title="Mark as Paid">
                                            Mark Paid
                                        </a>
                                    </div>
                                <?php } else { ?>
                                    <span class="badge bg-label-danger"><?php echo ucfirst($row->payment_status); ?></span>
                                <?php } ?>
                            </td>
                            <td class="px-2">
                                <div class="d-flex gap-1 justify-content-center">
                                    <?php if (!empty($row->bill_pdf)): ?>
                                        <a href="<?php echo base_url() . htmlspecialchars($row->bill_pdf); ?>" target="_blank" class="box-hover text-primary" data-toggle="tooltip" data-placement="top" title="View Bill PDF"> <i class="bx bx-file"></i> </a>
                                    <?php endif; ?>
                                    <a href="javascript:void(0);" class="box-hover getPaymentId" data-paymentid="<?php echo $row->id; ?>" data-bs-toggle="modal" data-bs-target="#view_modal" data-toggle="tooltip" data-placement="top" title="View"> <i class="bx bx-show-alt"></i> </a>
                                    <a href="<?php echo base_url() . 'payment-edit/' . $row->id; ?>" class="box-hover" data-toggle="tooltip" data-placement="top" title="Edit"> <i class="bx bx-edit-alt"></i> </a>
                                    <a href="javascript:void(0);" data-rowid="<?php echo $row->id; ?>" data-tablename="payment" data-link="<?php echo base_url(); ?>payment-list" class="box-hover trashItem" data-toggle="tooltip" data-placement="top" title="Delete"> <i class="bx bx-trash"></i> </a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="view_modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content text-dark">
            <div class="modal-body">
                <div class="mb-3 border-bottom pb-3">
                    <div class="float-end">
                        <a href="javascript:void(0);" class="w-px-30 h-px-30 bg-label-dark rounded-circle d-flex align-items-center justify-content-center" data-bs-dismiss="modal">
                            <i class="bx bx-x text-black"></i>
                        </a>
                    </div>
                    <div id="headingTitle"></div>
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Learner Name</label>
                        <div id="payLearnerName" class="text-capitalize text-black fs-5 fw-semibold"></div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Course Name</label>
                        <div id="payCourseName" class="text-capitalize text-black fs-6 fw-semibold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Local Currency Amount</label>
                        <div id="payAmountLocal" class="text-dark fw-bold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">USD Amount</label>
                        <div id="payAmountUsd" class="text-primary fw-bold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Payment Date</label>
                        <div id="payDate" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Payment Method</label>
                        <div id="payMethod" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Transaction ID</label>
                        <div id="payTxnId" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Reference</label>
                        <div id="payReference" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Payment Status</label>
                        <div id="payStatus" class="text-capitalize text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Logged By</label>
                        <div id="createdBy" class="text-capitalize text-black"></div>
                    </div>
                    <div class="col-12" id="billPdfContainer" style="display:none;">
                        <label class="w-100 fw-bold text-black mb-1">Bill PDF Document</label>
                        <div>
                            <a id="payBillPdfLink" href="" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-file me-1"></i> Open PDF Document</a>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Logged At</label>
                        <div id="createdAt" class="text-capitalize text-black"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on("click", ".getPaymentId", function(e){
        var paymentId = $(this).data("paymentid");
        $.ajax({
            type: "POST",
            headers: {
                "X-CSRFToken": csrftoken
            },
            url: '<?php echo base_url(); ?>getPaymentDetail',
            dataType: "json",
            data: {paymentId},
            success: function (data) {
                $('#headingTitle').html('<h5 class="mb-0 text-black text-center lh-base fw-bold text-capitalize">Payment Receipt</h5>');
                $('#payLearnerName').html(data.learnerName);
                $('#payCourseName').html(data.courseName);
                $('#payAmountLocal').html(data.amountLocal);
                $('#payAmountUsd').html(data.amountUsd);
                $('#payDate').html(data.paymentDate);
                $('#payMethod').html(data.paymentMethod);
                $('#payTxnId').html(data.txnId);
                $('#payReference').html(data.reference);
                $('#payStatus').html(data.status);
                if (data.billPdf) {
                    $('#billPdfContainer').show();
                    $('#payBillPdfLink').attr('href', '<?php echo base_url(); ?>' + data.billPdf);
                } else {
                    $('#billPdfContainer').hide();
                }
                $('#createdBy').html(data.createdBy);
                $('#createdAt').html(data.createdAt);
            }
        });
        e.preventDefault();
        return false;
    });
</script>
