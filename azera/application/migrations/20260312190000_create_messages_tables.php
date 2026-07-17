<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_create_messages_tables extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Creating messages and message_templates tables');

		// Create message_templates table
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('message_templates') . ' (
			`template_id` INT(10) NOT NULL AUTO_INCREMENT,
			`name` VARCHAR(255) NOT NULL COMMENT "Template name",
			`type` ENUM("sms") NOT NULL DEFAULT "sms" COMMENT "Message type",
			`content` TEXT NOT NULL COMMENT "Template content with placeholders",
			`created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`created_by` INT(10) NULL,
			`updated_on` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
			`updated_by` INT(10) NULL,
			`deleted` TINYINT(1) NOT NULL DEFAULT 0 COMMENT "Soft delete flag",
			PRIMARY KEY (`template_id`),
			KEY `deleted` (`deleted`),
			KEY `type` (`type`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci');

		// Create messages table for storing sent messages
		$this->db->query('CREATE TABLE ' . $this->db->dbprefix('messages') . ' (
			`message_id` INT(10) NOT NULL AUTO_INCREMENT,
			`recipient_name` VARCHAR(255) NULL COMMENT "Recipient name",
			`recipient_phone` VARCHAR(50) NOT NULL COMMENT "Recipient phone number",
			`message_content` TEXT NOT NULL COMMENT "Message content",
			`message_type` ENUM("sms") NOT NULL DEFAULT "sms" COMMENT "Message type",
			`status` ENUM("pending","sent","failed") NOT NULL DEFAULT "pending" COMMENT "Delivery status",
			`source_module` VARCHAR(50) NULL COMMENT "Source module (campaign, booking, etc.)",
			`template_id` INT(10) NULL COMMENT "FK to message_templates if used",
			`sent_at` TIMESTAMP NULL DEFAULT NULL COMMENT "When message was sent",
			`error_message` VARCHAR(255) NULL COMMENT "Error message if failed",
			`created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`created_by` INT(10) NULL,
			PRIMARY KEY (`message_id`),
			KEY `status` (`status`),
			KEY `message_type` (`message_type`),
			KEY `source_module` (`source_module`),
			KEY `template_id` (`template_id`),
			KEY `created_on` (`created_on`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci');

		error_log('Successfully created messages tables');
	}

	public function down()
	{
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('messages'));
		$this->db->query('DROP TABLE IF EXISTS ' . $this->db->dbprefix('message_templates'));
	}
}
?>
