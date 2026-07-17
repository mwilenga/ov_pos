<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Message class
 */

class Message extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*
	Get all messages with pagination and filtering
	*/
	public function search($search = '', $filters = array(), $rows = 0, $limit_from = 0, $sort = 'messages.created_on', $order = 'desc')
	{
		$this->db->from('messages');
		$this->db->select('messages.*, message_templates.name as template_name');
		$this->db->join('message_templates', 'messages.template_id = message_templates.template_id', 'left');

		// Apply search
		if(!empty($search))
		{
			$this->db->group_start();
			$this->db->like('messages.recipient_name', $search);
			$this->db->or_like('messages.recipient_phone', $search);
			$this->db->or_like('messages.message_content', $search);
			$this->db->group_end();
		}

		// Apply filters
		if(!empty($filters['status']))
		{
			$this->db->where('messages.status', $filters['status']);
		}

		if(!empty($filters['message_type']))
		{
			$this->db->where('messages.message_type', $filters['message_type']);
		}

		if(!empty($filters['start_date']))
		{
			$this->db->where('messages.created_on >=', $filters['start_date'] . ' 00:00:00');
		}

		if(!empty($filters['end_date']))
		{
			$this->db->where('messages.created_on <=', $filters['end_date'] . ' 23:59:59');
		}

		if(!empty($filters['source_module']))
		{
			$this->db->where('messages.source_module', $filters['source_module']);
		}

		if(!empty($filters['template_id']))
		{
			$this->db->where('messages.template_id', $filters['template_id']);
		}

		$this->db->order_by($sort, $order);

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/*
	Get found rows count for search
	*/
	public function get_found_rows($search = '', $filters = array())
	{
		$this->db->from('messages');

		// Apply search
		if(!empty($search))
		{
			$this->db->group_start();
			$this->db->like('messages.recipient_name', $search);
			$this->db->or_like('messages.recipient_phone', $search);
			$this->db->or_like('messages.message_content', $search);
			$this->db->group_end();
		}

		// Apply filters
		if(!empty($filters['status']))
		{
			$this->db->where('messages.status', $filters['status']);
		}

		if(!empty($filters['message_type']))
		{
			$this->db->where('messages.message_type', $filters['message_type']);
		}

		if(!empty($filters['start_date']))
		{
			$this->db->where('messages.created_on >=', $filters['start_date'] . ' 00:00:00');
		}

		if(!empty($filters['end_date']))
		{
			$this->db->where('messages.created_on <=', $filters['end_date'] . ' 23:59:59');
		}

		if(!empty($filters['source_module']))
		{
			$this->db->where('messages.source_module', $filters['source_module']);
		}

		if(!empty($filters['template_id']))
		{
			$this->db->where('messages.template_id', $filters['template_id']);
		}

		return $this->db->count_all_results();
	}

	/*
	Save message (insert)
	*/
	public function save($message_data, $message_id = NULL)
	{
		if($message_id === NULL)
		{
			// Insert new message
			$message_data['created_on'] = date('Y-m-d H:i:s');
			$message_data['created_by'] = $this->session->userdata('person_id');
			
			if($this->db->insert('messages', $message_data))
			{
				return $this->db->insert_id();
			}
			return FALSE;
		}
		else
		{
			// Update existing message (mainly for status updates)
			$this->db->where('message_id', $message_id);
			return $this->db->update('messages', $message_data);
		}
	}

	/*
	Get info about a message
	*/
	public function get_info($message_id)
	{
		$this->db->from('messages');
		$this->db->where('message_id', $message_id);

		$query = $this->db->get();

		if($query->num_rows() === 1)
		{
			return $query->row();
		}
		else
		{
			$message_obj = new stdClass();
			$message_obj->message_id = -1;
			$message_obj->recipient_name = '';
			$message_obj->recipient_phone = '';
			$message_obj->message_content = '';
			$message_obj->message_type = 'sms';
			$message_obj->status = 'pending';
			
			return $message_obj;
		}
	}

	/*
	Get message statuses for filter
	*/
	public function get_message_statuses()
	{
		return array(
			'pending' => $this->lang->line('messages_status_pending'),
			'sent' => $this->lang->line('messages_status_sent'),
			'failed' => $this->lang->line('messages_status_failed')
		);
	}

	/*
	Get total sent messages count
	*/
	public function get_total_sent()
	{
		$this->db->from('messages');
		$this->db->where('status', 'sent');
		return $this->db->count_all_results();
	}

	/*
	Get filtered message count (for counter card)
	*/
	public function get_filtered_count($filters = array())
	{
		$this->db->from('messages');
		
		// Default to sent messages only
		$this->db->where('status', 'sent');
		
		// Apply additional filters
		if(!empty($filters['status']))
		{
			$this->db->where('status', $filters['status']);
		}
		
		if(!empty($filters['start_date']))
		{
			$this->db->where('created_on >=', $filters['start_date'] . ' 00:00:00');
		}
		
		if(!empty($filters['end_date']))
		{
			$this->db->where('created_on <=', $filters['end_date'] . ' 23:59:59');
		}
		
		if(!empty($filters['source_module']))
		{
			$this->db->where('source_module', $filters['source_module']);
		}
		
		if(!empty($filters['template_id']))
		{
			$this->db->where('template_id', $filters['template_id']);
		}
		
		return $this->db->count_all_results();
	}

	/*
	Get unique source modules for filter
	*/
	public function get_source_modules()
	{
		$this->db->select('source_module');
		$this->db->from('messages');
		$this->db->where('source_module IS NOT NULL');
		$this->db->group_by('source_module');
		$this->db->order_by('source_module', 'asc');
		
		$query = $this->db->get();
		$modules = array();
		
		foreach($query->result() as $row)
		{
			$modules[$row->source_module] = ucfirst($row->source_module);
		}
		
		return $modules;
	}
}
?>
