<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CI_Whatsapp
{
	private $token;
	private $phone_number_id;
	private $api_url;

	function __construct()
	{
		$this->token = 'EAAyw8ez0cYMBO2uSAtqfNfHqMaN1lExOP9PkZAe6QhdUEo0Po9sclgJexmwunZCZC4I4mscBEpiFWxmlUGmOnoXZA2ZBE0GrVwUGBbzj5DCLvB3GGAQ57jHOAr3ExD6bEMELC1cYsTIeKjWI1cZAawn0ZBZCwZBtyx0RMOJKagktHHZBDzvaP0ck7rFU2ZCoVg7FZBrbcgZDZD';
		$this->phone_number_id = "568272186370036";
		$this->api_url = "https://graph.facebook.com/v19.0/" . $this->phone_number_id . "/messages";
	}

	function send_otp_message($to, $template = null, $parameters = null)
	{
		$data = [
			"messaging_product" => "whatsapp",
			"to" => $to,
			"type" => "template",
			"template" => [
				"name" => $template,  // Template name from WhatsApp Business Manager
				"language" => ["code" => "en"],
				"components" => [
					[
						"type" => "body",
						"parameters" => [
							["type" => "text", "text" => $parameters]
						]
					],
					[
						"type" => "button",
						"sub_type" => "url",
						"index" => 0,
						"parameters" => [
							["type" => "text", "text" => $parameters] // Value to be copied
						]
					]
				]
			]
		];
		return $this->execute($data);
	}
	function check_whatsapp_status()
	{ // Replace with the WhatsApp Message ID you want to check

		// WhatsApp Cloud API URL for checking message status
		$url = "https://graph.facebook.com/v19.0/" . $this->phone_number_id . "/messages?access_token=" . $this->token;

		// Initialize cURL session
		$ch = curl_init();

		// Set cURL options
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPGET, true); // HTTP GET request
		curl_setopt($ch, CURLOPT_HEADER, false);

		// Execute the cURL session and get the response
		$response = curl_exec($ch);

		// Check for cURL errors
		if ($response === false) {
			echo "Error fetching message status: " . curl_error($ch);
			exit;
		}

		// Decode the JSON response
		$data = json_decode($response, true);

		// Check the message status
		if (isset($data['data']) && is_array($data['data'])) {
			$message_status = null;
			foreach ($data['data'] as $message) {
				if (isset($message['id']) && $message['id'] === "wamid.HBgMOTE5ODk2MzM2MzU1FQIAERgSRUM3OThCN0JDNkM0MDdGM0I2AA==") {
					$message_status = $message['status']; // The status of the message
					break;
				}
			}

			if ($message_status !== null) {
				echo "Message Status for Message ID 'MEssage': $message_status";
			} else {
				echo "Message ID 'Message' not found.";
			}
		} else {
			echo "No messages found or error in response.";
		}

		// Close cURL session
		curl_close($ch);
	}
	function execute($data)
	{
		$ch = curl_init($this->api_url);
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
