<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_reminder_tracking_to_bookings extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Adding reminder tracking fields to bookings table');

		// Add columns to track reminder status
		$fields = array(
			'reminder_1st_sent' => array(
				'type' => 'TINYINT',
				'constraint' => 1,
				'default' => 0,
				'null' => FALSE,
				'after' => 'booking_status'
			),
			'reminder_1st_sent_at' => array(
				'type' => 'TIMESTAMP',
				'null' => TRUE,
				'default' => NULL,
				'after' => 'reminder_1st_sent'
			),
			'reminder_2nd_sent' => array(
				'type' => 'TINYINT',
				'constraint' => 1,
				'default' => 0,
				'null' => FALSE,
				'after' => 'reminder_1st_sent_at'
			),
			'reminder_2nd_sent_at' => array(
				'type' => 'TIMESTAMP',
				'null' => TRUE,
				'default' => NULL,
				'after' => 'reminder_2nd_sent'
			)
		);

		$this->dbforge->add_column('bookings', $fields);

		error_log('Successfully added reminder tracking fields to bookings table');
	}

	public function down()
	{
		$this->dbforge->drop_column('bookings', 'reminder_1st_sent');
		$this->dbforge->drop_column('bookings', 'reminder_1st_sent_at');
		$this->dbforge->drop_column('bookings', 'reminder_2nd_sent');
		$this->dbforge->drop_column('bookings', 'reminder_2nd_sent_at');
	}
}
?>
