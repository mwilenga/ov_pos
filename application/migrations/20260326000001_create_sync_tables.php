<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_create_sync_tables extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Migrating create_sync_tables');

		// Create sync_history table - tracks all sync operations
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('sync_history') . ' (
			`sync_id` INT(11) NOT NULL AUTO_INCREMENT,
			`device_id` INT(10) NOT NULL,
			`sync_type` VARCHAR(50) NOT NULL COMMENT "items, sales, config, full",
			`direction` ENUM("push","pull","both") NOT NULL DEFAULT "pull",
			`status` ENUM("running","completed","failed","partial") NOT NULL DEFAULT "running",
			`started_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`completed_at` TIMESTAMP NULL DEFAULT NULL,
			`records_processed` INT(11) DEFAULT 0,
			`records_failed` INT(11) DEFAULT 0,
			`error_message` TEXT,
			`metadata` TEXT COMMENT "JSON metadata about the sync",
			PRIMARY KEY (`sync_id`),
			KEY `device_id` (`device_id`),
			KEY `sync_type` (`sync_type`),
			KEY `status` (`status`),
			KEY `started_at` (`started_at`),
			CONSTRAINT `fk_sync_history_device` 
				FOREIGN KEY (`device_id`) REFERENCES ' . $this->db->dbprefix('mobile_devices') . '(`device_id`) 
				ON DELETE CASCADE ON UPDATE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8');

		// Create sync_conflicts table - tracks conflicts that need resolution
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('sync_conflicts') . ' (
			`conflict_id` INT(11) NOT NULL AUTO_INCREMENT,
			`device_id` INT(10) NOT NULL,
			`entity_type` VARCHAR(50) NOT NULL COMMENT "sale, item, inventory",
			`entity_id` INT(11) NOT NULL,
			`conflict_type` VARCHAR(50) NOT NULL COMMENT "update_conflict, delete_conflict",
			`server_data` TEXT COMMENT "JSON of server version",
			`device_data` TEXT COMMENT "JSON of device version",
			`resolution` ENUM("pending","server_wins","device_wins","merged","manual") DEFAULT "pending",
			`resolved_by` INT(10) DEFAULT NULL,
			`resolved_at` TIMESTAMP NULL DEFAULT NULL,
			`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`conflict_id`),
			KEY `device_id` (`device_id`),
			KEY `entity_type` (`entity_type`),
			KEY `resolution` (`resolution`),
			KEY `created_at` (`created_at`),
			CONSTRAINT `fk_sync_conflicts_device` 
				FOREIGN KEY (`device_id`) REFERENCES ' . $this->db->dbprefix('mobile_devices') . '(`device_id`) 
				ON DELETE CASCADE ON UPDATE CASCADE,
			CONSTRAINT `fk_sync_conflicts_resolver` 
				FOREIGN KEY (`resolved_by`) REFERENCES ' . $this->db->dbprefix('people') . '(`person_id`) 
				ON DELETE SET NULL ON UPDATE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8');

		// Create sync_config table - stores sync settings per device or globally
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('sync_config') . ' (
			`config_id` INT(11) NOT NULL AUTO_INCREMENT,
			`device_id` INT(10) DEFAULT NULL COMMENT "NULL means global config",
			`auto_sync_enabled` TINYINT(1) DEFAULT 1,
			`sync_interval_minutes` INT(11) DEFAULT 30,
			`sync_on_wifi_only` TINYINT(1) DEFAULT 0,
			`conflict_resolution_strategy` ENUM("server_wins","device_wins","manual","newest_wins") DEFAULT "server_wins",
			`max_retry_attempts` INT(11) DEFAULT 3,
			`batch_size` INT(11) DEFAULT 100,
			`updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (`config_id`),
			UNIQUE KEY `device_id` (`device_id`),
			CONSTRAINT `fk_sync_config_device` 
				FOREIGN KEY (`device_id`) REFERENCES ' . $this->db->dbprefix('mobile_devices') . '(`device_id`) 
				ON DELETE CASCADE ON UPDATE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8');

		// Insert global default sync config
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('sync_config') . ' 
			(`device_id`, `auto_sync_enabled`, `sync_interval_minutes`, `conflict_resolution_strategy`) 
			VALUES (NULL, 1, 30, "server_wins")');

		error_log('Successfully created sync tables');
	}

	public function down()
	{
		// Drop foreign keys first
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('sync_conflicts') . ' DROP FOREIGN KEY `fk_sync_conflicts_resolver`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('sync_conflicts') . ' DROP FOREIGN KEY `fk_sync_conflicts_device`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('sync_config') . ' DROP FOREIGN KEY `fk_sync_config_device`');
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('sync_history') . ' DROP FOREIGN KEY `fk_sync_history_device`');
		
		// Drop tables
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('sync_conflicts'));
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('sync_config'));
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('sync_history'));
	}
}
?>
