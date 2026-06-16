<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="counselorForm" method="post" class="card px-3 pb-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pt-3 pb-3 sticky-head flex-wrap gap-3">
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?php echo base_url(); ?>counselor-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                    <h4 class="fw-bold mb-0 text-black"><?php echo $formTitle; ?></h4>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <a href="<?php echo base_url(); ?>counselor-list" class="btn btn-danger px-4 py-2 rounded border-0 fw-bold text-white">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 py-2 rounded border-0 fw-bold text-white">Save</button>
                </div>
            </div>
            <input name="token" id="token" type="hidden" value="<?php echo $token; ?>">
            <input name="counselor_id" id="counselor_id" type="hidden" value="<?php echo $counselorId; ?>">
            <div class="row g-3">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Counselor Name <span class="text-danger">*</span></label>
                    <input name="name" id="name" type="text" class="form-control" placeholder="Enter Name" value="<?php echo htmlspecialchars($name); ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Email <span class="text-danger">*</span></label>
                    <input name="email" id="email" type="email" class="form-control" placeholder="Enter Email" value="<?php echo htmlspecialchars($email); ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Phone Number <span class="text-danger">*</span></label>
                    <input name="phone_number" id="phone_number" type="text" class="form-control" placeholder="Enter Phone Number" value="<?php echo htmlspecialchars($phone_number); ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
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
    // Counselor Save Function with validation
    $("#counselorForm").validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            phone_number: {
                required: true
            },
            status: {
                required: true
            }
        },
        messages: {
            name: {
                required: "Please Enter Name"
            },
            email: {
                required: "Please Enter Email",
                email: "Please enter a valid email address"
            },
            phone_number: {
                required: "Please Enter Phone Number"
            },
            status: {
                required: "Please Select Status"
            }
        },
        submitHandler: function (form) {
            var data = new FormData($('#counselorForm').get(0));
            $.ajax({
                url: '<?php echo base_url(); ?>counselorFormSave',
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
                            window.location.href = "<?php echo base_url(); ?>counselor-list";
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
</script>
