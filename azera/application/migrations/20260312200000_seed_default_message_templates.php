<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_seed_default_message_templates extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Seeding default message templates');

		$templates = array(
			array(
				'name' => 'Booking Created',
				'type' => 'sms',
				'content' => 'Hello {customer_name}, your booking #{booking_code} has been created for {booking_datetime}. Service: {item_name}. Thank you! - {company_name}',
				'created_on' => date('Y-m-d H:i:s'),
				'deleted' => 0
			),
			array(
				'name' => 'Booking Confirmed',
				'type' => 'sms',
				'content' => 'Hello {customer_name}, your booking #{booking_code} for {booking_datetime} has been CONFIRMED. Service: {item_name}. See you soon! - {company_name}',
				'created_on' => date('Y-m-d H:i:s'),
				'deleted' => 0
			),
			array(
				'name' => 'Booking Cancelled',
				'type' => 'sms',
				'content' => 'Hello {customer_name}, your booking #{booking_code} for {booking_datetime} has been CANCELLED. If you have any questions, please contact us. - {company_name}',
				'created_on' => date('Y-m-d H:i:s'),
				'deleted' => 0
			),
			array(
				'name' => 'Booking Reminder - 1st',
				'type' => 'sms',
				'content' => 'Reminder: Hello {customer_name}, you have an upcoming booking #{booking_code} scheduled for {booking_datetime}. Service: {item_name}. Looking forward to seeing you! - {company_name}',
				'created_on' => date('Y-m-d H:i:s'),
				'deleted' => 0
			),
			array(
				'name' => 'Booking Reminder - 2nd',
				'type' => 'sms',
				'content' => 'Final Reminder: Hello {customer_name}, your booking #{booking_code} is coming up soon on {booking_datetime}. Service: {item_name}. Please arrive on time. - {company_name}',
				'created_on' => date('Y-m-d H:i:s'),
				'deleted' => 0
			)
		);

		foreach($templates as $template)
		{
			$this->db->insert($this->db->dbprefix('message_templates'), $template);
		}

		error_log('Successfully seeded default message templates');
	}

	public function down()
	{
		// Delete seeded templates
		$this->db->where_in('name', array(
			'Booking Created', 
			'Booking Confirmed', 
			'Booking Cancelled',
			'Booking Reminder - 1st',
			'Booking Reminder - 2nd'
		));
		$this->db->delete($this->db->dbprefix('message_templates'));
	}
}
?>
