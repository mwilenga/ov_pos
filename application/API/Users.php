<?php defined('BASEPATH') OR exit('No direct script access allowed');

require_once(APPPATH . 'API/JWT_Middleware.php');

/**
 * Users API Controller
 * 
 * Example API controller that extends JWT_Middleware
 * to demonstrate protected API endpoints
 */
class Users extends JWT_Middleware {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee');
    }
    
    /**
     * Get current user profile
     */
    public function profile()
    {
        // User data is already verified and loaded in parent middleware
        $employee = $this->user_data;
        
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $employee->person_id,
                'username' => $employee->username,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'email' => $employee->email,
                'language' => $employee->language,
                'phone_number' => $employee->phone_number
            ]
        ]);
    }
    
    /**
     * Get all users (with pagination)
     * 
     * Example: /api/users?limit=10&offset=0
     */
    public function index()
    {
        // Optional pagination parameters
        $limit = $this->input->get('limit') ? (int)$this->input->get('limit') : 20;
        $offset = $this->input->get('offset') ? (int)$this->input->get('offset') : 0;
        
        // Get employees
        $employees = $this->Employee->get_all($limit, $offset)->result();
        $total = $this->Employee->get_total_rows();
        
        $data = [];
        foreach ($employees as $employee) {
            $data[] = [
                'id' => $employee->person_id,
                'username' => $employee->username,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'email' => $employee->email
            ];
        }
        
        echo json_encode([
            'success' => true,
            'total' => $total,
            'data' => $data,
            'pagination' => [
                'limit' => $limit,
                'offset' => $offset
            ]
        ]);
    }
    
    /**
     * Get user by ID
     */
    public function get($id)
    {
        // Check if user exists
        if (!$this->Employee->exists($id)) {
            $this->output->set_status_header(404);
            echo json_encode(['error' => 'User not found']);
            return;
        }
        
        $employee = $this->Employee->get_info($id);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $employee->person_id,
                'username' => $employee->username,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'email' => $employee->email,
                'phone_number' => $employee->phone_number
            ]
        ]);
    }
}
