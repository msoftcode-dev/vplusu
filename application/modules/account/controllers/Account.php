<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Account extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('account_mdl');
            $this->load->module("group");
            $this->load->library('smssend');
             if(! $this->session->userdata('id'))
             redirect('dashboard');
             $this->load->library('encrypt');
		}
        ////////////////////////////////////////////////////////////
       /////////////////////////fee_structure//////////////////////
       ///////////////////////////////////////////////////////////
       ////////                                        //////////
                /////////////////////////////////////////
                       ////////////////////////////////
                ////////////////////////////////////////////
        public function delete_fee_structure($id)
        {
            $user_permission = $this->group->permissions();
            if(!in_array('na', $user_permission) and !in_array('delete_access', $user_permission))
                return redirect('dashboard','refresh');
                if(!is_numeric($id)){
                    return redirect('dashboard','refresh');
                }
                $this->db->where('id',$id);
                $this->db->delete('erp_fee_structure');
                $flash_msg = "* Fee Structure Deleted successfully *";
                $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                return redirect('account/fee_structure','refresh');
            
        }
       public function fee_structure()
       {
            $user_permission = $this->group->permissions();
            if(!in_array('na', $user_permission))
            return redirect('dashboard','refresh');
            $data['breadcrumb'] = array('Home' => 'erp','Manage Fee Structure'=>'','Add Fee Structure'=>'account/create_fee_structure');
            $data['account'] = $this->account_mdl->getStructureDetails();
            $data['flash'] = $this->session->flashdata('item');
            $data['heading'] = "Fee Structures Course Wise";
            $data['view_module'] = "account";
            $data['view_area'] = "fee_structure";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
       }
       function create_fee_structure(){
           $user_permission = $this->group->permissions();
            if(!in_array('NA', $user_permission))
            return redirect('dashboard','refresh');
            $uri_id = $this->uri->segment(3);
            $dycrpt_id = $this->encrypt->decode($uri_id);
            $uri_ar_id = explode(',',$dycrpt_id);
            $id = $uri_ar_id[0];            
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post_structure();
                    if(is_numeric($id))
                    {
                        if(!in_array('update_access', $user_permission)){
                            $flash_msg = "* You have not permitted to changes in this section *";
                            $value = "<div class='alert alert-dismissible alert-danger' role='alert'>
                             <button type='button' class='close' data-dismiss='alert'>&times;</button>
                            ".$flash_msg."</div>";
                            $this->session->set_flashdata('item',$value);
                        return redirect('account/fee_structure','refresh');
                        }
                        // Update Product
                        $this->db->where('id',$id);
                        $this->db->update('erp_fee_structure',$data);
                        $flash_msg = "* Fee Structure details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("account/fee_structure",'refresh');
                    }
                    else
                    {
                        // Insert Product
                        $this->db->insert('erp_fee_structure',$data);
                        $id = $this->get_max_default('erp_fee_structure');
                        $flash_msg = "* Fee Structure Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("account/fee_structure","refresh");
                        
                    }
            }
            
            if((is_numeric($id)) && ($submit !="Submit"))
            {
                $data = $this->fetch_data_db_structure($id);
            }else
            {
                $data = $this->fetch_data_post_structure();
            }
            if(!is_numeric($id)){
                $data['heading'] = "Add Fee Structure";
                $data['save_btn'] = "Add Structure";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Fee Structure'=>'account/fee_structure','Add Fee Structure'=>'');
                
            }else
            {
                $data['heading'] = "Update Fee Structure";
                $data['save_btn'] = "Update";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Fee Structure'=>'account/fee_structure','Add Fee Structure'=>'account/create_fee_structure','Update Fee Structure'=>'');
                
            }
                $data['id'] = $uri_id;
                $data['flash'] = $this->session->flashdata('item');
                $data['batch'] = $this->get_batch_dropdown();
                $data['course'] = $this->get_course_dropdown();
                $data['session_year'] = $this->get_session_dropdown();
                $data['view_module'] = "account";
                $data['view_area'] = "add_structure";
                $this->load->module('dashboard');
                $this->dashboard->dashboard($data);
       }
       public function fetch_data_post_structure()
        {
            $data['structure_name'] = $this->input->post('structure_name',TRUE);
            $data['batch_id'] = $this->input->post('batch_id',TRUE);
            $data['course_id'] = $this->input->post('course_id',TRUE);
            $data['fee_amount'] = $this->input->post('fee_amount',TRUE);
            $data['fee_last_date'] = $this->input->post('fee_last_date',TRUE);
            $data['fee_session'] = $this->input->post('fee_session',TRUE);
            $data['fine_amount'] = $this->input->post('fine_amount');
            $data['status'] = $this->input->post('status',TRUE);
            return $data;
        }
        public function fetch_data_db_structure($id)
        {
            $query = $this->db->get_where('erp_fee_structure',['id'=>$id]);
            foreach($query->result() as $value)
            {
                $data['id'] = $value->id;
                $data['structure_name'] = $value->structure_name;
                $data['batch_id'] = $value->batch_id;
                $data['course_id'] = $value->course_id;
                $data['fee_amount'] = $value->fee_amount;
                $data['fee_last_date'] = $value->fee_last_date;
                $data['fee_session'] = $value->fee_session;
                $data['fine_amount'] = $value->fine_amount;
                $data['status'] = $value->status;
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
       function get_batch_dropdown()
        {
                $this->db->order_by('batch_name');
                $result = $this->db->get_where('batch_name',['status'=>1]);
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select Batch/Program';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['batch_name']);
                    }
                }
                return $return;
        }
       function get_course_dropdown()
        {
                $this->db->order_by('course_name');
                $result = $this->db->get_where('courses',['status'=>1]);
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select Course';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['course_name']);
                    }
                }
                return $return;
        }
       function get_session_dropdown()
        {
                $this->db->order_by('id');
                $result = $this->db->get_where('sessions',['status'=>1]);
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select Session';
                    foreach($result->result_array() as $row){
                        $return[$row['sess_year']] = ucfirst($row['sess_year']);
                    }
                }
                return $return;
        }
       ////////////////////////////////////////////////////////////
       /////////////////////////fee_structure/////////////////////
       ///////////////////////////////////////////////////////////
       ////////                                        //////////
                /////////////////////////////////////////
                       ////////////////////////////////
                ////////////////////////////////////////////
       ////////////////////////////////////////////////////////
       function cancel($url){
        $dycrpt_id = $this->encrypt->decode($url);
        $uri_ar_id = explode(',',$dycrpt_id);
        $id = $uri_ar_id[0];
        $this->db->where('id',$id);
        $cancel = $this->db->update('fee_received',['fee_status'=>'Cancel']);
        if($cancel==TRUE){
            $flash_msg = "* Fee details cancelled successfully *";
            $value = "<div class='alert alert-dismissible alert-success' role='alert'>
            <button type='button' class='close' data-dismiss='alert'>&times;</button>
            ".$flash_msg."</div>";
            $this->session->set_flashdata('item',$value);
            redirect("account/manage","refresh");
        } 
       }
       function print_pending_receipt($url){
        $dycrpt_id = $this->encrypt->decode($url);
        $uri_ar_id = explode(',',$dycrpt_id);
        $id = $uri_ar_id[0];
        $this->db->where(['id'=>$id]);
        $fee = $this->db->get('pending_fee_collection');
        if($fee->num_rows() > 0 ){
            $fee_str = $fee->row();
            $data['fee'] = $fee_str;
            $data['student_data'] = $this->account_mdl->student_pending_details($fee_str->student_id,$fee_str->id);
            $this->load->view('print_receipt_pending',$data);
        }else{
            $flash_msg = "* !!cancelled fee, not printable!! *";
            $value = "<div class='alert alert-dismissible alert-danger' role='alert'>
            <button type='button' class='close' data-dismiss='alert'>&times;</button>
            ".$flash_msg."</div>";
            $this->session->set_flashdata('item',$value);
            redirect("account/manage","refresh");
        }
       }
       function print_receipt($url){
        $dycrpt_id = $this->encrypt->decode($url);
        $uri_ar_id = explode(',',$dycrpt_id);
        $id = $uri_ar_id[0];
        $this->db->where(['id'=>$id,'fee_status'=>'Confirm']);
        $fee = $this->db->get('fee_received');
        if($fee->num_rows() > 0 ){
            $fee_str = $fee->row();
            $data['fee'] = $fee_str;
            $data['student_data'] = $this->getStudentDeatils($fee_str->std_id,$fee_str->id);
            $this->load->view('print_receipt',$data);
        }else{
            $flash_msg = "* !!cancelled fee, not printable!! *";
            $value = "<div class='alert alert-dismissible alert-danger' role='alert'>
            <button type='button' class='close' data-dismiss='alert'>&times;</button>
            ".$flash_msg."</div>";
            $this->session->set_flashdata('item',$value);
            redirect("account/manage","refresh");
        }
       }
       function getStudentDeatils($std_id,$fee_id){
           return $this->account_mdl->student_details($std_id,$fee_id);
       }
       function getStudentAndFeeDetails($std_id){
           return $this->account_mdl->student_and_fee_details($std_id);
       }
    //    function getStudentAndFeeDetails($std_id,$session_year){
    //        return $this->account_mdl->student_and_fee_details($std_id,$session_year);
    //    }
       public function fetchFeeDeatils(){
           if(isset($_POST['std_id'])){
               $session_year = $_POST['session_year'];
               $id = $_POST['std_id'];
               $student['fee_student'] = $this->getStudentAndFeeDetails($id);
               $data['token'] = $this->security->get_csrf_hash();
               $fee_status = $student['fee_student'];
               $data['error'] = "";
               if($fee_status->num_rows()>0){
                   $student['session_y'] = $this->get_session_dropdown();
                   $student['sess_year'] = $_POST['session_year'];
                   $student['discount'] = $this->get_discount_dropdown();
                   $data['view'] = $this->load->view('fee_form',$student,TRUE);
                   $data['msg'] = "done";
               }else{
                   $data['error'] = "<h3 class='text-danger mb-3'>No Fee Structure Found!!!</h3>";
               }
               echo json_encode($data);
           }
       }
       public function manage()
       {
            $user_permission = $this->group->permissions();
            if(!in_array('account', $user_permission))
            return redirect('dashboard','refresh');
            $data['breadcrumb'] = array('Home' => 'erp','Fee Received List'=>'','Accept Fee'=>'account/create');
            $data['account'] = $this->account_mdl->getFeeDeetails();
            $data['flash'] = $this->session->flashdata('item');
            $data['heading'] = "Fee Received List";
            $data['view_module'] = "account";
            $data['view_area'] = "view";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
       }
        
        function checkFeeDepositAlready($std_id,$sess_year,$total_fee){
                        $this->db->where(['std_id'=>$std_id,'session_year'=>$sess_year,'total_fee'=>$total_fee,'fee_status'=>'Confirm']);
                return $this->db->get('fee_received');
        }
         function create()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('account', $user_permission))
            return redirect('dashboard','refresh');
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post();
                    $data['fee_status'] = 'Confirm';
                    $std_id = $data['std_id'];
                    // $fee_str_id = $data['fee_str_id'];
                    $sess_year = $data['session_year'];
                    $total_fee = $data['total_fee'];
                    $check_exisit = $this->checkFeeDepositAlready($std_id,$sess_year,$total_fee);
                    if($check_exisit->num_rows()>0){
                        $flash_msg = "* this student already paid fee for this session year or conatct service provider *";
                        $value = "<div class='alert alert-dismissible alert-danger' role='alert'>
                        <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("account/manage","refresh");
                    }else{
                        // Insert Product
                        $this->_insert($data);
                        $id = $this->get_max();
                        $receipt = "VPLS-".date('m-y')."-".$id;
                        $this->db->where('id',$id);
                        $update = $this->db->update('fee_received',['receipt_no'=>$receipt]);
                        if($update==TRUE){
                            $erp_settings = $this->erp_settings();
                            if($erp_settings->sms_notification=="Yes"){
                                $student = $this->fetchStudentDataRawWise($std_id);
                                if($student->num_rows()){
                                    $received_fee = $data['received'];
                                    $deposite_date = $data['deposit_date'];
                                    $student_name = $student->row()->student_name;
                                    $to = $student->row()->parents_mobile;
                                    $msg = "Dear Parents, Thanks for deposit your ward's fees ".$received_fee.", on ".$deposite_date.", Regards, VPLUSU";
                                    // $this->smssend->send_sms($to,$msg);
                                }
                            }
                            $flash_msg = "* Fee Accepted successfully *";
                            $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                            <button type='button' class='close' data-dismiss='alert'>&times;</button>
                            ".$flash_msg."</div>";
                            $this->session->set_flashdata('item',$value);
                            redirect("account/manage","refresh");
                        }
                    }
                    
                    
            }
            
            $data = $this->fetch_data_post();
            $data['heading'] = "Accept Fee";
                $data['save_btn'] = "Accept";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Fee Received List'=>'account/manage','Accept Fee'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['student'] = $this->get_student_dropdown();
            $data['session_y'] = $this->get_session_dropdown();
            $data['view_module'] = "account";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
            function get_student_dropdown()
            {
                $this->db->order_by('id');
                $result = $this->db->get_where('admission',['status'=>1]);
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select Student';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['roll_no']);
                    }
                }
                return $return;
            }
            function get_discount_dropdown()
            {
                $this->db->order_by('discount_title');
                $result = $this->db->get_where('discount',['status'=>1]);
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select Discount Type';
                    foreach($result->result_array() as $row){
                        $return[$row['discount_title']] = ucfirst($row['discount_title']);
                    }
                }
                return $return;
            }

         public function fetch_data_post()
        {
            date_default_timezone_set('Asia/Kolkata');
            $data['std_id'] = $this->input->post('std_id',TRUE);
            // $data['fee_str_id'] = $this->input->post('fee_str_id',TRUE);
            $data['session_year'] = $this->input->post('session_year',TRUE);
            // $data['late_fee'] = $this->input->post('late_fee');
            $data['total_fee'] = $this->input->post('total_fee',TRUE);
            $data['discount_status'] = $this->input->post('discount_status');
            $data['discount_type'] = $this->input->post('discount_type');
            $data['discount'] = $this->input->post('discount');
            $data['received'] = $this->input->post('received',TRUE);
            $data['received_type'] = $this->input->post('received_type',TRUE);
            $data['pending'] = $this->input->post('pending');
            $data['remarks'] = $this->input->post('remarks');
            $data['deposit_by'] = $this->input->post('deposit_by');
            $data['payment_type'] = $this->input->post('payment_type');
            $data['deposit_date_manual'] = date('Y-m-d', strtotime($this->input->post('deposit_date_manual')));
            $data['deposit_date'] = date('Y-m-d');
            $data['taker_id'] = $this->session->userdata('id');
            return $data;
        }
        public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $value)
            {
                $data['id'] = $value->id;
                $data['std_id'] = $value->std_id;
                $data['fee_str_id'] = $value->fee_str_id;
                $data['received'] = $value->received;
                $data['received_type'] = $value->received_type;
                $data['pending'] = $value->pending;
                $data['discount_type'] = $value->discount_type;
                $data['discount'] = $value->discount;
                $data['session_year'] = $value->session_year;
                $data['remarks'] = $value->remarks;
                $data['deposit_by'] = $value->deposit_by;
                $data['deposit_date_manual'] = $value->deposit_date_manual;
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
       function GetPendingFeeDetails(){
        if(isset($_POST['fee_id'])){
        $fee_id = $_POST['fee_id'];
        $fees = $this->db->get_where('fee_received',['id'=>$fee_id]);
        if($fees->num_rows()>0){
            $std_id = $fees->row()->std_id;
            $student_data = $this->db->get_where('admission',['id'=>$std_id]);
            $data['students'] = $student_data->row();
            $data['fee_details'] = $fees->row();
            $data['session_year'] = $this->get_session_dropdown();
            $view['token'] = $this->security->get_csrf_hash();
            $view['popup'] = $this->load->view('pending_accept_form',$data,TRUE);
            echo json_encode($view);
        }
        }
       }
       function pendingDeposit(){
           if(isset($_POST['main_fee_id'])){
               $data = $this->pending_post_data();
               $check_pending = $this->checkPendingAcceptExist($data['main_fee_id'],$data['student_id'],$data['received_amount'],$data['balance_amt'],$data['deposit_date'],$data['deposit_date_manual']);
               if($check_pending->num_rows()>0){
                $view['msg'] = "Pending fee has been already taken.";
               }else{
                $this->db->insert('pending_fee_collection',$data);
                $pending_max_id = $this->get_max_default('pending_fee_collection');
                $this->db->where('id',$pending_max_id);
                $receipt = 'P-VPLUSU-'.date('m-y').'-'.$pending_max_id;
                $update = $this->db->update('pending_fee_collection',['pending_receipt_no'=>$receipt]);
                $fee_id = $data['main_fee_id'];
                $balance_amt = $data['balance_amt'];
                $this->db->where('id',$fee_id);
                $main_update = $this->db->update('fee_received',['pending'=>$balance_amt]);
                if($main_update==TRUE){
                    $erp_settings = $this->erp_settings();
                    if($erp_settings->sms_notification=="Yes"){
                        $student = $this->fetchStudentDataRawWise($data['student_id']);
                        if($student->num_rows()){
                            $received_fee = $data['received_amount'];
                            $deposite_date = $data['deposit_date'];
                            $student_name = $student->row()->student_name;
                            $to = $student->row()->parents_mobile;
                            $msg = "Dear Parents, Thanks for deposit your ward's fees ".$received_fee.", on ".$deposite_date.", Regards, VPLUSU";
                            // $this->smssend->send_sms($to,$msg);
                        }
                    }
                    $view['token'] = $this->security->get_csrf_hash();
                    $view['msg'] = "Pending Fee Received Successfully";
                }
               }
               echo json_encode($view);
           }
       }
       function pending_post_data(){
           date_default_timezone_set('Asia/Kolkata');
           $data['main_fee_id'] = $this->input->post('main_fee_id',TRUE);
           $data['student_id'] = $this->input->post('student_id',TRUE);
           $data['received_amount'] = $this->input->post('received_amount',TRUE);
           $data['balance_amt'] = $this->input->post('balance_amt',TRUE);
           $data['sess_year'] = $this->input->post('sess_year',TRUE);
           $data['deposit_date_manual'] = date('Y-m-d', strtotime($this->input->post('deposit_date_manual',TRUE)));
           $data['deposit_date'] = date('Y-m-d');
           $data['depositor'] = $this->session->userdata('id');
           return $data;
       }
       function checkPendingAcceptExist($main_fee_id,$student_id,$received_amount,$balance_amt,$deposit_date,$dd_manual){
           $this->db->where(['main_fee_id'=>$main_fee_id,'student_id'=>$student_id,'received_amount'=>$received_amount,'balance_amt'=>$balance_amt,'deposit_date'=>$deposit_date,"deposit_date_manual"=>$dd_manual]);
           return $this->db->get('pending_fee_collection');
       }
       function getPendingAcceptVal($main_fee_id,$student_id){
           $this->db->where(['main_fee_id'=>$main_fee_id,'student_id'=>$student_id]);
           return $this->db->get('pending_fee_collection');
       }
       function getPendingTablevalue($fee_id,$std_id){
           $pending_table_data = $this->db->get_where('pending_fee_collection',['main_fee_id'=>$fee_id,'student_id'=>$std_id]);
           if($pending_table_data->num_rows()>0){
               foreach($pending_table_data->result() as $val){
                   $sum[] = $val->received_amount;
               }
               return array_sum($sum);
           }else{
               return 0;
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
       function fetchStudentDataRawWise($id){
           return $this->db->get_where('admission',['id'=>$id,'status'=>1]);
       }
       public function get($order_by)
       {
          $query = $this->account_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->account_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->account_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->account_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->account_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->account_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->account_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->account_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max_default($table)
        {
            $this->db->select_max('id');
            return $this->db->get($table)->row()->id;
        }
        public function get_max()
        {
            $max_id = $this->account_mdl->get_max();
            return $max_id;
        }
        public function num_all()
        {
            $count = $this->account_mdl->count_all();
            return $count;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->account_mdl->_custom_query($mysql_query);
            return $query;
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
	}












