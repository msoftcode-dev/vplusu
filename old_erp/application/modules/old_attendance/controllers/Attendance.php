<?php defined('BASEPATH') OR exit('No direct script access allowed');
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
            $this->load->library('pdf');
             if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
        }
       public function viewStudentAttendance(){
            $user_permission = $this->group->permissions();
            if(!in_array('attendance', $user_permission))
            return redirect('dashboard','refresh');
            if(!empty($_POST['id'])){
               $id = $_POST['id'];
               $data['result'] = $this->db->get_where('result',['id'=>$id]);
               $this->load->view('result',$data);
           }
       }
        public function send_msg(){
            $to = '919896993093';
            $msg = 'vis function';
            $this->smssend->send_sms($to,$msg);
        }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('attendance', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading']= "Attendance Report";
            $data['breadcrumb'] = array('Home' => 'erp','Attendance Report'=>'','Uplaod Attendance'=>'attendance/upload_result');
             $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "attendance";
            $data['view_area'] = "views";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
        function upload_attentance()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('attendance', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading']= "Upload Attendance !";
            $data['breadcrumb'] = array('Home' => 'erp','Attendance Report'=>'attendance/manage','Upload Attendance'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "attendance";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function FetchRecordViaAjax(){
            if(isset($_POST['fetch_date_start']) and isset($_POST['fetch_date_end'])){
                $start_date = strtotime($_POST['fetch_date_start']);
                $end_date = strtotime($_POST['fetch_date_end']);
              //start
                $start = date('Y\-m\-d',$start_date);
                $end = date('Y\-m\-d',$end_date);
                $this->db->where('fetch_date >=',$start);
                $this->db->where('fetch_date <=',$end);
                $data['table_data'] = $this->db->get('attendance');
                $this->load->view('result',$data);
                
            }else{
                echo "Please Select Date Range First <br> <a href='manage'>Go Back </a>";
            }
        }
       public function ImportCsvDataAttendance(){
            $settings = $this->db->get_where('settings',['id'=>1])->row();
            $this->load->library('csvimport');
            $file_data = $this->csvimport->get_array($_FILES["import_csv"]["tmp_name"]);
            $user_id = $this->session->userdata('id'); 
            $upload_date = date('Y-m-d');
            foreach($file_data as $row){
                $date = strtotime($row["Attendance Date"]);
                $fetch_date = date('Y-m-d',$date);
                 $data[] =  array(
                'roll_no' => $row["Roll No"],
                'att_date' => $row["Attendance Date"],
                'status' => $row["Status"],
                'user_id' => $user_id,
                'upload_date' => $upload_date,
                'fetch_date' => $fetch_date,
                );
                $roll_no = $row['Roll No'];
                $datas = $this->db->get_where('admission',['roll_no'=>$roll_no,'status'=>1])->row();
                if($row['Status'] == "P"){
                   $msg = "Dear Parent, ".$datas->student_name." is Present at ".$settings->main_title."".$settings->main_sub_title.". Thanks and Regards. for Detailed Visit: https://bit.ly/3b4hIvC"; 
                }elseif($row['Status']=="A"){
                     $msg = "Dear Parent, ".$datas->student_name." is Absent at ".$settings->main_title."".$settings->main_sub_title.". Thanks and Regards. for Detailed Visit: https://bit.ly/3b4hIvC"; 
                }elseif($row['Status']=="L"){
                     $msg = "Dear Parent, ".$datas->student_name." is on Leave. Thanks and Regards ".$settings->main_title."".$settings->main_sub_title.". for Detailed Visit: https://bit.ly/3b4hIvC"; 
                }
                
                
               $to = $datas->parents_mobile;
               $this->smssend->send_sms($to,$msg);
            }
           
            $success = $this->db->insert_batch('attendance',$data);
            if($success==TRUE){
                echo "Attendance Reprot Imported Successfully";
            }
       }
        public function deleteAttendance(){
            if(isset($_POST['id'])){
                $id = $_POST['id'];
                        $this->db->where('id',$id);
                $sql = $this->db->delete('result');
                if($sql==TRUE){
                    echo "success";
                }else{
                    echo "Failed";
                }
            }
        }
       public function get($order_by)
       {
           $query = $this->attendance_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->attendance_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->attendance_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->attendance_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->attendance_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->attendance_mdl->_update($id,$data);;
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
            $today = $localtime['mday']."/".$localtime['mon']."/".$localtime['year'];
            $dob_a = explode("/", $dob);
            $today_a = explode("/", $today);
            $dob_d = $dob_a[0];$dob_m = $dob_a[1];$dob_y = $dob_a[2];
            $today_d = $today_a[0];$today_m = $today_a[1];$today_y = $today_a[2];
            $years = $today_y - $dob_y;
            $months = $today_m - $dob_m;
            if ($today_m.$today_d < $dob_m.$dob_d) 
            {
                $years--;
                $months = 12 + $today_m - $dob_m;
            }

            if ($today_d < $dob_d) 
            {
                $months--;
            }

            $firstMonths=array(1,3,5,7,8,10,12);
            $secondMonths=array(4,6,9,11);
            $thirdMonths=array(2);

            if($today_m - $dob_m == 1) 
            {
                if(in_array($dob_m, $firstMonths)) 
                {
                    array_push($firstMonths, 0);
                }
                elseif(in_array($dob_m, $secondMonths)) 
                {
                    array_push($secondMonths, 0);
                }elseif(in_array($dob_m, $thirdMonths)) 
                {
                    array_push($thirdMonths, 0);
                }
            }
            echo "$years years $months months";
        }
       function convert_number($number) {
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
            $result .= (empty($result) ? "" : " ") .$this->convert_number($kilo) . " Thousand";
        }
        if ($hecto) {
            $result .= (empty($result) ? "" : " ") .$this->convert_number($hecto) . " Hundred";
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
        public function getNum(){
            echo $this->convert_number(21252);
        }
	}












