<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Erp_mdl extends CI_Model
	{
		function __construct()
		{
			parent::__construct();
		}
        
        public function _custom_query($mysql_query)
        {
            $query = $this->db->query($mysql_query);
            return $query;
        }
        
    }