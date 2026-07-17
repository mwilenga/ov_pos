<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'core/MY_Secure_Controller.php';

class Mobile_devices extends MY_Secure_Controller
{
	public function __construct()
	{
		parent::__construct('mobile_devices');
		$this->load->model('Mobile_device');
		$this->load->model('Sync');
	}

	/**
	 * Main device management page
	 */
	public function index()
	{
		$data['table_headers'] = $this->xss_clean(get_mobile_devices_manage_table_headers());
		$this->load->view('mobile_devices/manage', $data);
	}

	/**
	 * AJAX search for devices
	 */
	public function search()
	{
		$search = $this->input->get('search');
		$limit = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort = $this->input->get('sort');
		$order = $this->input->get('order');
		$status_filter = $this->input->get('status');

		// Build query
		$this->db->select('mobile_devices.*, CONCAT(p.first_name, " ", p.last_name) as last_employee_name');
		$this->db->from('mobile_devices');
		$this->db->join('people p', 'p.person_id = mobile_devices.last_employee_id', 'left');
		$this->db->where('mobile_devices.deleted', 0);

		// Apply status filter
		if (!empty($status_filter) && $status_filter !== 'all') {
			$this->db->where('mobile_devices.status', $status_filter);
		}

		// Apply search
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('mobile_devices.device_name', $search);
			$this->db->or_like('mobile_devices.device_uuid', $search);
			$this->db->or_like('mobile_devices.device_type', $search);
			$this->db->or_like('p.first_name', $search);
			$this->db->or_like('p.last_name', $search);
			$this->db->group_end();
		}

		// Get total count (FALSE preserves the query for reuse)
		$total_rows = $this->db->count_all_results(NULL, FALSE);

		// Apply sorting
		if (!empty($sort)) {
			$this->db->order_by($sort, $order);
		} else {
			$this->db->order_by('mobile_devices.last_sync_at', 'DESC');
		}

		// Apply pagination
		if ($limit) {
			$this->db->limit($limit, $offset);
		}

		$devices = $this->db->get()->result();
		
		// Reset query builder state to prevent affecting subsequent calls
		$this->db->reset_query();

		$data_rows = array();
		foreach($devices as $device) {
			$actions = '<a href="' . site_url('mobile_devices/view/' . $device->device_id) . '" class="btn btn-primary btn-xs" title="' . $this->lang->line('mobile_devices_view_details') . '">
				<span class="glyphicon glyphicon-eye-open"></span> ' . $this->lang->line('common_view') . '
			</a>';
			
			$data_rows[] = $this->xss_clean(array(
				'device_id' => $device->device_id,
				'device_name' => $device->device_name,
				'device_uuid' => $device->device_uuid,
				'device_type' => ucfirst($device->device_type),
				'status' => $device->status,
				'last_employee_name' => $device->last_employee_name ?: 'N/A',
				'last_sync_at' => $device->last_sync_at ? date('Y-m-d H:i:s', strtotime($device->last_sync_at)) : 'Never',
				'last_login_at' => $device->last_login_at ? date('Y-m-d H:i:s', strtotime($device->last_login_at)) : 'Never',
				'registered_at' => date('Y-m-d H:i:s', strtotime($device->registered_at)),
				'app_version' => $device->app_version ?: 'N/A',
				'actions' => $actions
			));
		}

		echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
	}

	/**
	 * View device details and activity logs
	 */
	public function view_device($device_id)
	{
		try {
			log_message('debug', 'view_device START - device_id: ' . $device_id);
			
			$device = $this->Mobile_device->get_device($device_id);
			log_message('debug', 'view_device - get_device SQL: ' . $this->db->last_query());
			
			if (!$device) {
				log_message('error', 'view_device - Device not found: ' . $device_id);
				redirect('mobile_devices');
				return;
			}

			$data['device'] = $device;
			log_message('debug', 'view_device - Device loaded successfully');
			
			// Get activity logs
			log_message('debug', 'view_device - Getting device logs');
			$logs = $this->Mobile_device->get_device_logs($device_id, 100);
			log_message('debug', 'view_device - get_device_logs SQL: ' . $this->db->last_query());
			$data['logs'] = $logs->result();
			log_message('debug', 'view_device - Logs loaded: ' . count($data['logs']) . ' entries');

			$this->load->view('mobile_devices/view', $data);
		} catch (Exception $e) {
			log_message('error', 'view_device EXCEPTION: ' . $e->getMessage());
			log_message('error', 'view_device TRACE: ' . $e->getTraceAsString());
			show_error('Error loading device: ' . $e->getMessage() . '<br>Check logs for details.');
		}
	}

	/**
	 * API Key Management page
	 */
	public function api_keys()
	{
		$this->db->select($this->db->dbprefix('mobile_api_keys').'.*, CONCAT(p.first_name, " ", p.last_name) as created_by_name');
		$this->db->from($this->db->dbprefix('mobile_api_keys'));
		$this->db->join($this->db->dbprefix('people').' p', 'p.person_id = '.$this->db->dbprefix('mobile_api_keys').'.created_by', 'left');
		$this->db->order_by($this->db->dbprefix('mobile_api_keys').'.created_at', 'DESC');
		
		$data['api_keys'] = $this->db->get()->result();

		$this->load->view('mobile_devices/api_keys', $data);
	}

	/**
	 * Generate new API key
	 */
	public function generate_key()
	{
		$key_name = $this->input->post('key_name');
		$created_by = $this->Employee->get_logged_in_employee_info()->person_id;

		$api_key = $this->Mobile_device->generate_api_key($key_name, $created_by);

		echo json_encode(array(
			'success' => true,
			'api_key' => $api_key,
			'message' => $this->lang->line('mobile_devices_api_key_generated')
		));
	}

	/**
	 * Revoke API key
	 */
	public function revoke_key()
	{
		$api_key = $this->input->post('api_key');

		$this->db->where('api_key', $api_key);
		$this->db->update($this->db->dbprefix('mobile_api_keys'), array('status' => 'revoked'));

		echo json_encode(array(
			'success' => true,
			'message' => $this->lang->line('mobile_devices_api_key_revoked')
		));
	}

	/**
	 * Toggle device status (active/disabled)
	 */
	public function toggle_status()
	{
		$device_id = $this->input->post('device_id');
		$new_status = $this->input->post('status');

		if (!in_array($new_status, array('active', 'disabled'))) {
			echo json_encode(array('success' => false, 'message' => 'Invalid status'));
			return;
		}

		$result = $this->Mobile_device->update_status($device_id, $new_status);

		echo json_encode(array(
			'success' => $result,
			'message' => $result ? $this->lang->line('mobile_devices_status_updated') : $this->lang->line('mobile_devices_status_update_failed')
		));
	}

	/**
	 * Delete device (soft delete)
	 */
	public function delete()
	{
		$device_id = $this->input->post('device_id');
		
		$result = $this->Mobile_device->delete_device($device_id);

		echo json_encode(array(
			'success' => $result,
			'message' => $result ? $this->lang->line('mobile_devices_delete_success') : $this->lang->line('mobile_devices_delete_failed')
		));
	}

	/**
	 * Bulk delete devices
	 */
	public function bulk_delete()
	{
		$device_ids = $this->input->post('device_ids');
		
		if (empty($device_ids) || !is_array($device_ids)) {
			echo json_encode(array('success' => false, 'message' => 'No devices selected'));
			return;
		}

		$success_count = 0;
		foreach ($device_ids as $device_id) {
			if ($this->Mobile_device->delete_device($device_id)) {
				$success_count++;
			}
		}

		echo json_encode(array(
			'success' => $success_count > 0,
			'message' => sprintf($this->lang->line('mobile_devices_bulk_delete_success'), $success_count, count($device_ids))
		));
	}

	/**
	 * Get activity logs for a device with filtering and pagination (AJAX)
	 */
	public function get_activity_logs()
	{
		try {
			$device_id = (int)$this->input->get('device_id');
			$limit = (int)($this->input->get('limit') ?: 25);
			$offset = (int)($this->input->get('offset') ?: 0);
			
			// Validate and sanitize sort field
			$sort_field = $this->input->get('sort') ?: 'created_at';
			$allowed_sort_fields = array('created_at', 'action_type', 'employee_name');
			if (!in_array($sort_field, $allowed_sort_fields)) {
				$sort_field = 'created_at';
			}
			
			// Map sort field to actual column name
			$sort_column = ($sort_field === 'employee_name') ? 'vndbx_people.first_name' : 'vndbx_mobile_device_logs.' . $sort_field;
			
			$order = strtoupper($this->input->get('order') ?: 'DESC');
			if (!in_array($order, array('ASC', 'DESC'))) {
				$order = 'DESC';
			}
			
			// Filters
			$employee_filter = $this->input->get('employee');
			$date_from = $this->input->get('date_from');
			$date_to = $this->input->get('date_to');
			
			// Build query for total count
			$where_conditions = "vndbx_mobile_device_logs.device_id = ?";
			$params = array($device_id);
			
			if (!empty($employee_filter)) {
				$where_conditions .= " AND CONCAT(vndbx_people.first_name, ' ', vndbx_people.last_name) LIKE ?";
				$params[] = '%' . $employee_filter . '%';
			}
			
			if (!empty($date_from)) {
				$where_conditions .= " AND DATE(vndbx_mobile_device_logs.created_at) >= ?";
				$params[] = $date_from;
			}
			
			if (!empty($date_to)) {
				$where_conditions .= " AND DATE(vndbx_mobile_device_logs.created_at) <= ?";
				$params[] = $date_to;
			}
			
			// Get total count
			$count_sql = "SELECT COUNT(*) as total 
						  FROM vndbx_mobile_device_logs 
						  LEFT JOIN vndbx_people ON vndbx_people.person_id = vndbx_mobile_device_logs.employee_id 
						  WHERE {$where_conditions}";
			$count_result = $this->db->query($count_sql, $params);
			$total_rows = $count_result->row()->total;
			
			// Get data with pagination
			$data_sql = "SELECT vndbx_mobile_device_logs.*, 
						 CONCAT(vndbx_people.first_name, ' ', vndbx_people.last_name) as employee_name 
						 FROM vndbx_mobile_device_logs 
						 LEFT JOIN vndbx_people ON vndbx_people.person_id = vndbx_mobile_device_logs.employee_id 
						 WHERE {$where_conditions} 
						 ORDER BY {$sort_column} {$order} 
						 LIMIT {$limit} OFFSET {$offset}";
			
			$logs = $this->db->query($data_sql, $params);
			
			$data_rows = array();
			foreach ($logs->result() as $log) {
				$badge_class = 'default';
				switch($log->action_type) {
					case 'register': $badge_class = 'success'; break;
					case 'login': $badge_class = 'primary'; break;
					case 'logout': $badge_class = 'warning'; break;
					case 'sync': $badge_class = 'info'; break;
					case 'heartbeat': $badge_class = 'default'; break;
					case 'error': $badge_class = 'danger'; break;
				}
				
				$action_html = '<span class="label label-' . $badge_class . '">' . ucfirst($log->action_type) . '</span>';
				
				$data_rows[] = array(
					'action_type' => $action_html,
					'details' => $log->details ? '<small class="text-muted">' . htmlspecialchars($log->details) . '</small>' : '',
					'employee_name' => htmlspecialchars($log->employee_name ?: 'System'),
					'created_at' => '<small>' . date('Y-m-d H:i:s', strtotime($log->created_at)) . '</small>'
				);
			}
			
			echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
		} catch (Exception $e) {
			log_message('error', 'get_activity_logs error: ' . $e->getMessage());
			echo json_encode(array('total' => 0, 'rows' => array(), 'error' => $e->getMessage()));
		}
	}

	/**
	 * Get sync history for a device (AJAX)
	 */
	public function get_sync_history()
	{
		$device_id = $this->input->get('device_id');
		$limit = $this->input->get('limit') ?: 50;
		$offset = $this->input->get('offset') ?: 0;

		$history = $this->Sync->get_device_sync_history($device_id, $limit, $offset);

		$data_rows = array();
		foreach ($history->result() as $sync) {
			$duration = null;
			if ($sync->completed_at) {
				$duration = strtotime($sync->completed_at) - strtotime($sync->started_at);
			}

			$data_rows[] = array(
				'sync_id' => $sync->sync_id,
				'sync_type' => ucfirst($sync->sync_type),
				'direction' => ucfirst($sync->direction),
				'status' => $sync->status,
				'records_processed' => $sync->records_processed,
				'records_failed' => $sync->records_failed,
				'started_at' => date('Y-m-d H:i:s', strtotime($sync->started_at)),
				'duration' => $duration ? gmdate('H:i:s', $duration) : 'N/A',
				'error_message' => $sync->error_message
			);
		}

		echo json_encode(array('success' => true, 'rows' => $data_rows));
	}

	/**
	 * Get sync statistics for a device
	 */
	public function get_sync_stats()
	{
		$device_id = $this->input->get('device_id');
		$days = $this->input->get('days') ?: 7;

		// Check if sync_history table exists
		if (!$this->db->table_exists($this->db->dbprefix('sync_history'))) {
			echo json_encode(array('success' => false, 'message' => 'Sync tables not found'));
			return;
		}

		$stats = $this->Sync->get_sync_stats($device_id, $days);

		echo json_encode(array('success' => true, 'stats' => $stats));
	}

	/**
	 * Simple test without models
	 */
	public function test_simple()
	{
		echo json_encode(array('success' => true, 'message' => 'Simple test works'));
	}

	/**
	 * Test loading Mobile_device model only
	 */
	public function test_mobile_device_model()
	{
		$this->load->model('Mobile_device');
		echo json_encode(array('success' => true, 'message' => 'Mobile_device model loaded'));
	}

	/**
	 * Test loading Sync model only
	 */
	public function test_sync_model()
	{
		$this->load->model('Sync');
		echo json_encode(array('success' => true, 'message' => 'Sync model loaded'));
	}

	/**
	 * Test specific Sync model methods
	 */
	public function test_sync_methods()
	{
		$this->load->model('Sync');
		
		try {
			$stats = $this->Sync->get_sync_stats(4, 7);
			echo json_encode(array('success' => true, 'message' => 'get_sync_stats works'));
		} catch (Exception $e) {
			echo json_encode(array('success' => false, 'message' => 'get_sync_stats failed: ' . $e->getMessage()));
		}
	}

	/**
	 * test device logs method
	 */
	public function test_device_logs()
	{
		// Direct SQL test to check if table exists
		$query = $this->db->query("SHOW TABLES LIKE 'vndbx_mobile_device_logs'");
		$table_exists = $query->num_rows() > 0;
		
		if (!$table_exists) {
			echo json_encode(array('success' => false, 'message' => 'Table mobile_device_logs does not exist'));
			return;
		}
		
		echo json_encode(array('success' => true, 'message' => 'Table exists, testing model method'));
		
		// Now test the model method
		try {
			$this->load->model('Mobile_device');
			$logs = $this->Mobile_device->get_device_logs(4, 10);
			echo json_encode(array('success' => true, 'message' => 'get_device_logs works'));
		} catch (Exception $e) {
			echo json_encode(array('success' => false, 'message' => 'get_device_logs failed: ' . $e->getMessage()));
		}
	}

	/**
	 * Test method to check sync tables
	 */
	public function test_tables()
	{
		// Reset query builder state to clear any previous operations
		$this->db->reset_query();
		
		$results = array();
		$results['debug'] = 'Starting test_tables';
		
		$tables = array('sync_history', 'sync_conflicts', 'sync_config');
		
		$results['debug'] = 'About to call list_tables';
		// Get all tables in database
		$all_tables = $this->db->list_tables();
		$results['debug'] = 'list_tables completed';
		
		foreach ($tables as $table) {
			$full_table = $this->db->dbprefix($table);
			$exists = $this->db->table_exists($full_table);
			$results[$table] = array(
				'full_name' => $full_table,
				'exists' => $exists,
				'in_list' => in_array($full_table, $all_tables)
			);
		}
		
		$results['all_tables'] = $all_tables;
		
		// Test Sync model methods
		$results['testing'] = 'Starting tests';
		
		try {
			$results['testing'] = 'Testing sync_stats';
			$test_stats = $this->Sync->get_sync_stats(4, 7);
			$results['sync_stats_test'] = 'SUCCESS';
		} catch (Exception $e) {
			$results['sync_stats_test'] = 'ERROR: ' . $e->getMessage();
			$results['stop_here'] = 'sync_stats failed';
			echo json_encode(array('success' => true, 'tables' => $results));
			return;
		}
		
		try {
			$results['testing'] = 'Testing sync_history';
			$test_history = $this->Sync->get_device_sync_history(4, 10, 0);
			$results['sync_history_test'] = 'SUCCESS';
		} catch (Exception $e) {
			$results['sync_history_test'] = 'ERROR: ' . $e->getMessage();
			$results['stop_here'] = 'sync_history failed';
			echo json_encode(array('success' => true, 'tables' => $results));
			return;
		}
		
		try {
			$results['testing'] = 'Testing sync_conflicts';
			$test_conflicts = $this->Sync->get_pending_conflicts();
			$results['sync_conflicts_test'] = 'SUCCESS';
		} catch (Exception $e) {
			$results['sync_conflicts_test'] = 'ERROR: ' . $e->getMessage();
			$results['stop_here'] = 'sync_conflicts failed';
			echo json_encode(array('success' => true, 'tables' => $results));
			return;
		}
		
		try {
			$results['testing'] = 'Testing sync_config';
			$test_config = $this->Sync->get_sync_config(4);
			$results['sync_config_test'] = 'SUCCESS';
		} catch (Exception $e) {
			$results['sync_config_test'] = 'ERROR: ' . $e->getMessage();
			$results['stop_here'] = 'sync_config failed';
			echo json_encode(array('success' => true, 'tables' => $results));
			return;
		}
		
		try {
			$results['testing'] = 'Testing device_logs';
			$test_logs = $this->Mobile_device->get_device_logs(4, 10);
			$results['device_logs_test'] = 'SUCCESS';
		} catch (Exception $e) {
			$results['device_logs_test'] = 'ERROR: ' . $e->getMessage();
			$results['stop_here'] = 'device_logs failed';
			echo json_encode(array('success' => true, 'tables' => $results));
			return;
		}
		
		echo json_encode(array('success' => true, 'tables' => $results));
	}

	/**
	 * Sync conflicts management page
	 */
	public function conflicts()
	{
		$data['conflicts'] = $this->Sync->get_pending_conflicts()->result();
		$this->load->view('mobile_devices/conflicts', $data);
	}

	/**
	 * Resolve a conflict
	 */
	public function resolve_conflict()
	{
		$conflict_id = $this->input->post('conflict_id');
		$resolution = $this->input->post('resolution');
		$resolved_by = $this->Employee->get_logged_in_employee_info()->person_id;

		$result = $this->Sync->resolve_conflict($conflict_id, $resolution, $resolved_by);

		echo json_encode(array(
			'success' => $result,
			'message' => $result ? $this->lang->line('mobile_devices_conflict_resolved') : $this->lang->line('mobile_devices_conflict_resolve_failed')
		));
	}

	/**
	 * Get/Update sync config for a device
	 */
	public function sync_config($device_id = null)
	{
		if ($this->input->method() === 'post') {
			// Update config
			$config_data = array(
				'auto_sync_enabled' => $this->input->post('auto_sync_enabled') ? 1 : 0,
				'sync_interval_minutes' => (int)$this->input->post('sync_interval_minutes'),
				'sync_on_wifi_only' => $this->input->post('sync_on_wifi_only') ? 1 : 0,
				'conflict_resolution_strategy' => $this->input->post('conflict_resolution_strategy'),
				'max_retry_attempts' => (int)$this->input->post('max_retry_attempts'),
				'batch_size' => (int)$this->input->post('batch_size')
			);

			$result = $this->Sync->update_sync_config($device_id, $config_data);

			echo json_encode(array(
				'success' => $result,
				'message' => $result ? $this->lang->line('mobile_devices_config_updated') : $this->lang->line('mobile_devices_config_update_failed')
			));
		} else {
			// Get config
			$config = $this->Sync->get_sync_config($device_id);
			echo json_encode(array('success' => true, 'config' => $config));
		}
	}
}
