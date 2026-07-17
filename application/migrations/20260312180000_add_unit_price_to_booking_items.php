<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_unit_price_to_booking_items extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Adding unit_price column to booking_items table');

		// Add unit_price column
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('booking_items') . ' 
			ADD COLUMN `unit_price` DECIMAL(15,2) NOT NULL DEFAULT 0.00 COMMENT "Price per unit at time of booking" 
			AFTER `quantity`');

		// Update existing booking items with current item prices
		$this->db->query('UPDATE ' . $this->db->dbprefix('booking_items') . ' bi
			INNER JOIN ' . $this->db->dbprefix('items') . ' i ON bi.item_id = i.item_id
			SET bi.unit_price = i.unit_price
			WHERE bi.deleted = 0');

		error_log('Successfully added unit_price column to booking_items');
	}

	public function down()
	{
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('booking_items') . ' 
			DROP COLUMN `unit_price`');
	}
}
?>
