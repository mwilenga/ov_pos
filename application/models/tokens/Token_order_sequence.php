<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Token_order_sequence class
 */

class Token_order_sequence extends Token
{
	public function token_id()
	{
		return 'OSEQ';
	}

	public function get_value($save = TRUE)
	{
		// Get current value before incrementing
		$current = $this->CI->Appconfig->get('last_used_order_number');
		log_message('debug', 'Token_order_sequence: Current last_used_order_number: ' . $current);
		
		// Get next sequence number
		$next = $this->CI->Appconfig->acquire_next_order_sequence($save);
		log_message('debug', 'Token_order_sequence: Next order number: ' . $next);
		
		return $next;
	}
}
?>
