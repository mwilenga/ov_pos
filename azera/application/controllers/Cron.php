<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Cron Controller
 * 
 * Handles scheduled tasks like booking reminders
 * This should be called via cron job or task scheduler
 */

class Cron extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		
		// Security: Only allow CLI or specific IP addresses
		if (!$this->input->is_cli_request() && !$this->_is_allowed_ip())
		{
			show_error('Access denied', 403);
		}
		
		$this->load->model('Booking');
		$this->load->model('Booking_item');
		$this->load->model('Employee_booking');
		$this->load->model('Customer');
		$this->load->model('Message_template');
		$this->load->model('Message');
		$this->load->model('Sms_queue');
		$this->load->model('Mobile_device');
		$this->load->model('Sync');
		$this->load->library('sms_lib');
	}
	
	/**
	 * Check if IP is allowed to access cron jobs
	 */
	private function _is_allowed_ip()
	{
		$allowed_ips = array('127.0.0.1', '::1');
		$remote_ip = $this->input->ip_address();
		
		return in_array($remote_ip, $allowed_ips);
	}
	
	/**
	 * Process SMS queue
	 * This should be run every minute to send queued messages
	 */
	public function process_sms_queue()
	{
		log_message('info', 'Cron: Starting SMS queue processor');
		
		$sent_count = 0;
		$error_count = 0;
		
		// Get pending messages (process 50 at a time)
		$messages = $this->Sms_queue->get_pending(50);
		
		if(empty($messages))
		{
			log_message('info', 'Cron: No pending SMS messages in queue');
			echo "No pending messages\n";
			return;
		}
		
		log_message('info', 'Cron: Found ' . count($messages) . ' pending messages to process');
		
		foreach($messages as $msg)
		{
			// Update status to 'sending' to prevent duplicate processing
			$this->Sms_queue->update_status($msg->queue_id, 'sending');
			
			try
			{
				// Send SMS
				$response = $this->sms_lib->sendSMS($msg->phone_number, $msg->message);
				
				if($response)
				{
					// Mark as sent in queue
					$this->Sms_queue->update_status($msg->queue_id, 'sent');
					$sent_count++;
					
					// Update corresponding Message record if exists
					if(!empty($msg->message_id))
					{
						$this->Message->save(array(
							'status' => 'sent',
							'sent_at' => date('Y-m-d H:i:s')
						), $msg->message_id);
					}
					
					log_message('info', "Cron: SMS #{$msg->queue_id} sent to {$msg->phone_number}");
				}
				else
				{
					// Retry or fail
					$this->Sms_queue->retry_or_fail($msg->queue_id, 'SMS sending returned false');
					$error_count++;
					
					// Update Message record as failed if exists
					if(!empty($msg->message_id))
					{
						$this->Message->save(array(
							'status' => 'failed',
							'error_message' => 'SMS sending returned false'
						), $msg->message_id);
					}
					
					log_message('error', "Cron: SMS #{$msg->queue_id} failed to send to {$msg->phone_number}");
				}
			}
			catch(Exception $e)
			{
				// Retry or fail with error message
				$this->Sms_queue->retry_or_fail($msg->queue_id, $e->getMessage());
				$error_count++;
				
				// Update Message record as failed if exists
				if(!empty($msg->message_id))
				{
					$this->Message->save(array(
						'status' => 'failed',
						'error_message' => $e->getMessage()
					), $msg->message_id);
				}
				
				log_message('error', "Cron: Exception sending SMS #{$msg->queue_id}: " . $e->getMessage());
			}
			
			// Small delay to avoid rate limiting (100ms)
			usleep(100000);
		}
		
		log_message('info', "Cron: SMS queue processing completed. Sent: {$sent_count}, Errors: {$error_count}");
		echo "SMS queue processed. Sent: {$sent_count}, Errors: {$error_count}\n";
	}
	
	/**
	 * Send booking reminders
	 * This should be run hourly or as frequently as needed
	 */
	public function send_booking_reminders()
	{
		log_message('info', 'Cron: Starting booking reminder process');
		
		$sent_count = 0;
		$error_count = 0;
		
		// Check if reminders are enabled
		if($this->config->item('booking_send_reminders') != '1')
		{
			log_message('info', 'Cron: Booking reminders are disabled in settings');
			echo "Booking reminders are disabled\n";
			return;
		}
		
		// Process 1st reminders
		$reminder_1st_count = $this->_process_first_reminders();
		$sent_count += $reminder_1st_count;
		
		// Process 2nd reminders
		$reminder_2nd_count = $this->_process_second_reminders();
		$sent_count += $reminder_2nd_count;
		
		log_message('info', "Cron: Booking reminder process completed. Queued: {$sent_count}");
		echo "Booking reminders processed. Total queued: {$sent_count}\n";
	}
	
	/**
	 * Cleanup old SMS queue records
	 * This should be run daily
	 */
	public function cleanup_sms_queue()
	{
		log_message('info', 'Cron: Starting SMS queue cleanup');
		
		$days = 30; // Keep records for 30 days
		$deleted = $this->Sms_queue->cleanup_old_messages($days);
		
		log_message('info', "Cron: SMS queue cleanup completed. Deleted {$deleted} old records");
		echo "Cleanup completed. Deleted {$deleted} old records\n";
	}
	
	/**
	 * Trigger auto-sync for devices that need it
	 * This should be run every 15-30 minutes
	 */
	public function trigger_device_autosync()
	{
		log_message('info', 'Cron: Starting device autosync trigger');
		
		$triggered_count = 0;
		$error_count = 0;
		
		// Get all active devices
		$devices = $this->Mobile_device->get_all_devices('active')->result();
		
		if (empty($devices))
		{
			log_message('info', 'Cron: No active devices found');
			echo "No active devices\n";
			return;
		}
		
		log_message('info', 'Cron: Found ' . count($devices) . ' active devices');
		
		foreach ($devices as $device)
		{
			try
			{
				// Check if device needs sync based on config
				if ($this->Sync->needs_sync($device->device_id))
				{
					// Trigger sync notification (device will pull on next heartbeat)
					// In a real implementation, you might use push notifications here
					
					// Log that sync is needed
					log_message('info', "Cron: Device #{$device->device_id} ({$device->device_name}) needs sync");
					
					// Update device's last_sync_needed timestamp (add this field if needed)
					// Or queue a push notification
					
					$triggered_count++;
				}
			}
			catch (Exception $e)
			{
				$error_count++;
				log_message('error', "Cron: Error checking sync for device #{$device->device_id}: " . $e->getMessage());
			}
		}
		
		log_message('info', "Cron: Device autosync trigger completed. Triggered: {$triggered_count}, Errors: {$error_count}");
		echo "Device autosync trigger completed. Triggered: {$triggered_count}, Errors: {$error_count}\n";
	}
	
	/**
	 * Process pending sync conflicts with auto-resolution
	 * This should be run hourly
	 */
	public function auto_resolve_conflicts()
	{
		log_message('info', 'Cron: Starting auto conflict resolution');
		
		$resolved_count = 0;
		$pending_count = 0;
		
		// Get all pending conflicts
		$conflicts = $this->Sync->get_pending_conflicts()->result();
		
		if (empty($conflicts))
		{
			log_message('info', 'Cron: No pending conflicts found');
			echo "No pending conflicts\n";
			return;
		}
		
		log_message('info', 'Cron: Found ' . count($conflicts) . ' pending conflicts');
		
		foreach ($conflicts as $conflict)
		{
			// Try to auto-resolve based on strategy
			if ($this->Sync->auto_resolve_conflict($conflict->conflict_id))
			{
				$resolved_count++;
				log_message('info', "Cron: Auto-resolved conflict #{$conflict->conflict_id}");
			}
			else
			{
				$pending_count++;
				log_message('info', "Cron: Conflict #{$conflict->conflict_id} requires manual resolution");
			}
		}
		
		log_message('info', "Cron: Auto conflict resolution completed. Resolved: {$resolved_count}, Still pending: {$pending_count}");
		echo "Auto conflict resolution completed. Resolved: {$resolved_count}, Still pending: {$pending_count}\n";
	}
	
	/**
	 * Cleanup old sync history records
	 * This should be run weekly
	 */
	public function cleanup_sync_history()
	{
		log_message('info', 'Cron: Starting sync history cleanup');
		
		$days = 90; // Keep records for 90 days
		$cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
		
		// Delete old sync history
		$this->db->where('started_at <', $cutoff_date);
		$this->db->delete($this->db->dbprefix('sync_history'));
		$deleted = $this->db->affected_rows();
		
		log_message('info', "Cron: Sync history cleanup completed. Deleted {$deleted} old records");
		echo "Cleanup completed. Deleted {$deleted} old records\n";
	}
	
	/**
	 * Process first reminders
	 */
	private function _process_first_reminders()
	{
		$hours_before = $this->config->item('booking_reminder_1st_hours_before');
		$template_id = $this->config->item('booking_reminder_1st_template_id');
		
		if(empty($hours_before) || empty($template_id))
		{
			log_message('info', 'Cron: 1st reminder not configured properly');
			return 0;
		}
		
		// Get bookings that need 1st reminder
		$bookings = $this->_get_bookings_for_reminder($hours_before, 'reminder_1st_sent');
		
		$sent_count = 0;
		foreach($bookings as $booking)
		{
			if($this->_send_reminder($booking, $template_id, 1))
			{
				$sent_count++;
			}
		}
		
		log_message('info', "Cron: Sent {$sent_count} first reminders");
		return $sent_count;
	}
	
	/**
	 * Process second reminders
	 */
	private function _process_second_reminders()
	{
		$hours_before = $this->config->item('booking_reminder_2nd_hours_before');
		$template_id = $this->config->item('booking_reminder_2nd_template_id');
		
		if(empty($hours_before) || empty($template_id))
		{
			log_message('info', 'Cron: 2nd reminder not configured properly');
			return 0;
		}
		
		// Get bookings that need 2nd reminder
		$bookings = $this->_get_bookings_for_reminder($hours_before, 'reminder_2nd_sent');
		
		$sent_count = 0;
		foreach($bookings as $booking)
		{
			if($this->_send_reminder($booking, $template_id, 2))
			{
				$sent_count++;
			}
		}
		
		log_message('info', "Cron: Sent {$sent_count} second reminders");
		return $sent_count;
	}
	
	/**
	 * Get bookings that need reminders
	 */
	private function _get_bookings_for_reminder($hours_before, $sent_flag)
	{
		$now = new DateTime();
		$target_time = new DateTime();
		$target_time->modify("+{$hours_before} hours");
		
		// Get bookings that are scheduled within the target window and haven't been sent yet
		// Use a wider window since cron runs hourly - get all bookings up to target time
		$window_start = clone $now;
		$window_end = clone $target_time;
		$window_end->modify('+1 hour'); // Add buffer for cron timing
		
		$this->db->select('bookings.*');
		$this->db->from('bookings');
		$this->db->where('deleted', 0);
		$this->db->where('booking_status !=', 'Cancelled');
		$this->db->where($sent_flag, 0);
		$this->db->where('booking_datetime >=', $window_start->format('Y-m-d H:i:s'));
		$this->db->where('booking_datetime <=', $window_end->format('Y-m-d H:i:s'));
		
		// Debug logging
		$sql = $this->db->get_compiled_select('', FALSE);
		log_message('info', "Cron: Query for {$sent_flag}: {$sql}");
		
		$results = $this->db->get()->result();
		log_message('info', "Cron: Found " . count($results) . " bookings for {$sent_flag}=0");
		
		return $results;
	}
	
	/**
	 * Send a reminder for a booking
	 */
	private function _send_reminder($booking, $template_id, $reminder_number)
	{
		// Get customer info
		$customer = $this->Customer->get_info($booking->customer_id);
		
		if(empty($customer->phone_number))
		{
			log_message('warning', "Cron: Booking #{$booking->booking_id} has no customer phone number");
			return FALSE;
		}
		
		// Get booking items
		$items = $this->Booking_item->get_items_for_booking($booking->booking_id)->result();
		$item_names = array();
		foreach($items as $item)
		{
			$item_names[] = $item->name;
		}
		
		// Get assigned employees
		$employee_names = $this->Employee_booking->get_employee_names($booking->booking_id);
		
		// Get template
		$template = $this->Message_template->get_info($template_id);
		
		if(empty($template->template_id) || $template->template_id == -1)
		{
			log_message('error', "Cron: Template #{$template_id} not found");
			return FALSE;
		}
		
		// Prepare placeholder data
		$placeholder_data = array(
			'customer_name' => $customer->first_name . ' ' . $customer->last_name,
			'booking_code' => $booking->booking_code,
			'booking_datetime' => to_datetime(strtotime($booking->booking_datetime)),
			'item_name' => implode(', ', $item_names),
			'employee_names' => $employee_names,
			'company_name' => $this->config->item('company'),
			'phone_number' => $customer->phone_number,
			'email' => $customer->email
		);
		
		// Replace placeholders
		$message = $this->Message_template->replace_placeholders($template->content, $placeholder_data);
		
		// Save message to database
		$message_data = array(
			'recipient_name' => $customer->first_name . ' ' . $customer->last_name,
			'recipient_phone' => $customer->phone_number,
			'message_content' => $message,
			'message_type' => 'sms',
			'source_module' => 'booking',
			'template_id' => $template_id,
			'status' => 'pending'
		);
		
		$message_id = $this->Message->save($message_data);
		
		// Queue SMS instead of sending directly
		$queued = $this->Sms_queue->add(
			$customer->phone_number,
			$message,
			null, // Send immediately
			'booking_reminder',
			$booking->booking_id,
			$message_id // Link to message record
		);
		
		if($queued)
		{
			// Mark reminder as queued in booking
			$reminder_field = "reminder_{$reminder_number}" . ($reminder_number == 1 ? 'st' : 'nd') . "_sent";
			$reminder_time_field = $reminder_field . '_at';
			
			$update_data = array(
				$reminder_field => 1,
				$reminder_time_field => date('Y-m-d H:i:s')
			);
			$this->Booking->save($update_data, $booking->booking_id);
			
			log_message('info', "Cron: Queued reminder #{$reminder_number} for booking #{$booking->booking_id} to {$customer->phone_number}");
			return TRUE;
		}
		else
		{
			$this->Message->save(array(
				'status' => 'failed',
				'error_message' => 'Failed to queue SMS'
			), $message_id);
			
			log_message('error', "Cron: Failed to queue reminder #{$reminder_number} for booking #{$booking->booking_id}");
			return FALSE;
		}
	}
}
?>
