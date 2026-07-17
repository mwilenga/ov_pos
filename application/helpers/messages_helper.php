<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Get table headers for messages management page
 */
function get_message_manage_table_headers()
{
	$CI =& get_instance();
	
	$headers = array(
		array('recipient_name' => $CI->lang->line('messages_recipient'), 'sortable' => TRUE),
		array('recipient_phone' => $CI->lang->line('messages_phone'), 'sortable' => TRUE),
		array('message_content' => $CI->lang->line('messages_content'), 'sortable' => FALSE),
		array('source_module' => $CI->lang->line('messages_source'), 'sortable' => TRUE, 'escape' => FALSE),
		array('template_name' => $CI->lang->line('messages_template'), 'sortable' => TRUE),
		array('status' => $CI->lang->line('messages_status'), 'sortable' => TRUE, 'escape' => FALSE),
		array('sent_at' => $CI->lang->line('messages_sent_at'), 'sortable' => TRUE)
	);
	
	return transform_headers($headers);
}

/**
 * Get data row for message table
 */
function get_message_data_row($message, $controller)
{
	$CI =& get_instance();
	
	// Status badge
	$status_class = '';
	switch($message->status)
	{
		case 'sent':
			$status_class = 'success';
			break;
		case 'failed':
			$status_class = 'danger';
			break;
		case 'pending':
			$status_class = 'warning';
			break;
	}
	
	$status_badge = '<span class="label label-' . $status_class . '">' . 
		htmlspecialchars(ucfirst($message->status)) . '</span>';
	
	// Truncate message content for display
	$content_preview = strlen($message->message_content) > 50 
		? substr($message->message_content, 0, 50) . '...' 
		: $message->message_content;
	
	// Source module badge
	$source_module = $message->source_module ? ucfirst($message->source_module) : '-';
	$source_badge = $message->source_module 
		? '<span class="label label-info">' . htmlspecialchars($source_module) . '</span>' 
		: '-';
	
	// Template name
	$template_name = $message->template_name ? htmlspecialchars($message->template_name) : '-';
	
	return array(
		'recipient_name' => htmlspecialchars($message->recipient_name ? $message->recipient_name : '-'),
		'recipient_phone' => htmlspecialchars($message->recipient_phone),
		'message_content' => htmlspecialchars($content_preview),
		'source_module' => $source_badge,
		'template_name' => $template_name,
		'status' => $status_badge,
		'sent_at' => $message->sent_at ? to_datetime(strtotime($message->sent_at)) : to_datetime(strtotime($message->created_on))
	);
}
?>
