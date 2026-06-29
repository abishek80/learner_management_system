<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="learnerForm" method="post" class="card px-3 pb-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pt-3 pb-3 sticky-head flex-wrap gap-3">
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?php echo base_url(); ?>learner-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                    <h4 class="fw-bold mb-0 text-black"><?php echo $formTitle; ?></h4>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <a href="<?php echo base_url(); ?>learner-list" class="btn btn-danger px-4 py-2 rounded border-0 fw-bold text-white">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 py-2 rounded border-0 fw-bold text-white">Save</button>
                </div>
            </div>
            <input name="token" id="token" type="hidden" value="<?php echo $token; ?>">
            <input name="learner_id" id="learner_id" type="hidden" value="<?php echo $learnerId; ?>">
            
            <div class="row g-3 text-dark">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Learner Name <span class="text-danger">*</span></label>
                    <input name="name" id="name" type="text" class="form-control" placeholder="Enter Full Name" value="<?php echo $name; ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Email Address <span class="text-danger">*</span></label>
                    <input name="email" id="email" type="email" class="form-control" placeholder="Enter Email Address" value="<?php echo $email; ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Phone Number <span class="text-danger">*</span></label>
                    <input name="phone_number" id="phone_number" type="text" class="form-control number-only" placeholder="Enter 10-digit Phone Number" value="<?php echo $phoneNumber; ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Country <span class="text-danger">*</span></label>
                    <input name="country" id="country" type="text" class="form-control" placeholder="Enter Country" value="<?php echo $country; ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Preferred Currency <span class="text-danger">*</span></label>
                    <input name="prefer_currency" id="prefer_currency" type="text" class="form-control text-only" placeholder="e.g. USD, INR, EUR" value="<?php echo $preferCurrency; ?>">
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" <?php echo ($status == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Address <span class="text-danger">*</span></label>
                    <textarea name="address" id="address" class="form-control" placeholder="Enter Physical Address" style="min-height: 100px;"><?php echo $address; ?></textarea>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    // Learner Save Function
    $("#learnerForm").validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            phone_number: {
                required: true,
                digits: true,
                minlength: 10,
                maxlength: 10
            },
            country: {
                required: true
            },
            prefer_currency: {
                required: true
            },
            address: {
                required: true
            },
            status: {
                required: true
            }
        },
        messages: {
            name: {
                required: "Please Enter Learner Name"
            },
            email: {
                required: "Please Enter Email Address",
                email: "Please Enter a valid Email Address"
            },
            phone_number: {
                required: "Please Enter Phone Number",
                digits: "Please Enter numbers only",
                minlength: "Phone number must be 10 digits",
                maxlength: "Phone number must be 10 digits"
            },
            country: {
                required: "Please Enter Country"
            },
            prefer_currency: {
                required: "Please Enter Preferred Currency"
            },
            address: {
                required: "Please Enter Address"
            },
            status: {
                required: "Please Select Status"
            }
        },
        submitHandler: function (form) {
            var data = new FormData($('#learnerForm').get(0));
            $.ajax({
                url: '<?php echo base_url(); ?>learnerFormSave',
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
                            window.location.href = "<?php echo base_url(); ?>learner-list";
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
</script>
