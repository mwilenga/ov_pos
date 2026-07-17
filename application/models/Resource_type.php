<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Resource_type class
 */

class Resource_type extends CI_Model
{
    /**
     * Determines if a given resource_type_id exists
     */
    public function exists($resource_type_id)
    {
        $this->db->from('resource_types');
        $this->db->where('resource_type_id', $resource_type_id);

        return ($this->db->get()->num_rows() == 1);
    }

    /**
     * Gets total of rows
     */
    public function get_total_rows()
    {
        $this->db->from('resource_types');
        $this->db->where('deleted', 0);

        return $this->db->count_all_results();
    }

    /**
     * Get all resource types
     */
    public function get_all($limit = 10000, $offset = 0)
    {
        $this->db->from('resource_types');
        $this->db->where('deleted', 0);
        $this->db->order_by('type_name', 'asc');
        $this->db->limit($limit);
        $this->db->offset($offset);

        return $this->db->get();
    }

    /**
     * Get info about specific resource type
     */
    public function get_info($resource_type_id)
    {
        $this->db->from('resource_types');
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->where('deleted', 0);
        
        $query = $this->db->get();

        if($query->num_rows() == 1)
        {
            return $query->row();
        }
        else
        {
            // Create object with empty properties
            $resource_type_obj = new stdClass;
            $resource_type_obj->resource_type_id = '';
            $resource_type_obj->type_name = '';
            $resource_type_obj->type_description = '';
            $resource_type_obj->deleted = '';

            return $resource_type_obj;
        }
    }

    /**
     * Check if type has resources
     */
    public function has_resources($resource_type_id)
    {
        $this->db->from('resources');
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->where('deleted', 0);
        
        return ($this->db->count_all_results() > 0);
    }

    /**
     * Insert or update a resource type
     */
    public function save($resource_type_data, $resource_type_id = FALSE)
    {
        $resource_type_data_to_save = array(
            'type_name' => $resource_type_data['type_name'],
            'type_description' => $resource_type_data['type_description'],
            'deleted' => 0
        );

        $this->db->trans_start();

        if(!$this->exists($resource_type_id))
        {
            // Insert new resource type
            $success = $this->db->insert('resource_types', $resource_type_data_to_save);
            
            if ($success) {
                // Get the newly created resource_type_id
                $new_resource_type_id = $this->db->insert_id();
                
                // Load resource type access model for permission handling
                $this->load->model('Resource_type_access');
                
                // Insert permissions for new resource type
                $this->Resource_type_access->insert_permissions(
                    $new_resource_type_id,
                    $resource_type_data['type_name']
                );
            }
        }
        else
        {
            // Get the old name to check if we need to update permissions
            $old_type_data = $this->get_info($resource_type_id);
            $old_type_name = $old_type_data->type_name;
            $new_type_name = $resource_type_data['type_name'];
            
            // Update resource type
            $this->db->where('resource_type_id', $resource_type_id);
            $success = $this->db->update('resource_types', $resource_type_data_to_save);
            
            // If name changed, update permissions
            if ($success && $old_type_name != $new_type_name) {
                // Load resource type access model for permission handling
                $this->load->model('Resource_type_access');
                
                // Update permissions for renamed resource type
                $this->Resource_type_access->update_permissions(
                    $resource_type_id,
                    $new_type_name
                );
            }
        }

        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }

    /**
     * Delete a resource type (soft delete)
     */
    public function delete($resource_type_id)
    {
        $this->db->trans_start();
        
        // Soft delete the resource type
        $this->db->where('resource_type_id', $resource_type_id);
        $success = $this->db->update('resource_types', array('deleted' => 1));
        
        if ($success) {
            // Load resource type access model for permission handling
            $this->load->model('Resource_type_access');
            
            // Delete permissions associated with this resource type
            $this->Resource_type_access->delete_permissions($resource_type_id);
        }
        
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }

    /**
     * Get resource type name
     */
    public function get_name($resource_type_id)
    {
        if(empty($resource_type_id))
        {
            return '';
        }
        else
        {
            $this->db->from('resource_types');
            $this->db->where('resource_type_id', $resource_type_id);
            
            $result = $this->db->get()->row();
            return $result ? $result->type_name : '';
        }
    }

    /**
     * Get resource type dropdown
     */
    public function get_resource_type_dropdown()
    {
        $resource_types = $this->get_all()->result_array();
        
        $type_array = array('' => $this->lang->line('common_none_selected'));
        foreach($resource_types as $type)
        {
            $type_array[$type['resource_type_id']] = $type['type_name'];
        }
        
        return $type_array;
    }
}
?>
