<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <a href="<?php echo base_url(); ?>learner-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                <h4 class="fw-bold mb-0 text-black">Learner Details Profile</h4>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?php echo base_url(); ?>payment-add?learner_id=<?php echo $learner->id; ?>" class="btn btn-success px-3 py-2 rounded text-white fw-semibold"><i class="bx bx-dollar-circle me-1"></i> Add Payment</a>
                <a href="<?php echo base_url(); ?>learner-course-add?learner_id=<?php echo $learner->id; ?>" class="btn btn-primary px-3 py-2 rounded text-white fw-semibold"><i class="bx bx-book-open me-1"></i> Add Enrolled Course</a>
                <a href="<?php echo base_url(); ?>attendance-add" class="btn btn-info px-3 py-2 rounded text-white fw-semibold"><i class="bx bx-calendar-check me-1"></i> Add Attendance Log</a>
            </div>
        </div>
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="pb-2 border-bottom mb-3 fw-bold text-black">Basic Information</h5>
                    <div class="info-container">
                        <ul class="list-unstyled row g-4">
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-user text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Name</span>
                                    <span class="text-muted text-capitalize"><?php echo $learner->name; ?></span>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-envelope text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Email</span>
                                    <a href="mailto:<?php echo htmlspecialchars(strtolower($learner->email)); ?>"><?php echo htmlspecialchars(strtolower($learner->email)); ?></a>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-phone text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Phone</span>
                                    <a href="tel:<?php echo $learner->phone_number; ?>"><?php echo $learner->phone_number; ?></a>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-globe text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Country</span>
                                    <span class="text-muted text-capitalize"><?php echo $learner->country; ?></span>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-money-withdraw text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Preferred Currency</span>
                                    <span class="text-muted text-uppercase"><?php echo htmlspecialchars($learner->prefer_currency ?? 'USD'); ?></span>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-start">
                                <i class="bx bx-map text-primary me-2 fs-5 mt-1"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Address</span>
                                    <span class="text-muted"><?php echo $learner->address; ?></span>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-calendar text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Registration Date</span>
                                    <span class="text-muted"><?php echo date('d-M-Y', strtotime($learner->created_at)); ?></span>
                                </div>
                            </li>
                            <li class="col-lg-3 col-md-4 d-flex align-items-center">
                                <i class="bx bx-badge-check text-primary me-3 fs-5"></i>
                                <div>
                                    <span class="fw-bold text-black d-block fs-13px">Status</span>
                                    <?php if($learner->status == 'active') { ?>
                                        <span class="text-success">Active</span>
                                    <?php } else { ?>
                                        <span class="text-danger">Inactive</span>
                                    <?php } ?>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <ul class="nav nav-pills flex-column gap-3 flex-md-row mb-3" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-courses" aria-controls="navs-courses" aria-selected="true">
                        <i class="bx bx-book-open me-1"></i> Enrolled Courses
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-payments" aria-controls="navs-payments" aria-selected="false">
                        <i class="bx bx-dollar-circle me-1"></i> Payments Log
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-attendance" aria-controls="navs-attendance" aria-selected="false">
                        <i class="bx bx-calendar-check me-1"></i> Attendance Log
                    </button>
                </li>
            </ul>

            <!-- Tab Panels -->
            <div class="tab-content p-0 border-0 bg-transparent">
                <!-- Enrolled Courses -->
                <div class="tab-pane fade show active" id="navs-courses" role="tabpanel">
                    <div class="card p-3 border-0 shadow-sm">
                        <h5 class="fw-bold text-black border-bottom pb-2 mb-3">Course Enrollments</h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S. No</th>
                                        <th>Course Name</th>
                                        <th>Department</th>
                                        <th>Classes Count</th>
                                        <th>Rate (USD)</th>
                                        <th>Local Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($enrolledCourses)) { ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No courses enrolled.</td>
                                        </tr>
                                    <?php } else { 
                                        $i = 1;
                                        foreach($enrolledCourses as $row) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td class="fw-semibold text-dark"><?php echo $row->course_name; ?></td>
                                            <td><?php echo $row->department_name; ?></td>
                                            <td><?php echo htmlspecialchars($row->batch_class_count ?? 0); ?> (<?php echo $row->classes_type; ?>)</td>
                                            <td>$<?php echo number_format($row->amount_usd, 2); ?></td>
                                            <td><?php echo $row->prefer_currency . ' ' . number_format($row->amount_usd * $row->currency_value, 2); ?></td>
                                            <td>
                                                <span class="badge bg-label-<?php echo ($row->status == 'active') ? 'success' : 'danger'; ?>">
                                                    <?php echo ucfirst($row->status); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Payments Log -->
                <div class="tab-pane fade" id="navs-payments" role="tabpanel">
                    <div class="card p-3 border-0 shadow-sm">
                        <h5 class="fw-bold text-black border-bottom pb-2 mb-3">Payments History</h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S. No</th>
                                        <th>Course</th>
                                        <th>Local Amount</th>
                                        <th>Amount (USD)</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($payments)) { ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No payments logged.</td>
                                        </tr>
                                    <?php } else {
                                        $i = 1;
                                        foreach($payments as $row) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td class="fw-semibold text-dark"><?php echo $row->course_name; ?></td>
                                            <td><?php echo number_format($row->amount_local, 2); ?></td>
                                            <td class="text-primary fw-bold">$<?php echo number_format($row->amount_usd, 2); ?></td>
                                            <td><?php echo date('d-M-Y', strtotime($row->payment_date)); ?></td>
                                            <td><?php echo $row->payment_method; ?></td>
                                            <td>
                                                <span class="badge bg-label-<?php echo ($row->payment_status == 'paid') ? 'success' : 'warning'; ?>">
                                                    <?php echo ucfirst($row->payment_status); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Attendance Log -->
                <div class="tab-pane fade" id="navs-attendance" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-sm-3">
                            <div class="card bg-label-primary border-0 p-3 text-center">
                                <h4 class="mb-0 fw-bold text-primary"><?php echo $total_classes; ?></h4>
                                <small>Total Classes</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="card bg-label-success border-0 p-3 text-center">
                                <h4 class="mb-0 fw-bold text-success"><?php echo $present_classes; ?></h4>
                                <small>Presents</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="card bg-label-danger border-0 p-3 text-center">
                                <h4 class="mb-0 fw-bold text-danger"><?php echo ($total_classes - $present_classes); ?></h4>
                                <small>Absents/Leaves</small>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="card bg-label-info border-0 p-3 text-center">
                                <h4 class="mb-0 fw-bold text-info"><?php echo $attendance_percentage; ?>%</h4>
                                <small>Attendance Rate</small>
                            </div>
                        </div>
                    </div>

                    <div class="card p-3 border-0 shadow-sm">
                        <h5 class="fw-bold text-black border-bottom pb-2 mb-3">Detailed Attendance Record</h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S. No</th>
                                        <th>Course</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($attendance)) { ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No attendance recorded.</td>
                                        </tr>
                                    <?php } else {
                                        $i = 1;
                                        foreach($attendance as $row) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td class="fw-semibold text-dark"><?php echo $row->course_name; ?></td>
                                            <td><?php echo date('d-M-Y', strtotime($row->attendance_date)); ?></td>
                                            <td>
                                                <span class="badge bg-label-<?php 
                                                    if($row->attendance_status == 'Present') echo 'success';
                                                    elseif($row->attendance_status == 'Absent') echo 'danger';
                                                    else echo 'warning';
                                                ?>">
                                                    <?php echo $row->attendance_status; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
