<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y text-dark">
        <!-- 1. Selection Header -->
        <div class="card p-3 mb-4">
            <div class="d-flex align-items-center border-bottom mb-3 pb-3">
                <a href="<?php echo base_url(); ?>attendance-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                <h4 class="fw-bold mb-0 text-black">Mark Bulk Course Attendance</h4>
            </div>
            
            <form id="filterForm" method="GET" action="<?php echo base_url(); ?>attendance-add" class="row g-3 align-items-end">
                <div class="col-lg-5 col-md-6">
                    <label class="fw-bold text-black mb-2 fs-14px">Select Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id" class="form-select select2" required data-placeholder="Select Course">
                        <?php foreach($courses as $c) { ?>
                            <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $selected_course) ? 'selected' : ''; ?>><?php echo $c->course_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="fw-bold text-black mb-2 fs-14px">Attendance Date <span class="text-danger">*</span></label>
                    <input name="attendance_date" id="attendance_date" type="date" class="form-control" required value="<?php echo $selected_date; ?>">
                </div>
                <div class="col-lg-3 col-md-12">
                    <button type="submit" class="btn btn-primary w-100 py-2"><i class="bx bx-refresh me-1"></i> Load Learners Sheet</button>
                </div>
            </form>
        </div>

        <!-- 2. Attendance Sheets Table -->
        <?php if(!empty($selected_course)) { ?>
            <form id="bulkAttendanceForm" method="post" class="card p-3">
                <input type="hidden" name="course_id" value="<?php echo $selected_course; ?>">
                <input type="hidden" name="attendance_date" value="<?php echo $selected_date; ?>">
                
                <h5 class="fw-bold text-black border-bottom pb-2 mb-3">
                    Attendance Sheet for <?php echo date('d-M-Y', strtotime($selected_date)); ?>
                </h5>
                
                <?php if(empty($learners)) { ?>
                    <div class="alert alert-warning text-center py-4 my-2 border-0 shadow-sm">
                        <i class="bx bx-info-circle fs-3 d-block mb-2"></i>
                        No active learners enrolled in this course.
                    </div>
                <?php } else { ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th class="w-min-40">S. No</th>
                                    <th>Learner Name</th>
                                    <th class="text-center" style="width: 350px;">Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i = 1;
                                    foreach($learners as $l) { 
                                        $current_status = $existing_attendance[$l->id] ?? 'Present'; // Default to Present
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td class="text-capitalize fw-semibold text-dark"><?php echo $l->name; ?></td>
                                    <td>
                                        <div class="d-flex justify-content-around align-items-center">
                                            <!-- Present -->
                                            <div class="form-check form-check-success mb-0">
                                                <input class="form-check-input" type="radio" 
                                                       name="attendance[<?php echo $l->id; ?>]" 
                                                       id="p_<?php echo $l->id; ?>" 
                                                       value="Present" 
                                                       <?php echo ($current_status == 'Present') ? 'checked' : ''; ?>>
                                                <label class="form-check-label text-success fw-bold" for="p_<?php echo $l->id; ?>">
                                                    Present
                                                </label>
                                            </div>
                                            <!-- Absent -->
                                            <div class="form-check form-check-danger mb-0">
                                                <input class="form-check-input" type="radio" 
                                                       name="attendance[<?php echo $l->id; ?>]" 
                                                       id="a_<?php echo $l->id; ?>" 
                                                       value="Absent" 
                                                       <?php echo ($current_status == 'Absent') ? 'checked' : ''; ?>>
                                                <label class="form-check-label text-danger fw-bold" for="a_<?php echo $l->id; ?>">
                                                    Absent
                                                </label>
                                            </div>
                                            <!-- Leave -->
                                            <div class="form-check form-check-warning mb-0">
                                                <input class="form-check-input" type="radio" 
                                                       name="attendance[<?php echo $l->id; ?>]" 
                                                       id="l_<?php echo $l->id; ?>" 
                                                       value="Leave" 
                                                       <?php echo ($current_status == 'Leave') ? 'checked' : ''; ?>>
                                                <label class="form-check-label text-warning fw-bold" for="l_<?php echo $l->id; ?>">
                                                    Leave
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-3 border-top pt-3">
                        <a href="<?php echo base_url(); ?>attendance-list" class="btn btn-danger px-4">Cancel</a>
                        <button type="submit" class="btn btn-success px-4">Save Attendance</button>
                    </div>
                <?php } ?>
            </form>
        <?php } else { ?>
            <div class="card p-4 text-center text-muted">
                <i class="bx bx-select-multiple fs-2 mb-2"></i>
                Please select a course and date above to load the attendance sheet.
            </div>
        <?php } ?>
    </div>
</section>

<script>
    $(document).ready(function() {
        // Save Bulk Attendance Form
        $("#bulkAttendanceForm").on("submit", function(e) {
            e.preventDefault();
            var data = new FormData(this);
            $.ajax({
                url: '<?php echo base_url(); ?>attendance_bulk_save',
                data: data,
                cache: false,
                processData: false,
                contentType: false,
                method: 'POST',
                dataType: 'json',
                beforeSend: function () {
                    $(".loader").show();
                },
                success: function (data) {
                    $(".loader").hide();
                    toastr.options = {
                        'closeButton': true,
                        'debug': false,
                        'newestOnTop': false,
                        'progressBar': false,
                        'positionClass': 'toast-top-right',
                        'preventDuplicates': false,
                        'showDuration': '1000',
                        'hideDuration': '1000',
                        'timeOut': '5000',
                        'extendedTimeOut': '1000',
                        'showEasing': 'swing',
                        'hideEasing': 'linear',
                        'showMethod': 'fadeIn',
                        'hideMethod': 'fadeOut',
                    }
                    if (data['isError']) {
                        toastr.error(data['message']);
                    }
                    else {
                        toastr.success(data['message']);
                        setTimeout(function () {
                            window.location.href = "<?php echo base_url(); ?>attendance-list";
                        }, 1500);
                    }
                }
            });
            return false;
        });
    });
</script>
