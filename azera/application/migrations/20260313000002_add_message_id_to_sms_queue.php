<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_message_id_to_sms_queue extends CI_Migration
{
	public function up()
	{
		$fields = array(
			'message_id' => array(
				'type' => 'INT',
				'constraint' => 11,
				'null' => TRUE,
				'after' => 'reference_id'
			)
		);
		
		$this->dbforge->add_column('sms_queue', $fields);
		
		// Add index for message_id
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('sms_queue') . ' ADD INDEX idx_message_id (message_id)');
	}

	public function down()
	{
		$this->db->query('ALTER TABLE ' . $this->db->dbprefix('sms_queue') . ' DROP INDEX idx_message_id');
		$this->dbforge->drop_column('sms_queue', 'message_id');
	}
}
