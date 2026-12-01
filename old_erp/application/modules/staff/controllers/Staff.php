<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Staff extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('staff_mdl');
            $this->load->module("group");
            $this->load->module("check");
            $this->load->module('timedate');
            $this->load->library('smssend');
             if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
        }

        public function delete_row($id)
        {
            $user_permission = $this->group->permissions();
            if(!in_array('teacher', $user_permission))
             return redirect('dashboard','refresh');
            if(!is_numeric($id)){
                return redirect('dashboard','refresh');
            }else{
                
                $this->db->where(['id'=>$id]);
                $this->db->delete("erp_staff");
                $flash_msg = "*Staff Details Deleted successfully *";
                $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                return redirect('staff/manage','refresh');
            }
            
        }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('teacher', $user_permission))
            return redirect('dashboard','refresh');
            $data['table_data'] = $this->get('id','DESC');
            $data['breadcrumb'] = array('Home' => 'erp','Manage Teacher'=>'','Add New Teacher'=>'staff/create');
             $data['flash'] = $this->session->flashdata('item');
            $data['heading'] = "Teachers List";
            $data['view_module'] = "staff";
            $data['view_area'] = "views";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
        function create()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('teacher', $user_permission))
            return redirect('dashboard','refresh');
            $id = $this->uri->segment(3);
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post();
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->_update($id,$data);
                        $flash_msg = "*Staff details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("staff/create/{$id}",'refresh');
                    }
                    else
                    {
                        // Insert entry
                        // Update entry
                        date_default_timezone_set('Asia/Kolkata');
                        $data['create_date'] = time();
                        $data['user_id'] = $this->session->userdata('id');
                        $this->_insert($data);
                        $id = $this->get_max();
                        $flash_msg = "* Staff Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("staff/create/{$id}","refresh");
                        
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
                $data['heading'] = "Add Teacher";
                $data['save_btn'] = "Add New";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Teacher List'=>'staff/manage','Add New Teacher'=>'');
                
            }else
            {
                $staff_name = $this->get_where($id)->row()->staff_name;
                $data['heading'] = "Edit Teacher";
                $data['save_btn'] = "Update Now";
                $data['breadcrumb'] = array('Home' => 'erp','Teacher List'=>'staff/manage','Add New Teacher'=>'staff/create', $staff_name =>'');            
            }
            $data['id'] = $id;
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "staff";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
         public function fetch_data_post()
            {
                $data['staff_name'] = $this->input->post('staff_name',TRUE);
                $data['designation'] = $this->input->post('designation',TRUE);
                $data['subjects'] = serialize($this->input->post('subjects',TRUE));
                $data['qualification'] = $this->input->post('qualification',TRUE);
                $data['periods'] = serialize($this->input->post('periods',TRUE));
                $data['status'] = $this->input->post('status',TRUE);
                $data['batch_names'] = serialize($this->input->post('batch_names',TRUE));
                $data['classes'] = serialize($this->input->post('classes',TRUE));
                return $data;
            }
        public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $fetch)
            {
                $data['id'] = $fetch->id;
                $data['staff_name'] = $fetch->staff_name;
                $data['designation'] = $fetch->designation;
                $data['subjects'] = unserialize($fetch->subjects);
                $data['qualification'] = $fetch->qualification;
                $data['periods'] = unserialize($fetch->periods);
                $data['status'] = $fetch->status;
                $data['batch_names'] = unserialize($fetch->batch_names);
                $data['classes'] = unserialize($fetch->classes);
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
        //periods or bells functions
        public function period(){
            $user_permission = $this->group->permissions();
            if(!in_array('teacher', $user_permission))
            return redirect('dashboard','refresh');
                                  $this->db->order_by('id','ASC');
            $data['table_data'] = $this->db->get('erp_bells');
            $data['heading'] = "Periods/Bells";
            $data['breadcrumb'] = array('Home' => 'erp','Manage Periods'=>'','Add Period'=>'staff/create_bell');
             $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "staff";
            $data['view_area'] = "bells";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
       }
        public function fetch_data_db_bell($id){
            $query = $this->db->get_where('erp_bells',['id'=>$id]);
            foreach($query->result() as $fetch)
            {
                $data['id'] = $fetch->id;
                $data['bell_name'] = $fetch->bell_name;
                $bell_timing = $fetch->bell_timing;
                $arr = explode(',',$bell_timing);
                $data['bell_timing_from'] = $arr[0];
                $data['bell_timing_to'] = $arr[1];
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
        public function fetch_data_post_bell(){
            $data['bell_timing_from'] = $this->input->post('bell_timing_from');
            $data['bell_timing_to'] = $this->input->post('bell_timing_to');
            $data['bell_name'] = $this->input->post('bell_name',TRUE);
            $data['bell_timing'] = $data['bell_timing_from'].",".$data['bell_timing_to'];
            
            return $data;
        }
        public function create_bell(){
            $user_permission = $this->group->permissions();
            if(!in_array('teacher', $user_permission))
            return redirect('dashboard','refresh');
            $id = $this->uri->segment(3);
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post_bell();
                    if(is_numeric($id))
                    {
                        // Update entry
                         unset($data['bell_timing_from']);
                        unset($data['bell_timing_to']);
                        $this->db->where('id',$id);
                        $this->db->update('erp_bells',$data);
                        $flash_msg = "*Period/Bell details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("staff/create_bell/{$id}",'refresh');
                    }
                    else
                    {
                        // Insert entry
                        unset($data['bell_timing_from']);
                        unset($data['bell_timing_to']);
                        $this->db->insert('erp_bells',$data);
                        $id = $this->staff_mdl->bell_get_max();
                        $flash_msg = "* Period/Bell Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("staff/create_bell/{$id}","refresh");
                        
                    }
            }
            
            if((is_numeric($id)) && ($submit !="Submit"))
            {
                $data = $this->fetch_data_db_bell($id);
            }else
            {
                $data = $this->fetch_data_post_bell();
                
            }
            if(!is_numeric($id)){
                $data['heading'] = "Add Period/Bell";
                $data['save_btn'] = "Add New";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Periods'=>'staff/period','Add Period'=>'');
                
            }else
            {
                $bell_name = $this->db->get_where('erp_bells',['id'=>$id])->row()->bell_name;
                $data['heading'] = "Edit Period/Bell";
                $data['save_btn'] = "Update Now";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Periods'=>'staff/period','Add Period'=>'staff/create_bell', $bell_name =>'');            
            }
            $data['id'] = $id;
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "staff";
            $data['view_area'] = "add_bells";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function getStaffViaAjax(){
            if(!empty($_POST['staff_id'])){
                $staff_id = $_POST['staff_id'];
                $data['staff'] = $this->db->get_where('erp_staff',['id'=>$staff_id])->row();
                $view['popup'] = $this->load->view('staffing',$data,TRUE);
                $view['token'] = $this->security->get_csrf_hash();
                echo json_encode($view);
            }
        }
       public function get($order_by)
       {
           $query = $this->staff_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->staff_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->staff_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->staff_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->staff_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->staff_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->staff_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->staff_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->staff_mdl->get_max();
            return $max_id;
        }
        public function details_get_max()
        {
            $max_id = $this->staff_mdl->details_get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->staff_mdl->_custom_query($mysql_query);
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
	}












