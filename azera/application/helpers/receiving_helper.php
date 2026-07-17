<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Receivings helper functions
 */

/*
Get the html data row for the receiving
*/
function get_receiving_data_row($receiving)
{
	$CI =& get_instance();
	
	$controller_name = $CI->uri->segment(1);

	// Handle both object and array formats
	if(is_object($receiving))
	{
		$receiving_id = $receiving->receiving_id;
		$receiving_time = $receiving->receiving_time;
		$supplier = !empty($receiving->supplier_name) ? $receiving->supplier_name : $receiving->supplier;
		$payment_type = $receiving->payment_type;
		$reference = $receiving->reference;
		$payment_amount = $receiving->payment_amount;
		$total = $receiving->total;
		$employee = isset($receiving->employee) ? $receiving->employee : '';
		// Get transaction type from the database
		$receiving_mode_value = isset($receiving->receiving_mode) ? $receiving->receiving_mode : RECEIVING_MODE_RECEIVE;
		
		// Map numeric values to string modes for display
		switch($receiving_mode_value) {
			case RECEIVING_MODE_RECEIVE:
				$receiving_mode = 'receive';
				break;
			case RECEIVING_MODE_RETURN:
				$receiving_mode = 'return';
				break;
			case RECEIVING_MODE_REQUISITION:
				$receiving_mode = 'requisition';
				break;
			default:
				$receiving_mode = 'receive';
				break;
		}
	}
	else
	{
		$receiving_id = $receiving['receiving_id'];
		$receiving_time = $receiving['receiving_time'];
		$supplier = !empty($receiving['supplier_name']) ? $receiving['supplier_name'] : $receiving['supplier'];
		$payment_type = $receiving['payment_type'];
		$reference = $receiving['reference'];
		$payment_amount = $receiving['payment_amount'];
		$total = $receiving['total'];
		$employee = isset($receiving['employee']) ? $receiving['employee'] : '';
		// Get transaction type from the database
		$receiving_mode_value = isset($receiving['receiving_mode']) ? $receiving['receiving_mode'] : RECEIVING_MODE_RECEIVE;
		
		// Map numeric values to string modes for display
		switch($receiving_mode_value) {
			case RECEIVING_MODE_RECEIVE:
				$receiving_mode = 'receive';
				break;
			case RECEIVING_MODE_RETURN:
				$receiving_mode = 'return';
				break;
			case RECEIVING_MODE_REQUISITION:
				$receiving_mode = 'requisition';
				break;
			default:
				$receiving_mode = 'receive';
				break;
		}
	}

	// Calculate balance (Receiving Amount - Payment Amount)
	$balance = bcsub($total, $payment_amount, 2);
	
	// Get the proper transaction type text based on receiving_mode
	switch($receiving_mode)
	{
		case 'receive':
			$transaction_type = $CI->lang->line('receivings_type_receiving');
			break;
		case 'return':
			$transaction_type = $CI->lang->line('receivings_type_return');
			break;
		case 'requisition':
			$transaction_type = $CI->lang->line('receivings_type_requisition');
			break;
		default:
			$transaction_type = $receiving_mode;
			break;
	}
	
	$row = array (
		'receiving_id' => $receiving_id,
		'receiving_date' => to_datetime(strtotime($receiving_time)),
		'supplier' => $supplier,
		'employee' => $employee,
		'transaction_type' => $transaction_type,
		'payment_type' => $payment_type,
		'total' => to_currency($total),
		'payment_amount' => to_currency($payment_amount),
		'balance' => to_currency($balance),
		'reference' => $reference,
		'receipt' => anchor($controller_name."/receipt/$receiving_id", '<span class="glyphicon glyphicon-usd"></span>',
			array('title' => $CI->lang->line('receivings_show_receipt'))
		),
		'edit' => anchor($controller_name."/edit/$receiving_id", '<span class="glyphicon glyphicon-edit"></span>',
			array('class' => 'modal-dlg print_hide', 'data-btn-delete' => $CI->lang->line('common_delete'), 'data-btn-submit' => $CI->lang->line('common_submit'), 'title' => $CI->lang->line($controller_name.'_update'))
		)
	);

	return $row;
}

/*
Get the receivings payments summary
*/
function get_receivings_manage_payments_summary($payment_summary)
{
	$CI =& get_instance();

	$table = '<div id="report_summary">';
	$total_payments = 0;

	// Display each payment type and amount
	if(isset($payment_summary['payments']) && is_array($payment_summary['payments']))
	{
		foreach($payment_summary['payments'] as $payment)
		{
			if(isset($payment['payment_amount']) && isset($payment['payment_type']))
			{
				$amount = $payment['payment_amount'];
				$total_payments = bcadd($total_payments, $amount);
				$table .= '<div class="summary_row">' . $payment['payment_type'] . ': ' . to_currency($amount) . '</div>';
			}
		}
	}

	// Get total receivings amount
	$receiving_total = isset($payment_summary['receiving_total']) ? $payment_summary['receiving_total'] : 0;
	
	// Calculate unpaid amount (difference between total receivings and total payments)
	$unpaid_amount = bcsub($receiving_total, $total_payments);

	// Add summary information with clear headings
	$table .= '<div class="summary_row total-row">' . $CI->lang->line('receivings_total') . ': ' . to_currency($receiving_total) . '</div>';
	$table .= '<div class="summary_row total-row">' . $CI->lang->line('sales_payments_total') . ': ' . to_currency($total_payments) . '</div>';
	$table .= '<div class="summary_row total-row unpaid-row">' . $CI->lang->line('receivings_unpaid') . ': ' . to_currency($unpaid_amount) . '</div>';
	
	$table .= '</div>';

	return $table;
}
