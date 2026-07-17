<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_create_bookings_table extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating create_bookings_table');

		// Create bookings table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('bookings') . ' (
			`booking_id` INT(10) NOT NULL AUTO_INCREMENT,
			`booking_code` VARCHAR(50) NOT NULL COMMENT "Unique system-generated booking code",
			`customer_id` INT(10) NOT NULL COMMENT "FK to customers table",
			`source` VARCHAR(50) NOT NULL DEFAULT "Phone" COMMENT "Booking source: Phone, WhatsApp, Social Media, Email, Website, Web Portal",
			`booking_datetime` DATETIME NOT NULL COMMENT "Appointment start date and time",
			`booking_end_datetime` DATETIME NOT NULL COMMENT "Appointment end date and time (auto-calculated)",
			`booking_status` VARCHAR(50) NOT NULL DEFAULT "Pending" COMMENT "Status: Pending, Confirmed, Cancelled, Completed, No-show",
			`remarks` TEXT NULL COMMENT "Additional notes or comments",
			`created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`created_by` INT(10) NULL,
			`updated_on` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
			`updated_by` INT(10) NULL,
			`deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT "Soft delete flag",
			PRIMARY KEY (`booking_id`),
			UNIQUE KEY `booking_code` (`booking_code`),
			KEY `customer_id` (`customer_id`),
			KEY `booking_datetime` (`booking_datetime`),
			KEY `booking_status` (`booking_status`),
			KEY `deleted` (`deleted`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci');

		// Add foreign key constraint to customers table
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('bookings') . ' 
			ADD CONSTRAINT `fk_bookings_customer_2` 
			FOREIGN KEY (`customer_id`) REFERENCES ' . $this->db->dbprefix('customers') . '(`person_id`) 
			ON DELETE RESTRICT ON UPDATE CASCADE');

		error_log('Successfully created bookings table');
	}

	public function down()
	{
		// Drop foreign key first
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('bookings') . ' DROP FOREIGN KEY `fk_bookings_customer`');
		
		// Drop table
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('bookings'));
	}
}
?>
