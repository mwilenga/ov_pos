<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Migration_add_source_module_to_messages extends CI_Migration
{
	public function __construct()
	{
		parent::__construct();
	}

	public function up()
	{
		error_log('Adding source_module column to messages table');

		// Check if column already exists
		$fields = $this->db->field_data($this->db->dbprefix('messages'));
		$column_exists = false;
		
		foreach($fields as $field)
		{
			if($field->name == 'source_module')
			{
				$column_exists = true;
				break;
			}
		}

		if(!$column_exists)
		{
			$field = array(
				'source_module' => array(
					'type' => 'VARCHAR',
					'constraint' => 50,
					'null' => TRUE,
					'comment' => 'Source module (campaign, booking, etc.)',
					'after' => 'status'
				)
			);

			$this->dbforge->add_column('messages', $field);
			
			// Add index
			$this->db->query('ALTER TABLE ' . $this->db->dbprefix('messages') . ' ADD KEY `source_module` (`source_module`)');
			
			error_log('Successfully added source_module column to messages table');
		}
		else
		{
			error_log('source_module column already exists in messages table');
		}
	}

	public function down()
	{
		$this->dbforge->drop_column('messages', 'source_module');
	}
}
?>
