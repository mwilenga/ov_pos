<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Employee_booking class
 */

class Employee_booking extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*
	Assign employee to booking
	*/
	public function assign_employee($booking_id, $employee_id)
	{
		// Check if already assigned
		if($this->is_employee_assigned($booking_id, $employee_id))
		{
			return TRUE;
		}

		$data = array(
			'booking_id' => $booking_id,
			'employee_id' => $employee_id,
			'created_on' => date('Y-m-d H:i:s'),
			'created_by' => $this->session->userdata('person_id')
		);

		return $this->db->insert('employee_bookings', $data);
	}

	/*
	Unassign employee from booking (soft delete)
	*/
	public function unassign_employee($booking_id, $employee_id)
	{
		$this->db->where('booking_id', $booking_id);
		$this->db->where('employee_id', $employee_id);

		return $this->db->update('employee_bookings', array(
			'deleted' => 1,
			'updated_on' => date('Y-m-d H:i:s'),
			'updated_by' => $this->session->userdata('person_id')
		));
	}

	/*
	Unassign all employees from booking (soft delete)
	*/
	public function unassign_all_employees($booking_id)
	{
		$this->db->where('booking_id', $booking_id);

		return $this->db->update('employee_bookings', array(
			'deleted' => 1,
			'updated_on' => date('Y-m-d H:i:s'),
			'updated_by' => $this->session->userdata('person_id')
		));
	}

	/*
	Get all employees assigned to a booking
	*/
	public function get_employees_for_booking($booking_id)
	{
		$this->db->select('employee_bookings.*, people.first_name, people.last_name, people.email, people.phone_number');
		$this->db->from('employee_bookings');
		$this->db->join('employees', 'employee_bookings.employee_id = employees.person_id');
		$this->db->join('people', 'employees.person_id = people.person_id');
		$this->db->where('employee_bookings.booking_id', $booking_id);
		$this->db->where('employee_bookings.deleted', 0);

		return $this->db->get();
	}

	/*
	Get all bookings for an employee
	*/
	public function get_bookings_for_employee($employee_id, $start_date = NULL, $end_date = NULL, $status = NULL)
	{
		$this->db->select('bookings.*, employee_bookings.employee_booking_id, people.first_name, people.last_name');
		$this->db->from('employee_bookings');
		$this->db->join('bookings', 'employee_bookings.booking_id = bookings.booking_id');
		$this->db->join('customers', 'bookings.customer_id = customers.person_id');
		$this->db->join('people', 'customers.person_id = people.person_id');
		$this->db->where('employee_bookings.employee_id', $employee_id);
		$this->db->where('employee_bookings.deleted', 0);
		$this->db->where('bookings.deleted', 0);

		if($start_date)
		{
			$this->db->where('bookings.booking_datetime >=', $start_date);
		}

		if($end_date)
		{
			$this->db->where('bookings.booking_datetime <=', $end_date);
		}

		if($status)
		{
			$this->db->where('bookings.booking_status', $status);
		}

		$this->db->order_by('bookings.booking_datetime', 'ASC');

		return $this->db->get();
	}

	/*
	Check if employee is assigned to booking
	*/
	public function is_employee_assigned($booking_id, $employee_id)
	{
		$this->db->from('employee_bookings');
		$this->db->where('booking_id', $booking_id);
		$this->db->where('employee_id', $employee_id);
		$this->db->where('deleted', 0);

		return ($this->db->count_all_results() > 0);
	}

	/*
	Get employee count for booking
	*/
	public function get_employee_count($booking_id)
	{
		$this->db->from('employee_bookings');
		$this->db->where('booking_id', $booking_id);
		$this->db->where('deleted', 0);

		return $this->db->count_all_results();
	}

	/*
	Get employee names as comma-separated string
	*/
	public function get_employee_names($booking_id)
	{
		$this->db->select('people.first_name, people.last_name');
		$this->db->from('employee_bookings');
		$this->db->join('employees', 'employee_bookings.employee_id = employees.person_id');
		$this->db->join('people', 'employees.person_id = people.person_id');
		$this->db->where('employee_bookings.booking_id', $booking_id);
		$this->db->where('employee_bookings.deleted', 0);

		$result = $this->db->get();
		$names = array();

		foreach($result->result() as $row)
		{
			$names[] = $row->first_name . ' ' . $row->last_name;
		}

		return implode(', ', $names);
	}

	/*
	Bulk assign employees to booking
	*/
	public function assign_employees($booking_id, $employee_ids)
	{
		// First, unassign all current employees
		$this->unassign_all_employees($booking_id);

		// Then assign new employees
		if(empty($employee_ids))
		{
			return TRUE;
		}

		$success = TRUE;
		foreach($employee_ids as $employee_id)
		{
			if(!$this->assign_employee($booking_id, $employee_id))
			{
				$success = FALSE;
			}
		}

		return $success;
	}

	/*
	Get employee bookings count for a specific date/time range
	*/
	public function get_employee_booking_count($employee_id, $start_datetime, $end_datetime, $exclude_booking_id = NULL)
	{
		$this->db->from('employee_bookings');
		$this->db->join('bookings', 'employee_bookings.booking_id = bookings.booking_id');
		$this->db->where('employee_bookings.employee_id', $employee_id);
		$this->db->group_start();
		$this->db->where('bookings.booking_datetime <', $end_datetime);
		$this->db->where('bookings.booking_end_datetime >', $start_datetime);
		$this->db->group_end();
		$this->db->where('bookings.booking_status !=', 'Cancelled');
		$this->db->where('bookings.deleted', 0);
		$this->db->where('employee_bookings.deleted', 0);

		if($exclude_booking_id)
		{
			$this->db->where('bookings.booking_id !=', $exclude_booking_id);
		}

		return $this->db->count_all_results();
	}
}
?>
