<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Mobile Device Model
 * Manages mobile device registration, validation, and activity tracking
 */
class Mobile_device extends CI_Model
{
    /**
     * Search devices with filters
     */
    public function search($search = '', $status_filter = 'all', $limit = null, $offset = 0, $sort = '', $order = 'DESC')
    {
        log_message('debug', 'Mobile_device::search - Building data query');
        
        // Build base query
        $prefix = $this->db->dbprefix('');
        $this->db->select($prefix.'mobile_devices.*, CONCAT(p.first_name, " ", p.last_name) as last_employee_name');
        $this->db->from($prefix.'mobile_devices');
        $this->db->join($prefix.'people p', 'p.person_id = '.$prefix.'mobile_devices.last_employee_id', 'left');
        $this->db->where($prefix.'mobile_devices.deleted', 0);

        // Apply status filter
        if (!empty($status_filter) && $status_filter !== 'all') {
            $this->db->where($prefix.'mobile_devices.status', $status_filter);
        }

        // Apply search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like($prefix.'mobile_devices.device_name', $search);
            $this->db->or_like($prefix.'mobile_devices.device_uuid', $search);
            $this->db->or_like($prefix.'mobile_devices.device_type', $search);
            $this->db->or_like('p.first_name', $search);
            $this->db->or_like('p.last_name', $search);
            $this->db->group_end();
        }

        // Apply sorting
        if (!empty($sort)) {
            log_message('debug', 'Mobile_device::search - Sorting by: ' . $sort . ' ' . $order);
            // Add prefix to sort field if it doesn't already have it
            if (strpos($sort, '.') === false) {
                $sort = $prefix.'mobile_devices.' . $sort;
            }
            $this->db->order_by($sort, $order);
        } else {
            log_message('debug', 'Mobile_device::search - Using default sort');
            $this->db->order_by($prefix.'mobile_devices.last_sync_at', 'DESC');
        }

        // Apply pagination
        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        $result = $this->db->get();
        log_message('debug', 'Mobile_device::search - Executed query, last query: ' . $this->db->last_query());
        log_message('debug', 'Mobile_device::search - Query executed successfully');
        return $result;
    }

    /**
     * Get count of devices matching search criteria
     */
    public function count_search($search = '', $status_filter = 'all')
    {
        log_message('debug', 'Mobile_device::count_search - Building count query');
        
        $prefix = $this->db->dbprefix('');
        $this->db->select($prefix.'mobile_devices.device_id');
        $this->db->from($prefix.'mobile_devices');
        $this->db->join($prefix.'people p', 'p.person_id = '.$prefix.'mobile_devices.last_employee_id', 'left');
        $this->db->where($prefix.'mobile_devices.deleted', 0);

        // Apply status filter
        if (!empty($status_filter) && $status_filter !== 'all') {
            $this->db->where($prefix.'mobile_devices.status', $status_filter);
        }

        // Apply search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like($prefix.'mobile_devices.device_name', $search);
            $this->db->or_like($prefix.'mobile_devices.device_uuid', $search);
            $this->db->or_like($prefix.'mobile_devices.device_type', $search);
            $this->db->or_like('p.first_name', $search);
            $this->db->or_like('p.last_name', $search);
            $this->db->group_end();
        }

        $result = $this->db->get();
        log_message('debug', 'Mobile_device::count_search - Executed query, last query: ' . $this->db->last_query());
        log_message('debug', 'Mobile_device::count_search - Query executed, counting rows');
        return $result->num_rows();
    }

    /**
     * Generate a unique API key (4-digit OTP style)
     */
    public function generate_api_key($key_name = null, $created_by = null)
    {
        // Generate 4-digit OTP-style code for easy mobile device connection
        // Use digits 0-9 for simple, memorable codes
        $api_key = '';
        
        // Generate 4 random digits
        for ($i = 0; $i < 4; $i++) {
            $api_key .= random_int(0, 9);
        }
        
        // Ensure uniqueness - check if this key already exists
        $max_attempts = 100;
        $attempts = 0;
        
        while ($this->api_key_exists($api_key) && $attempts < $max_attempts) {
            // Generate new 4-digit code if collision occurs
            $api_key = '';
            for ($i = 0; $i < 4; $i++) {
                $api_key .= random_int(0, 9);
            }
            $attempts++;
        }
        
        if ($attempts >= $max_attempts) {
            // Fallback to longer key if we can't find unique 4-digit
            $api_key = time() % 10000; // Use timestamp last 4 digits as fallback
        }
        
        $data = array(
            'api_key' => $api_key,
            'key_name' => $key_name,
            'status' => 'active',
            'created_by' => $created_by
        );
        
        $this->db->insert($this->db->dbprefix('mobile_api_keys'), $data);
        
        return $api_key;
    }
    
    /**
     * Check if API key already exists
     */
    private function api_key_exists($api_key)
    {
        $this->db->from($this->db->dbprefix('mobile_api_keys'));
        $this->db->where('api_key', $api_key);
        $this->db->where('status', 'active');
        
        $result = $this->db->get();
        
        return $result->num_rows() > 0;
    }
    
    /**
     * Validate API key is active and not used
     */
    public function validate_api_key($api_key)
    {
        $this->db->from($this->db->dbprefix('mobile_api_keys'));
        $this->db->where('api_key', $api_key);
        $this->db->where('status', 'active');
        
        $key = $this->db->get()->row();
        
        return $key !== null;
    }
    
    /**
     * Mark API key as used
     */
    public function mark_api_key_used($api_key, $device_id)
    {
        $data = array(
            'status' => 'used',
            'used_at' => date('Y-m-d H:i:s'),
            'used_by_device_id' => $device_id
        );
        
        $this->db->where('api_key', $api_key);
        $this->db->update($this->db->dbprefix('mobile_api_keys'), $data);
    }
    
    /**
     * Register a new mobile device
     */
    public function register_device($device_data)
    {
        // Check if device UUID already exists
        $this->db->from($this->db->dbprefix('mobile_devices'));
        $this->db->where('device_uuid', $device_data['device_uuid']);
        $existing = $this->db->get()->row();
        
        if ($existing) {
            // Device already registered, return existing data
            return array(
                'success' => true,
                'device_id' => $existing->device_id,
                'message' => 'Device already registered'
            );
        }
        
        // Validate API key
        if (!$this->validate_api_key($device_data['api_key'])) {
            return array(
                'success' => false,
                'message' => 'Invalid or expired API key'
            );
        }
        
        // Register device
        $insert_data = array(
            'device_uuid' => $device_data['device_uuid'],
            'device_name' => $device_data['device_name'],
            'device_type' => $device_data['device_type'],
            'api_key' => $device_data['api_key'],
            'status' => 'active',
            'app_version' => isset($device_data['app_version']) ? $device_data['app_version'] : null,
            'os_version' => isset($device_data['os_version']) ? $device_data['os_version'] : null,
            'ip_address' => $this->input->ip_address()
        );
        
        $this->db->insert($this->db->dbprefix('mobile_devices'), $insert_data);
        $device_id = $this->db->insert_id();
        
        // Mark API key as used
        $this->mark_api_key_used($device_data['api_key'], $device_id);
        
        // Log registration
        $this->log_activity($device_id, 'register', null, 'Device registered successfully');
        
        return array(
            'success' => true,
            'device_id' => $device_id,
            'message' => 'Device registered successfully'
        );
    }
    
    /**
     * Validate device credentials
     */
    public function validate_device($device_id, $api_key)
    {
        $this->db->from($this->db->dbprefix('mobile_devices'));
        $this->db->where('device_id', $device_id);
        $this->db->where('api_key', $api_key);
        $this->db->where('status', 'active');
        $this->db->where('deleted', 0);
        
        $device = $this->db->get()->row();
        
        return $device !== null;
    }
    
    /**
     * Get device info
     */
    public function get_device($device_id)
    {
        $this->db->from($this->db->dbprefix('mobile_devices'));
        $this->db->where('device_id', $device_id);
        $this->db->where('deleted', 0);
        
        return $this->db->get()->row();
    }
    
    /**
     * Get all devices with optional filtering
     */
    public function get_all_devices($status = null, $limit = null, $offset = null)
    {
        $prefix = $this->db->dbprefix('');
        $this->db->select($prefix.'mobile_devices.*, CONCAT('.$prefix.'people.first_name, " ", '.$prefix.'people.last_name) as last_employee_name');
        $this->db->from($prefix.'mobile_devices');
        $this->db->join($prefix.'people', $prefix.'people.person_id = '.$prefix.'mobile_devices.last_employee_id', 'left');
        $this->db->where($prefix.'mobile_devices.deleted', 0);
        
        if ($status !== null) {
            $this->db->where($prefix.'mobile_devices.status', $status);
        }
        
        $this->db->order_by($prefix.'mobile_devices.last_sync_at', 'DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get();
    }
    
    /**
     * Update device heartbeat (last sync timestamp)
     */
    public function update_heartbeat($device_id, $employee_id = null)
    {
        $data = array(
            'last_sync_at' => date('Y-m-d H:i:s')
        );
        
        if ($employee_id !== null) {
            $data['last_employee_id'] = $employee_id;
        }
        
        $this->db->where('device_id', $device_id);
        $this->db->update($this->db->dbprefix('mobile_devices'), $data);
        
        // Log heartbeat
        $this->log_activity($device_id, 'heartbeat', $employee_id);
    }
    
    /**
     * Update last login
     */
    public function update_last_login($device_id, $employee_id)
    {
        $data = array(
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_employee_id' => $employee_id
        );
        
        $this->db->where('device_id', $device_id);
        $this->db->update($this->db->dbprefix('mobile_devices'), $data);
        
        // Log login
        $this->log_activity($device_id, 'login', $employee_id, 'User logged in');
    }
    
    /**
     * Update device status
     */
    public function update_status($device_id, $status)
    {
        $data = array('status' => $status);
        
        $this->db->where('device_id', $device_id);
        return $this->db->update($this->db->dbprefix('mobile_devices'), $data);
    }
    
    /**
     * Soft delete device
     */
    public function delete_device($device_id)
    {
        $data = array(
            'deleted' => 1,
            'status' => 'disabled'
        );
        
        $this->db->where('device_id', $device_id);
        return $this->db->update($this->db->dbprefix('mobile_devices'), $data);
    }
    
    /**
     * Log device activity
     */
    public function log_activity($device_id, $action_type, $employee_id = null, $details = null)
    {
        $data = array(
            'device_id' => $device_id,
            'action_type' => $action_type,
            'employee_id' => $employee_id,
            'details' => $details,
            'ip_address' => $this->input->ip_address()
        );
        
        $this->db->insert($this->db->dbprefix('mobile_device_logs'), $data);
    }
    
    /**
     * Get device activity logs
     */
    public function get_device_logs($device_id, $limit = 50, $offset = 0)
    {
        // Use direct SQL with hardcoded prefix to avoid query builder state issues
        $sql = "SELECT vndbx_mobile_device_logs.*, CONCAT(vndbx_people.first_name, ' ', vndbx_people.last_name) as employee_name 
                FROM vndbx_mobile_device_logs 
                LEFT JOIN vndbx_people ON vndbx_people.person_id = vndbx_mobile_device_logs.employee_id 
                WHERE vndbx_mobile_device_logs.device_id = ? 
                ORDER BY vndbx_mobile_device_logs.created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->db->query($sql, array($device_id, $limit, $offset));
    }
    
    /**
     * Get all available API keys (not used)
     */
    public function get_available_api_keys()
    {
        $this->db->from($this->db->dbprefix('mobile_api_keys'));
        $this->db->where('status', 'active');
        $this->db->order_by('created_at', 'DESC');
        
        return $this->db->get();
    }
}
