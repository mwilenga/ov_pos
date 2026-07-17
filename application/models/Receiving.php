<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Receiving class
 */

class Receiving extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Payment');
	}

	/**
	 * Performs a search on receivings
	 *
	 * @param string $search Search term
	 * @param array $filters array of filter data
	 * @param int $rows Number of rows to retrieve
	 * @param int $limit_from Index to start retrieving from
	 * @param string $sort Field to sort by
	 * @param string $order Sort order ('asc' or 'desc')
	 * @param bool $count_only Whether to only return the count
	 * @return array Return array with pagination parameters or rows on success, false on failure
	 */
	public function search($search, $filters, $rows = 0, $limit_from = 0, $sort = 'receivings.receiving_time', $order = 'desc', $count_only = FALSE)
	{
		// Create temporary tables to store payments information
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('receivings_payments_temp') . ' (
			receiving_id INT(10) NOT NULL,
			payment_type VARCHAR(40) NOT NULL,
			payment_amount DECIMAL(15,2) NOT NULL,
			PRIMARY KEY(receiving_id, payment_type))
		')
		;
		
		// populate temporary table with payment amounts
		$this->db->query('TRUNCATE ' . $this->db->dbprefix('receivings_payments_temp'));
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('receivings_payments_temp') . ' (receiving_id, payment_type, payment_amount)
			SELECT rpm.receiving_id, payments.payment_type, SUM(payment_amount) AS payment_amount
			FROM ' . $this->db->dbprefix('payments') . ' AS payments
			INNER JOIN ' . $this->db->dbprefix('receivings_payments_map') . ' AS rpm
			ON payments.payment_id = rpm.payment_id
			INNER JOIN ' . $this->db->dbprefix('receivings') . ' AS receivings
			ON rpm.receiving_id = receivings.receiving_id
			GROUP BY rpm.receiving_id, payments.payment_type
		');
		
		$search = $this->db->escape_like_str($search);
		$where_conditions = array();

		if(!empty($search))
		{
			$where_conditions[] = "(receivings.receiving_id LIKE '%" . $search . "%' OR "
			. "receivings.comment LIKE '%" . $search . "%' OR "
			. "receivings.reference LIKE '%" . $search . "%' OR "
			. "CONCAT(supplier_person.first_name, ' ', supplier_person.last_name) LIKE '%" . $search . "%' OR "
			. "supplier.company_name LIKE '%" . $search . "%' OR "
			. "payments.payment_type LIKE '%" . $search . "%')";
		}

		// Date filtering
		if(!empty($filters['start_date']))
		{
			$where_conditions[] = "DATE(receivings.receiving_time) >= '" . $this->db->escape_str($filters['start_date']) . "'";
		}
		if(!empty($filters['end_date']))
		{
			$where_conditions[] = "DATE(receivings.receiving_time) <= '" . $this->db->escape_str($filters['end_date']) . "'";
		}
		
		// Specific location filter
		if(isset($filters['location_id']) && !empty($filters['location_id']))
		{
			// We need to add a join condition to receivings_items to filter by location
			// since we're no longer directly joining to receivings_items in the main query
			$this->db->join($this->db->dbprefix('receivings_items') . ' AS location_items', 
				'receivings.receiving_id = location_items.receiving_id AND location_items.item_location = ' . $this->db->escape($filters['location_id']), 
				'inner');
		}
		
		// Payment type filter
		if(isset($filters['payment_type']) && !empty($filters['payment_type']))
		{
			// Handle payment_type as array (from multiselect)
			if(is_array($filters['payment_type']))
			{
				// Only apply filter if array contains actual values (not empty strings)
				$payment_types = array_filter($filters['payment_type']);
				if(!empty($payment_types))
				{
					$payments_where = '(';
					foreach($payment_types as $index => $payment_type)
					{
						$payments_where .= "payments.payment_type = '" . $this->db->escape_str($payment_type) . "'";
						$payments_where .= $index < count($payment_types) - 1 ? ' OR ' : '';
					}
					$payments_where .= ')';
					$where_conditions[] = $payments_where;
				}
			}
			// Handle payment_type as string
			else
			{
				$where_conditions[] = "payments.payment_type = '" . $this->db->escape_str($filters['payment_type']) . "'";
			}
		}
		
		// Supplier filter - only include receivings with the specified supplier_id
		if(isset($filters['supplier_id']) && !empty($filters['supplier_id']))
		{
			// Make sure we only get receivings with this specific supplier and not NULL suppliers
			$where_conditions[] = "receivings.supplier_id = " . $this->db->escape($filters['supplier_id']);
		}
		
		// Filter by transaction type
		if(isset($filters['transaction_type']) && !empty($filters['transaction_type']))
		{
			switch($filters['transaction_type'])
			{
				case 'receiving':
					$where_conditions[] = "receivings.receiving_mode = " . RECEIVING_MODE_RECEIVE;
					break;
				case 'return':
					$where_conditions[] = "receivings.receiving_mode = " . RECEIVING_MODE_RETURN;
					break;
				case 'requisition':
					$where_conditions[] = "receivings.receiving_mode = " . RECEIVING_MODE_REQUISITION;
					break;
			}  
		}
		
		// Create a temporary table to pre-aggregate receiving totals per receiving_id
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('receivings_totals_temp') . ' (
			receiving_id INT(10) NOT NULL,
			total DECIMAL(15,2) NOT NULL,
			PRIMARY KEY(receiving_id))
		');
		
		// Truncate the table to avoid duplicate data
		$this->db->query('TRUNCATE ' . $this->db->dbprefix('receivings_totals_temp'));
		
		// Calculate receiving totals for each receiving_id
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('receivings_totals_temp') . ' (receiving_id, total)
			SELECT 
				receivings_items.receiving_id,
				SUM(CASE WHEN receivings_items.discount_type = ' . PERCENT . ' THEN
					IFNULL(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity - receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity * receivings_items.discount / 100, 0)
				ELSE
					IFNULL(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity - receivings_items.discount, 0)
				END) AS total
			FROM ' . $this->db->dbprefix('receivings_items') . ' AS receivings_items
			GROUP BY receivings_items.receiving_id
		');
		
		// Main query to select data from properly aggregated tables
		$this->db->select('receivings.receiving_id AS receiving_id, 
			DATE(receivings.receiving_time) AS receiving_date,
			receivings.receiving_time AS receiving_time,
			receivings.receiving_mode AS receiving_mode,
			receivings.comment AS comment, 
			MAX(payments.payment_type) AS payment_type,
			receivings.reference AS reference,
			supplier.company_name AS supplier_name,
			CONCAT(supplier_person.first_name, " ", supplier_person.last_name) AS supplier,
			CONCAT(employee_person.first_name, " ", employee_person.last_name) AS employee,
			receiving_totals.total AS total,
			SUM(IFNULL(payments.payment_amount, 0)) AS payment_amount');
		
		$this->db->from($this->db->dbprefix('receivings') . ' AS receivings');
		$this->db->join($this->db->dbprefix('receivings_totals_temp') . ' AS receiving_totals', 'receivings.receiving_id = receiving_totals.receiving_id');
		$this->db->join($this->db->dbprefix('suppliers') . ' AS supplier', 'receivings.supplier_id = supplier.person_id', 'LEFT');
		$this->db->join($this->db->dbprefix('people') . ' AS supplier_person', 'supplier.person_id = supplier_person.person_id', 'LEFT');
		$this->db->join($this->db->dbprefix('receivings_payments_temp') . ' AS payments', 'receivings.receiving_id = payments.receiving_id', 'LEFT');
		$this->db->join($this->db->dbprefix('people') . ' AS employee_person', 'receivings.employee_id = employee_person.person_id', 'LEFT');
		
		// Apply the WHERE conditions if not empty
		foreach($where_conditions as $condition)
		{
			$this->db->where($condition, NULL, FALSE);
		}
		
		// Group by the receiving_id to ensure we get one row per receiving
		// even when multiple payment types exist
		$this->db->group_by('receivings.receiving_id');
		
		if(!$count_only)
		{
			$this->db->order_by($sort, $order);

			if($rows > 0)
			{
				$this->db->limit($rows, $limit_from);
			}
			
			$query = $this->db->get();
			
			return $query->result_array();
		}
		else
		{
			return $this->db->count_all_results();
		}
	}

	/**
	 * Helper function to append a WHERE condition to the WHERE clause string
	 */
	private function _append_where($where_clause, $condition)
	{
		if(empty($where_clause))
		{
			return 'WHERE ' . $condition;
		}
		else
		{
			return $where_clause . ' AND ' . $condition;
		}
	}

	/**
	 * Returns payment summary information for receivings
	 * 
	 * @param array $inputs contains the filter values
	 * @return array
	 */
	public function get_payments_summary($inputs)
	{
		// Create temporary tables to store all payments
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('receivings_payments_temp') . ' (
			receiving_id INT(10) NOT NULL,
			payment_type VARCHAR(40) NOT NULL,
			payment_amount DECIMAL(15,2) NOT NULL,
			PRIMARY KEY(receiving_id, payment_type))
		');
		$this->db->query('TRUNCATE ' . $this->db->dbprefix('receivings_payments_temp'));

		// Add all payments to the temporary table with proper joins
		$this->db->query('INSERT INTO ' . $this->db->dbprefix('receivings_payments_temp') . ' (receiving_id, payment_type, payment_amount)
			SELECT rpm.receiving_id, payments.payment_type, SUM(payments.payment_amount) AS payment_amount
			FROM ' . $this->db->dbprefix('receivings_payments_map') . ' AS rpm
			INNER JOIN ' . $this->db->dbprefix('payments') . ' AS payments
			ON rpm.payment_id = payments.payment_id
			INNER JOIN ' . $this->db->dbprefix('receivings') . ' AS receivings
			ON rpm.receiving_id = receivings.receiving_id
			WHERE payments.payment_amount > 0
			GROUP BY rpm.receiving_id, payments.payment_type');

		// Date range condition
		$where_conditions = [];
		
		if(!empty($inputs['start_date']))
		{
			$where_conditions[] = "DATE(receivings.receiving_time) >= '" . $this->db->escape_str($inputs['start_date']) . "'";
		}
		if(!empty($inputs['end_date']))
		{
			$where_conditions[] = "DATE(receivings.receiving_time) <= '" . $this->db->escape_str($inputs['end_date']) . "'";
		}
		
		// Location filter
		if(isset($inputs['location_id']) && !empty($inputs['location_id']))
		{
			$where_conditions[] = "receivings_items.item_location = " . $this->db->escape($inputs['location_id']);
		}
		
		// Supplier filter
		if(isset($inputs['supplier_id']) && !empty($inputs['supplier_id']))
		{
			$where_conditions[] = "receivings.supplier_id = " . $this->db->escape($inputs['supplier_id']);
		}
		
		$this->db->select('receivings_payments_temp.payment_type AS payment_type, COUNT(DISTINCT(receivings_payments_temp.receiving_id)) AS count, SUM(receivings_payments_temp.payment_amount) AS payment_amount');
		$this->db->from($this->db->dbprefix('receivings_payments_temp') . ' AS receivings_payments_temp');
		$this->db->join($this->db->dbprefix('receivings') . ' AS receivings', 'receivings.receiving_id = receivings_payments_temp.receiving_id');
		$this->db->join($this->db->dbprefix('receivings_items') . ' AS receivings_items', 'receivings.receiving_id = receivings_items.receiving_id', 'LEFT');

		if(!empty($where_conditions))
		{
			foreach($where_conditions as $condition)
			{
				$this->db->where($condition, NULL, FALSE);
			}
		}
		
		$this->db->group_by('receivings_payments_temp.payment_type');
		
		$payments = $this->db->get()->result_array();
		
		// Get total receivings amount and count
		$this->db->select('COUNT(DISTINCT(receivings.receiving_id)) AS count,
			SUM(CASE WHEN receivings_items.discount_type = ' . PERCENT . ' THEN
				IFNULL(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity - receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity * receivings_items.discount / 100, 0)
			ELSE
				IFNULL(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity - receivings_items.discount, 0)
			END) AS receiving_total');
		
		$this->db->from($this->db->dbprefix('receivings') . ' AS receivings');
		$this->db->join($this->db->dbprefix('receivings_items') . ' AS receivings_items', 'receivings.receiving_id = receivings_items.receiving_id');
		
		if(!empty($where_conditions))
		{
			foreach($where_conditions as $condition)
			{
				$this->db->where($condition, NULL, FALSE);
			}
		}
		
		$statistics = $this->db->get()->row_array();
		
		$summary = array(
			'receiving_count' => $statistics['count'],
			'receiving_total' => $statistics['receiving_total'],
			'payments' => $payments
		);
		
		return $summary;
	}
	public function get_info($receiving_id)
	{
		$this->db->from($this->db->dbprefix('receivings') . ' AS receivings');
		$this->db->join($this->db->dbprefix('people') . ' AS people', 'people.person_id = receivings.supplier_id', 'LEFT');
		$this->db->join($this->db->dbprefix('suppliers') . ' AS supplier', 'supplier.person_id = receivings.supplier_id', 'LEFT');
		$this->db->where('receiving_id', $receiving_id);

		return $this->db->get();
	}

	public function get_receiving_by_reference($reference)
	{
		$this->db->from($this->db->dbprefix('receivings') . ' AS receivings');
		$this->db->where('receivings.reference', $reference);

		return $this->db->get();
	}

	public function is_valid_receipt($receipt_receiving_id)
	{
		if(!empty($receipt_receiving_id))
		{
			//RECV #
			$pieces = explode(' ', $receipt_receiving_id);

			if(count($pieces) == 2 && preg_match('/(RECV|KIT)/', $pieces[0]))
			{
				return $this->exists($pieces[1]);
			}
			else
			{
				return $this->get_receiving_by_reference($receipt_receiving_id)->num_rows() > 0;
			}
		}

		return FALSE;
	}

	public function exists($receiving_id)
	{
		$this->db->from('receivings');
		$this->db->where('receiving_id', $receiving_id);

		return ($this->db->get()->num_rows() == 1);
	}

	public function update($receiving_data, $receiving_id)
	{
		$this->db->where('receiving_id', $receiving_id);

		return $this->db->update('receivings', $receiving_data);
	}

	public function save($items, $supplier_id, $employee_id, $comment, $reference, $payment_type, $payments = array(), $receiving_id = FALSE)
	{
		if(count($items) == 0)
		{
			return -1;
		}

		// Get the current receiving mode from the session via Receiving_lib
		$CI =& get_instance();
		$receiving_lib = $CI->receiving_lib;
		$mode = $receiving_lib->get_mode();
		
		// Map the mode from session to the database constants
		$receiving_mode = RECEIVING_MODE_RECEIVE; // Default to receive
		if($mode === 'return') {
			$receiving_mode = RECEIVING_MODE_RETURN;
		} elseif($mode === 'requisition') {
			$receiving_mode = RECEIVING_MODE_REQUISITION;
		}

		$receivings_data = array(
			'receiving_time' => date('Y-m-d H:i:s'),
			'supplier_id' => $this->Supplier->exists($supplier_id) ? $supplier_id : NULL,
			'employee_id' => $employee_id,
			'payment_type' => $payment_type,
			'comment' => $comment,
			'reference' => $reference,
			'receiving_mode' => $receiving_mode
		);

		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();

		$this->db->insert('receivings', $receivings_data);
		$receiving_id = $this->db->insert_id();

		foreach($items as $line=>$item)
		{
			$cur_item_info = $this->Item->get_info($item['item_id']);

			$receivings_items_data = array(
				'receiving_id' => $receiving_id,
				'item_id' => $item['item_id'],
				'line' => $item['line'],
				'description' => $item['description'],
				'serialnumber' => $item['serialnumber'],
				'quantity_purchased' => $item['quantity'],
				'receiving_quantity' => $item['receiving_quantity'],
				'discount' => $item['discount'],
				'discount_type' => $item['discount_type'],
				'item_cost_price' => $cur_item_info->cost_price,
				'item_unit_price' => $item['price'],
				'item_location' => $item['item_location']
			);

			$this->db->insert('receivings_items', $receivings_items_data);

			$items_received = $item['receiving_quantity'] != 0 ? $item['quantity'] * $item['receiving_quantity'] : $item['quantity'];

			// update cost price, if changed AND is set in config as wanted
			if($cur_item_info->cost_price != $item['price'] && $this->config->item('receiving_calculate_average_price') != FALSE)
			{
				$this->Item->change_cost_price($item['item_id'], $items_received, $item['price'], $cur_item_info->cost_price);
			}

			//Update stock quantity
			$item_quantity = $this->Item_quantity->get_item_quantity($item['item_id'], $item['item_location']);
			$this->Item_quantity->save(array('quantity' => $item_quantity->quantity + $items_received, 'item_id' => $item['item_id'],
											  'location_id' => $item['item_location']), $item['item_id'], $item['item_location']);

			$recv_remarks = 'RECV ' . $receiving_id;
			$inv_data = array(
				'trans_date' => date('Y-m-d H:i:s'),
				'trans_items' => $item['item_id'],
				'trans_user' => $employee_id,
				'trans_location' => $item['item_location'],
				'trans_comment' => $recv_remarks,
				'trans_inventory' => $items_received
			);

			$this->Inventory->insert($inv_data);

			$this->itemAttribute->copy_attribute_links($item['item_id'], 'receiving_id', $receiving_id);

			$supplier = $this->Supplier->get_info($supplier_id);
		}

		// Save the payments
		if(!empty($payments))
		{
			$this->save_payments($receiving_id, $payments, $employee_id);
		}

		$this->db->trans_complete();

		if($this->db->trans_status() === FALSE)
		{
			return -1;
		}

		return $receiving_id;
	}

	public function delete_list($receiving_ids, $employee_id, $update_inventory = TRUE)
	{
		$success = TRUE;

		// start a transaction to assure data integrity
		$this->db->trans_start();

		foreach($receiving_ids as $receiving_id)
		{
			$success &= $this->delete($receiving_id, $employee_id, $update_inventory);
		}

		// execute transaction
		$this->db->trans_complete();

		$success &= $this->db->trans_status();

		return $success;
	}

	public function delete($receiving_id, $employee_id, $update_inventory = TRUE)
	{
		// start a transaction to assure data integrity
		$this->db->trans_start();

		if($update_inventory)
		{
			// defect, not all item deletions will be undone??
			// get array with all the items involved in the sale to update the inventory tracking
			$items = $this->get_receiving_items($receiving_id)->result_array();
			foreach($items as $item)
			{
				// create query to update inventory tracking
				$inv_data = array(
					'trans_date' => date('Y-m-d H:i:s'),
					'trans_items' => $item['item_id'],
					'trans_user' => $employee_id,
					'trans_comment' => 'Deleting receiving ' . $receiving_id,
					'trans_location' => $item['item_location'],
					'trans_inventory' => $item['quantity_purchased'] * (-$item['receiving_quantity'])
				);
				// update inventory
				$this->Inventory->insert($inv_data);

				// update quantities
				$this->Item_quantity->change_quantity($item['item_id'], $item['item_location'], $item['quantity_purchased'] * (-$item['receiving_quantity']));
			}
		}

		// delete all items
		$this->db->delete('receivings_items', array('receiving_id' => $receiving_id));
		// delete sale itself
		$this->db->delete('receivings', array('receiving_id' => $receiving_id));

		// execute transaction
		$this->db->trans_complete();
	
		return $this->db->trans_status();
	}

	public function get_receiving_items($receiving_id)
	{
		$this->db->from('receivings_items');
		$this->db->where('receiving_id', $receiving_id);

		return $this->db->get();
	}
	
	public function get_supplier($receiving_id)
	{
		$this->db->from('receivings');
		$this->db->where('receiving_id', $receiving_id);

		return $this->Supplier->get_info($this->db->get()->row()->supplier_id);
	}

	public function get_payment_options()
	{
		return array(
			$this->lang->line('sales_cash') => $this->lang->line('sales_cash'),
			$this->lang->line('sales_mobile') => $this->lang->line('sales_mobile'),
			$this->lang->line('sales_debit') => $this->lang->line('sales_debit'),
			$this->lang->line('sales_lipanamba') => $this->lang->line('sales_lipanamba'),
			$this->lang->line('sales_check') => $this->lang->line('sales_check'),
			$this->lang->line('sales_due') => $this->lang->line('sales_due')
		);
	}

	/**
	 * Saves receiving payments
	 * 
	 * @param int $receiving_id
	 * @param array $payments
	 * @param int $employee_id
	 * @return bool
	 */
	public function save_payments($receiving_id, $payments, $employee_id)
	{
		if(empty($payments))
		{
			return TRUE;
		}
		
		foreach($payments as $payment_id => $payment)
		{
			// Skip gift cards, rewards, etc. that have 0 value
			if($payment['payment_amount'] <= 0)
			{
				continue;
			}
			
			// Save payment to central payment table
			$payment_data = array(
				'payment_type'    => $payment['payment_type'],
				'payment_amount'  => $payment['payment_amount'],
				'cash_refund'     => isset($payment['cash_refund']) ? $payment['cash_refund'] : 0,
				'cash_adjustment' => isset($payment['cash_adjustment']) ? $payment['cash_adjustment'] : 0,
				'cashflow'        => isset($payment['cashflow']) ? $payment['cashflow'] : 'OUT', // Default to OUT for receivings
				'employee_id'     => $employee_id
			);
			
			$payment_id = $this->Payment->save($payment_data);
			
			// Link payment to receiving
			$this->Payment->link_to_receiving($receiving_id, $payment_id);
		}
		
		return TRUE;
	}

	/**
	 * Gets receiving payments
	 * 
	 * @param int $receiving_id
	 * @return array
	 */
	public function get_receiving_payments($receiving_id)
	{
		return $this->Payment->get_receiving_payments($receiving_id);
	}
	
	/**
	 * Get the total amount for a specific receiving
	 * 
	 * @param int $receiving_id
	 * @return float
	 */
	public function get_receiving_total($receiving_id)
	{
		$this->db->select('SUM(item_unit_price * quantity_purchased * receiving_quantity) AS total');
		$this->db->from('receivings_items');
		$this->db->where('receiving_id', $receiving_id);
		
		$result = $this->db->get()->row_array();
		
		return floatval($result['total']);
	}
	
	/**
	 * Get the receiving mode (transaction type) for a specific receiving
	 * 
	 * @param int $receiving_id
	 * @return int|null The receiving mode constant (0=receive, 1=return, 2=requisition) or null if not found
	 */
	public function get_receiving_type($receiving_id)
	{
		$this->db->select('receiving_mode');
		$this->db->from('receivings');
		$this->db->where('receiving_id', $receiving_id);
		
		$query = $this->db->get();
		
		if($query->num_rows() > 0)
		{
			return $query->row()->receiving_mode;
		}
		
		return NULL;
	}

	/*
	We create a temp table that allows us to do easy report/receiving queries
	*/
	public function create_temp_table(array $inputs)
	{
		if(empty($inputs['receiving_id']))
		{
			if(empty($this->config->item('date_or_time_format')))
			{
				$where = 'DATE(receivings.receiving_time) BETWEEN ' . $this->db->escape($inputs['start_date']) . ' AND ' . $this->db->escape($inputs['end_date']);
			}
			else
			{
				$where = 'receivings.receiving_time BETWEEN ' . $this->db->escape(rawurldecode($inputs['start_date'])) . ' AND ' . $this->db->escape(rawurldecode($inputs['end_date']));
			}
		}
		else
		{
			$where = 'receivings_items.receiving_id = ' . $this->db->escape($inputs['receiving_id']);
		}

		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('receivings_items_temp') .
			' (INDEX(receiving_date), INDEX(receiving_time), INDEX(receiving_id))'
			.'(
				SELECT 
					MAX(DATE(receivings.receiving_time)) AS receiving_date,
					MAX(receivings.receiving_time) AS receiving_time,
					receivings_items.receiving_id AS receiving_id,
					MAX(comment) AS comment,
					MAX(item_location) AS item_location,
					MAX(reference) AS reference,
					MAX(payment_type) AS payment_type,
					MAX(employee_id) AS employee_id, 
					items.item_id AS item_id,
					MAX(receivings.supplier_id) AS supplier_id,
					MAX(quantity_purchased) AS quantity_purchased,
					MAX(receivings_items.receiving_quantity) AS item_receiving_quantity,
					MAX(item_cost_price) AS item_cost_price,
					MAX(item_unit_price) AS item_unit_price,
					MAX(discount) AS discount,
					MAX(discount_type) AS discount_type,
					receivings_items.line AS line,
					MAX(serialnumber) AS serialnumber,
					MAX(receivings_items.description) AS description,
					MAX(CASE WHEN receivings_items.discount_type = ' . PERCENT . ' THEN item_unit_price * quantity_purchased * receivings_items.receiving_quantity - item_unit_price * quantity_purchased * receivings_items.receiving_quantity * discount / 100 ELSE item_unit_price * quantity_purchased * receivings_items.receiving_quantity - discount END) AS subtotal,
					MAX(CASE WHEN receivings_items.discount_type = ' . PERCENT . ' THEN item_unit_price * quantity_purchased * receivings_items.receiving_quantity - item_unit_price * quantity_purchased * receivings_items.receiving_quantity * discount / 100 ELSE item_unit_price * quantity_purchased * receivings_items.receiving_quantity - discount END) AS total,
					MAX((CASE WHEN receivings_items.discount_type = ' . PERCENT . ' THEN item_unit_price * quantity_purchased * receivings_items.receiving_quantity - item_unit_price * quantity_purchased * receivings_items.receiving_quantity * discount / 100 ELSE item_unit_price * quantity_purchased * receivings_items.receiving_quantity - discount END) - (item_cost_price * quantity_purchased)) AS profit,
					MAX(item_cost_price * quantity_purchased * receivings_items.receiving_quantity ) AS cost
				FROM ' . $this->db->dbprefix('receivings_items') . ' AS receivings_items
				INNER JOIN ' . $this->db->dbprefix('receivings') . ' AS receivings
					ON receivings_items.receiving_id = receivings.receiving_id
				INNER JOIN ' . $this->db->dbprefix('items') . ' AS items
					ON receivings_items.item_id = items.item_id
				WHERE ' . $where . '
				GROUP BY receivings_items.receiving_id, items.item_id, receivings_items.line
			)'
		);
	}
}
?>
