<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH . 'controllers/Config.php';

class Config_resource_locations extends Config
{
    /*
     * Resource Location Management
     */
    
    // Show resource location management UI
    public function index()
    {
        $this->load->model('Resource_location');
        
        $data = array();
        $this->load->view('configs/card_resource_location_config', $data);
    }
    
    // Returns resource location cards via AJAX
    public function ajax_resource_location_cards()
    {
        $this->load->model('Resource_location');
        
        $resource_locations = $this->Resource_location->get_all()->result_array();
        
        // For each location, count how many resources are assigned
        foreach($resource_locations as &$location) {
            $location['resource_count'] = $this->Resource_location->has_resources($location['location_id']) ? 1 : 0;
        }
        
        $resource_locations = $this->xss_clean($resource_locations);
        $this->load->view('partial/resource_location_cards', array('locations' => $resource_locations));
    }
    
    // Check if resource location has resources assigned
    public function check_location_has_resources($location_id)
    {
        $this->load->model('Resource_location');
        
        $result = array(
            'has_resources' => $this->Resource_location->has_resources($location_id)
        );
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Save resource location (create or update)
    public function save_resource_location()
    {
        $this->load->model('Resource_location');
        
        // Log the POST data for debugging
        log_message('debug', 'Resource Location POST data: ' . json_encode($_POST));
        
        $location_id = $this->input->post('location_id');
        $location_name = $this->input->post('location_name');
        
        // Log the extracted data
        log_message('debug', "Resource Location Data - ID: $location_id, Name: $location_name");
        
        if (empty($location_name)) {
            log_message('error', 'Resource Location validation failed: Name is required');
            $result = array('success' => false, 'message' => $this->lang->line('config_table_location_required'));
        } else {
            $location_data = array(
                'location_name' => $location_name
            );
            
            try {
                if (empty($location_id)) {
                    // New location
                    log_message('debug', 'Attempting to create new resource location: ' . $location_name);
                    if ($this->Resource_location->save($location_data)) {
                        log_message('debug', 'Successfully created resource location: ' . $location_name);
                        $result = array('success' => true, 'message' => $this->lang->line('config_table_location_added'));
                    } else {
                        log_message('error', 'Failed to create resource location: ' . $location_name);
                        $result = array('success' => false, 'message' => $this->lang->line('config_table_location_error_adding'));
                    }
                } else {
                    // Update existing
                    log_message('debug', 'Attempting to update resource location ID: ' . $location_id);
                    if ($this->Resource_location->save($location_data, $location_id)) {
                        log_message('debug', 'Successfully updated resource location ID: ' . $location_id);
                        $result = array('success' => true, 'message' => $this->lang->line('config_table_location_updated'));
                    } else {
                        log_message('error', 'Failed to update resource location ID: ' . $location_id);
                        $result = array('success' => false, 'message' => $this->lang->line('config_table_location_error_updating'));
                    }
                }
            } catch (Exception $e) {
                log_message('error', 'Exception in resource location save: ' . $e->getMessage());
                $result = array(
                    'success' => false, 
                    'message' => 'System error: ' . $e->getMessage(),
                    'debug' => $e->getTraceAsString()
                );
            }
        }
        
        // Log the result
        log_message('debug', 'Resource Location save result: ' . json_encode($result));
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Delete resource location
    public function delete_resource_location()
    {
        $this->load->model('Resource_location');
        
        $location_id = $this->input->post('location_id');
        
        // Check if location has resources before deleting
        if ($this->Resource_location->has_resources($location_id)) {
            $result = array('success' => false, 'message' => $this->lang->line('config_location_has_tables'));
        } else {
            if ($this->Resource_location->delete($location_id)) {
                $result = array('success' => true, 'message' => $this->lang->line('config_table_location_deleted'));
            } else {
                $result = array('success' => false, 'message' => $this->lang->line('config_table_location_error_deleting'));
            }
        }
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
    
    // Migrate data from table_locations to resource_locations
    public function migrate_locations()
    {
        $this->load->model('Resource_location');
        
        $result = $this->Resource_location->migrate_from_table_locations();
        
        if($result) {
            $result = array('success' => true, 'message' => 'Locations migrated successfully');
        } else {
            $result = array('success' => false, 'message' => 'Failed to migrate locations');
        }
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode($result));
    }
}
?>
