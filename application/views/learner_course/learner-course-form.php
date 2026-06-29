<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="lcForm" method="post" class="card px-3 pb-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pt-3 pb-3 sticky-head flex-wrap gap-3">
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?php echo base_url(); ?>learner-course-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                    <h4 class="fw-bold mb-0 text-black"><?php echo $formTitle; ?></h4>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <a href="<?php echo base_url(); ?>learner-course-list" class="btn btn-danger px-4 py-2 rounded border-0 fw-bold text-white">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 py-2 rounded border-0 fw-bold text-white">Save</button>
                </div>
            </div>
            <input name="token" id="token" type="hidden" value="<?php echo $token; ?>">
            <input name="lc_id" id="lc_id" type="hidden" value="<?php echo $lcId; ?>">
            <input name="currency_value" id="currency_value" type="hidden" value="<?php echo $currencyValue; ?>">
            
            <div class="row g-3 text-dark">
                <!-- Select Learner -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Learner <span class="text-danger">*</span></label>
                    <select name="learner_id" id="learner_id" class="form-select select2" data-placeholder="Select Learner">
                        <?php foreach($learners as $l) { ?>
                            <option value="<?php echo $l->id; ?>" <?php echo ($l->id == $learnerId) ? 'selected' : ''; ?>><?php echo $l->name; ?> (<?php echo $l->email; ?>)</option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Category (Department) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Category (Department) <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select select2" data-placeholder="Select Category">
                        <?php foreach($categories as $cat) { ?>
                            <option value="<?php echo $cat->id; ?>" <?php echo ($cat->id == $categoryId) ? 'selected' : ''; ?>><?php echo $cat->department_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Course -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id" class="form-select select2" data-placeholder="Select Course">
                        <option value="">Select Course</option>
                        <?php foreach($courses as $c) { ?>
                            <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $courseId) ? 'selected' : ''; ?>><?php echo $c->course_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Batch -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Batch <span class="text-danger">*</span></label>
                    <select name="batch_id" id="batch_id" class="form-select select2" data-placeholder="Select Batch">
                        <option value="">Select Batch</option>
                        <?php foreach($batches as $b) { ?>
                            <option value="<?php echo $b->id; ?>" <?php echo ($b->id == $batchId) ? 'selected' : ''; ?>><?php echo $b->batch_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Counselor -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Counselor <span class="text-danger">*</span></label>
                    <select name="counselor_id" id="counselor_id" class="form-select select2" data-placeholder="Select Counselor">
                        <option value="">Select Counselor</option>
                        <?php foreach($counselors as $co) { ?>
                            <option value="<?php echo $co->id; ?>" <?php echo ($co->id == $counselorId) ? 'selected' : ''; ?>><?php echo $co->name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Amount (USD) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (USD) <span class="text-danger">*</span></label>
                    <input name="amount_usd" id="amount_usd" type="text" class="form-control decimal" placeholder="Course price in USD" value="<?php echo $amountUsd; ?>">
                </div>

                <!-- Prefer Currency -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Prefer Currency <span class="text-danger">*</span></label>
                    <input name="prefer_currency" id="prefer_currency" type="text" class="form-control text-only" placeholder="e.g. INR, GBP, EUR" value="<?php echo $preferCurrency; ?>">
                </div>

                <!-- Amount (Preferred Currency) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (Preferred Currency)</label>
                    <input name="amount_preferred" id="amount_preferred" type="text" class="form-control decimal" readonly placeholder="Calculated local amount" value="<?php echo (!empty($amountUsd) && !empty($currencyValue)) ? number_format((float)$amountUsd * (float)$currencyValue, 2, '.', '') : ''; ?>">
                </div>

                <!-- Classes Schedule Type (weekly / monthly) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Classes Schedule Type <span class="text-danger">*</span></label>
                    <select name="classes_type" id="classes_type" class="form-select">
                        <option value="weekly" <?php echo ($classesType == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
                        <option value="monthly" <?php echo ($classesType == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                    </select>
                </div>



                <!-- EMI Count -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">EMI Count <span class="text-danger">*</span></label>
                    <input name="emi_count" id="emi_count" type="text" class="form-control number-only" placeholder="Number of EMIs" value="<?php echo $emiCount; ?>">
                </div>

                <!-- Status -->
                <div class="col-lg-4 col-md-12 col-sm-12">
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
    $(document).ready(function() {
        // Currency Conversion Calculation using ExchangeRate API
        function triggerCurrencyConversion() {
            var usdAmount = parseFloat($('#amount_usd').val());
            var preferCurrency = $('#prefer_currency').val().toUpperCase().trim();
            
            if (!isNaN(usdAmount) && preferCurrency) {
                if (preferCurrency === 'USD') {
                    $('#currency_value').val('1.0000');
                    $('#amount_preferred').val(usdAmount.toFixed(2));
                } else {
                    // Fetch exchange rate from API
                    $.ajax({
                        url: 'https://open.er-api.com/v6/latest/USD',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (data && data.rates && data.rates[preferCurrency]) {
                                var rate = parseFloat(data.rates[preferCurrency]);
                                $('#currency_value').val(rate.toFixed(4));
                                var localAmount = usdAmount * rate;
                                $('#amount_preferred').val(localAmount.toFixed(2));
                            } else {
                                $('#currency_value').val('1.0000');
                                $('#amount_preferred').val(usdAmount.toFixed(2));
                            }
                        },
                        error: function() {
                            $('#currency_value').val('1.0000');
                            $('#amount_preferred').val(usdAmount.toFixed(2));
                        }
                    });
                }
            } else {
                $('#amount_preferred').val('');
            }
        }

        $(document).on('input', '#amount_usd', function() {
            triggerCurrencyConversion();
        });

        $(document).on('input', '#prefer_currency', function() {
            triggerCurrencyConversion();
        });

        // 0. When learner is selected, fetch their preferred currency
        $('#learner_id').on('change', function() {
            var learner_id = $(this).val();
            if (learner_id) {
                $.ajax({
                    url: '<?php echo base_url(); ?>get_learner_preferred_currency',
                    type: 'POST',
                    dataType: 'json',
                    data: { learner_id: learner_id },
                    success: function(data) {
                        if (data && data.prefer_currency) {
                            $('#prefer_currency').val(data.prefer_currency);
                            triggerCurrencyConversion();
                        }
                    }
                });
            }
        });

        // 1. Cascading category -> courses
        $('#category_id').on('change', function() {
            var department_id = $(this).val();
            if (department_id) {
                $.ajax({
                    url: '<?php echo base_url(); ?>get_courses_by_dept',
                    type: 'POST',
                    dataType: 'json',
                    data: { department_id: department_id },
                    success: function(data) {
                        var courseSelect = $('#course_id');
                        courseSelect.empty();
                        courseSelect.append('<option value="">Select Course</option>');
                        $.each(data, function(index, course) {
                            courseSelect.append('<option value="' + course.id + '">' + course.course_name + '</option>');
                        });
                        // Set selected if we are editing
                        var selectedCourseId = '<?php echo $courseId; ?>';
                        if (selectedCourseId) {
                            courseSelect.val(selectedCourseId);
                        }
                        courseSelect.trigger('change');
                    }
                });
            } else {
                $('#course_id').empty().append('<option value="">Select Course</option>').trigger('change');
            }
        });

        // 2. Auto price retrieval and cascading batches on course selection
        $('#course_id').on('change', function() {
            var course_id = $(this).val();
            if (course_id) {
                // Fetch price
                $.ajax({
                    url: '<?php echo base_url(); ?>get_course_price',
                    type: 'POST',
                    dataType: 'json',
                    data: { course_id: course_id },
                    success: function(data) {
                        $('#amount_usd').val(data.amount_usd);
                        triggerCurrencyConversion();
                    }
                });

                // Fetch batches
                $.ajax({
                    url: '<?php echo base_url(); ?>get_batches_by_course',
                    type: 'POST',
                    dataType: 'json',
                    data: { course_id: course_id },
                    success: function(data) {
                        var batchSelect = $('#batch_id');
                        batchSelect.empty();
                        batchSelect.append('<option value="">Select Batch</option>');
                        $.each(data, function(index, batch) {
                            batchSelect.append('<option value="' + batch.id + '">' + batch.batch_name + '</option>');
                        });
                        // Set selected if we are editing
                        var selectedBatchId = '<?php echo $batchId; ?>';
                        if (selectedBatchId) {
                            batchSelect.val(selectedBatchId);
                        }
                        batchSelect.trigger('change');
                    }
                });
            } else {
                $('#amount_usd').val('');
                $('#batch_id').empty().append('<option value="">Select Batch</option>').trigger('change');
            }
        });

        // Trigger initial category load on page ready
        if ($('#category_id').val()) {
            $('#category_id').trigger('change');
        }

        // Initial currency trigger if loaded in edit mode
        triggerCurrencyConversion();
    });

    // Save Function with validation
    $("#lcForm").validate({
        rules: {
            learner_id: { required: true },
            category_id: { required: true },
            course_id: { required: true },
            batch_id: { required: true },
            counselor_id: { required: true },
            amount_usd: { required: true, number: true },
            prefer_currency: { required: true },
            classes_type: { required: true },
            emi_count: { required: true, digits: true },
            status: { required: true }
        },
        messages: {
            learner_id: "Please select learner",
            category_id: "Please select category",
            course_id: "Please select course",
            batch_id: "Please select batch",
            counselor_id: "Please select counselor",
            amount_usd: "Please enter USD amount",
            prefer_currency: "Please enter currency code",
            classes_type: "Please select schedule type",
            emi_count: "Please enter number of EMIs",
            status: "Please select status"
        },
        submitHandler: function (form) {
            var data = new FormData($('#lcForm').get(0));
            $.ajax({
                url: '<?php echo base_url(); ?>learner_courseFormSave',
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
                            window.location.href = "<?php echo base_url(); ?>learner-course-list";
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
</script>
