<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Smssend
{
    private $api_url;
 	private $apikey;
 	private $senderid;

	function __construct()
	{
        $this->api_url = 'http://instantalerts.co/api/';
		$this->apikey = '561l447wb7gk4r8qn21rdgec8d20699g3g2';
		// 		$this->apikey = '8392qkk8k50p3080xkkg748477cwb5dbvxn';
		$this->senderid = 'VPLUSU';
	}
	
	function send_sms($to, $message, $type="xml")
	{
		$message = urlencode($message);
		$params = "web/send/?apikey=$this->apikey&sender=$this->senderid&to=$to&message=$message";
		$this->execute($params);
	}
	
	function execute($params)
	{
		$eurl = $this->api_url.$params;	
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_POST, 0);
                curl_setopt($ch, CURLOPT_URL, $eurl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $output = curl_exec($ch);
                curl_close($ch);
//		$output = file_get_contents($eurl);
        return $output;		
	}    
}
// class CI_Smssend
// {
//     private $api_url;
//  	private $apikey;
//  	private $senderid;

// 	function __construct()
// 	{
//         $this->api_url = 'http://enterprise.smsgatewaycenter.com/SMSApi/rest/';
// 		$this->senderid = 'VPLUSU';
//         $this->userid = "VPLUSU";
//         $this->password = "Ram@1234";
// 	}
	
// 	function send_sms($to, $message, $type="xml")
// 	{
// 		$message = urlencode($message);
// 		$params = "send?userId=$this->userid&password=$this->password&senderId=$this->senderid&sendMethod=simpleMsg&msgType=TEXT&msg=$message&mobile=$to&duplicateCheck=true&format=json";
// 		$this->execute($params);
// 	}
	
// 	function execute($params)
// 	{
// 		$eurl = $this->api_url.$params;	
//                 $ch = curl_init();
//                 curl_setopt($ch, CURLOPT_POST, 0);
//                 curl_setopt($ch, CURLOPT_URL, $eurl);
//                 curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//                 $output = curl_exec($ch);
//                 curl_close($ch);
// //		$output = file_get_contents($eurl);
//         return $output;		
// 	}    
// }
//class CI_Smssend
//{
// 	private $api_url;
// 	private $apikey;
// 	private $senderid;
//
//	function __construct()
//	{
//		$this->api_url = 'http://instantalerts.co/api/';
//		$this->apikey = '1149628e80f423wrr260e5ts505iv86o34';
//		$this->senderid = 'VPLUSU';
//	}
//	
//	function send_sms($to, $message, $type="xml")
//	{
//		$message = urlencode($message);
//		$params = "web/send/?apikey=$this->apikey&sender=$this->senderid&to=$to&message=$message";
//		$this->execute($params);
//	}
//	
//	function execute($params)
//	{
//		$eurl = $this->api_url.$params;	
//                $ch = curl_init();
//                curl_setopt($ch, CURLOPT_POST, 0);
//                curl_setopt($ch, CURLOPT_URL, $eurl);
//                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//                $output = curl_exec($ch);
//                curl_close($ch);
//		//$output = file_get_contents($eurl);
//        return $output;		
//	}    
//}