<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once("Secure_Controller.php");

class Home extends Secure_Controller 
{
    public function __construct()
    {
        parent::__construct(NULL, NULL, 'home');
        $this->load->library('user_agent');
        $this->load->model('Employee');
        $this->load->model('Module');
    }

    public function index()
    {
        try {
            // Get logged in employee info
            $employee_info = $this->Employee->get_logged_in_employee_info();
            
            if (!$employee_info) {
                throw new Exception('Failed to load employee information');
            }
            
            // Get allowed modules using correct method name
            $allowed_modules = $this->Module->get_allowed_home_modules($employee_info->person_id)->result();
            
            $data = array(
                'user_info' => $employee_info,
                'allowed_modules' => $allowed_modules
            );

            // Determine which view to load
            if ($this->should_serve_pwa() && file_exists(APPPATH.'views/pwa/home.php')) {
                $this->load->view('pwa/home', $data);
            } else {
                $this->load->view('home/home', $data);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Home controller error: ' . $e->getMessage());
            show_error('An error occurred while loading the page. Please try again later.', 500);
        }
    }

    public function logout()
    {
        $this->Employee->logout();
    }

    public function change_password($employee_id = -1)
    {
        $person_info = $this->Employee->get_info($employee_id);
        foreach(get_object_vars($person_info) as $property => $value) {
            $person_info->$property = $this->xss_clean($value);
        }
        
        $data['person_info'] = $person_info;
        
        if ($this->should_serve_pwa() && file_exists(APPPATH.'views/pwa/form_change_password.php')) {
            $this->load->view('pwa/form_change_password', $data);
        } else {
            $this->load->view('home/form_change_password', $data);
        }
    }

    public function save($employee_id = -1)
    {
        if ($this->input->post('current_password') != '' && $employee_id != -1) {
            if ($this->Employee->check_password($this->input->post('username'), $this->input->post('current_password'))) {
                $employee_data = array(
                    'username' => $this->input->post('username'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'hash_version' => 2
                );

                if ($this->Employee->change_password($employee_data, $employee_id)) {
                    echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('employees_successful_change_password'), 'id' => $employee_id));
                } else {
                    echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('employees_unsuccessful_change_password'), 'id' => -1));
                }
            } else {
                echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('employees_current_password_invalid'), 'id' => -1));
            }
        } else {
            echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('employees_current_password_invalid'), 'id' => -1));
        }
    }
    
    private function should_serve_pwa()
    {
        // Check if PWA is enabled in config
        if ($this->config->item('enable_pwa') === FALSE) {
            return false;
        }

        // Allow URL parameter override
        if ($this->input->get('pwa') !== NULL) {
            return (bool)$this->input->get('pwa');
        }

        // Default to mobile detection
        return $this->agent->is_mobile();
    }

    /**
     * Dashboard view
     * 
     * @param string $dashboard_id Identifier for the dashboard to display
     */
    public function dashboard($dashboard_id = 'default')
    {
        try {
            // Get logged in employee info
            $employee_info = $this->Employee->get_logged_in_employee_info();
            
            if (!$employee_info) {
                throw new Exception('Failed to load employee information');
            }
            
            // Get allowed modules
            $allowed_modules = $this->Module->get_allowed_home_modules($employee_info->person_id)->result();
            
            // This would be expanded to load from database or config in a real implementation
            $available_dashboards = array(
                'default' => 'Default Dashboard',
                // 'sales' => 'Sales Dashboard',
                // 'inventory' => 'Inventory Dashboard'
            );
            
            $data = array(
                'user_info' => $employee_info,
                'allowed_modules' => $allowed_modules,
                'dashboard_id' => $dashboard_id,
                'available_dashboards' => $available_dashboards,
                'currency_symbol' => $this->config->item('currency_symbol')
            );

            $this->load->view('dashboard/dashboard', $data);
            
        } catch (Exception $e) {
            log_message('error', 'Dashboard error: ' . $e->getMessage());
            show_error('An error occurred while loading the dashboard. Please try again later.', 500);
        }
    }
}