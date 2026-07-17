<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Group class
 * 
 * Manages groups for customers and suppliers
 */
class Group extends CI_Model
{
    const ENTITY_TYPE_CUSTOMER = 0;
    const ENTITY_TYPE_SUPPLIER = 1;
    const ENTITY_TYPE_BOTH = 2;

    /*
    * Get the definition for entity types
    */
    public function get_entity_types()
    {
        return array(
            self::ENTITY_TYPE_CUSTOMER => $this->lang->line('groups_entity_type_customer'),
            self::ENTITY_TYPE_SUPPLIER => $this->lang->line('groups_entity_type_supplier'),
            self::ENTITY_TYPE_BOTH => $this->lang->line('common_both')
        );
    }

    /*
    * Get entity type name by id
    */
    public function get_entity_type_name($entity_type_id)
    {
        // Hardcode entity type names to avoid language file issues
        $types = [
            self::ENTITY_TYPE_CUSTOMER => 'Customer',
            self::ENTITY_TYPE_SUPPLIER => 'Supplier',
            self::ENTITY_TYPE_BOTH => 'Both'
        ];
        return isset($types[$entity_type_id]) ? $types[$entity_type_id] : '';
    }

    /*
    * Determines if a given group_id exists
    */
    public function exists($group_id)
    {
        $this->db->from('groups');
        $this->db->where('group_id', $group_id);
        
        return ($this->db->get()->num_rows() == 1);
    }

    /*
    * Gets total of rows
    */
    public function get_total_rows()
    {
        $this->db->from('groups');
        return $this->db->count_all_results();
    }

    /*
    * Gets information about a particular group
    */
    public function get_info($group_id)
    {
        $this->db->from('groups');
        $this->db->where('group_id', $group_id);
        
        $query = $this->db->get();
        
        if($query->num_rows() == 1)
        {
            return $query->row();
        }
        else
        {
            // Create an empty base object
            $group_obj = new stdClass();
            
            foreach($this->db->list_fields('groups') as $field)
            {
                $group_obj->$field = '';
            }
            
            return $group_obj;
        }
    }

    /*
    * Returns all the groups
    */
    public function get_all($entity_type = null, $rows = 0, $limit_from = 0)
    {
        $this->db->from('groups');
        
        // Filter by entity type if provided
        if($entity_type !== null)
        {
            if($entity_type == self::ENTITY_TYPE_CUSTOMER || $entity_type == self::ENTITY_TYPE_SUPPLIER)
            {
                $this->db->where_in('entity_type', array($entity_type, self::ENTITY_TYPE_BOTH));
            }
            else
            {
                $this->db->where('entity_type', $entity_type);
            }
        }
        
        $this->db->order_by('name', 'asc');
        
        if($rows > 0)
        {
            $this->db->limit($rows, $limit_from);
        }
        
        return $this->db->get();
    }

    /*
    * Inserts or updates a group
    */
    public function save(&$group_data, $group_id = FALSE)
    {
        if(!$group_id || !$this->exists($group_id))
        {
            // Set current employee as creator if not set
            if(!isset($group_data['created_by']))
            {
                $group_data['created_by'] = $this->Employee->get_logged_in_employee_info()->person_id;
            }
            
            if($this->db->insert('groups', $group_data))
            {
                $group_data['group_id'] = $this->db->insert_id();
                return $group_data['group_id'];
            }
            
            return FALSE;
        }
        
        // Set current employee as updater
        $group_data['updated_by'] = $this->Employee->get_logged_in_employee_info()->person_id;
        
        $this->db->where('group_id', $group_id);
        
        return $this->db->update('groups', $group_data);
    }

    /*
    * Deletes one group
    */
    public function delete($group_id)
    {
        // Make sure group has no members before deleting
        $this->db->from('entity_groups');
        $this->db->where('group_id', $group_id);
        
        if($this->db->count_all_results() > 0)
        {
            return FALSE; // Group has members
        }
        
        $this->db->where('group_id', $group_id);
        
        return $this->db->delete('groups');
    }
    
    /*
    * Deletes a list of groups
    */
    public function delete_list($group_ids)
    {
        // Check if any groups have members
        $this->db->from('entity_groups');
        $this->db->where_in('group_id', $group_ids);
        
        if($this->db->count_all_results() > 0)
        {
            return FALSE; // At least one group has members
        }
        
        $this->db->where_in('group_id', $group_ids);
        
        return $this->db->delete('groups');
    }
    
    /*
    * Assign entity to a group
    */
    public function add_entity($group_id, $entity_type, $entity_id)
    {
        // Verify group exists
        if(!$this->exists($group_id))
        {
            return FALSE;
        }
        
        // Get group info
        $group_info = $this->get_info($group_id);
        
        // Verify entity type is compatible with group type
        if($group_info->entity_type != self::ENTITY_TYPE_BOTH && 
           $group_info->entity_type != $entity_type)
        {
            return FALSE;
        }
        
        // Check if entity is already in this group
        $this->db->from('entity_groups');
        $this->db->where('group_id', $group_id);
        $this->db->where('entity_type', $entity_type);
        $this->db->where('entity_id', $entity_id);
        
        if($this->db->count_all_results() > 0)
        {
            return TRUE; // Already assigned
        }
        
        // Add entity to group
        $entity_group_data = array(
            'group_id' => $group_id,
            'entity_type' => $entity_type,
            'entity_id' => $entity_id,
            'created_by' => $this->Employee->get_logged_in_employee_info()->person_id
        );
        
        return $this->db->insert('entity_groups', $entity_group_data);
    }
    
    /*
    * Remove entity from a group
    */
    public function remove_entity($group_id, $entity_type, $entity_id)
    {
        $this->db->where('group_id', $group_id);
        $this->db->where('entity_type', $entity_type);
        $this->db->where('entity_id', $entity_id);
        
        return $this->db->delete('entity_groups');
    }
    
    /*
    * Get all groups an entity belongs to
    */
    public function get_entity_groups($entity_type, $entity_id)
    {
        $this->db->select('groups.*');
        $this->db->from('entity_groups');
        $this->db->join('groups', 'entity_groups.group_id = groups.group_id');
        $this->db->where('entity_groups.entity_type', $entity_type);
        $this->db->where('entity_groups.entity_id', $entity_id);
        
        return $this->db->get();
    }
    
    /*
    * Get all entities in a group
    */
    public function get_entities_in_group($group_id, $entity_type = null)
    {
        $this->db->from('entity_groups');
        $this->db->where('group_id', $group_id);
        
        if($entity_type !== null)
        {
            $this->db->where('entity_type', $entity_type);
        }
        
        return $this->db->get();
    }
    
    /*
    * Get search suggestions for group
    */
    public function get_search_suggestions($search, $limit = 25)
    {
        $suggestions = array();
        
        $this->db->from('groups');
        $this->db->like('name', $search);
        $this->db->order_by('name', 'asc');
        $this->db->limit($limit);
        
        foreach($this->db->get()->result() as $row)
        {
            $entity_type_name = $this->get_entity_type_name($row->entity_type);
            $suggestions[] = array('value' => $row->group_id, 'label' => $row->name . ' (' . $entity_type_name . ')');
        }
        
        return $suggestions;
    }
    
    /*
    * Get search results for group search
    */
    public function search($search, $rows = 0, $limit_from = 0)
    {
        $this->db->from('groups');
        
        // Only filter if search term is provided
        if(!empty($search))
        {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('description', $search);
            $this->db->group_end();
        }
        
        $this->db->order_by('name', 'asc');
        
        if($rows > 0)
        {
            $this->db->limit($rows, $limit_from);
        }
        
        return $this->db->get();
    }
    
    /*
    * Get count of search results
    */
    public function get_found_rows($search)
    {
        $this->db->from('groups');
        
        // Only filter if search term is provided
        if(!empty($search))
        {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('description', $search);
            $this->db->group_end();
        }
        
        return $this->db->count_all_results();
    }
    
    /*
    * Get all groups available for customers (customer-only or both)
    */
    public function get_all_customer_groups()
    {
        $this->db->from('groups');
        $this->db->where_in('entity_type', array(self::ENTITY_TYPE_CUSTOMER, self::ENTITY_TYPE_BOTH));
        $this->db->order_by('name', 'asc');
        
        return $this->db->get();
    }
    
    /*
    * Get all groups available for suppliers (supplier-only or both)
    */
    public function get_all_supplier_groups()
    {
        $this->db->from('groups');
        $this->db->where_in('entity_type', array(self::ENTITY_TYPE_SUPPLIER, self::ENTITY_TYPE_BOTH));
        $this->db->order_by('name', 'asc');
        
        return $this->db->get();
    }
}
?>
