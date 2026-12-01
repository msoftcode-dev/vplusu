<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Files extends CI_Model
	{
		function __construct()
		{
			parent::__construct();
		}
        public function insertFiles($data = array()){
		$insert = $this->db->insert_batch('img_gall',$data);
		return $insert;
	   }
    }