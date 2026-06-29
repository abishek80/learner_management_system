<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="paymentForm" method="post" enctype="multipart/form-data" class="card px-3 pb-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pt-3 pb-3 sticky-head flex-wrap gap-3">
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?php echo base_url(); ?>payment-list" class="fw-bold text-black"><i class="bx bx-chevron-left fs-2 fw-bold text-black"></i></a>
                    <h4 class="fw-bold mb-0 text-black"><?php echo $formTitle; ?></h4>
                </div>
                <div class="d-flex gap-3 justify-content-end">
                    <a href="<?php echo base_url(); ?>payment-list" class="btn btn-danger px-4 py-2 rounded border-0 fw-bold text-white">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 py-2 rounded border-0 fw-bold text-white">Save</button>
                </div>
            </div>
            <input name="token" id="token" type="hidden" value="<?php echo $token; ?>">
            <input name="payment_id_db" id="payment_id_db" type="hidden" value="<?php echo $paymentId; ?>">
            
            <div class="row g-3 text-dark">
                <!-- Select Department (Category) -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Category (Department) <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select select2" data-placeholder="Select Category">
                        <option value="">Select Category</option>
                        <?php foreach($categories as $cat) { ?>
                            <option value="<?php echo $cat->id; ?>" <?php echo (isset($categoryId) && $cat->id == $categoryId) ? 'selected' : ''; ?>><?php echo $cat->department_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Course -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id" class="form-select select2" data-placeholder="Select Course">
                        <option value="">Select Course</option>
                        <?php foreach($courses as $c) { ?>
                            <option value="<?php echo $c->id; ?>" <?php echo ($c->id == $courseId) ? 'selected' : ''; ?>><?php echo $c->course_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Batch -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Batch <span class="text-danger">*</span></label>
                    <select name="batch_id" id="batch_id" class="form-select select2" data-placeholder="Select Batch">
                        <option value="">Select Batch</option>
                        <?php foreach($batches as $b) { ?>
                            <option value="<?php echo $b->id; ?>" <?php echo (isset($batchId) && $b->id == $batchId) ? 'selected' : ''; ?>><?php echo $b->batch_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Learner -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Learner <span class="text-danger">*</span></label>
                    <select name="learner_id" id="learner_id" class="form-select select2" data-placeholder="Select Learner">
                        <option value="">Select Learner</option>
                        <?php foreach($learners as $l) { ?>
                            <option value="<?php echo $l->id; ?>" <?php echo ($l->id == $learnerId) ? 'selected' : ''; ?>><?php echo $l->name; ?> (<?php echo $l->email; ?>)</option>
                        <?php } ?>
                    </select>
                </div>

                <!-- display_email (Read-only) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Learner Email</label>
                    <input type="text" id="display_email" class="form-control" readonly placeholder="Learner email">
                </div>

                <!-- display_phone (Read-only) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Learner Phone</label>
                    <input type="text" id="display_phone" class="form-control" readonly placeholder="Learner phone">
                </div>

                <!-- display_currency (Read-only) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Preferred Currency</label>
                    <input type="text" id="display_currency" class="form-control" readonly placeholder="Preferred currency">
                </div>

                <!-- display_course_amount (Read-only) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Course Total Amount (USD)</label>
                    <input type="text" id="display_course_amount" class="form-control" readonly placeholder="Total course fee in USD">
                </div>

                <!-- display_unpaid_amount (Read-only) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Course Unpaid Amount (USD)</label>
                    <input type="text" id="display_unpaid_amount" class="form-control text-danger fw-bold" readonly placeholder="Unpaid course fee in USD">
                </div>

                <!-- Amount USD -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (USD) <span class="text-danger">*</span></label>
                    <input name="amount_usd" id="amount_usd" type="text" class="form-control decimal" placeholder="Amount in USD" value="<?php echo $amountUsd; ?>">
                </div>

                <!-- Amount Local -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (Local Currency) <span class="text-danger">*</span></label>
                    <input name="amount_local" id="amount_local" type="text" class="form-control decimal" placeholder="Amount in local currency" value="<?php echo $amountLocal; ?>">
                </div>

                <!-- Payment Date -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Date <span class="text-danger">*</span></label>
                    <input name="payment_date" id="payment_date" type="date" class="form-control date-picker" value="<?php echo $paymentDate; ?>">
                </div>

                <!-- Payment Method -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Method <span class="text-danger">*</span></label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="Cash" <?php echo ($paymentMethod == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                        <option value="Card" <?php echo ($paymentMethod == 'Card') ? 'selected' : ''; ?>>Credit/Debit Card</option>
                        <option value="Bank Transfer" <?php echo ($paymentMethod == 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="PayPal" <?php echo ($paymentMethod == 'PayPal') ? 'selected' : ''; ?>>PayPal</option>
                    </select>
                </div>

                <!-- Payment ID (Txn ID) -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Transaction ID</label>
                    <input name="txn_id" id="txn_id" type="text" class="form-control" placeholder="Enter transaction reference code" value="<?php echo $txnId; ?>">
                </div>

                <!-- Payment Reference -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Reference Details</label>
                    <input name="payment_reference" id="payment_reference" type="text" class="form-control" placeholder="Check numbers, notes, etc." value="<?php echo $paymentReference; ?>">
                </div>

                <!-- Payment Status -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Status <span class="text-danger">*</span></label>
                    <select name="payment_status" id="payment_status" class="form-select">
                        <option value="paid" <?php echo ($paymentStatus == 'paid') ? 'selected' : ''; ?>>Paid</option>
                        <option value="pending" <?php echo ($paymentStatus == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="failed" <?php echo ($paymentStatus == 'failed') ? 'selected' : ''; ?>>Failed</option>
                    </select>
                </div>

                <!-- Bill PDF Upload file -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Upload Bill PDF</label>
                    <input name="bill_pdf" id="bill_pdf" type="file" class="form-control" accept="application/pdf">
                    <?php if (!empty($billPdf)): ?>
                        <div class="mt-2">
                            <a href="<?php echo base_url() . htmlspecialchars($billPdf); ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-file me-1"></i> View Current PDF</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    $(document).ready(function() {
        var currentCurrencyValue = 1.0000;

        // Currency Conversion Calculation using ExchangeRate API
        function triggerPaymentCurrencyConversion() {
            var usdAmount = parseFloat($('#amount_usd').val());
            var unpaidVal = $('#display_unpaid_amount').val();
            if (unpaidVal !== "" && unpaidVal !== null && unpaidVal !== undefined) {
                var unpaidAmount = parseFloat(unpaidVal);
                if (!isNaN(unpaidAmount) && !isNaN(usdAmount) && usdAmount > unpaidAmount) {
                    usdAmount = unpaidAmount;
                    $('#amount_usd').val(usdAmount.toFixed(2));
                    if ($("#paymentForm").data("validator")) {
                        $("#amount_usd").valid();
                    }
                }
            }
            var preferCurrency = $('#display_currency').val();
            
            if (!isNaN(usdAmount) && preferCurrency) {
                preferCurrency = preferCurrency.toUpperCase().trim();
                if (preferCurrency === 'USD') {
                    $('#amount_local').val(usdAmount.toFixed(2));
                } else {
                    $.ajax({
                        url: 'https://open.er-api.com/v6/latest/USD',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (data && data.rates && data.rates[preferCurrency]) {
                                var rate = parseFloat(data.rates[preferCurrency]);
                                var localAmount = usdAmount * rate;
                                $('#amount_local').val(localAmount.toFixed(2));
                            } else {
                                var fallbackRate = parseFloat(currentCurrencyValue) || 1.0;
                                $('#amount_local').val((usdAmount * fallbackRate).toFixed(2));
                            }
                        },
                        error: function() {
                            var fallbackRate = parseFloat(currentCurrencyValue) || 1.0;
                            $('#amount_local').val((usdAmount * fallbackRate).toFixed(2));
                        }
                    });
                }
            } else {
                $('#amount_local').val('');
            }
        }

        function triggerReversePaymentCurrencyConversion() {
            var localAmount = parseFloat($('#amount_local').val());
            var preferCurrency = $('#display_currency').val();
            var unpaidVal = $('#display_unpaid_amount').val();
            var unpaidAmount = parseFloat(unpaidVal);
            
            if (!isNaN(localAmount) && preferCurrency) {
                preferCurrency = preferCurrency.toUpperCase().trim();
                if (preferCurrency === 'USD') {
                    var usdAmount = localAmount;
                    if (!isNaN(unpaidAmount) && usdAmount > unpaidAmount) {
                        usdAmount = unpaidAmount;
                        localAmount = usdAmount;
                        $('#amount_local').val(localAmount.toFixed(2));
                    }
                    $('#amount_usd').val(usdAmount.toFixed(2));
                    if ($("#paymentForm").data("validator")) {
                        $("#amount_usd").valid();
                    }
                } else {
                    $.ajax({
                        url: 'https://open.er-api.com/v6/latest/USD',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var rate = 1.0;
                            if (data && data.rates && data.rates[preferCurrency]) {
                                rate = parseFloat(data.rates[preferCurrency]);
                            } else {
                                rate = parseFloat(currentCurrencyValue) || 1.0;
                            }
                            
                            if (rate > 0) {
                                var usdAmount = localAmount / rate;
                                if (!isNaN(unpaidAmount) && usdAmount > unpaidAmount) {
                                    usdAmount = unpaidAmount;
                                    localAmount = usdAmount * rate;
                                    $('#amount_local').val(localAmount.toFixed(2));
                                }
                                $('#amount_usd').val(usdAmount.toFixed(2));
                            }
                            if ($("#paymentForm").data("validator")) {
                                $("#amount_usd").valid();
                            }
                        },
                        error: function() {
                            var rate = parseFloat(currentCurrencyValue) || 1.0;
                            if (rate > 0) {
                                var usdAmount = localAmount / rate;
                                if (!isNaN(unpaidAmount) && usdAmount > unpaidAmount) {
                                    usdAmount = unpaidAmount;
                                    localAmount = usdAmount * rate;
                                    $('#amount_local').val(localAmount.toFixed(2));
                                }
                                $('#amount_usd').val(usdAmount.toFixed(2));
                            }
                            if ($("#paymentForm").data("validator")) {
                                $("#amount_usd").valid();
                            }
                        }
                    });
                }
            } else {
                $('#amount_usd').val('');
                if ($("#paymentForm").data("validator")) {
                    $("#amount_usd").valid();
                }
            }
        }

        $(document).on('input', '#amount_usd', function() {
            triggerPaymentCurrencyConversion();
        });

        $(document).on('input', '#amount_local', function() {
            triggerReversePaymentCurrencyConversion();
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

        // 2. Cascading course -> batches
        $('#course_id').on('change', function() {
            var course_id = $(this).val();
            if (course_id) {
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
                        
                        var selectedBatchId = '<?php echo $batchId; ?>';
                        if (selectedBatchId) {
                            batchSelect.val(selectedBatchId);
                        }
                        batchSelect.trigger('change');
                    }
                });
            } else {
                $('#batch_id').empty().append('<option value="">Select Batch</option>').trigger('change');
            }
        });

        // 2.5 Cascading batch -> learners
        $('#batch_id').on('change', function() {
            var batch_id = $(this).val();
            if (batch_id) {
                $.ajax({
                    url: '<?php echo base_url(); ?>get_learners_by_batch',
                    type: 'POST',
                    dataType: 'json',
                    data: { batch_id: batch_id },
                    success: function(data) {
                        var learnerSelect = $('#learner_id');
                        learnerSelect.empty();
                        learnerSelect.append('<option value="">Select Learner</option>');
                        $.each(data, function(index, learner) {
                            learnerSelect.append('<option value="' + learner.id + '">' + learner.name + ' (' + learner.email + ')</option>');
                        });
                        
                        var selectedLearnerId = '<?php echo $learnerId; ?>';
                        if (selectedLearnerId) {
                            learnerSelect.val(selectedLearnerId);
                        }
                        learnerSelect.trigger('change');
                    }
                });
            } else {
                $('#learner_id').empty().append('<option value="">Select Learner</option>').trigger('change');
            }
        });

        // 3. Learner selected -> fetch info
        $('#learner_id').on('change', function() {
            var learner_id = $(this).val();
            var course_id = $('#course_id').val();
            var payment_id_db = $('#payment_id_db').val();
            
            if (learner_id && course_id) {
                $.ajax({
                    url: '<?php echo base_url(); ?>get_learner_enrollment_details',
                    type: 'POST',
                    dataType: 'json',
                    data: { 
                        learner_id: learner_id, 
                        course_id: course_id,
                        payment_id_db: payment_id_db
                    },
                    success: function(data) {
                        if (data) {
                            $('#display_email').val(data.email);
                            $('#display_phone').val(data.phone_number);
                            $('#display_currency').val(data.prefer_currency);
                            $('#display_course_amount').val(data.course_amount.toFixed(2));
                            $('#display_unpaid_amount').val(data.unpaid_amount.toFixed(2));
                            currentCurrencyValue = data.currency_value;
                            
                            // Recalculate currency conversion if payment amount has a value
                            triggerPaymentCurrencyConversion();
                        }
                    }
                });
            } else {
                $('#display_email').val('');
                $('#display_phone').val('');
                $('#display_currency').val('');
                $('#display_course_amount').val('');
                $('#display_unpaid_amount').val('');
                currentCurrencyValue = 1.0000;
            }
        });

        // Trigger cascade on page ready
        if ($('#category_id').val()) {
            $('#category_id').trigger('change');
        }
    });

    $.validator.addMethod("maxUnpaid", function(value, element) {
        var unpaidVal = $('#display_unpaid_amount').val();
        if (unpaidVal === "" || unpaidVal === null || unpaidVal === undefined) {
            return true;
        }
        var unpaidAmount = parseFloat(unpaidVal);
        var enteredAmount = parseFloat(value);
        if (isNaN(unpaidAmount) || isNaN(enteredAmount)) {
            return true;
        }
        return enteredAmount <= (unpaidAmount + 0.009);
    }, "Entered amount cannot exceed the course unpaid amount.");

    // Save Function with validation
    $("#paymentForm").validate({
        rules: {
            category_id: { required: true },
            course_id: { required: true },
            batch_id: { required: true },
            learner_id: { required: true },
            amount_local: { required: true, number: true },
            amount_usd: { 
                required: true, 
                number: true, 
                maxUnpaid: true 
            },
            payment_date: { required: true },
            payment_method: { required: true },
            payment_status: { required: true }
        },
        messages: {
            category_id: "Please select category",
            course_id: "Please select course",
            batch_id: "Please select batch",
            learner_id: "Please select learner",
            amount_local: "Please enter local currency amount",
            amount_usd: {
                required: "Please enter USD amount",
                number: "Please enter a valid number",
                maxUnpaid: "Entered amount cannot exceed the course unpaid amount"
            },
            payment_date: "Please select payment date",
            payment_method: "Please select payment method",
            payment_status: "Please select payment status"
        },
        submitHandler: function (form) {
            var data = new FormData($('#paymentForm').get(0));
            $.ajax({
                url: '<?php echo base_url(); ?>paymentFormSave',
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
                            window.location.href = "<?php echo base_url(); ?>payment-list";
                        }, 1500);
                    }
                }
            });
            return false;
        }
    });
</script>
