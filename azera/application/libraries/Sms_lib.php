<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * SMS library
 *
 * Library with utilities to send texts via SMS Gateway
 */

class Sms_lib
{
	private $CI;
	private $_url;
	private $_api_key;
	private $_api_secret;
	private $_sender_id;

	public function __construct()
	{
		$this->_ci =& get_instance();

		// Force load the config from the database
		$this->_ci->load->model('Appconfig');
		$this->_ci->load->library('encryption');

		$config_data = $this->_ci->Appconfig->get_all()->result_array();
		$config = array();
		foreach($config_data as $row)
		{
			$config[$row['key']] = $row['value'];
		}

		$this->_url = isset($config['msg_url']) ? $config['msg_url'] : '';
		$this->_api_key = isset($config['msg_api_key']) ? $config['msg_api_key'] : '';
		$this->_sender_id = isset($config['msg_src']) ? $config['msg_src'] : '';

		$encrypted_secret = isset($config['msg_api_secret']) ? $config['msg_api_secret'] : '';
		if ($encrypted_secret)
		{
			$this->_api_secret = $this->_ci->encryption->decrypt($encrypted_secret);
		}

		log_message('debug', 'Sms_lib constructor loaded URL: ' . $this->_url);
		log_message('debug', 'Sms_lib constructor loaded API Key: ' . $this->_api_key);
		log_message('debug', 'Sms_lib constructor loaded Sender ID: ' . $this->_sender_id);
		log_message('debug', 'Sms_lib constructor loaded API Secret: ' . ($this->_api_secret ? 'Exists' : 'Missing'));
	}

	public function set_url($url)
	{
		$this->_url = $url;
	}

	public function set_api_key($api_key)
	{
		$this->_api_key = $api_key;
	}

	public function set_api_secret($api_secret)
	{
		$this->_api_secret = $api_secret;
	}

	public function set_sender_id($sender_id)
	{
		$this->_sender_id = $sender_id;
	}

	public function sendSMS($phone, $message)
	{
		if(empty($this->_url) || empty($this->_api_key) || empty($this->_api_secret) || empty($this->_sender_id))
		{
			log_message('error', 'Sms_lib: SMS configuration is incomplete.');
			return FALSE;
		}

		log_message('debug', 'Sms_lib: Preparing to send SMS to ' . $phone);

		$data = array(
			'senderId' => $this->_sender_id,
			'contacts' => $phone,
			'message' => $message,
			'messageType' => 'text'
		);

		$headers = array(
			'Content-Type: application/json',
			'api_key: ' . $this->_api_key,
			'api_secret: ' . $this->_api_secret
		);

		$json_data = json_encode($data);
		log_message('debug', 'Sms_lib: JSON Payload: ' . $json_data);

		$ch = curl_init($this->_url);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curl_error = curl_error($ch);
		curl_close($ch);

		log_message('debug', 'Sms_lib: cURL HTTP Code: ' . $http_code);
		log_message('debug', 'Sms_lib: cURL Response: ' . $response);

		if ($curl_error) {
			log_message('error', 'Sms_lib: cURL Error: ' . $curl_error);
		}

		// Consider 2xx status codes as success
		if($http_code >= 200 && $http_code < 300)
		{
			log_message('debug', 'Sms_lib: SMS sent successfully.');
			return TRUE;
		}

		log_message('error', 'Sms_lib: Failed to send SMS. HTTP Code: ' . $http_code);
		return FALSE;
	}
}

?>
