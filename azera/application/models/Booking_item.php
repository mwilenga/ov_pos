<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Booking_item class
 */

class Booking_item extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*
	Add item to booking
	*/
	public function add_item($booking_id, $item_id, $quantity = 1, $unit_price = 0)
	{
		$data = array(
			'booking_id' => $booking_id,
			'item_id' => $item_id,
			'quantity' => $quantity,
			'unit_price' => $unit_price,
			'created_on' => date('Y-m-d H:i:s'),
			'created_by' => $this->session->userdata('person_id')
		);

		return $this->db->insert('booking_items', $data);
	}

	/*
	Get all items for a booking
	*/
	public function get_items_for_booking($booking_id)
	{
		$this->db->select('booking_items.*, items.name, booking_items.unit_price, items.booking_slot_duration, items.max_capacity_per_slot');
		$this->db->from('booking_items');
		$this->db->join('items', 'booking_items.item_id = items.item_id');
		$this->db->where('booking_items.booking_id', $booking_id);
		$this->db->where('booking_items.deleted', 0);

		return $this->db->get();
	}

	/*
	Calculate total duration for booking based on items
	*/
	public function calculate_total_duration($booking_id)
	{
		$this->db->select_sum('items.booking_slot_duration');
		$this->db->from('booking_items');
		$this->db->join('items', 'booking_items.item_id = items.item_id');
		$this->db->where('booking_items.booking_id', $booking_id);
		$this->db->where('booking_items.deleted', 0);
		
		$result = $this->db->get()->row();
		
		return $result ? intval($result->booking_slot_duration) : 0;
	}

	/*
	Remove item from booking (soft delete)
	*/
	public function remove_item($booking_id, $item_id)
	{
		$this->db->where('booking_id', $booking_id);
		$this->db->where('item_id', $item_id);

		return $this->db->update('booking_items', array('deleted' => 1));
	}

	/*
	Remove all items from booking (soft delete)
	*/
	public function remove_all_items($booking_id)
	{
		$this->db->where('booking_id', $booking_id);

		return $this->db->update('booking_items', array('deleted' => 1));
	}

	/*
	Update item quantity
	*/
	public function update_quantity($booking_id, $item_id, $quantity)
	{
		$this->db->where('booking_id', $booking_id);
		$this->db->where('item_id', $item_id);

		return $this->db->update('booking_items', array(
			'quantity' => $quantity,
			'updated_on' => date('Y-m-d H:i:s'),
			'updated_by' => $this->session->userdata('person_id')
		));
	}

	/*
	Check if item is in booking
	*/
	public function item_in_booking($booking_id, $item_id)
	{
		$this->db->from('booking_items');
		$this->db->where('booking_id', $booking_id);
		$this->db->where('item_id', $item_id);
		$this->db->where('deleted', 0);

		return ($this->db->count_all_results() > 0);
	}

	/*
	Get bookings for a specific item
	*/
	public function get_bookings_for_item($item_id, $start_date = NULL, $end_date = NULL)
	{
		$this->db->select('bookings.*, booking_items.quantity');
		$this->db->from('booking_items');
		$this->db->join('bookings', 'booking_items.booking_id = bookings.booking_id');
		$this->db->where('booking_items.item_id', $item_id);
		$this->db->where('booking_items.deleted', 0);
		$this->db->where('bookings.deleted', 0);

		if($start_date)
		{
			$this->db->where('bookings.booking_datetime >=', $start_date);
		}

		if($end_date)
		{
			$this->db->where('bookings.booking_datetime <=', $end_date);
		}

		$this->db->order_by('bookings.booking_datetime', 'ASC');

		return $this->db->get();
	}
}
?>
