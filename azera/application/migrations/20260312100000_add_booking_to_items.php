<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_booking_to_items extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating add_booking_to_items');

		// Add booking-related columns to items table
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('items') . ' 
			ADD COLUMN `allow_booking` TINYINT(1) NOT NULL DEFAULT 0 COMMENT "Flag to enable booking for this item" AFTER `deleted`,
			ADD COLUMN `booking_slot_duration` INT NOT NULL DEFAULT 30 COMMENT "Booking duration in minutes" AFTER `allow_booking`,
			ADD COLUMN `max_capacity_per_slot` INT NOT NULL DEFAULT 1 COMMENT "Maximum bookings per time slot" AFTER `booking_slot_duration`');

		error_log('Successfully added booking columns to items table');
	}

	public function down()
	{
		// Remove booking columns from items table
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('items') . ' 
			DROP COLUMN `allow_booking`,
			DROP COLUMN `booking_slot_duration`,
			DROP COLUMN `max_capacity_per_slot`');
	}
}
?>
