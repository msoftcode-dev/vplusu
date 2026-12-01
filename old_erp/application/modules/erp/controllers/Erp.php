<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Erp extends MY_Controller 
	{
		function __construct()
		{
			parent::__construct();
                  $this->load->model('erp_mdl');
                  $this->load->module("group");
                  if(!$this->session->userdata('id'))
                  return redirect('dashboard');
		}
   
      public function index()
      {
            $data['user_permission'] = $this->group->permissions();
            $data['breadcrumb'] = array('Home' => 'erp','Dashboard'=>'');
            $data['heading'] = "Dashboard";
            $data['view_module'] = "erp";
            $data['view_area'] = "dashboard";
            $this->load->module('dashboard');
            $this->dashboard->dashboard($data);
         
      }
	}













