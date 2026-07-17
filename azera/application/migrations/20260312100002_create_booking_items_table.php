<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_create_booking_items_table extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating create_booking_items_table');

		// Create booking_items junction table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('booking_items') . ' (
			`booking_item_id` INT(10) NOT NULL AUTO_INCREMENT,
			`booking_id` INT(10) NOT NULL COMMENT "FK to bookings table",
			`item_id` INT(10) NOT NULL COMMENT "FK to items table",
			`quantity` INT(3) NOT NULL DEFAULT 1 COMMENT "Number of units of this service",
			`created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`created_by` INT(10) NULL,
			`updated_on` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
			`updated_by` INT(10) NULL,
			`deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT "Soft delete flag",
			PRIMARY KEY (`booking_item_id`),
			KEY `booking_id` (`booking_id`),
			KEY `item_id` (`item_id`),
			KEY `deleted` (`deleted`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci');

		// Add foreign key constraints
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('booking_items') . ' 
			ADD CONSTRAINT `fk_booking_items_booking` 
			FOREIGN KEY (`booking_id`) REFERENCES ' . $this->db->dbprefix('bookings') . '(`booking_id`) 
			ON DELETE CASCADE ON UPDATE CASCADE');

		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('booking_items') . ' 
			ADD CONSTRAINT `fk_booking_items_item` 
			FOREIGN KEY (`item_id`) REFERENCES ' . $this->db->dbprefix('items') . '(`item_id`) 
			ON DELETE RESTRICT ON UPDATE CASCADE');

		error_log('Successfully created booking_items table');
	}

	public function down()
	{
		// Drop foreign keys first
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('booking_items') . ' DROP FOREIGN KEY `fk_booking_items_booking`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('booking_items') . ' DROP FOREIGN KEY `fk_booking_items_item`');
		
		// Drop table
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('booking_items'));
	}
}
?>
