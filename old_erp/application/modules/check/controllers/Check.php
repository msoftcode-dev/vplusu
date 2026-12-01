<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Check extends MX_Controller 
	{
        private $verify_token = "My_Whatsapp_Verification_token_3086";
		function __construct()
		{
			parent::__construct();
            $this->load->model('check_mdl');
		}
       public function login()
        {
            $submit = $this->input->post('submit');
            $always_login = $this->input->post('always_login');
            if($submit=="Enter"){
            $mobile = $this->input->post('mobile_no',TRUE);
            $password = $this->input->post('password',TRUE); 
            $checkin = $this->check_mdl->CheckIn($mobile,$password);
                 
                if($checkin==TRUE)
                {
                    if(isset($always_login)){
                        set_cookie("username",$mobile,time()+60*60*24*100);  
                        set_cookie("password",$password,time()+60*60*24*100);
                   }else{
                        delete_cookie("username");  
                        delete_cookie("password");
                   }
                   $this->session->set_userdata('id',$checkin);
                   redirect('erp','refresh');  
                }
                else
                {
                $this->session->set_flashdata('login_failed','Mobile / Password are do not match, Please Try Again !.');
                $this->load->view('dashboard/login','refresh');
                }
            }
       }
       public function always_login()
        {
            $submit = $this->input->post('submit');
            $always_login = $this->input->post('always_login');
            if(isset($submit)){
            $view['token'] = $this->security->get_csrf_hash();
            $mobile = $this->input->post('mobile_no',TRUE);
            $password = $this->input->post('password',TRUE); 
            $checkin = $this->check_mdl->CheckIn($mobile,$password);
                if(isset($always_login)){
                    set_cookie("username",$mobile,time()+60*60*24*100);  
                    set_cookie("password",$password,time()+60*60*24*100);
               }else{
                    delete_cookie("username");  
                    delete_cookie("password");
               } 
                if($checkin==TRUE)
                { 
                   $this->session->set_userdata('id',$checkin);
                   $view['msg'] = "done";
                   echo json_encode($view); 
                }
                else
                {
                $this->session->set_flashdata('login_failed','Mobile / Password are do not match, Please Try Again !.');
                $this->load->view('dashboard/login','refresh');
                }
            }
       }
        public function logout()
        {
            $this->session->unset_userdata('id');
            delete_cookie("username");  
            delete_cookie("password");
            return redirect('dashboard');
        }
        public function SetPassword(){
            if(isset($_POST['mobile_no'])){
                $mobile = $_POST['mobile_no'];
                $mobile = trim($mobile,"");
                $check = $this->db->get_where('erp_admin',['mobile_no'=>$mobile]);
                if($check->num_rows()>0){
                    $data['mobile_no'] = $mobile;
                    $data['otp'] = rand(100000, 999999);
                    $otp = $data['otp'];
                    $checkForUpadteOtp = $this->db->get_where('reset_password',['mobile_no'=>$mobile]);
                    if($checkForUpadteOtp->num_rows()>0){
                        $this->db->where('mobile_no',$mobile);
                        $update = $this->db->update('reset_password',$data);
                        if($update==TRUE){
                            $this->load->library('smssend');
                            $msg = "Hi ! This is your OTP(".$otp.") For Reset Your Password, this OTP valid Only 24hrs. ";
                            $this->smssend->send_sms($mobile,$msg);
                            echo "Otp Sent your Registered Mobile No";
                        }
                    }else{
                      $insert = $this->db->insert('reset_password',$data);
                    if($insert==TRUE){
                        $this->load->library('smssend');
                        $msg = "Hi ! This is Your OTP(".$otp.") For Reset Your Password, This OTP valid Only 24hrs. ";
                        $this->smssend->send_sms($mobile,$msg);
                        echo "Otp Sent your Registered Mobile No";
                    }  
                    }
                    
                }else{
                    echo "Mobile No Not Registered";
                }
            }
        }
        public function VerifyOtpNow(){
            if(!empty($_POST['otp']) && !empty($_POST['mobile_no'])){
                $mobile = $_POST['mobile_no'];
                $otp = $_POST['otp'];
                $verification = $this->db->get_where('reset_password',['otp'=>$otp, 'mobile_no'=>$mobile]);
                if($verification->num_rows()>0){
                    $this->db->where(['mobile_no'=>$mobile, 'otp'=>$otp]);
                    $delete = $this->db->delete('reset_password');
                    if($delete==TRUE){
                        echo "OTP Matched, Create A New Password";
                    }
                }else{
                    echo "OTP not Matched, Enter Valid OTP";
                }
            }
        }
        public function CahngePassword(){
            if(!empty($_POST['password']) && !empty($_POST['mobile_no'])){
                $mobile = $_POST['mobile_no'];
                $data['password'] = md5($_POST['password']);
                $this->db->where('mobile_no',$mobile);
                $updates = $this->db->update('erp_admin',$data);
                if($updates==TRUE){
                    echo "Password has successfully changed";
                }else{
                    echo "Server Error, Please contact admin";
                }
            }
        }
        //webhooks for whatsapp
        // function webhooks(){
        //     echo "Hooks";
        // }
        public function whatsapp() {
            // Verify webhook setup (GET request)
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $this->verifyWebhook();
            }
    
            // Process webhook event (POST request)
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->handleWebhook();
            }
        }
    
        // Function to verify webhook
        private function verifyWebhook() {
            $challenge = $this->input->get('hub_challenge');
            $token = $this->input->get('hub_verify_token');
    
            if ($token === $this->verify_token) {
                echo $challenge;
            } else {
                echo "Invalid verification token.";
            }
        }
    
        // Function to handle incoming webhook events
        private function handleWebhook() {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
    
            // Log webhook data (Optional for debugging)
            file_put_contents('whatsapp_webhook_log.txt', json_encode($data, JSON_PRETTY_PRINT) . "\n", FILE_APPEND);
    
            if (isset($data['entry'][0]['changes'][0]['value'])) {
                $value = $data['entry'][0]['changes'][0]['value'];
    
                // Handle Incoming Messages
                if (isset($value['messages'])) {
                    foreach ($value['messages'] as $message) {
                        $sender_id = $message['from'];
                        $text = $message['text']['body'] ?? 'No text';
                        log_message('info', "Received Message from $sender_id: $text");
                    }
                }
    
                // Handle Message Status Updates
                if (isset($value['statuses'])) {
                    foreach ($value['statuses'] as $status) {
                        $message_id = $status['id'];
                        $status_value = $status['status'];
                        log_message('info', "Message ID $message_id changed status to: $status_value");
                    }
                }
            }
    
            // Respond to WhatsApp API
            http_response_code(200);
        }
        
	}












