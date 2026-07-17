<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'core/MY_Controller.php';

class MY_Secure_Controller extends MY_Controller 
{
    /*
    * Controllers that are considered secure extend MY_Secure_Controller
    */
    public function __construct($module_id = NULL, $submodule_id = NULL, $menu_group = NULL)
    {
        parent::__construct(); // Calls MY_Controller's constructor first
        
        $this->load->model('Employee');
        $model = $this->Employee;

        if(!$model->is_logged_in())
        {
            redirect('login');
        }

        $logged_in_employee_info = $model->get_logged_in_employee_info();
        if(!$model->has_module_grant($module_id, $logged_in_employee_info->person_id) || 
            (isset($submodule_id) && !$model->has_module_grant($submodule_id, $logged_in_employee_info->person_id)))
        {
            redirect('no_access/' . $module_id . '/' . $submodule_id);
        }

        // Load up global data visible to all the loaded views
        $this->load->library('session');
        if($menu_group == NULL)
        {
            $menu_group = $this->session->userdata('menu_group');
        }
        else
        {
            $this->session->set_userdata('menu_group', $menu_group);
        }

        // Load the Module model if not already loaded
        if (!property_exists($this, 'Module')) {
            $this->load->model('Module');
        }

        if($menu_group == 'home')
        {
            $allowed_modules = $this->Module->get_allowed_home_modules($logged_in_employee_info->person_id);
        }
        else
        {
            $allowed_modules = $this->Module->get_allowed_office_modules($logged_in_employee_info->person_id);
        }

        foreach($allowed_modules->result() as $module)
        {
            $data['allowed_modules'][] = $module;
        }

        $data['user_info'] = $logged_in_employee_info;
        $data['controller_name'] = $module_id;

        $this->load->vars($data);
    }
    
    /*
    * Internal method to do XSS clean in the derived classes
    */
    protected function xss_clean($str, $is_image = FALSE)
    {
        // This setting is configurable in application/config/config.php.
        // Users can disable the XSS clean for performance reasons
        // (cases like intranet installation with no Internet access)
        if($this->config->item('ospos_xss_clean') == FALSE)
        {
            return $str;
        }
        else
        {
            return $this->security->xss_clean($str, $is_image);
        }
    }

    public function numeric($str)
    {
        return parse_decimals($str);
    }

    public function check_numeric()
    {
        $result = TRUE;

        foreach($this->input->get() as $str)
        {
            $result &= parse_decimals($str);
        }

        echo $result !== FALSE ? 'true' : 'false';
    }

    // Basic set of methods most OSPOS Controllers will implement
    public function index() { return FALSE; }
    public function search() { return FALSE; }
    public function suggest_search() { return FALSE; }
    public function view($data_item_id = -1) { return FALSE; }
    public function save($data_item_id = -1) { return FALSE; }
    public function delete() { return FALSE; }
}