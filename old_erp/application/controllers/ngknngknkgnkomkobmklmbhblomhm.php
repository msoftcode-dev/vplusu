<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Batch extends CI_Controller {

    
    function __construct()
		{
			parent::__construct();
            $this->load->model('files');
            if(! $this->session->userdata('id'))
             return redirect('dashboard');
		}
    
       public function index()
       {
            $data['heading'] = "Add Bulk Album Image";
            $data['save_btn'] = "Save";
             $data['breadcrumb'] = array('Home' => 'end_user','Image Gallery'=>'gallery/manage','Add Bulk Image'=>'');
             $data['flash'] = $this->session->flashdata('item');
             $data['album_name'] = $this->get_albm_title_dropdown();
             $this->load->view('multiUpload',$data);
       }
     function get_albm_title_dropdown()
            {
                $this->db->from('img_albm');
                $this->db->order_by('id');
                $results = $this->db->get();
                $return = $results->result();
                return $return;
            }
        public function batchUpload()
            {
            $data = array();
		   if($this->input->post('fileSubmit') && count($_FILES['userFiles']['name']) >0){
			$number_of_files = count($_FILES['userFiles']['name']);
            $files = $_FILES;
            
            for($i=0; $i < $number_of_files; $i++)
            {
                $_FILES['userFiles']['name'] = $files['userFiles']['name'][$i];
                $_FILES['userFiles']['type'] = $files['userFiles']['type'][$i];
                $_FILES['userFiles']['tmp_name'] = $files['userFiles']['tmp_name'][$i];
                $_FILES['userFiles']['error'] = $files['userFiles']['error'][$i];
                $_FILES['userFiles']['size'] = $files['userFiles']['size'][$i];
                 $abs = $_SERVER['DOCUMENT_ROOT'] . '/images/';
                $config['upload_path'] = $abs;
                $config['allowed_types'] = 'gif|jpg|png|pdf';
                $config['max_size'] = '0';
                $config['max_width'] = '0';
                $config['max_height'] = '0';
                $config['overwrite'] = TRUE;
                $config['remove_spaces'] = TRUE;
//                $this->upload->initialize($config);
                $this->load->library('upload');
                $this->upload->initialize($config);
                if(! $this->upload->do_upload('userFiles'))
                {
                    $error = array('error'=> $this->upload->display_errors());
                    
                }
                else
                {
                    $upload_data = $this->upload->data();
                    $input_data =$this->input->post();
                    $fileData[$i]['img'] = $upload_data['file_name'];
                    $fileData[$i]['title'] = $input_data['title'];
                    $fileData[$i]['pr_title'] = $input_data['pr_title'];
                    
                    
                }
            }
               if($fileData)
               {
                   $this->files->insertFiles($fileData);
                    $flash_msg = "* Gallery Images Added successfully *";
                    $value = "<div class='alert alert-dismissible alert-success' role='alert'>
                    <button type='button' class='close' data-dismiss='alert'>&times;</button>
                    ".$flash_msg."</div>";
                     $this->session->set_flashdata('item',$value);
                      $data['heading'] = "Add Bulk Album Image";
                    $data['save_btn'] = "Save";
                     $data['breadcrumb'] = array('Home' => 'end_user','Image Gallery'=>'gallery/manage','Add Bulk Image'=>'');
                     $data['flash'] = $this->session->flashdata('item');
                     $data['album_name'] = $this->get_albm_title_dropdown();
                     $this->load->view('multiUpload',$data);
                   
               }
           }
            
        }
}