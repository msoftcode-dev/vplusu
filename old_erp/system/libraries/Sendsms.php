<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class CI_Sendsms
{
    private $api_url;
 	private $apikey;
 	private $senderid;

	function __construct()
	{
        $this->api_url = 'http://instantalerts.co/api/';
		$this->apikey = '342ana3n4dh86b23j2ggxq0233ktegi8w5i';
		$this->senderid = 'DRSCJD';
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

//<?php
//defined('BASEPATH') OR exit('No direct script access allowed');
//
//
//class CI_Sendsms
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
//
