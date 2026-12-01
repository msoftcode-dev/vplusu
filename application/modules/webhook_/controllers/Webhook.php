<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webhook extends MX_Controller {
    function __construct()
		{
			parent::__construct();
		}
        private $verify_token = "YOUR_SECRET_VERIFY_TOKEN";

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
        file_put_contents('docs/whatsapp_webhook_log.txt', json_encode($data, JSON_PRETTY_PRINT) . "\n", FILE_APPEND);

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
?>
