<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Web extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Check if user is logged in
        if (!$this->session->userdata('loggedin')) {
            redirect(base_url() . 'login');
        }
    }

    public function index()
    {
        // Active Learners Count
        $this->db->where(array('status' => 'active', 'delete_status' => 0));
        $data['active_learners'] = $this->db->count_all_results('learner');

        // Overall Collection
        $this->db->select_sum('amount_local');
        $this->db->where('delete_status', 0);
        $pay_query = $this->db->get('payment');
        $data['overall_collection'] = $pay_query->row()->amount_local ?? 0.00;

        // Overall Courses
        $this->db->where('delete_status', 0);
        $data['overall_courses'] = $this->db->count_all_results('course');

        $query = $this->db->query("
            SELECT 
                d.id AS category_id, 
                d.department_name,
                (SELECT COUNT(c.id) FROM course c WHERE c.department_id = d.id AND c.delete_status = 0) AS course_count,
                COALESCE(
                    (SELECT SUM(lc.amount_usd) 
                     FROM learner_course lc 
                     WHERE lc.category_id = d.id AND lc.delete_status = 0), 0
                ) AS total_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     JOIN learner_course lc ON lc.learner_id = p.learner_id AND lc.course_id = p.course_id
                     WHERE lc.category_id = d.id AND p.payment_status = 'paid' AND p.delete_status = 0 AND lc.delete_status = 0), 0
                ) AS paid_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     JOIN learner_course lc ON lc.learner_id = p.learner_id AND lc.course_id = p.course_id
                     WHERE lc.category_id = d.id AND p.payment_status = 'pending' AND p.delete_status = 0 AND lc.delete_status = 0), 0
                ) AS unpaid_amount
            FROM department d
            WHERE d.delete_status = 0
            ORDER BY d.department_name ASC
        ");

        $data['categories'] = $query->result();
        $data['activeLink'] = 'reports';

        $this->load->view('settings/header');
        $this->load->view('dashboard', $data);
        $this->load->view('settings/footer');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url() . 'login');
    }

    // Generic AJAX Helpers
    public function changeStatus() {
        $fieldId = $this->input->post('fieldId');
        $tableName = $this->input->post('tableName');
        $statusValue = $this->input->post('statusValue');
        
        $columnName = ($tableName == 'payment') ? 'payment_status' : 'status';
        
        $update = $this->commonmodel->update_record($tableName, array('id' => $fieldId), array($columnName => $statusValue));
        if ($update) {
            $data["isError"] = FALSE;
            $data["message"] = "Status changed successfully.";
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to change status.";
        }
        echo json_encode($data);
    }

    public function deleteRecord() {
        $fieldId = $this->input->post('fieldId');
        $tableName = $this->input->post('tableName');
        
        $update = $this->commonmodel->update_record($tableName, array('id' => $fieldId), array('delete_status' => 1));
        if ($update) {
            $data["isError"] = FALSE;
            $data["message"] = "Record deleted successfully.";
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to delete record.";
        }
        echo json_encode($data);
    }

    // ----------------------------------------------------
    // DEPARTMENT MODULE
    // ----------------------------------------------------
    public function department_list($activeLink = '')
    {
        $where = array('delete_status' => 0);
        if ($activeLink == 'active') {
            $where['status'] = 'active';
        } elseif ($activeLink == 'inactive') {
            $where['status'] = 'inactive';
        }
        $data['departmentList'] = $this->commonmodel->get_records('department', $where, 'id', 'DESC');
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('department/department-list', $data);
        $this->load->view('settings/footer');
    }
    
    public function department_add()
    {
        $data['formTitle'] = "Add Department";
        $data['token'] = md5(uniqid(rand(), true));
        $data['departmentId'] = "";
        $data['departmentName'] = "";
        $data['status'] = "active";

        $this->load->view('settings/header');
        $this->load->view('department/department-form', $data);
        $this->load->view('settings/footer');
    }

    public function department_edit($id)
    {
        $dept = $this->commonmodel->get_single_record('department', array('id' => $id, 'delete_status' => 0));
        if (!$dept) {
            redirect(base_url() . 'department-list');
        }
        $data['formTitle'] = "Edit Department";
        $data['token'] = md5(uniqid(rand(), true));
        $data['departmentId'] = $dept->id;
        $data['departmentName'] = $dept->department_name;
        $data['status'] = $dept->status;

        $this->load->view('settings/header');
        $this->load->view('department/department-form', $data);
        $this->load->view('settings/footer');
    }

    public function departmentFormSave()
    {
        $department_id = $this->input->post('department_id');
        $department_name = $this->input->post('department_name');
        $status = $this->input->post('status');

        $saveData = array(
            'department_name' => $department_name,
            'status' => $status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        if (!empty($department_id)) {
            $res = $this->commonmodel->update_record('department', array('id' => $department_id), $saveData);
            $msg = "Department updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('department', $saveData);
            $msg = "Department added successfully.";
        }

        if ($res) {
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save department.";
        }
        echo json_encode($data);
    }

    public function getDepartmentDetail()
    {
        $id = $this->input->post('departmentId');
        $dept = $this->commonmodel->get_single_record('department', array('id' => $id));
        if ($dept) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $dept->created_by));
            echo json_encode(array(
                'departmentName' => $dept->department_name,
                'status' => ucfirst($dept->status),
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($dept->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    // ----------------------------------------------------
    // COURSE MODULE
    // ----------------------------------------------------
    public function course_list($activeLink = '')
    {
        $this->db->select('c.*, d.department_name');
        $this->db->from('course c');
        $this->db->join('department d', 'd.id = c.department_id');
        $this->db->where('c.delete_status', 0);
        if ($activeLink == 'active') {
            $this->db->where('c.status', 'active');
        } elseif ($activeLink == 'inactive') {
            $this->db->where('c.status', 'inactive');
        }
        $this->db->order_by('c.id', 'DESC');
        $data['courseList'] = $this->db->get()->result();
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('course/course-list', $data);
        $this->load->view('settings/footer');
    }

    public function course_add()
    {
        $data['formTitle'] = "Add Course";
        $data['token'] = md5(uniqid(rand(), true));
        $data['courseId'] = "";
        $data['departmentId'] = "";
        $data['courseName'] = "";
        $data['description'] = "";
        $data['amountUsd'] = "";
        $data['status'] = "active";
        $data['departments'] = $this->commonmodel->get_records('department', array('delete_status' => 0, 'status' => 'active'), 'department_name', 'ASC');

        $this->load->view('settings/header');
        $this->load->view('course/course-form', $data);
        $this->load->view('settings/footer');
    }

    public function course_edit($id)
    {
        $course = $this->commonmodel->get_single_record('course', array('id' => $id, 'delete_status' => 0));
        if (!$course) {
            redirect(base_url() . 'course-list');
        }
        $data['formTitle'] = "Edit Course";
        $data['token'] = md5(uniqid(rand(), true));
        $data['courseId'] = $course->id;
        $data['departmentId'] = $course->department_id;
        $data['courseName'] = $course->course_name;
        $data['description'] = $course->description;
        $data['amountUsd'] = $course->amount_usd;
        $data['status'] = $course->status;
        $data['departments'] = $this->commonmodel->get_records('department', array('delete_status' => 0, 'status' => 'active'), 'department_name', 'ASC');

        $this->load->view('settings/header');
        $this->load->view('course/course-form', $data);
        $this->load->view('settings/footer');
    }

    public function courseFormSave()
    {
        $course_id = $this->input->post('course_id');
        $department_id = $this->input->post('department_id');
        $course_name = $this->input->post('course_name');
        $description = $this->input->post('description');
        $amount_usd = $this->input->post('amount_usd');
        $status = $this->input->post('status');

        $saveData = array(
            'department_id' => $department_id,
            'course_name' => $course_name,
            'description' => $description,
            'amount_usd' => $amount_usd,
            'status' => $status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        if (!empty($course_id)) {
            $res = $this->commonmodel->update_record('course', array('id' => $course_id), $saveData);
            $msg = "Course updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('course', $saveData);
            $msg = "Course added successfully.";
        }

        if ($res) {
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save course.";
        }
        echo json_encode($data);
    }

    public function getCourseDetail()
    {
        $id = $this->input->post('courseId');
        $this->db->select('c.*, d.department_name');
        $this->db->from('course c');
        $this->db->join('department d', 'd.id = c.department_id');
        $this->db->where('c.id', $id);
        $course = $this->db->get()->row();

        if ($course) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $course->created_by));
            echo json_encode(array(
                'courseName' => $course->course_name,
                'departmentName' => $course->department_name,
                'description' => $course->description ?? 'No description provided.',
                'amountUsd' => '$' . number_format($course->amount_usd, 2),
                'status' => ucfirst($course->status),
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($course->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    // ----------------------------------------------------
    // LEARNER MODULE
    // ----------------------------------------------------
    public function learner_list($activeLink = '')
    {
        $where = array('delete_status' => 0);
        if ($activeLink == 'active') {
            $where['status'] = 'active';
        } elseif ($activeLink == 'inactive') {
            $where['status'] = 'inactive';
        }
        $data['learnerList'] = $this->commonmodel->get_records('learner', $where, 'id', 'DESC');
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('learner/learner-list', $data);
        $this->load->view('settings/footer');
    }

    public function learner_add()
    {
        $data['formTitle'] = "Add Learner";
        $data['token'] = md5(uniqid(rand(), true));
        $data['learnerId'] = "";
        $data['name'] = "";
        $data['email'] = "";
        $data['phoneNumber'] = "";
        $data['address'] = "";
        $data['country'] = "";
        $data['preferCurrency'] = "USD";
        $data['status'] = "active";

        $this->load->view('settings/header');
        $this->load->view('learner/learner-form', $data);
        $this->load->view('settings/footer');
    }

    public function learner_edit($id)
    {
        $learner = $this->commonmodel->get_single_record('learner', array('id' => $id, 'delete_status' => 0));
        if (!$learner) {
            redirect(base_url() . 'learner-list');
        }
        $data['formTitle'] = "Edit Learner";
        $data['token'] = md5(uniqid(rand(), true));
        $data['learnerId'] = $learner->id;
        $data['name'] = $learner->name;
        $data['email'] = $learner->email;
        $data['phoneNumber'] = $learner->phone_number;
        $data['address'] = $learner->address;
        $data['country'] = $learner->country;
        $data['preferCurrency'] = $learner->prefer_currency;
        $data['status'] = $learner->status;

        $this->load->view('settings/header');
        $this->load->view('learner/learner-form', $data);
        $this->load->view('settings/footer');
    }

    public function learnerFormSave()
    {
        $learner_id = $this->input->post('learner_id');
        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone_number = $this->input->post('phone_number');
        $address = $this->input->post('address');
        $country = $this->input->post('country');
        $prefer_currency = $this->input->post('prefer_currency');
        $status = $this->input->post('status');

        $saveData = array(
            'name' => $name,
            'email' => $email,
            'phone_number' => $phone_number,
            'address' => $address,
            'country' => $country,
            'prefer_currency' => $prefer_currency,
            'status' => $status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        if (!empty($learner_id)) {
            $res = $this->commonmodel->update_record('learner', array('id' => $learner_id), $saveData);
            $msg = "Learner updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('learner', $saveData);
            $msg = "Learner added successfully.";
        }

        if ($res) {
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save learner.";
        }
        echo json_encode($data);
    }

    public function getLearnerDetail()
    {
        $id = $this->input->post('learnerId');
        $learner = $this->commonmodel->get_single_record('learner', array('id' => $id));
        if ($learner) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $learner->created_by));
            echo json_encode(array(
                'name' => $learner->name,
                'email' => strtolower($learner->email),
                'phone' => $learner->phone_number,
                'address' => $learner->address,
                'country' => $learner->country,
                'preferCurrency' => $learner->prefer_currency,
                'status' => ucfirst($learner->status),
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($learner->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    // Comprehensive Learner Details Page (Profile, Courses, Payments, Attendance)
    public function learner_details($id)
    {
        $learner = $this->commonmodel->get_single_record('learner', array('id' => $id, 'delete_status' => 0));
        if (!$learner) {
            redirect(base_url() . 'learner-list');
        }
        $data['learner'] = $learner;

        // Fetch Enrolled Courses
        $this->db->select('lc.*, c.course_name, d.department_name, b.class_count as batch_class_count');
        $this->db->from('learner_course lc');
        $this->db->join('course c', 'c.id = lc.course_id');
        $this->db->join('department d', 'd.id = lc.category_id');
        $this->db->join('batch b', 'b.id = lc.batch_id', 'left');
        $this->db->where(array('lc.learner_id' => $id, 'lc.delete_status' => 0));
        $data['enrolledCourses'] = $this->db->get()->result();

        // Fetch Payments
        $this->db->select('p.*, c.course_name');
        $this->db->from('payment p');
        $this->db->join('course c', 'c.id = p.course_id');
        $this->db->where(array('p.learner_id' => $id, 'p.delete_status' => 0));
        $data['payments'] = $this->db->get()->result();

        // Fetch Attendance Log
        $this->db->select('a.*, c.course_name');
        $this->db->from('attendance a');
        $this->db->join('course c', 'c.id = a.course_id');
        $this->db->where(array('a.learner_id' => $id, 'a.delete_status' => 0));
        $this->db->order_by('a.attendance_date', 'DESC');
        $data['attendance'] = $this->db->get()->result();

        // Calculate attendance stats (Total classes marked, presents, percentage)
        $total_classes = count($data['attendance']);
        $presents = 0;
        foreach ($data['attendance'] as $att) {
            if ($att->attendance_status == 'Present') {
                $presents++;
            }
        }
        $data['attendance_percentage'] = $total_classes > 0 ? round(($presents / $total_classes) * 100, 2) : 0;
        $data['total_classes'] = $total_classes;
        $data['present_classes'] = $presents;

        $this->load->view('settings/header');
        $this->load->view('learner/learner-details', $data);
        $this->load->view('settings/footer');
    }

    // ----------------------------------------------------
    // LEARNER COURSE MODULE (ENROLMENT)
    // ----------------------------------------------------
    public function learner_course_list($activeLink = '')
    {
        $this->db->select('lc.*, l.name as learner_name, c.course_name, d.department_name, b.batch_name, b.class_count as batch_class_count');
        $this->db->from('learner_course lc');
        $this->db->join('learner l', 'l.id = lc.learner_id');
        $this->db->join('course c', 'c.id = lc.course_id');
        $this->db->join('department d', 'd.id = lc.category_id');
        $this->db->join('batch b', 'b.id = lc.batch_id', 'left');
        $this->db->where('lc.delete_status', 0);
        if ($activeLink == 'active') {
            $this->db->where('lc.status', 'active');
        } elseif ($activeLink == 'inactive') {
            $this->db->where('lc.status', 'inactive');
        }
        $this->db->order_by('lc.id', 'DESC');
        $data['learnerCourseList'] = $this->db->get()->result();
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('learner_course/learner-course-list', $data);
        $this->load->view('settings/footer');
    }

    public function learner_course_add()
    {
        $data['formTitle'] = "Enroll Learner in Course";
        $data['token'] = md5(uniqid(rand(), true));
        $data['lcId'] = "";
        $data['learnerId'] = $this->input->get('learner_id') ?? "";
        $data['categoryId'] = "";
        $data['courseId'] = "";
        $data['batchId'] = "";
        $data['counselorId'] = "";
        $data['amountUsd'] = "";
        $data['preferCurrency'] = "USD";
        $data['currencyValue'] = "1.0000";
        $data['classesType'] = "weekly";
        $data['emiCount'] = "1";
        $data['status'] = "active";

        $data['learners'] = $this->commonmodel->get_records('learner', array('delete_status' => 0, 'status' => 'active'), 'name', 'ASC');
        $data['categories'] = $this->commonmodel->get_records('department', array('delete_status' => 0, 'status' => 'active'), 'department_name', 'ASC');
        $data['counselors'] = $this->commonmodel->get_records('counselor', array('delete_status' => 0, 'status' => 'active'), 'name', 'ASC');
        $data['courses'] = array(); // dynamically populated on category selection
        $data['batches'] = array(); // dynamically populated on course selection

        $this->load->view('settings/header');
        $this->load->view('learner_course/learner-course-form', $data);
        $this->load->view('settings/footer');
    }

    public function learner_course_edit($id)
    {
        $lc = $this->commonmodel->get_single_record('learner_course', array('id' => $id, 'delete_status' => 0));
        if (!$lc) {
            redirect(base_url() . 'learner-course-list');
        }
        $data['formTitle'] = "Edit Enrollment Details";
        $data['token'] = md5(uniqid(rand(), true));
        $data['lcId'] = $lc->id;
        $data['learnerId'] = $lc->learner_id;
        $data['categoryId'] = $lc->category_id;
        $data['courseId'] = $lc->course_id;
        $data['batchId'] = $lc->batch_id;
        $data['counselorId'] = $lc->counselor_id;
        $data['amountUsd'] = $lc->amount_usd;
        $data['preferCurrency'] = $lc->prefer_currency;
        $data['currencyValue'] = $lc->currency_value;
        $data['classesType'] = $lc->classes_type;
        $data['emiCount'] = $lc->emi_count;
        $data['status'] = $lc->status;

        $data['learners'] = $this->commonmodel->get_records('learner', array('delete_status' => 0, 'status' => 'active'), 'name', 'ASC');
        $data['categories'] = $this->commonmodel->get_records('department', array('delete_status' => 0, 'status' => 'active'), 'department_name', 'ASC');
        $data['counselors'] = $this->commonmodel->get_records('counselor', array('delete_status' => 0, 'status' => 'active'), 'name', 'ASC');
        $data['courses'] = $this->commonmodel->get_records('course', array('department_id' => $lc->category_id, 'delete_status' => 0), 'course_name', 'ASC');
        $data['batches'] = $this->commonmodel->get_records('batch', array('course_id' => $lc->course_id, 'delete_status' => 0), 'batch_name', 'ASC');

        $this->load->view('settings/header');
        $this->load->view('learner_course/learner-course-form', $data);
        $this->load->view('settings/footer');
    }

    public function learner_courseFormSave()
    {
        $lc_id = $this->input->post('lc_id');
        $learner_id = $this->input->post('learner_id');
        $category_id = $this->input->post('category_id');
        $course_id = $this->input->post('course_id');
        $batch_id = $this->input->post('batch_id');
        $counselor_id = $this->input->post('counselor_id');
        $amount_usd = $this->input->post('amount_usd');
        $prefer_currency = $this->input->post('prefer_currency');
        $currency_value = $this->input->post('currency_value');
        $classes_type = $this->input->post('classes_type');
        $emi_count = $this->input->post('emi_count');
        $status = $this->input->post('status');

        $saveData = array(
            'learner_id' => $learner_id,
            'category_id' => $category_id,
            'course_id' => $course_id,
            'batch_id' => !empty($batch_id) ? $batch_id : NULL,
            'counselor_id' => !empty($counselor_id) ? $counselor_id : NULL,
            'amount_usd' => $amount_usd,
            'prefer_currency' => $prefer_currency,
            'currency_value' => $currency_value,
            'classes_type' => $classes_type,
            'emi_count' => !empty($emi_count) ? $emi_count : 1,
            'status' => $status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        if (!empty($lc_id)) {
            $res = $this->commonmodel->update_record('learner_course', array('id' => $lc_id), $saveData);
            $msg = "Enrollment updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('learner_course', $saveData);
            $msg = "Learner enrolled in course successfully.";
        }

        if ($res) {
            // Also update any payments for this learner/course that don't have a batch_id
            if (!empty($batch_id)) {
                $batch_id_esc = intval($batch_id);
                $learner_id_esc = intval($learner_id);
                $course_id_esc = intval($course_id);
                $this->db->query("UPDATE payment SET batch_id = $batch_id_esc WHERE learner_id = $learner_id_esc AND course_id = $course_id_esc AND (batch_id IS NULL OR batch_id = 0)");
            }
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save enrollment.";
        }
        echo json_encode($data);
    }

    public function getLearnerCourseDetail()
    {
        $id = $this->input->post('lcId');
        $this->db->select('lc.*, l.name as learner_name, c.course_name, d.department_name, co.name as counselor_name, b.batch_name, b.class_count as batch_class_count');
        $this->db->from('learner_course lc');
        $this->db->join('learner l', 'l.id = lc.learner_id');
        $this->db->join('course c', 'c.id = lc.course_id');
        $this->db->join('department d', 'd.id = lc.category_id');
        $this->db->join('counselor co', 'co.id = lc.counselor_id', 'left');
        $this->db->join('batch b', 'b.id = lc.batch_id', 'left');
        $this->db->where('lc.id', $id);
        $lc = $this->db->get()->row();

        if ($lc) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $lc->created_by));
            
            // Calculate Preferred Currency equivalent
            $preferred_total = $lc->amount_usd * $lc->currency_value;

            echo json_encode(array(
                'learnerName' => $lc->learner_name,
                'categoryName' => $lc->department_name,
                'courseName' => $lc->course_name,
                'batchName' => $lc->batch_name ?? 'None',
                'counselorName' => $lc->counselor_name ?? 'None',
                'amountUsd' => '$' . number_format($lc->amount_usd, 2),
                'preferCurrency' => $lc->prefer_currency,
                'currencyValue' => $lc->currency_value,
                'localTotal' => $lc->prefer_currency . ' ' . number_format($preferred_total, 2),
                'classesType' => ucfirst($lc->classes_type),
                'classesCount' => $lc->batch_class_count ?? 0,
                'emiCount' => $lc->emi_count,
                'status' => ucfirst($lc->status),
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($lc->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    // AJAX Cascades
    public function get_courses_by_dept() {
        $dept_id = $this->input->post('department_id');
        $courses = $this->commonmodel->get_records('course', array('department_id' => $dept_id, 'delete_status' => 0, 'status' => 'active'), 'course_name', 'ASC');
        echo json_encode($courses);
    }

    public function get_learner_preferred_currency() {
        $learner_id = $this->input->post('learner_id');
        $learner = $this->commonmodel->get_single_record('learner', array('id' => $learner_id));
        if ($learner) {
            echo json_encode(array('prefer_currency' => $learner->prefer_currency));
        } else {
            echo json_encode(array('prefer_currency' => 'USD'));
        }
    }

    public function get_course_price() {
        $course_id = $this->input->post('course_id');
        $course = $this->commonmodel->get_single_record('course', array('id' => $course_id));
        if ($course) {
            echo json_encode(array('amount_usd' => $course->amount_usd));
        } else {
            echo json_encode(array('amount_usd' => 0));
        }
    }

    // ----------------------------------------------------
    // PAYMENT MODULE
    // ----------------------------------------------------
    public function payment_list($activeLink = '')
    {
        $this->db->select('p.*, l.name as learner_name, c.course_name');
        $this->db->from('payment p');
        $this->db->join('learner l', 'l.id = p.learner_id');
        $this->db->join('course c', 'c.id = p.course_id');
        $this->db->where('p.delete_status', 0);
        if ($activeLink == 'paid') {
            $this->db->where('p.payment_status', 'paid');
        } elseif ($activeLink == 'pending') {
            $this->db->where('p.payment_status', 'pending');
        }
        $this->db->order_by('p.id', 'DESC');
        $data['paymentList'] = $this->db->get()->result();
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('payment/payment-list', $data);
        $this->load->view('settings/footer');
    }

    public function payment_add()
    {
        $data['formTitle'] = "Add Payment";
        $data['token'] = md5(uniqid(rand(), true));
        $data['paymentId'] = "";
        $data['learnerId'] = $this->input->get('learner_id') ?? "";
        $data['courseId'] = "";
        $data['amountLocal'] = "";
        $data['amountUsd'] = "";
        $data['paymentDate'] = date('Y-m-d');
        $data['paymentMethod'] = "Cash";
        $data['txnId'] = "";
        $data['paymentReference'] = "";
        $data['paymentStatus'] = "paid";

        $data['categories'] = $this->commonmodel->get_records('department', array('delete_status' => 0, 'status' => 'active'), 'department_name', 'ASC');
        $data['courses'] = array();
        $data['batches'] = array();
        $data['batchId'] = "";
        $data['learners'] = array();

        $this->load->view('settings/header');
        $this->load->view('payment/payment-form', $data);
        $this->load->view('settings/footer');
    }

    public function payment_edit($id)
    {
        $pay = $this->commonmodel->get_single_record('payment', array('id' => $id, 'delete_status' => 0));
        if (!$pay) {
            redirect(base_url() . 'payment-list');
        }
        $data['formTitle'] = "Edit Payment Details";
        $data['token'] = md5(uniqid(rand(), true));
        $data['paymentId'] = $pay->id;
        $data['learnerId'] = $pay->learner_id;
        $data['courseId'] = $pay->course_id;
        $data['amountLocal'] = $pay->amount_local;
        $data['amountUsd'] = $pay->amount_usd;
        $data['paymentDate'] = $pay->payment_date;
        $data['paymentMethod'] = $pay->payment_method;
        $data['txnId'] = $pay->payment_id;
        $data['paymentReference'] = $pay->payment_reference;
        $data['paymentStatus'] = $pay->payment_status;

        $data['billPdf'] = $pay->bill_pdf;

        // Fetch selected course department
        $course = $this->commonmodel->get_single_record('course', array('id' => $pay->course_id));
        $data['categoryId'] = $course ? $course->department_id : "";
        $data['categories'] = $this->commonmodel->get_records('department', array('delete_status' => 0, 'status' => 'active'), 'department_name', 'ASC');
        $data['courses'] = $this->commonmodel->get_records('course', array('department_id' => $data['categoryId'], 'delete_status' => 0), 'course_name', 'ASC');
        
        // Fetch batches for this course
        $data['batchId'] = $pay->batch_id;
        $data['batches'] = $this->commonmodel->get_records('batch', array('course_id' => $pay->course_id, 'delete_status' => 0), 'batch_name', 'ASC');
        
        // Fetch learners enrolled in this batch
        $this->db->select('l.id, l.name, l.email');
        $this->db->from('learner_course lc');
        $this->db->join('learner l', 'l.id = lc.learner_id');
        $this->db->where(array('lc.batch_id' => $pay->batch_id, 'lc.delete_status' => 0, 'lc.status' => 'active'));
        $data['learners'] = $this->db->get()->result();

        $this->load->view('settings/header');
        $this->load->view('payment/payment-form', $data);
        $this->load->view('settings/footer');
    }

    public function paymentFormSave()
    {
        $payment_id_db = $this->input->post('payment_id_db');
        $learner_id = $this->input->post('learner_id');
        $course_id = $this->input->post('course_id');
        $amount_local = $this->input->post('amount_local');
        $amount_usd = $this->input->post('amount_usd');
        $payment_date = $this->input->post('payment_date');
        $payment_method = $this->input->post('payment_method');
        $txn_id = $this->input->post('txn_id');
        $payment_reference = $this->input->post('payment_reference');
        $payment_status = $this->input->post('payment_status');

        // Fetch the enrollment to get the batch_id
        $enrollment = $this->commonmodel->get_single_record('learner_course', array(
            'learner_id' => $learner_id,
            'course_id' => $course_id,
            'delete_status' => 0
        ));
        $batch_id = ($enrollment && !empty($enrollment->batch_id)) ? $enrollment->batch_id : NULL;

        if ($enrollment) {
            // Calculate unpaid amount to validate server-side
            $this->db->select('COALESCE(SUM(amount_usd), 0) AS total_paid');
            $this->db->from('payment');
            $this->db->where(array(
                'learner_id' => $learner_id,
                'course_id' => $course_id,
                'payment_status' => 'paid',
                'delete_status' => 0
            ));
            if (!empty($payment_id_db)) {
                $this->db->where('id !=', $payment_id_db);
            }
            $paid_row = $this->db->get()->row();
            $total_paid = floatval($paid_row->total_paid);
            
            $course_amount = floatval($enrollment->amount_usd);
            $unpaid_amount = max(0.00, $course_amount - $total_paid);

            if (floatval($amount_usd) > ($unpaid_amount + 0.01)) {
                echo json_encode(array(
                    'isError' => TRUE,
                    'message' => 'Entered amount ($' . number_format($amount_usd, 2) . ') cannot exceed the course unpaid amount ($' . number_format($unpaid_amount, 2) . ').'
                ));
                return;
            }
        }

        $saveData = array(
            'learner_id' => $learner_id,
            'course_id' => $course_id,
            'batch_id' => $batch_id,
            'amount_local' => $amount_local,
            'amount_usd' => $amount_usd,
            'payment_date' => $payment_date,
            'payment_method' => $payment_method,
            'payment_id' => $txn_id,
            'payment_reference' => $payment_reference,
            'payment_status' => $payment_status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        // Handle PDF upload
        if (isset($_FILES['bill_pdf']) && $_FILES['bill_pdf']['error'] == UPLOAD_ERR_OK) {
            $config['upload_path']   = './uploads/bills/';
            $config['allowed_types'] = 'pdf';
            $config['max_size']      = 10240; // 10MB max
            $config['encrypt_name']  = TRUE;

            // Ensure directory exists
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('bill_pdf')) {
                $upload_data = $this->upload->data();
                $saveData['bill_pdf'] = 'uploads/bills/' . $upload_data['file_name'];
                
                // If editing, delete old file if it exists
                if (!empty($payment_id_db)) {
                    $old_payment = $this->commonmodel->get_single_record('payment', array('id' => $payment_id_db));
                    if ($old_payment && !empty($old_payment->bill_pdf) && file_exists('./' . $old_payment->bill_pdf)) {
                        @unlink('./' . $old_payment->bill_pdf);
                    }
                }
            } else {
                $error = $this->upload->display_errors('', '');
                echo json_encode(array('isError' => TRUE, 'message' => 'Upload failed: ' . $error));
                return;
            }
        }

        if (!empty($payment_id_db)) {
            $res = $this->commonmodel->update_record('payment', array('id' => $payment_id_db), $saveData);
            $msg = "Payment details updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('payment', $saveData);
            $msg = "Payment logged successfully.";
        }

        if ($res) {
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save payment details.";
        }
        echo json_encode($data);
    }

    public function getPaymentDetail()
    {
        $id = $this->input->post('paymentId');
        $this->db->select('p.*, l.name as learner_name, c.course_name');
        $this->db->from('payment p');
        $this->db->join('learner l', 'l.id = p.learner_id');
        $this->db->join('course c', 'c.id = p.course_id');
        $this->db->where('p.id', $id);
        $pay = $this->db->get()->row();

        if ($pay) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $pay->created_by));
            echo json_encode(array(
                'learnerName' => $pay->learner_name,
                'courseName' => $pay->course_name,
                'amountLocal' => number_format($pay->amount_local, 2),
                'amountUsd' => '$' . number_format($pay->amount_usd, 2),
                'paymentDate' => date('d-M-Y', strtotime($pay->payment_date)),
                'paymentMethod' => $pay->payment_method,
                'txnId' => $pay->payment_id ?? 'N/A',
                'reference' => $pay->payment_reference ?? 'N/A',
                'status' => ucfirst($pay->payment_status),
                'billPdf' => $pay->bill_pdf,
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($pay->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    public function get_learner_enrolled_courses() {
        $learner_id = $this->input->post('learner_id');
        
        $this->db->select('lc.course_id, c.course_name, lc.amount_usd, lc.prefer_currency, lc.currency_value');
        $this->db->from('learner_course lc');
        $this->db->join('course c', 'c.id = lc.course_id');
        $this->db->where(array('lc.learner_id' => $learner_id, 'lc.delete_status' => 0, 'lc.status' => 'active'));
        $query = $this->db->get();
        echo json_encode($query->result());
    }

    public function get_learners_by_batch() {
        $batch_id = $this->input->post('batch_id');
        $this->db->select('l.id, l.name, l.email');
        $this->db->from('learner_course lc');
        $this->db->join('learner l', 'l.id = lc.learner_id');
        $this->db->where(array('lc.batch_id' => $batch_id, 'lc.delete_status' => 0, 'lc.status' => 'active'));
        $learners = $this->db->get()->result();
        echo json_encode($learners);
    }

    public function get_learner_enrollment_details() {
        $learner_id = $this->input->post('learner_id');
        $course_id = $this->input->post('course_id');
        $payment_id_db = $this->input->post('payment_id_db');

        // 1. Get learner details
        $learner = $this->commonmodel->get_single_record('learner', array('id' => $learner_id));
        
        // 2. Get enrollment details
        $enrollment = $this->commonmodel->get_single_record('learner_course', array(
            'learner_id' => $learner_id,
            'course_id' => $course_id,
            'delete_status' => 0
        ));
        
        if ($learner && $enrollment) {
            // 3. Calculate paid amount in USD
            $this->db->select('COALESCE(SUM(amount_usd), 0) AS total_paid');
            $this->db->from('payment');
            $this->db->where(array(
                'learner_id' => $learner_id,
                'course_id' => $course_id,
                'payment_status' => 'paid',
                'delete_status' => 0
            ));
            if (!empty($payment_id_db)) {
                $this->db->where('id !=', $payment_id_db);
            }
            $paid_row = $this->db->get()->row();
            $total_paid = floatval($paid_row->total_paid);
            
            $course_amount = floatval($enrollment->amount_usd);
            $unpaid_amount = max(0.00, $course_amount - $total_paid);
            
            echo json_encode(array(
                'email' => strtolower($learner->email),
                'phone_number' => $learner->phone_number,
                'prefer_currency' => $enrollment->prefer_currency ?? $learner->prefer_currency ?? 'USD',
                'currency_value' => $enrollment->currency_value ?? 1.0000,
                'course_amount' => $course_amount,
                'unpaid_amount' => $unpaid_amount
            ));
        } else {
            echo json_encode(array());
        }
    }

    // ----------------------------------------------------
    // ATTENDANCE MODULE
    // ----------------------------------------------------
    public function attendance_list()
    {
        $query = $this->db->query("
            SELECT 
                lc.id AS enrollment_id,
                lc.learner_id,
                lc.course_id,
                lc.batch_id,
                l.name AS learner_name,
                l.email,
                l.phone_number,
                c.course_name,
                b.batch_name,
                COALESCE(b.class_count, 0) AS batch_class_count,
                COALESCE(lc.classes_count, 0) AS enrollment_class_count,
                (
                    SELECT COUNT(a.id) 
                    FROM attendance a 
                    WHERE a.learner_id = lc.learner_id 
                      AND a.course_id = lc.course_id 
                      AND (lc.batch_id IS NULL OR lc.batch_id = 0 OR a.batch_id = lc.batch_id)
                      AND a.attendance_status = 'Present' 
                      AND a.delete_status = 0
                ) AS attended_class_count
            FROM learner_course lc
            JOIN learner l ON l.id = lc.learner_id
            JOIN course c ON c.id = lc.course_id
            LEFT JOIN batch b ON b.id = lc.batch_id
            WHERE lc.delete_status = 0
            ORDER BY lc.id DESC
        ");
        $data['attendanceList'] = $query->result();

        $this->load->view('settings/header');
        $this->load->view('attendance/attendance-list', $data);
        $this->load->view('settings/footer');
    }

    // Page for bulk attendance taking
    public function attendance_add()
    {
        $data['courses'] = $this->commonmodel->get_records('course', array('delete_status' => 0, 'status' => 'active'), 'course_name', 'ASC');
        $data['selected_course'] = $this->input->get('course_id');
        $data['selected_date'] = $this->input->get('attendance_date') ?? date('Y-m-d');
        
        $data['learners'] = array();
        if (!empty($data['selected_course'])) {
            // Fetch learners enrolled in course
            $this->db->select('l.id, l.name');
            $this->db->from('learner_course lc');
            $this->db->join('learner l', 'l.id = lc.learner_id');
            $this->db->where(array('lc.course_id' => $data['selected_course'], 'lc.delete_status' => 0, 'lc.status' => 'active'));
            $data['learners'] = $this->db->get()->result();

            // Fetch existing attendance for this course and date to pre-populate
            $existing = $this->commonmodel->get_records('attendance', array(
                'course_id' => $data['selected_course'],
                'attendance_date' => $data['selected_date'],
                'delete_status' => 0
            ));
            $data['existing_attendance'] = array();
            foreach ($existing as $row) {
                $data['existing_attendance'][$row->learner_id] = $row->attendance_status;
            }
        }

        $this->load->view('settings/header');
        $this->load->view('attendance/attendance-bulk', $data);
        $this->load->view('settings/footer');
    }

    // Save bulk attendance
    public function attendance_bulk_save()
    {
        $course_id = $this->input->post('course_id');
        $attendance_date = $this->input->post('attendance_date');
        $attendance_data = $this->input->post('attendance'); // Array: [learner_id => status]

        if (empty($course_id) || empty($attendance_date) || empty($attendance_data)) {
            $data["isError"] = TRUE;
            $data["message"] = "Invalid parameters provided.";
            echo json_encode($data);
            return;
        }

        $creator = $this->session->userdata('userid') ? $this->session->userdata('userid') : 1;
        $success = TRUE;

        foreach ($attendance_data as $learner_id => $status) {
            // Fetch the enrollment to get the batch_id
            $enrollment = $this->commonmodel->get_single_record('learner_course', array(
                'learner_id' => $learner_id,
                'course_id' => $course_id,
                'delete_status' => 0
            ));
            $batch_id = ($enrollment && !empty($enrollment->batch_id)) ? $enrollment->batch_id : NULL;

            // Check if attendance already recorded
            $existing = $this->commonmodel->get_single_record('attendance', array(
                'learner_id' => $learner_id,
                'course_id' => $course_id,
                'attendance_date' => $attendance_date,
                'delete_status' => 0
            ));

            if ($existing) {
                // Update
                $res = $this->commonmodel->update_record('attendance', array('id' => $existing->id), array(
                    'batch_id' => $batch_id,
                    'attendance_status' => $status,
                    'created_by' => $creator
                ));
            } else {
                // Insert new
                $res = $this->commonmodel->insert_record('attendance', array(
                    'learner_id' => $learner_id,
                    'course_id' => $course_id,
                    'batch_id' => $batch_id,
                    'attendance_date' => $attendance_date,
                    'attendance_status' => $status,
                    'created_by' => $creator
                ));
            }
            if (!$res) {
                $success = FALSE;
            }
        }

        if ($success) {
            $data["isError"] = FALSE;
            $data["message"] = "Attendance recorded successfully.";
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Errors occurred while saving some attendance entries.";
        }
        echo json_encode($data);
    }

    public function getAttendanceDetail()
    {
        $id = $this->input->post('attendanceId');
        
        $this->db->select('a.*, l.name as learner_name, c.course_name');
        $this->db->from('attendance a');
        $this->db->join('learner l', 'l.id = a.learner_id');
        $this->db->join('course c', 'c.id = a.course_id');
        $this->db->where('a.id', $id);
        $att = $this->db->get()->row();

        if ($att) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $att->created_by));
            echo json_encode(array(
                'learnerName' => $att->learner_name,
                'courseName' => $att->course_name,
                'attendanceDate' => date('d-M-Y', strtotime($att->attendance_date)),
                'status' => $att->attendance_status,
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($att->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    public function profile()
    {
        $userid = $this->session->userdata('userid');
        $user = $this->commonmodel->get_single_record('users', array('id' => $userid));
        
        $data['loginCode'] = 'ADM-' . $user->id;
        $data['username'] = $user->name;
        $data['mobile'] = $user->mobile_number;
        $data['email'] = $user->email;

        $this->load->view('settings/header');
        $this->load->view('settings/profile', $data);
        $this->load->view('settings/footer');
    }

    public function changePassword()
    {
        $old_password = $this->input->post('old_password');
        $new_password = $this->input->post('new_password');

        $userid = $this->session->userdata('userid');
        $user = $this->commonmodel->get_single_record('users', array('id' => $userid));

        if ($user && $user->password === md5($old_password)) {
            $update = $this->commonmodel->update_record('users', array('id' => $userid), array('password' => md5($new_password)));
            if ($update) {
                $data["isError"] = FALSE;
                $data["message"] = "Password changed successfully. Logging out...";
            } else {
                $data["isError"] = TRUE;
                $data["message"] = "Failed to update password.";
            }
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Old password does not match.";
        }
        echo json_encode($data);
    }

    public function reports_category()
    {
        $query = $this->db->query("
            SELECT 
                d.id AS category_id, 
                d.department_name,
                (SELECT COUNT(c.id) FROM course c WHERE c.department_id = d.id AND c.delete_status = 0) AS course_count,
                COALESCE(
                    (SELECT SUM(lc.amount_usd) 
                     FROM learner_course lc 
                     WHERE lc.category_id = d.id AND lc.delete_status = 0), 0
                ) AS total_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     JOIN learner_course lc ON lc.learner_id = p.learner_id AND lc.course_id = p.course_id
                     WHERE lc.category_id = d.id AND p.payment_status = 'paid' AND p.delete_status = 0 AND lc.delete_status = 0), 0
                ) AS paid_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     JOIN learner_course lc ON lc.learner_id = p.learner_id AND lc.course_id = p.course_id
                     WHERE lc.category_id = d.id AND p.payment_status = 'pending' AND p.delete_status = 0 AND lc.delete_status = 0), 0
                ) AS unpaid_amount
            FROM department d
            WHERE d.delete_status = 0
            ORDER BY d.department_name ASC
        ");

        $data['categories'] = $query->result();
        $data['activeLink'] = 'reports';
        
        $this->load->view('settings/header');
        $this->load->view('reports/category-report', $data);
        $this->load->view('settings/footer');
    }

    public function reports_course($category_id)
    {
        $category = $this->commonmodel->get_single_record('department', array('id' => $category_id, 'delete_status' => 0));
        if (!$category) {
            redirect(base_url() . 'reports-category');
        }
        
        $query = $this->db->query("
            SELECT 
                c.id AS course_id, 
                c.course_name,
                (SELECT COUNT(lc.id) FROM learner_course lc WHERE lc.course_id = c.id AND lc.delete_status = 0) AS user_count,
                COALESCE(
                    (SELECT SUM(lc.amount_usd) 
                     FROM learner_course lc 
                     WHERE lc.course_id = c.id AND lc.delete_status = 0), 0
                ) AS total_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     WHERE p.course_id = c.id AND p.payment_status = 'paid' AND p.delete_status = 0), 0
                ) AS paid_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     WHERE p.course_id = c.id AND p.payment_status = 'pending' AND p.delete_status = 0), 0
                ) AS unpaid_amount
            FROM course c
            WHERE c.department_id = ? AND c.delete_status = 0
            ORDER BY c.course_name ASC
        ", array($category_id));
        
        $data['category'] = $category;
        $data['courses'] = $query->result();
        $data['activeLink'] = 'reports';
        
        $this->load->view('settings/header');
        $this->load->view('reports/course-report', $data);
        $this->load->view('settings/footer');
    }

    public function reports_batch($course_id)
    {
        $course = $this->commonmodel->get_single_record('course', array('id' => $course_id, 'delete_status' => 0));
        if (!$course) {
            redirect(base_url() . 'reports-category');
        }
        
        $query = $this->db->query("
            SELECT 
                b.id AS batch_id, 
                b.batch_name,
                (SELECT COUNT(lc.id) FROM learner_course lc WHERE lc.batch_id = b.id AND lc.delete_status = 0) AS user_count,
                COALESCE(
                    (SELECT SUM(lc.amount_usd) FROM learner_course lc WHERE lc.batch_id = b.id AND lc.delete_status = 0), 0
                ) AS total_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     WHERE p.batch_id = b.id AND p.payment_status = 'paid' AND p.delete_status = 0), 0
                ) AS paid_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     WHERE p.batch_id = b.id AND p.payment_status = 'pending' AND p.delete_status = 0), 0
                ) AS unpaid_amount
            FROM batch b
            WHERE b.course_id = ? AND b.delete_status = 0
            ORDER BY b.batch_name ASC
        ", array($course_id));
        
        $data['course'] = $course;
        $data['batches'] = $query->result();
        $data['activeLink'] = 'reports';
        
        $this->load->view('settings/header');
        $this->load->view('reports/batch-report', $data);
        $this->load->view('settings/footer');
    }

    public function reports_learner($batch_id)
    {
        $batch = $this->commonmodel->get_single_record('batch', array('id' => $batch_id, 'delete_status' => 0));
        if (!$batch) {
            redirect(base_url() . 'reports-category');
        }
        $course = $this->commonmodel->get_single_record('course', array('id' => $batch->course_id, 'delete_status' => 0));
        
        $query = $this->db->query("
            SELECT 
                l.id AS learner_id, 
                l.name AS learner_name,
                l.phone_number,
                l.email,
                l.country,
                lc.amount_usd AS total_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     WHERE p.learner_id = l.id AND p.batch_id = ? AND p.payment_status = 'paid' AND p.delete_status = 0), 0
                ) AS paid_amount,
                COALESCE(
                    (SELECT SUM(p.amount_usd) 
                     FROM payment p 
                     WHERE p.learner_id = l.id AND p.batch_id = ? AND p.payment_status = 'pending' AND p.delete_status = 0), 0
                ) AS unpaid_amount
            FROM learner_course lc
            JOIN learner l ON l.id = lc.learner_id
            WHERE lc.batch_id = ? AND lc.delete_status = 0
            ORDER BY l.name ASC
        ", array($batch_id, $batch_id, $batch_id));
        
        $data['batch'] = $batch;
        $data['course'] = $course;
        $data['learners'] = $query->result();
        $data['activeLink'] = 'reports';
        
        $this->load->view('settings/header');
        $this->load->view('reports/learner-report', $data);
        $this->load->view('settings/footer');
    }

    public function reports_all($course_id = NULL, $batch_id = NULL)
    {
        $course_name = '';
        $back_link = base_url() . 'reports-category';
        if ($course_id !== NULL) {
            $course = $this->commonmodel->get_single_record('course', array('id' => $course_id, 'delete_status' => 0));
            if ($course) {
                $course_name = $course->course_name;
                if ($batch_id !== NULL) {
                    $back_link = base_url() . 'reports-learner/' . $batch_id;
                    $batch = $this->commonmodel->get_single_record('batch', array('id' => $batch_id, 'delete_status' => 0));
                    if ($batch) {
                        $course_name .= ' (' . $batch->batch_name . ')';
                    }
                } else {
                    $back_link = base_url() . 'reports-batch/' . $course_id;
                }
            }
        }

        $sql = "
            SELECT 
                lc.id AS enrollment_id,
                l.name AS learner_name,
                l.phone_number,
                l.email,
                l.country,
                d.department_name AS category_name,
                c.course_name,
                co.name AS counselor_name,
                lc.course_id,
                lc.batch_id,
                lc.learner_id,
                lc.amount_usd AS total_fees_usd,
                lc.prefer_currency,
                lc.currency_value,
                (lc.amount_usd * lc.currency_value) AS total_fees_local,
                (
                    SELECT COALESCE(SUM(p.amount_usd), 0) 
                    FROM payment p 
                    WHERE p.learner_id = l.id AND p.course_id = lc.course_id AND (lc.batch_id IS NULL OR lc.batch_id = 0 OR p.batch_id = lc.batch_id) AND p.payment_status = 'paid' AND p.delete_status = 0
                ) AS paid_usd,
                (
                    SELECT COALESCE(SUM(p.amount_local), 0) 
                    FROM payment p 
                    WHERE p.learner_id = l.id AND p.course_id = lc.course_id AND (lc.batch_id IS NULL OR lc.batch_id = 0 OR p.batch_id = lc.batch_id) AND p.payment_status = 'paid' AND p.delete_status = 0
                ) AS paid_local,
                (
                    SELECT COALESCE(SUM(p.amount_usd), 0) 
                    FROM payment p 
                    WHERE p.learner_id = l.id AND p.course_id = lc.course_id AND (lc.batch_id IS NULL OR lc.batch_id = 0 OR p.batch_id = lc.batch_id) AND p.payment_status = 'pending' AND p.delete_status = 0
                ) AS pending_usd,
                (
                    SELECT COALESCE(SUM(p.amount_local), 0) 
                    FROM payment p 
                    WHERE p.learner_id = l.id AND p.course_id = lc.course_id AND (lc.batch_id IS NULL OR lc.batch_id = 0 OR p.batch_id = lc.batch_id) AND p.payment_status = 'pending' AND p.delete_status = 0
                ) AS pending_local,
                lc.classes_count,
                lc.emi_count,
                lc.created_at AS enrollment_date
            FROM learner_course lc
            JOIN learner l ON l.id = lc.learner_id
            JOIN course c ON c.id = lc.course_id
            JOIN department d ON d.id = lc.category_id
            LEFT JOIN counselor co ON co.id = lc.counselor_id
            WHERE lc.delete_status = 0
        ";

        $params = array();
        if ($course_id !== NULL) {
            $sql .= " AND lc.course_id = ? ";
            $params[] = $course_id;
        }
        if ($batch_id !== NULL) {
            $sql .= " AND lc.batch_id = ? ";
            $params[] = $batch_id;
        }

        $sql .= " ORDER BY lc.id ASC ";

        $query = $this->db->query($sql, $params);
        $records = $query->result();

        // Calculate max EMI dynamically (at least 2 for default EMI-1 and EMI-2 columns)
        $max_emi = 2;
        foreach ($records as $row) {
            if ($row->emi_count > $max_emi) {
                $max_emi = $row->emi_count;
            }
        }

        // For each record, let's fetch payment dates for all EMIs up to max_emi
        foreach ($records as $row) {
            $pm_query = $this->db->query("
                SELECT payment_date 
                FROM payment 
                WHERE learner_id = ? 
                  AND course_id = ? 
                  AND (batch_id = ? OR ? IS NULL OR ? = 0)
                  AND payment_status = 'paid' 
                  AND delete_status = 0 
                ORDER BY payment_date ASC
            ", array($row->learner_id, $row->course_id, $row->batch_id, $row->batch_id, $row->batch_id));
            $payments = $pm_query->result();

            $row->emi_dates = array();
            for ($k = 1; $k <= $max_emi; $k++) {
                if (count($payments) >= $k) {
                    $date_val = date('m/d/Y', strtotime($payments[$k - 1]->payment_date));
                } else {
                    if ($k == 1) {
                        $date_val = date('m/d/Y', strtotime($row->enrollment_date));
                    } else {
                        // Previous EMI date + 1 month
                        $prev_date = $row->emi_dates[$k - 2];
                        $date_val = date('m/d/Y', strtotime($prev_date . ' +1 month'));
                    }
                }
                $row->emi_dates[] = $date_val;
            }
        }

        $data['records'] = $records;
        $data['max_emi'] = $max_emi;
        $data['course_name'] = $course_name;
        $data['back_link'] = $back_link;
        $data['activeLink'] = 'reports';

        $this->load->view('settings/header');
        $this->load->view('reports/full-report', $data);
        $this->load->view('settings/footer');
    }

    // ----------------------------------------------------
    // COUNSELOR MODULE
    // ----------------------------------------------------
    public function counselor_list($activeLink = '')
    {
        $where = array('delete_status' => 0);
        if ($activeLink == 'active') {
            $where['status'] = 'active';
        } elseif ($activeLink == 'inactive') {
            $where['status'] = 'inactive';
        }
        $data['counselorList'] = $this->commonmodel->get_records('counselor', $where, 'id', 'DESC');
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('counselor/counselor-list', $data);
        $this->load->view('settings/footer');
    }

    public function counselor_add()
    {
        $data['formTitle'] = "Add Counselor";
        $data['token'] = md5(uniqid(rand(), true));
        $data['counselorId'] = "";
        $data['name'] = "";
        $data['email'] = "";
        $data['phone_number'] = "";
        $data['status'] = "active";

        $this->load->view('settings/header');
        $this->load->view('counselor/counselor-form', $data);
        $this->load->view('settings/footer');
    }

    public function counselor_edit($id)
    {
        $counselor = $this->commonmodel->get_single_record('counselor', array('id' => $id, 'delete_status' => 0));
        if (!$counselor) {
            redirect(base_url() . 'counselor-list');
        }
        $data['formTitle'] = "Edit Counselor";
        $data['token'] = md5(uniqid(rand(), true));
        $data['counselorId'] = $counselor->id;
        $data['name'] = $counselor->name;
        $data['email'] = $counselor->email;
        $data['phone_number'] = $counselor->phone_number;
        $data['status'] = $counselor->status;

        $this->load->view('settings/header');
        $this->load->view('counselor/counselor-form', $data);
        $this->load->view('settings/footer');
    }

    public function counselorFormSave()
    {
        $counselor_id = $this->input->post('counselor_id');
        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone_number = $this->input->post('phone_number');
        $status = $this->input->post('status');

        $saveData = array(
            'name' => $name,
            'email' => $email,
            'phone_number' => $phone_number,
            'status' => $status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        if (!empty($counselor_id)) {
            $res = $this->commonmodel->update_record('counselor', array('id' => $counselor_id), $saveData);
            $msg = "Counselor updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('counselor', $saveData);
            $msg = "Counselor added successfully.";
        }

        if ($res) {
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save counselor.";
        }
        echo json_encode($data);
    }

    public function getCounselorDetail()
    {
        $id = $this->input->post('counselorId');
        $counselor = $this->commonmodel->get_single_record('counselor', array('id' => $id));
        if ($counselor) {
            $creator = $this->commonmodel->get_single_record('users', array('id' => $counselor->created_by));
            echo json_encode(array(
                'name' => $counselor->name,
                'email' => strtolower($counselor->email),
                'phone_number' => $counselor->phone_number,
                'status' => ucfirst($counselor->status),
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($counselor->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    // ----------------------------------------------------
    // BATCH MODULE
    // ----------------------------------------------------
    public function batch_list($activeLink = '')
    {
        $where = array('batch.delete_status' => 0);
        if ($activeLink == 'active') {
            $where['batch.status'] = 'active';
        } elseif ($activeLink == 'inactive') {
            $where['batch.status'] = 'inactive';
        }
        
        $query = $this->db->select('batch.*, course.course_name')
                          ->from('batch')
                          ->join('course', 'course.id = batch.course_id', 'left')
                          ->where($where)
                          ->order_by('batch.id', 'DESC')
                          ->get();
        $data['batchList'] = $query->result();
        $data['activeLink'] = $activeLink;

        $this->load->view('settings/header');
        $this->load->view('batch/batch-list', $data);
        $this->load->view('settings/footer');
    }

    public function batch_add()
    {
        $data['courses'] = $this->commonmodel->get_records('course', array('delete_status' => 0, 'status' => 'active'), 'course_name', 'ASC');
        $data['formTitle'] = "Add Batch";
        $data['token'] = md5(uniqid(rand(), true));
        $data['batchId'] = "";
        $data['courseId'] = "";
        $data['batchName'] = "";
        $data['classCount'] = "";
        $data['status'] = "active";

        $this->load->view('settings/header');
        $this->load->view('batch/batch-form', $data);
        $this->load->view('settings/footer');
    }

    public function batch_edit($id)
    {
        $batch = $this->commonmodel->get_single_record('batch', array('id' => $id, 'delete_status' => 0));
        if (!$batch) {
            redirect(base_url() . 'batch-list');
        }
        $data['courses'] = $this->commonmodel->get_records('course', array('delete_status' => 0, 'status' => 'active'), 'course_name', 'ASC');
        $data['formTitle'] = "Edit Batch";
        $data['token'] = md5(uniqid(rand(), true));
        $data['batchId'] = $batch->id;
        $data['courseId'] = $batch->course_id;
        $data['batchName'] = $batch->batch_name;
        $data['classCount'] = $batch->class_count;
        $data['status'] = $batch->status;

        $this->load->view('settings/header');
        $this->load->view('batch/batch-form', $data);
        $this->load->view('settings/footer');
    }

    public function batchFormSave()
    {
        $batch_id = $this->input->post('batch_id');
        $course_id = $this->input->post('course_id');
        $batch_name = $this->input->post('batch_name');
        $class_count = $this->input->post('class_count');
        $status = $this->input->post('status');

        $saveData = array(
            'course_id' => $course_id,
            'batch_name' => $batch_name,
            'class_count' => !empty($class_count) ? intval($class_count) : 0,
            'status' => $status,
            'created_by' => $this->session->userdata('userid') ? $this->session->userdata('userid') : 1
        );

        if (!empty($batch_id)) {
            $res = $this->commonmodel->update_record('batch', array('id' => $batch_id), $saveData);
            $msg = "Batch updated successfully.";
        } else {
            $res = $this->commonmodel->insert_record('batch', $saveData);
            $msg = "Batch added successfully.";
        }

        if ($res) {
            $data["isError"] = FALSE;
            $data["message"] = $msg;
        } else {
            $data["isError"] = TRUE;
            $data["message"] = "Failed to save batch.";
        }
        echo json_encode($data);
    }

    public function getBatchDetail()
    {
        $id = $this->input->post('batchId');
        $batch = $this->commonmodel->get_single_record('batch', array('id' => $id));
        if ($batch) {
            $course = $this->commonmodel->get_single_record('course', array('id' => $batch->course_id));
            $creator = $this->commonmodel->get_single_record('users', array('id' => $batch->created_by));
            echo json_encode(array(
                'batch_name' => $batch->batch_name,
                'course_name' => $course ? $course->course_name : 'None',
                'class_count' => $batch->class_count,
                'status' => ucfirst($batch->status),
                'createdBy' => $creator ? $creator->name : 'Admin',
                'createdAt' => date('d-M-Y H:i A', strtotime($batch->created_at))
            ));
        } else {
            echo json_encode(array());
        }
    }

    public function get_batches_by_course()
    {
        $course_id = $this->input->post('course_id');
        $batches = $this->commonmodel->get_records('batch', array('course_id' => $course_id, 'status' => 'active', 'delete_status' => 0), 'batch_name', 'ASC');
        echo json_encode($batches ? $batches : array());
    }
}