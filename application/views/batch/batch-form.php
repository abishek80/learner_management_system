<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="batchForm" method="post" class="card px-3 pb-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pt-3 pb-3 sticky-head flex-wrap gap-3">
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?php echo base_url(); ?>batch-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                    <h4 class="fw-bold mb-0 text-black"><?php echo $formTitle; ?></h4>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <a href="<?php echo base_url(); ?>batch-list" class="btn btn-danger px-4 py-2 rounded border-0 fw-bold text-white">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 py-2 rounded border-0 fw-bold text-white">Save</button>
                </div>
            </div>
            <input name="token" id="token" type="hidden" value="<?php echo $token; ?>">
            <input name="batch_id" id="batch_id" type="hidden" value="<?php echo $batchId; ?>">
            <div class="row g-3">
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id" class="form-select select2" data-placeholder="Select Course">
                        <option value="">Select Course</option>
                        <?php foreach($courses as $c) { ?>
                            <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $courseId) ? 'selected' : ''; ?>><?php echo $c->course_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Batch Name <span class="text-danger">*</span></label>
                    <input name="batch_name" id="batch_name" type="text" class="form-control" placeholder="Enter Batch Name" value="<?php echo htmlspecialchars($batchName); ?>">
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Class Count <span class="text-danger">*</span></label>
                    <input name="class_count" id="class_count" type="text" class="form-control number-only" placeholder="Enter Class Count" value="<?php echo htmlspecialchars($classCount); ?>">
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" <?php echo ($status == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    // Batch Save Function with validation
    $("#batchForm").validate({
        rules: {
            course_id: {
                required: true
            },
            batch_name: {
                required: true
            },
            class_count: {
                required: true,
                digits: true
            },
            status: {
                required: true
            }
        },
        messages: {
            course_id: {
                required: "Please Select Course"
            },
            batch_name: {
                required: "Please Enter Batch Name"
            },
            class_count: {
                required: "Please Enter Class Count",
                digits: "Please enter a valid number"
            },
            status: {
                required: "Please Select Status"
            }
        },
        submitHandler: function (form) {
            var data = new FormData($('#batchForm').get(0));
            $.ajax({
                url: '<?php echo base_url(); ?>batchFormSave',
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
                            window.location.href = "<?php echo base_url(); ?>batch-list";
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
</script>
