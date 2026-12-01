<?php defined('BASEPATH') or exit('No direct script access allowed');
class Attendance extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('attendance_mdl');
        $this->load->module("group");
        $this->load->module("check");
        $this->load->module('timedate');
        $this->load->library('smssend');
        $this->load->library('whatsapp');
        $this->load->library('pdf');
        if (! $this->session->userdata('id'))
            redirect('dashboard', 'refresh');
    }
    function get_session_dropdown()
    {
        $this->db->order_by('id', 'DESC');
        $result = $this->db->get_where('sessions', ['status' => 1]);
        $return = array();
        if ($result->num_rows() > 0) {
            $return[''] = 'Please Select Session';
            foreach ($result->result_array() as $row) {
                $return[$row['id']] = ucfirst($row['sess_year']);
            }
        }
        return $return;
    }
    public function manage()
    {
        $user_permission = $this->group->permissions();
        if (!in_array('reports', $user_permission))
            return redirect('dashboard', 'refresh');
        $data['heading'] = "Daily Attendance Report";
        $data['table_data'] = $this->get('id', 'DESC');
        $data['breadcrumb'] = array('Home' => 'erp', 'Daily Attendance Report' => '', 'Monthly Attendance Report' => 'attendance/monthly', 'Take Attendance' => 'attendance/create');
        $data['flash'] = $this->session->flashdata('item');
        $data['view_module'] = "attendance";
        $data['view_area'] = "views";
        $this->load->module('dashboard');
        $this->dashboard->dashboard($data);
    }

    function create()
    {
        $user_permission = $this->group->permissions();
        if (!in_array('attendance', $user_permission))
            return redirect('dashboard', 'refresh');
        $data['breadcrumb'] = array('Home' => 'erp', 'Take Attendance' => '');
        $data['flash'] = $this->session->flashdata('item');
        $data['session_y'] = $this->get_session_dropdown();
        $data['view_module'] = "attendance";
        $data['view_area'] = "add";
        $this->load->module('dashboard');
        $this->dashboard->dashboard($data);
    }

    public function previewDetails()
    {
        $att_date = $_POST['att_date'];
        $course_id = $_POST['course_id'];
        $batch_id = $_POST['batch_id'];
        $session_id = $_POST['session_id'];
        $subject_id = $_POST['subject_id'];
        $bell_id = $_POST['bell_id'];
        $class_id = $_POST['class_id'];
        //date format change
        $time_date = strtotime($att_date);
        $date_change = date('d-m-Y', $time_date);
        //query
        $ex = '.*;s:[0-9]+:"' . $subject_id . '".*.';
        $sql = "SELECT * FROM `admission` WHERE `status` = 1 AND `batch` = $batch_id AND `class` = $class_id AND `session` = $session_id AND `subjects` REGEXP '" . $ex . "' ";
        $q =  $this->db->query($sql);
        if ($q->num_rows() > 0) {
            $data['att_date'] = $date_change;
            // $data['course_id'] = $course_id;
            $data['batch_id'] = $batch_id;
            $data['class_id'] = $class_id;
            $data['subject_id'] = $subject_id;
            $data['bell_id'] = $bell_id;
            $data['session_id'] = $session_id;
            $data['student'] = $q;
            $user_id = $this->session->userdata('id');
            $staff_id = $this->db->get_where('erp_admin', ['status' => 1, 'id' => $user_id])->row()->linked_teacher_id;

            $this->db->where('att_date', $att_date);
            //   $this->db->where('course_id',$course_id);
            $this->db->where('batch_id', $batch_id);
            $this->db->where('batch_id', $batch_id);
            $this->db->where('subject_id', $subject_id);
            $this->db->where('bell_id', $bell_id);
            $this->db->where('sess_id', $session_id);
            $this->db->where('staff_id', $staff_id);
            $check_mate = $this->db->get('attendance');
            if ($check_mate->num_rows() > 0) {
                $view['popup'] = "<h5 class='text-danger'>Today's Attendence of this class has been already taken. </h5>";
            } else {
                $view['popup'] = $this->load->view('attendance', $data, TRUE);
            }
        } else {
            $view['popup'] =  "<h5 class='text-danger'>No Student Found !</h5>";
        }
        $view['token'] = $this->security->get_csrf_hash();
        echo json_encode($view);
    }
    public function TakeAttend()
    {
        if (!empty($_POST['std_id'])) {
            date_default_timezone_set("Asia/Kolkata");
            $view['token'] = $this->security->get_csrf_hash();
            $std_id = count($_POST['std_id']);
            $count_att_mark = count($_POST['att_mark']);
            $inserted_rows = 0;
            if ($count_att_mark != $std_id) {
                // $done = FALSE;
                // $view['msg'] = print_r($_POST['student_name']);
                $view['msg'] = "Marked attendance is not equal";
            } elseif ($count_att_mark == $std_id) {
                for ($x = 0; $x < $std_id; $x++) {
                    $data[] = array(
                        'att_date' => $_POST['att_date'],
                        'user_id' => $_POST['user_id'],
                        'staff_id' => $_POST['staff_id'],
                        'bell_id' => $_POST['bell_id'],
                        //    'course_id' => $_POST['course_id'],
                        'batch_id' => $_POST['batch_id'],
                        'class_id' => $_POST['class_id'],
                        'sess_id' => $_POST['sess_id'],
                        'subject_id' => $_POST['subject_id'],
                        'att_mark' => $_POST['att_mark'][$x],
                        'std_id' => $_POST['std_id'][$x],
                        'att_date_time' => date('Y-m-d h:i:s a')
                    );
                    $erp_settings = $this->erp_settings();
                    if ($erp_settings->sms_notification == "Yes") {
                        $class_name = $_POST['classvalue'];
                        $to = $_POST['mobile'][$x];
                        $att_type = $_POST['att_mark'][$x];
                        $date = $_POST['att_date'];
                        $student_name = $_POST['student_name'][$x];
                        if ($att_type == 0) {
                            $template_name = "vplusu_absent_wa_message";
                            $mobile_no = "91" . $to;

                            // $msg = "Dear Parent, Your ward ".$student_name." has not attended the ".$class_name." class today ".$date.". Make your ward punctual. Regards, VPLUSU";
                            //  $this->smssend->send_sms($to,$msg);
                            // $response = $this->whatsapp->send_absent_message($mobile_no, $template_name, $student_name, $class_name, $date);
                            $this->whatsapp->send_absent_message($mobile_no, $template_name, $student_name, $class_name, $date);
                            // $array = json_decode($response, true);
                            // echo "<pre>";
                            // print_r($array);
                            // echo "<br>";
                            //$data['wa_id'] .= $array['data']['wamid'];
                            //$data['wa_status'] .= $array['data']['status'];
                        }
                    }
                }
                $this->db->insert_batch('attendance', $data);
                $inserted_rows = $this->db->affected_rows();
            } else {
                // $done = FALSE;
                $view['msg'] = "Please Contact Service Provider";
            }
            if ($count_att_mark == $std_id) {
                $view['msg'] = "Done";
            }
            $view['inserted_row'] = $inserted_rows;
            $view['std_id'] = $std_id;
            $view['count_mark'] = $count_att_mark;
            echo json_encode($view);
        }
    }
    public function StatAttendance()
    {
        $att_date = $_POST['att_date'];
        $batch_id = $_POST['batch_id'];
        $class_id = $_POST['class_id'];
        $session_id = $_POST['session_id'];
        $subject_id = $_POST['subject_id'];
        $bell_id = $_POST['bell_id'];
        $staff_id = $_POST['staff_id'];
        if (!empty($bell_id)) {
            $bells = $this->db->where('bell_id', $bell_id);
        } else {
            $bells = "";
        }
        if (!empty($subject_id)) {
            $subject = $this->db->where('subject_id', $subject_id);
        } else {
            $subject = "";
        }
        if (!empty($class_id)) {
            $class_where = $this->db->where('class_id', $class_id);
        } else {
            $class_where = "";
        }
        if (!empty($session_id)) {
            $sessions = $this->db->where('sess_id', $session_id);
        } else {
            $sessions = "";
        }
        $time_date = strtotime($att_date);
        $date_change = date('Y\-m\-d', $time_date);
        $this->db->where('att_date', $date_change);
        $this->db->where('batch_id', $batch_id);
        $this->db->where('staff_id', $staff_id);
        $class_where;
        $subject;
        $bells;
        $sessions;
        $data['report'] = $this->db->get('attendance');
        if ($data['report']->num_rows() > 0) {
            $data['att_date'] = $att_date;
            $data['batch_id'] = $batch_id;
            $data['class_id'] = $class_id;
            $data['subject_id'] = $subject_id;
            $data['staff_id'] = $staff_id;
            $view['popup'] = $this->load->view('report', $data, TRUE);
        } else {
            $view['msg'] =  "No Attendance Found related search";
        }
        $view['token'] = $this->security->get_csrf_hash();
        echo json_encode($view);
    }
    public function monthly()
    {
        $user_permission = $this->group->permissions();
        if (!in_array('reports', $user_permission))
            return redirect('dashboard', 'refresh');
        $data['permission'] = $user_permission;
        $data['heading'] = "Monthly Attendance Report";
        $data['breadcrumb'] = array('Home' => 'erp', 'Daily Attendance Report' => 'attendance/manage', 'Monthly Attendance Report' => '', 'Take Attendance' => 'attendance/create');
        $data['flash'] = $this->session->flashdata('item');
        $data['view_module'] = "attendance";
        $data['view_area'] = "monthly";
        $this->load->module('dashboard');
        $this->dashboard->dashboard($data);
    }
    //        public function StatAttendancemonthly(){
    //            $start_date = $_POST['start_date'];
    //            $end_date = $_POST['end_date'];
    //            $std_id = $_POST['std_id'];
    //            $course_id = $_POST['course_id'];
    //            $year_id = $_POST['year_id'];
    //            $sem_id = $_POST['sem_id'];
    //            $session_id = $_POST['session_id'];
    //            $subject_id = $_POST['subject_id'];
    //            $bell_id = $_POST['bell_id'];
    //            if(!empty($bell_id)){
    //                $bells = $this->db->where('bell_id',$bell_id);
    //            }else{
    //                $bells = "";
    //            }
    //            if(!empty($subject_id)){
    //                $subject = $this->db->where('subject_id',$subject_id);
    //            }else{
    //                $subject = "";
    //            }
    //            if(!empty($sem_id)){
    //                $semesters = $this->db->where('sem_id',$sem_id);
    //            }else{
    //                $semesters = "";
    //            }
    //            if(!empty($session_id)){
    //                $sessions = $this->db->where('sess_id',$session_id);
    //            }else{
    //                $sessions = "";
    //            }
    //            if(!empty($std_id)){
    //                $student_id = $this->db->where('std_id',$std_id);
    //            }else{
    //                $student_id = "";
    //            }
    //            $time_date_start = strtotime($start_date);
    //            $time_date_end = strtotime($end_date);
    //            $start_date_change = date('Y\-m\-d',$time_date_start);
    //            $end_date_change = date('Y\-m\-d',$time_date_end);
    //                              $this->db->where('att_date >=',$start_date_change);
    //                              $this->db->where('att_date <=',$end_date_change);
    //                              $this->db->where('course_id',$course_id);
    //                              $this->db->where('year_id',$year_id);
    //                              $student_id;
    //                              $semesters;
    //                              $subject;
    //                              $bells;
    //                              $sessions;
    //            $data['report'] = $this->db->get('attendance');
    //            if($data['report']->num_rows()>0){
    //                $data['course_id'] = $course_id;
    //                $data['year_id'] = $year_id;
    //                $data['sem_id'] = $sem_id;
    //                $data['subject_id'] = $subject_id;
    //                $data['start_date'] = $start_date;
    //                $data['end_date'] = $end_date;
    //            $this->load->view('report_month',$data);
    //            }else{
    //                echo "No Attendance Found related this search";
    //            }
    //        }
    public function StatAttendancemonthly()
    {
        $start_date = $_POST['start_date'];
        $data['start_date'] = $start_date;
        $end_date = $_POST['end_date'];
        $data['end_date'] = $end_date;
        $std_id = $_POST['std_id'];
        $class_id = $_POST['class_id'];
        $batch_id = $_POST['batch_id'];
        $session_id = $_POST['session_id'];
        $subject_id = $_POST['subject_id'];
        $bell_id = $_POST['bell_id'];
        $staff_id = $_POST['staff_id'];
        // $user_id = $this->session->userdata('id');
        // $staff_id = $this->db->get_where('erp_admin',['status'=>1,'id'=>$user_id])->row()->linked_teacher_id;
        $data['staff_id'] = $staff_id;
        $data['sess_id'] = $session_id;
        if (!empty($bell_id)) {
            $bells = $this->db->where('bell_id', $bell_id);
        } else {
            $bells = "";
        }
        if (!empty($subject_id)) {
            $subject = $this->db->where('subject_id', $subject_id);
            $data['subject_id'] = $subject_id;
        } else {
            $subject = "";
            $data['subject_id'] = "?";
        }
        if (!empty($batch_id)) {
            $batch_where = $this->db->where('batch_id', $batch_id);
        } else {
            $batch_where = "";
        }
        if (!empty($session_id)) {
            $sessions = $this->db->where('sess_id', $session_id);
        } else {
            $sessions = "";
        }
        if (!empty($std_id)) {
            $student_id = $this->db->where('std_id', $std_id);
        } else {
            $student_id = "";
        }
        $time_date_start = strtotime($start_date);
        $time_date_end = strtotime($end_date);
        $start_date_change = date('Y\-m\-d', $time_date_start);
        $data['start'] = $start_date_change;
        $end_date_change = date('Y\-m\-d', $time_date_end);
        $data['end'] = $end_date_change;
        $this->db->select('*');
        $this->db->from('attendance');
        $this->db->join('admission as stu', 'stu.id = attendance.std_id', 'left');
        $this->db->where('att_date >=', $start_date_change);
        $this->db->where('att_date <=', $end_date_change);
        $this->db->where('class_id', $class_id);
        $this->db->where('staff_id', $staff_id);
        $student_id;
        $batch_where;
        $subject;
        $bells;
        $sessions;
        $this->db->group_by("stu.id");
        $data['report'] = $this->db->get();
        if ($data['report']->num_rows() > 0) {
            $data['class_id'] = $class_id;
            $data['batch_id'] = $batch_id;
            $data['subject_id'] = $subject_id;
            $data['start_date'] = $start_date;
            $data['end_date'] = $end_date;
            $view['popup'] = $this->load->view('report_month', $data, TRUE);
        } else {
            $view['msg'] = "No Attendance Found related this search";
        }
        $view['token'] = $this->security->get_csrf_hash();
        echo json_encode($view);
    }
    function erp_settings()
    {
        $settings = $this->db->get_where('settings', ['id' => 1]);
        if ($settings->num_rows()) {
            return $settings->row();
        } else {
            return redirect('dashboard', 'refresh');
        }
    }
    public function get($order_by)
    {
        $query = $this->attendance_mdl->get($order_by);
        return $query;
    }

    public function get_with_limit($limit, $offset, $order_by)
    {
        $query = $this->attendance_mdl->get_with_limit($limit, $offset, $order_by);
        return $query;
    }

    public function get_where($id)
    {
        $query = $this->attendance_mdl->get_where($id);
        return $query;
    }

    public function get_where_custom($col, $value)
    {
        $query = $this->attendance_mdl->get_where_custom($col, $value);
        return $query;
    }
    public function _insert($data)
    {
        $query = $this->attendance_mdl->_insert($data);
    }
    public function _update($id, $data)
    {
        $query = $this->attendance_mdl->_update($id, $data);;
    }
    public function delete($id)
    {
        $query = $this->attendance_mdl->delete($id);
    }
    public function count_where($column, $value)
    {
        $count = $this->attendance_mdl->count_where($column, $value);
        return $count;
    }
    public function get_max()
    {
        $max_id = $this->attendance_mdl->get_max();
        return $max_id;
    }
    public function details_get_max()
    {
        $max_id = $this->attendance_mdl->details_get_max();
        return $max_id;
    }
    public function _custom_query($mysql_query)
    {
        $query = $this->attendance_mdl->_custom_query($mysql_query);
        return $query;
    }
    function findage($dob)
    {
        date_default_timezone_set('Asia/Calcutta');
        $localtime = getdate();
        $today = $localtime['mday'] . "/" . $localtime['mon'] . "/" . $localtime['year'];
        $dob_a = explode("/", $dob);
        $today_a = explode("/", $today);
        $dob_d = $dob_a[0];
        $dob_m = $dob_a[1];
        $dob_y = $dob_a[2];
        $today_d = $today_a[0];
        $today_m = $today_a[1];
        $today_y = $today_a[2];
        $years = $today_y - $dob_y;
        $months = $today_m - $dob_m;
        if ($today_m . $today_d < $dob_m . $dob_d) {
            $years--;
            $months = 12 + $today_m - $dob_m;
        }

        if ($today_d < $dob_d) {
            $months--;
        }

        $firstMonths = array(1, 3, 5, 7, 8, 10, 12);
        $secondMonths = array(4, 6, 9, 11);
        $thirdMonths = array(2);

        if ($today_m - $dob_m == 1) {
            if (in_array($dob_m, $firstMonths)) {
                array_push($firstMonths, 0);
            } elseif (in_array($dob_m, $secondMonths)) {
                array_push($secondMonths, 0);
            } elseif (in_array($dob_m, $thirdMonths)) {
                array_push($thirdMonths, 0);
            }
        }
        echo "$years years $months months";
    }
    function convert_number($number)
    {
        if (($number < 0) || ($number > 999999999)) {
            throw new Exception("Number is out of range");
        }
        $giga = floor($number / 1000000);
        // Millions (giga)
        $number -= $giga * 1000000;
        $kilo = floor($number / 1000);
        // Thousands (kilo)
        $number -= $kilo * 1000;
        $hecto = floor($number / 100);
        // Hundreds (hecto)
        $number -= $hecto * 100;
        $deca = floor($number / 10);
        // Tens (deca)
        $n = $number % 10;
        // Ones
        $result = "";
        if ($giga) {
            $result .= $this->convert_number($giga) .  "Million";
        }
        if ($kilo) {
            $result .= (empty($result) ? "" : " ") . $this->convert_number($kilo) . " Thousand";
        }
        if ($hecto) {
            $result .= (empty($result) ? "" : " ") . $this->convert_number($hecto) . " Hundred";
        }
        $ones = array("", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen", "Nineteen");
        $tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty", "Seventy", "Eigthy", "Ninety");
        if ($deca || $n) {
            if (!empty($result)) {
                $result .= " and ";
            }
            if ($deca < 2) {
                $result .= $ones[$deca * 10 + $n];
            } else {
                $result .= $tens[$deca];
                if ($n) {
                    $result .= "-" . $ones[$n];
                }
            }
        }
        if (empty($result)) {
            $result = "zero";
        }
        return $result;
    }
    public function getNum()
    {
        echo $this->convert_number(21252);
    }
}
