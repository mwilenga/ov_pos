<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Resource class
 * 
 * Manages the resources data
 */

class Resource extends CI_Model
{
    public function exists($resource_id)
    {
        $this->db->from('resources');
        $this->db->where('resource_id', $resource_id);

        return ($this->db->get()->num_rows() >= 1);
    }

    public function save($resource_data, $resource_id = FALSE)
    {
        $resource_data_to_save = array(
            'resource_name' => $resource_data['resource_name'],
            'resource_type_id' => $resource_data['resource_type_id'],
            'location_id' => $resource_data['location_id'],
            'deleted' => 0
        );
        
        // Add description if provided
        if(isset($resource_data['resource_description'])) {
            $resource_data_to_save['resource_description'] = $resource_data['resource_description'];
        }
        
        // Add status if provided
        if(isset($resource_data['status'])) {
            $resource_data_to_save['status'] = $resource_data['status'];
        }

        if(!$this->exists($resource_id))
        {
            return $this->db->insert('resources', $resource_data_to_save);
        }

        $this->db->where('resource_id', $resource_id);

        return $this->db->update('resources', $resource_data_to_save);
    }

    public function get_name($resource_id)
    {
        if(empty($resource_id))
        {
            return '';
        }
        else
        {
            $this->db->from('resources');
            $this->db->where('resource_id', $resource_id);

            $result = $this->db->get()->row();
            return $result ? $result->resource_name : '';
        }
    }

    public function is_occupied($resource_id)
    {
        if(empty($resource_id))
        {
            return FALSE;
        }
        else
        {
            $this->db->from('resources');
            $this->db->where('resource_id', $resource_id);

            return ($this->db->get()->row()->status == 1);
        }
    }

    public function get_all()
    {
        $this->db->from('resources');
        $this->db->where('resources.deleted', 0);

        return $this->db->get();
    }

    public function get_all_with_details()
    {
        $this->db->select('resources.*, resource_types.type_name, resource_locations.location_name');
        $this->db->from('resources');
        $this->db->join('resource_types', 'resources.resource_type_id = resource_types.resource_type_id', 'left');
        $this->db->join('resource_locations', 'resources.location_id = resource_locations.location_id', 'left');
        $this->db->where('resources.deleted', 0);

        return $this->db->get();
    }

    public function get_by_location($location_id)
    {
        $this->db->from('resources');
        $this->db->where('location_id', $location_id);
        $this->db->where('deleted', 0);

        return $this->db->get();
    }
    
    public function get_by_location_with_type($location_id)
    {
        $this->db->select('resources.*, resource_types.type_name');
        $this->db->from('resources');
        $this->db->join('resource_types', 'resources.resource_type_id = resource_types.resource_type_id', 'left');
        $this->db->where('resources.location_id', $location_id);
        $this->db->where('resources.deleted', 0);

        return $this->db->get();
    }
    
    public function get_by_type($resource_type_id)
    {
        $this->db->from('resources');
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->where('deleted', 0);

        return $this->db->get();
    }
    
    public function get_by_location_and_type($location_id, $resource_type_id)
    {
        $this->db->from('resources');
        $this->db->where('location_id', $location_id);
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->where('deleted', 0);

        return $this->db->get();
    }
    
    /**
     * Get empty resources of a specific type
     * Used for transferring tables in sales module
     */
    public function get_empty_resources($current_resource_id, $resource_type_id = null)
    {
        $this->db->from('resources');
        $this->db->where('status', 0);
        $this->db->or_where('resource_id', $current_resource_id);
        $this->db->where('deleted', 0);
        
        if($resource_type_id !== null) {
            $this->db->where('resource_type_id', $resource_type_id);
        }

        $empty_resources = $this->db->get()->result_array();

        $empty_resources_array = array();
        foreach($empty_resources as $resource)
        {
            $empty_resources_array[$resource['resource_id']] = $resource['resource_name'];
        }

        return $empty_resources_array;
    }

    /**
     * Deletes one resource
     */
    public function delete($resource_id)
    {
        $this->db->where('resource_id', $resource_id);

        return $this->db->update('resources', array('deleted' => 1));
    }

    /**
     * Get resource with location and type info
     */
    public function get_info($resource_id)
    {
        $this->db->select('resources.*, resource_types.type_name, resource_locations.location_name');
        $this->db->from('resources');
        $this->db->join('resource_types', 'resources.resource_type_id = resource_types.resource_type_id', 'left');
        $this->db->join('resource_locations', 'resources.location_id = resource_locations.location_id', 'left');
        $this->db->where('resources.resource_id', $resource_id);

        $query = $this->db->get();

        if($query->num_rows() == 1)
        {
            return $query->row();
        }
        else
        {
            //Create object with empty properties.
            $resource_obj = new stdClass;
            $resource_obj->resource_id = '';
            $resource_obj->resource_name = '';
            $resource_obj->resource_description = '';
            $resource_obj->resource_type_id = '';
            $resource_obj->type_name = '';
            $resource_obj->location_id = '';
            $resource_obj->location_name = '';
            $resource_obj->status = '';
            $resource_obj->deleted = '';

            return $resource_obj;
        }
    }

    /**
     * Occupy resource
     */
    public function occupy($resource_id)
    {
        $this->db->where('resource_id', $resource_id);
        return $this->db->update('resources', array('status' => 1));
    }

    /**
     * Release resource
     */
    public function release($resource_id)
    {
        $this->db->where('resource_id', $resource_id);
        return $this->db->update('resources', array('status' => 0));
    }

    /**
     * Swap resources - for example when transferring a table in sales module
     */
    public function swap_resources($release_resource_id, $occupy_resource_id)
    {
        return $this->release($release_resource_id) && $this->occupy($occupy_resource_id);
    }
    
    /**
     * Migrate dinner tables to resources
     * 
     * @param int $table_resource_type_id - The resource type ID for tables
     * @return boolean Success status
     */
    public function migrate_from_dinner_tables($table_resource_type_id)
    {
        $this->load->model('Dinner_table');
        
        // Get all dinner tables
        $dinner_tables = $this->Dinner_table->get_all()->result_array();
        
        $success = true;
        
        foreach($dinner_tables as $table) {
            // Check if this table has already been migrated
            $this->db->from('resources');
            $this->db->where('resource_name', $table['name']);
            $this->db->where('resource_type_id', $table_resource_type_id);
            $existing = $this->db->get()->row();
            
            if(!$existing) {
                // Create resource data
                $resource_data = array(
                    'resource_name' => $table['name'],
                    'resource_type_id' => $table_resource_type_id,
                    'location_id' => $table['location_id'],
                    'status' => $table['status'],
                    'deleted' => $table['deleted']
                );
                
                // Insert the resource
                $success = $success && $this->save($resource_data);
            }
        }
        
        return $success;
    }
}
?>
