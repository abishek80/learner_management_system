<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <h4 class="fw-bold mb-0 text-black">Attendance Record Logs</h4>
                <a href="<?php echo base_url(); ?>attendance-add" class="btn btn-primary px-4 py-2 rounded text-white">Mark Attendance (Bulk)</a>
            </div>
            <div class="table-responsive">
                <table class="zero_config table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Learner Name</th>
                            <th>Course Name</th>
                            <th>Attendance Date</th>
                            <th>Status</th>
                            <th class="w-min-50">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i=1;
                            foreach ($attendanceList as $row) { 
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo $row->learner_name; ?></td>
                            <td class="text-capitalize text-dark"><?php echo $row->course_name; ?></td>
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
                            <td class="px-2">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="javascript:void(0);" class="box-hover getAttendanceId" data-attendanceid="<?php echo $row->id; ?>" data-bs-toggle="modal" data-bs-target="#view_modal" data-toggle="tooltip" data-placement="top" title="View"> <i class="bx bx-show-alt"></i> </a>
                                    <a href="javascript:void(0);" data-rowid="<?php echo $row->id; ?>" data-tablename="attendance" data-link="<?php echo base_url(); ?>attendance-list" class="box-hover trashItem" data-toggle="tooltip" data-placement="top" title="Delete"> <i class="bx bx-trash"></i> </a>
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
                        <div id="attLearnerName" class="text-capitalize text-black fs-5 fw-semibold"></div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Course Name</label>
                        <div id="attCourseName" class="text-capitalize text-black fs-6 fw-semibold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Attendance Date</label>
                        <div id="attDate" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Attendance Status</label>
                        <div id="attStatus" class="text-black fw-bold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Recorded By</label>
                        <div id="createdBy" class="text-capitalize text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Recorded At</label>
                        <div id="createdAt" class="text-capitalize text-black"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on("click", ".getAttendanceId", function(e){
        var attendanceId = $(this).data("attendanceid");
        $.ajax({
            type: "POST",
            headers: {
                "X-CSRFToken": csrftoken
            },
            url: '<?php echo base_url(); ?>getAttendanceDetail',
            dataType: "json",
            data: {attendanceId},
            success: function (data) {
                $('#headingTitle').html('<h5 class="mb-0 text-black text-center lh-base fw-bold text-capitalize">Attendance Entry</h5>');
                $('#attLearnerName').html(data.learnerName);
                $('#attCourseName').html(data.courseName);
                $('#attDate').html(data.attendanceDate);
                $('#attStatus').html(data.status);
                
                // Color status text
                if (data.status === 'Present') {
                    $('#attStatus').attr('class', 'text-success fw-bold');
                } else if (data.status === 'Absent') {
                    $('#attStatus').attr('class', 'text-danger fw-bold');
                } else {
                    $('#attStatus').attr('class', 'text-warning fw-bold');
                }
                
                $('#createdBy').html(data.createdBy);
                $('#createdAt').html(data.createdAt);
            }
        });
        e.preventDefault();
        return false;
    });
</script>
