<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Group extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('group_mdl');
            if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
           
		}
        public function delete_row($id)
        {
            $user_permission = $this->permissions();
            if(!in_array('group', $user_permission))
             return redirect('dashboard','refresh');
            if(!is_numeric($id)){
                return redirect('dashboard','refresh');
            }elseif($id<10)
            {
                 return redirect('group/manage','refresh');
            }
                $this->delete($id);
                $flash_msg = "* Group Deleted successfully *";
                $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                <button type='button' class='close' data-dismiss='alert'>&times;</button>
                ".$flash_msg."</div>";
                $this->session->set_flashdata('item',$value);
                return redirect('group/manage','refresh');
            
        }
        public function manage()
       {
            $user_permission = $this->permissions();
            if(!in_array('group', $user_permission))
             return redirect('dashboard','refresh');
            $this->load->module('site_safety');
            $this->site_safety->_it_is_admin();
            $data['breadcrumb'] = array('Home' => 'erp','Manage Group'=>'','Add New Group'=>'group/create');
            $data['flash'] = $this->session->flashdata('item');
            $data['group'] = $this->get('id');
            $data['heading'] = "Group List";
            $data['view_module'] = "group";
            $data['view_area'] = "groups";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
            
       }
        function create()
        {
            $user_permission = $this->permissions();
            if(!in_array('group', $user_permission))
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
                        $this->_update($id,$data);
                        $flash_msg = "* Group details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("group/create/{$id}",'refresh');
                    }
                    else
                    {
                        // Insert Product
                        // Update Product
                        $this->_insert($data);
                        $id = $this->get_max();
                        $flash_msg = "* Group Added successfully *";
                        $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("group/create/{$id}","refresh");
                        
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
                $data['heading'] = "Add Group";
                $data['save_btn'] = "Add";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Group'=>'group/manage','Add Group'=>'');
                
            }else
            {
                $data['heading'] = "Edit Group";
                $data['save_btn'] = "Update";
                $data['breadcrumb'] = array('Home' => 'erp','Manage Group'=>'group/manage','Update Group'=>'');
                
            }
            $data['id'] = $id;
            $data['flash'] = $this->session->flashdata('item');
            $data['view_module'] = "group";
            $data['view_area'] = "make_group";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function fetch_data_post()
        {
            $data['group_n'] = $this->input->post('group_n',TRUE);
            $data['status'] = $this->input->post('status',TRUE);
            $data['permission'] = serialize($this->input->post('permission'));
            return $data;
        }
        public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $group)
            {
                $data['id'] = $group->id;
                $data['group_n'] = $group->group_n;
                $data['status'] = $group->status;
                $data['permission'] = unserialize($group->permission);
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
        public function permissions()
        {
            $id = $this->session->userdata('id');
            $this->load->module("profile");
            $g_id = $this->profile->get_where($id);
            $group_id = $g_id->row()->group_id;
            $permission = $this->get_where($group_id)->row();
            $auth = unserialize($permission->permission);
            return $auth;
        }
       public function get($order_by)
       {
          $query = $this->group_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->group_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->group_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->group_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->group_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->group_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->group_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->group_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->group_mdl->get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->group_mdl->_custom_query($mysql_query);
            return $query;
        }
	}












