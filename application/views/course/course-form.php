<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="courseForm" method="post" class="card px-3 pb-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pt-3 pb-3 sticky-head flex-wrap gap-3">
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?php echo base_url(); ?>course-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                    <h4 class="fw-bold mb-0 text-black"><?php echo $formTitle; ?></h4>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <a href="<?php echo base_url(); ?>course-list" class="btn btn-danger px-4 py-2 rounded border-0 fw-bold text-white">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 py-2 rounded border-0 fw-bold text-white">Save</button>
                </div>
            </div>
            <input name="token" id="token" type="hidden" value="<?php echo $token; ?>">
            <input name="course_id" id="course_id" type="hidden" value="<?php echo $courseId; ?>">
            
            <div class="row g-3 text-dark">
                <div class="col-lg-6 col-md-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Department <span class="text-danger">*</span></label>
                    <select name="department_id" id="department_id" class="form-select select2" data-placeholder="Select Department">
                        <?php foreach($departments as $dept) { ?>
                            <option value="<?php echo $dept->id; ?>" <?php echo ($dept->id == $departmentId) ? 'selected' : ''; ?>><?php echo $dept->department_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-6 col-md-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Course Name <span class="text-danger">*</span></label>
                    <input name="course_name" id="course_name" type="text" class="form-control" placeholder="Enter Course Name" value="<?php echo $courseName; ?>">
                </div>
                <div class="col-lg-6 col-md-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (USD) <span class="text-danger">*</span></label>
                    <input name="amount_usd" id="amount_usd" type="text" class="form-control decimal" placeholder="Enter Amount (USD)" value="<?php echo $amountUsd; ?>">
                </div>
                <div class="col-lg-6 col-md-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" <?php echo ($status == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Description</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Enter Course Description" style="min-height: 100px;"><?php echo $description; ?></textarea>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    // Course Save Function
    $("#courseForm").validate({
        rules: {
            department_id: {
                required: true
            },
            course_name: {
                required: true
            },
            amount_usd: {
                required: true,
                number: true
            },
            status: {
                required: true
            }
        },
        messages: {
            department_id: {
                required: "Please Select Department"
            },
            course_name: {
                required: "Please Enter Course Name"
            },
            amount_usd: {
                required: "Please Enter Course Amount",
                number: "Please enter a valid amount"
            },
            status: {
                required: "Please Select Status"
            }
        },
        submitHandler: function (form) {
            var data = new FormData($('#courseForm').get(0));
            $.ajax({
                url: '<?php echo base_url(); ?>courseFormSave',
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
                        oneClickSubmitBtn();
                        toastr.success(data['message']);
                        setTimeout(function () {
                            window.location.href = "<?php echo base_url(); ?>course-list";
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
</script>
