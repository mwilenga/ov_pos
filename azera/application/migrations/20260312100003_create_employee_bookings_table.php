<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_create_employee_bookings_table extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating create_employee_bookings_table');

		// Create employee_bookings junction table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('employee_bookings') . ' (
			`employee_booking_id` INT(10) NOT NULL AUTO_INCREMENT,
			`booking_id` INT(10) NOT NULL COMMENT "FK to bookings table",
			`employee_id` INT(10) NOT NULL COMMENT "FK to employees table",
			`created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`created_by` INT(10) NULL,
			`updated_on` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
			`updated_by` INT(10) NULL,
			`deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT "Soft delete flag",
			PRIMARY KEY (`employee_booking_id`),
			KEY `booking_id` (`booking_id`),
			KEY `employee_id` (`employee_id`),
			KEY `deleted` (`deleted`),
			UNIQUE KEY `unique_booking_employee` (`booking_id`, `employee_id`, `deleted`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci');

		// Add foreign key constraints
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('employee_bookings') . ' 
			ADD CONSTRAINT `fk_employee_bookings_booking` 
			FOREIGN KEY (`booking_id`) REFERENCES ' . $this->db->dbprefix('bookings') . '(`booking_id`) 
			ON DELETE CASCADE ON UPDATE CASCADE');

		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('employee_bookings') . ' 
			ADD CONSTRAINT `fk_employee_bookings_employee` 
			FOREIGN KEY (`employee_id`) REFERENCES ' . $this->db->dbprefix('employees') . '(`person_id`) 
			ON DELETE RESTRICT ON UPDATE CASCADE');

		error_log('Successfully created employee_bookings table');
	}

	public function down()
	{
		// Drop foreign keys first
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('employee_bookings') . ' DROP FOREIGN KEY `fk_employee_bookings_booking`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('employee_bookings') . ' DROP FOREIGN KEY `fk_employee_bookings_employee`');
		
		// Drop table
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('employee_bookings'));
	}
}
?>
