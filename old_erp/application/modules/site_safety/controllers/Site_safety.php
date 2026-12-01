<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Site_safety extends MX_Controller 
	{
		function __construct()
		{
			parent::__construct();
		}
        
      public function _it_is_admin()
      {
          $is_admin = TRUE;
          
          if($is_admin != TRUE)
          {
              return redirect('site_safety/restricted');
          }
      }
        public function restricted()
        {
            echo "Not Allowed in this area";
        }
	}