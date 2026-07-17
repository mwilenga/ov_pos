<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_create_mobile_device_management_tables extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating create_mobile_device_management_tables');

		// Create mobile_api_keys table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('mobile_api_keys') . ' (
			`key_id` INT(10) NOT NULL AUTO_INCREMENT,
			`api_key` VARCHAR(64) NOT NULL,
			`key_name` VARCHAR(255) DEFAULT NULL,
			`status` ENUM("active","revoked","used") NOT NULL DEFAULT "active",
			`created_by` INT(10) NOT NULL,
			`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`used_at` TIMESTAMP NULL DEFAULT NULL,
			`used_by_device_id` INT(10) DEFAULT NULL,
			`expires_at` TIMESTAMP NULL DEFAULT NULL,
			PRIMARY KEY (`key_id`),
			UNIQUE KEY `api_key` (`api_key`),
			KEY `status` (`status`),
			KEY `created_by` (`created_by`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8');

		// Create mobile_devices table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('mobile_devices') . ' (
			`device_id` INT(10) NOT NULL AUTO_INCREMENT,
			`device_uuid` VARCHAR(255) NOT NULL,
			`device_name` VARCHAR(255) NOT NULL,
			`device_type` VARCHAR(50) NOT NULL COMMENT "android, ios, web",
			`api_key` VARCHAR(64) NOT NULL,
			`status` ENUM("pending","active","disabled") NOT NULL DEFAULT "pending",
			`registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`last_sync_at` TIMESTAMP NULL DEFAULT NULL,
			`last_login_at` TIMESTAMP NULL DEFAULT NULL,
			`last_employee_id` INT(10) DEFAULT NULL,
			`app_version` VARCHAR(20) DEFAULT NULL,
			`os_version` VARCHAR(50) DEFAULT NULL,
			`ip_address` VARCHAR(45) DEFAULT NULL,
			`deleted` TINYINT(1) NOT NULL DEFAULT 0,
			PRIMARY KEY (`device_id`),
			UNIQUE KEY `device_uuid` (`device_uuid`),
			UNIQUE KEY `api_key` (`api_key`),
			KEY `status` (`status`),
			KEY `last_employee_id` (`last_employee_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8');

		// Create mobile_device_logs table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('mobile_device_logs') . ' (
			`log_id` INT(11) NOT NULL AUTO_INCREMENT,
			`device_id` INT(10) NOT NULL,
			`action_type` VARCHAR(50) NOT NULL COMMENT "register, login, logout, sync, heartbeat, error",
			`employee_id` INT(10) DEFAULT NULL,
			`details` TEXT,
			`ip_address` VARCHAR(45) DEFAULT NULL,
			`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`log_id`),
			KEY `device_id` (`device_id`),
			KEY `action_type` (`action_type`),
			KEY `employee_id` (`employee_id`),
			KEY `created_at` (`created_at`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8');

		// Add foreign key constraint for mobile_devices.last_employee_id
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('mobile_devices') . ' 
			ADD CONSTRAINT `fk_mobile_devices_employee` 
			FOREIGN KEY (`last_employee_id`) REFERENCES ' . $this->db->dbprefix('people') . '(`person_id`) 
			ON DELETE SET NULL ON UPDATE CASCADE');

		// Add foreign key constraint for mobile_device_logs.device_id
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('mobile_device_logs') . ' 
			ADD CONSTRAINT `fk_mobile_device_logs_device` 
			FOREIGN KEY (`device_id`) REFERENCES ' . $this->db->dbprefix('mobile_devices') . '(`device_id`) 
			ON DELETE CASCADE ON UPDATE CASCADE');

		// Add foreign key constraint for mobile_device_logs.employee_id
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('mobile_device_logs') . ' 
			ADD CONSTRAINT `fk_mobile_device_logs_employee` 
			FOREIGN KEY (`employee_id`) REFERENCES ' . $this->db->dbprefix('people') . '(`person_id`) 
			ON DELETE SET NULL ON UPDATE CASCADE');

		error_log('Successfully created mobile device management tables');
	}

	public function down()
	{
		// Drop foreign keys first
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('mobile_device_logs') . ' DROP FOREIGN KEY `fk_mobile_device_logs_employee`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('mobile_device_logs') . ' DROP FOREIGN KEY `fk_mobile_device_logs_device`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('mobile_devices') . ' DROP FOREIGN KEY `fk_mobile_devices_employee`');
		
		// Drop tables
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('mobile_device_logs'));
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('mobile_devices'));
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('mobile_api_keys'));
	}
}
?>
