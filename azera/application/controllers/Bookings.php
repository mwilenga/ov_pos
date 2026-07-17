<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'core/MY_Secure_Controller.php';

class Bookings extends MY_Secure_Controller
{
	public function __construct()
	{
		parent::__construct('bookings');
		
		$this->load->model('Booking');
		$this->load->model('Booking_item');
		$this->load->model('Employee_booking');
		$this->load->model('Customer');
		$this->load->model('Item');
		$this->load->model('Appconfig');
		$this->load->library('sms_lib');
		
		$this->lang->load('bookings');
		$this->load->helper('bookings');
	}

	public function index()
	{
		$this->manage();
	}

	/*
	Main bookings management page
	*/
	public function manage()
	{
		$data = array();
		$data['table_headers'] = get_booking_manage_table_headers();
		$data['booking_statuses'] = $this->Booking->get_booking_statuses();
		$data['booking_sources'] = $this->Booking->get_booking_sources();
		
		// Get employees for filter
		$this->db->select('employees.person_id, people.first_name, people.last_name');
		$this->db->from('employees');
		$this->db->join('people', 'employees.person_id = people.person_id');
		$this->db->where('employees.deleted', 0);
		$this->db->order_by('people.first_name', 'ASC');
		$data['employees'] = $this->db->get()->result();
		
		$this->load->view('bookings/manage', $data);
	}

	/*
	Calendar view for bookings
	*/
	public function calendar()
	{
		$data = array();
		
		// Get employees for filter
		$this->db->select('employees.person_id, people.first_name, people.last_name');
		$this->db->from('employees');
		$this->db->join('people', 'employees.person_id = people.person_id');
		$this->db->where('employees.deleted', 0);
		$this->db->order_by('people.first_name', 'ASC');
		$employees_result = $this->db->get()->result();
		
		$data['employees'] = array();
		foreach($employees_result as $emp)
		{
			$data['employees'][] = array(
				'person_id' => $emp->person_id,
				'first_name' => $emp->first_name,
				'last_name' => $emp->last_name
			);
		}
		
		// Get services for filter (only bookable services)
		$this->db->select('items.item_id, items.name');
		$this->db->from('items');
		$this->db->where('items.deleted', 0);
		$this->db->where('items.item_type', 'service');
		$this->db->where('items.allow_booking', 1);
		$this->db->order_by('items.name', 'ASC');
		$services_result = $this->db->get()->result();
		
		$data['services'] = array();
		foreach($services_result as $svc)
		{
			$data['services'][] = array(
				'item_id' => $svc->item_id,
				'name' => $svc->name
			);
		}
		
		$this->load->view('bookings/calendar', $data);
	}

	/*
	Get booking details for modal (AJAX endpoint)
	*/
	public function get_booking_details()
	{
		$booking_id = $this->input->get('booking_id');
		
		if(!$booking_id)
		{
			echo json_encode(array('success' => FALSE, 'message' => 'Booking ID required'));
			return;
		}
		
		// Get booking info
		$booking = $this->Booking->get_info($booking_id);
		
		if(!$booking || !$booking->booking_id)
		{
			echo json_encode(array('success' => FALSE, 'message' => 'Booking not found'));
			return;
		}
		
		// Get customer info
		$this->db->select('first_name, last_name, email, phone_number');
		$this->db->from('people');
		$this->db->where('person_id', $booking->customer_id);
		$customer = $this->db->get()->row();
		
		// Get booking services
		$this->db->select('items.name, booking_items.quantity, booking_items.unit_price');
		$this->db->from('booking_items');
		$this->db->join('items', 'booking_items.item_id = items.item_id', 'left');
		$this->db->where('booking_items.booking_id', $booking_id);
		$this->db->where('booking_items.deleted', 0);
		$services = $this->db->get()->result_array();
		
		// Get assigned employees
		$this->db->select('people.first_name, people.last_name');
		$this->db->from('employee_bookings');
		$this->db->join('people', 'employee_bookings.employee_id = people.person_id', 'left');
		$this->db->where('employee_bookings.booking_id', $booking_id);
		$this->db->where('employee_bookings.deleted', 0);
		$employees = $this->db->get()->result();
		
		$employee_list = array();
		foreach($employees as $emp)
		{
			$employee_list[] = array('name' => $emp->first_name . ' ' . $emp->last_name);
		}
		
		// Format response
		$response = array(
			'success' => TRUE,
			'booking' => array(
				'booking_id' => $booking->booking_id,
				'booking_code' => $booking->booking_code,
				'booking_datetime' => date('F j, Y g:i A', strtotime($booking->booking_datetime)),
				'status' => ucfirst($booking->booking_status),
				'booking_source' => isset($booking->booking_source) ? $booking->booking_source : 'N/A',
				'customer_name' => $customer ? $customer->first_name . ' ' . $customer->last_name : 'N/A',
				'customer_email' => $customer && $customer->email ? $customer->email : 'N/A',
				'customer_phone' => $customer && $customer->phone_number ? $customer->phone_number : 'N/A',
				'services' => $services,
				'employees' => $employee_list,
				'comments' => isset($booking->booking_comments) ? $booking->booking_comments : ''
			)
		);
		
		echo json_encode($response);
	}

	/*
	Get calendar events (AJAX endpoint for FullCalendar)
	*/
	public function get_calendar_events()
	{
		$start = $this->input->get('start');
		$end = $this->input->get('end');
		$employee_ids = $this->input->get('employee_ids');
		$service_ids = $this->input->get('service_ids');
		$statuses = $this->input->get('statuses');
		$include_unassigned = $this->input->get('include_unassigned');
		
		// Build query with LEFT JOIN
		$this->db->select('bookings.booking_id, bookings.booking_code, bookings.booking_datetime, 
						   bookings.booking_status, 
						   people.first_name, people.last_name, people.phone_number,
						   items.name as service_name, items.item_id');
		$this->db->from('bookings');
		$this->db->join('people', 'bookings.customer_id = people.person_id', 'left');
		$this->db->join('booking_items', 'bookings.booking_id = booking_items.booking_id AND booking_items.deleted = 0', 'left');
		$this->db->join('items', 'booking_items.item_id = items.item_id', 'left');
		$this->db->where('bookings.deleted', 0);
		
		// Date range filter
		if($start)
		{
			$this->db->where('bookings.booking_datetime >=', date('Y-m-d H:i:s', strtotime($start)));
		}
		if($end)
		{
			$this->db->where('bookings.booking_datetime <=', date('Y-m-d H:i:s', strtotime($end)));
		}
		
		// Employee filter with unassigned support
		if(!empty($employee_ids) && is_array($employee_ids))
		{
			$employee_ids_str = implode(',', array_map('intval', $employee_ids));
			
			if($include_unassigned == '1')
			{
				// Include selected employees OR unassigned bookings
				$this->db->where("(bookings.booking_id IN (SELECT booking_id FROM " . $this->db->dbprefix('employee_bookings') . " WHERE employee_id IN ($employee_ids_str) AND deleted = 0) 
								 OR bookings.booking_id NOT IN (SELECT booking_id FROM " . $this->db->dbprefix('employee_bookings') . " WHERE deleted = 0))");
			}
			else
			{
				// Only selected employees
				$this->db->where("bookings.booking_id IN (SELECT booking_id FROM " . $this->db->dbprefix('employee_bookings') . " WHERE employee_id IN ($employee_ids_str) AND deleted = 0)");
			}
		}
		elseif($include_unassigned == '1')
		{
			// No employees selected, only show unassigned
			$this->db->where("bookings.booking_id NOT IN (SELECT booking_id FROM " . $this->db->dbprefix('employee_bookings') . " WHERE deleted = 0)");
		}
		else
		{
			// No filter applied (show nothing if no employees selected and unassigned is off)
			$this->db->where('1=0');
		}
		
		// Service filter - only apply if specific services are selected
		if(!empty($service_ids) && is_array($service_ids))
		{
			$this->db->where("(items.item_id IN (" . implode(',', array_map('intval', $service_ids)) . ") OR items.item_id IS NULL)");
		}
		
		// Status filter
		if(!empty($statuses) && is_array($statuses))
		{
			$this->db->where_in('bookings.booking_status', $statuses);
		}
		
		$this->db->group_by('bookings.booking_id');
		$this->db->order_by('bookings.booking_datetime', 'ASC');
		
		$bookings = $this->db->get()->result();
		
		// Format events for FullCalendar
		$events = array();
		foreach($bookings as $booking)
		{
			// Get assigned employees
			$this->db->select('people.first_name, people.last_name');
			$this->db->from('employee_bookings');
			$this->db->join('people', 'employee_bookings.employee_id = people.person_id');
			$this->db->where('employee_bookings.booking_id', $booking->booking_id);
			$assigned_employees = $this->db->get()->result();
			
			$employee_names = array();
			foreach($assigned_employees as $emp)
			{
				$employee_names[] = $emp->first_name . ' ' . $emp->last_name;
			}
			
			// Format event
			$event_title = ($booking->first_name ? $booking->first_name . ' ' . $booking->last_name : 'Unknown Customer');
			if(!empty($employee_names))
			{
				$event_title .= ' - ' . implode(', ', $employee_names);
			}
			
			$events[] = array(
				'id' => $booking->booking_id,
				'title' => $event_title,
				'start' => $booking->booking_datetime,
				'end' => date('Y-m-d H:i:s', strtotime($booking->booking_datetime . ' +1 hour')),
				'extendedProps' => array(
					'status' => strtolower($booking->booking_status),
					'customer' => $booking->first_name . ' ' . $booking->last_name,
					'phone' => $booking->phone_number,
					'service' => $booking->service_name,
					'booking_code' => $booking->booking_code
				)
			);
		}
		
		echo json_encode($events);
	}

	/*
	Gets one row for bookings table. Called via AJAX.
	*/
	public function get_row($booking_id)
	{
		$booking = $this->Booking->get_info($booking_id);
		
		if(!empty($booking->booking_id))
		{
			$data_row = $this->xss_clean(get_booking_data_row($booking));
			echo json_encode($data_row);
		}
	}

	/*
	Returns booking table data rows. Called via AJAX.
	*/
	public function search()
	{
		$search = $this->input->get('search');
		$limit  = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort   = $this->input->get('sort');
		$order  = $this->input->get('order');
		
		// Get filter parameters
		$filters = array();
		$filters['status'] = $this->input->get('status');
		$filters['source'] = $this->input->get('source');
		$filters['start_date'] = $this->input->get('start_date');
		$filters['end_date'] = $this->input->get('end_date');
		$filters['employee_id'] = $this->input->get('employee_id');
		
		$bookings = $this->Booking->search($search, $limit, $offset, $sort, $order, $filters);
		$total_rows = $this->Booking->get_found_rows($search, $filters);
		
		$data_rows = array();
		foreach($bookings->result() as $booking)
		{
			$data_rows[] = $this->xss_clean(get_booking_data_row($booking));
		}
		
		echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
	}

	/*
	Display booking form (create/edit modal)
	*/
	public function view($booking_id = -1)
	{
		$data = array();
		$data['booking_info'] = $this->Booking->get_info($booking_id);
		$data['booking_statuses'] = $this->Booking->get_booking_statuses();
		$data['booking_sources'] = $this->Booking->get_booking_sources();
		
		// Get booking items if editing
		if($booking_id != -1)
		{
			$data['booking_items'] = $this->Booking_item->get_items_for_booking($booking_id)->result();
			$data['assigned_employees'] = $this->Employee_booking->get_employees_for_booking($booking_id)->result();
			
			// Get customer name for editing
			if($data['booking_info']->customer_id)
			{
				$customer = $this->Customer->get_info($data['booking_info']->customer_id);
				$data['customer_name'] = $customer->first_name . ' ' . $customer->last_name;
			}
			else
			{
				$data['customer_name'] = '';
			}
		}
		else
		{
			$data['booking_items'] = array();
			$data['assigned_employees'] = array();
			$data['customer_name'] = '';
		}
		
		$this->load->view('bookings/form', $data);
	}

	/*
	Display new booking form for modal (AJAX endpoint - create mode)
	*/
	public function new_modal()
	{
		$data = array();
		$data['booking_info'] = $this->Booking->get_info(-1);
		$data['booking_statuses'] = $this->Booking->get_booking_statuses();
		$data['booking_sources'] = $this->Booking->get_booking_sources();
		$data['booking_items'] = array();
		$data['assigned_employees'] = array();
		$data['customer_name'] = '';
		
		// Load form without header/footer
		$this->load->view('bookings/form_modal', $data);
	}

	/*
	Display booking details for modal (AJAX endpoint - read-only view)
	*/
	public function view_modal($booking_id)
	{
		$data = array();
		$data['booking_info'] = $this->Booking->get_info($booking_id);
		
		// Get booking items
		$data['booking_items'] = $this->Booking_item->get_items_for_booking($booking_id)->result();
		$data['assigned_employees'] = $this->Employee_booking->get_employees_for_booking($booking_id)->result();
		
		// Get customer info
		if($data['booking_info']->customer_id)
		{
			$customer = $this->Customer->get_info($data['booking_info']->customer_id);
			$data['customer_name'] = $customer->first_name . ' ' . $customer->last_name;
			$data['customer_email'] = $customer->email;
			$data['customer_phone'] = $customer->phone_number;
		}
		else
		{
			$data['customer_name'] = 'N/A';
			$data['customer_email'] = '';
			$data['customer_phone'] = '';
		}
		
		// Load read-only view without header/footer
		$this->load->view('bookings/view_modal', $data);
	}

	/*
	Display booking edit form for modal (AJAX endpoint - edit mode)
	*/
	public function edit_modal($booking_id)
	{
		$data = array();
		$data['booking_info'] = $this->Booking->get_info($booking_id);
		$data['booking_statuses'] = $this->Booking->get_booking_statuses();
		$data['booking_sources'] = $this->Booking->get_booking_sources();
		
		// Get booking items
		$data['booking_items'] = $this->Booking_item->get_items_for_booking($booking_id)->result();
		$data['assigned_employees'] = $this->Employee_booking->get_employees_for_booking($booking_id)->result();
		
		// Get customer name
		if($data['booking_info']->customer_id)
		{
			$customer = $this->Customer->get_info($data['booking_info']->customer_id);
			$data['customer_name'] = $customer->first_name . ' ' . $customer->last_name;
		}
		else
		{
			$data['customer_name'] = '';
		}
		
		// Load edit form without header/footer (customer field will be disabled)
		$this->load->view('bookings/form_modal', $data);
	}

	/*
	Save booking (create or update)
	*/
	public function save_booking()
	{
		$booking_id = $this->input->post('booking_id');
		
		// Prepare booking data
		$booking_data = array(
			'customer_id' => $this->input->post('customer_id'),
			'source' => $this->input->post('source'),
			'booking_datetime' => $this->input->post('booking_datetime'),
			'booking_status' => $this->input->post('booking_status'),
			'remarks' => $this->input->post('remarks')
		);
		
		// Get items and calculate total duration
		$item_ids = $this->input->post('item_ids');
		$quantities = $this->input->post('quantities');
		
		if(empty($item_ids) || !is_array($item_ids))
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('bookings_items_required')));
			return;
		}
		
		// Calculate total duration and end time
		$total_duration = 0;
		foreach($item_ids as $index => $item_id)
		{
			$item_config = $this->Item->get_booking_config($item_id);
			if($item_config)
			{
				$total_duration += $item_config->booking_slot_duration;
			}
		}
		
		$start_datetime = new DateTime($booking_data['booking_datetime']);
		$end_datetime = clone $start_datetime;
		$end_datetime->modify("+{$total_duration} minutes");
		$booking_data['booking_end_datetime'] = $end_datetime->format('Y-m-d H:i:s');
		
		// Check business hours if enabled
		if($this->config->item('booking_allow_outside_business_hours') != '1')
		{
			$day_of_week = strtolower($start_datetime->format('l')); // monday, tuesday, etc.
			$business_hours = $this->config->item('business_' . $day_of_week);
			
			if(!empty($business_hours))
			{
				$hours_data = json_decode($business_hours, true);
				
				// Check if business is open on this day
				if(empty($hours_data['open']) || !$hours_data['open'])
				{
					echo json_encode(array(
						'success' => FALSE,
						'message' => $this->lang->line('bookings_outside_business_hours')
					));
					return;
				}
				
				// Check if appointment time is within business hours
				$appointment_time = $start_datetime->format('H:i');
				$appointment_end_time = $end_datetime->format('H:i');
				$start_time = isset($hours_data['start_time']) ? $hours_data['start_time'] : '09:00';
				$end_time = isset($hours_data['end_time']) ? $hours_data['end_time'] : '17:00';
				
				if($appointment_time < $start_time || $appointment_end_time > $end_time)
				{
					echo json_encode(array(
						'success' => FALSE,
						'message' => $this->lang->line('bookings_outside_business_hours') . ' (' . $start_time . ' - ' . $end_time . ')'
					));
					return;
				}
			}
		}
		
		// Check availability for all items
		foreach($item_ids as $item_id)
		{
			if(!$this->Booking->check_availability($item_id, $booking_data['booking_datetime'], $booking_id))
			{
				$item_info = $this->Item->get_info($item_id);
				echo json_encode(array(
					'success' => FALSE, 
					'message' => $this->lang->line('bookings_item_not_available') . ': ' . $item_info->name
				));
				return;
			}
		}
		
		// Check employee conflicts if employees assigned
		$employee_ids = $this->input->post('employee_ids');
		if(!empty($employee_ids) && is_array($employee_ids))
		{
			foreach($employee_ids as $employee_id)
			{
				if(!$this->Booking->check_employee_conflicts(
					$employee_id, 
					$booking_data['booking_datetime'], 
					$booking_data['booking_end_datetime'],
					$booking_id
				))
				{
					$employee_info = $this->Employee->get_info($employee_id);
					echo json_encode(array(
						'success' => FALSE, 
						'message' => $this->lang->line('bookings_employee_conflict') . ': ' . 
							$employee_info->first_name . ' ' . $employee_info->last_name
					));
					return;
				}
			}
		}
		
		// Get old booking status if editing
		$old_status = null;
		if($booking_id)
		{
			$old_booking = $this->Booking->get_info($booking_id);
			$old_status = $old_booking->booking_status;
		}
		
		// Save booking
		if($this->Booking->save($booking_data, $booking_id))
		{
			$final_booking_id = $booking_id ? $booking_id : $booking_data['booking_id'];
			
			// Save booking items
			$this->Booking_item->remove_all_items($final_booking_id);
			foreach($item_ids as $index => $item_id)
			{
				$quantity = isset($quantities[$index]) ? intval($quantities[$index]) : 1;
				
				// Get item price at time of booking
				$item_info = $this->Item->get_info($item_id);
				$unit_price = $item_info ? $item_info->unit_price : 0;
				
				$this->Booking_item->add_item($final_booking_id, $item_id, $quantity, $unit_price);
			}
			
			// Save employee assignments
			if(!empty($employee_ids) && is_array($employee_ids))
			{
				$this->Employee_booking->assign_employees($final_booking_id, $employee_ids);
			}
			else
			{
				$this->Employee_booking->unassign_all_employees($final_booking_id);
			}
			
			// Send notifications
			if(!$booking_id)
			{
				// New booking - send created notification
				$this->_send_booking_notification($final_booking_id, 'booked');
			}
			else if($old_status != $booking_data['booking_status'])
			{
				// Status changed - send appropriate notification
				$new_status = $booking_data['booking_status'];
				if($new_status == 'Confirmed')
				{
					$this->_send_booking_notification($final_booking_id, 'confirmed');
				}
				else if($new_status == 'Cancelled')
				{
					$this->_send_booking_notification($final_booking_id, 'cancelled');
				}
			}
			
			echo json_encode(array(
				'success' => TRUE, 
				'message' => $this->lang->line('bookings_successful_adding'),
				'booking_id' => $final_booking_id
			));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('bookings_error_adding')));
		}
	}

	/*
	Delete booking (soft delete)
	*/
	public function delete()
	{
		$booking_ids = $this->input->post('ids');
		
		if(!empty($booking_ids))
		{
			if($this->Booking->delete_list($booking_ids))
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('bookings_successful_deleted')));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('bookings_cannot_be_deleted')));
			}
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('bookings_none_selected')));
		}
	}

	/*
	Update booking status
	*/
	public function update_status()
	{
		$booking_id = $this->input->post('booking_id');
		$new_status = $this->input->post('status');
		
		$booking_data = array('booking_status' => $new_status);
		
		if($this->Booking->save($booking_data, $booking_id))
		{
			// Send notification based on status
			if(in_array($new_status, array('Confirmed', 'Cancelled')))
			{
				$template_type = strtolower($new_status);
				$this->_send_booking_notification($booking_id, $template_type);
			}
			
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('bookings_status_updated')));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('bookings_status_update_failed')));
		}
	}

	/*
	Check availability for booking
	*/
	public function check_availability()
	{
		$item_id = $this->input->post('item_id');
		$booking_datetime = $this->input->post('booking_datetime');
		$booking_id = $this->input->post('booking_id');
		
		$available = $this->Booking->check_availability($item_id, $booking_datetime, $booking_id);
		
		echo json_encode(array('available' => $available));
	}

	/*
	Suggest customers (autocomplete)
	*/
	public function suggest_customers()
	{
		$term = $this->input->get('term');
		$suggestions = $this->Customer->get_search_suggestions($term, TRUE);
		
		echo json_encode($this->xss_clean($suggestions));
	}

	/*
	Suggest bookable items (autocomplete)
	*/
	public function suggest_items()
	{
		$term = $this->input->get('term');
		
		$this->db->select('item_id, name, booking_slot_duration, max_capacity_per_slot');
		$this->db->from('items');
		$this->db->where('allow_booking', 1);
		$this->db->where('deleted', 0);
		$this->db->group_start();
		$this->db->like('name', $term);
		$this->db->or_like('item_number', $term);
		$this->db->group_end();
		$this->db->limit(25);
		
		$items = $this->db->get()->result();
		
		$suggestions = array();
		foreach($items as $item)
		{
			$suggestions[] = array(
				'value' => $item->item_id,
				'label' => $item->name . ' (' . $item->booking_slot_duration . ' min)'
			);
		}
		
		echo json_encode($this->xss_clean($suggestions));
	}

	/*
	Quick add customer (minimal info for booking)
	*/
	public function quick_add_customer()
	{
		$person_data = array(
			'first_name' => $this->input->post('first_name'),
			'last_name' => $this->input->post('last_name'),
			'phone_number' => $this->input->post('phone_number'),
			'email' => ''
		);
		
		$customer_data = array(
			'company_name' => NULL,
			'account_number' => NULL
		);
		
		if($this->Customer->save_customer($person_data, $customer_data))
		{
			$customer_id = $person_data['person_id'];
			echo json_encode(array('success' => TRUE, 'customer_id' => $customer_id, 'message' => $this->lang->line('customers_successful_adding')));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('customers_error_adding_updating')));
		}
	}

	/*
	View booking details (read-only modal)
	*/
	public function view_details($booking_id)
	{
		$data = array();
		$booking = $this->Booking->get_info($booking_id);
		
		if(!empty($booking->booking_id))
		{
			// Get customer info
			$customer = $this->Customer->get_info($booking->customer_id);
			$data['customer_name'] = $customer->first_name . ' ' . $customer->last_name;
			$data['customer_phone'] = $customer->phone_number;
			
			// Get booking items
			$data['booking_items'] = $this->Booking_item->get_items_for_booking($booking_id)->result();
			
			// Get assigned employees
			$data['assigned_employees'] = $this->Employee_booking->get_employees_for_booking($booking_id)->result();
			
			$data['booking_info'] = $booking;
			$data['booking_statuses'] = $this->Booking->get_booking_statuses();
			$data['booking_sources'] = $this->Booking->get_booking_sources();
			
			$this->load->view('bookings/view_details', $data);
		}
	}

	/*
	Booking settings page
	*/
	public function booking_settings()
	{
		$this->load->model('Message_template');
		
		$data = array();
		$data['booking_statuses'] = $this->Booking->get_booking_statuses();
		$data['message_templates'] = $this->Message_template->get_all()->result();
		
		$this->load->view('bookings/booking_settings', $data);
	}

	/*
	Save booking settings
	*/
	public function save_settings()
	{
		$batch_save_data = array(
			'booking_allow_double_booking' => $this->input->post('booking_allow_double_booking'),
			'booking_max_per_employee' => $this->input->post('booking_max_per_employee'),
			'booking_default_status' => $this->input->post('booking_default_status'),
			'booking_allow_outside_business_hours' => $this->input->post('booking_allow_outside_business_hours'),
			'booking_send_reminders' => $this->input->post('booking_send_reminders'),
			'booking_reminder_1st_hours_before' => $this->input->post('booking_reminder_1st_hours_before'),
			'booking_reminder_1st_template_id' => $this->input->post('booking_reminder_1st_template_id'),
			'booking_reminder_2nd_hours_before' => $this->input->post('booking_reminder_2nd_hours_before'),
			'booking_reminder_2nd_template_id' => $this->input->post('booking_reminder_2nd_template_id'),
			'booking_calendar_min_time' => $this->input->post('booking_calendar_min_time'),
			'booking_calendar_max_time' => $this->input->post('booking_calendar_max_time'),
			'booking_notify_booked_template_id' => $this->input->post('booking_notify_booked_template_id'),
			'booking_notify_confirmed_template_id' => $this->input->post('booking_notify_confirmed_template_id'),
			'booking_notify_cancelled_template_id' => $this->input->post('booking_notify_cancelled_template_id')
		);
		
		$result = $this->Appconfig->batch_save($batch_save_data);
		$success = $result ? TRUE : FALSE;
		
		echo json_encode(array('success' => $success, 'message' => $this->lang->line('bookings_settings_saved')));
	}

	/*
	Send booking notification via SMS
	*/
	private function _send_booking_notification($booking_id, $template_type)
	{
		$this->load->model('Message_template');
		$this->load->model('Message');
		
		// Get booking info
		$booking = $this->Booking->get_info($booking_id);
		if(empty($booking->booking_id))
		{
			return FALSE;
		}
		
		// Get customer info
		$customer = $this->Customer->get_info($booking->customer_id);
		
		// Get booking items
		$items = $this->Booking_item->get_items_for_booking($booking_id)->result();
		$item_names = array();
		foreach($items as $item)
		{
			$item_names[] = $item->name;
		}
		
		// Get assigned employees
		$employee_names = $this->Employee_booking->get_employee_names($booking_id);
		
		// Get template ID from config
		$template_id_key = 'booking_notify_' . $template_type . '_template_id';
		$template_id = $this->config->item($template_id_key);
		
		if(empty($template_id))
		{
			return FALSE;
		}
		
		// Get template from database
		$template = $this->Message_template->get_info($template_id);
		
		if(empty($template->template_id) || $template->template_id == -1)
		{
			return FALSE;
		}
		
		// Prepare placeholder data
		$placeholder_data = array(
			'customer_name' => $customer->first_name . ' ' . $customer->last_name,
			'booking_code' => $booking->booking_code,
			'booking_datetime' => to_datetime(strtotime($booking->booking_datetime)),
			'item_name' => implode(', ', $item_names),
			'employee_names' => $employee_names,
			'company_name' => $this->config->item('company'),
			'phone_number' => $customer->phone_number,
			'email' => $customer->email
		);
		
		// Replace placeholders in template
		$message = $this->Message_template->replace_placeholders($template->content, $placeholder_data);
		
		// Send SMS if customer has phone number
		if(!empty($customer->phone_number))
		{
			// Save message to database
			$message_data = array(
				'recipient_name' => $customer->first_name . ' ' . $customer->last_name,
				'recipient_phone' => $customer->phone_number,
				'message_content' => $message,
				'message_type' => 'sms',
				'source_module' => 'booking',
				'template_id' => $template_id,
				'status' => 'pending'
			);
			
			$message_id = $this->Message->save($message_data);
			
			// Send SMS
			$response = $this->sms_lib->sendSMS($customer->phone_number, $message);
			
			// Update message status
			if($response)
			{
				$this->Message->save(array(
					'status' => 'sent',
					'sent_at' => date('Y-m-d H:i:s')
				), $message_id);
				
				return TRUE;
			}
			else
			{
				$this->Message->save(array(
					'status' => 'failed',
					'error_message' => 'SMS sending failed'
				), $message_id);
				
				return FALSE;
			}
		}
		
		return FALSE;
	}

}
?>
