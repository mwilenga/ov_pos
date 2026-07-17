<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * API Controller for VendBox Mobile App
 * Provides RESTful endpoints for mobile authentication and data sync
 */
class Api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee');
        $this->load->model('Person');
        $this->load->model('Mobile_device');
        $this->load->model('Sync');
        
        // Set JSON response header
        $this->output->set_content_type('application/json');
        
        // Enable CORS for mobile app
        $this->_enable_cors();
    }
    
    /**
     * Enable CORS headers for mobile app requests
     */
    private function _enable_cors()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Device-ID, X-API-Key');
        
        // Handle preflight requests
        if ($this->input->method() === 'options') {
            $this->output->set_status_header(200);
            $this->output->_display();
            exit;
        }
    }
    
    /**
     * Validate device credentials (except for registration endpoint)
     */
    private function _validate_device()
    {
        $device_id = $this->input->get_request_header('X-Device-ID');
        $api_key = $this->input->get_request_header('X-API-Key');
        
        if (!$device_id || !$api_key) {
            $this->_json_response([
                'success' => false,
                'message' => 'Device credentials required'
            ], 401);
            exit;
        }
        
        if (!$this->Mobile_device->validate_device($device_id, $api_key)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Invalid or disabled device'
            ], 403);
            exit;
        }
        
        return $device_id;
    }
    
    /**
     * Send JSON response
     */
    private function _json_response($data, $status_code = 200)
    {
        $this->output
            ->set_status_header($status_code)
            ->set_output(json_encode($data));
    }
    
    /**
     * POST /api/auth/login
     * Authenticate mobile user with username and password
     * 
     * Request body:
     * {
     *   "username": "admin",
     *   "password": "password123"
     * }
     * 
     * Response (success):
     * {
     *   "success": true,
     *   "employee": {
     *     "person_id": 1,
     *     "username": "admin",
     *     "first_name": "John",
     *     "last_name": "Doe",
     *     "email": "admin@example.com"
     *   },
     *   "token": "session_token_here"
     * }
     * 
     * Response (failure):
     * {
     *   "success": false,
     *   "message": "Invalid username or password"
     * }
     */
    public function login()
    {
        // Only accept POST requests
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Get JSON input
        $json_input = json_decode(file_get_contents('php://input'), true);
        
        if (!$json_input) {
            // Fallback to POST data
            $username = $this->input->post('username');
            $password = $this->input->post('password');
        } else {
            $username = isset($json_input['username']) ? $json_input['username'] : null;
            $password = isset($json_input['password']) ? $json_input['password'] : null;
        }
        
        // Validate inputs
        if (empty($username) || empty($password)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Username and password are required'
            ], 400);
            return;
        }
        
        // Attempt login
        if (!$this->Employee->login($username, $password)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Invalid username or password'
            ], 401);
            return;
        }
        
        // Get employee details
        $employee_info = $this->Employee->get_logged_in_employee_info();
        
        if (!$employee_info) {
            $this->_json_response([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
            return;
        }
        
        // Get person details
        $person_info = $this->Person->get_info($employee_info->person_id);
        
        // Generate simple token (you may want to implement JWT here)
        $token = bin2hex(random_bytes(32));
        
        // Store token in session or database for validation
        $this->session->set_userdata('mobile_api_token', $token);
        
        // Track device login if device headers present
        $device_id = $this->input->get_request_header('X-Device-ID');
        if ($device_id) {
            $this->Mobile_device->update_last_login($device_id, $employee_info->person_id);
        }
        
        // Get employee module permissions directly from database
        $this->db->select('m.module_id, m.name_lang_key, m.sort');
        $this->db->from('vndbx_modules m');
        $this->db->join('vndbx_permissions p', 'p.permission_id = m.module_id');
        $this->db->join('vndbx_grants g', 'g.permission_id = p.permission_id');
        $this->db->where('g.person_id', $employee_info->person_id);
        $this->db->where('m.sort !=', 0);
        $this->db->where('m.module_id !=', 'home'); // Exclude home module for mobile
        $this->db->order_by('m.sort', 'asc');
        
        $query = $this->db->get();
        $modules = array();
        
        foreach ($query->result() as $module) {
            $modules[] = array(
                'module_id' => $module->module_id,
                'module_name' => $module->name_lang_key,
                'sort' => $module->sort
            );
        }
        
        // Return success response
        $this->_json_response([
            'success' => true,
            'employee' => [
                'person_id' => $employee_info->person_id,
                'username' => $employee_info->username,
                'first_name' => $person_info->first_name,
                'last_name' => $person_info->last_name,
                'email' => $person_info->email,
                'phone_number' => $person_info->phone_number,
                'modules' => $modules
            ],
            'token' => $token
        ], 200);
    }
    
    /**
     * POST /api/login/pin
     * Mobile app PIN-based login using person_id and 4-digit PIN
     * 
     * Request:
     * {
     *   "person_id": 1,
     *   "pin": "1234"
     * }
     * 
     * Response:
     * {
     *   "success": true,
     *   "employee": {...},
     *   "token": "..."
     * }
     */
    public function login_pin()
    {
        // Only accept POST requests
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Get JSON input
        $json_input = json_decode(file_get_contents('php://input'), true);
        
        if (!$json_input) {
            $this->_json_response([
                'success' => false,
                'message' => 'Invalid JSON'
            ], 400);
            return;
        }
        
        $person_id = isset($json_input['person_id']) ? $json_input['person_id'] : null;
        $pin = isset($json_input['pin']) ? $json_input['pin'] : null;
        
        // Validate inputs
        if (empty($person_id) || empty($pin)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Person ID and PIN are required'
            ], 400);
            return;
        }
        
        // Validate PIN format (4 digits)
        if (!preg_match('/^\d{4}$/', $pin)) {
            $this->_json_response([
                'success' => false,
                'message' => 'PIN must be 4 digits'
            ], 400);
            return;
        }
        
        // Get employee by person_id
        $employee_info = $this->Employee->get_info($person_id);
        
        if (!$employee_info) {
            $this->_json_response([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
            return;
        }
        
        // Attempt login using same method as web app
        // Employee->login() automatically detects PIN format and uses login_with_pin internally
        if (!$this->Employee->login($employee_info->username, $pin)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Invalid PIN code'
            ], 401);
            return;
        }
        
        // Get person details
        $person_info = $this->Person->get_info($person_id);
        
        // Generate token
        $token = bin2hex(random_bytes(32));
        
        // Store token in session
        $this->session->set_userdata('mobile_api_token', $token);
        $this->session->set_userdata('person_id', $person_id);
        
        // Track device login if device headers present
        $device_id = $this->input->get_request_header('X-Device-ID');
        if ($device_id) {
            $this->Mobile_device->update_last_login($device_id, $person_id);
        }
        
        // Get employee module permissions directly from database
        $this->db->select('m.module_id, m.name_lang_key, m.sort');
        $this->db->from('vndbx_modules m');
        $this->db->join('vndbx_permissions p', 'p.permission_id = m.module_id');
        $this->db->join('vndbx_grants g', 'g.permission_id = p.permission_id');
        $this->db->where('g.person_id', $person_id);
        $this->db->where('m.sort !=', 0);
        $this->db->where('m.module_id !=', 'home'); // Exclude home module for mobile
        $this->db->order_by('m.sort', 'asc');
        
        $query = $this->db->get();
        $modules = array();
        
        foreach ($query->result() as $module) {
            $modules[] = array(
                'module_id' => $module->module_id,
                'module_name' => $module->name_lang_key,
                'sort' => $module->sort
            );
        }
        
        // Get allowed locations for this employee (same as regular login)
        $this->load->model('Stock_location');
        $allowed_locations_data = $this->Stock_location->get_allowed_locations('items');
        $allowed_locations = array();
        foreach ($allowed_locations_data as $location_id => $location_name) {
            $allowed_locations[] = array(
                'location_id' => (int)$location_id,
                'location_name' => $location_name
            );
        }
        
        // Return success response
        $this->_json_response([
            'success' => true,
            'employee' => [
                'person_id' => $person_id,
                'username' => $employee_info->username,
                'first_name' => $person_info->first_name,
                'last_name' => $person_info->last_name,
                'email' => $person_info->email,
                'phone_number' => $person_info->phone_number,
                'modules' => $modules,
                'allowed_locations' => $allowed_locations
            ],
            'token' => $token,
            'message' => 'Login successful'
        ], 200);
    }
    
    /**
     * POST /api/permissions/check
     * Check if user has access to specific module
     * 
     * Request:
     * {
     *   "module_id": "sales"
     * }
     * 
     * Response:
     * {
     *   "success": true,
     *   "has_access": true,
     *   "module_id": "sales"
     * }
     */
    public function permissions_check()
    {
        // Only accept POST requests
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Validate token
        $token = $this->input->get_request_header('Authorization');
        if (!$token || !$this->_validate_token($token)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
            return;
        }
        
        // Get JSON input
        $json_input = json_decode(file_get_contents('php://input'), true);
        $module_id = isset($json_input['module_id']) ? $json_input['module_id'] : null;
        
        if (empty($module_id)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Module ID is required'
            ], 400);
            return;
        }
        
        // Get current user
        $employee_info = $this->Employee->get_logged_in_employee_info();
        if (!$employee_info) {
            $this->_json_response([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
            return;
        }
        
        // Check module permission
        $has_access = $this->Employee->has_module_grant($module_id, $employee_info->person_id);
        
        $this->_json_response([
            'success' => true,
            'has_access' => $has_access,
            'module_id' => $module_id
        ], 200);
    }
    
    /**
     * GET /api/items/sync?since=timestamp&location_id=1
     * Sync items from VendBox to mobile app
     * 
     * Query params:
     * - since: Optional timestamp for incremental sync (format: Y-m-d H:i:s)
     * - location_id: Stock location ID (default: 1)
     * 
     * Response:
     * {
     *   "success": true,
     *   "items": [...],
     *   "sync_timestamp": "2026-03-26 08:30:00"
     * }
     */
    public function items_sync()
    {
        // Only accept GET requests
        if ($this->input->method() !== 'get') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Validate device
        $device_id = $this->_validate_device();
        
        // Start sync session
        $sync_id = $this->Sync->start_sync($device_id, 'items', 'pull');
        
        try {
            // Get query parameters
            $since = $this->input->get('since');
            $location_id = $this->input->get('location_id') ?: 1;
            
            // Get all non-deleted items
            $this->db->select('items.*, GROUP_CONCAT(CONCAT(iq.location_id, ":", iq.quantity) SEPARATOR ";") as quantities');
            $this->db->from($this->db->dbprefix('items') . ' items');
            $this->db->join($this->db->dbprefix('item_quantities') . ' iq', 'iq.item_id = items.item_id', 'left');
            $this->db->where('items.deleted', 0);
            
            // Incremental sync: only items modified after timestamp
            // Note: This would require a updated_at column in items table
            // For now, we'll return all items
            
            $this->db->group_by('items.item_id');
            $this->db->order_by('items.name', 'asc');
            
            $query = $this->db->get();
            $items = $query->result();
        
        $items_list = array();
        foreach ($items as $item) {
            // Parse quantities string into array
            $quantities = array();
            if (!empty($item->quantities)) {
                $qty_pairs = explode(';', $item->quantities);
                foreach ($qty_pairs as $pair) {
                    list($loc_id, $qty) = explode(':', $pair);
                    $quantities[] = array(
                        'location_id' => (int)$loc_id,
                        'quantity' => (float)$qty
                    );
                }
            }
            
            $items_list[] = array(
                'item_id' => (int)$item->item_id,
                'name' => $item->name,
                'category' => $item->category,
                'supplier_id' => $item->supplier_id ? (int)$item->supplier_id : null,
                'item_number' => $item->item_number,
                'description' => $item->description,
                'cost_price' => (float)$item->cost_price,
                'unit_price' => (float)$item->unit_price,
                'reorder_level' => (float)$item->reorder_level,
                'receiving_quantity' => (float)$item->receiving_quantity,
                'pic_filename' => $item->pic_filename,
                'allow_alt_description' => (bool)$item->allow_alt_description,
                'is_serialized' => (bool)$item->is_serialized,
                'stock_type' => (int)$item->stock_type,
                'item_type' => (int)$item->item_type,
                'allow_booking' => (bool)$item->allow_booking,
                'booking_slot_duration' => (int)$item->booking_slot_duration,
                'max_capacity_per_slot' => (int)$item->max_capacity_per_slot,
                'tax_category_id' => $item->tax_category_id ? (int)$item->tax_category_id : null,
                'qty_per_pack' => (float)$item->qty_per_pack,
                'pack_name' => $item->pack_name,
                'low_sell_item_id' => $item->low_sell_item_id ? (int)$item->low_sell_item_id : null,
                'hsn_code' => $item->hsn_code,
                'quantities' => $quantities
            );
        }
        
            // Complete sync session
            $this->Sync->complete_sync($sync_id, 'completed');
            $this->Sync->update_sync($sync_id, count($items_list), 0);
            
            $this->_json_response([
                'success' => true,
                'items' => $items_list,
                'sync_timestamp' => date('Y-m-d H:i:s'),
                'total_items' => count($items_list),
                'sync_id' => $sync_id
            ], 200);
        } catch (Exception $e) {
            // Mark sync as failed
            $this->Sync->complete_sync($sync_id, 'failed', $e->getMessage());
            
            $this->_json_response([
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET /api/items/search?q=query&category=X&location_id=1
     * Search items by name, category, or item number
     * 
     * Query params:
     * - q: Search query (searches name, item_number, description)
     * - category: Filter by category
     * - location_id: Stock location ID
     * 
     * Response:
     * {
     *   "success": true,
     *   "items": [...]
     * }
     */
    public function items_search()
    {
        // Only accept GET requests
        if ($this->input->method() !== 'get') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        $search_query = $this->input->get('q');
        $category = $this->input->get('category');
        $location_id = $this->input->get('location_id') ?: 1;
        
        // Build search query
        $this->db->select('items.*, iq.quantity');
        $this->db->from($this->db->dbprefix('items') . ' items');
        $this->db->join(
            $this->db->dbprefix('item_quantities') . ' iq', 
            'iq.item_id = items.item_id AND iq.location_id = ' . (int)$location_id, 
            'left'
        );
        $this->db->where('items.deleted', 0);
        
        // Search filter
        if (!empty($search_query)) {
            $this->db->group_start();
            $this->db->like('items.name', $search_query);
            $this->db->or_like('items.item_number', $search_query);
            $this->db->or_like('items.description', $search_query);
            $this->db->group_end();
        }
        
        // Category filter
        if (!empty($category)) {
            $this->db->where('items.category', $category);
        }
        
        $this->db->order_by('items.name', 'asc');
        $this->db->limit(50); // Limit results for mobile
        
        $query = $this->db->get();
        $items = $query->result();
        
        $items_list = array();
        foreach ($items as $item) {
            $items_list[] = array(
                'item_id' => (int)$item->item_id,
                'name' => $item->name,
                'category' => $item->category,
                'item_number' => $item->item_number,
                'description' => $item->description,
                'unit_price' => (float)$item->unit_price,
                'quantity' => isset($item->quantity) ? (float)$item->quantity : 0,
                'pic_filename' => $item->pic_filename
            );
        }
        
        $this->_json_response([
            'success' => true,
            'items' => $items_list,
            'total_results' => count($items_list)
        ], 200);
    }
    
    /**
     * GET /api/items/:id
     * Get detailed item information
     * 
     * Response:
     * {
     *   "success": true,
     *   "item": {...}
     * }
     */
    public function items_detail($item_id)
    {
        // Only accept GET requests
        if ($this->input->method() !== 'get') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Get item details
        $this->db->select('items.*, GROUP_CONCAT(CONCAT(iq.location_id, ":", iq.quantity) SEPARATOR ";") as quantities');
        $this->db->from($this->db->dbprefix('items') . ' items');
        $this->db->join($this->db->dbprefix('item_quantities') . ' iq', 'iq.item_id = items.item_id', 'left');
        $this->db->where('items.item_id', (int)$item_id);
        $this->db->where('items.deleted', 0);
        $this->db->group_by('items.item_id');
        
        $query = $this->db->get();
        
        if ($query->num_rows() === 0) {
            $this->_json_response([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
            return;
        }
        
        $item = $query->row();
        
        // Parse quantities
        $quantities = array();
        if (!empty($item->quantities)) {
            $qty_pairs = explode(';', $item->quantities);
            foreach ($qty_pairs as $pair) {
                list($loc_id, $qty) = explode(':', $pair);
                $quantities[] = array(
                    'location_id' => (int)$loc_id,
                    'quantity' => (float)$qty
                );
            }
        }
        
        $item_data = array(
            'item_id' => (int)$item->item_id,
            'name' => $item->name,
            'category' => $item->category,
            'supplier_id' => $item->supplier_id ? (int)$item->supplier_id : null,
            'item_number' => $item->item_number,
            'description' => $item->description,
            'cost_price' => (float)$item->cost_price,
            'unit_price' => (float)$item->unit_price,
            'reorder_level' => (float)$item->reorder_level,
            'receiving_quantity' => (float)$item->receiving_quantity,
            'pic_filename' => $item->pic_filename,
            'allow_alt_description' => (bool)$item->allow_alt_description,
            'is_serialized' => (bool)$item->is_serialized,
            'stock_type' => (int)$item->stock_type,
            'item_type' => (int)$item->item_type,
            'allow_booking' => (bool)$item->allow_booking,
            'booking_slot_duration' => (int)$item->booking_slot_duration,
            'max_capacity_per_slot' => (int)$item->max_capacity_per_slot,
            'tax_category_id' => $item->tax_category_id ? (int)$item->tax_category_id : null,
            'qty_per_pack' => (float)$item->qty_per_pack,
            'pack_name' => $item->pack_name,
            'low_sell_item_id' => $item->low_sell_item_id ? (int)$item->low_sell_item_id : null,
            'hsn_code' => $item->hsn_code,
            'quantities' => $quantities
        );
        
        $this->_json_response([
            'success' => true,
            'item' => $item_data
        ], 200);
    }
    
    /**
     * GET /api/employees/active
     * Get list of active employees for login screen
     * 
     * Response:
     * {
     *   "success": true,
     *   "employees": [
     *     {
     *       "person_id": 1,
     *       "username": "admin",
     *       "first_name": "John",
     *       "last_name": "Doe",
     *       "email": "admin@example.com"
     *     }
     *   ]
     * }
     */
    public function employees_active()
    {
        // Only accept GET requests
        if ($this->input->method() !== 'get') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        $this->load->model('Employee');
        $this->load->model('Stock_location');
        
        // Get all active employees with PIN codes
        $employees = $this->Employee->get_all()->result();
        
        // Filter to only include employees with PIN codes
        $employee_list = array();
        foreach ($employees as $employee) {
            // Only include employees with configured PIN codes
            if (!empty($employee->pin_code)) {
                // Temporarily set person_id in session to get their allowed locations
                $original_person_id = $this->session->userdata('person_id');
                $this->session->set_userdata('person_id', $employee->person_id);
                
                // Get allowed locations for this employee
                $allowed_locations_data = $this->Stock_location->get_allowed_locations('items');
                $allowed_locations = array();
                foreach ($allowed_locations_data as $location_id => $location_name) {
                    $allowed_locations[] = array(
                        'location_id' => (int)$location_id,
                        'location_name' => $location_name
                    );
                }
                
                // Restore original person_id
                if ($original_person_id) {
                    $this->session->set_userdata('person_id', $original_person_id);
                } else {
                    $this->session->unset_userdata('person_id');
                }
                
                $employee_list[] = array(
                    'person_id' => $employee->person_id,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name,
                    'username' => $employee->username,
                    'email' => $employee->email,
                    'allowed_locations' => $allowed_locations
                );
            }
        }
        
        // Get all stock locations for config
        $all_locations = array();
        foreach ($this->Stock_location->get_all()->result() as $location) {
            $all_locations[] = array(
                'location_id' => (int)$location->location_id,
                'location_name' => $location->location_name
            );
        }
        
        $this->_json_response([
            'success' => true,
            'employees' => $employee_list,
            'config' => array(
                'currency_symbol' => $this->config->item('currency_symbol') ?: '₱',
                'currency_decimals' => $this->config->item('currency_decimals') ?: 2,
                'thousands_separator' => $this->config->item('thousands_separator') ?: '0',
                'company_name' => $this->config->item('company') ?: 'VendBox',
                'company_address' => $this->config->item('address') ?: '',
                'company_phone' => $this->config->item('phone') ?: '',
                'company_email' => $this->config->item('email') ?: '',
                'company_website' => $this->config->item('website') ?: '',
                'company_logo' => $this->config->item('company_logo') ?: '',
                'default_tax_1_rate' => $this->config->item('default_tax_1_rate') ?: '0',
                'default_tax_1_name' => $this->config->item('default_tax_1_name') ?: 'Tax',
                'return_policy' => $this->config->item('return_policy') ?: '',
                'register_name' => $this->config->item('register_name') ?: 'POS Terminal',
                'stock_locations' => $all_locations
            )
        ], 200);
    }
    
    /**
     * POST /api/items/{item_id}/adjust
     * Adjust inventory quantity for an item
     * 
     * Request body:
     * {
     *   "location_id": 1,
     *   "adjustment": 5,  // positive for add, negative for subtract
     *   "comment": "Stock adjustment from mobile"
     * }
     */
    public function items_adjust($item_id)
    {
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        if (!isset($input['location_id']) || !isset($input['adjustment'])) {
            $this->_json_response([
                'success' => false,
                'message' => 'Missing required fields: location_id, adjustment'
            ], 400);
            return;
        }
        
        $location_id = (int)$input['location_id'];
        $adjustment = (float)$input['adjustment'];
        $comment = $input['comment'] ?? 'Mobile inventory adjustment';
        
        // Load required models
        $this->load->model('Item');
        $this->load->model('Item_quantity');
        $this->load->model('Inventory');
        $this->load->model('Employee');
        
        // Get item info
        $item_info = $this->Item->get_info($item_id);
        if (!$item_info) {
            $this->_json_response([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
            return;
        }
        
        // Get employee ID from session
        $employee_info = $this->Employee->get_logged_in_employee_info();
        $employee_id = $employee_info ? $employee_info->person_id : 1;
        
        // Insert inventory transaction
        $inv_data = array(
            'trans_date' => date('Y-m-d H:i:s'),
            'trans_items' => $item_id,
            'trans_user' => $employee_id,
            'trans_location' => $location_id,
            'trans_comment' => $comment,
            'trans_inventory' => $adjustment
        );
        
        $this->Inventory->insert($inv_data);
        
        // Update item quantity
        $item_quantity = $this->Item_quantity->get_item_quantity($item_id, $location_id);
        $new_quantity = $item_quantity->quantity + $adjustment;
        
        $item_quantity_data = array(
            'item_id' => $item_id,
            'location_id' => $location_id,
            'quantity' => $new_quantity
        );
        
        if ($this->Item_quantity->save($item_quantity_data, $item_id, $location_id)) {
            $this->_json_response([
                'success' => true,
                'message' => 'Inventory adjusted successfully',
                'new_quantity' => $new_quantity
            ], 200);
        } else {
            $this->_json_response([
                'success' => false,
                'message' => 'Failed to update quantity'
            ], 500);
        }
    }
    
    /**
     * POST /api/auth/logout
     * Logout current user and invalidate token
     */
    public function logout()
    {
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Clear session
        $this->session->unset_userdata('mobile_api_token');
        $this->Employee->logout();
        
        $this->_json_response([
            'success' => true,
            'message' => 'Logged out successfully'
        ], 200);
    }
    
    /**
     * POST /api/devices/register
     * Register a new mobile device
     * 
     * Request body:
     * {
     *   "device_uuid": "generated-uuid",
     *   "device_name": "John's iPhone",
     *   "device_type": "ios",
     *   "api_key": "generated-key",
     *   "app_version": "1.0.0",
     *   "os_version": "iOS 17.2"
     * }
     */
    public function devices_register()
    {
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Get JSON input
        $json_input = json_decode(file_get_contents('php://input'), true);
        
        if (!$json_input) {
            $this->_json_response([
                'success' => false,
                'message' => 'Invalid JSON'
            ], 400);
            return;
        }
        
        // Validate required fields
        $required = ['device_uuid', 'device_name', 'device_type', 'api_key'];
        foreach ($required as $field) {
            if (empty($json_input[$field])) {
                $this->_json_response([
                    'success' => false,
                    'message' => "Missing required field: $field"
                ], 400);
                return;
            }
        }
        
        // Register device
        $result = $this->Mobile_device->register_device($json_input);
        
        if ($result['success']) {
            // Get backend URL for response
            $backend_url = base_url();
            
            $this->_json_response([
                'success' => true,
                'device_id' => $result['device_id'],
                'device_uuid' => $json_input['device_uuid'],
                'backend_url' => $backend_url,
                'message' => $result['message']
            ], 200);
        } else {
            $this->_json_response([
                'success' => false,
                'message' => $result['message']
            ], 400);
        }
    }
    
    /**
     * POST /api/devices/heartbeat
     * Update device last sync timestamp
     */
    public function devices_heartbeat()
    {
        if ($this->input->method() !== 'post') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Validate device
        $device_id = $this->_validate_device();
        
        // Get optional employee_id from request
        $json_input = json_decode(file_get_contents('php://input'), true);
        $employee_id = isset($json_input['employee_id']) ? $json_input['employee_id'] : null;
        
        // Update heartbeat
        $this->Mobile_device->update_heartbeat($device_id, $employee_id);
        
        $this->_json_response([
            'success' => true,
            'message' => 'Heartbeat updated'
        ], 200);
    }
    
    /**
     * GET /api/devices/validate
     * Validate device credentials
     */
    public function devices_validate()
    {
        if ($this->input->method() !== 'get') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Validate device
        $device_id = $this->_validate_device();
        
        // Get device info
        $device = $this->Mobile_device->get_device($device_id);
        
        $this->_json_response([
            'success' => true,
            'device' => [
                'device_id' => $device->device_id,
                'device_name' => $device->device_name,
                'device_type' => $device->device_type,
                'status' => $device->status,
                'last_sync_at' => $device->last_sync_at
            ]
        ], 200);
    }
    
    /**
     * POST /api/sales
     * Create a new sale from mobile app
     */
    public function sales()
    {
        log_message('info', 'sales: Endpoint called');
        
        if ($this->input->method() !== 'post') {
            $this->_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            log_message('info', 'sales: Loading models');
            $this->load->model('Sale');
            $this->load->model('Item');
            $this->load->model('Inventory');
            $this->load->model('Item_quantity');
            
            log_message('info', 'sales: Validating device');
            $device_id = $this->_validate_device();
            log_message('info', 'sales: Device validated: ' . $device_id);
            
            $raw_input = file_get_contents('php://input');
            log_message('debug', 'sales: Raw input: ' . substr($raw_input, 0, 500));
            
            $data = json_decode($raw_input, true);
            
            if (!$data || !isset($data['employee_id']) || !isset($data['items']) || !isset($data['payments'])) {
                log_message('error', 'sales: Invalid request data - ' . json_encode($data));
                $this->_json_response(['success' => false, 'message' => 'Invalid request data'], 400);
                return;
            }
            
            log_message('info', 'sales: Request data validated. Employee: ' . $data['employee_id'] . ', Items: ' . count($data['items']));
            
            $sale_time = isset($data['sale_time']) ? $data['sale_time'] : date('Y-m-d H:i:s');
            $employee_id = (int)$data['employee_id'];
            $customer_id = isset($data['customer_id']) ? (int)$data['customer_id'] : null;
            $comment = isset($data['comment']) ? $data['comment'] : 'Mobile POS Sale';
            
            // Build cart in the format expected by Sale model
            $cart = array();
            $line = 1;
            foreach ($data['items'] as $item) {
                $item_info = $this->Item->get_info($item['item_id']);
                
                if (!$item_info) {
                    throw new Exception('Item not found: ' . $item['item_id']);
                }
                
                $cart[] = array(
                    'item_id' => $item['item_id'],
                    'line' => $line++,
                    'description' => $item_info->name,
                    'serialnumber' => '',
                    'quantity' => $item['quantity'],
                    'price' => $item['unit_price'],
                    'cost_price' => $item['cost_price'],
                    'discount' => 0,
                    'discount_type' => FIXED,
                    'item_location' => $item['location_id'],
                    'print_option' => 0
                );
            }
            
            // Build payments in the format expected by Sale model
            $payments = array();
            foreach ($data['payments'] as $payment) {
                $payments[] = array(
                    'payment_type' => $payment['payment_type'],
                    'payment_amount' => $payment['payment_amount'],
                    'cash_refund' => 0,
                    'cash_adjustment' => 0,
                    'employee_id' => $employee_id
                );
            }
            
            // Prepare sale_data for Sale model
            $sale_data = array(
                'sale_type' => SALE_TYPE_POS,
                'discount_amount' => 0,
                'discount_type' => 0
            );
            
            // Temporarily override sale_time in sales_data by setting it after calling save
            // Use Sale model's save() method which handles invoice generation, taxes, etc.
            $sale_id = $this->Sale->save(
                -1,                    // sale_id (-1 for new sale)
                $sale_data,            // sale data
                $payments,             // payments
                $employee_id,          // employee_id
                $customer_id,          // customer_id
                $comment,              // comment
                $cart,                 // cart items
                array(array(), array()), // sales_taxes (empty for mobile)
                array(),               // customer_data
                array(),               // items (we use cart)
                null,                  // invoice_number (auto-generated)
                null,                  // work_order_number
                null,                  // quote_number
                COMPLETED              // sale_status
            );
            
            if ($sale_id == -1) {
                throw new Exception('Sale model returned error');
            }
            
            // Update sale_time to match mobile app's sale_time if different
            if ($sale_time != date('Y-m-d H:i:s')) {
                $this->db->where('sale_id', $sale_id);
                $this->db->update('sales', array('sale_time' => $sale_time));
                
                // Also update inventory trans_date
                $this->Inventory->update('POS '.$sale_id, array('trans_date' => $sale_time));
            }
            
            log_message('info', 'sales: Successfully created sale ' . $sale_id . ' from device ' . $device_id);
            
            $this->_json_response(['success' => true, 'sale_id' => $sale_id], 201);
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'sales: Exception caught - ' . $e->getMessage());
            log_message('error', 'sales: Stack trace - ' . $e->getTraceAsString());
            $this->_json_response(['success' => false, 'message' => 'Failed to create sale: ' . $e->getMessage()], 500);
        } catch (Throwable $e) {
            log_message('error', 'sales: Fatal error - ' . $e->getMessage());
            log_message('error', 'sales: Stack trace - ' . $e->getTraceAsString());
            $this->_json_response(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * POST /api/sales/sync
     * Batch sync offline sales
     */
    public function sales_sync()
    {
        if ($this->input->method() !== 'post') {
            $this->_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        $this->load->model('Sale');
        $this->load->model('Item');
        $this->load->model('Inventory');
        $this->load->model('Item_quantity');
        
        $device_id = $this->_validate_device();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['sales'])) {
            log_message('error', 'sales_sync: Invalid request data');
            $this->_json_response(['success' => false, 'message' => 'Invalid request data'], 400);
            return;
        }
        
        log_message('info', 'sales_sync: Starting sync for device ' . $device_id . ' with ' . count($data['sales']) . ' sales');
        
        // Start sync session
        $sync_id = $this->Sync->start_sync($device_id, 'sales', 'push');
        
        $results = array();
        $successful_count = 0;
        $failed_count = 0;
        
        foreach ($data['sales'] as $sale_data) {
            try {
                $sale_time = $sale_data['sale_time'];
                $employee_id = (int)$sale_data['employee_id'];
                $customer_id = isset($sale_data['customer_id']) ? (int)$sale_data['customer_id'] : null;
                $comment = isset($sale_data['comment']) ? $sale_data['comment'] : 'Mobile Sale';
                
                // Build cart in Sale model format
                $cart = array();
                $line = 1;
                foreach ($sale_data['items'] as $item) {
                    $item_info = $this->Item->get_info($item['item_id']);
                    
                    if (!$item_info) {
                        log_message('error', 'sales_sync: Item not found: ' . $item['item_id']);
                        throw new Exception('Item not found: ' . $item['item_id']);
                    }
                    
                    $cart[] = array(
                        'item_id' => $item['item_id'],
                        'line' => $line++,
                        'description' => $item_info->name,
                        'serialnumber' => '',
                        'quantity' => $item['quantity'],
                        'price' => $item['unit_price'],
                        'cost_price' => $item['cost_price'],
                        'discount' => 0,
                        'discount_type' => FIXED,
                        'item_location' => $item['location_id'],
                        'print_option' => 0
                    );
                }
                
                // Build payments in Sale model format
                $payments = array();
                foreach ($sale_data['payments'] as $payment) {
                    $payments[] = array(
                        'payment_type' => $payment['payment_type'],
                        'payment_amount' => $payment['payment_amount'],
                        'cash_refund' => 0,
                        'cash_adjustment' => 0,
                        'employee_id' => $employee_id
                    );
                }
                
                // Prepare sale_data for Sale model
                $sale_save_data = array(
                    'sale_type' => SALE_TYPE_POS,
                    'discount_amount' => 0,
                    'discount_type' => 0
                );
                
                // Use Sale model's save() method
                $sale_id = $this->Sale->save(
                    -1,
                    $sale_save_data,
                    $payments,
                    $employee_id,
                    $customer_id,
                    $comment,
                    $cart,
                    array(array(), array()),
                    array(),
                    array(),
                    null,
                    null,
                    null,
                    COMPLETED
                );
                
                if ($sale_id == -1) {
                    throw new Exception('Sale model returned error');
                }
                
                // Update sale_time to match mobile app's sale_time
                if ($sale_time != date('Y-m-d H:i:s')) {
                    $this->db->where('sale_id', $sale_id);
                    $this->db->update('sales', array('sale_time' => $sale_time));
                    $this->Inventory->update('POS '.$sale_id, array('trans_date' => $sale_time));
                }
                
                $results[] = array(
                    'local_sale_id' => isset($sale_data['local_sale_id']) ? $sale_data['local_sale_id'] : null,
                    'remote_sale_id' => $sale_id,
                    'success' => true
                );
                
                $successful_count++;
                log_message('info', 'sales_sync: Successfully synced sale ' . $sale_id);
                
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $failed_count++;
                
                log_message('error', 'sales_sync: Failed to sync sale: ' . $e->getMessage());
                
                $results[] = array(
                    'local_sale_id' => isset($sale_data['local_sale_id']) ? $sale_data['local_sale_id'] : null,
                    'remote_sale_id' => null,
                    'success' => false,
                    'error' => $e->getMessage()
                );
            }
        }
        
        // Complete sync session
        if ($failed_count > 0) {
            $this->Sync->complete_sync($sync_id, 'partial', $failed_count . ' sales failed');
        } else {
            $this->Sync->complete_sync($sync_id, 'completed');
        }
        $this->Sync->update_sync($sync_id, $successful_count, $failed_count);
        
        log_message('info', 'sales_sync: Completed - ' . $successful_count . ' successful, ' . $failed_count . ' failed');
        
        $this->_json_response([
            'success' => true, 
            'results' => $results,
            'summary' => array(
                'total' => count($data['sales']),
                'successful' => $successful_count,
                'failed' => $failed_count
            )
        ], 200);
    }
    
    /**
     * GET /api/sales/:id
     * Get sale details
     */
    public function sales_detail($sale_id)
    {
        if ($this->input->method() !== 'get') {
            $this->_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        $this->load->model('Sale');
        
        if (!$this->Sale->exists($sale_id)) {
            $this->_json_response(['success' => false, 'message' => 'Sale not found'], 404);
            return;
        }
        
        $sale_info = $this->Sale->get_info($sale_id);
        $sale_items = $this->Sale->get_sale_items($sale_id)->result_array();
        $sale_payments = $this->Sale->get_sale_payments($sale_id)->result_array();
        
        $this->_json_response([
            'success' => true,
            'sale' => array(
                'sale_id' => $sale_info->sale_id,
                'sale_time' => $sale_info->sale_time,
                'employee_id' => $sale_info->employee_id,
                'customer_id' => $sale_info->customer_id,
                'total' => $sale_info->amount_due,
                'items' => $sale_items,
                'payments' => $sale_payments
            )
        ], 200);
    }
    
    /**
     * GET /api/permissions/refresh
     * Refresh and return current user's permissions
     * 
     * Response:
     * {
     *   "success": true,
     *   "modules": [
     *     {
     *       "module_id": "sales",
     *       "module_name": "module_sales",
     *       "sort": 1
     *     }
     *   ]
     * }
     */
    public function permissions_refresh()
    {
        // Only accept GET requests
        if ($this->input->method() !== 'get') {
            $this->_json_response([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
            return;
        }
        
        // Validate token
        $token = $this->input->get_request_header('Authorization');
        if (!$token || !$this->_validate_token($token)) {
            $this->_json_response([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
            return;
        }
        
        // Get current user
        $employee_info = $this->Employee->get_logged_in_employee_info();
        if (!$employee_info) {
            $this->_json_response([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
            return;
        }
        
        // Get fresh module permissions directly from database
        $this->db->select('m.module_id, m.name_lang_key, m.sort');
        $this->db->from('vndbx_modules m');
        $this->db->join('vndbx_permissions p', 'p.permission_id = m.module_id');
        $this->db->join('vndbx_grants g', 'g.permission_id = p.permission_id');
        $this->db->where('g.person_id', $employee_info->person_id);
        $this->db->where('m.sort !=', 0);
        $this->db->where('m.module_id !=', 'home'); // Exclude home module for mobile
        $this->db->order_by('m.sort', 'asc');
        
        $query = $this->db->get();
        $modules = array();
        
        foreach ($query->result() as $module) {
            $modules[] = array(
                'module_id' => $module->module_id,
                'module_name' => $module->name_lang_key,
                'sort' => $module->sort
            );
        }
        
        $this->_json_response([
            'success' => true,
            'modules' => $modules
        ], 200);
    }
    
    /**
     * Validate API token
     * 
     * @param string $token The token to validate
     * @return bool True if token is valid, false otherwise
     */
    private function _validate_token($token)
    {
        // Remove "Bearer " prefix if present
        if (strpos($token, 'Bearer ') === 0) {
            $token = substr($token, 7);
        }
        
        // Check if token exists in session
        $stored_token = $this->session->userdata('mobile_api_token');
        
        return $stored_token && hash_equals($stored_token, $token);
    }
}
