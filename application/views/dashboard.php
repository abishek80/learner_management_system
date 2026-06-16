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
            <h4 class="fw-bold mb-0 text-black text-capitalize">Recent Attendance Entries</h4>
            <div class="d-flex gap-3">
                <a href="<?php echo base_url(); ?>attendance-add" class="btn btn-primary px-4 py-2 rounded text-white">Mark Attendance (Bulk)</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="zero_config table table-striped table-bordered">
                <thead>
                    <tr>
                        <th style="width: 60px;">S. No</th>
                        <th>Learner Name</th>
                        <th>Course</th>
                        <th>Attendance Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $i = 1;
                        foreach($recent_attendance as $row) { 
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td class="text-capitalize fw-semibold text-dark"><?php echo $row->learner_name; ?></td>
                        <td class="text-capitalize"><?php echo $row->course_name; ?></td>
                        <td><?php echo date('d-M-Y', strtotime($row->attendance_date)); ?></td>
                        <td>
                            <span class="badge bg-label-<?php 
                                if($row->attendance_status == 'Present') echo 'success';
                                elseif($row->attendance_status == 'Absent') echo 'danger';
                                else echo 'warning';
                            ?>"><?php echo $row->attendance_status; ?></span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>