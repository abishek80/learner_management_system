<section class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex flex-wrap gap-2 gap-md-3 mb-3">
            <a href="<?php echo base_url(); ?>learner-course-list" class="<?php echo ($activeLink == '') ? 'bg-primary text-white' : 'bg-white text-primary'; ?> px-4 py-2 px-md-5 shadow shadow-sm fw-bold lh-1 rounded-2 border-primary border border-3 border-end-0 border-start-0 border-top-0">All</a>
            <a href="<?php echo base_url(); ?>learner-course-list/active" class="<?php echo ($activeLink == 'active') ? 'bg-success text-white' : 'bg-white text-success'; ?> px-4 py-2 px-md-5 shadow shadow-sm fw-bold lh-1 rounded-2 border-success border border-3 border-end-0 border-start-0 border-top-0">Active</a>
            <a href="<?php echo base_url(); ?>learner-course-list/inactive" class="<?php echo ($activeLink == 'inactive') ? 'bg-danger text-white' : 'bg-white text-danger'; ?> px-4 py-2 px-md-5 shadow shadow-sm fw-bold lh-1 rounded-2 border-danger border border-3 border-end-0 border-start-0 border-top-0">Inactive</a>
        </div>
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center border-bottom mb-3 pb-3 flex-wrap gap-3">
                <h4 class="fw-bold mb-0 text-black">Learner Courses Enrolment</h4>
                <a href="<?php echo base_url(); ?>learner-course-add" class="btn btn-primary px-4 py-2 rounded text-white">Enroll Learner</a>
            </div>
            <div class="table-responsive">
                <table class="zero_config table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="w-min-40">S. No</th>
                            <th>Learner Name</th>
                            <th>Course Name</th>
                            <th>Batch Name</th>
                            <th>Department</th>
                            <th>Classes Count</th>
                            <th>Amount (USD)</th>
                            <th>Preferred Rate</th>
                            <th>Status</th>
                            <th class="w-min-50">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i=1;
                            foreach ($learnerCourseList as $row) { 
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo $row->learner_name; ?></td>
                            <td class="text-capitalize fw-semibold text-dark"><?php echo $row->course_name; ?></td>
                            <td class="text-capitalize text-muted"><?php echo htmlspecialchars($row->batch_name ?? 'None'); ?></td>
                            <td class="text-muted"><?php echo $row->department_name; ?></td>
                            <td><?php echo htmlspecialchars($row->batch_class_count ?? 0); ?> (<?php echo $row->classes_type; ?>)</td>
                            <td class="fw-bold">$<?php echo number_format($row->amount_usd, 2); ?></td>
                            <td class="fw-semibold text-primary">
                                <?php echo $row->prefer_currency . ' ' . number_format($row->amount_usd * $row->currency_value, 2); ?>
                            </td>
                            <td>
                                <?php if($row->status == 'active') { ?>
                                    <a href="javascript:void(0);" data-value="inactive" data-tablename="learner_course" data-rowid="<?php echo $row->id; ?>" data-link="<?php echo base_url(); ?>learner-course-list" class="text-success changeStatus" data-toggle="tooltip" data-placement="top" title="Status Change"> Active </a>
                                <?php } elseif($row->status == 'inactive') { ?>
                                    <a href="javascript:void(0);" data-value="active" data-tablename="learner_course" data-rowid="<?php echo $row->id; ?>" data-link="<?php echo base_url(); ?>learner-course-list" class="text-danger changeStatus" data-toggle="tooltip" data-placement="top" title="Status Change"> Inactive </a>
                                <?php } ?>
                            </td>
                            <td class="px-2">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="javascript:void(0);" class="box-hover getLcId" data-lcid="<?php echo $row->id; ?>" data-bs-toggle="modal" data-bs-target="#view_modal" data-toggle="tooltip" data-placement="top" title="View"> <i class="bx bx-show-alt"></i> </a>
                                    <a href="<?php echo base_url() . 'learner-course-edit/' . $row->id; ?>" class="box-hover" data-toggle="tooltip" data-placement="top" title="Edit"> <i class="bx bx-edit-alt"></i> </a>
                                    <a href="javascript:void(0);" data-rowid="<?php echo $row->id; ?>" data-tablename="learner_course" data-link="<?php echo base_url(); ?>learner-course-list" class="box-hover trashItem" data-toggle="tooltip" data-placement="top" title="Delete"> <i class="bx bx-trash"></i> </a>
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
                        <div id="lcLearnerName" class="text-capitalize text-black fs-5 fw-semibold"></div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Category / Department</label>
                        <div id="lcCategoryName" class="text-capitalize text-black"></div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Course Name</label>
                        <div id="lcCourseName" class="text-capitalize text-black fs-6 fw-semibold"></div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Batch Name</label>
                        <div id="lcBatchName" class="text-capitalize text-black fs-6 fw-semibold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">USD Amount</label>
                        <div id="lcAmountUsd" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Prefer Currency</label>
                        <div id="lcPreferCurrency" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Exchange Rate Value</label>
                        <div id="lcCurrencyValue" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Calculated Total</label>
                        <div id="lcLocalTotal" class="text-primary fw-bold"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Classes Schedule</label>
                        <div id="lcClassesSchedule" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Classes Count</label>
                        <div id="lcClassesCount" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Counselor</label>
                        <div id="lcCounselorName" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">EMI Count</label>
                        <div id="lcEmiCount" class="text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Status</label>
                        <div id="status" class="text-capitalize text-black"></div>
                    </div>
                    <div class="col-6">
                        <label class="w-100 fw-bold text-black mb-1">Enrolled By</label>
                        <div id="createdBy" class="text-capitalize text-black"></div>
                    </div>
                    <div class="col-12">
                        <label class="w-100 fw-bold text-black mb-1">Enrolled At</label>
                        <div id="createdAt" class="text-capitalize text-black"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on("click", ".getLcId", function(e){
        var lcId = $(this).data("lcid");
        $.ajax({
            type: "POST",
            headers: {
                "X-CSRFToken": csrftoken
            },
            url: '<?php echo base_url(); ?>getLearnerCourseDetail',
            dataType: "json",
            data: {lcId},
            success: function (data) {
                $('#headingTitle').html('<h5 class="mb-0 text-black text-center lh-base fw-bold text-capitalize">Enrollment Details</h5>');
                $('#lcLearnerName').html(data.learnerName);
                $('#lcCategoryName').html(data.categoryName);
                $('#lcCourseName').html(data.courseName);
                $('#lcBatchName').html(data.batchName);
                $('#lcAmountUsd').html(data.amountUsd);
                $('#lcPreferCurrency').html(data.preferCurrency);
                $('#lcCurrencyValue').html(data.currencyValue);
                $('#lcLocalTotal').html(data.localTotal);
                $('#lcClassesSchedule').html(data.classesType);
                $('#lcClassesCount').html(data.classesCount);
                $('#lcCounselorName').html(data.counselorName);
                $('#lcEmiCount').html(data.emiCount);
                $('#status').html(data.status);
                $('#createdBy').html(data.createdBy);
                $('#createdAt').html(data.createdAt);
            }
        });
        e.preventDefault();
        return false;
    });
</script>
