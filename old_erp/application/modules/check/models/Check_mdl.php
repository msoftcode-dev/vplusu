<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Check_mdl extends CI_Model
	{
		function __construct()
		{
			parent::__construct();
		}
        public function CheckIn($mobile,$password)
        {
        $entry = $this->db
                      ->where(['mobile_no'=>$mobile,
                         'password'=>md5($password),'status'=>1])
                   ->get('erp_admin');
            if($entry->num_rows())
            {
                return $entry->row()->id;
            }else
            {
                return FALSE;
            }
        }
	}

















