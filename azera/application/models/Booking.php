<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Booking class
 */

class Booking extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*
	Determines if a given booking_id exists
	*/
	public function exists($booking_id)
	{
		$this->db->from('bookings');
		$this->db->where('booking_id', $booking_id);
		$this->db->where('deleted', 0);

		return ($this->db->get()->num_rows() == 1);
	}

	/*
	Checks if booking code exists
	*/
	public function check_booking_code_exists($booking_code, $booking_id = '')
	{
		$this->db->from('bookings');
		$this->db->where('booking_code', $booking_code);
		$this->db->where('deleted', 0);

		if(!empty($booking_id))
		{
			$this->db->where('booking_id !=', $booking_id);
		}

		return ($this->db->get()->num_rows() >= 1);
	}

	/*
	Gets total of rows
	*/
	public function get_total_rows()
	{
		$this->db->from('bookings');
		$this->db->where('deleted', 0);

		return $this->db->count_all_results();
	}

	/*
	Returns all the bookings
	*/
	public function get_all($rows = 0, $limit_from = 0)
	{
		$this->db->from('bookings');
		$this->db->join('customers', 'bookings.customer_id = customers.person_id');
		$this->db->join('people', 'customers.person_id = people.person_id');
		$this->db->where('bookings.deleted', 0);
		$this->db->order_by('booking_datetime', 'DESC');

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/*
	Gets information about a particular booking
	*/
	public function get_info($booking_id)
	{
		$this->db->from('bookings');
		$this->db->where('booking_id', $booking_id);
		$query = $this->db->get();

		if($query->num_rows() == 1)
		{
			return $query->row();
		}
		else
		{
			$obj = new stdClass();
			foreach($this->db->list_fields('bookings') as $field)
			{
				$obj->$field = '';
			}
			return $obj;
		}
	}

	/*
	Get bookings by customer
	*/
	public function get_by_customer($customer_id, $rows = 0, $limit_from = 0)
	{
		$this->db->from('bookings');
		$this->db->where('customer_id', $customer_id);
		$this->db->where('deleted', 0);
		$this->db->order_by('booking_datetime', 'DESC');

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/*
	Get bookings by date range
	*/
	public function get_by_date_range($start_date, $end_date, $rows = 0, $limit_from = 0)
	{
		$this->db->from('bookings');
		$this->db->where('booking_datetime >=', $start_date);
		$this->db->where('booking_datetime <=', $end_date);
		$this->db->where('deleted', 0);
		$this->db->order_by('booking_datetime', 'ASC');

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/*
	Get bookings by status
	*/
	public function get_by_status($status, $rows = 0, $limit_from = 0)
	{
		$this->db->from('bookings');
		$this->db->where('booking_status', $status);
		$this->db->where('deleted', 0);
		$this->db->order_by('booking_datetime', 'ASC');

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/*
	Generate unique booking code
	*/
	public function generate_booking_code()
	{
		$date = date('Ymd');
		$prefix = 'BK-' . $date . '-';
		
		// Get the last booking code for today
		$this->db->select('booking_code');
		$this->db->from('bookings');
		$this->db->like('booking_code', $prefix);
		$this->db->order_by('booking_id', 'DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0)
		{
			$last_code = $query->row()->booking_code;
			$last_number = intval(substr($last_code, -4));
			$new_number = $last_number + 1;
		}
		else
		{
			$new_number = 1;
		}

		$booking_code = $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);

		// Ensure uniqueness
		while($this->check_booking_code_exists($booking_code))
		{
			$new_number++;
			$booking_code = $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);
		}

		return $booking_code;
	}

	/*
	Get available booking statuses
	*/
	public function get_booking_statuses()
	{
		return array(
			'Pending' => 'Pending',
			'Confirmed' => 'Confirmed',
			'Cancelled' => 'Cancelled',
			'Completed' => 'Completed',
			'No-show' => 'No-show'
		);
	}

	/*
	Get available booking sources
	*/
	public function get_booking_sources()
	{
		return array(
			'WhatsApp' => 'WhatsApp',
			'Phone' => 'Phone',
			'Social Media' => 'Social Media',
			'Email' => 'Email',
			'Website' => 'Website',
			'Web Portal' => 'Web Portal'
		);
	}

	/*
	Check slot availability for an item
	*/
	public function check_availability($item_id, $booking_datetime, $exclude_booking_id = NULL)
	{
		// Get item capacity
		$this->db->select('max_capacity_per_slot');
		$this->db->from('items');
		$this->db->where('item_id', $item_id);
		$item = $this->db->get()->row();

		if(!$item)
		{
			return FALSE;
		}

		// Count existing bookings for this item at this time
		$this->db->from('bookings');
		$this->db->join('booking_items', 'bookings.booking_id = booking_items.booking_id');
		$this->db->where('booking_items.item_id', $item_id);
		$this->db->where('bookings.booking_datetime', $booking_datetime);
		$this->db->where('bookings.booking_status !=', 'Cancelled');
		$this->db->where('bookings.deleted', 0);
		$this->db->where('booking_items.deleted', 0);

		if($exclude_booking_id)
		{
			$this->db->where('bookings.booking_id !=', $exclude_booking_id);
		}

		$count = $this->db->count_all_results();

		return ($count < $item->max_capacity_per_slot);
	}

	/*
	Check employee conflicts
	*/
	public function check_employee_conflicts($employee_id, $booking_datetime, $booking_end_datetime, $exclude_booking_id = NULL)
	{
		// Check if double booking is allowed
		$allow_double_booking = $this->config->item('booking_allow_double_booking');

		if($allow_double_booking == '1')
		{
			// Check max bookings per employee
			$max_bookings = intval($this->config->item('booking_max_per_employee'));
			
			$this->db->from('bookings');
			$this->db->join('employee_bookings', 'bookings.booking_id = employee_bookings.booking_id');
			$this->db->where('employee_bookings.employee_id', $employee_id);
			$this->db->group_start();
			$this->db->where('bookings.booking_datetime <', $booking_end_datetime);
			$this->db->where('bookings.booking_end_datetime >', $booking_datetime);
			$this->db->group_end();
			$this->db->where('bookings.booking_status !=', 'Cancelled');
			$this->db->where('bookings.deleted', 0);
			$this->db->where('employee_bookings.deleted', 0);

			if($exclude_booking_id)
			{
				$this->db->where('bookings.booking_id !=', $exclude_booking_id);
			}

			$count = $this->db->count_all_results();

			return ($count < $max_bookings);
		}
		else
		{
			// No double booking allowed
			$this->db->from('bookings');
			$this->db->join('employee_bookings', 'bookings.booking_id = employee_bookings.booking_id');
			$this->db->where('employee_bookings.employee_id', $employee_id);
			$this->db->group_start();
			$this->db->where('bookings.booking_datetime <', $booking_end_datetime);
			$this->db->where('bookings.booking_end_datetime >', $booking_datetime);
			$this->db->group_end();
			$this->db->where('bookings.booking_status !=', 'Cancelled');
			$this->db->where('bookings.deleted', 0);
			$this->db->where('employee_bookings.deleted', 0);

			if($exclude_booking_id)
			{
				$this->db->where('bookings.booking_id !=', $exclude_booking_id);
			}

			return ($this->db->count_all_results() == 0);
		}
	}

	/*
	Inserts or updates a booking
	*/
	public function save(&$booking_data, $booking_id = FALSE)
	{
		if(!$booking_id || !$this->exists($booking_id))
		{
			// Generate booking code if not provided
			if(empty($booking_data['booking_code']))
			{
				$booking_data['booking_code'] = $this->generate_booking_code();
			}

			$booking_data['created_on'] = date('Y-m-d H:i:s');
			$booking_data['created_by'] = $this->session->userdata('person_id');

			if($this->db->insert('bookings', $booking_data))
			{
				$booking_data['booking_id'] = $this->db->insert_id();
				return TRUE;
			}

			return FALSE;
		}

		$booking_data['updated_on'] = date('Y-m-d H:i:s');
		$booking_data['updated_by'] = $this->session->userdata('person_id');

		$this->db->where('booking_id', $booking_id);

		return $this->db->update('bookings', $booking_data);
	}

	/*
	Deletes one booking (soft delete)
	*/
	public function delete($booking_id)
	{
		$this->db->where('booking_id', $booking_id);

		return $this->db->update('bookings', array('deleted' => 1));
	}

	/*
	Deletes a list of bookings (soft delete)
	*/
	public function delete_list($booking_ids)
	{
		$this->db->where_in('booking_id', $booking_ids);

		return $this->db->update('bookings', array('deleted' => 1));
	}

	/*
	Search bookings
	*/
	public function search($search, $rows = 0, $limit_from = 0, $sort = 'booking_datetime', $order = 'DESC', $filters = array())
	{
		$this->db->select('bookings.*');
		$this->db->from('bookings');
		$this->db->join('customers', 'bookings.customer_id = customers.person_id');
		$this->db->join('people', 'customers.person_id = people.person_id');
		
		// Join booking_items and items for service search
		$this->db->join('booking_items', 'bookings.booking_id = booking_items.booking_id AND booking_items.deleted = 0', 'left');
		$this->db->join('items', 'booking_items.item_id = items.item_id', 'left');
		
		$this->db->where('bookings.deleted', 0);

		// Apply search
		if(!empty($search))
		{
			$this->db->group_start();
			$this->db->like('bookings.booking_code', $search);
			$this->db->or_like('people.first_name', $search);
			$this->db->or_like('people.last_name', $search);
			$this->db->or_like('people.phone_number', $search);
			$this->db->or_like('people.email', $search);
			$this->db->or_like('items.name', $search);
			$this->db->or_like('items.item_number', $search);
			$this->db->group_end();
		}
		
		// Group by booking_id to avoid duplicates from multiple items
		$this->db->group_by('bookings.booking_id');

		// Apply filters
		if(!empty($filters['status']))
		{
			$this->db->where('bookings.booking_status', $filters['status']);
		}

		if(!empty($filters['source']))
		{
			$this->db->where('bookings.source', $filters['source']);
		}

		if(!empty($filters['start_date']))
		{
			$this->db->where('bookings.booking_datetime >=', $filters['start_date'] . ' 00:00:00');
		}

		if(!empty($filters['end_date']))
		{
			$this->db->where('bookings.booking_datetime <=', $filters['end_date'] . ' 23:59:59');
		}

		if(!empty($filters['employee_id']))
		{
			if($filters['employee_id'] === 'unassigned')
			{
				// Show only bookings without assigned employees
				$this->db->where("bookings.booking_id NOT IN (SELECT booking_id FROM " . $this->db->dbprefix('employee_bookings') . " WHERE deleted = 0)");
			}
			else
			{
				// Show bookings for specific employee
				$this->db->join('employee_bookings', 'bookings.booking_id = employee_bookings.booking_id');
				$this->db->where('employee_bookings.employee_id', $filters['employee_id']);
				$this->db->where('employee_bookings.deleted', 0);
			}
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
		$this->db->from('bookings');
		$this->db->join('customers', 'bookings.customer_id = customers.person_id');
		$this->db->join('people', 'customers.person_id = people.person_id');
		$this->db->where('bookings.deleted', 0);

		// Apply search
		if(!empty($search))
		{
			$this->db->group_start();
			$this->db->like('bookings.booking_code', $search);
			$this->db->or_like('people.first_name', $search);
			$this->db->or_like('people.last_name', $search);
			$this->db->or_like('people.phone_number', $search);
			$this->db->or_like('people.email', $search);
			$this->db->group_end();
		}

		// Apply filters
		if(!empty($filters['status']))
		{
			$this->db->where('bookings.booking_status', $filters['status']);
		}

		if(!empty($filters['source']))
		{
			$this->db->where('bookings.source', $filters['source']);
		}

		if(!empty($filters['start_date']))
		{
			$this->db->where('bookings.booking_datetime >=', $filters['start_date'] . ' 00:00:00');
		}

		if(!empty($filters['end_date']))
		{
			$this->db->where('bookings.booking_datetime <=', $filters['end_date'] . ' 23:59:59');
		}

		if(!empty($filters['employee_id']))
		{
			if($filters['employee_id'] === 'unassigned')
			{
				// Show only bookings without assigned employees
				$this->db->where("bookings.booking_id NOT IN (SELECT booking_id FROM " . $this->db->dbprefix('employee_bookings') . " WHERE deleted = 0)");
			}
			else
			{
				// Show bookings for specific employee
				$this->db->join('employee_bookings', 'bookings.booking_id = employee_bookings.booking_id');
				$this->db->where('employee_bookings.employee_id', $filters['employee_id']);
				$this->db->where('employee_bookings.deleted', 0);
			}
		}

		return $this->db->count_all_results();
	}
}
?>
