<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_booking_settings extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating add_booking_settings');

		// Add booking settings to app_config
		$settings = array(
			// Operational settings
			array('key' => 'booking_allow_double_booking', 'value' => '0'),
			array('key' => 'booking_max_per_employee', 'value' => '5'),
			array('key' => 'booking_default_status', 'value' => 'Pending'),
			
			// Reminder settings
			array('key' => 'booking_send_reminders', 'value' => '1'),
			array('key' => 'booking_reminder_1st_hours_before', 'value' => '24'),
			array('key' => 'booking_reminder_1st_template', 'value' => 'Hi {customer_name}, this is a reminder about your appointment tomorrow at {booking_datetime} for {item_name}. Booking Code: {booking_code}. See you soon! - {company_name}'),
			array('key' => 'booking_reminder_2nd_hours_before', 'value' => '2'),
			array('key' => 'booking_reminder_2nd_template', 'value' => 'Hi {customer_name}, your appointment is in 2 hours at {booking_datetime}. Booking Code: {booking_code}. - {company_name}'),
			
			// Notification templates
			array('key' => 'booking_notify_booked_template', 'value' => 'Hi {customer_name}, your booking has been confirmed! Date: {booking_datetime}, Service: {item_name}, Booking Code: {booking_code}. - {company_name}'),
			array('key' => 'booking_notify_confirmed_template', 'value' => 'Hi {customer_name}, your appointment has been confirmed for {booking_datetime}. Service: {item_name}, Assigned to: {employee_names}. - {company_name}'),
			array('key' => 'booking_notify_cancelled_template', 'value' => 'Hi {customer_name}, your appointment {booking_code} scheduled for {booking_datetime} has been cancelled. Please contact us to reschedule. - {company_name}')
		);

		foreach ($settings as $setting) {
			$this->db->query('INSERT INTO ' . $this->db->dbprefix('app_config') . ' 
				(`key`, `value`) VALUES
				("' . $this->db->escape_str($setting['key']) . '", "' . $this->db->escape_str($setting['value']) . '")');
		}

		error_log('Successfully added booking settings to app_config');
	}

	public function down()
	{
		// Remove booking settings
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('app_config') . ' 
			WHERE `key` LIKE "booking_%"');
	}
}
?>
