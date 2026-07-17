<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Sale class
 */
class Sale extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('ItemAttribute');
	}
	
	/**
	 * Check if a sale with the given ID exists
	 * @param int $sale_id
	 * @return bool
	 */
	public function exists($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);
		return ($this->db->get()->num_rows() > 0);
	}
	
	/**
	 * Get the status of a sale
	 * @param int $sale_id
	 * @return int|null Sale status or NULL if not found
	 */
	public function get_sale_status($sale_id)
	{
		$this->db->select('sale_status');
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);
		$query = $this->db->get();
		
		if($query->num_rows() > 0) {
			return $query->row()->sale_status;
		}
		
		return NULL;
	}
	
	public function check_order_number_exists($order_number)
	{
		$this->db->from('sales');
		$this->db->where('sales_order_number', $order_number);
		$this->db->where('sale_type', SALE_TYPE_ORDER);
		return ($this->db->get()->num_rows() > 0);
	}
	
	/**
	 * Get sale info
	 */
	public function get_info($sale_id)
	{
		$this->create_temp_table(array('sale_id' => $sale_id));

		$decimals = totals_decimals();
		$sales_tax = 'IFNULL(SUM(sales_items_taxes.sales_tax), 0)';
		$cash_adjustment = 'IFNULL(SUM(payments.sale_cash_adjustment), 0)';
		$sale_price = 'CASE WHEN sales_items.discount_type = ' . PERCENT
			. " THEN sales_items.quantity_purchased * sales_items.item_unit_price - ROUND(sales_items.quantity_purchased * sales_items.item_unit_price * sales_items.discount / 100, $decimals) "
			. 'ELSE sales_items.quantity_purchased * (sales_items.item_unit_price - sales_items.discount) END';

		if($this->config->item('tax_included'))
		{
			$sale_total = "ROUND(SUM($sale_price), $decimals) + $cash_adjustment";
		}
		else
		{
			$sale_total = "ROUND(SUM($sale_price), $decimals) + $sales_tax + $cash_adjustment";
		}

		$this->db->select('
				sales.sale_id AS sale_id,
				MAX(DATE(sales.sale_time)) AS sale_date,
				MAX(sales.sale_time) AS sale_time,
				MAX(sales.comment) AS comment,
				MAX(sales.sale_status) AS sale_status,
				MAX(sales.invoice_number) AS invoice_number,
				MAX(sales.quote_number) AS quote_number,
				MAX(sales.sales_order_number) AS sales_order_number,
				MAX(sales.employee_id) AS employee_id,
				MAX(sales.customer_id) AS customer_id,
				MAX(CONCAT(customer_p.first_name, " ", customer_p.last_name)) AS customer_name,
				MAX(customer_p.first_name) AS first_name,
				MAX(customer_p.last_name) AS last_name,
				MAX(customer_p.email) AS email,
				MAX(customer_p.comments) AS comments,
				MAX(IFNULL(payments.sale_cash_adjustment, 0)) AS cash_adjustment,
				MAX(IFNULL(payments.sale_cash_refund, 0)) AS cash_refund,
				' . "
				$sale_total AS amount_due,
				MAX(IFNULL(payments.sale_payment_amount, 0)) AS amount_tendered,
				(MAX(payments.sale_payment_amount)) - ($sale_total) AS change_due,
				" . '
				MAX(payments.payment_type) AS payment_type
		');

		$this->db->from('sales AS sales');
		$this->db->join('sales_items AS sales_items', 'sales.sale_id = sales_items.sale_id', 'left');
		$this->db->join('people AS customer_p', 'sales.customer_id = customer_p.person_id', 'LEFT');
		$this->db->join('customers AS customer', 'sales.customer_id = customer.person_id', 'LEFT');
		$this->db->join('sales_payments_temp AS payments', 'sales.sale_id = payments.sale_id', 'LEFT OUTER');
		$this->db->join('sales_items_taxes_temp AS sales_items_taxes',
			'sales_items.sale_id = sales_items_taxes.sale_id AND sales_items.item_id = sales_items_taxes.item_id AND sales_items.line = sales_items_taxes.line',
			'LEFT OUTER');

		$this->db->where('sales.sale_id', $sale_id);

		$this->db->group_by('sales.sale_id');
		$this->db->order_by('sales.sale_time', 'asc');

		return $this->db->get();
	}

	/**
	 * Get number of rows for the takings (sales/manage) view
	 */
	public function get_found_rows($search, $filters)
	{
		return $this->search($search, $filters, 0, 0, 'sales.sale_time', 'desc', TRUE);
	}

	/**
	 * Get the sales data for the takings (sales/manage) view
	 */
	public function search($search, $filters, $rows = 0, $limit_from = 0, $sort = 'sales.sale_time', $order = 'desc', $count_only = FALSE)
	{
		// Pick up only non-suspended records, but also include sales orders with status 1
		$where = '(sales.sale_status = 0 OR (sales.sale_status = 1 AND sales.sale_type = 5)) AND ';

		if(empty($this->config->item('date_or_time_format')))
		{
			$where .= 'DATE(sales.sale_time) BETWEEN ' . $this->db->escape($filters['start_date']) . ' AND ' . $this->db->escape($filters['end_date']);
		}
		else
		{
			$where .= 'sales.sale_time BETWEEN ' . $this->db->escape(rawurldecode($filters['start_date'])) . ' AND ' . $this->db->escape(rawurldecode($filters['end_date']));
		}

		// NOTE: temporary tables are created to speed up searches due to the fact that they are orthogonal to the main query

		// increase the group_concat_max_len for the current session to prevent query failures
		$this->db->query('SET SESSION group_concat_max_len = 1000000');

		// create a temporary table to contain all the payments per sale item
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('sales_payments_temp') .
			' (PRIMARY KEY(sale_id), INDEX(sale_id))
			(
				SELECT sales.sale_id,
					SUM(CASE WHEN payments.cash_adjustment = 0 THEN payments.payment_amount ELSE 0 END) AS sale_payment_amount,
					SUM(CASE WHEN payments.cash_adjustment = 1 THEN payments.payment_amount ELSE 0 END) AS sale_cash_adjustment,
					GROUP_CONCAT(CONCAT(IFNULL(payments.payment_type, ""), " ", (payments.payment_amount - payments.cash_refund)) SEPARATOR ", ") AS payment_type
				FROM ' . $this->db->dbprefix('sales_payments') . ' AS payments
				RIGHT JOIN ' . $this->db->dbprefix('sales') . ' AS sales
					ON sales.sale_id = payments.sale_id
				WHERE ' . $where . '
				GROUP BY sales.sale_id
			)'
		);

		$decimals = totals_decimals();

		$sale_price = 'CASE WHEN sales_items.discount_type = ' . PERCENT
			. " THEN sales_items.quantity_purchased * sales_items.item_unit_price - ROUND(sales_items.quantity_purchased * sales_items.item_unit_price * sales_items.discount / 100, $decimals) "
			. 'ELSE sales_items.quantity_purchased * (sales_items.item_unit_price - sales_items.discount) END';

		$sale_cost = 'SUM(sales_items.item_cost_price * sales_items.quantity_purchased)';

		$tax = 'IFNULL(SUM(sales_items_taxes.tax), 0)';
		$sales_tax = 'IFNULL(SUM(sales_items_taxes.sales_tax), 0)';
		$internal_tax = 'IFNULL(SUM(sales_items_taxes.internal_tax), 0)';
		$cash_adjustment = 'IFNULL(SUM(payments.sale_cash_adjustment), 0)';

		$sale_subtotal = "ROUND(SUM($sale_price), $decimals) - $internal_tax";
		$sale_total = "ROUND(SUM($sale_price), $decimals) + $sales_tax + $cash_adjustment";

		// create a temporary table to contain all the sum of taxes per sale item
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('sales_items_taxes_temp') .
			' (INDEX(sale_id), INDEX(item_id)) ENGINE=MEMORY
			(
				SELECT sales_items_taxes.sale_id AS sale_id,
					sales_items_taxes.item_id AS item_id,
					sales_items_taxes.line AS line,
					SUM(IFNULL(sales_items_taxes.item_tax_amount, 0)) AS tax,
					SUM(CASE WHEN sales_items_taxes.tax_type = 0 THEN IFNULL(sales_items_taxes.item_tax_amount, 0) ELSE 0 END) AS internal_tax,
					SUM(CASE WHEN sales_items_taxes.tax_type = 1 THEN IFNULL(sales_items_taxes.item_tax_amount, 0) ELSE 0 END) AS sales_tax
				FROM ' . $this->db->dbprefix('sales') . ' AS sales
				LEFT JOIN ' . $this->db->dbprefix('sales_items_taxes') . ' AS sales_items_taxes
					ON sales.sale_id = sales_items_taxes.sale_id
				LEFT JOIN ' . $this->db->dbprefix('sales_items') . ' AS sales_items
					ON sales_items.sale_id = sales_items_taxes.sale_id AND sales_items.line = sales_items_taxes.line
				WHERE ' . $where . '
				GROUP BY sales.sale_id, IFNULL(sales_items_taxes.item_id, 0), IFNULL(sales_items_taxes.line, 0)
			)'
		);

		// get_found_rows case
		if($count_only == TRUE)
		{
			$this->db->select('COUNT(DISTINCT sales.sale_id) AS count');
		}
		else
		{
			$this->db->select('
					sales.sale_id AS sale_id,
					sales.sale_time AS sale_time,
					sales.sale_type AS sale_type,
					sales.sale_status AS sale_status,
					sales.invoice_number AS invoice_number,
					sales.quote_number AS quote_number,
					sales.work_order_number AS work_order_number,
					sales.sales_order_number AS sales_order_number,
					IFNULL(SUM(sales_items.quantity_purchased), 0) AS items_purchased,
					CONCAT(IFNULL(customer_p.first_name, ""), " ", IFNULL(customer_p.last_name, "")) AS customer_name,
					customer.company_name AS company_name,
					IFNULL(sales.comment, "") AS comment,
					' . "
					IFNULL($sale_subtotal, 0) AS subtotal,
					IFNULL($tax, 0) AS tax,
					IFNULL($sale_total, 0) AS total,
					IFNULL($sale_cost, 0) AS cost,
					IFNULL(($sale_total - $sale_cost), 0) AS profit,
					IFNULL($sale_total, 0) AS amount_due,
					IFNULL(payments.sale_payment_amount, 0) AS amount_tendered,
					IFNULL((payments.sale_payment_amount - $sale_total), 0) AS change_due,
					" . '
					IFNULL(payments.payment_type, "") AS payment_type
			');
		}

		$this->db->from('sales AS sales');
		$this->db->join('sales_items AS sales_items', 'sales.sale_id = sales_items.sale_id', 'left');
		$this->db->join('people AS customer_p', 'sales.customer_id = customer_p.person_id', 'LEFT');
		$this->db->join('customers AS customer', 'sales.customer_id = customer.person_id', 'LEFT');
		$this->db->join('sales_payments_temp AS payments', 'sales.sale_id = payments.sale_id', 'LEFT OUTER');
		$this->db->join('sales_items_taxes_temp AS sales_items_taxes',
			'sales_items.sale_id = sales_items_taxes.sale_id AND sales_items.item_id = sales_items_taxes.item_id AND sales_items.line = sales_items_taxes.line',
			'LEFT OUTER');

		$this->db->where($where);

		if(!empty($search))
		{
			if($filters['is_valid_receipt'] != FALSE)
			{
				$pieces = explode(' ', $search);
				$this->db->where('sales.sale_id', $pieces[1]);
			}
			else
			{
				$this->db->group_start();
					// customer last name
					$this->db->like('customer_p.last_name', $search);
					// customer first name
					$this->db->or_like('customer_p.first_name', $search);
					// customer first and last name
					$this->db->or_like('CONCAT(customer_p.first_name, " ", customer_p.last_name)', $search);
					// customer company name
					$this->db->or_like('customer.company_name', $search);
				$this->db->group_end();
			}
		}

		if($filters['location_id'] != 'all')
		{
			$this->db->where('sales_items.item_location', $filters['location_id']);
		}

		if($filters['only_invoices'] != FALSE)
		{
			$this->db->where('sales.invoice_number IS NOT NULL');
		}

		if($filters['only_cash'] != FALSE)
		{
			$this->db->group_start();
				$this->db->like('payments.payment_type', $this->lang->line('sales_cash'));
				$this->db->or_where('payments.payment_type IS NULL');
			$this->db->group_end();
		}

		if($filters['only_creditcard'] != FALSE)
		{
			$this->db->like('payments.payment_type', $this->lang->line('sales_credit'));
		}

		if($filters['only_due'] != FALSE)
		{
			$this->db->like('payments.payment_type', $this->lang->line('sales_due'));
		}

		if($filters['only_check'] != FALSE)
		{
			$this->db->like('payments.payment_type', $this->lang->line('sales_check'));
		}

		// Sales type filters
		if($filters['only_sales_invoices'] != FALSE)
		{
			$this->db->where('sales.invoice_number IS NOT NULL');
		}

		if($filters['only_orders'] != FALSE)
		{
			$this->db->where('sales.sale_type', 5); // Sales orders are type 5
		}

		if($filters['only_quotes'] != FALSE)
		{
			$this->db->where('sales.quote_number IS NOT NULL');
		}

		if($filters['only_work_orders'] != FALSE)
		{
			$this->db->where('sales.work_order_number IS NOT NULL');
		}

		if($filters['only_returns'] != FALSE)
		{
			$this->db->where('sales.sale_status', 2); // Assuming 2 indicates a returned sale
		}

		if($filters['only_receipts'] != FALSE)
		{
			// Regular sales receipt (not invoice, not quote, not work order, not return, not order)
			$this->db->where('sales.invoice_number IS NULL');
			$this->db->where('sales.quote_number IS NULL');
			$this->db->where('sales.work_order_number IS NULL');
			$this->db->where('sales.sale_status !=', 2); // Not a return
			$this->db->where('(sales.sale_type IS NULL OR sales.sale_type != 5)');
		}

		// get_found_rows case
		if($count_only == TRUE)
		{
			return $this->db->get()->row()->count;
		}

		$this->db->group_by('sales.sale_id');

		// order by sale time by default
		$this->db->order_by($sort, $order);

		if($rows > 0)
		{
			$this->db->limit($rows, $limit_from);
		}

		return $this->db->get();
	}

	/**
	 * Get the payment summary for the takings (sales/manage) view
	 */
	public function get_payments_summary($search, $filters)
	{
		// get payment summary
		$this->db->select('payment_type, COUNT(payment_amount) AS count, SUM(payment_amount - cash_refund) AS payment_amount');
		$this->db->from('sales AS sales');
		$this->db->join('sales_payments', 'sales_payments.sale_id = sales.sale_id');
		$this->db->join('people AS customer_p', 'sales.customer_id = customer_p.person_id', 'LEFT');
		$this->db->join('customers AS customer', 'sales.customer_id = customer.person_id', 'LEFT');

		if(empty($this->config->item('date_or_time_format')))
		{
			$this->db->where('DATE(sales.sale_time) BETWEEN ' . $this->db->escape($filters['start_date']) . ' AND ' . $this->db->escape($filters['end_date']));
		}
		else
		{
			$this->db->where('sales.sale_time BETWEEN ' . $this->db->escape(rawurldecode($filters['start_date'])) . ' AND ' . $this->db->escape(rawurldecode($filters['end_date'])));
		}

		if(!empty($search))
		{
			if($filters['is_valid_receipt'] != FALSE)
			{
				$pieces = explode(' ',$search);
				$this->db->where('sales.sale_id', $pieces[1]);
			}
			else
			{
				$this->db->group_start();
					// customer last name
					$this->db->like('customer_p.last_name', $search);
					// customer first name
					$this->db->or_like('customer_p.first_name', $search);
					// customer first and last name
					$this->db->or_like('CONCAT(customer_p.first_name, " ", customer_p.last_name)', $search);
					// customer company name
					$this->db->or_like('customer.company_name', $search);
				$this->db->group_end();
			}
		}

		if($filters['sale_type'] == 'sales')
		{
			$this->db->where('sales.sale_status = ' . COMPLETED . ' AND payment_amount > 0');
		}
		elseif($filters['sale_type'] == 'quotes')
		{
			$this->db->where('sales.sale_status = ' . SUSPENDED . ' AND sales.quote_number IS NOT NULL');
		}
		elseif($filters['sale_type'] == 'returns')
		{
			$this->db->where('sales.sale_status = ' . COMPLETED . ' AND payment_amount < 0');
		}
		elseif($filters['sale_type'] == 'all')
		{
			$this->db->where('sales.sale_status = ' . COMPLETED);
		}

		if($filters['only_invoices'] != FALSE)
		{
			$this->db->where('invoice_number IS NOT NULL');
		}

		if($filters['only_cash'] != FALSE)
		{
			$this->db->like('payment_type', $this->lang->line('sales_cash'));
		}

		if($filters['only_due'] != FALSE)
		{
			$this->db->like('payment_type', $this->lang->line('sales_due'));
		}

		if($filters['only_check'] != FALSE)
		{
			$this->db->like('payment_type', $this->lang->line('sales_check'));
		}

		if($filters['only_creditcard'] != FALSE)
		{
			$this->db->like('payment_type', $this->lang->line('sales_credit'));
		}

		$this->db->group_by('payment_type');

		$payments = $this->db->get()->result_array();

		// consider Gift Card as only one type of payment and do not show "Gift Card: 1, Gift Card: 2, etc." in the total
		$gift_card_count = 0;
		$gift_card_amount = 0;
		foreach($payments as $key=>$payment)
		{
			if(strstr($payment['payment_type'], $this->lang->line('sales_giftcard')) != FALSE)
			{
				$gift_card_count  += $payment['count'];
				$gift_card_amount += $payment['payment_amount'];

				// remove the "Gift Card: 1", "Gift Card: 2", etc. payment string
				unset($payments[$key]);
			}
		}

		if($gift_card_count > 0)
		{
			$payments[] = array('payment_type' => $this->lang->line('sales_giftcard'), 'count' => $gift_card_count, 'payment_amount' => $gift_card_amount);
		}

		return $payments;
	}

	/**
	 * Gets total of rows
	 */
	public function get_total_rows()
	{
		$this->db->from('sales');

		return $this->db->count_all_results();
	}

	public function get_orders_count()
	{
		$this->db->from('sales');
		$this->db->where('sale_type', SALE_TYPE_ORDER);
		$this->db->where('sale_status !=', CANCELED); // Filter out cancelled orders (sale_status = 2)

		return $this->db->count_all_results();
	}

	public function get_all_orders()
	{
		$this->db->from('sales');
		$this->db->join('people', 'people.person_id = sales.customer_id', 'left');
		$this->db->where('sale_type', SALE_TYPE_ORDER);
		$this->db->where('sale_status !=', CANCELED); // Filter out cancelled orders (sale_status = 2)
		$this->db->order_by('sale_id');

		return $this->db->get()->result_array();
	}

	/**
	 * Gets search suggestions
	 */
	public function get_search_suggestions($search, $limit = 25)
	{
		$suggestions = array();

		if(!$this->is_valid_receipt($search))
		{
			$this->db->distinct();
			$this->db->select('first_name, last_name');
			$this->db->from('sales');
			$this->db->join('people', 'people.person_id = sales.customer_id');
			$this->db->like('last_name', $search);
			$this->db->or_like('first_name', $search);
			$this->db->or_like('CONCAT(first_name, " ", last_name)', $search);
			$this->db->or_like('company_name', $search);
			$this->db->order_by('last_name', 'asc');

			foreach($this->db->get()->result_array() as $result)
			{
				$suggestions[] = array('label' => $result['first_name'] . ' ' . $result['last_name']);
			}
		}
		else
		{
			$suggestions[] = array('label' => $search);
		}

		return $suggestions;
	}

	/**
	 * Gets total of invoice rows
	 */
	public function get_invoice_count()
	{
		$this->db->from('sales');
		$this->db->where('invoice_number IS NOT NULL');

		return $this->db->count_all_results();
	}

	/**
	 * Gets sale by invoice number
	 */
	public function get_sale_by_invoice_number($invoice_number)
	{
		$this->db->from('sales');
		$this->db->where('invoice_number', $invoice_number);

		return $this->db->get();
	}

	public function get_invoice_number_for_year($year = '', $start_from = 0)
	{
		return $this->get_number_for_year('invoice_number', $year, $start_from);
	}

	public function get_quote_number_for_year($year = '', $start_from = 0)
	{
		return $this->get_number_for_year('quote_number', $year, $start_from);
	}

	/**
	 * Gets invoice number by year
	 */
	private function get_number_for_year($field, $year = '', $start_from = 0)
	{
		$year = $year == '' ? date('Y') : $year;
		$this->db->select('COUNT( 1 ) AS number_year');
		$this->db->from('sales');
		$this->db->where('DATE_FORMAT(sale_time, "%Y" ) = ', $year);
		$this->db->where("$field IS NOT NULL");
		$result = $this->db->get()->row_array();

		return ($start_from + $result['number_year']);
	}

	/**
	 * Checks if valid receipt
	 */
	public function is_valid_receipt(&$receipt_sale_id)
	{
		if(!empty($receipt_sale_id))
		{
			//POS #
			$pieces = explode(' ', $receipt_sale_id);

			if(count($pieces) == 2 && preg_match('/(POS)/i', $pieces[0]))
			{
				return $this->exists($pieces[1]);
			}
			elseif($this->config->item('invoice_enable') == TRUE)
			{
				$sale_info = $this->get_sale_by_invoice_number($receipt_sale_id);
				if($sale_info->num_rows() > 0)
				{
					$receipt_sale_id = 'POS ' . $sale_info->row()->sale_id;

					return TRUE;
				}
			}
		}

		return FALSE;
	}

	/**
	 * Checks if sale exists
	 * @deprecated Use the exists method at the top of this file instead
	 */
	// Removed to fix redeclaration error

	/**
	 * Update sale
	 */
	public function update($sale_id, $sale_data, $payments)
	{
		$this->db->where('sale_id', $sale_id);
		$success = $this->db->update('sales', $sale_data);

		// touch payment only if update sale is successful and there is a payments object otherwise the result would be to delete all the payments associated to the sale
		if($success && !empty($payments))
		{
			//Run these queries as a transaction, we want to make sure we do all or nothing
			$this->db->trans_start();

			// add new payments
			foreach($payments as $payment)
			{
				$payment_id = $payment['payment_id'];
				$payment_type = $payment['payment_type'];
				$payment_amount = $payment['payment_amount'];
				$cash_refund = $payment['cash_refund'];
				$cash_adjustment = $payment['cash_adjustment'];
				$employee_id = $payment['employee_id'];

				if($payment_id == -1 && $payment_amount != 0)
				{
					// Add a new payment transaction
					$sales_payments_data = array(
						'sale_id'		  => $sale_id,
						'payment_type'	  => $payment_type,
						'payment_amount'  => $payment_amount,
						'cash_refund'	  => $cash_refund,
						'cash_adjustment' => $cash_adjustment,
						'employee_id'	  => $employee_id
					);
					$success = $this->db->insert('sales_payments', $sales_payments_data);
				}
				elseif($payment_id != -1)
				{
					if($payment_amount != 0)
					{
						// Update existing payment transactions (payment_type only)
						$sales_payments_data = array(
							'payment_type' => $payment_type,
							'payment_amount' => $payment_amount,
							'cash_refund' => $cash_refund,
							'cash_adjustment' => $cash_adjustment
						);
						$this->db->where('payment_id', $payment_id);
						$success = $this->db->update('sales_payments', $sales_payments_data);
					}
					else
					{
						// Remove existing payment transactions with a payment amount of zero
						$success = $this->db->delete('sales_payments', array('payment_id' => $payment_id));
					}
				}
			}

			$this->db->trans_complete();

			$success &= $this->db->trans_status();
		}
		return $success;
	}

	/**
	 * Save the sale information after the sales is complete but before the final document is printed
	 * The sales_taxes variable needs to be initialized to an empty array before calling
	 */
	public function save($sale_id, $param1, $param2, $employee_id, $customer_id, $comment, $param3, $payments_cover_total = NULL, $customer_data = array(), $items = array(), $invoice_number = NULL, $work_order_number = NULL, $quote_number = NULL, $sale_status = COMPLETED)
	{
		// Handle parameter order differences - in some places sale_status is second parameter, in others it's sale_data
		// Also cart sometimes is 3rd param, sometimes 7th param
		$sale_data = array();
		$payments = array();
		$cart = array();
		
		// Check if param1 is a sale_status (integer) or sale_data (array)
		if (is_int($param1) || is_string($param1)) {
			// First parameter pattern (status, cart, ...)
			$sale_status = $param1;
			$cart = $param2;
			// param3 might be payments
			$payments = $param3;
			log_message('debug', 'SALE_SAVE - Using parameter pattern 1 (status, cart)');
			// Create a default sale_data with safe values
			$default_sale_type = defined('SALE_TYPE_POS') ? SALE_TYPE_POS : 0;
			$sale_data = array(
				'sale_type' => $default_sale_type,
				'discount_amount' => 0,
				'discount_type' => 0
			);
		} else {
			// Second parameter pattern (data, payments, cart, ...)
			$sale_data = $param1;
			$payments = $param2;
			$cart = $param3;
			log_message('debug', 'SALE_SAVE - Using parameter pattern 2 (data, payments, cart)');
		}

		$tax_decimals = tax_decimals();
		$tax_included = $this->config->item('tax_included');

		$order_number = NULL;
		
		// No dinner_table handling - only use resource_id

		// Handle resource if set
		if(isset($sale_data['resource']))
		{
			$resource = $sale_data['resource'];
			unset($sale_data['resource']);
		}

		// Ensure invoice_number is a string before inserting into database
		if (is_array($invoice_number)) {
			log_message('debug', 'SALE_SAVE - Converting invoice_number from array to string');
			$invoice_number = implode('', $invoice_number);
		}
		
		// Check the sale type before generating invoice numbers
		// Orders (sale_type = 5) should not have invoice numbers
		if (isset($sale_data['sale_type']) && $sale_data['sale_type'] == SALE_TYPE_ORDER) {
			// For orders, explicitly set invoice_number to NULL
			$invoice_number = NULL;
			log_message('debug', 'SALE_SAVE - Order sale type detected, setting invoice_number to NULL');
		} 
		// Generate a unique timestamp-based invoice number to avoid duplicates
		// But only for non-order sales that need an invoice number
		else if ($invoice_number === NULL || $invoice_number === '' || $invoice_number === '0') {
			// First try with configured format
			$this->load->library('token_lib');
			$invoice_format = $this->config->item('sales_invoice_format');
			if (empty($invoice_format)) {
				// If no format is specified, use a timestamp and random number
				$invoice_number = 'INV-' . date('YmdHis') . '-' . mt_rand(1000, 9999);
			} else {
				$invoice_number = $this->token_lib->render($invoice_format);
				// Add a random suffix to ensure uniqueness
				$invoice_number .= '-' . mt_rand(100, 999);
			}
			log_message('debug', 'SALE_SAVE - Generated new invoice number: ' . $invoice_number);
		}
		
		// Check if this invoice number already exists
		$this->db->where('invoice_number', $invoice_number);
		if ($sale_id != -1) {
			// Don't count the current sale if we're updating
			$this->db->where('sale_id !=', $sale_id);
		}
		$existing_invoice = $this->db->get('sales');
		if ($existing_invoice->num_rows() > 0) {
			// Add a unique timestamp to the invoice number if it already exists
			log_message('debug', 'SALE_SAVE - Invoice number already exists, adding unique suffix');
			$invoice_number .= '-' . date('YmdHis') . mt_rand(10, 99);
			log_message('debug', 'SALE_SAVE - New unique invoice number: ' . $invoice_number);
		}

		// If sale_data is not an array, it might be a sale_status value (incorrect parameter order)
		// In that case, create a default sale_data array with sale_type = 0 (SALE_TYPE_POS)
		if (!is_array($sale_data)) {
			log_message('error', 'SALE_SAVE - sale_data is not an array, it is: ' . gettype($sale_data) . '. Creating default sale data.');
			$default_sale_type = defined('SALE_TYPE_POS') ? SALE_TYPE_POS : 0;
			$sale_data = array(
				'sale_type' => $default_sale_type,
				'discount_amount' => 0,
				'discount_type' => 0
			);
		}

		// Ensure sale_data has all required keys with default values if missing
		if (!isset($sale_data['sale_type']) || $sale_data['sale_type'] === NULL) {
			$sale_data['sale_type'] = defined('SALE_TYPE_POS') ? SALE_TYPE_POS : 0;
			log_message('debug', 'SALE_SAVE - Missing sale_type, setting default: ' . $sale_data['sale_type']);
		}
		
		if (!isset($sale_data['discount_amount'])) {
			$sale_data['discount_amount'] = 0;
			log_message('debug', 'SALE_SAVE - Missing discount_amount, setting default: 0');
		}
		
		if (!isset($sale_data['discount_type'])) {
			$sale_data['discount_type'] = 0;
			log_message('debug', 'SALE_SAVE - Missing discount_type, setting default: 0');
		}

		// Validate employee_id to prevent foreign key constraint failures
		$this->load->model('Employee');
		$valid_employee_id = $employee_id;
		
		if (!$this->Employee->exists($employee_id)) {
			log_message('error', 'SALE_SAVE - Invalid employee_id: ' . $employee_id . ', getting current employee');
			// Try to get current logged in employee
			$employee_info = $this->Employee->get_logged_in_employee_info();
			if ($employee_info && isset($employee_info->person_id)) {
				$valid_employee_id = $employee_info->person_id;
				log_message('debug', 'SALE_SAVE - Using logged in employee: ' . $valid_employee_id);
			} else {
				// Use first admin employee as a last resort
				$this->db->where('deleted', 0);
				$this->db->limit(1);
				$query = $this->db->get('employees');
				if ($query->num_rows() > 0) {
					$valid_employee_id = $query->row()->person_id;
					log_message('debug', 'SALE_SAVE - Using first available employee: ' . $valid_employee_id);
				} else {
					// No valid employees found, can't continue
					log_message('error', 'SALE_SAVE - No valid employees found in database!');
					return -1;
				}
			}
		} else {
			log_message('debug', 'SALE_SAVE - Valid employee_id: ' . $employee_id);
		}

		// Set up sales data array with proper handling of invoice number for orders
		$sales_data = array(
			'sale_time'			=> date('Y-m-d H:i:s'),
			'customer_id'		=> $this->Customer->exists($customer_id) ? $customer_id : NULL,
			'employee_id'		=> $valid_employee_id,
			'comment'			=> $comment,
			'sale_status'		=> $sale_status,
			// Force NULL for order type sales, otherwise use the invoice_number
			'invoice_number'	=> (isset($sale_data['sale_type']) && $sale_data['sale_type'] == SALE_TYPE_ORDER) ? NULL : $invoice_number,
			'resource_id'		=> isset($resource) ? $resource : NULL,
			'sale_type'			=> $sale_data['sale_type'],
			'discount_amount' => $sale_data['discount_amount'],
			'discount_type' => $sale_data['discount_type']
		);
		
		// Log the sales data for debugging
		log_message('debug', 'SALE_SAVE - Final sales_data: ' . print_r($sales_data, TRUE));

		// Check if sale corresponds to an order reservation
		// Note: We don't need to call get_order_number() here since we'll handle order numbers in the next section

		// Handle order numbers and quote numbers separately based on sale type
		if (isset($sale_data['sale_type']) && $sale_data['sale_type'] == SALE_TYPE_ORDER) {
			// First check if order_number is provided directly in sale_data
			$provided_order_number = NULL;
			if (isset($sale_data['order_number'])) {
				$provided_order_number = $sale_data['order_number'];
				log_message('debug', 'SALE_SAVE - Using order_number from sale_data: ' . $provided_order_number);
			}
			
			// Check the quote_number parameter which might also contain an order number
			if (empty($provided_order_number) && !empty($quote_number)) {
				$provided_order_number = $quote_number;
				log_message('debug', 'SALE_SAVE - Using order_number from quote_number parameter: ' . $provided_order_number);
			}
			
			// If still no order number, generate one
			if (empty($provided_order_number)) {
				// Generate order number if not provided
				$order_format = $this->config->item('sales_order_format');
				if(empty($order_format)) {
					// If no specific order format is defined, use the quote format but replace Q with O
					$order_format = str_replace('Q', 'O', $this->config->item('sales_quote_format'));
				}
				
				// Use token library to generate a new order number
				$this->load->library('token_lib');
				$provided_order_number = $this->token_lib->render($order_format);
				log_message('debug', 'SALE_SAVE - Generated new order number: ' . $provided_order_number);
			}
			
			// Ensure the order number is a string
			if (is_array($provided_order_number)) {
				log_message('debug', 'SALE_SAVE - Converting order_number from array to string');
				$provided_order_number = implode('', $provided_order_number);
			}
			
			// Store the order number in the dedicated column
			$sales_data['sales_order_number'] = $provided_order_number;
			log_message('debug', 'SALE_SAVE - Final order number being saved: ' . $sales_data['sales_order_number']);
			
			// Clear quote_number for orders
			$sales_data['quote_number'] = NULL;
		} else {
			// Ensure the quote number is a string
			if (is_array($quote_number)) {
				log_message('debug', 'SALE_SAVE - Converting quote_number from array to string');
				// Add more specific debug information about the array
				log_message('debug', 'SALE_SAVE - Quote number array contents: ' . print_r($quote_number, TRUE));
				
				// Handle potentially nested arrays
				$flat_quote = '';
				foreach ($quote_number as $part) {
					if (is_array($part)) {
						$flat_quote .= implode('', $part);
					} else {
						$flat_quote .= $part;
					}
				}
				$quote_number = $flat_quote;
			} else if ($quote_number === NULL) {
				$quote_number = '';
			}
			$sales_data['quote_number'] = $quote_number;
			// sales_order_number will be NULL by default for non-order sales
		}
		// Ensure the work order number is a string
		if (is_array($work_order_number)) {
			log_message('debug', 'SALE_SAVE - Converting work_order_number from array to string');
			log_message('debug', 'SALE_SAVE - Work order number array contents: ' . print_r($work_order_number, TRUE));
			
			// Handle potentially nested arrays
			$flat_work_order = '';
			foreach ($work_order_number as $part) {
				if (is_array($part)) {
					$flat_work_order .= implode('', $part);
				} else {
					$flat_work_order .= $part;
				}
			}
			$work_order_number = $flat_work_order;
		} else if ($work_order_number === NULL) {
			$work_order_number = '';
		}
		$sales_data['work_order_number'] = $work_order_number;

		// Check if we have items in the cart
		log_message('debug', 'SALE_SAVE - Cart item count: ' . (is_array($cart) ? count($cart) : 'CART NOT ARRAY'));
		if(empty($cart)) {
			log_message('error', 'SALE_SAVE - Cart is empty! No items to save.');
		} else {
			// Verify cart format
			log_message('debug', 'SALE_SAVE - Cart is an array: ' . (is_array($cart) ? 'YES' : 'NO'));
			log_message('debug', 'SALE_SAVE - First item keys: ' . (is_array($cart) && !empty($cart) ? implode(', ', array_keys(reset($cart))) : 'NO ITEMS'));
		}

		// CRITICAL CHANGE: Start transaction only for sales record insertion
		$this->db->trans_start();
		
		// Debug: Log the starting transaction and sale ID
		log_message('debug', 'SALE_SAVE - Starting sales record transaction. Initial sale_id: ' . $sale_id);

		if($sale_id == -1)
		{
			// Debug: Log attempt to insert a new sales record
			log_message('debug', 'SALE_SAVE - Inserting new sales record with data: ' . print_r($sales_data, TRUE));
			
			$this->db->insert('sales', $sales_data);
			$sale_id = $this->db->insert_id();
			
			// Debug: Log the new sale ID
			log_message('debug', 'SALE_SAVE - New sales record inserted. New sale_id: ' . $sale_id);
			
			// Verify the insert was successful
			$this->db->where('sale_id', $sale_id);
			$query = $this->db->get('sales');
			log_message('debug', 'SALE_SAVE - Verification: sale_id ' . $sale_id . ' exists in sales table: ' . ($query->num_rows() > 0 ? 'YES' : 'NO'));
		}
		else
		{
			// Debug: Log attempt to update existing sales record
			log_message('debug', 'SALE_SAVE - Updating existing sales record. sale_id: ' . $sale_id);
			
			$this->db->where('sale_id', $sale_id);
			$this->db->update('sales', $sales_data);
			
			// Verify the update was successful
			$this->db->where('sale_id', $sale_id);
			$query = $this->db->get('sales');
			log_message('debug', 'SALE_SAVE - Verification after update: sale_id ' . $sale_id . ' exists in sales table: ' . ($query->num_rows() > 0 ? 'YES' : 'NO'));
		}
		
		// CRITICAL: Complete the transaction for the sales record to ensure it's committed
		// before we try to insert items that reference it
		$this->db->trans_complete();
		
		// Check if the sales record transaction was successful
		if (!$this->db->trans_status()) {
			log_message('error', 'SALE_SAVE - Sales record transaction failed!');
			return -1;
		}
		
		// Force database commit by executing a dummy query
		// This ensures the sales record is fully committed and available
		$this->db->query('SELECT 1');
		
		// Double-check that the sale actually exists in the database
		$this->db->where('sale_id', $sale_id);
		$verify_query = $this->db->get('sales');
		if ($verify_query->num_rows() == 0) {
			log_message('error', 'SALE_SAVE - CRITICAL ERROR: Sale ID ' . $sale_id . ' not found in database after commit!');
			return -1;
		}
		log_message('debug', 'SALE_SAVE - Sale ID ' . $sale_id . ' confirmed in database after commit.');
		
		// Add a small delay to ensure database consistency
		usleep(100000); // 100ms delay
		
		// Start a new transaction for payments and items
		$this->db->trans_start();
		log_message('debug', 'SALE_SAVE - Starting payments and items transaction.');
		$total_amount = 0;
		$total_amount_used = 0;
		
		// Ensure $payments is an array before trying to iterate through it
		if (!is_array($payments)) {
			log_message('error', 'SALE_SAVE - Payments variable is not an array: ' . gettype($payments));
			$payments = array(); // Initialize as empty array to avoid foreach error
		}
		
		foreach($payments as $payment_id=>$payment)
		{
			if(!empty(strstr($payment['payment_type'], $this->lang->line('sales_giftcard'))))
			{
				// We have a gift card and we have to deduct the used value from the total value of the card.
				$splitpayment = explode( ':', $payment['payment_type'] );
				$cur_giftcard_value = $this->Giftcard->get_giftcard_value( $splitpayment[1] );
				$this->Giftcard->update_giftcard_value( $splitpayment[1], $cur_giftcard_value - $payment['payment_amount'] );
			}
			elseif(!empty(strstr($payment['payment_type'], $this->lang->line('sales_rewards'))))
			{
				$cur_rewards_value = $this->Customer->get_info($customer_id)->points;
				$this->Customer->update_reward_points_value($customer_id, $cur_rewards_value - $payment['payment_amount'] );
				$total_amount_used = floatval($total_amount_used) + floatval($payment['payment_amount']);
			}

			if(!array_key_exists('cash_adjustment', $payment) || $payment['cash_adjustment'] == NULL)
			{
				$payment['cash_adjustment'] = CASH_ADJUSTMENT_FALSE;
			}
			
			$sales_payments_data = array(
				'sale_id'		  => $sale_id,
				'payment_type'	  => $payment['payment_type'],
				'payment_amount'  => $payment['payment_amount'],
				'cash_refund'     => $payment['cash_refund'],
				'cash_adjustment' => $payment['cash_adjustment'],
				'employee_id'	  => $employee_id
			);

			$this->db->insert('sales_payments', $sales_payments_data);

			$total_amount = floatval($total_amount) + floatval($payment['payment_amount']) - floatval($payment['cash_refund']);

		}
		
		$this->save_customer_rewards($customer_id, $sale_id, $total_amount, $total_amount_used);
		
		$customer = $this->Customer->get_info($customer_id);

		// Debug the items array vs cart
		log_message('debug', 'SALE_SAVE - Using items array: ' . (empty($items) ? 'NO' : (is_array($items) ? 'YES, count: ' . count($items) : 'YES, but not countable')));
		log_message('debug', 'SALE_SAVE - Using cart: ' . (empty($cart) ? 'NO' : (is_array($cart) ? 'YES, count: ' . count($cart) : 'YES, but not countable')));
		
		// Determine which array to use for items
		if (!empty($items) && is_array($items)) {
			$items_to_process = $items;
		} elseif (is_array($cart)) {
			$items_to_process = $cart;
		} else {
			// If neither is a valid array, initialize an empty one
			log_message('error', 'SALE_SAVE - Neither items nor cart is a valid array');
			$items_to_process = array();
		}
		
		// Log the count safely
		log_message('debug', 'SALE_SAVE - Processing ' . (is_array($items_to_process) ? count($items_to_process) : 0) . ' items');

		// Use $items_to_process instead of just $items
		foreach($items_to_process as $line=>$item)
		{
			$cur_item_info = $this->Item->get_info($item['item_id']);

			if($item['price'] == 0.00)
			{
				$item['discount'] = 0.00;
			}

			// Debug: Log item data before creating sales_items_data array
			log_message('debug', 'Item before sales_items_data creation - ID: ' . $item['item_id'] . ', quantity: ' . $item['quantity'] . ', item_location: ' . (isset($item['item_location']) ? $item['item_location'] : 'NOT SET'));
			
			// Make sure item_location is a valid integer AND exists in the database
			$location_id = isset($item['item_location']) && is_numeric($item['item_location']) ? (int)$item['item_location'] : 1;
			
			// Check if the location exists in the stock_locations table
			$this->db->from('stock_locations');
			$this->db->where('location_id', $location_id);
			$this->db->where('deleted', 0);
			$location_query = $this->db->get();
			
			// If location doesn't exist, use location_id 1 (default) or the first available location
			if($location_query->num_rows() == 0) {
				// Try default location (1)
				$this->db->from('stock_locations');
				$this->db->where('location_id', 1);
				$this->db->where('deleted', 0);
				$default_location_query = $this->db->get();
				
				if($default_location_query->num_rows() > 0) {
					$location_id = 1;
				} else {
					// If default location doesn't exist, get first available location
					$this->db->from('stock_locations');
					$this->db->where('deleted', 0);
					$this->db->order_by('location_id', 'asc');
					$this->db->limit(1);
					$first_location_query = $this->db->get();
					
					if($first_location_query->num_rows() > 0) {
						$first_location = $first_location_query->row();
						$location_id = $first_location->location_id;
					} else {
						log_message('error', 'SALE_SAVE - No valid stock locations found in the system!');
						// We can't proceed without a valid location
						return -1;
					}
				}
			}
			
			log_message('debug', 'Using validated location ID: ' . $location_id . ' for item ID: ' . $item['item_id']);
			
			$sales_items_data = array(
				'sale_id'			=> $sale_id,
				'item_id'			=> $item['item_id'],
				'line'				=> $item['line'],
				'description'		=> character_limiter($item['description'], 255),
				'serialnumber'		=> character_limiter($item['serialnumber'], 30),
				'quantity_purchased'=> $item['quantity'],
				'discount'			=> $item['discount'],
				'discount_type'		=> $item['discount_type'],
				'item_cost_price'	=> $item['cost_price'],
				'item_unit_price'	=> $item['price'],
				'item_location'		=> $location_id, // Use our fully validated location ID
				'print_option'		=> $item['print_option']
			);

			// Debug: Log the sales_items data before insertion
			log_message('debug', 'SALE_SAVE - Attempting to insert into sales_items with sale_id: ' . $sale_id . ', item_id: ' . $item['item_id'] . ', line: ' . $item['line']);
			
			// We've already verified the sale exists, so we can proceed with insertion
			
			// Check if this item already exists in sales_items for this sale_id
			$this->db->where('sale_id', $sale_id);
			$this->db->where('item_id', $item['item_id']);
			$this->db->where('line', $item['line']);
			$existing_item = $this->db->get('sales_items');
			
			if ($existing_item->num_rows() > 0) {
				log_message('debug', 'SALE_SAVE - Item already exists in sales_items, updating: sale_id=' . $sale_id . ', item_id=' . $item['item_id'] . ', line=' . $item['line'] . ', new quantity=' . $item['quantity']);
				
				try {
					// Update the existing item instead of skipping
					$this->db->where('sale_id', $sale_id);
					$this->db->where('item_id', $item['item_id']);
					$this->db->where('line', $item['line']);
					$result = $this->db->update('sales_items', array(
						'quantity_purchased' => $item['quantity'],
						'item_cost_price' => $item['cost_price'],
						'item_unit_price' => $item['price'],
						'discount' => $item['discount'],
						'description' => $item['description'],
						'print_option' => $item['print_option']
					));
					
					if ($result) {
						log_message('debug', 'SALE_SAVE - Successfully updated item ID: ' . $item['item_id'] . ' in sales_items');
					} else {
						log_message('error', 'SALE_SAVE - Failed to update item ID: ' . $item['item_id'] . ' - DB Error: ' . $this->db->error()['message']);
					}
				} catch (Exception $e) {
					log_message('error', 'SALE_SAVE - Exception updating item ID: ' . $item['item_id'] . ' - Error: ' . $e->getMessage());
				}
				continue;
			}
			
			try {
				// Use direct query with explicit connection to ensure fresh connection
				$CI =& get_instance();
				$direct_db = $CI->load->database('default', TRUE);
				$result = $direct_db->query("INSERT INTO " . $this->db->dbprefix('sales_items') . " "
					. "(sale_id, item_id, line, description, serialnumber, quantity_purchased, discount, discount_type, "
					. "item_cost_price, item_unit_price, item_location, print_option) VALUES "
					. "(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
					array(
						$sale_id,
						$item['item_id'],
						$item['line'],
						character_limiter($item['description'], 255),
						character_limiter($item['serialnumber'], 30),
						$item['quantity'],
						$item['discount'],
						$item['discount_type'],
						$item['cost_price'],
						$item['price'],
						$location_id,
						$item['print_option']
					));
				
				if ($result) {
					log_message('debug', 'SALE_SAVE - Successfully inserted item ID: ' . $item['item_id'] . ' into sales_items');
				} else {
					log_message('error', 'SALE_SAVE - Failed to insert item ID: ' . $item['item_id'] . ' - DB Error: ' . $this->db->error()['message']);
				}
			} catch (Exception $e) {
				log_message('error', 'SALE_SAVE - Exception inserting item ID: ' . $item['item_id'] . ' - Error: ' . $e->getMessage());
			}
			// Note: We're not using try/catch as CodeIgniter will handle DB errors itself

			if($cur_item_info->stock_type == HAS_STOCK && $sale_status == COMPLETED)
			{
				// Update stock quantity if item type is a standard stock item and the sale is a standard sale
				$item_quantity = $this->Item_quantity->get_item_quantity($item['item_id'], $item['item_location']);
				$this->Item_quantity->save(array('quantity'	=> $item_quantity->quantity - $item['quantity'],
					'item_id'		=> $item['item_id'],
					'location_id'	=> $item['item_location']), $item['item_id'], $item['item_location']);

				// if an items was deleted but later returned it's restored with this rule

				if($item['quantity'] < 0)
				{
					$this->Item->undelete($item['item_id']);
				}

				// Inventory Count Details
				$sale_remarks = 'POS '.$sale_id;
				$inv_data = array(
					'trans_date'		=> date('Y-m-d H:i:s'),
					'trans_items'		=> $item['item_id'],
					'trans_user'		=> $employee_id,
					'trans_location'	=> $item['item_location'],
					'trans_comment'		=> $sale_remarks,
					'trans_inventory'	=> -$item['quantity']
				);
				$this->Inventory->insert($inv_data);
			}

			$this->ItemAttribute->copy_attribute_links($item['item_id'], 'sale_id', $sale_id);
		}

		if($customer_id == -1 || $customer->taxable)
		{
			// Initialize $sales_taxes to empty arrays if not provided or if it's null
			if(!isset($sales_taxes) || !is_array($sales_taxes)) {
				$sales_taxes = array(array(), array());
			}
			
			// Ensure the arrays exist before accessing them
			if(isset($sales_taxes[0])) {
				$this->save_sales_tax($sale_id, $sales_taxes[0]);
			}
			
			if(isset($sales_taxes[1])) {
				$this->save_sales_items_taxes($sale_id, $sales_taxes[1]);
			}
		}

		// Check if resources are enabled
		if($this->config->item('resource_enable') == TRUE)
		{
			// Load Resource model if not already loaded
			if(!isset($this->Resource))
			{
				$this->load->model('Resource');
			}
			
			// Get resource ID from the variable passed
			$resource_id = isset($resource) ? $resource : NULL;
			
			if($sale_status == COMPLETED)
			{
				// Release the resource
				$this->Resource->release($resource_id);
			}
			else
			{
				// Occupy the resource
				$this->Resource->occupy($resource_id);
			}
		}

		$this->db->trans_complete();

		if($this->db->trans_status() === FALSE)
		{
			return -1;
		}

		return $sale_id;
	}

	/**
	 * Saves sale tax
	 */
	public function save_sales_tax($sale_id, $sales_taxes)
	{
		// Check if $sales_taxes is valid before trying to iterate
		if(is_array($sales_taxes) || is_object($sales_taxes))
		{
			foreach($sales_taxes as $line=>$sales_tax)
			{
				$sales_tax['sale_id'] = $sale_id;
				$this->db->insert('sales_taxes', $sales_tax);
			}
		}
	}

	/**
	 * Apply customer sales tax if the customer sales tax is enabledl
	 * The original tax is still supported if the user configures it,
	 * but it won't make sense unless it's used exclusively for the purpose
	 * of VAT tax which becomes a price component.  VAT taxes must still be reported
	 * as a separate tax entry on the invoice.
	 */
	public function save_sales_items_taxes($sale_id, $sales_item_taxes)
	{
		// Check if $sales_item_taxes is valid before trying to iterate
		if(is_array($sales_item_taxes) || is_object($sales_item_taxes))
		{
			foreach($sales_item_taxes as $line=>$tax_item)
			{
				// Check if $tax_item is valid
				if(is_array($tax_item) || is_object($tax_item))
				{
					foreach($tax_item as $index=>$item)
					{
						$item['sale_id'] = $sale_id;
						$this->db->insert('sales_items_taxes', $item);
					}
				}
			}
		}
	}

	/**
	 * Return the taxes that were charged
	 */
	public function get_sales_taxes($sale_id)
	{
		$this->db->from('sales_taxes');
		$this->db->where('sale_id', $sale_id);
		$this->db->order_by('print_sequence', 'asc');

		$query = $this->db->get();

		return $query->result_array();
	}

	/**
	 * Return the taxes applied to a sale for a particular item
	 */
	public function get_sales_item_taxes($sale_id, $item_id)
	{
		$this->db->select('item_id, name, percent');
		$this->db->from('sales_items_taxes');
		$this->db->where('sale_id',$sale_id);
		$this->db->where('item_id',$item_id);

		//return an array of taxes for an item
		return $this->db->get()->result_array();
	}

	/**
	 * Deletes list of sales
	 */
	public function delete_list($sale_ids, $employee_id, $update_inventory = TRUE)
	{
		$result = TRUE;

		foreach($sale_ids as $sale_id)
		{
			$result &= $this->delete($sale_id, $employee_id, $update_inventory);
		}

		return $result;
	}

	/**
	 * Restores list of sales
	 */
	public function restore_list($sale_ids, $employee_id, $update_inventory = TRUE)
	{
		foreach($sale_ids as $sale_id)
		{
			$this->update_sale_status($sale_id, SUSPENDED);
		}

		return TRUE;
	}

	/**
	 * Delete sale.  Hard deletes are not supported for sales transactions.
	 * When a sale is "deleted" it is simply changed to a status of canceled.
	 * However, if applicable the inventory still needs to be updated
	 */
	public function delete($sale_id, $employee_id, $update_inventory = TRUE)
	{
		// start a transaction to assure data integrity
		$this->db->trans_start();

		$sale_status = $this->get_sale_status($sale_id);

		if($update_inventory && $sale_status == COMPLETED)
		{
			// defect, not all item deletions will be undone??
			// get array with all the items involved in the sale to update the inventory tracking
			$items = $this->get_sale_items($sale_id)->result_array();
			foreach($items as $item)
			{
				$cur_item_info = $this->Item->get_info($item['item_id']);

				if($cur_item_info->stock_type == HAS_STOCK)
				{
					// create query to update inventory tracking
					$inv_data = array(
						'trans_date' => date('Y-m-d H:i:s'),
						'trans_items' => $item['item_id'],
						'trans_user' => $employee_id,
						'trans_comment' => 'Deleting sale ' . $sale_id,
						'trans_location' => $item['item_location'],
						'trans_inventory' => $item['quantity_purchased']
					);
					// update inventory
					$this->Inventory->insert($inv_data);

					// update quantities
					$this->Item_quantity->change_quantity($item['item_id'], $item['item_location'], $item['quantity_purchased']);
				}
			}
		}

		$this->update_sale_status($sale_id, CANCELED);

		// execute transaction
		$this->db->trans_complete();

		return $this->db->trans_status();
	}

	/**
	 * Gets sale item
	 */
	public function get_sale_items($sale_id)
	{
		$this->db->from('sales_items');
		$this->db->where('sale_id', $sale_id);

		return $this->db->get();
	}

	/**
	 * Used by the invoice and receipt programs
	 */
	public function get_sale_items_ordered($sale_id)
	{
		$this->db->select('
			sales_items.sale_id,
			sales_items.item_id,
			sales_items.description,
			serialnumber,
			line,
			quantity_purchased,
			item_cost_price,
			item_unit_price,
			discount,
			discount_type,
			item_location,
			print_option,
			' . $this->Item->get_item_name('name') . ',
			category,
			item_type,
			stock_type');
		$this->db->from('sales_items AS sales_items');
		$this->db->join('items AS items', 'sales_items.item_id = items.item_id');
		$this->db->where('sales_items.sale_id', $sale_id);

		// Entry sequence (this will render kits in the expected sequence)
		if($this->config->item('line_sequence') == '0')
		{
			$this->db->order_by('line', 'asc');
		}
		// Group by Stock Type (nonstock first - type 1, stock next - type 0)
		elseif($this->config->item('line_sequence') == '1')
		{
			$this->db->order_by('stock_type', 'desc');
			$this->db->order_by('sales_items.description', 'asc');
			$this->db->order_by('items.name', 'asc');
			$this->db->order_by('items.qty_per_pack', 'asc');
		}
		// Group by Item Category
		elseif($this->config->item('line_sequence') == '2')
		{
			$this->db->order_by('category', 'asc');
			$this->db->order_by('sales_items.description', 'asc');
			$this->db->order_by('items.name', 'asc');
			$this->db->order_by('items.qty_per_pack', 'asc');
		}
		// Group by entry sequence in descending sequence (the Standard)
		else
		{
			$this->db->order_by('line', 'desc');
		}

		return $this->db->get();
	}

	/**
	 * Gets sale payments
	 */
	public function get_sale_payments($sale_id)
	{
		$this->db->from('sales_payments');
		$this->db->where('sale_id', $sale_id);

		return $this->db->get();
	}

	/**
	 * Gets sale payment options
	 */
	public function get_payment_options($giftcard = TRUE, $reward_points = FALSE)
	{
		$payments = get_payment_options();

		if($giftcard == TRUE)
		{
			$payments[$this->lang->line('sales_giftcard')] = $this->lang->line('sales_giftcard');
		}

		if($reward_points == TRUE)
		{
			$payments[$this->lang->line('sales_rewards')] = $this->lang->line('sales_rewards');
		}

		if($this->sale_lib->get_mode() == 'sale_work_order')
		{
			$payments[$this->lang->line('sales_cash_deposit')] = $this->lang->line('sales_cash_deposit');
			$payments[$this->lang->line('sales_credit_deposit')] = $this->lang->line('sales_credit_deposit');
		}

		return $payments;
	}

	/**
	 * Gets sale customer name
	 */
	public function get_customer($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		return $this->Customer->get_info($this->db->get()->row()->customer_id);
	}

	/**
	 * Gets sale employee name
	 */
	public function get_employee($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		return $this->Employee->get_info($this->db->get()->row()->employee_id);
	}

	/**
	 * Checks if quote number exists
	 */
	public function check_quote_number_exists($quote_number, $sale_id = '')
	{
		$this->db->from('sales');
		$this->db->where('quote_number', $quote_number);
		if(!empty($sale_id))
		{
			$this->db->where('sale_id !=', $sale_id);
		}

		return ($this->db->get()->num_rows() == 1);
	}
	


	/**
	 * Checks if invoice number exists
	 */
	public function check_invoice_number_exists($invoice_number, $sale_id = '')
	{
		$this->db->from('sales');
		$this->db->where('invoice_number', $invoice_number);
		if(!empty($sale_id))
		{
			$this->db->where('sale_id !=', $sale_id);
		}

		return ($this->db->get()->num_rows() == 1);
	}

	/**
	 * Checks if work order number exists
	 */
	public function check_work_order_number_exists($work_order_number, $sale_id = '')
	{
		$this->db->from('sales');
		$this->db->where('invoice_number', $work_order_number);
		if(!empty($sale_id))
		{
			$this->db->where('sale_id !=', $sale_id);
		}

		return ($this->db->get()->num_rows() == 1);
	}

	/**
	 * Gets Giftcard value
	 */
	public function get_giftcard_value($giftcardNumber)
	{
		if(!$this->Giftcard->exists($this->Giftcard->get_giftcard_id($giftcardNumber)))
		{
			return 0;
		}

		$this->db->from('giftcards');
		$this->db->where('giftcard_number', $giftcardNumber);

		return $this->db->get()->row()->value;
	}

	/**
	 * Creates sales temporary dimensional table
	 * We create a temp table that allows us to do easy report/sales queries
	 */
	public function create_temp_table(array $inputs)
	{
		if(empty($inputs['sale_id']))
		{
			if(empty($this->config->item('date_or_time_format')))
			{
				$where = 'DATE(sales.sale_time) BETWEEN ' . $this->db->escape($inputs['start_date']) . ' AND ' . $this->db->escape($inputs['end_date']);
			}
			else
			{
				$where = 'sales.sale_time BETWEEN ' . $this->db->escape(rawurldecode($inputs['start_date'])) . ' AND ' . $this->db->escape(rawurldecode($inputs['end_date']));
			}
		}
		else
		{
			$where = 'sales.sale_id = ' . $this->db->escape($inputs['sale_id']);
		}

		$decimals = totals_decimals();

		$sale_price = 'CASE WHEN sales_items.discount_type = ' . PERCENT
			. " THEN sales_items.quantity_purchased * sales_items.item_unit_price - ROUND(sales_items.quantity_purchased * sales_items.item_unit_price * sales_items.discount / 100, $decimals) "
			. 'ELSE sales_items.quantity_purchased * (sales_items.item_unit_price - sales_items.discount) END';

		$sale_cost = 'SUM(sales_items.item_cost_price * sales_items.quantity_purchased)';

		$tax = 'IFNULL(SUM(sales_items_taxes.tax), 0)';
		$sales_tax = 'IFNULL(SUM(sales_items_taxes.sales_tax), 0)';
		$internal_tax = 'IFNULL(SUM(sales_items_taxes.internal_tax), 0)';

		$cash_adjustment = 'IFNULL(SUM(payments.sale_cash_adjustment), 0)';

		if($this->config->item('tax_included'))
		{
			$sale_total = "ROUND(SUM($sale_price), $decimals) + $cash_adjustment";
			$sale_subtotal = "$sale_total - $internal_tax";
		}
		else
		{
			$sale_subtotal = "ROUND(SUM($sale_price), $decimals) - $internal_tax + $cash_adjustment";
			$sale_total = "ROUND(SUM($sale_price), $decimals) + $sales_tax + $cash_adjustment";
		}

		// create a temporary table to contain all the sum of taxes per sale item
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('sales_items_taxes_temp') .
			' (INDEX(sale_id), INDEX(item_id)) ENGINE=MEMORY
			(
				SELECT sales_items_taxes.sale_id AS sale_id,
					sales_items_taxes.item_id AS item_id,
					sales_items_taxes.line AS line,
					SUM(ROUND(sales_items_taxes.item_tax_amount, ' . $decimals . ')) AS tax,
					SUM(ROUND(CASE WHEN sales_items_taxes.tax_type = 0 THEN sales_items_taxes.item_tax_amount ELSE 0 END, ' . $decimals . ')) AS internal_tax,
					SUM(ROUND(CASE WHEN sales_items_taxes.tax_type = 1 THEN sales_items_taxes.item_tax_amount ELSE 0 END, ' . $decimals . ')) AS sales_tax
				FROM ' . $this->db->dbprefix('sales_items_taxes') . ' AS sales_items_taxes
				INNER JOIN ' . $this->db->dbprefix('sales') . ' AS sales
					ON sales.sale_id = sales_items_taxes.sale_id
				INNER JOIN ' . $this->db->dbprefix('sales_items') . ' AS sales_items
					ON sales_items.sale_id = sales_items_taxes.sale_id AND sales_items.line = sales_items_taxes.line
				WHERE ' . $where . '
				GROUP BY sale_id, item_id, line
			)'
		);

		// create a temporary table to contain all the payment types and amount
		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('sales_payments_temp') .
			' (PRIMARY KEY(sale_id), INDEX(sale_id))
			(
				SELECT payments.sale_id AS sale_id,
					SUM(CASE WHEN payments.cash_adjustment = 0 THEN payments.payment_amount ELSE 0 END) AS sale_payment_amount,
					SUM(CASE WHEN payments.cash_adjustment = 1 THEN payments.payment_amount ELSE 0 END) AS sale_cash_adjustment,
					SUM(payments.cash_refund) AS sale_cash_refund,
					GROUP_CONCAT(CONCAT(payments.payment_type, " ", (payments.payment_amount - payments.cash_refund)) SEPARATOR ", ") AS payment_type
				FROM ' . $this->db->dbprefix('sales_payments') . ' AS payments
				INNER JOIN ' . $this->db->dbprefix('sales') . ' AS sales
					ON sales.sale_id = payments.sale_id
				WHERE ' . $where . '
				GROUP BY payments.sale_id
			)'
		);

		$this->db->query('CREATE TEMPORARY TABLE IF NOT EXISTS ' . $this->db->dbprefix('sales_items_temp') .
			' (INDEX(sale_date), INDEX(sale_time), INDEX(sale_id))
			(
				SELECT
					MAX(DATE(sales.sale_time)) AS sale_date,
					MAX(sales.sale_time) AS sale_time,
					sales.sale_id AS sale_id,
					MAX(sales.sale_status) AS sale_status,
					MAX(sales.sale_type) AS sale_type,
					MAX(sales.comment) AS comment,
					MAX(sales.invoice_number) AS invoice_number,
					MAX(sales.quote_number) AS quote_number,
					MAX(sales.customer_id) AS customer_id,
					MAX(CONCAT(customer_p.first_name, " ", customer_p.last_name)) AS customer_name,
					MAX(customer_p.first_name) AS customer_first_name,
					MAX(customer_p.last_name) AS customer_last_name,
					MAX(customer_p.email) AS customer_email,
					MAX(customer_p.comments) AS customer_comments,
					MAX(customer.company_name) AS customer_company_name,
					MAX(sales.employee_id) AS employee_id,
					MAX(CONCAT(employee.first_name, " ", employee.last_name)) AS employee_name,
					items.item_id AS item_id,
					MAX(' . $this->Item->get_item_name() . ') AS name,
					MAX(items.item_number) AS item_number,
					MAX(items.category) AS category,
					MAX(items.supplier_id) AS supplier_id,
					MAX(sales_items.quantity_purchased) AS quantity_purchased,
					MAX(sales_items.item_cost_price) AS item_cost_price,
					MAX(sales_items.item_unit_price) AS item_unit_price,
					MAX(sales_items.discount) AS discount,
					sales_items.discount_type AS discount_type,
					sales_items.line AS line,
					MAX(sales_items.serialnumber) AS serialnumber,
					MAX(sales_items.item_location) AS item_location,
					MAX(sales_items.description) AS description,
					MAX(payments.payment_type) AS payment_type,
					MAX(payments.sale_payment_amount) AS sale_payment_amount,
					' . "
					$sale_subtotal AS subtotal,
					$tax AS tax,
					$sale_total AS total,
					$sale_cost AS cost,
					($sale_subtotal - $sale_cost) AS profit
					" . '
				FROM ' . $this->db->dbprefix('sales_items') . ' AS sales_items
				INNER JOIN ' . $this->db->dbprefix('sales') . ' AS sales
					ON sales_items.sale_id = sales.sale_id
				INNER JOIN ' . $this->db->dbprefix('items') . ' AS items
					ON sales_items.item_id = items.item_id
				LEFT OUTER JOIN ' . $this->db->dbprefix('sales_payments_temp') . ' AS payments
					ON sales_items.sale_id = payments.sale_id
				LEFT OUTER JOIN ' . $this->db->dbprefix('suppliers') . ' AS supplier
					ON items.supplier_id = supplier.person_id
				LEFT OUTER JOIN ' . $this->db->dbprefix('people') . ' AS customer_p
					ON sales.customer_id = customer_p.person_id
				LEFT OUTER JOIN ' . $this->db->dbprefix('customers') . ' AS customer
					ON sales.customer_id = customer.person_id
				LEFT OUTER JOIN ' . $this->db->dbprefix('people') . ' AS employee
					ON sales.employee_id = employee.person_id
				LEFT OUTER JOIN ' . $this->db->dbprefix('sales_items_taxes_temp') . ' AS sales_items_taxes
					ON sales_items.sale_id = sales_items_taxes.sale_id AND sales_items.item_id = sales_items_taxes.item_id AND sales_items.line = sales_items_taxes.line
				WHERE ' . $where . '
				GROUP BY sale_id, item_id, line
			)'
		);
	}

	/**
	 * Retrieves all sales that are in a suspended state
	 */
	public function get_suspended_sales_count($customer_id = FALSE)
	{
		$this->db->from('sales');
		$this->db->where('sale_status', 1);
		// Exclude orders (sale_type 5) from the suspended sales count
		$this->db->where('sale_type !=', 5);
		if($customer_id != FALSE)
		{
			$this->db->where('customer_id', $customer_id);
		}

		return $this->db->count_all_results();
	}

	public function get_all_suspended($customer_id = FALSE, $include_orders = TRUE)
	{
		// Start building the SQL query
		$sale_types_filter = $include_orders ? '' : ' AND sale_type != ' . SALE_TYPE_ORDER;
		
		if($customer_id === FALSE || $customer_id === -1)
		{
			$query = $this->db->query("SELECT sale_id, 
				case 
					when sale_type = '".SALE_TYPE_QUOTE."' THEN quote_number 
					when sale_type = '".SALE_TYPE_WORK_ORDER."' THEN work_order_number 
					when sale_type = '".SALE_TYPE_ORDER."' THEN sales_order_number 
					else sale_id 
				end as doc_id, 
				sale_id as suspended_sale_id, 
				sale_status, 
				sale_type,
				sale_time, 
				resource_id, 
				customer_id, 
				employee_id, 
				comment 
				FROM " . $this->db->dbprefix('sales') . 
				' WHERE sale_status = ' . SUSPENDED . $sale_types_filter);
		}
		else
		{
			// Make sure customer_id is valid to prevent SQL errors
			$customer_id = intval($customer_id);
			$query = $this->db->query("SELECT sale_id, 
				case 
					when sale_type = '".SALE_TYPE_QUOTE."' THEN quote_number 
					when sale_type = '".SALE_TYPE_WORK_ORDER."' THEN work_order_number 
					when sale_type = '".SALE_TYPE_ORDER."' THEN sales_order_number 
					else sale_id 
				end as doc_id, 
				sale_id as suspended_sale_id, 
				sale_status, 
				sale_type,
				sale_time, 
				resource_id, 
				customer_id, 
				employee_id, 
				comment 
				FROM " . $this->db->dbprefix('sales') . 
				' WHERE sale_status = ' . SUSPENDED . $sale_types_filter . ' AND customer_id = ' . $customer_id);
		}

		return $query->result_array();
	}

	/**
	 * Gets the dinner table for the selected sale
	 * @deprecated Use get_resource instead
	 */
	public function get_dinner_table($sale_id)
	{
		if($sale_id == -1)
		{
			return NULL;
		}

		// Use get_resource since dinner_table_id no longer exists
		return $this->get_resource($sale_id);
	}

	/**
	 * Gets the resource ID for a particular sale
	 */
	public function get_resource($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		$row = $this->db->get()->row();
		return $row->resource_id ?? null;
	}

	/**
	 * Gets the sale type for the selected sale
	 */
	public function get_sale_type($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		return $this->db->get()->row()->sale_type;
	}

	/**
	 * Gets the sale status for the selected sale
	 * @deprecated Use the get_sale_status method at the top of this file instead
	 */
	// Removed to fix redeclaration error

	public function update_sale_status($sale_id, $sale_status)
	{
		$this->db->where('sale_id', $sale_id);
		$this->db->update('sales', array('sale_status'=>$sale_status));
	}

	/**
	 * Gets the quote_number for the selected sale
	 */
	public function get_quote_number($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		$row = $this->db->get()->row();

		if($row != NULL)
		{
			return $row->quote_number;
		}

		return NULL;
	}

	/**
	 * Gets the work order number for the selected sale
	 */
	public function get_work_order_number($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		$row = $this->db->get()->row();

		if($row != NULL)
		{
			return $row->work_order_number;
		}

		return NULL;
	}
	
	/**
	 * Gets the order number for the selected sale
	 */
	public function get_order_number($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		$row = $this->db->get()->row();

		if($row != NULL)
		{
			return $row->sales_order_number;
		}

		return NULL;
	}

	/**
	 * Gets the quote_number for the selected sale
	 */
	public function get_comment($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);

		$row = $this->db->get()->row();

		if($row != NULL)
		{
			return $row->comment;
		}

		return NULL;
	}

	/**
	 * Gets total of suspended invoices rows
	 */
	public function get_suspended_invoice_count()
	{
		$this->db->from('sales');
		$this->db->where('invoice_number IS NOT NULL');
		$this->db->where('sale_status', SUSPENDED);

		return $this->db->count_all_results();
	}

	/**
	 * Removes a selected sale from the sales table.
	 * This function should only be called for suspended sales that are being restored to the current cart
	 */
	public function delete_suspended_sale($sale_id)
	{
		//Run these queries as a transaction, we want to make sure we do all or nothing
		$this->db->trans_start();

		if($this->config->item('dinner_table_enable') == TRUE)
		{
			// Get resource ID instead of dinner table
			$resource_id = $this->get_resource($sale_id);
			// Use Resource model instead of Dinner_table
			if(!isset($this->Resource))
			{
				$this->load->model('Resource');
			}
			$this->Resource->release($resource_id);
		}

		$this->update_sale_status($sale_id, CANCELED);

		$this->db->trans_complete();

		return $this->db->trans_status();
	}

	/**
	 * This clears the sales detail for a given sale_id before the detail is resaved.
	 * This allows us to reuse the same sale_id
	 */
	public function clear_suspended_sale_detail($sale_id)
	{
		$this->db->trans_start();


		if($this->config->item('dinner_table_enable') == TRUE)
		{
			// Get resource ID instead of dinner table
			$resource_id = $this->get_resource($sale_id);
			// Use Resource model instead of Dinner_table
			if(!isset($this->Resource))
			{
				$this->load->model('Resource');
			}
			$this->Resource->release($resource_id);
		}

		$this->db->delete('sales_payments', array('sale_id' => $sale_id));
		$this->db->delete('sales_items_taxes', array('sale_id' => $sale_id));
		$this->db->delete('sales_items', array('sale_id' => $sale_id));
		$this->db->delete('sales_taxes', array('sale_id' => $sale_id));

		$this->db->trans_complete();

		return $this->db->trans_status();
	}

	/**
	 * Gets suspended sale info
	 */
	public function get_suspended_sale_info($sale_id)
	{
		$this->db->from('sales');
		$this->db->where('sale_id', $sale_id);
		$this->db->join('people', 'people.person_id = sales.customer_id', 'LEFT');
		$this->db-where('sale_status', SUSPENDED);

		return $this->db->get();
	}

	/**
	 * @param $customer_id
	 * @param $sale_id
	 * @param $total_amount
	 * @param $total_amount_used
	 */
	private function save_customer_rewards($customer_id, $sale_id, $total_amount, $total_amount_used)
	{
		if(!empty($customer_id) && $this->config->item('customer_reward_enable') == TRUE)
		{
			$package_id = $this->Customer->get_info($customer_id)->package_id;

			if(!empty($package_id))
			{
				$points_percent = $this->Customer_rewards->get_points_percent($package_id);
				$points = $this->Customer->get_info($customer_id)->points;
				$points = ($points == NULL ? 0 : $points);
				$points_percent = ($points_percent == NULL ? 0 : $points_percent);
				$total_amount_earned = ($total_amount * $points_percent / 100);
				$points = $points + $total_amount_earned;
				$this->Customer->update_reward_points_value($customer_id, $points);
				$rewards_data = array('sale_id' => $sale_id, 'earned' => $total_amount_earned, 'used' => $total_amount_used);
				$this->Rewards->save($rewards_data);
			}
		}
	}

}
?>
