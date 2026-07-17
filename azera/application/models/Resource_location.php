<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Resource_location class
 * 
 * Manages the resource locations data
 */

class Resource_location extends CI_Model
{
    public function exists($location_id)
    {
        $this->db->from('resource_locations');
        $this->db->where('location_id', $location_id);

        return ($this->db->get()->num_rows() >= 1);
    }

    public function save($location_data, $location_id = FALSE)
    {
        $location_data_to_save = array(
            'location_name' => $location_data['location_name'],
            'deleted' => 0
        );

        if(!$this->exists($location_id))
        {
            return $this->db->insert('resource_locations', $location_data_to_save);
        }

        $this->db->where('location_id', $location_id);

        return $this->db->update('resource_locations', $location_data_to_save);
    }

    public function get_name($location_id)
    {
        if(empty($location_id))
        {
            return '';
        }
        else
        {
            $this->db->from('resource_locations');
            $this->db->where('location_id', $location_id);

            $result = $this->db->get()->row();
            return $result ? $result->location_name : '';
        }
    }

    public function get_all($limit = 10000, $offset = 0, $search = '', $order_by = 'location_name')
    {
        $this->db->from('resource_locations');
        $this->db->where('deleted', 0);

        if(!empty($search))
        {
            $this->db->like('location_name', $search);
        }

        $this->db->order_by($order_by);
        $this->db->limit($limit);
        $this->db->offset($offset);

        return $this->db->get();
    }

    // No longer filtering by resource type since it's not in the schema
    public function get_by_resource_type($limit = 10000, $offset = 0)
    {
        return $this->get_all($limit, $offset);
    }

    public function get_location_dropdown()
    {
        
        $locations = $this->get_all()->result_array();
        
        $location_array = array('' => $this->lang->line('common_none_selected'));
        foreach($locations as $location)
        {
            $location_array[$location['location_id']] = $location['location_name'];
        }
        
        return $location_array;
    }

    public function get_count_all()
    {
        $this->db->from('resource_locations');
        $this->db->where('deleted', 0);

        return $this->db->count_all_results();
    }

    public function delete($location_id)
    {
        $this->db->where('location_id', $location_id);

        return $this->db->update('resource_locations', array('deleted' => 1));
    }

    public function get_info($location_id)
    {
        $this->db->from('resource_locations');
        $this->db->where('location_id', $location_id);
        
        $query = $this->db->get();

        if($query->num_rows() == 1)
        {
            return $query->row();
        }
        else
        {
            //Create object with empty properties.
            $location_obj = new stdClass;
            $location_obj->location_id = '';
            $location_obj->location_name = '';
            $location_obj->deleted = '';

            return $location_obj;
        }
    }

    /**
     * Checks if location has resources
     */
    public function has_resources($location_id)
    {
        $this->db->from('resources');
        $this->db->where('location_id', $location_id);
        $this->db->where('deleted', 0);
        
        return ($this->db->count_all_results() > 0);
    }

    /**
     * Migrate data from table_locations to resource_locations
     */
    public function migrate_from_table_locations()
    {
        $this->load->model('Table_location');
        
        // Get all table locations
        $table_locations = $this->Table_location->get_all()->result_array();
        
        foreach($table_locations as $location) {
            // Check if this location has already been migrated
            $this->db->from('resource_locations');
            $this->db->where('location_name', $location['location_name']);
            $existing = $this->db->get()->row();
            
            if (!$existing) {
                // Insert new location
                $this->db->insert('resource_locations', array(
                    'location_name' => $location['location_name'],
                    'deleted' => $location['deleted']
                ));
                
                $new_id = $this->db->insert_id();
                
                // Update dinner tables that reference this location
                $this->db->where('location_id', $location['location_id']);
                $this->db->update('dinner_tables', array('location_id' => $new_id));
            }
        }
        
        return true;
    }
}
?>
