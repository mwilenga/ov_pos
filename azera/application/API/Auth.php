<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Auth Controller for API
 * 
 * This controller handles authentication for the API
 * and provides JWT token management
 */
class Auth extends CI_Controller {

    private $key;
    private $token_expire;
    private $algorithm;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee');
        
        // Set up JWT parameters
        $this->key = $this->config->item('encryption_key');
        $this->token_expire = 86400; // 24 hours
        $this->algorithm = 'HS256';
        
        // Set response content type to JSON
        $this->output->set_content_type('application/json');
        
        // Allow CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit(0);
        }
    }
    
    /**
     * Login endpoint
     * 
     * Authenticates user and returns JWT token
     */
    public function login()
    {
        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        // Validate input
        if (!isset($data['username']) || !isset($data['password'])) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Missing username or password']);
            return;
        }
        
        $username = $data['username'];
        $password = $data['password'];
        
        // Attempt to authenticate
        if ($this->Employee->login($username, $password)) {
            $employee = $this->Employee->get_logged_in_employee_info();
            
            // Generate token
            $token = $this->_generate_token($employee);
            
            echo json_encode([
                'token' => $token,
                'user' => [
                    'person_id' => $employee->person_id,
                    'username' => $employee->username,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name
                ]
            ]);
        } else {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Invalid username or password']);
        }
    }
    
    /**
     * Verify endpoint
     * 
     * Verifies JWT token and returns user information
     */
    public function verify()
    {
        try {
            $token = $this->_get_token();
            if (!$token) {
                $this->output->set_status_header(401);
                echo json_encode(['error' => 'No token provided']);
                return;
            }
            
            $decoded = JWT::decode($token, new Key($this->key, $this->algorithm));
            
            // Check if token data is valid
            if (!isset($decoded->person_id)) {
                $this->output->set_status_header(401);
                echo json_encode(['error' => 'Invalid token data']);
                return;
            }
            
            // Get fresh employee data to ensure it's still valid
            $employee = $this->Employee->get_info($decoded->person_id);
            
            // Check if employee exists and is not deleted
            if ($employee->deleted == 1) {
                $this->output->set_status_header(401);
                echo json_encode(['error' => 'User account is inactive']);
                return;
            }
            
            echo json_encode([
                'user' => [
                    'person_id' => $employee->person_id,
                    'username' => $employee->username,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name
                ]
            ]);
            
        } catch (Exception $e) {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Invalid token: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Refresh endpoint
     * 
     * Refreshes a valid JWT token and returns a new token
     */
    public function refresh()
    {
        try {
            $token = $this->_get_token();
            if (!$token) {
                $this->output->set_status_header(401);
                echo json_encode(['error' => 'No token provided']);
                return;
            }
            
            $decoded = JWT::decode($token, new Key($this->key, $this->algorithm));
            
            // Check if token data is valid
            if (!isset($decoded->person_id)) {
                $this->output->set_status_header(401);
                echo json_encode(['error' => 'Invalid token data']);
                return;
            }
            
            // Get fresh employee data to ensure it's still valid
            $employee = $this->Employee->get_info($decoded->person_id);
            
            // Check if employee exists and is not deleted
            if ($employee->deleted == 1) {
                $this->output->set_status_header(401);
                echo json_encode(['error' => 'User account is inactive']);
                return;
            }
            
            // Generate new token
            $new_token = $this->_generate_token($employee);
            
            echo json_encode([
                'token' => $new_token,
                'user' => [
                    'person_id' => $employee->person_id,
                    'username' => $employee->username,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name
                ]
            ]);
            
        } catch (Exception $e) {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Invalid token: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Helper method to generate JWT token
     */
    private function _generate_token($employee)
    {
        $time = time();
        $payload = [
            'iss' => base_url(), // Issuer
            'aud' => base_url(), // Audience
            'iat' => $time, // Issued at
            'nbf' => $time, // Not before
            'exp' => $time + $this->token_expire, // Expiry
            'person_id' => $employee->person_id,
            'username' => $employee->username,
            'first_name' => $employee->first_name,
            'last_name' => $employee->last_name
        ];
        
        return JWT::encode($payload, $this->key, $this->algorithm);
    }
    
    /**
     * Helper method to get token from request headers
     */
    private function _get_token()
    {
        $headers = getallheaders();
        if (isset($headers['Authorization'])) {
            // Bearer token format: "Bearer [token]"
            $auth_parts = explode(' ', $headers['Authorization']);
            if (count($auth_parts) === 2 && $auth_parts[0] === 'Bearer') {
                return $auth_parts[1];
            }
        }
        
        return null;
    }
}
