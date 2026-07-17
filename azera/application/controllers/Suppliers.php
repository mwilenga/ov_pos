<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Persons.php");

class Suppliers extends Persons
{
	public function __construct()
	{
		parent::__construct('suppliers');
		
		// Load Group model for supplier groups functionality
		$this->load->model('Group');
	}

	public function index()
	{
		$data['table_headers'] = $this->xss_clean(get_suppliers_manage_table_headers());

		$this->load->view('people/manage', $data);
	}

	/*
	Gets one row for a supplier manage table. This is called using AJAX to update one row.
	*/
	public function get_row($row_id)
	{
		$data_row = $this->xss_clean(get_supplier_data_row($this->Supplier->get_info($row_id)));
		$data_row['category'] = $this->Supplier->get_category_name($data_row['category']);

		echo json_encode($data_row);
	}
	
	/*
	Returns Supplier table data rows. This will be called with AJAX.
	*/
	public function search()
	{
		$search = $this->input->get('search');
		$limit  = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort   = $this->input->get('sort');
		$order  = $this->input->get('order');
		$group_id = $this->input->get('group_id');

		$suppliers = $this->Supplier->search($search, $limit, $offset, $sort, $order, FALSE, $group_id);
		$total_rows = $this->Supplier->get_found_rows($search, $group_id);

		$data_rows = array();
		foreach($suppliers->result() as $supplier)
		{
			$row = $this->xss_clean(get_supplier_data_row($supplier));
			$row['category'] = $this->Supplier->get_category_name($row['category']);
			$data_rows[] = $row;
		}

		echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
	}
	
	/*
	Gives search suggestions based on what is being searched for
	*/
	public function suggest()
	{
		$suggestions = $this->xss_clean($this->Supplier->get_search_suggestions($this->input->get('term'), TRUE));

		echo json_encode($suggestions);
	}

	public function suggest_search()
	{
		$suggestions = $this->xss_clean($this->Supplier->get_search_suggestions($this->input->post('term'), FALSE));

		echo json_encode($suggestions);
	}
	
	/*
	Loads the supplier edit form
	*/
	public function view($supplier_id = -1)
	{
		$info = $this->Supplier->get_info($supplier_id);
		foreach(get_object_vars($info) as $property => $value)
		{
			$info->$property = $this->xss_clean($value);
		}
		$data['person_info'] = $info;
		$data['categories'] = $this->Supplier->get_categories();
		
		// Get all supplier groups
		$supplier_groups = $this->Group->get_all_supplier_groups();
		$data['supplier_groups'] = array();
		
		// Format groups for dropdown
		foreach($supplier_groups->result() as $group)
		{
			$data['supplier_groups'][$group->group_id] = $group->name;
		}
		
		// Get supplier's current group assignments if not a new supplier
		if($supplier_id != -1)
		{
			$data['selected_groups'] = array();
			$assigned_groups = $this->Group->get_entity_groups(Group::ENTITY_TYPE_SUPPLIER, $supplier_id);
			
			foreach($assigned_groups->result() as $group)
			{
				$data['selected_groups'][] = $group->group_id;
			}
		}
		else
		{
			$data['selected_groups'] = array();
		}

		$this->load->view("suppliers/form", $data);
	}
	
	/*
	Inserts/updates a supplier
	*/
	public function save($supplier_id = -1)
	{
		$first_name = $this->xss_clean($this->input->post('first_name'));
		$last_name = $this->xss_clean($this->input->post('last_name'));
		$email = $this->xss_clean(strtolower($this->input->post('email')));

		// format first and last name properly
		$first_name = $this->nameize($first_name);
		$last_name = $this->nameize($last_name);

		$person_data = array(
			'first_name' => $first_name,
			'last_name' => $last_name,
			'gender' => $this->input->post('gender'),
			'email' => $email,
			'phone_number' => $this->input->post('phone_number'),
			'address_1' => $this->input->post('address_1'),
			'address_2' => $this->input->post('address_2'),
			'city' => $this->input->post('city'),
			'state' => $this->input->post('state'),
			'zip' => $this->input->post('zip'),
			'country' => $this->input->post('country'),
			'comments' => $this->input->post('comments')
		);

		$supplier_data = array(
			'company_name' => $this->input->post('company_name'),
			'agency_name' => $this->input->post('agency_name'),
			'account_number' => $this->input->post('account_number') == '' ? NULL : $this->input->post('account_number'),
			'tax_id' => $this->input->post('tax_id'),
			'category' => $this->input->post('category')
		);

		if($this->Supplier->save_supplier($person_data, $supplier_data, $supplier_id))
		{
			// Save supplier group assignments
			$groups = $this->input->post('supplier_groups') != FALSE ? $this->input->post('supplier_groups') : array();
			
			// Ensure person_id is a scalar value
			if ($supplier_id == -1) {
				// For new supplier, person_id will be set after the save operation
				// We'll use the returned person_id
				$person_id = isset($person_data['person_id']) ? $person_data['person_id'] : $supplier_data['person_id'];
			} else {
				// Handle case when $supplier_id might be an array
				if (is_array($supplier_id)) {
					$person_id = isset($supplier_id['person_id']) ? $supplier_id['person_id'] : reset($supplier_id);
				} else {
					$person_id = $supplier_id;
				}
			}
			
			// Get current group assignments to compare
			$current_groups = $this->Group->get_entity_groups(Group::ENTITY_TYPE_SUPPLIER, $person_id);
			$current_group_ids = array();
			
			foreach($current_groups->result() as $group)
			{
				$current_group_ids[] = $group->group_id;
			}
			
			// Groups to add - in $groups but not in $current_group_ids
			$groups_to_add = array_diff($groups, $current_group_ids);
			
			// Groups to remove - in $current_group_ids but not in $groups
			$groups_to_remove = array_diff($current_group_ids, $groups);
			
			// Add supplier to groups
			foreach($groups_to_add as $group_id)
			{
				$this->Group->add_entity($group_id, Group::ENTITY_TYPE_SUPPLIER, $person_id);
			}
			
			// Remove supplier from groups
			foreach($groups_to_remove as $group_id)
			{
				$this->Group->remove_entity($group_id, Group::ENTITY_TYPE_SUPPLIER, $person_id);
			}
			
			// New supplier
			if($supplier_id == -1)
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('suppliers_successful_adding').' '.
				$person_data['first_name'].' '.$person_data['last_name'], 'id' => $person_data['person_id']));
			}
			else // Existing supplier
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('suppliers_successful_updating').' '.
				$person_data['first_name'].' '.$person_data['last_name'], 'id' => $supplier_id));
			}
		}
		else//failure
		{
			$msg = $this->Supplier->get_error_message();

			if(empty($msg))
			{
				$msg = $this->lang->line('suppliers_error_adding_updating').' '.
				$person_data['first_name'].' '.$person_data['last_name'];
			}

			echo json_encode(array('success' => FALSE, 'message' => $msg, 'id' => -1));
		}
	}
	
	/*
	This deletes suppliers from the suppliers table
	*/
	public function delete()
	{
		$suppliers_to_delete = $this->xss_clean($this->input->post('ids'));

		if($this->Supplier->delete_list($suppliers_to_delete))
		{
			echo json_encode(array('success' => TRUE,'message' => $this->lang->line('suppliers_successful_deleted').' '.
							count($suppliers_to_delete).' '.$this->lang->line('suppliers_one_or_multiple')));
		}
		else
		{
			echo json_encode(array('success' => FALSE,'message' => $this->lang->line('suppliers_cannot_be_deleted')));
		}
	}
	
	/*
	Suppliers import from csv spreadsheet
	*/
	public function csv()
	{
		$name = 'import_suppliers.csv';
		$data = file_get_contents('../' . $name);
		force_download($name, $data);
	}

	public function csv_import()
	{
		$data['person_info'] = $this->Employee->get_logged_in_employee_info();
		$data['controller_name'] = strtolower(get_class());
		$data['user_info'] = $this->Employee->get_logged_in_employee_info();

		$this->load->view('suppliers/form_csv_import', $data);
	}

	public function do_csv_import()
	{
		if($_FILES['file_path']['error'] != UPLOAD_ERR_OK)
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('suppliers_csv_import_failed')));
		}
		else
		{
			if(($handle = fopen($_FILES['file_path']['tmp_name'], 'r')) !== FALSE)
			{
				// Skip the first row as it's the table description
				fgetcsv($handle);
				$i = 1;

				$failCodes = array();

				while(($data = fgetcsv($handle)) !== FALSE)
				{
					// XSS file data sanity check
					$data = $this->xss_clean($data);

					// Check that we have at least the required number of fields
					if(sizeof($data) >= 16)
					{
						$email = strtolower($data[3]);
						$person_data = array(
							'first_name'	=> $data[0],
							'last_name'	=> $data[1],
							'gender'		=> $data[2],
							'email'			=> $email,
							'phone_number'	=> $data[4],
							'address_1'		=> $data[5],
							'address_2'		=> $data[6],
							'city'			=> $data[7],
							'state'			=> $data[8],
							'zip'			=> $data[9],
							'country'		=> $data[10],
							'comments'		=> $data[11]
						);

						$supplier_data = array(
							'company_name'	=> $data[12],
							'agency_name'	=> $data[13],
							'account_number'=> $data[14],
							'tax_id'		=> $data[15]
						);
							
						// Set the category - default to GOODS_SUPPLIER (0) if not specified or invalid
						if(isset($data[16]) && $data[16] !== '' && ($data[16] == '0' || $data[16] == '1'))
						{
							$supplier_data['category'] = (int)$data[16];
						}
						else
						{
							$supplier_data['category'] = 0; // Default to GOODS_SUPPLIER
						}
						
						$account_number = $data[14];

						// Check for duplicates
						$invalidated = FALSE;

						// Email validation - check_email_exists returns TRUE when email doesn't exist (available)
						// So we negate it to set invalidated to TRUE when email already exists
						if(!$this->Supplier->check_email_exists($email))
						{
							$invalidated = TRUE;
						}

						// Account number validation - similar to email validation
						if($account_number != '' && !$this->Supplier->check_account_number_exists($account_number))
						{
							$invalidated = TRUE;
						}
					}
					else
					{
						$invalidated = TRUE;
					}

					if($invalidated)
					{
						$failCodes[] = $i;
					}
					elseif($this->Supplier->save_supplier($person_data, $supplier_data))
					{
						// Successfully imported
					}
					else
					{
						$failCodes[] = $i;
					}

					++$i;
				}

				if(count($failCodes) > 0)
				{
					$message = $this->lang->line('suppliers_csv_import_partially_failed') . ' (' . count($failCodes) . '): ' . implode(', ', $failCodes);

					echo json_encode(array('success' => FALSE, 'message' => $message));
				}
				else
				{
					echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('suppliers_csv_import_success')));
				}
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('suppliers_csv_import_nodata_wrongformat')));
			}
		}
	}

}
?>
