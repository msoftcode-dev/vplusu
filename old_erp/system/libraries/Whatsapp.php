<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CI_Whatsapp
{
	private $token;
	private $phone_number_id;
	private $api_base_url;

	function __construct()
	{
		$this->api_base_url = "https://apidesign.tech/api/d77d51f3-6c3f-4370-bef2-3b08072e323d/contact/send-template-message";
		$this->token = "7R0xmA57RKQdYy7K7KLpkHi03aVy7DnMOtBgooiATZIhCaTFlHFiNECuAsh4rsao";
		$this->phone_number_id = "568272186370036";
	}

	function send_otp_message($to, $template = null, $parameters = null)
	{
		$data = [
			"from_phone_number_id" => $this->phone_number_id,
			"phone_number" => $to,
			"template_name" => $template,
			"template_language" => "en",
			"field_1" => $parameters,
			"button_0" => $parameters,

		];
		return $this->execute($data);
	}
	function send_verification_message($to, $template = null, $parameters = null)
	{
		$data = [
			"from_phone_number_id" => $this->phone_number_id,
			"phone_number" => $to,
			"template_name" => $template,
			"template_language" => "en",
			"field_1" => $parameters,

		];
		return $this->execute($data);
	}
	function send_absent_message($to, $template = null, $student_name = null, $class = null, $date = null)
	{
		$data = [
			"from_phone_number_id" => $this->phone_number_id,
			"phone_number" => $to,
			"template_name" => $template,
			"template_language" => "en",
			"field_1" => $student_name,
			"field_2" => $class,
			"field_3" => $date,

		];
		return $this->execute($data);
	}

	function execute($data)
	{
		$ch = curl_init($this->api_base_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			"Authorization: Bearer " . $this->token,
			"Content-Type: application/json"
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		$response = curl_exec($ch);
		curl_close($ch);

		// Step 5: Print API response
		if ($response == null) {
			return false;
		} else {
			return $response;
		}
	}
}
