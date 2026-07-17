<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH . 'controllers/Config.php';

class Config_resource_types extends Config
{
    public function __construct()
    {
        parent::__construct('config');
    }
    
    /*
     * Resource Type Management
     */
    
    // Show resource type management UI
    public function index()
    {
        $this->load->model('Resource_type');
        
        $data = array();
        $this->load->view('configs/card_resource_type_config', $data);
    }
    
    // Returns resource type cards via AJAX
    public function ajax_resource_type_cards()
    {
        $this->load->model('Resource_type');
        
        $resource_types = $this->Resource_type->get_all()->result_array();
        
        $resource_types = $this->xss_clean($resource_types);
        $this->load->view('partial/resource_type_cards', array('resource_types' => $resource_types));
    }
    
    // Returns resource types as JSON via AJAX
    public function ajax_resource_types()
    {
        $this->load->model('Resource_type');
        $this->load->model('Resource_type_access');
        
        // If requesting for sales, filter by permissions
        if ($this->input->get('module') == 'sales') {
            $resource_types = $this->Resource_type_access->get_undeleted_all('sales')->result_array();
        } else {
            // Default behavior - get all resource types
            $resource_types = $this->Resource_type->get_all()->result_array();
        }
        
        $resource_types = $this->xss_clean($resource_types);
        
        $result = array(
            'success' => true,
            'resource_types' => $resource_types
        );
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Check if resource type has resources assigned
    public function check_resource_type_has_resources($resource_type_id)
    {
        $this->load->model('Resource_type');
        
        $result = array(
            'has_resources' => $this->Resource_type->has_resources($resource_type_id)
        );
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Save resource type (create or update)
    public function save_resource_type()
    {
        $this->load->model('Resource_type');
        
        // Log the POST data for debugging
        log_message('debug', 'Resource Type POST data: ' . json_encode($_POST));
        
        $resource_type_id = $this->input->post('resource_type_id');
        $type_name = $this->input->post('type_name');
        $type_description = $this->input->post('type_description');
        
        // Log the extracted data
        log_message('debug', "Resource Type Data - ID: $resource_type_id, Name: $type_name");
        
        if (empty($type_name)) {
            log_message('error', 'Resource Type validation failed: Name is required');
            $result = array('success' => false, 'message' => $this->lang->line('config_resource_type_name_required'));
        } else {
            $resource_type_data = array(
                'type_name' => $type_name,
                'type_description' => $type_description
            );
            
            try {
                if (empty($resource_type_id)) {
                    // New resource type
                    log_message('debug', 'Attempting to create new resource type: ' . $type_name);
                    if ($this->Resource_type->save($resource_type_data)) {
                        log_message('debug', 'Successfully created resource type: ' . $type_name);
                        $result = array('success' => true, 'message' => $this->lang->line('config_resource_type_added'));
                    } else {
                        log_message('error', 'Failed to create resource type: ' . $type_name);
                        $result = array('success' => false, 'message' => $this->lang->line('config_resource_type_error_adding'));
                    }
                } else {
                    // Update existing
                    log_message('debug', 'Attempting to update resource type ID: ' . $resource_type_id);
                    if ($this->Resource_type->save($resource_type_data, $resource_type_id)) {
                        log_message('debug', 'Successfully updated resource type ID: ' . $resource_type_id);
                        $result = array('success' => true, 'message' => $this->lang->line('config_resource_type_updated'));
                    } else {
                        log_message('error', 'Failed to update resource type ID: ' . $resource_type_id);
                        $result = array('success' => false, 'message' => $this->lang->line('config_resource_type_error_updating'));
                    }
                }
            } catch (Exception $e) {
                log_message('error', 'Exception in resource type save: ' . $e->getMessage());
                $result = array(
                    'success' => false, 
                    'message' => 'System error: ' . $e->getMessage(),
                    'debug' => $e->getTraceAsString()
                );
            }
        }
        
        // Log the result
        log_message('debug', 'Resource Type save result: ' . json_encode($result));
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Delete resource type
    public function delete_resource_type()
    {
        $this->load->model('Resource_type');
        
        $resource_type_id = $this->input->post('resource_type_id');
        
        // Check if resource type has resources before deleting
        if ($this->Resource_type->has_resources($resource_type_id)) {
            $result = array('success' => false, 'message' => $this->lang->line('config_resource_type_has_resources'));
        } else {
            if ($this->Resource_type->delete($resource_type_id)) {
                $result = array('success' => true, 'message' => $this->lang->line('config_resource_type_deleted'));
            } else {
                $result = array('success' => false, 'message' => $this->lang->line('config_resource_type_error_deleting'));
            }
        }
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
}
?>
