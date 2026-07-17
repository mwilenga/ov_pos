<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_mobile_devices_module extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating add_mobile_devices_module');

		// Check if module already exists
		$module_exists = $this->db->query('SELECT module_id FROM ' . $this->db->dbprefix('modules') . ' 
			WHERE module_id = "mobile_devices"')->num_rows() > 0;

		if (!$module_exists) {
			// Add mobile_devices module
			$this->db->query('INSERT INTO ' . $this->db->dbprefix('modules') . ' 
				(`name_lang_key`, `desc_lang_key`, `sort`, `module_id`) 
				VALUES 
				("module_mobile_devices", "module_mobile_devices_desc", 190, "mobile_devices")');
			error_log('Mobile devices module added');
		} else {
			error_log('Mobile devices module already exists, skipping');
		}

		// Check if permission already exists
		$permission_exists = $this->db->query('SELECT permission_id FROM ' . $this->db->dbprefix('permissions') . ' 
			WHERE permission_id = "mobile_devices"')->num_rows() > 0;

		if (!$permission_exists) {
			// Add permission entry (required for foreign key)
			$this->db->query('INSERT INTO ' . $this->db->dbprefix('permissions') . ' 
				(`permission_id`, `module_id`) 
				VALUES 
				("mobile_devices", "mobile_devices")');
			error_log('Mobile devices permission added');
		} else {
			error_log('Mobile devices permission already exists, skipping');
		}

		// Check if grant already exists
		$grant_exists = $this->db->query('SELECT permission_id FROM ' . $this->db->dbprefix('grants') . ' 
			WHERE permission_id = "mobile_devices" AND person_id = 1')->num_rows() > 0;

		if (!$grant_exists) {
			// Grant access to mobile_devices module to admin (person_id = 1)
			$this->db->query('INSERT INTO ' . $this->db->dbprefix('grants') . ' 
				(`permission_id`, `person_id`) 
				VALUES 
				("mobile_devices", 1)');
			error_log('Grant added for admin user');
		} else {
			error_log('Grant already exists for admin user, skipping');
		}

		error_log('Successfully completed mobile_devices module migration');
	}

	public function down()
	{
		// Remove grants
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('grants') . ' 
			WHERE permission_id = "mobile_devices"');

		// Remove permissions
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('permissions') . ' 
			WHERE permission_id = "mobile_devices"');

		// Remove module
		$this->db->query('DELETE FROM ' . $this->db->dbprefix('modules') . ' 
			WHERE module_id = "mobile_devices"');
	}
}
?>
