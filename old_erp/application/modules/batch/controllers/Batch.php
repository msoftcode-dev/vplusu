<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Batch extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('batch_mdl');
            $this->load->module("group");
            $this->load->module("check");
             if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
        }

        public function delete_row($id)
        {
            $user_permission = $this->group->permissions();
            if(!in_array('academic', $user_permission))
             return redirect('dashboard','refresh');
            if(!is_numeric($id)){
                return redirect('dashboard','refresh');
            }else{
                
                $this->db->where(['id'=>$id]);
                $this->db->delete("batch_name");
                $flash_msg = "*Batch Details Deleted successfully *";
                $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                return redirect('batch/manage','refresh');
            }
            
        }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('academic', $user_permission))
            return redirect('dashboard','refresh');
            $data['table_data'] = $this->get('id','DESC');
            $data['breadcrumb'] = array('Home' => 'erp','Manage Batch'=>'','Add New Batch'=>'batch/create');
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "batch";
            $data['heading'] = "Batch List";
            $data['view_area'] = "views";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        //ajax method applicable here
        public function addBatch(){
            $user_permission = $this->group->permissions();
            if(!in_array('academic', $user_permission))
            return redirect('dashboard','refresh');
            if(isset($_POST['batch_name'])){
                $data = $this->input->post();
                if($this->db->insert('batch_name',$data)){
                    echo "Success";
                }else{
                    echo "failed";
                }
            }
        }
        //ajax method applicable here
        function create()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('academic', $user_permission))
            return redirect('dashboard','refresh');
            $id = $this->uri->segment(3);
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post();
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->_update($id,$data);
                        $flash_msg = "*Batch details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("batch/manage",'refresh');
                    }
                    else
                    {
                        // Insert entry
                        $this->_insert($data);
                        $id = $this->get_max();
                        $flash_msg = "* Batch Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("batch/manage","refresh");
                        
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
                $data['heading'] = "Add Batch";
                $data['save_btn'] = "Add New";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Batch'=>'batch/manage','Add New Batch'=>'');
                
            }else
            {
                $batch_name = $this->get_where($id)->row()->batch_name;
                $data['heading'] = "Edit Batch";
                $data['save_btn'] = "Update Now";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Batch'=>'batch/manage','Add New Batch'=>'batch/create', $batch_name =>'');            
            }
            $data['id'] = $id;
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "batch";
            $data['view_area'] = "add";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        
         public function fetch_data_post()
            {
                $data['batch_name'] = $this->input->post('batch_name',TRUE);
                $data['status'] = $this->input->post('status',TRUE);
                return $data;
            }
        public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $fetch)
            {
                $data['id'] = $fetch->id;
                $data['batch_name'] = $fetch->batch_name;
                $data['status'] = $fetch->status;
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
       public function get($order_by)
       {
           $query = $this->batch_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->batch_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->batch_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->batch_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->batch_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->batch_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->batch_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->batch_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->batch_mdl->get_max();
            return $max_id;
        }
        public function details_get_max()
        {
            $max_id = $this->batch_mdl->details_get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->batch_mdl->_custom_query($mysql_query);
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












