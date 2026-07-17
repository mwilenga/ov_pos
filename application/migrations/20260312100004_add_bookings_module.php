<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_bookings_module extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating add_bookings_module');

		// Add bookings module
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('modules') . ' 
			(`name_lang_key`, `desc_lang_key`, `sort`, `module_id`) VALUES
			("module_bookings", "module_bookings_desc", 115, "bookings")');

		// Add bookings permissions
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('permissions') . ' 
			(`permission_id`, `module_id`) VALUES
			("bookings", "bookings"),
			("bookings_settings", "bookings")');

		// Grant bookings permission to admin (person_id = 1)
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('grants') . ' 
			(`permission_id`, `person_id`) VALUES
			("bookings", 1)');

		error_log('Successfully added bookings module and permissions');
	}

	public function down()
	{
		// Remove grants
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('grants') . ' 
			WHERE `permission_id` IN ("bookings", "bookings_settings")');

		// Remove permissions
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('permissions') . ' 
			WHERE `module_id` = "bookings"');

		// Remove module
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('modules') . ' 
			WHERE `module_id` = "bookings"');
	}
}
?>
