<div class="container-xxl flex-grow-1 container-p-y text-dark">
    <div class="row g-3 mb-4">
        <!-- Analytics Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 8px; background-color: #ffffff;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3" style="width: 38px; height: 38px;">
                            <span class="avatar-initial rounded bg-label-primary d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; border-radius: 6px !important;">
                                <i class="bx bx-group fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="fw-bold text-black mb-0" style="font-size: 14px; letter-spacing: -0.2px;">Active Learners</h5>
                            <small class="text-muted" style="font-size: 12px;">Total Active Count</small>
                        </div>
                    </div>
                    <h3 class="fw-bold text-black mb-0 mt-3" style="font-size: 26px;"><?php echo $active_learners; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 8px; background-color: #ffffff;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3" style="width: 38px; height: 38px;">
                            <span class="avatar-initial rounded bg-label-success d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; border-radius: 6px !important;">
                                <i class="bx bx-dollar-circle fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="fw-bold text-black mb-0" style="font-size: 14px; letter-spacing: -0.2px;">Overall Collection</h5>
                            <small class="text-muted" style="font-size: 12px;">Lifetime Fees Received</small>
                        </div>
                    </div>
                    <h3 class="fw-bold text-black mb-0 mt-3" style="font-size: 26px;">
                        ₹<span class="amount-format"><?php echo number_format($overall_collection, 2); ?></span>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 8px; background-color: #ffffff;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3" style="width: 38px; height: 38px;">
                            <span class="avatar-initial rounded bg-label-info d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; border-radius: 6px !important;">
                                <i class="bx bx-book-open fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="fw-bold text-black mb-0" style="font-size: 14px; letter-spacing: -0.2px;">Overall Courses</h5>
                            <small class="text-muted" style="font-size: 12px;">Active Course Offerings</small>
                        </div>
                    </div>
                    <h3 class="fw-bold text-black mb-0 mt-3" style="font-size: 26px;"><?php echo $overall_courses; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-3 card p-3">
        <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
            <h4 class="fw-bold mb-0 text-black text-capitalize">Overall Course Detail Report</h4>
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