<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-black">Learner Attendance Summary</h4>
                    <p class="text-muted mb-0">Overview of attendance percentage and presents count per course enrollment.</p>
                </div>
                <a href="<?php echo base_url(); ?>attendance-add" class="btn btn-primary px-4 py-2 rounded text-white"><i class="bx bx-plus me-1"></i> Mark Attendance (Bulk)</a>
            </div>
            <div class="table-responsive">
                <table class="zero_config table table-striped table-bordered" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Learner Name</th>
                            <th>Email ID</th>
                            <th>Mobile Number</th>
                            <th>Course &amp; Batch</th>
                            <th class="text-center">Attend Class Count</th>
                            <th class="text-center">Attendance %</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i = 1;
                            foreach ($attendanceList as $row) { 
                                // Fallback class count: use batch class count first, then course/enrollment classes count
                                $total_classes = $row->batch_class_count > 0 ? $row->batch_class_count : ($row->enrollment_class_count > 0 ? $row->enrollment_class_count : 0);
                                $percentage = $total_classes > 0 ? round(($row->attended_class_count / $total_classes) * 100, 1) : 0;
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo htmlspecialchars($row->learner_name); ?></td>
                            <td><?php echo htmlspecialchars(strtolower($row->email)); ?></td>
                            <td><?php echo htmlspecialchars($row->phone_number); ?></td>
                            <td class="text-capitalize text-dark">
                                <?php echo htmlspecialchars($row->course_name); ?>
                                <?php if (!empty($row->batch_name)): ?>
                                    <span class="badge bg-label-info ms-1"><?php echo htmlspecialchars($row->batch_name); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-semibold text-dark">
                                <?php echo $row->attended_class_count; ?> / <?php echo $total_classes; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-<?php 
                                    if($percentage >= 75) echo 'success';
                                    elseif($percentage >= 50) echo 'warning';
                                    else echo 'danger';
                                ?> fw-bold">
                                    <?php echo $percentage; ?>%
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
