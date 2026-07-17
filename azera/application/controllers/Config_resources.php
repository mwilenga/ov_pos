<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH . 'controllers/Config.php';

class Config_resources extends Config
{
    /*
     * Resource Management
     */
    
    // Show resources UI
    public function index()
    {
        $this->load->model('Resource');
        $this->load->model('Resource_location');
        $this->load->model('Resource_type');
        
        $data = array(
            'resource_types' => $this->Resource_type->get_all()->result_array(),
            'resource_locations' => $this->Resource_location->get_all()->result_array(),
        );
        $this->load->view('configs/card_resource_config', $data);
    }
    
    // Returns resource cards via AJAX
    public function ajax_resource_cards($location_id = null)
    {
        $this->load->model('Resource');
        
        if($location_id) {
            $resources = $this->Resource->get_by_location($location_id)->result_array();
        } else {
            $resources = $this->Resource->get_all()->result_array();
        }
        
        $resources = $this->xss_clean($resources);
        $this->load->view('partial/resource_cards', array('resources' => $resources));
    }
    
    // Check if resource has dependencies
    public function check_resource_has_dependencies($resource_id)
    {
        $this->load->model('Resource');
        
        // In the future, implement checks for resource dependencies
        // For now, just return false since we're just starting the implementation
        $result = array(
            'has_dependencies' => false
        );
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Save resource (create or update)
    public function save_resource()
    {
        $this->load->model('Resource');
        
        // Log the POST data for debugging
        log_message('debug', 'Resource POST data: ' . json_encode($_POST));
        
        $resource_id = $this->input->post('resource_id');
        $resource_name = $this->input->post('resource_name');
        $resource_description = $this->input->post('resource_description');
        $resource_type_id = $this->input->post('resource_type_id');
        $location_id = $this->input->post('location_id');
        
        // Log the extracted data
        log_message('debug', "Resource Data - ID: $resource_id, Name: $resource_name, Type ID: $resource_type_id, Location ID: $location_id");
        
        if (empty($resource_name)) {
            log_message('error', 'Resource validation failed: Name is required');
            $result = array('success' => false, 'message' => $this->lang->line('config_resource_name_required'));
        } else {
            $resource_data = array(
                'resource_name' => $resource_name,
                'resource_type_id' => $resource_type_id,
                'location_id' => $location_id
            );
            
            // Add description if provided
            if (!empty($resource_description)) {
                $resource_data['resource_description'] = $resource_description;
            }
            
            try {
                if (empty($resource_id)) {
                    // New resource
                    log_message('debug', 'Attempting to create new resource: ' . $resource_name);
                    if ($this->Resource->save($resource_data)) {
                        log_message('debug', 'Successfully created resource: ' . $resource_name);
                        $result = array('success' => true, 'message' => $this->lang->line('config_resource_added'));
                    } else {
                        log_message('error', 'Failed to create resource: ' . $resource_name);
                        $result = array('success' => false, 'message' => $this->lang->line('config_resource_error_adding'));
                    }
                } else {
                    // Update existing
                    log_message('debug', 'Attempting to update resource ID: ' . $resource_id);
                    if ($this->Resource->save($resource_data, $resource_id)) {
                        log_message('debug', 'Successfully updated resource ID: ' . $resource_id);
                        $result = array('success' => true, 'message' => $this->lang->line('config_resource_updated'));
                    } else {
                        log_message('error', 'Failed to update resource ID: ' . $resource_id);
                        $result = array('success' => false, 'message' => $this->lang->line('config_resource_error_updating'));
                    }
                }
            } catch (Exception $e) {
                log_message('error', 'Exception in resource save: ' . $e->getMessage());
                $result = array(
                    'success' => false, 
                    'message' => 'System error: ' . $e->getMessage(),
                    'debug' => $e->getTraceAsString()
                );
            }
        }
        
        // Log the result
        log_message('debug', 'Resource save result: ' . json_encode($result));
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Delete resource
    public function delete_resource()
    {
        $this->load->model('Resource');
        
        $resource_id = $this->input->post('resource_id');
        
        // Check for dependencies before deleting
        $has_dependencies = false; // Placeholder for future implementation
        
        if ($has_dependencies) {
            $result = array('success' => false, 'message' => $this->lang->line('config_resource_has_dependencies'));
        } else {
            if ($this->Resource->delete($resource_id)) {
                $result = array('success' => true, 'message' => $this->lang->line('config_resource_deleted'));
            } else {
                $result = array('success' => false, 'message' => $this->lang->line('config_resource_error_deleting'));
            }
        }
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Migrate dinner tables to resources
    public function migrate_tables()
    {
        $this->load->model('Resource');
        $this->load->model('Resource_type');
        
        $resource_type_id = $this->input->post('resource_type_id');
        
        // If no resource type provided, find a table-related type or use the first available
        if(empty($resource_type_id)) {
            $resource_types = $this->Resource_type->get_all()->result_array();
            foreach($resource_types as $type) {
                if(stripos($type['type_name'], 'table') !== false) {
                    $resource_type_id = $type['resource_type_id'];
                    break;
                }
            }
            
            // If still no match, use the first available
            if(empty($resource_type_id) && !empty($resource_types)) {
                $resource_type_id = $resource_types[0]['resource_type_id'];
            }
        }
        
        if(empty($resource_type_id)) {
            $result = array('success' => false, 'message' => 'No resource type available for tables migration');
        } else {
            $result = $this->Resource->migrate_from_dinner_tables($resource_type_id);
            
            if($result) {
                $result = array('success' => true, 'message' => 'Tables migrated successfully');
            } else {
                $result = array('success' => false, 'message' => 'Failed to migrate tables');
            }
        }
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
}
?>
