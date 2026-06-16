<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <form id="paymentForm" method="post" class="card px-3 pb-3">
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
                <!-- Select Learner -->
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Learner <span class="text-danger">*</span></label>
                    <select name="learner_id" id="learner_id" class="form-select select2" data-placeholder="Select Learner">
                        <?php foreach($learners as $l) { ?>
                            <option value="<?php echo $l->id; ?>" <?php echo ($l->id == $learnerId) ? 'selected' : ''; ?>><?php echo $l->name; ?> (<?php echo $l->email; ?>)</option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Select Course (Cascading based on Learner's enrollments) -->
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Select Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id" class="form-select select2" data-placeholder="Select Course">
                        <?php foreach($courses as $c) { ?>
                            <option value="<?php echo $c->course_id; ?>" <?php echo ($c->course_id == $courseId) ? 'selected' : ''; ?>><?php echo $c->course_name; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Amount Local -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (Local Currency) <span class="text-danger">*</span></label>
                    <input name="amount_local" id="amount_local" type="text" class="form-control decimal" placeholder="Amount in local currency" value="<?php echo $amountLocal; ?>">
                </div>

                <!-- Amount USD -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Amount (USD) <span class="text-danger">*</span></label>
                    <input name="amount_usd" id="amount_usd" type="text" class="form-control decimal" placeholder="Amount in USD" value="<?php echo $amountUsd; ?>">
                </div>

                <!-- Payment Date -->
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Date <span class="text-danger">*</span></label>
                    <input name="payment_date" id="payment_date" type="date" class="form-control date-picker" value="<?php echo $paymentDate; ?>">
                </div>

                <!-- Payment Method -->
                <div class="col-lg-3 col-md-6 col-sm-12">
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
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <label class="w-100 fw-bold text-black mb-2 fs-14px">Payment Status <span class="text-danger">*</span></label>
                    <select name="payment_status" id="payment_status" class="form-select">
                        <option value="paid" <?php echo ($paymentStatus == 'paid') ? 'selected' : ''; ?>>Paid</option>
                        <option value="pending" <?php echo ($paymentStatus == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="failed" <?php echo ($paymentStatus == 'failed') ? 'selected' : ''; ?>>Failed</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    $(document).ready(function() {
        var courseDataStore = [];

        // 1. When learner is selected, fetch their enrolled courses
        $('#learner_id').on('change', function() {
            var learner_id = $(this).val();
            if (learner_id) {
                $.ajax({
                    url: '<?php echo base_url(); ?>get_learner_enrolled_courses',
                    type: 'POST',
                    dataType: 'json',
                    data: { learner_id: learner_id },
                    success: function(data) {
                        courseDataStore = data; // store locally
                        var courseSelect = $('#course_id');
                        courseSelect.empty();
                        $.each(data, function(index, item) {
                            courseSelect.append('<option value="' + item.course_id + '">' + item.course_name + '</option>');
                        });
                        courseSelect.trigger('change');
                    }
                });
            } else {
                $('#course_id').empty().trigger('change');
                courseDataStore = [];
            }
        });

        // 2. When course is selected, auto fill USD Amount and Converted Local Amount
        $('#course_id').on('change', function() {
            var course_id = $(this).val();
            if (course_id && courseDataStore.length > 0) {
                var match = courseDataStore.find(function(item) {
                    return item.course_id == course_id;
                });
                if (match) {
                    var usd = parseFloat(match.amount_usd);
                    var rate = parseFloat(match.currency_value);
                    $('#amount_usd').val(usd.toFixed(2));
                    $('#amount_local').val((usd * rate).toFixed(2));
                }
            } else {
                // If editing, don't clear values if we already have them loaded initially
                if ($('#payment_id_db').val() === "") {
                    $('#amount_usd').val('');
                    $('#amount_local').val('');
                }
            }
        });

        // Trigger change on load to fetch courses if learner is pre-selected (only in Add mode)
        if ($('#payment_id_db').val() === "" && $('#learner_id').val()) {
            $('#learner_id').trigger('change');
        }
    });

    // Save Function with validation
    $("#paymentForm").validate({
        rules: {
            learner_id: { required: true },
            course_id: { required: true },
            amount_local: { required: true, number: true },
            amount_usd: { required: true, number: true },
            payment_date: { required: true },
            payment_method: { required: true },
            payment_status: { required: true }
        },
        messages: {
            learner_id: "Please select learner",
            course_id: "Please select course",
            amount_local: "Please enter local currency amount",
            amount_usd: "Please enter USD amount",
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
