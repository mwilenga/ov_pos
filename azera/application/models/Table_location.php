<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Table_location class
 * 
 * Manages the table locations data
 */

class Table_location extends CI_Model
{
    public function exists($location_id)
    {
        $this->db->from('table_locations');
        $this->db->where('location_id', $location_id);

        return ($this->db->get()->num_rows() >= 1);
    }

    public function save($location_data, $location_id = FALSE)
    {
        $location_data_to_save = array('location_name' => $location_data['location_name'], 'deleted' => 0);

        if(!$this->exists($location_id))
        {
            return $this->db->insert('table_locations', $location_data_to_save);
        }

        $this->db->where('location_id', $location_id);

        return $this->db->update('table_locations', $location_data_to_save);
    }

    public function get_name($location_id)
    {
        if(empty($location_id))
        {
            return '';
        }
        else
        {
            $this->db->from('table_locations');
            $this->db->where('location_id', $location_id);

            $result = $this->db->get()->row();
            return $result ? $result->location_name : '';
        }
    }

    public function get_all($limit = 10000, $offset = 0, $search = '', $order_by = 'location_name')
    {
        $this->db->from('table_locations');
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
        $this->db->from('table_locations');
        $this->db->where('deleted', 0);

        return $this->db->count_all_results();
    }

    public function delete($location_id)
    {
        $this->db->where('location_id', $location_id);

        return $this->db->update('table_locations', array('deleted' => 1));
    }

    public function get_info($location_id)
    {
        $this->db->from('table_locations');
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
}
?>
