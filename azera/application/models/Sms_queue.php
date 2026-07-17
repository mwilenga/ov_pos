<?php
class Sms_queue extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/*
	Add message to SMS queue
	*/
	public function add($phone_number, $message, $scheduled_at = null, $reference_type = null, $reference_id = null, $message_id = null)
	{
		$data = array(
			'phone_number' => $phone_number,
			'message' => $message,
			'status' => 'pending',
			'attempts' => 0,
			'scheduled_at' => $scheduled_at,
			'reference_type' => $reference_type,
			'reference_id' => $reference_id,
			'message_id' => $message_id
		);
		
		return $this->db->insert('sms_queue', $data);
	}

	/*
	Get pending messages ready to be sent
	*/
	public function get_pending($limit = 50)
	{
		$this->db->select('*');
		$this->db->from('sms_queue');
		$this->db->where('status', 'pending');
		$this->db->where('attempts < max_attempts', null, false);
		
		// Only get messages scheduled for now or earlier (or not scheduled)
		$this->db->group_start();
		$this->db->where('scheduled_at <=', date('Y-m-d H:i:s'));
		$this->db->or_where('scheduled_at IS NULL', null, false);
		$this->db->group_end();
		
		$this->db->order_by('scheduled_at', 'ASC');
		$this->db->order_by('created_at', 'ASC');
		$this->db->limit($limit);
		
		return $this->db->get()->result();
	}

	/*
	Update message status
	*/
	public function update_status($queue_id, $status, $error_message = null)
	{
		$data = array(
			'status' => $status,
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		if($status === 'sent')
		{
			$data['sent_at'] = date('Y-m-d H:i:s');
		}
		
		if($error_message)
		{
			$data['error_message'] = $error_message;
		}
		
		$this->db->where('queue_id', $queue_id);
		return $this->db->update('sms_queue', $data);
	}

	/*
	Increment attempts and retry or mark as failed
	*/
	public function retry_or_fail($queue_id, $error_message = null)
	{
		// Get current message
		$message = $this->db->get_where('sms_queue', array('queue_id' => $queue_id))->row();
		
		if(!$message)
		{
			return false;
		}
		
		$new_attempts = $message->attempts + 1;
		
		$data = array(
			'attempts' => $new_attempts,
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		if($error_message)
		{
			$data['error_message'] = $error_message;
		}
		
		// Check if max attempts reached
		if($new_attempts >= $message->max_attempts)
		{
			$data['status'] = 'failed';
		}
		else
		{
			// Reset to pending for retry
			$data['status'] = 'pending';
		}
		
		$this->db->where('queue_id', $queue_id);
		return $this->db->update('sms_queue', $data);
	}

	/*
	Get queue statistics
	*/
	public function get_stats()
	{
		$stats = array(
			'pending' => 0,
			'sent' => 0,
			'failed' => 0,
			'total' => 0
		);
		
		$this->db->select('status, COUNT(*) as count');
		$this->db->from('sms_queue');
		$this->db->group_by('status');
		$result = $this->db->get()->result();
		
		foreach($result as $row)
		{
			$stats[$row->status] = $row->count;
			$stats['total'] += $row->count;
		}
		
		return $stats;
	}

	/*
	Clean old sent/failed messages (older than X days)
	*/
	public function cleanup_old_messages($days = 30)
	{
		$cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
		
		$this->db->where_in('status', array('sent', 'failed'));
		$this->db->where('created_at <', $cutoff_date);
		
		return $this->db->delete('sms_queue');
	}

	/*
	Get failed messages for review
	*/
	public function get_failed($limit = 100)
	{
		$this->db->select('*');
		$this->db->from('sms_queue');
		$this->db->where('status', 'failed');
		$this->db->order_by('updated_at', 'DESC');
		$this->db->limit($limit);
		
		return $this->db->get()->result();
	}

	/*
	Retry a failed message
	*/
	public function retry_message($queue_id)
	{
		$data = array(
			'status' => 'pending',
			'attempts' => 0,
			'error_message' => null,
			'updated_at' => date('Y-m-d H:i:s')
		);
		
		$this->db->where('queue_id', $queue_id);
		return $this->db->update('sms_queue', $data);
	}
}
?>
