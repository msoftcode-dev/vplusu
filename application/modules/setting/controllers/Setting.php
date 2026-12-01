<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Setting extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
            $this->load->model('setting_mdl');
            $this->load->module("group");
            $this->load->module('timedate');
             if(! $this->session->userdata('id'))
             return redirect('dashboard','refresh');
        }
        public function manage()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('settings', $user_permission))
            return redirect('dashboard','refresh');
            $data = $this->fetch_data_db(1);
            $data['breadcrumb'] = array('Home' => 'erp','Manage Settings'=>'');
            $data['flash'] = $this->session->flashdata('item');            
            $data['heading'] = " Basic Settings";
            $data['view_module'] = "setting";
            $data['view_area'] = "page";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function updateMainSetting(){
            if(isset($_POST['main_logo'])){
                $post = $this->input->post();
                $this->db->where('id',1);
                $sql = $this->db->update('settings',$post);
                $data['token'] = $this->security->get_csrf_hash();
                if($sql==TRUE){
                    $data['msg'] = "Saved";
                }else{
                    $data['msg'] = "Error, not Saved";
                }
                echo json_encode($data);
            }
        }
        public function updatePrintSetting(){
            if(isset($_POST['print_logo'])){
                $data = $this->input->post();
                $this->db->where('id',1);
                $sql = $this->db->update('settings',$data);
                if($sql==TRUE){
                    echo "Saved";
                }else{
                    echo "Error, not Saved";
                }
            }
        }
         public function fetch_data_db($id)
        {
            $query = $this->get_where($id);
            foreach($query->result() as $details)
            {
                $data['id'] = $details->id;
                $data['main_logo'] = $details->main_logo;
                $data['main_title'] = $details->main_title;
                $data['main_sub_title'] = $details->main_sub_title;
                $data['font_full'] = $details->font_full;
                $data['font_title'] = $details->font_title;
                $data['side_nav_color'] = $details->side_nav_color;
                $data['side_nav_bg'] = $details->side_nav_bg;
                $data['print_logo'] = $details->print_logo;
                $data['print_title'] = $details->print_title;
                $data['print_sub_title'] = $details->print_sub_title;
                $data['print_subject'] = $details->print_subject;
                $data['print_text'] = $details->print_text;
                $data['print_logo_width'] = $details->print_logo_width; 
                $data['gst_no'] = $details->gst_no; 
                $data['sms_notification'] = $details->sms_notification; 
                $data['context_menu'] = $details->context_menu; 
            }
            if(!isset($data))
            {
                $data = "";
            }
            return $data;
        }
        public function queries()
        {
            $user_permission = $this->group->permissions();
            if(!in_array('query', $user_permission))
            return redirect('dashboard','refresh');
            $data['breadcrumb'] = array('Home' => 'erp','Manage Settings'=>'setting/manage','Customer Queries'=>'');
            $data['flash'] = $this->session->flashdata('item');
                                  $this->db->order_by('id','DESC');
            $data['table_data'] = $this->db->get('mail_query');
            $data['heading'] = " Customer Queries";
            $data['view_module'] = "setting";
            $data['view_area'] = "query";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function about(){
            $id = 1;
            $data['id'] = $id;
            $user_permission = $this->group->permissions();
            if(!in_array('settings', $user_permission))
            return redirect('dashboard','refresh');
            //update code
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                 $data['title'] = $this->input->post('title');
                 $data['status'] = $this->input->post('status');
                 $data['text'] = $this->input->post('text');
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->db->where('id',$id);
                        $this->db->update('about',$data);
                        $flash_msg = "*About us details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("setting/about/{$id}",'refresh');
                    }
            }
            //update code
            $data['breadcrumb'] = array('Home' => 'erp','Manage Settings'=>'setting/manage','About Us'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['about'] = $this->db->get_where('about',['id'=>$id])->row();
            $data['save_btn'] = "Update";
            $data['heading'] = " About Us";
            $data['view_module'] = "setting";
            $data['view_area'] = "about";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function googleAnalytics(){
            $id = 1;
            $data['id'] = $id;
            $user_permission = $this->group->permissions();
            if(!in_array('settings', $user_permission))
            return redirect('dashboard','refresh');
            //update code
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                 $data['code'] = $this->input->post('code');
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->db->where('id',$id);
                        $this->db->update('analytics',$data);
                        $flash_msg = "*Google Analytics details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("setting/googleAnalytics/{$id}",'refresh');
                    }
            }
            //update code
            $data['breadcrumb'] = array('Home' => 'erp','Manage Settings'=>'setting/manage','Google Analytics Code'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['code'] = $this->db->get_where('analytics',['id'=>$id])->row();
            $data['save_btn'] = "Update";
            $data['heading'] = " Google Analytics";
            $data['view_module'] = "setting";
            $data['view_area'] = "code";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        } 
        public function meta_desc(){
            $id = 1;
            $data['id'] = $id;
            $user_permission = $this->group->permissions();
            if(!in_array('settings', $user_permission))
            return redirect('dashboard','refresh');
            //update code
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                 $data['description'] = $this->input->post('description');
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->db->where('id',$id);
                        $this->db->update('meta_description',$data);
                        $flash_msg = "*meta description details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("setting/meta_desc/{$id}",'refresh');
                    }
            }
            //update code
            $data['breadcrumb'] = array('Home' => 'erp','Manage Settings'=>'setting/manage','Meta Tag Description'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['meta'] = $this->db->get_where('meta_description',['id'=>$id])->row();
            $data['save_btn'] = "Update";
            $data['heading'] = " Meta Description";
            $data['view_module'] = "setting";
            $data['view_area'] = "meta";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
        public function meta_keywords(){
            $id = 1;
            $data['id'] = $id;
            $user_permission = $this->group->permissions();
            if(!in_array('settings', $user_permission))
            return redirect('dashboard','refresh');
            //update code
            $submit = $this->input->post('submit',TRUE);
            if($submit == "Submit"){
                 $data['keyword'] = $this->input->post('keyword');
                    if(is_numeric($id))
                    {
                        // Update entry
                        $this->db->where('id',$id);
                        $this->db->update('keywords',$data);
                        $flash_msg = "*meta tag keywords details were update successfully *";
                        $value = "<div class='alert alert-dismissible alert-warning' role='alert'>
                         <button type='button' class='close' data-dismiss='alert'>&times;</button>
                        ".$flash_msg."</div>";
                        $this->session->set_flashdata('item',$value);
                        redirect("setting/meta_keywords/{$id}",'refresh');
                    }
            }
            //update code
            $data['breadcrumb'] = array('Home' => 'erp','Manage Settings'=>'setting/manage','Meta Tag keywords'=>'');
            $data['flash'] = $this->session->flashdata('item');
            $data['key'] = $this->db->get_where('keywords',['id'=>$id])->row();
            $data['save_btn'] = "Update";
            $data['heading'] = " Meta Tag keywords";
            $data['view_module'] = "setting";
            $data['view_area'] = "keywords";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
        }
       public function get($order_by)
       {
           $query = $this->setting_mdl->get($order_by); 
           return $query;
       }
       
        public function get_with_limit($limit,$offset,$order_by)
        {
            $query = $this->setting_mdl->get_with_limit($limit,$offset,$order_by);
            return $query;
        }
        
        public function get_where($id)
        {
            $query = $this->setting_mdl->get_where($id);
            return $query;
        }
        
        public function get_where_custom($col,$value)
        {
            $query = $this->setting_mdl->get_where_custom($col,$value);
            return $query;
        }
        public function _insert($data)
        {
            $query = $this->setting_mdl->_insert($data);
        }
        public function _update($id,$data)
        {
            $query = $this->setting_mdl->_update($id,$data);;
        }
        public function delete($id)
        {
            $query = $this->setting_mdl->delete($id);
        }
        public function count_where($column, $value)
        {
            $count = $this->setting_mdl->count_where($column, $value);
            return $count;
        }
        public function get_max()
        {
            $max_id = $this->setting_mdl->get_max();
            return $max_id;
        }
        public function details_get_max()
        {
            $max_id = $this->setting_mdl->details_get_max();
            return $max_id;
        }
        public function _custom_query($mysql_query)
        {
            $query = $this->setting_mdl->_custom_query($mysql_query);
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












