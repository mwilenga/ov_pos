<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Bookings helper functions
 */

/*
Get table headers for bookings manage table
*/
function get_booking_manage_table_headers()
{
	$CI =& get_instance();
	
	$headers = array(
		array('booking_code' => $CI->lang->line('bookings_booking_code')),
		array('customer_name' => $CI->lang->line('bookings_customer')),
		array('booking_datetime' => $CI->lang->line('bookings_date_time')),
		array('items' => $CI->lang->line('bookings_services'), 'sortable' => FALSE),
		array('employees' => $CI->lang->line('bookings_assigned_employees'), 'sortable' => FALSE),
		array('source' => $CI->lang->line('bookings_source')),
		array('booking_status' => $CI->lang->line('bookings_status'), 'escape' => FALSE),
		array('actions' => $CI->lang->line('common_actions'), 'sortable' => FALSE, 'escape' => FALSE)
	);
	
	return transform_headers($headers);
}

/*
Get the html data row for a booking
*/
function get_booking_data_row($booking)
{
	$CI =& get_instance();
	
	// Load models
	$CI->load->model('Booking_item');
	$CI->load->model('Employee_booking');
	$CI->load->model('Customer');
	
	// Get customer info
	$customer = $CI->Customer->get_info($booking->customer_id);
	$customer_name = htmlspecialchars($customer->first_name . ' ' . $customer->last_name);
	
	// Get booking items
	$items_result = $CI->Booking_item->get_items_for_booking($booking->booking_id);
	$item_names = array();
	foreach($items_result->result() as $item)
	{
		$item_names[] = htmlspecialchars($item->name);
	}
	$items_display = implode(', ', $item_names);
	
	// Get assigned employees
	$employees_result = $CI->Employee_booking->get_employees_for_booking($booking->booking_id);
	$employee_names = array();
	foreach($employees_result->result() as $employee)
	{
		$employee_names[] = htmlspecialchars($employee->first_name . ' ' . $employee->last_name);
	}
	$employees_display = !empty($employee_names) ? implode(', ', $employee_names) : '-';
	
	// Format datetime
	$datetime_display = date('M d, Y h:i A', strtotime($booking->booking_datetime));
	
	// Status badge
	$status_class = '';
	switch($booking->booking_status)
	{
		case 'Confirmed':
			$status_class = 'success';
			break;
		case 'Pending':
			$status_class = 'warning';
			break;
		case 'Cancelled':
			$status_class = 'danger';
			break;
		case 'Completed':
			$status_class = 'info';
			break;
		case 'No-show':
			$status_class = 'default';
			break;
		default:
			$status_class = 'default';
	}
	
	$status_display = '<span class="label label-' . $status_class . '">' . htmlspecialchars($booking->booking_status) . '</span>';
	
	// Actions
	$actions = '<div class="btn-group btn-group-xs">';
	$actions .= '<a class="btn btn-success btn-sm modal-dlg modal-dlg-70" 
		data-href="' . site_url('bookings/view_details/' . $booking->booking_id) . '" 
		title="' . htmlspecialchars($CI->lang->line('bookings_view')) . '">
		<span class="glyphicon glyphicon-eye-open"></span></a>';
	$actions .= '<a class="btn btn-info btn-sm modal-dlg modal-dlg-90" 
		data-btn-submit="' . htmlspecialchars($CI->lang->line('common_submit')) . '" 
		data-href="' . site_url('bookings/edit_modal/' . $booking->booking_id) . '" 
		title="' . htmlspecialchars($CI->lang->line('bookings_update')) . '">
		<span class="glyphicon glyphicon-edit"></span></a>';
	$actions .= '</div>';
	
	return array(
		'booking_id' => $booking->booking_id,
		'booking_code' => htmlspecialchars($booking->booking_code),
		'customer_name' => $customer_name,
		'booking_datetime' => $datetime_display,
		'items' => $items_display,
		'employees' => $employees_display,
		'source' => htmlspecialchars($booking->source),
		'booking_status' => $status_display,
		'actions' => $actions
	);
}
?>
