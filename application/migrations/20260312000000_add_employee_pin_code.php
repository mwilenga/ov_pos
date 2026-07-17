<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_employee_pin_code extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating add_employee_pin_code');

		// Add pin_code column to employees table (prefix is applied dynamically by dbprefix method)
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('employees') . ' 
			ADD COLUMN `pin_code` VARCHAR(255) NULL DEFAULT NULL AFTER `password`');

		error_log('Successfully added pin_code column to employees table');
	}

	public function down()
	{
		// Remove pin_code column (prefix is applied dynamically by dbprefix method)
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('employees') . ' DROP COLUMN `pin_code`');
	}
}
?>
