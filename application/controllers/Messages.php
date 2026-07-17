<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Secure_Controller.php");

class Messages extends Secure_Controller
{
	public function __construct()
	{
		parent::__construct('messages');
		
		$this->load->library('sms_lib');
		$this->load->model('Customer');
		$this->load->model('Supplier');
		$this->load->model('Group');
		$this->load->model('Message');
		$this->load->model('Message_template');
		
		// Define entity type constants
		define('ENTITY_TYPE_CUSTOMER', Group::ENTITY_TYPE_CUSTOMER);
		define('ENTITY_TYPE_SUPPLIER', Group::ENTITY_TYPE_SUPPLIER);
	}
	
	/*
	Main messages list page - shows sent message history
	*/
	public function index()
	{
		$this->manage();
	}

	/*
	Message list/management page
	*/
	public function manage()
	{
		$this->load->helper('messages');
		
		$data = array();
		$data['table_headers'] = get_message_manage_table_headers();
		$data['message_statuses'] = $this->Message->get_message_statuses();
		
		// Get total sent messages count
		$data['total_sent'] = $this->Message->get_total_sent();
		
		// Get unique source modules for filter
		$data['source_modules'] = $this->Message->get_source_modules();
		
		// Get all templates for filter
		$data['message_templates'] = $this->Message_template->get_all()->result();
		
		$this->load->view('messages/manage', $data);
	}

	/*
	Search/filter messages (AJAX)
	*/
	public function search()
	{
		$this->load->helper('messages');
		
		$search = $this->input->get('search');
		$limit = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort = $this->input->get('sort') ? $this->input->get('sort') : 'messages.created_on';
		$order = $this->input->get('order') ? $this->input->get('order') : 'desc';
		
		$filters = array(
			'status' => $this->input->get('status'),
			'message_type' => $this->input->get('message_type'),
			'start_date' => $this->input->get('start_date'),
			'end_date' => $this->input->get('end_date'),
			'source_module' => $this->input->get('source_module'),
			'template_id' => $this->input->get('template_id')
		);
		
		$messages = $this->Message->search($search, $filters, $limit, $offset, $sort, $order);
		$total_rows = $this->Message->get_found_rows($search, $filters);
		
		$data_rows = array();
		foreach($messages->result() as $message)
		{
			// Debug: Log message data
			log_message('debug', 'Message data: ' . print_r($message, TRUE));
			$data_rows[] = get_message_data_row($message, $this);
		}
		
		$data = array(
			'total' => $total_rows,
			'rows' => $data_rows
		);
		
		// Debug: Log final output
		log_message('debug', 'Messages search output: ' . json_encode($data));
		
		echo json_encode($data);
	}

	public function view($person_id = -1)
	{ 
		$info = $this->Person->get_info($person_id);
		foreach(get_object_vars($info) as $property => $value)
		{
			$info->$property = $this->xss_clean($value);
		}
		$data['person_info'] = $info;

		$this->load->view('messages/form_sms', $data);
	}

	public function send()
	{	
		$phone   = $this->input->post('phone');
		$message = $this->input->post('message');

		// Save message to database
		$message_data = array(
			'recipient_phone' => $phone,
			'message_content' => $message,
			'message_type' => 'sms',
			'source_module' => 'manual',
			'status' => 'pending'
		);
		
		$message_id = $this->Message->save($message_data);
		
		// Send SMS
		$response = $this->sms_lib->sendSMS($phone, $message);

		// Update message status
		if($response)
		{
			$this->Message->save(array(
				'status' => 'sent',
				'sent_at' => date('Y-m-d H:i:s')
			), $message_id);
			
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('messages_successfully_sent') . ' ' . $this->xss_clean($phone)));
		}
		else
		{
			$this->Message->save(array(
				'status' => 'failed',
				'error_message' => 'SMS sending failed'
			), $message_id);
			
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_unsuccessfully_sent') . ' ' . $this->xss_clean($phone)));
		}
	}
	
	public function send_form($person_id = -1)
	{	
		$phone   = $this->input->post('phone');
		$message = $this->input->post('message');

		$response = $this->sms_lib->sendSMS($phone, $message);

		if($response)
		{
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('messages_successfully_sent') . ' ' . $this->xss_clean($phone), 'person_id' => $this->xss_clean($person_id)));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_unsuccessfully_sent') . ' ' . $this->xss_clean($phone), 'person_id' => -1));
		}
	}
	
	/**
	 * Sends bulk SMS messages to multiple recipients (campaigns)
	 */
	public function send_bulk()
	{	
		$message = $this->input->post('message');
		$template_id = $this->input->post('template_id');
		$selected_contacts = json_decode($this->input->post('selected_contacts'), TRUE);
		
		$success_count = 0;
		$error_count = 0;
		
		if(!empty($selected_contacts))
		{
			foreach($selected_contacts as $contact)
			{
				$phone = isset($contact['phone']) ? $contact['phone'] : '';
				$first_name = isset($contact['first_name']) ? $contact['first_name'] : '';
				$last_name = isset($contact['last_name']) ? $contact['last_name'] : '';
				$name = trim($first_name . ' ' . $last_name);
				$email = isset($contact['email']) ? $contact['email'] : '';
				
				// Use name from contact or fallback to empty
				$recipient_name = !empty($name) ? $name : (!empty($first_name) ? $first_name : '');
				
				if(!empty($phone))
				{
					// Prepare placeholder data for this contact
					$placeholder_data = array(
						'customer_name' => $name,
						'name' => $name,
						'first_name' => $first_name,
						'last_name' => $last_name,
						'phone_number' => $phone,
						'email' => $email,
						'company_name' => $this->config->item('company')
					);
					
					// Replace placeholders in message
					$personalized_message = $this->Message_template->replace_placeholders($message, $placeholder_data);
					
					// Save message to database (each contact = separate message row)
					$message_data = array(
						'recipient_name' => $recipient_name,
						'recipient_phone' => $phone,
						'message_content' => $personalized_message,
						'message_type' => 'sms',
						'source_module' => 'campaign',
						'template_id' => !empty($template_id) ? $template_id : NULL,
						'status' => 'pending',
						'created_by' => $this->Employee->get_logged_in_employee_info()->person_id
					);
					
					$message_id = $this->Message->save($message_data);
					
					// Send SMS with personalized message
					$response = $this->sms_lib->sendSMS($phone, $personalized_message);
					
					// Update message status
					if($response)
					{
						$this->Message->save(array(
							'status' => 'sent',
							'sent_at' => date('Y-m-d H:i:s')
						), $message_id);
						$success_count++;
					}
					else
					{
						$this->Message->save(array(
							'status' => 'failed',
							'error_message' => 'SMS sending failed'
						), $message_id);
						$error_count++;
					}
				}
				else
				{
					$error_count++;
				}
			}
			
			if($success_count > 0)
			{
				echo json_encode(array(
					'success' => TRUE, 
					'message' => $success_count . ' ' . $this->lang->line('messages_successfully_sent') . 
					           ($error_count > 0 ? ', ' . $error_count . ' failed' : '')
				));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_unsuccessfully_sent')));
			}
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_no_phone_number')));
		}
	}
	
	/**
	 * Get groups based on entity type (customers or suppliers)
	 */
	public function get_groups()
	{
		$entity_type = $this->input->get('entity_type');
		$groups = array();
		
		if($entity_type == 'customers')
		{
			$groups = $this->Group->get_all_customer_groups()->result_array();
		}
		else if($entity_type == 'suppliers')
		{
			$groups = $this->Group->get_all_supplier_groups()->result_array();
		}
		
		echo json_encode($groups);
	}
	
	/**
	 * Get contacts based on entity type and group
	 */
	public function get_contacts()
	{
		$entity_type = $this->input->get('entity_type');
		$group_id = $this->input->get('group_id');
		$contacts = array();
		
		if($entity_type == 'customers')
		{
			$this->db->from('customers');
			$this->db->join('people', 'customers.person_id = people.person_id');
			
			if($group_id)
			{
				$this->db->join('entity_groups', 'customers.person_id = entity_groups.entity_id');
				$this->db->where('entity_groups.group_id', $group_id);
				$this->db->where('entity_groups.entity_type', ENTITY_TYPE_CUSTOMER);
			}
			
			$this->db->where('deleted', 0);
			$this->db->order_by('last_name', 'asc');
			
			$query = $this->db->get();
			$contacts = ($query !== FALSE) ? $query->result_array() : array();
		}
		else if($entity_type == 'suppliers')
		{
			$this->db->from('suppliers');
			$this->db->join('people', 'suppliers.person_id = people.person_id');
			
			if($group_id)
			{
				$this->db->join('entity_groups', 'suppliers.person_id = entity_groups.entity_id');
				$this->db->where('entity_groups.group_id', $group_id);
				$this->db->where('entity_groups.entity_type', ENTITY_TYPE_SUPPLIER);
			}
			
			$this->db->where('deleted', 0);
			$this->db->order_by('last_name', 'asc');
			
			$query = $this->db->get();
			$contacts = ($query !== FALSE) ? $query->result_array() : array();
		}
		
		echo json_encode($contacts);
	}
	
	/**
	 * Campaigns page (bulk messaging)
	 */
	public function campaigns()
	{
		$data = array();
		$data['message_templates'] = $this->Message_template->get_all()->result();
		
		$this->load->view('messages/campaigns', $data);
	}

	/*
	Message Templates Management
	*/
	public function templates()
	{
		$data = array();
		$data['templates'] = $this->Message_template->get_all()->result();
		
		$this->load->view('messages/templates', $data);
	}

	/*
	View/edit template
	*/
	public function template($template_id = -1)
	{
		$template_info = $this->Message_template->get_info($template_id);
		
		foreach(get_object_vars($template_info) as $property => $value)
		{
			$template_info->$property = $this->xss_clean($value);
		}
		
		$data['template_info'] = $template_info;
		$this->load->view('messages/template_form', $data);
	}

	/*
	Get template (AJAX)
	*/
	public function get_template($template_id)
	{
		$template = $this->Message_template->get_info($template_id);
		
		if($template->template_id != -1)
		{
			echo json_encode(array(
				'success' => TRUE,
				'template' => array(
					'template_id' => $template->template_id,
					'name' => $template->name,
					'type' => $template->type,
					'content' => $template->content
				)
			));
		}
		else
		{
			echo json_encode(array('success' => FALSE));
		}
	}

	/*
	Save template
	*/
	public function save_template()
	{
		$template_id = $this->input->post('template_id');
		$template_name = $this->input->post('name');
		
		// Check for duplicate template name
		if($this->Message_template->check_duplicate_name($template_name, $template_id))
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_template_name_exists')));
			return;
		}
		
		$template_data = array(
			'name' => $template_name,
			'type' => $this->input->post('type'),
			'content' => $this->input->post('content')
		);
		
		if($template_id && $template_id != -1)
		{
			// Update existing template
			if($this->Message_template->save($template_data, $template_id))
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('messages_template_successful_updating')));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_template_error_updating')));
			}
		}
		else
		{
			// Create new template
			if($this->Message_template->save($template_data))
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('messages_template_successful_adding')));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_template_error_adding')));
			}
		}
	}

	/*
	Delete template
	*/
	public function delete_template()
	{
		$template_id = $this->input->post('template_id');
		
		if($this->Message_template->delete($template_id))
		{
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('messages_template_successful_deleted')));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_template_cannot_be_deleted')));
		}
	}

	/*
	Bulk delete templates
	*/
	public function delete_templates()
	{
		$template_ids = $this->input->post('template_ids');
		
		if(!empty($template_ids))
		{
			if($this->Message_template->delete_list($template_ids))
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('messages_templates_successful_deleted')));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_templates_cannot_be_deleted')));
			}
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('messages_no_templates_selected')));
		}
	}

	/*
	Get filtered message count (AJAX)
	*/
	public function get_message_count()
	{
		$filters = array(
			'status' => $this->input->get('status'),
			'start_date' => $this->input->get('start_date'),
			'end_date' => $this->input->get('end_date'),
			'source_module' => $this->input->get('source_module'),
			'template_id' => $this->input->get('template_id')
		);
		
		$count = $this->Message->get_filtered_count($filters);
		
		echo json_encode(array('success' => TRUE, 'count' => $count));
	}
}
?>
