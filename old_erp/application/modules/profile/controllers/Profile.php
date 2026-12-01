<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Profile extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('profile_mdl');
            $this->load->module("group");
             if(! $this->session->userdata('id'))
             return redirect('dashboard');
		}
        public function changePass(){
            $id = $_POST['id'];
            $data['password'] = md5($_POST['password']);
            $this->_update($id,$data);
            $view['token'] = $this->security->get_csrf_hash();
            $view['msg'] = "<p class='text-success'>Password Cahnged !</p>";
            echo json_encode($view);
            
        }
       public function getProfile()
       {
           $this->load->module('site_safety');
           $this->site_safety->_it_is_admin();
           $data['admin'] = $this->profile_mdl->getPro();
           $this->load->view('profile',$data);
       }
       public function delete_row($id)
        {
            $user_permission = $this->group->permissions();
            if(!in_array('users', $user_permission))
             return redirect('dashboard','refresh');
            if(!is_numeric($id)){
                return redirect('dashboard','refresh');
            }elseif($id<4)
            {
                 return redirect('profile/manage','refresh');
            }
                $this->delete($id);
                $flash_msg = "* User Deleted successfully *";
                $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                return redirect('profile/manage','refresh');
            
        }
       public function manage()
       {
           $user_permission = $this->group->permissions();
            if(!in_array('users', $user_permission))
            return redirect('dashboard','refresh');
           $this->load->module('site_safety');
           $this->site_safety->_it_is_admin();
           $data['breadcrumb'] = array('Home' => 'erp','Manage Users'=>'','Add New User'=>'profile/create');
           $data['user'] = $this->profile_mdl->getUsersDetails();
           $data['flash'] = $this->session->flashdata('item');
            $data['heading'] = "User List";
            $data['view_module'] = "profile";
            $data['view_area'] = "users";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
       }
       public function updateProfile()
       {
            $this->load->module('site_safety');
            $this->site_safety->_it_is_admin();
            $data['id'] = $this->session->userdata('id');
            $data['flash'] = $this->session->flashdata('item');
            $data['admin'] = $this->profile_mdl->getPro();
            $data['breadcrumb'] = array('Home' => 'erp','Update Profile'=>'');
            $data['view_module'] = "profile";
            $data['view_area'] = "setprofile";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
       }
        
        public function update($id)
        {
            
                $data['first_name'] = $this->input->post('first_name',TRUE);
                $data['last_name'] = $this->input->post('last_name',TRUE);
                $data['email'] = $this->input->post('email',TRUE);
                $data['mobile_no'] = $this->input->post('mobile_no',TRUE);
                
                $run = $this->profile_mdl->updateRun($id,$data);
                if($run==TRUE)
                {
                $flash_msg = "* User details update successfully *";
                $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                return redirect('profile/updateProfile','refresh');
                }
            
        }
         function create()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('users', $user_permission))
            return redirect('dashboard','refresh');
            $this->load->module('site_safety');
            $this->site_safety->_it_is_admin();
            $id = $this->uri->segment(3);
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                    $data = $this->fetch_data_post();
                    if(is_numeric($id))
                    {
                        // Update Product
                        unset($data['password']);
                        $this->_update($id,$data);
                        $flash_msg = "* User details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("profile/create/{$id}",'refresh');
                    }
                    else
                    {
                        // Insert Product
                        // Update Product
                        $data['date_create'] = time();
                        $this->_insert($data);
                        $id = $this->get_max();
                        $flash_msg = "* User Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("profile/create/{$id}","refresh");
                        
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
                $data['heading'] = "Add User";
                $data['save_btn'] = "Add";
                $data['search_tag'] = "";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Users'=>'profile/manage','Add User'=>'');
                
            }else
            {
                $data['heading'] = "Edit User";
                $data['save_btn'] = "Update";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Users'=>'profile/manage','Update User'=>'');
                
            }
            if(is_numeric($id) and $id == 2)
            return redirect('profile/manage','refresh');
            $data['id'] = $id;
            $data['flash'] = $this->session->flashdata('item');
            $data['groups'] = $this->get_group_dropdown();
            $data['linked_ids'] =$this->get_adminTableData();
            $data['view_module'] = "profile";
            $data['view_area'] = "add_user";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
            function get_adminTableData()
            {
                
                $result = $this->db->get_where('erp_admin',['status'=>1]);
                $return = array();
                if($result->num_rows() > 0){
                    foreach($result->result_array() as $row){
                        $return[] = $row['linked_teacher_id'];
                    }
                }
                return $return;
            }
            function get_group_dropdown()
            {
            $user_permission = $this->group->permissions();
            if(in_array('audit', $user_permission)){
                $this->db->order_by('id');
                $result = $this->db->get('erp_group_name');
            }else{
                $this->db->order_by('id');
                $result = $this->db->get_where('erp_group_name',['id !='=>1]);
            }
                
                $return = array();
                if($result->num_rows() > 0){
                        $return[''] = 'Please Select Group For this User';
                    foreach($result->result_array() as $row){
                        $return[$row['id']] = ucfirst($row['group_n']);
                    }
                }
                return $return;
            }

         public function fetch_data_post()
        {
            $data['first_name'] = $this->input->post('first_name',TRUE);
            $data['last_name'] = $this->input->post('last_name',TRUE);
            $data['mobile_no'] = $this->input->post('mobile_no',TRUE);
            $data['password'] = md5($this->input->post('password',TRUE));
            $data['img'] = $this->input->post('img',TRUE);
            $data['email'] = $this->input->post('email',TRUE);
            $data['designation'] = $this->input->post('designation',TRUE);
            $data['group_id'] = $this->input->post('group_id',TRUE);
            $data['linked_teacher_id'] = $this->input->post('linked_teacher_id');
            $data['status'] = $this->input->post('status',TRUE);
            return $data;
        }
        public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $users)
            {
                $data['id'] = $users->id;
                $data['first_name'] = $users->first_name;
                $data['last_name'] = $users->last_name;
                $data['mobile_no'] = $users->mobile_no;
                $data['password'] = $users->password;
                $data['img'] = $users->img;
                $data['email'] = $users->email;
                $data['group_id'] = $users->group_id;
                $data['status'] = $users->status;
                $data['designation'] = $users->designation;
                $data['linked_teacher_id'] = $users->linked_teacher_id;
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
       public function get($order_by)
       {
          $query = $this->profile_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->profile_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->profile_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->profile_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->profile_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->profile_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->profile_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->profile_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->profile_mdl->get_max();
            return $max_id;
        }
        public function num_all()
        {
            $count = $this->profile_mdl->count_all();
            return $count;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->profile_mdl->_custom_query($mysql_query);
            return $query;
        }
	}












