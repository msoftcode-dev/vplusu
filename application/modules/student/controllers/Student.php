<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Student extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('student_mdl');
            $this->load->module("group");
            $this->load->module("check");
            $this->load->module('timedate');
            $this->load->library('smssend');
            $this->load->library('whatsapp');
             if(! $this->session->userdata('id'))
             redirect('dashboard','refresh');
        }
        public function verify_wa_no(){
            if(isset($_POST['mobile_no'])){
                // send_verification_message($to, $template=null, $parameters=null)
                $get_student_data = $this->db->get_where('admission',['parents_mobile'=>$_POST['mobile_no']]);
                $data['token'] = $this->security->get_csrf_hash();
                $to = "91".$_POST['mobile_no'];
                $template = "vplusu_parent_no_validate";
                $father_name = $_POST['father_name'];
                $response = $this->whatsapp->send_verification_message($to, $template, $father_name);
                $array = json_decode($response,true);
                if($array['data']['status'] == "accepted"){
                    $data['wa_status'] = "verified";
                    if($get_student_data->num_rows() > 0){
                        $set['whatsapp_status'] = 'verified';
                        $this->db->where('parents_mobile',$_POST['mobile_no']);
                        $this->db->update('admission',$set);
                    }
                }else{
                    $data['wa_status'] = "failed";
                }
            }
        }
        public function send_new_otp(){
            $to = "919025823658";
            $response = $this->whatsapp->send_otp_message($to,"vplusu_otp_share","180360");
            $array = json_decode($response,true);
            echo "<pre>";
            print_r($array);
            echo "<br>";
            // echo "<br>Status: ".$array['data']['wamid'];
            // echo "<br>Status: ".$array['data']['status'];
        }
        public function send_absent(){
            $to = "919306724734";
            $student_name = "Ram Kumar";
            $class = "9th";
            $date = "27-02-2026";
            $response = $this->whatsapp->send_absent_message($to, "absent_message_template", $student_name,$class,$date);
            $array = json_decode($response,true);
            // echo "<pre>";
            // print_r($array);
            // echo "<br>";
            echo "<br>Status: ".$array['data']['wamid'];
            echo "<br>Status: ".$array['data']['status'];
        }       
        
        // new feature added
        public function updateAnnualFee(){
            if(isset($_POST['id']) && isset($_POST['fee'])){
                $req['token'] = $this->security->get_csrf_hash();
                $id = $_POST['id'];
                $fee = $_POST['fee'];
                $data = ['annual_fee'=>$fee];
                $this->db->where('id',$id);
                $q = $this->db->update("admission",$data);
                if($q == TRUE){
                    $req['msg'] = "Fee Updated Successfully";
                }else{
                    $req['msg'] = "Server Error 403";
                }
                echo json_encode($req);
            }
        }
        // new feature added
        public function FilterViaAjax(){
            if(isset($_POST['key'])){
                $key = $_POST['key'];
                $this->db->like('roll_no',$key);
                $this->db->or_like('application_no',$key);
                $this->db->or_like('mobile_no',$key);
                $data['table_data'] = $this->db->get('students');
                $this->load->view('filter_table',$data);
                
            }
        }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('admission', $user_permission))
            return redirect('dashboard','refresh');
            $this->load->module('site_safety');
            $this->site_safety->_it_is_admin();
                     $this->db->order_by('id','DESC');
            $query = $this->db->get_where('admission',['id !='=>'1906']);
            $data['table_data'] = $query;
            $data['user_permission'] = $this->group->permissions();
            $data['table_data'] = $query;
            $data['breadcrumb'] = array('Home' => 'erp','Manage Students'=>'', 'Add Student'=>'student/create');
             $data['flash'] = $this->session->flashdata('item');
            $data['heading'] = "Student List";
            $data['view_module'] = "student";
            $data['view_area'] = "views";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function send_msg(){
            $to = '9896336355,9896993093';
            $msg = 'vis function';
            $this->smssend->send_sms($to,$msg);
        }
        function create()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('admission', $user_permission))
            return redirect('dashboard','refresh');
            $settings = $this->db->get_where('settings',['id'=>1])->row();
            $id = $this->uri->segment(3);
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post();
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->_update($id,$data);
                        $flash_msg = "*Student details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("student/create/{$id}",'refresh');
                    }
                    else
                    {
                        // Insert entry
                        // Update entry
                        date_default_timezone_set('Asia/Kolkata');
                        $data['date_create'] = time();
                        $data['user_id'] = $this->session->userdata('id');
                        $this->_insert($data);
                        $id = $this->get_max();
                        $erp_settings = $this->erp_settings();
                        if($erp_settings->sms_notification=="Yes"){
                            $to = $data['parents_mobile'];
                            $msg = "Dear parents, thanks for admission at VPLUSU. Thanks and Regards.
                            https://bit.ly/3C8VXci";
                            // $this->smssend->send_sms($to,$msg);
                        }
                        //sms send to student mobile no
                        $flash_msg = "* Student Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("student/manage","refresh");
                        
                    }
            }
            
            if((is_numeric($id)) && ($submit !="Submit"))
            {
                $data = $this->fetch_data_db($id);
            }else
            {
                $data = $this->fetch_data_post();
                
            }
            if(!is_numeric($id)){
                $data['heading'] = "Add New Student";
                $data['save_btn'] = "Add New Student";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Students'=>'student/manage','Add New Student'=>'');
                
            }else
            {
                $student_name = $this->get_where($id)->row()->student_name;
                $data['heading'] = "Edit Student";
                $data['save_btn'] = "Update Student Details";
                $data['breadcrumb'] = array('Home' => 'erp','Students'=>'student/manage', 'Add New Student'=>'student/create', $student_name =>'');            
            }
            $data['id'] = $id;
            $data['state_name'] = $this->get_group_dropdown_state();
            $data['batch_name'] = $this->get_group_dropdown_batch();
            $data['class_name'] = $this->get_group_dropdown_class();
            $data['sess_year'] = $this->get_group_dropdown_session();
            $data['course_name'] = $this->get_group_dropdown_courses();
            $data['subject'] = $this->db->get('subject');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "student";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
         public function fetch_data_post()
        {
            $data['roll_no'] = $this->input->post('roll_no',TRUE);
            $data['reg_no'] = $this->input->post('reg_no',TRUE);
            $data['img'] = $this->input->post('img',TRUE);
            $data['gender'] = $this->input->post('gender',TRUE);
            $data['student_name'] = $this->input->post('student_name',TRUE);
            $data['father_name'] = $this->input->post('father_name',TRUE);
            $data['mother_name'] = $this->input->post('mother_name',TRUE);
            $data['parents_mobile'] = $this->input->post('parents_mobile',TRUE);
            $data['mother_mobile'] = $this->input->post('mother_mobile',TRUE);
            $data['dob'] = $this->input->post('dob');
            $data['mobile_no'] = $this->input->post('mobile_no');
            $data['email'] = $this->input->post('email');
            $data['category'] = $this->input->post('category');
            $data['aadhar_no'] = $this->input->post('aadhar_no');
            $data['address'] = $this->input->post('address');
            $data['city'] = $this->input->post('city');
            $data['state'] = $this->input->post('state');
            $data['pincode'] = $this->input->post('pincode');
            $data['session'] = $this->input->post('session');
            $data['class'] = $this->input->post('class');
            $data['batch'] = $this->input->post('batch');
            $data['subjects'] = serialize($this->input->post('subjects'));
            $data['course'] = $this->input->post('course',TRUE);
            $data['school_name'] = $this->input->post('school_name');
            $data['status'] = $this->input->post('status',TRUE);
            $data['admission_date'] = $this->input->post('admission_date',TRUE);
            $data['whatsapp_status'] = $this->input->post('whatsapp_status');
            return $data;
        }
        public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $details)
            {
                $data['id'] = $details->id;
                $data['roll_no'] = $details->roll_no;
                $data['reg_no'] = $details->reg_no;
                $data['img'] = $details->img;
                $data['gender'] = $details->gender;
                $data['student_name'] = $details->student_name;
                $data['father_name'] = $details->father_name;
                $data['mother_name'] = $details->mother_name;
                $data['parents_mobile'] = $details->parents_mobile;
                $data['mother_mobile'] = $details->mother_mobile;
                $data['dob'] = $details->dob;
                $data['mobile_no'] = $details->mobile_no;
                $data['email'] = $details->email;
                $data['category'] = $details->category;
                $data['aadhar_no'] = $details->aadhar_no;
                $data['address'] = $details->address;
                $data['city'] = $details->city;
                $data['state'] = $details->state;
                $data['pincode'] = $details->pincode;
                $data['session'] = $details->session;
                $data['class'] = $details->class;
                $data['batch'] = $details->batch;
                $data['subjects'] = unserialize($details->subjects);
                $data['course'] = $details->course;
                $data['school_name'] = $details->school_name;
                $data['status'] = $details->status;
                $data['admission_date'] = $details->admission_date;
                $data['whatsapp_status'] = $details->whatsapp_status;
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
       public function preview($id)
       {
           $data['main'] = $this->get_where($id);
           $this->load->view('print_preview',$data);
       }
       public function checkMobileNo(){
           if(isset($_POST['mobile'])){
               $mobile = $_POST['mobile'];
               $id = $_POST['id'];
               $data['token'] = $this->security->get_csrf_hash();
               $this->db->where(['mobile_no'=>$mobile,'id !='=>$id]);
               $q = $this->db->get('admission');
               if($q->num_rows()>0){
                   $data['msg'] = "No Already Exists";
               }else{
                   $data['msg'] = "Go Ahead !";
               }
               echo json_encode($data);
           }
       }
      public function checkRollNo(){
           if(isset($_POST['roll_no'])){
               $roll = $_POST['roll_no'];
               $id = $_POST['id'];
               $this->db->where(['roll_no'=>$roll,'id !='=>$id]);
               $q = $this->db->get('admission');
               $data['token'] = $this->security->get_csrf_hash();
               if($q->num_rows()>0){
                   $data['msg'] = "Roll No Already Exists";
               }else{
                $data['msg'] = "Go Ahead !";
               }
               echo json_encode($data);
           }
       }
      public function checkRegNo(){
           if(isset($_POST['reg_no'])){
               $reg_no = $_POST['reg_no'];
               $id = $_POST['id'];
               $this->db->where(['reg_no'=>$reg_no,'id !='=>$id]);
               $q = $this->db->get('admission');
               $data['token'] = $this->security->get_csrf_hash();
               if($q->num_rows()>0){
                   $data['msg'] = "Reg No Already Exists";
               }else{
                $data['msg'] = "Go Ahead !";
               }
               echo json_encode($data);
           }
       }
        public function checkFatherNo(){
           if(isset($_POST['parents_mobile'])){
               $f_no = $_POST['parents_mobile'];
               $id = $_POST['id'];
               $data['token'] = $this->security->get_csrf_hash();
               $this->db->where(['parents_mobile'=>$f_no,'id !='=>$id]);
               $q = $this->db->get('admission');
               if($q->num_rows()>0){
                   $data['msg'] = "Father No Already Exists";
               }else{
                   $data['msg'] = "Go Ahead !";
               }
               echo json_encode($data);
           }
       }
        public function checkMotherMobileNo(){
           if(isset($_POST['mother_mobile'])){
               $mother_no = $_POST['mother_mobile'];
               $id = $_POST['id'];
               $data['token'] = $this->security->get_csrf_hash();
               $this->db->where(['mother_mobile'=>$mother_no,'id !='=>$id]);
               $q = $this->db->get('admission');
               if($q->num_rows()>0){
                   $data['msg'] = "Mother No Already Exists";
               }else{
                   $data['msg'] = "Go Ahead !";
               }
               echo json_encode($data);
           }
       }
        public function checkAadharCardNo(){
           if(isset($_POST['aadhar_no'])){
               $aadhar = $_POST['aadhar_no'];
               $id = $_POST['id'];
               $data['token'] = $this->security->get_csrf_hash();
               $this->db->where(['aadhar_no'=>$aadhar,'id !='=>$id]);
               $q = $this->db->get('admission');
               if($q->num_rows()>0){
                   $data['msg'] = "Aadhar Card No Already Exists";
               }else{
                   $data['msg'] = "Go Ahead !";
               }
               echo json_encode($data);
           }
       }
        
        //fetch record
        public function geRecordWindow(){
            $user_permission = $this->group->permissions();
            if(!in_array('admission', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading'] = "Student's Record Window";
            $data['breadcrumb'] = array('Home' => 'erp','Students'=>'student/manage','Add New Student'=>'student/create', 'Students Record'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "student";
            $data['view_area'] = "record_window";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function serachRollNoViaAjax(){
            if(!empty($_POST['keyword'])){
                $keys = $_POST['keyword'];
                $crsf_token = $this->security->get_csrf_hash();
                $data = ['crsf_token'=>$crsf_token];
                $this->db->like('roll_no',$keys);
                $this->db->order_by('id','DESC');
                $this->db->limit(10);
                $sql = $this->db->get('admission');
                if($sql->num_rows()>0){
                    foreach($sql->result() as $key => $keywords){
                        $data['list'] = '<a data-std="'.$keywords->id.'" href="javascript:void(0)" class="list-group-item list-group-item-action my-list">'.$keywords->roll_no.'</a>';
                    }
                    
                }else{
                    $data['list'] =  "<span style='padding:10px;display:block'>Roll no not matched !<span>";
                }
                echo json_encode($data);
            }
        }
        public function FetchRecordViaAjax(){
            $course_id = $this->input->post('course_id');
            $std_id = $this->input->post('std_id');
            if(!empty($course_id) && !empty($std_id)){
            $this->db->where(['course'=>$course_id,'id'=>$std_id]);
            $record = $this->db->get('admission');
            if($record->num_rows()>0){
            $data['user_permission'] = $this->group->permissions();
            $data['record'] = $record->row();            
            $json['popup'] = $this->load->view('record',$data,TRUE);
            $json['token'] = $this->security->get_csrf_hash();
            echo json_encode($json);
            }else{
                echo '<h4 class="text-danger" style="font-family:\'Oswald\'">Opps ! No data found</h4>';
            }
            }else{
                echo '<h4 class="text-danger" style="font-family:\'Oswald\'">Please Select all field for view student\'s record</h4>';
            }
            
        }
        public function PrintPrevIewRecord($id){
            $id = $id;
            $record = $this->db->get_where('admission',['id'=>$id]);
            if($record->num_rows()>0){
                $data['record'] = $record->row();
                $this->load->view('print_preview',$data);
            }else{
                 echo '<h4 class="text-danger" style="font-family:\'Oswald\'">Regarding this studnet, No record data found !</h4>';
            }
        }
        //download student data in csv
        public function exportStudentData(){
            $user_permission = $this->group->permissions();
            if(!in_array('admission', $user_permission))
            return redirect('dashboard','refresh');
            $data['heading'] = "Export Student Data";
            $data['breadcrumb'] = array('Home' => 'erp','Students'=>'student/manage','Add New Student'=>'student/create', 'Export Student\'s Data'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "student";
            $data['view_area'] = "export_data";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function ExportStudentFiltteredData(){
            if(!empty($_POST['session_id']) || !empty($_POST['batch_id']) || !empty($_POST['class_id'])){
                $session_id = $this->input->post('session_id');
                $batch_id = $this->input->post('batch_id');
                $class_id = $this->input->post('class_id');
                $count = 1;
                if(!empty($session_id)){
                    $sess_where = $this->db->where('session',$session_id);
                }
                else{
                    $sess_where = "";
                }
                if(!empty($batch_id)){
                    $batch_where = $this->db->where('batch',$batch_id);
                }
                else{
                    $batch_where = "";
                }
                if(!empty($class_id)){
                    $class_where = $this->db->where('class',$class_id);
                }
                else{
                    $class_where = "";
                }
                         $sess_where;
                         $batch_where;
                         $class_where;
                $query = $this->db->get('admission');
                if($query->num_rows()>0){
                //join query
                $data = "Sr.no,Roll No,Student Name,Gender,Father Name,Mother Name,Father Mobile,Mother Mobile,Student Mobile,DOB,Category,Aadhar No,Address,City,State,Pincode,Session Year,Class,Batch,Course,Subjects,School Name,Admission Date \n";
                foreach($query->result() as  $files)
                { 
                    $subject_ids = unserialize($files->subjects);
                        if($subject_ids !== NULL){
                        $subjects = $this->db->get('subject');
                        if($subjects->num_rows()>0){
                            $vishay = "";
                        foreach($subjects->result() as $key=>$subs){
                                if(in_array($subs->id, $subject_ids)){ $vishay .=  $subs->subject_name . " "; } 
                                }
                        }
                        }
                    //some code 
                    $course = $this->db->get_where('courses',['id'=>$files->course])->row()->course_name;
                    $batch = $this->db->get_where('batch_name',['id'=>$files->batch])->row()->batch_name;
                    $class = $this->db->get_where('class_name',['id'=>$files->class])->row()->class_name;
                    $state = $this->db->get_where('state',['id'=>$files->state])->row()->state_name;
                    $year = $this->db->get_where('sessions',['id'=>$files->session])->row()->sess_year;
                    //some code 
                    $address = str_replace(",","/",$files->address);
                    $data .= $count++. ",". $files->roll_no .",".$files->student_name .",". $files->gender . ",". $files->father_name .",". $files->mother_name . ",". $files->parents_mobile . ",". $files->mother_mobile . ",". $files->mobile_no . ",". $files->dob.",".$files->category.",".$files->aadhar_no.",".$address.",".$files->city.",".$state.",".$files->pincode.",".$year.",".$class.",".$batch.",".$course.",".$vishay.",".$files->school_name.",".$files->admission_date ."\n";
                    
                }
                $crsf_token = $this->security->get_csrf_hash();
                $file_name = "exported_student_data_".date('d-m-Y').".csv";
                header('Content-Type: application/csv');
                header('Content-Disposition: attachment; filename="'.$file_name.'"');
                echo $data; exit(); 
            }else{
                $flash_msg = "* No Data Found *";
                $value = "<div class='alert alert-dismissible alert-danger' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                redirect("student/exportStudentData","refresh");
            }
                
            }else{
              return $this->downloadStudentData();  
            }
        }
        //download student data in csv
        public function downloadStudentData(){
            $count = 1;
            //join query
//            $this->db->select('adm.roll_no, adm.student_name as std, adm.gender, adm.father_name, adm.mother_name, adm.parents_mobile as pmob, adm.mother_mobile as mmob, adm.dob, adm.mobile_no, adm.category as cat, adm.aadhar_no as aadhar, adm.address, adm.city, state.state_name as state, adm.pincode, sess.sess_year as year, class.class_name, batch.batch_name as batch, crs.course_name as course, adm.school_name as school, adm.admission_date as admit_date, adm.subjects');
//            $this->db->from('admission as adm');
//            $this->db->join('state as state','state.id = adm.state');
//            $this->db->join('sessions as sess','sess.id = adm.session');
//            $this->db->join('class_name as class','class.id = adm.class');
//            $this->db->join('batch_name as batch','batch.id = adm.batch');
//            $this->db->join('courses as crs','crs.id = adm.course');
//            $this->db->group_by("adm.id");
            $this->db->from('admission');
            $query = $this->db->get()->result();
            //join query
            $data = "Sr.no,Roll No,Student Name,Gender,Father Name,Mother Name,Father Mobile,Mother Mobile,Student Mobile,DOB,Category,Aadhar No,Address,City,State,Pincode,Session Year,Class,Batch,Course,Subjects,School Name,Admission Date \n";
            foreach($query as  $files)
            { 
                $subject_ids = unserialize($files->subjects);
                    if($subject_ids !== NULL){
                    $subjects = $this->db->get('subject');
                    if($subjects->num_rows()>0){
                        $vishay = "";
                    foreach($subjects->result() as $key=>$subs){
                             if(in_array($subs->id, $subject_ids)){ $vishay .=  $subs->subject_name . " "; } 
                            }
                    }
                    }
                //some code 
                $course = $this->db->get_where('courses',['id'=>$files->course])->row()->course_name;
                $batch = $this->db->get_where('batch_name',['id'=>$files->batch])->row()->batch_name;
                $class = $this->db->get_where('class_name',['id'=>$files->class])->row()->class_name;
                $state = $this->db->get_where('state',['id'=>$files->state])->row()->state_name;
                $year = $this->db->get_where('sessions',['id'=>$files->session])->row()->sess_year;
                //some code 
                $address = str_replace(",","/",$files->address);
                $data .= $count++. ",". $files->roll_no .",".$files->student_name .",". $files->gender . ",". $files->father_name .",". $files->mother_name . ",". $files->parents_mobile . ",". $files->mother_mobile . ",". $files->mobile_no . ",". $files->dob.",".$files->category.",".$files->aadhar_no.",".$address.",".$files->city.",".$state.",".$files->pincode.",".$year.",".$class.",".$batch.",".$course.",".$vishay.",".$files->school_name.",".$files->admission_date ."\n";
                 
            }
            header('Content-Type: application/csv');
            header('Content-Disposition: attachment; filename="student_data.csv"');
            echo $data; exit();
        }
        public function dateFormatSet(){
            $date = "Aug 03, 1995";
            echo $date. "<br>";
            $timestamp = strtotime($date);
            echo $timestamp. "<br>";
            $dateFormat = date('d-m-Y',$timestamp);
            echo $dateFormat;
        }
        public function ImportCsvData(){
            $this->load->library('csvimport');
            $file_data = $this->csvimport->get_array($_FILES["import_csv"]["tmp_name"]);
            $user_id = $this->session->userdata('id');
            foreach($file_data as $row){
                 $timestamp = strtotime($row['Date of Birth']);
                 $create_date = strtotime($row['Date']);
                  $dateFormat = date('d-m-Y',$timestamp);
                $data[] =  array(
                'roll_no' => $row['Roll No'],
                'application_no' => $row['Application No'],
                'student_name' => $row['Name'],
                'gender' => strtolower($row['Gender']),
                'father_name' => $row['Father Name'],
                'mother_name' => $row['Mother Name'],
                'dob' => $dateFormat,
                'category' => $row['Category'],
                'religion' => $row['Religion'],
                'aadhar_no' => $row['Aadhar No'],
                'address' => $row['Address'],
                'mobile_no' => $row['Mobile No'],
                'email' => $row['Email'],
                'admission_date' => $row['Admission Date'],
                'user_id' => $user_id,
                'create_date' => $create_date,
                'status' => 1
                );
            }
            $success = $this->db->insert_batch('students',$data);
            if($success==TRUE){
                echo "Bulk Data Exported Successfully";
            }
        }
        //some drop down fucntion like state session and more....
        public function get_group_dropdown_state()
            {
                $result = $this->db->get('state');
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select State';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['state_name']);
                    }
                }
                return $return;
            }
        public function get_group_dropdown_session()
            {
                $result = $this->db->get('sessions');
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Session Year';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['sess_year']);
                    }
                }
                return $return;
            }
        public function get_group_dropdown_class()
            {
                $result = $this->db->get('class_name');
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Select Student Class';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['class_name']);
                    }
                }
                return $return;
            }
        public function get_group_dropdown_batch()
            {
                $result = $this->db->get('batch_name');
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Select Batch';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['batch_name']);
                    }
                }
                return $return;
            }
        public function get_group_dropdown_courses()
            {
                $result = $this->db->get('courses');
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Select Courses';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['course_name']);
                    }
                }
                return $return;
            }
        //some drop down fucntion like state session and more....
        public function getAttViaRllNo($std_id,$status){
            $std_id = $std_id;
            if($status == "1"){
            $data = $this->db->get_where('attendance',['std_id'=>$std_id,'att_mark'=>'1']);
            return $data;
            }elseif($status == "0"){
                 $data = $this->db->get_where('attendance',['std_id'=>$std_id,'att_mark'=>'0']);
                 return $data;
            }else{
               $data = $this->db->get_where('attendance',['std_id'=>$std_id]);
                 return $data; 
            }
            
        }
        public function gatDashData(){
            if(isset($_POST['roll_no'])){
                $roll_no = $_POST['roll_no'];
                $data['table_data'] = $this->db->get_where('admission',['roll_no'=>$roll_no]);
                $this->load->view('dash_data',$data);
                
            }
        }
        function erp_settings(){
            $settings = $this->db->get_where('settings',['id'=>1]);
            if($settings->num_rows()){
                return $settings->row();
            }else{
                return redirect('dashboard','refresh');
            }
        }
       public function get($order_by)
       {
           $query = $this->student_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->student_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->student_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->student_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->student_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->student_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->student_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->student_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->student_mdl->get_max();
            return $max_id;
        }
        public function details_get_max()
        {
            $max_id = $this->student_mdl->details_get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->student_mdl->_custom_query($mysql_query);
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
             public function autogen()
        {
            $query = "show COLUMNS from admission";
            $col = $this->_custom_query($query);
            foreach($col->result() as $account)
            {
//               echo '$data[\''.$account->Field.'\'] = $this->input->post(\''.$account->Field.'\',TRUE);<br>';
//               echo '$data[\''.$account->Field.'\'] = $other_details->'.$account->Field.';<br>';
//                echo $account->Field.",";
            }
        }
	}