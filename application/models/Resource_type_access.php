<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Resource_type_access class
 * 
 * Handles permissions for resource types
 */

class Resource_type_access extends CI_Model
{
    public function exists($resource_type_id = -1)
    {
        $this->db->from('resource_types');
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->where('deleted', 0);

        return ($this->db->get()->num_rows() >= 1);
    }

    public function get_all()
    {
        $this->db->from('resource_types');
        $this->db->where('deleted', 0);

        return $this->db->get();
    }

    public function get_undeleted_all($module_id = 'sales')
    {
        $this->db->from('resource_types');
        $this->db->join('permissions AS permissions', 'permissions.resource_type_id = resource_types.resource_type_id');
        $this->db->join('grants AS grants', 'grants.permission_id = permissions.permission_id');
        $this->db->where('person_id', $this->session->userdata('person_id'));
        $this->db->like('permissions.permission_id', $module_id, 'after');
        $this->db->where('resource_types.deleted', 0);

        return $this->db->get();
    }

    public function show_resource_types($module_id = 'sales')
    {
        $resource_types = $this->get_allowed_resource_types($module_id);

        return count($resource_types) > 0;
    }

    public function multiple_resource_types()
    {
        return $this->get_all()->num_rows() > 1;
    }

    public function get_allowed_resource_types($module_id = 'sales')
    {
        $types = $this->get_undeleted_all($module_id)->result_array();
        $resource_types = array();
        
        foreach($types as $type_data)
        {
            $resource_types[$type_data['resource_type_id']] = $type_data['type_name'];
        }

        return $resource_types;
    }

    public function is_allowed_resource_type($resource_type_id, $module_id = 'sales')
    {
        $this->db->from('resource_types');
        $this->db->join('permissions AS permissions', 'permissions.resource_type_id = resource_types.resource_type_id');
        $this->db->join('grants AS grants', 'grants.permission_id = permissions.permission_id');
        $this->db->where('person_id', $this->session->userdata('person_id'));
        $this->db->like('permissions.permission_id', $module_id, 'after');
        $this->db->where('resource_types.resource_type_id', $resource_type_id);
        $this->db->where('resource_types.deleted', 0);

        return ($this->db->get()->num_rows() == 1);
    }

    public function get_default_resource_type_id($module_id = 'sales')
    {
        $this->db->from('resource_types');
        $this->db->join('permissions AS permissions', 'permissions.resource_type_id = resource_types.resource_type_id');
        $this->db->join('grants AS grants', 'grants.permission_id = permissions.permission_id');
        $this->db->where('person_id', $this->session->userdata('person_id'));
        $this->db->like('permissions.permission_id', $module_id, 'after');
        $this->db->where('resource_types.deleted', 0);
        $this->db->limit(1);

        $row = $this->db->get()->row();
        
        if ($row) {
            return $row->resource_type_id;
        }
        
        // If no matching resource type found with permissions, try to get the first resource type as fallback
        $this->db->from('resource_types');
        $this->db->where('deleted', 0);
        $this->db->limit(1);
        $row = $this->db->get()->row();
        
        return ($row) ? $row->resource_type_id : null;
    }

    public function get_resource_type_name($resource_type_id)
    {
        $this->db->from('resource_types');
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->where('deleted', 0);

        $row = $this->db->get()->row();
        
        return ($row) ? $row->type_name : '';
    }

    /**
     * Insert permissions for a resource type
     * This should be called whenever a new resource type is created
     */
    public function insert_permissions($resource_type_id, $type_name)
    {
        $this->db->trans_start();
        
        // Insert permission for the new resource type
        $this->_insert_new_permission('sales', $resource_type_id, $type_name);
        
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }
    
    /**
     * Insert a new permission for a resource type
     */
    private function _insert_new_permission($module, $resource_type_id, $type_name)
    {
        // Create a safe permission ID by replacing spaces with underscores and making lowercase
        $safe_name = strtolower(str_replace(' ', '_', $type_name));
        
        // Insert permission for resource type: e.g., sales_resource_table
        $permission_id = $module . '_resource_' . $safe_name;
        $permission_data = array(
            'permission_id' => $permission_id, 
            'module_id' => $module, 
            'resource_type_id' => $resource_type_id
        );
        
        $this->db->insert('permissions', $permission_data);

        // Insert grants for all employees
        $employees = $this->Employee->get_all();
        foreach($employees->result_array() as $employee)
        {
            // Get the menu group from the parent permission
            $menu_group = $this->Employee->get_menu_group($module, $employee['person_id']);
            
            $grants_data = array(
                'permission_id' => $permission_id, 
                'person_id' => $employee['person_id'], 
                'menu_group' => $menu_group
            );
            
            $this->db->insert('grants', $grants_data);
        }
    }
    
    /**
     * Update permissions when a resource type is renamed
     */
    public function update_permissions($resource_type_id, $new_type_name)
    {
        // First delete existing permissions for this resource type
        $this->db->where('resource_type_id', $resource_type_id);
        $this->db->delete('permissions');
        
        // Then insert new ones
        return $this->insert_permissions($resource_type_id, $new_type_name);
    }
    
    /**
     * Delete permissions when a resource type is deleted
     */
    public function delete_permissions($resource_type_id)
    {
        $this->db->where('resource_type_id', $resource_type_id);
        return $this->db->delete('permissions');
    }
}
?>
