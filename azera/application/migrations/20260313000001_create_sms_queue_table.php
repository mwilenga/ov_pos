<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_sms_queue_table extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'queue_id' => array(
				'type' => 'INT',
				'constraint' => 11,
				'unsigned' => TRUE,
				'auto_increment' => TRUE
			),
			'phone_number' => array(
				'type' => 'VARCHAR',
				'constraint' => 20,
				'null' => FALSE
			),
			'message' => array(
				'type' => 'TEXT',
				'null' => FALSE
			),
			'status' => array(
				'type' => 'ENUM',
				'constraint' => array('pending', 'sending', 'sent', 'failed'),
				'default' => 'pending',
				'null' => FALSE
			),
			'attempts' => array(
				'type' => 'TINYINT',
				'constraint' => 3,
				'default' => 0,
				'null' => FALSE
			),
			'max_attempts' => array(
				'type' => 'TINYINT',
				'constraint' => 3,
				'default' => 3,
				'null' => FALSE
			),
			'scheduled_at' => array(
				'type' => 'DATETIME',
				'null' => TRUE
			),
			'sent_at' => array(
				'type' => 'DATETIME',
				'null' => TRUE
			),
			'error_message' => array(
				'type' => 'TEXT',
				'null' => TRUE
			),
			'reference_type' => array(
				'type' => 'VARCHAR',
				'constraint' => 50,
				'null' => TRUE,
				'comment' => 'e.g., booking_reminder, promotional, etc.'
			),
			'reference_id' => array(
				'type' => 'INT',
				'constraint' => 11,
				'null' => TRUE,
				'comment' => 'ID of related record (e.g., booking_id)'
			),
			'created_at' => array(
				'type' => 'TIMESTAMP',
				'null' => FALSE
			),
			'updated_at' => array(
				'type' => 'TIMESTAMP',
				'null' => TRUE
			)
		));
		
		$this->dbforge->add_key('queue_id', TRUE);
		$this->dbforge->add_key('status');
		$this->dbforge->add_key('scheduled_at');
		$this->dbforge->add_key(array('reference_type', 'reference_id'));
		$this->dbforge->create_table('sms_queue');
		
		// Add CURRENT_TIMESTAMP defaults using raw SQL (dbforge doesn't support this syntax)
		$this->db->query("ALTER TABLE " . $this->db->dbprefix('sms_queue') . " 
			MODIFY created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
		$this->db->query("ALTER TABLE " . $this->db->dbprefix('sms_queue') . " 
			MODIFY updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP");
	}

	public function down()
	{
		$this->dbforge->drop_table('sms_queue');
	}
}
