<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * JWT Authentication Middleware
 * 
 * This class provides middleware functionality for JWT authentication
 * in API controllers. It can be extended by other API controllers
 * to enforce authentication.
 */
class JWT_Middleware extends CI_Controller {

    protected $key;
    protected $algorithm;
    protected $decoded_token;
    protected $user_data;
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee');
        
        // Set up JWT parameters
        $this->key = $this->config->item('encryption_key');
        $this->algorithm = 'HS256';
        
        // Set response content type to JSON
        $this->output->set_content_type('application/json');
        
        // Allow CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit(0);
        }
        
        // Verify token on construct, except for explicitly excluded methods
        $excluded_methods = array('options');
        if (!in_array($this->router->method, $excluded_methods)) {
            $this->verify_token();
        }
    }
    
    /**
     * Verify JWT token from the request
     * Returns true if token is valid, otherwise sends error response and returns false
     */
    protected function verify_token()
    {
        try {
            $token = $this->get_token();
            if (!$token) {
                $this->send_unauthorized('No token provided');
                return false;
            }
            
            $this->decoded_token = JWT::decode($token, new Key($this->key, $this->algorithm));
            
            // Check if token data is valid
            if (!isset($this->decoded_token->person_id)) {
                $this->send_unauthorized('Invalid token data');
                return false;
            }
            
            // Get employee data
            $employee = $this->Employee->get_info($this->decoded_token->person_id);
            
            // Check if employee exists and is not deleted
            if ($employee->deleted == 1) {
                $this->send_unauthorized('User account is inactive');
                return false;
            }
            
            // Store user data for controller access
            $this->user_data = $employee;
            
            return true;
            
        } catch (Exception $e) {
            $this->send_unauthorized('Invalid token: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get token from request headers
     */
    protected function get_token()
    {
        $headers = $this->get_all_headers();
        if (isset($headers['Authorization'])) {
            // Bearer token format: "Bearer [token]"
            $auth_parts = explode(' ', $headers['Authorization']);
            if (count($auth_parts) === 2 && $auth_parts[0] === 'Bearer') {
                return $auth_parts[1];
            }
        }
        
        return null;
    }
    
    /**
     * Get all headers (compatibility function)
     */
    protected function get_all_headers()
    {
        if (function_exists('getallheaders')) {
            return getallheaders();
        }
        
        $headers = array();
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        
        // Add Authorization header which is often not prefixed with HTTP_
        if (isset($_SERVER['Authorization'])) {
            $headers['Authorization'] = $_SERVER['Authorization'];
        } elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $headers['Authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        
        return $headers;
    }
    
    /**
     * Send unauthorized response and exit
     */
    protected function send_unauthorized($message = 'Unauthorized')
    {
        $this->output->set_status_header(401);
        echo json_encode(['error' => $message]);
        exit;
    }
}
