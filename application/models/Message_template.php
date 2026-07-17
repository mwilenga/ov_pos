<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Message_template class
 */

class Message_template extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*
	Check if template exists
	*/
	public function exists($template_id)
	{
		$this->db->where('template_id', $template_id);
		$this->db->where('deleted', 0);
		return ($this->db->get('message_templates')->num_rows() === 1);
	}

	/*
	Get all templates
	*/
	public function get_all($rows = 0, $limit_from = 0)
	{
		$this->db->from('message_templates');
		$this->db->where('deleted', 0);
		$this->db->order_by('name', 'ASC');

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/*
	Get template info
	*/
	public function get_info($template_id)
	{
		$this->db->from('message_templates');
		$this->db->where('template_id', $template_id);
		$this->db->where('deleted', 0);

		$query = $this->db->get();

		if($query->num_rows() === 1)
		{
			return $query->row();
		}
		else
		{
			$template_obj = new stdClass();
			$template_obj->template_id = -1;
			$template_obj->name = '';
			$template_obj->type = 'sms';
			$template_obj->content = '';
			
			return $template_obj;
		}
	}

	/*
	Save template
	*/
	public function save($template_data, $template_id = NULL)
	{
		if($template_id === NULL)
		{
			// Insert new template
			$template_data['created_on'] = date('Y-m-d H:i:s');
			$template_data['created_by'] = $this->session->userdata('person_id');
			
			if($this->db->insert('message_templates', $template_data))
			{
				return $this->db->insert_id();
			}
			return FALSE;
		}
		else
		{
			// Update existing template
			$template_data['updated_on'] = date('Y-m-d H:i:s');
			$template_data['updated_by'] = $this->session->userdata('person_id');
			
			$this->db->where('template_id', $template_id);
			return $this->db->update('message_templates', $template_data);
		}
	}

	/*
	Delete template (soft delete)
	*/
	public function delete($template_id)
	{
		$this->db->where('template_id', $template_id);
		return $this->db->update('message_templates', array(
			'deleted' => 1,
			'updated_on' => date('Y-m-d H:i:s'),
			'updated_by' => $this->session->userdata('person_id')
		));
	}

	/*
	Delete multiple templates
	*/
	public function delete_list($template_ids)
	{
		$this->db->where_in('template_id', $template_ids);
		return $this->db->update('message_templates', array(
			'deleted' => 1,
			'updated_on' => date('Y-m-d H:i:s'),
			'updated_by' => $this->session->userdata('person_id')
		));
	}

	/*
	Replace placeholders in template content with actual values
	*/
	public function replace_placeholders($content, $data)
	{
		// Only replace placeholders that have data available
		// This prevents removing placeholders when data is missing
		foreach($data as $key => $value)
		{
			$placeholder = '{' . $key . '}';
			$content = str_replace($placeholder, $value, $content);
		}
		
		// Also handle common aliases
		if(isset($data['name']) && !isset($data['customer_name']))
		{
			$content = str_replace('{customer_name}', $data['name'], $content);
		}
		if(isset($data['first_name']) && !isset($data['name']))
		{
			$full_name = trim($data['first_name'] . ' ' . (isset($data['last_name']) ? $data['last_name'] : ''));
			$content = str_replace('{customer_name}', $full_name, $content);
			$content = str_replace('{name}', $full_name, $content);
		}

		return $content;
	}

	/*
	Check if template name already exists (excluding current template when editing)
	*/
	public function check_duplicate_name($name, $exclude_template_id = NULL)
	{
		$this->db->from('message_templates');
		$this->db->where('name', $name);
		$this->db->where('deleted', 0);
		
		if($exclude_template_id && $exclude_template_id != -1)
		{
			$this->db->where('template_id !=', $exclude_template_id);
		}
		
		return $this->db->count_all_results() > 0;
	}
}
?>
