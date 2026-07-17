<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Dinner_table class
 */

class Dinner_table extends CI_Model
{
	public function exists($dinner_table_id)
	{
		$this->db->from('dinner_tables');
		$this->db->where('dinner_table_id', $dinner_table_id);

		return ($this->db->get()->num_rows() >= 1);
	}

	public function save($table_data, $dinner_table_id = NULL)
	{
		$table_data_to_save = array('name' => $table_data['name'], 'deleted' => 0);

		// Add location_id if it exists in the input data
		if(isset($table_data['location_id']))
		{
			$table_data_to_save['location_id'] = $table_data['location_id'];
		}

		// If dinner_table_id is NULL or doesn't exist, insert a new record
		if($dinner_table_id === NULL || !$this->exists($dinner_table_id))
		{
			return $this->db->insert('dinner_tables', $table_data_to_save);
		}

		// Otherwise update existing record
		$this->db->where('dinner_table_id', $dinner_table_id);

		return $this->db->update('dinner_tables', $table_data_to_save);
	}

	/**
	Get empty tables
	*/
	public function get_empty_tables($current_dinner_table_id)
	{
		$this->db->from('dinner_tables');
		$this->db->where('status', 0);
		$this->db->or_where('dinner_table_id', $current_dinner_table_id);
		$this->db->where('deleted', 0);

		$empty_tables = $this->db->get()->result_array();

		$empty_tables_array = array();
		foreach($empty_tables as $empty_table)
		{
			$empty_tables_array[$empty_table['dinner_table_id']] = $empty_table['name'];
		}

		return $empty_tables_array;
	}

	public function get_name($dinner_table_id)
	{
		if(empty($dinner_table_id))
		{
			return '';
		}
		else
		{
			$this->db->from('dinner_tables');
			$this->db->where('dinner_table_id', $dinner_table_id);

			return $this->db->get()->row()->name;
		}
	}

	public function is_occupied($dinner_table_id)
	{
		if(empty($dinner_table_id))
		{
			return FALSE;
		}
		else
		{
			$this->db->from('dinner_tables');
			$this->db->where('dinner_table_id', $dinner_table_id);

			return ($this->db->get()->row()->status == 1);
		}
	}

	public function get_all()
	{
		$this->db->from('dinner_tables');
		$this->db->where('dinner_tables.deleted', 0);

		return $this->db->get();
	}

	public function get_all_with_location()
	{
		$this->db->select('dinner_tables.*, resource_locations.location_name');
		$this->db->from('dinner_tables');
		$this->db->join('resource_locations', 'dinner_tables.location_id = resource_locations.location_id', 'left');
		$this->db->where('dinner_tables.deleted', 0);

		return $this->db->get();
	}

	public function get_by_location($location_id)
	{
		$this->db->from('dinner_tables');
		$this->db->where('location_id', $location_id);
		$this->db->where('deleted', 0);

		return $this->db->get();
	}

	/**
	 * Get all locations for dinner tables
	 */
	public function get_all_locations()
	{
		$this->db->from('resource_locations');
		$this->db->where('deleted', 0);
		
		$query = $this->db->get();
		$result = array();
		
		foreach($query->result_array() as $row)
		{
			$result[] = array(
				'location_id' => $row['location_id'],
				'location_name' => $row['location_name']
			);
		}
		
		return $result;
	}
	
	/**
	 * Get all tables by location
	 * 
	 * @param int $location_id
	 * @return array Array of dinner tables in the specified location
	 */
	public function get_all_by_location($location_id)
	{
		$this->db->from('dinner_tables');
		$this->db->where('location_id', $location_id);
		$this->db->where('deleted', 0);
		
		$query = $this->db->get();
		return $query->result_array();
	}

	/**
	Deletes one table
	*/
	public function delete($dinner_table_id)
	{
		$this->db->where('dinner_table_id', $dinner_table_id);

		return $this->db->update('dinner_tables', array('deleted' => 1));
	}

	/**
	 * Get table with location info
	 */
	public function get_info($dinner_table_id)
	{
		$this->db->select('dinner_tables.*, resource_locations.location_name');
		$this->db->from('dinner_tables');
		$this->db->join('resource_locations', 'dinner_tables.location_id = resource_locations.location_id', 'left');
		$this->db->where('dinner_tables.dinner_table_id', $dinner_table_id);

		$query = $this->db->get();

		if($query->num_rows() == 1)
		{
			return $query->row();
		}
		else
		{
			//Create object with empty properties
			$table_obj = new stdClass;
			$table_obj->dinner_table_id = '';
			$table_obj->name = '';
			$table_obj->location_id = '';
			$table_obj->location_name = '';
			$table_obj->status = '';
			$table_obj->deleted = '';

			return $table_obj;
		}
	}

	/**
	 * Occupy table
	 * Ignore the Delivery and Takeaway "tables".  They should never be occupied.
	 */
	public function occupy($dinner_table_id)
	{
		if($dinner_table_id > 2 )
		{
			$this->db->where('dinner_table_id', $dinner_table_id);
			return $this->db->update('dinner_tables', array('status' => 1));
		}
		else
		{
			return true;
		}
	}

	/**
	Release table
	 */
	public function release($dinner_table_id)
	{
		if($dinner_table_id > 2 )
		{
			$this->db->where('dinner_table_id', $dinner_table_id);
			return $this->db->update('dinner_tables', array('status' => 0));
		}
		else
		{
			return true;
		}
	}

	/**
	Swap tables
	 */
	public function swap_tables($release_dinner_table_id, $occupy_dinner_table_id)
	{
		return $this->release($release_dinner_table_id) && $this->occupy($occupy_dinner_table_id);
	}

}
?>
