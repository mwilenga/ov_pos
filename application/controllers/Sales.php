<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'core/MY_Secure_Controller.php';

class Sales extends MY_Secure_Controller
{
	public function __construct()
	{
		parent::__construct('sales');
		$this->load->library('item_lib');
		$this->load->helper('file');
		$this->load->library('sale_lib');
		$this->load->library('email_lib');
		$this->load->library('token_lib');
		$this->load->library('barcode_lib');
		$this->load->model('Sale');
		$this->load->model('Sale_suspended');
		$this->load->model('Supplier');
		$this->load->model('Customer');
		$this->load->model('Item');
		$this->load->model('Item_taxes');
		$this->load->model('Item_quantity');
		$this->load->model('Dinner_table');
		$this->load->model('Resource');
		$this->load->model('Item_kit');
	}

	public function index()
	{
		$this->session->set_userdata('allow_temp_items', 1);
		
        if ($this->should_serve_pwa()) {
            // Prepare data needed for PWA view
            $data = array();
            $data['stock_location'] = $this->item_lib->get_item_location();
            $data['stock_locations'] = $this->Stock_location->get_allowed_locations();
            $this->load->view('pwa/sales', $data);
        } else {
            $this->_reload();
        }
	}

	public function manage()
	{
		$person_id = $this->session->userdata('person_id');

		if(!$this->Employee->has_grant('reports_sales', $person_id))
		{
			redirect('no_access/sales/reports_sales');
		}
		else
		{
			$data['table_headers'] = get_sales_manage_table_headers();

			$data['filters'] = array(
				// Payment type filters
				'only_cash' => $this->lang->line('sales_cash_filter'),
				'only_due' => $this->lang->line('sales_due_filter'),
				'only_check' => $this->lang->line('sales_check_filter'),
				'only_creditcard' => $this->lang->line('sales_credit_filter'),
				'only_invoices' => $this->lang->line('sales_invoice_filter'),
				
				// Sales type filters
				'only_sales_invoices' => $this->lang->line('sales_invoice'),
				'only_orders' => $this->lang->line('sales_order'),
				'only_quotes' => $this->lang->line('sales_quote'),
				'only_work_orders' => $this->lang->line('sales_work_order'),
				'only_returns' => $this->lang->line('sales_return'),
				'only_receipts' => $this->lang->line('sales_receipt')
			);

			$this->load->view('sales/manage', $data);
		}
	}

	public function get_row($row_id)
	{
		$sale_info = $this->Sale->get_info($row_id)->row();
		$data_row = $this->xss_clean(get_sale_data_row($sale_info));

		echo json_encode($data_row);
	}

	public function search()
	{
		$search = $this->input->get('search');
		$limit = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort = $this->input->get('sort');
		$order = $this->input->get('order');

		$filters = array('sale_type' => 'all',
						 'location_id' => 'all',
						 'start_date' => $this->input->get('start_date'),
						 'end_date' => $this->input->get('end_date'),
						 'only_cash' => FALSE,
						 'only_due' => FALSE,
						 'only_check' => FALSE,
						 'only_creditcard' => FALSE,
						 'only_invoices' => $this->config->item('invoice_enable') && $this->input->get('only_invoices'),
						 'is_valid_receipt' => $this->Sale->is_valid_receipt($search),
						 'only_sales_invoices' => FALSE,
						 'only_orders' => FALSE,
						 'only_quotes' => FALSE,
						 'only_work_orders' => FALSE,
						 'only_returns' => FALSE,
						 'only_receipts' => FALSE);

		// check if any filter is set in the multiselect dropdown
		$input_filters = $this->input->get('filters');
		if (!is_array($input_filters)) {
			$input_filters = $input_filters ? array($input_filters) : array();
		}
		$filledup = array_fill_keys($input_filters, TRUE);
		$filters = array_merge($filters, $filledup);

		$sales = $this->Sale->search($search, $filters, $limit, $offset, $sort, $order);
		$total_rows = $this->Sale->get_found_rows($search, $filters);
		$payments = $this->Sale->get_payments_summary($search, $filters);
		$payment_summary = $this->xss_clean(get_sales_manage_payments_summary($payments));

		$data_rows = array();
		foreach($sales->result() as $sale)
		{
			$data_rows[] = $this->xss_clean(get_sale_data_row($sale));
		}

		if($total_rows > 0)
		{
			$data_rows[] = $this->xss_clean(get_sale_data_last_row($sales));
		}

		echo json_encode(array('total' => $total_rows, 'rows' => $data_rows, 'payment_summary' => $payment_summary));
	}

	public function item_search()
	{
		$suggestions = array();
		$receipt = $search = $this->input->get('term') != '' ? $this->input->get('term') : NULL;
		
		$item_id_or_number = $this->input->get('item_id');
		$location_id = $this->input->get('location_id');
		
		if($this->sale_lib->get_mode() == 'return' && $this->Sale->is_valid_receipt($receipt))
		{
			// if a valid receipt or invoice was found the search term will be replaced with a receipt number (POS #)
			$suggestions[] = $receipt;
		}
		$suggestions = array_merge($suggestions, $this->Item->get_search_suggestions($search, array('search_custom' => FALSE, 'is_deleted' => FALSE), TRUE));
		$suggestions = array_merge($suggestions, $this->Item_kit->get_search_suggestions($search));

		$suggestions = $this->xss_clean($suggestions);

		echo json_encode($suggestions);
	}

	public function item_kit_search()
	{
		$suggestions = $this->Item_kit->get_search_suggestions($this->input->get('term'),
			array('search_custom' => FALSE, 'is_deleted' => FALSE), TRUE);
		$suggestions = array_merge($suggestions, $this->Item_kit->get_search_suggestions($this->input->get('term'),
			array('search_custom' => TRUE, 'is_deleted' => FALSE), TRUE));

		echo json_encode($suggestions);
	}
	
	public function get_sale_type()
	{
		$sale_id = $this->input->get('sale_id');
		
		if(!empty($sale_id))
		{
			$sale_info = $this->Sale->get_info($sale_id)->row();
			
			echo json_encode(array(
				'sale_type' => $sale_info->sale_type,
				'sale_status' => $sale_info->sale_status
			));
		}
		else
		{
			echo json_encode(array('error' => 'Sale ID required'));
		}
	}

	/**
	 * Get detailed information about an item by ID or item number
	 * Used by PWA to fetch basic item details (without location filtering)
	 */
	public function get_item_details()
	{
		$item_id_or_number = $this->input->get('item_id');
		
		if (empty($item_id_or_number))
		{
			echo json_encode(array('error' => 'Item ID is required'));
			return;
		}

		// Get the item ID first
		$item_id = $item_id_or_number;
		if (!is_numeric($item_id_or_number) || (string)(int)$item_id_or_number !== (string)$item_id_or_number)
		{
			// It's not a numeric ID, so try to get the ID from the item number
			$this->db->select('item_id');
			$this->db->from('items');
			$this->db->where('item_number', $item_id_or_number);
			$query = $this->db->get();
			
			if ($query->num_rows() > 0)
			{
				$item_id = $query->row()->item_id;
			}
		}

		// Get basic item details without location filtering
		$this->db->select('items.*');
		$this->db->from('items');
		$this->db->where('items.item_id', $item_id);
		
		$query = $this->db->get();

		if ($query->num_rows() == 0)
		{
			echo json_encode(array('error' => 'Item not found'));
			return;
		}

		$item_info = $query->row();

		// Get distinct item attributes
		$this->db->select('DISTINCT(attribute_links.definition_id) as definition_id, attribute_links.attribute_id, attribute_values.attribute_value', FALSE);
		$this->db->from('attribute_links as attribute_links');
		$this->db->join('attribute_values as attribute_values', 'attribute_values.attribute_id = attribute_links.attribute_id');
		$this->db->where('attribute_links.item_id', $item_id);
		$attributes_query = $this->db->get();
		
		$attributes = array();
		if ($attributes_query->num_rows() > 0) {
			$seen_attributes = array();
			foreach ($attributes_query->result() as $row) {
				// Only add if we haven't seen this definition_id before
				if (!in_array($row->definition_id, $seen_attributes)) {
					$attributes[] = array(
						'attribute_id' => $row->attribute_id,
						'attribute_value' => $row->attribute_value,
						'definition_id' => $row->definition_id
					);
					$seen_attributes[] = $row->definition_id;
				}
			}
		}

		// Get any attribute values if needed
		$attribute_values = array();
		$attribute_dvalues = array();
		$attribute_dtvalues = array();
		
		if (isset($item_info->attribute_values))
		{
			$attribute_values = !empty($item_info->attribute_values) ? explode('|', $item_info->attribute_values) : array();
		}
		
		if (isset($item_info->attribute_dvalues))
		{
			$attribute_dvalues = !empty($item_info->attribute_dvalues) ? explode('|', $item_info->attribute_dvalues) : array();
		}
		
		if (isset($item_info->attribute_dtvalues))
		{
			$attribute_dtvalues = !empty($item_info->attribute_dtvalues) ? explode('|', $item_info->attribute_dtvalues) : array();
		}

		// Prepare the response with all item fields
		$response = array(
			'success' => true,
			'item' => array(
				'item_id' => $item_info->item_id,
				'item_number' => $item_info->item_number,
				'name' => $item_info->name,
				'description' => $item_info->description,
				'category' => $item_info->category,
				'supplier_id' => $item_info->supplier_id,
				'item_type' => $item_info->item_type,
				'tax_category_id' => $item_info->tax_category_id,
				'stock_type' => $item_info->stock_type,
				'unit_price' => $item_info->unit_price,
				'cost_price' => $item_info->cost_price,
				'reorder_level' => $item_info->reorder_level,
				'receiving_quantity' => $item_info->receiving_quantity,
				'quantity' => 0, // Quantity will be fetched separately
				'pic_filename' => $item_info->pic_filename,
				'allow_alt_description' => (bool)$item_info->allow_alt_description,
				'is_serialized' => (bool)$item_info->is_serialized,
				'deleted' => (bool)$item_info->deleted,
				'attribute_values' => $attribute_values,
				'attribute_dvalues' => $attribute_dvalues,
				'attribute_dtvalues' => $attribute_dtvalues,
				'attributes' => $attributes
			)
		);

		echo json_encode($response);
	}

	/**
	 * Get quantity for an item in a specific location
	 */
	public function get_item_quantity()
	{
		$item_id = $this->input->get('item_id');
		$location_id = $this->input->get('location_id');
		
		if (empty($item_id) || empty($location_id))
		{
			echo json_encode(array('error' => 'Item ID and Location ID are required'));
			return;
		}

		$this->db->select('quantity');
		$this->db->from('item_quantities');
		$this->db->where('item_id', $item_id);
		$this->db->where('location_id', $location_id);
		
		$query = $this->db->get();

		if ($query->num_rows() == 0)
		{
			echo json_encode(array('quantity' => 0));
			return;
		}

		echo json_encode(array('quantity' => $query->row()->quantity));
	}

	public function suggest_search()
	{
		$search = $this->input->post('term') != '' ? $this->input->post('term') : NULL;

		$suggestions = $this->xss_clean($this->Sale->get_search_suggestions($search));

		echo json_encode($suggestions);
	}

	public function select_customer()
	{
		$customer_id = $this->input->post('customer');
		if($this->Customer->exists($customer_id))
		{
			$this->sale_lib->set_customer($customer_id);
			$discount = $this->Customer->get_info($customer_id)->discount;
			$discount_type = $this->Customer->get_info($customer_id)->discount_type;

			// apply customer default discount to items that have 0 discount
			if($discount != '')
			{
				$this->sale_lib->apply_customer_discount($discount, $discount_type);
			}
		}

		$this->_reload();
	}

	public function change_mode()
	{
		$mode = $this->input->post('mode');
		$this->sale_lib->set_mode($mode);

		if($mode == 'sale')
		{
			$this->sale_lib->set_sale_type(SALE_TYPE_POS);
		}
		else if($mode == 'sale_quote')
		{
			$this->sale_lib->set_sale_type(SALE_TYPE_QUOTE);
		}
		else if($mode == 'sale_order')
		{
			$this->sale_lib->set_sale_type(SALE_TYPE_ORDER);
		}
		else if($mode == 'sale_work_order')
		{
			$this->sale_lib->set_sale_type(SALE_TYPE_WORK_ORDER);
		}
		else if($mode == 'sale_invoice')
		{
			$this->sale_lib->set_sale_type(SALE_TYPE_INVOICE);
		}
		else
		{
			$this->sale_lib->set_sale_type(SALE_TYPE_RETURN);
		}

		// Don't redirect to resources view when changing mode
		// Simply update the resource if needed
		if($this->config->item('resource_enable') == TRUE)
		{
			$occupied_resource = $this->input->post('resource_id');
			$released_resource = $this->sale_lib->get_resource();
			
			// Load Resource model if not already loaded
			$this->load->model('Resource');
			$occupied = $this->Resource->is_occupied($released_resource);

			if($occupied && ($occupied_resource != $released_resource))
			{
				// Use Resource model's swap method
				$this->Resource->swap_resources($released_resource, $occupied_resource);
			}

			$this->sale_lib->set_resource($occupied_resource);
		}

		$stock_location = $this->input->post('stock_location');
		if(!$stock_location || $stock_location == $this->sale_lib->get_sale_location())
		{
			// No change needed
		}
		elseif($this->Stock_location->is_allowed_location($stock_location, 'sales'))
		{
			$this->sale_lib->set_sale_location($stock_location);
		}

		$this->sale_lib->empty_payments();

		// Always reload sales view after mode change, never redirect to resources
		$this->_reload();
	}

	public function change_register_mode($sale_type)
	{
		log_message('debug', 'CHANGE_REGISTER_MODE - Setting mode for sale_type: ' . $sale_type);
		
		if($sale_type == SALE_TYPE_POS)
		{
			$this->sale_lib->set_mode('sale');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to sale for SALE_TYPE_POS');
		}
		elseif($sale_type == SALE_TYPE_QUOTE)
		{
			$this->sale_lib->set_mode('sale_quote');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to sale_quote for SALE_TYPE_QUOTE');
		}
		elseif($sale_type == SALE_TYPE_WORK_ORDER)
		{
			$this->sale_lib->set_mode('sale_work_order');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to sale_work_order for SALE_TYPE_WORK_ORDER');
		}
		elseif($sale_type == SALE_TYPE_INVOICE)
		{
			$this->sale_lib->set_mode('sale_invoice');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to sale_invoice for SALE_TYPE_INVOICE');
		}
		elseif($sale_type == SALE_TYPE_ORDER)
		{
			$this->sale_lib->set_mode('sale_order');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to sale_order for SALE_TYPE_ORDER');
		}
		elseif($sale_type == SALE_TYPE_RETURN)
		{
			$this->sale_lib->set_mode('return');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to return for SALE_TYPE_RETURN');
		}
		else
		{
			$this->sale_lib->set_mode('sale');
			log_message('debug', 'CHANGE_REGISTER_MODE - Set mode to sale as default');
		}
	}

	public function set_comment()
	{
		$this->sale_lib->set_comment($this->input->post('comment'));
	}

	public function set_invoice_number()
	{
		$this->sale_lib->set_invoice_number($this->input->post('sales_invoice_number'));
	}

	public function set_payment_type()
	{
		$this->sale_lib->set_payment_type($this->input->post('selected_payment_type'));
		$this->_reload();
	}

	public function set_print_after_sale()
	{
		$this->sale_lib->set_print_after_sale($this->input->post('sales_print_after_sale'));
	}

	public function set_price_work_orders()
	{
		$this->sale_lib->set_price_work_orders($this->input->post('price_work_orders'));
	}

	public function set_email_receipt()
	{
		$this->sale_lib->set_email_receipt($this->input->post('email_receipt'));
	}

	// Multiple Payments
	public function add_payment()
	{
		$data = array();

		$payment_type = $this->input->post('payment_type');
		if($payment_type !== $this->lang->line('sales_giftcard'))
		{
			$amount_tendered = $this->input->post('amount_tendered');
			$amount_tendered = str_replace(',', '', $amount_tendered);
			$_POST['amount_tendered'] = $amount_tendered;

			$this->form_validation->set_rules('amount_tendered', 'lang:sales_amount_tendered', 'trim|required|callback_numeric');
		}
		else
		{
			$this->form_validation->set_rules('amount_tendered', 'lang:sales_amount_tendered', 'trim|required');
		}

		if($this->form_validation->run() == FALSE)
		{
			if($payment_type === $this->lang->line('sales_giftcard'))
			{
				$data['error'] = $this->lang->line('sales_must_enter_numeric_giftcard');
			}
			else
			{
				$data['error'] = $this->lang->line('sales_must_enter_numeric');
			}
		}
		else
		{
			if($payment_type === $this->lang->line('sales_giftcard'))
			{
				// in case of giftcard payment the register input amount_tendered becomes the giftcard number
				$giftcard_num = $this->input->post('amount_tendered');

				$payments = $this->sale_lib->get_payments();
				$payment_type = $payment_type . ':' . $giftcard_num;
				$current_payments_with_giftcard = isset($payments[$payment_type]) ? $payments[$payment_type]['payment_amount'] : 0;
				$cur_giftcard_value = $this->Giftcard->get_giftcard_value($giftcard_num);
				$cur_giftcard_customer = $this->Giftcard->get_giftcard_customer($giftcard_num);
				$customer_id = $this->sale_lib->get_customer();
				if(isset($cur_giftcard_customer) && $cur_giftcard_customer != $customer_id)
				{
					$data['error'] = $this->lang->line('giftcards_cannot_use', $giftcard_num);
				}
				elseif(($cur_giftcard_value - $current_payments_with_giftcard) <= 0 && $this->sale_lib->get_mode() == 'sale')
				{
					$data['error'] = $this->lang->line('giftcards_remaining_balance', $giftcard_num, to_currency($cur_giftcard_value));
				}
				else
				{
					$new_giftcard_value = $this->Giftcard->get_giftcard_value($giftcard_num) - $this->sale_lib->get_amount_due();
					$new_giftcard_value = $new_giftcard_value >= 0 ? $new_giftcard_value : 0;
					$this->sale_lib->set_giftcard_remainder($new_giftcard_value);
					$new_giftcard_value = str_replace('$', '\$', to_currency($new_giftcard_value));
					$data['warning'] = $this->lang->line('giftcards_remaining_balance', $giftcard_num, $new_giftcard_value);
					$amount_tendered = min($this->sale_lib->get_amount_due(), $this->Giftcard->get_giftcard_value($giftcard_num));

					$this->sale_lib->add_payment($payment_type, $amount_tendered);
				}
			}
			elseif($payment_type === $this->lang->line('sales_rewards'))
			{
				$customer_id = $this->sale_lib->get_customer();
				$package_id = $this->Customer->get_info($customer_id)->package_id;
				if(!empty($package_id))
				{
					$package_name = $this->Customer_rewards->get_name($package_id);
					$points = $this->Customer->get_info($customer_id)->points;
					$points = ($points == NULL ? 0 : $points);

					$payments = $this->sale_lib->get_payments();
					$payment_type = $payment_type;
					$current_payments_with_rewards = isset($payments[$payment_type]) ? $payments[$payment_type]['payment_amount'] : 0;
					$cur_rewards_value = $points;

					if(($cur_rewards_value - $current_payments_with_rewards) <= 0)
					{
						$data['error'] = $this->lang->line('rewards_remaining_balance') . to_currency($cur_rewards_value);
					}
					else
					{
						$new_reward_value = $points - $this->sale_lib->get_amount_due();
						$new_reward_value = $new_reward_value >= 0 ? $new_reward_value : 0;
						$this->sale_lib->set_rewards_remainder($new_reward_value);
						$new_reward_value = str_replace('$', '\$', to_currency($new_reward_value));
						$data['warning'] = $this->lang->line('rewards_remaining_balance'). $new_reward_value;
						$amount_tendered = min($this->sale_lib->get_amount_due(), $points);

						$this->sale_lib->add_payment($payment_type, $amount_tendered);
					}
				}
			}
			elseif($payment_type === $this->lang->line('sales_cash'))
			{
				$amount_due = $this->sale_lib->get_total();
				$sales_total = $this->sale_lib->get_total(FALSE);

				$amount_tendered = $this->input->post('amount_tendered');
				$this->sale_lib->add_payment($payment_type, $amount_tendered);
				$cash_adjustment_amount = $amount_due - $sales_total;
				if($cash_adjustment_amount <> 0)
				{
					$this->session->set_userdata('cash_mode', CASH_MODE_TRUE);
					$this->sale_lib->add_payment($this->lang->line('sales_cash_adjustment'), $cash_adjustment_amount, CASH_ADJUSTMENT_TRUE);
				}
			}
			else
			{
				$amount_tendered = $this->input->post('amount_tendered');
				$this->sale_lib->add_payment($payment_type, $amount_tendered);
			}
		}

		$this->_reload($data);
	}

	// Multiple Payments
	public function delete_payment($payment_id)
	{
		$this->sale_lib->delete_payment($payment_id);

		$this->_reload();
	}

	public function add()
	{
		$data = array();

		$discount = $this->config->item('default_sales_discount');
		$discount_type = $this->config->item('default_sales_discount_type');

		// check if any discount is assigned to the selected customer
		$customer_id = $this->sale_lib->get_customer();
		if($customer_id != -1)
		{
			// load the customer discount if any
			$customer_discount = $this->Customer->get_info($customer_id)->discount;
			$customer_discount_type = $this->Customer->get_info($customer_id)->discount_type;
			if($customer_discount != '')
			{
				$discount = $customer_discount;
				$discount_type = $customer_discount_type;
			}
		}

		$item_id_or_number_or_item_kit_or_receipt = $this->input->post('item');
		
		// Initialize variables
		$price = NULL;
		$quantity = 1;
		
		// Get the quantity directly from POST data
		$raw_quantity = $this->input->post('quantity');

		// If quantity is explicitly provided in the request, use it directly
		if($raw_quantity !== NULL && $raw_quantity !== '') {
			// Force numeric conversion and ensure it's at least 1
			$quantity = max(1, intval($raw_quantity));
			
			// Log the quantity we're using
			log_message('debug', 'Using explicit quantity: ' . $quantity . ' (raw: ' . $raw_quantity . ')');
			
			// Still use barcode parser for price and item details only
			$dummy_quantity = 0;
			$this->token_lib->parse_barcode($dummy_quantity, $price, $item_id_or_number_or_item_kit_or_receipt);
		} else {
			// Use the barcode parser to extract both quantity and price if not explicitly provided
			$this->token_lib->parse_barcode($quantity, $price, $item_id_or_number_or_item_kit_or_receipt);
		}
		
		$mode = $this->sale_lib->get_mode();
		$quantity = ($mode == 'return') ? -$quantity : $quantity;
		$item_location = $this->sale_lib->get_sale_location();

		if($mode == 'return' && $this->Sale->is_valid_receipt($item_id_or_number_or_item_kit_or_receipt))
		{
			$this->sale_lib->return_entire_sale($item_id_or_number_or_item_kit_or_receipt);
		}
		elseif($this->Item_kit->is_valid_item_kit($item_id_or_number_or_item_kit_or_receipt))
		{
			// Add kit item to order if one is assigned
			$pieces = explode(' ', $item_id_or_number_or_item_kit_or_receipt);

			$item_kit_id = (count($pieces) > 1) ? $pieces[1] : $item_id_or_number_or_item_kit_or_receipt;
			$item_kit_info = $this->Item_kit->get_info($item_kit_id);
			$kit_item_id = $item_kit_info->kit_item_id;
			$kit_price_option = $item_kit_info->price_option;
			$kit_print_option = $item_kit_info->print_option; // 0-all, 1-priced, 2-kit-only

			if($discount_type == $item_kit_info->kit_discount_type)
			{
				if($item_kit_info->kit_discount > $discount)
				{
					$discount = $item_kit_info->kit_discount;
				}
			}
			else
			{
				$discount = $item_kit_info->kit_discount;
				$discount_type = $item_kit_info->kit_discount_type;
			}

			$print_option = PRINT_ALL; // Always include in list of items on invoice

			if(!empty($kit_item_id))
			{
				// Fix parameter order for kit items (item_id, item_location, quantity)
				if(!$this->sale_lib->add_item($kit_item_id, $item_location, $quantity, $discount, $discount_type, PRICE_MODE_KIT, $kit_price_option, $kit_print_option, $price))
				{
					$data['error'] = $this->lang->line('sales_unable_to_add_item');
				}
				else
				{
					$data['warning'] = $this->sale_lib->out_of_stock($item_kit_id, $item_location);
				}
			}

			// Add item kit items to order
			$stock_warning = NULL;
			if(!$this->sale_lib->add_item_kit($item_id_or_number_or_item_kit_or_receipt, $item_location, $discount, $discount_type, $kit_price_option, $kit_print_option, $stock_warning))
			{
				$data['error'] = $this->lang->line('sales_unable_to_add_item');
			}
			elseif($stock_warning != NULL)
			{
				$data['warning'] = $stock_warning;
			}
		}
		else
		{
						// Fix parameter order to match library definition (item_id, item_location, quantity)
			if(!$this->sale_lib->add_item($item_id_or_number_or_item_kit_or_receipt, $item_location, $quantity, $discount, $discount_type, PRICE_MODE_STANDARD, NULL, NULL, $price))
			{
				$data['error'] = $this->lang->line('sales_unable_to_add_item');
			}
			else
			{
				$data['warning'] = $this->sale_lib->out_of_stock($item_id_or_number_or_item_kit_or_receipt, $item_location);
			}
		}

		$this->_reload($data);
	}

	public function edit_item($item_id)
	{
		$data = array();

		$this->form_validation->set_rules('price', 'lang:sales_price', 'required|callback_numeric');
		$this->form_validation->set_rules('quantity', 'lang:sales_quantity', 'required|callback_numeric');
		$this->form_validation->set_rules('discount', 'lang:sales_discount', 'required|callback_numeric');

		$description = $this->input->post('description');
		$serialnumber = $this->input->post('serialnumber');
		$price = parse_decimals($this->input->post('price'));
		$quantity = parse_quantity($this->input->post('quantity'));
		$discount_type = $this->input->post('discount_type');
		$discount = $discount_type ? parse_quantity($this->input->post('discount')) : parse_decimals($this->input->post('discount'));

		$item_location = $this->input->post('location');
		$discounted_total = $this->input->post('discounted_total') != '' ? $this->input->post('discounted_total') : NULL;

		if($this->form_validation->run() != FALSE)
		{
			$this->sale_lib->edit_item($item_id, $description, $serialnumber, $quantity, $discount, $discount_type, $price, $discounted_total);
			$this->sale_lib->empty_payments();
		}
		else
		{
			$data['error'] = $this->lang->line('sales_error_editing_item');
		}

		$data['warning'] = $this->sale_lib->out_of_stock($this->sale_lib->get_item_id($item_id), $item_location);

		$this->_reload($data);
	}

	public function delete_item($item_number = NULL)
	{
		// Check if item_number was passed in URL or via POST
		if ($item_number === NULL) {
			$item_number = $this->input->post('item_id');
		}
		
		if ($item_number !== NULL) {
			$this->sale_lib->delete_item($item_number);
			$this->sale_lib->empty_payments();
		}

		$this->_reload();
	}

	public function remove_customer()
	{
		$this->sale_lib->clear_giftcard_remainder();
		$this->sale_lib->clear_rewards_remainder();
		$this->sale_lib->delete_payment($this->lang->line('sales_rewards'));
		$this->sale_lib->clear_invoice_number();
		$this->sale_lib->clear_quote_number();
		$this->sale_lib->remove_customer();

		$this->_reload();
	}

	public function complete()
	{
		$sale_id = $this->session->userdata('sale_id');
		$cart = $this->sale_lib->get_cart();
		$data = array();
		
		// Check if customer is required for order mode
		if($this->sale_lib->is_order_mode() && empty($this->sale_lib->get_customer()))
		{
			$data['error'] = $this->lang->line('sales_customer_required');
			$this->_reload($data);
			return;
		}
		
		$data['resource_id'] = $this->sale_lib->get_resource();
		$data['cart'] = $cart;
		$data['receipt_title'] = $this->lang->line('sales_receipt');
		$data['transaction_time'] = date($this->config->item('dateformat') . ' ' . $this->config->item('timeformat'));
		$data['transaction_date'] = date($this->config->item('dateformat'));
		$data['show_stock_locations'] = $this->Stock_location->show_locations('sales');
		$data['comments'] = $this->sale_lib->get_comment();
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
		$employee_info = $this->Employee->get_info($employee_id);
		$data['employee'] = $employee_info->first_name . ' ' . $employee_info->last_name[0];
		$data['company_info'] = implode("\n", array(
			$this->config->item('company'),
			$this->config->item('company_address'),
			$this->config->item('company_phone'),
			$this->config->item('company_email')));
		$data['invoice_number_enabled'] = $this->sale_lib->is_invoice_mode();
		$data['cur_giftcard_value'] = $this->sale_lib->get_giftcard_remainder();
		$data['cur_rewards_value'] = $this->sale_lib->get_rewards_remainder();
		$data['print_after_sale'] = $this->sale_lib->is_print_after_sale();
		$data['price_work_orders'] = $this->sale_lib->is_price_work_orders();
		$data['email_receipt'] = $this->sale_lib->is_email_receipt();
		$customer_id = $this->sale_lib->get_customer();
		$invoice_number = $this->sale_lib->get_invoice_number();
		$data["invoice_number"] = $invoice_number;
		$work_order_number = $this->sale_lib->get_work_order_number();
		$data["work_order_number"] = $work_order_number;
		$quote_number = $this->sale_lib->get_quote_number();
		$data["quote_number"] = $quote_number;
		$customer_info = $this->_load_customer_data($customer_id, $data);
		if($customer_info != NULL)
		{
			$data["customer_comments"] = $customer_info->comments;
			$data['tax_id'] = $customer_info->tax_id;
		}
		$tax_details = $this->tax_lib->get_taxes($data['cart']);
		$data['taxes'] = $tax_details[0];
		$data['discount'] = $this->sale_lib->get_discount();
		$data['payments'] = $this->sale_lib->get_payments();

		// Returns 'subtotal', 'total', 'cash_total', 'payment_total', 'amount_due', 'cash_amount_due', 'payments_cover_total'
		$totals = $this->sale_lib->get_totals($tax_details[0]);
		$data['subtotal'] = $totals['subtotal'];
		$data['total'] = $totals['total'];
		$data['payments_total'] = $totals['payment_total'];
		$data['payments_cover_total'] = $totals['payments_cover_total'];
		$data['cash_rounding'] = $this->session->userdata('cash_rounding');
		$data['cash_mode'] = $this->session->userdata('cash_mode');
		$data['prediscount_subtotal'] = $totals['prediscount_subtotal'];
		$data['cash_total'] = $totals['cash_total'];
		$data['non_cash_total'] = $totals['total'];
		$data['cash_amount_due'] = $totals['cash_amount_due'];
		$data['non_cash_amount_due'] = $totals['amount_due'];

		if($data['cash_mode'])
		{
			$data['amount_due'] = $totals['cash_amount_due'];
		}
		else
		{
			$data['amount_due'] = $totals['amount_due'];
		}

		$data['amount_change'] = $data['amount_due'] * -1;

		if($data['amount_change'] > 0)
		{
			// Save cash refund to the cash payment transaction if found, if not then add as new Cash transaction

			if(array_key_exists($this->lang->line('sales_cash'), $data['payments']))
			{
				$data['payments'][$this->lang->line('sales_cash')]['cash_refund'] = $data['amount_change'];
			}
			else
			{
				$payment = array($this->lang->line('sales_cash') => array('payment_type' => $this->lang->line('sales_cash'), 'payment_amount' => 0, 'cash_refund' => $data['amount_change']));
				$data['payments'] += $payment;
			}
		}

		$data['print_price_info'] = TRUE;

		if($this->sale_lib->is_invoice_mode())
		{
			$invoice_format = $this->config->item('sales_invoice_format');
			// generate final invoice numbr (if using the invoice in sales by receipt mode then the invoice number can be manually entered or altered in some way
			if(!empty($invoice_format) && $invoice_number == NULL)
			{
				// The user can retain the default encoded format or can manually override it.  It still passes through the rendering step.
				$invoice_number = $this->token_lib->render($invoice_format);
			}


			if($sale_id == -1 && $this->Sale->check_invoice_number_exists($invoice_number))
			{
				$data['error'] = $this->lang->line('sales_invoice_number_duplicate', $invoice_number);
				$this->_reload($data);
			}
			else
			{
				$data['invoice_number'] = $invoice_number;
				$data['sale_status'] = COMPLETED;
				$sale_type = SALE_TYPE_INVOICE;

				// The PHP file name is the same as the invoice_type key
				$invoice_view = $this->config->item('invoice_type');

				// Save the data to the sales table
				$sale_data = array(
					'sale_type' => $sale_type,
					'discount_amount' => 0,
					'discount_type' => 0
				);
				if(isset($data['resource_id'])) {
					$sale_data['resource'] = $data['resource_id'];
				}
				$data['sale_id_num'] = $this->Sale->save($sale_id, $sale_data, $data['payments'], $employee_id, $customer_id, $data['comments'], $data['cart'], $tax_details, array(), array(), $invoice_number, $work_order_number, $quote_number, $data['sale_status']);
				$data['sale_id'] = 'POS ' . $data['sale_id_num'];

				// Resort and filter cart lines for printing
				$data['cart'] = $this->sale_lib->sort_and_filter_cart($data['cart']);

				// Add HSN configuration setting before loading the view
				$data['include_hsn'] = ($this->config->item('include_hsn') == '1');
				$data = $this->xss_clean($data);

				if($data['sale_id_num'] == -1)
				{
					$data['error_message'] = $this->lang->line('sales_transaction_failed');
				}
				else
				{
					$data['barcode'] = $this->barcode_lib->generate_receipt_barcode($data['sale_id']);
					$this->load->view('sales/'.$invoice_view, $data);
					$this->sale_lib->clear_all();
				}
			}
		}
		elseif($this->sale_lib->is_work_order_mode())
		{

			if(!($data['price_work_orders'] == 1))
			{
				$data['print_price_info'] = FALSE;
			}

			$data['sales_work_order'] = $this->lang->line('sales_work_order');
			$data['work_order_number_label'] = $this->lang->line('sales_work_order_number');

			if($work_order_number == NULL)
			{
				// generate work order number
				$work_order_format = $this->config->item('work_order_format');
				$work_order_number = $this->token_lib->render($work_order_format);
			}

			if($sale_id == -1 && $this->Sale->check_work_order_number_exists($work_order_number))
			{
				$data['error'] = $this->lang->line('sales_work_order_number_duplicate');
				$this->_reload($data);
			}
			else
			{
				$data['work_order_number'] = $work_order_number;
				$data['sale_status'] = SUSPENDED;
				$sale_type = SALE_TYPE_WORK_ORDER;

				$sale_data = array(
					'sale_type' => $sale_type,
					'discount_amount' => 0,
					'discount_type' => 0
				);
				if(isset($data['resource_id'])) {
					$sale_data['resource'] = $data['resource_id'];
				}
				$data['sale_id_num'] = $this->Sale->save($sale_id, $sale_data, $data['payments'], $employee_id, $customer_id, $data['comments'], $data['cart'], $tax_details, array(), array(), $invoice_number, $work_order_number, $quote_number, $data['sale_status']);
				$this->sale_lib->set_suspended_id($data['sale_id_num']);

				$data['cart'] = $this->sale_lib->sort_and_filter_cart($data['cart']);

				$data = $this->xss_clean($data);

				$data['barcode'] = NULL;

				$this->load->view('sales/work_order', $data);
				$this->sale_lib->clear_mode();
				$this->sale_lib->clear_all();
			}
		}
		elseif($this->sale_lib->is_quote_mode())
		{
			$data['sales_quote'] = $this->lang->line('sales_quote');
			$data['quote_number_label'] = $this->lang->line('sales_quote_number');

			if($quote_number == NULL)
			{
				// generate quote number
				$quote_format = $this->config->item('sales_quote_format');
				$quote_number = $this->token_lib->render($quote_format);
			}

			if($sale_id == -1 && $this->Sale->check_quote_number_exists($quote_number))
			{
				$data['error'] = $this->lang->line('sales_quote_number_duplicate');
				$this->_reload($data);
			}
			else
			{
				$data['quote_number'] = $quote_number;
				$data['sale_status'] = SUSPENDED;
				$sale_type = SALE_TYPE_QUOTE;

				$sale_data = array(
					'sale_type' => $sale_type,
					'discount_amount' => 0,
					'discount_type' => 0
				);
				if(isset($data['resource_id'])) {
					$sale_data['resource'] = $data['resource_id'];
				}
				$data['sale_id_num'] = $this->Sale->save($sale_id, $sale_data, $data['payments'], $employee_id, $customer_id, $data['comments'], $data['cart'], $tax_details, array(), array(), $invoice_number, $work_order_number, $quote_number, $data['sale_status']);
				$this->sale_lib->set_suspended_id($data['sale_id_num']);

				$data['cart'] = $this->sale_lib->sort_and_filter_cart($data['cart']);

				$data = $this->xss_clean($data);

				$data['barcode'] = NULL;

				$this->load->view('sales/quote', $data);
				$this->sale_lib->clear_mode();
				$this->sale_lib->clear_all();
			}
		}
		elseif($this->sale_lib->is_order_mode())
		{
			$data['sales_order'] = $this->lang->line('sales_order');
			$data['order_number_label'] = $this->lang->line('sales_order_number');

			$order_number = $this->sale_lib->get_order_number();
			if($order_number == NULL)
			{
				// generate order number using same format as quotes, but with order prefix
				$order_format = $this->config->item('sales_order_format');
				if(empty($order_format)) {
					// If no specific order format is defined, use the quote format but replace Q with O
					$order_format = str_replace('Q', 'O', $this->config->item('sales_quote_format'));
				}
				$order_number = $this->token_lib->render($order_format);
			}

			if($sale_id == -1 && $this->Sale->check_order_number_exists($order_number))
			{
				$data['error'] = $this->lang->line('sales_order_number_duplicate');
				$this->_reload($data);
			}
			else
			{
				$data['order_number'] = $order_number;
				$data['sale_status'] = SUSPENDED;
				$sale_type = SALE_TYPE_ORDER;

				// Create sale_data array with consistent format
				$sale_data = array(
					'sale_type' => $sale_type,
					'discount_amount' => 0,
					'discount_type' => 0,
					'order_number' => $order_number // Include order number in sale_data for proper tracking
				);
				
				// Include resource if it exists
				if(isset($data['resource_id'])) {
					$sale_data['resource'] = $data['resource_id'];
				}
				
				// For orders, explicitly set invoice_number to NULL - we don't want invoices for orders
				$invoice_number = NULL;
				
				// Use the standard parameter pattern for all sale types
				$data['sale_id_num'] = $this->Sale->save($sale_id, $sale_data, $data['payments'], $employee_id, $customer_id, $data['comments'], $data['cart'], $tax_details, array(), array(), $invoice_number, $work_order_number, $order_number, $data['sale_status']);
				$this->sale_lib->set_suspended_id($data['sale_id_num']);

				$data['cart'] = $this->sale_lib->sort_and_filter_cart($data['cart']);

				$data = $this->xss_clean($data);

				$data['barcode'] = NULL;

				$this->load->view('sales/order', $data);
				$this->sale_lib->clear_mode();
				$this->sale_lib->clear_all();
			}
		}
		else
		{
			// Save the data to the sales table
			$data['sale_status'] = COMPLETED;
			if($this->sale_lib->is_return_mode())
			{
				$sale_type = SALE_TYPE_RETURN;
			}
			else
			{
				$sale_type = SALE_TYPE_POS;
			}

			$sale_data = array(
					'sale_type' => $sale_type,
					'discount_amount' => 0,
					'discount_type' => 0
				);
				if(isset($data['resource_id'])) {
					$sale_data['resource'] = $data['resource_id'];
				}
				$data['sale_id_num'] = $this->Sale->save($sale_id, $sale_data, $data['payments'], $employee_id, $customer_id, $data['comments'], $data['cart'], $tax_details, array(), array(), $invoice_number, $work_order_number, $quote_number, $data['sale_status']);

			$data['sale_id'] = 'POS ' . $data['sale_id_num'];

			$data['cart'] = $this->sale_lib->sort_and_filter_cart($data['cart']);
			$data = $this->xss_clean($data);

			if($data['sale_id_num'] == -1)
			{
				$data['error_message'] = $this->lang->line('sales_transaction_failed');
			}
			else
			{
				$data['barcode'] = $this->barcode_lib->generate_receipt_barcode($data['sale_id']);
				$this->load->view('sales/receipt', $data);
				$this->sale_lib->clear_all();
			}
		}
	}

	public function send_pdf($sale_id, $type = 'invoice')
	{
		$sale_data = $this->_load_sale_data($sale_id);

		$result = FALSE;
		$message = $this->lang->line('sales_invoice_no_email');

		if(!empty($sale_data['customer_email']))
		{
			$to = $sale_data['customer_email'];
			$number = $sale_data[$type."_number"];
			$subject = $this->lang->line("sales_" . $type) . ' ' . $number;

			$text = $this->config->item('invoice_email_message');
			$tokens = array(new Token_invoice_sequence($sale_data['invoice_number']),
				new Token_invoice_count('POS ' . $sale_data['sale_id']),
				new Token_customer((object)$sale_data));
			$text = $this->token_lib->render($text, $tokens);
			$sale_data['mimetype'] = get_mime_by_extension('uploads/' . $this->config->item('company_logo'));

			// generate email attachment: invoice in pdf format
			$html = $this->load->view("sales/" . $type . "_email", $sale_data, TRUE);

			// load pdf helper
			$this->load->helper(array('dompdf', 'file'));
			$filename = sys_get_temp_dir() . '/' . $this->lang->line("sales_" . $type) . '-' . str_replace('/', '-', $number) . '.pdf';
			if(file_put_contents($filename, create_pdf($html)) !== FALSE)
			{
				$result = $this->email_lib->sendEmail($to, $subject, $text, $filename);
			}

			$message = $this->lang->line($result ? "sales_" . $type . "_sent" : "sales_" . $type . "_unsent") . ' ' . $to;
		}

		echo json_encode(array('success' => $result, 'message' => $message, 'id' => $sale_id));

		$this->sale_lib->clear_all();

		return $result;
	}

	public function send_receipt($sale_id)
	{
		$sale_data = $this->_load_sale_data($sale_id);

		$result = FALSE;
		$message = $this->lang->line('sales_receipt_no_email');

		if(!empty($sale_data['customer_email']))
		{
			$sale_data['barcode'] = $this->barcode_lib->generate_receipt_barcode($sale_data['sale_id']);

			$to = $sale_data['customer_email'];
			$subject = $this->lang->line('sales_receipt');

			$text = $this->load->view('sales/receipt_email', $sale_data, TRUE);

			$result = $this->email_lib->sendEmail($to, $subject, $text);

			$message = $this->lang->line($result ? 'sales_receipt_sent' : 'sales_receipt_unsent') . ' ' . $to;
		}

		echo json_encode(array('success' => $result, 'message' => $message, 'id' => $sale_id));

		$this->sale_lib->clear_all();

		return $result;
	}

	private function _load_customer_data($customer_id, &$data, $stats = FALSE)
	{
		$customer_info = '';

		if($customer_id != -1)
		{
			$customer_info = $this->Customer->get_info($customer_id);
			$data['customer_id'] = $customer_id;
			if(!empty($customer_info->company_name))
			{
				$data['customer'] = $customer_info->company_name;
			}
			else
			{
				$data['customer'] = $customer_info->first_name . ' ' . $customer_info->last_name;
			}
			$data['first_name'] = $customer_info->first_name;
			$data['last_name'] = $customer_info->last_name;
			$data['customer_email'] = $customer_info->email;
			$data['customer_address'] = $customer_info->address_1;
			if(!empty($customer_info->zip) || !empty($customer_info->city))
			{
				$data['customer_location'] = $customer_info->zip . ' ' . $customer_info->city . "\n" . $customer_info->state;
			}
			else
			{
				$data['customer_location'] = '';
			}
			$data['customer_account_number'] = $customer_info->account_number;
			$data['customer_discount'] = $customer_info->discount;
			$data['customer_discount_type'] = $customer_info->discount_type;
			$package_id = $this->Customer->get_info($customer_id)->package_id;
			if($package_id != NULL)
			{
				$package_name = $this->Customer_rewards->get_name($package_id);
				$points = $this->Customer->get_info($customer_id)->points;
				$data['customer_rewards']['package_id'] = $package_id;
				$data['customer_rewards']['points'] = empty($points) ? 0 : $points;
				$data['customer_rewards']['package_name'] = $package_name;
			}

			if($stats)
			{
				$cust_stats = $this->Customer->get_stats($customer_id);
				$data['customer_total'] = empty($cust_stats) ? 0 : $cust_stats->total;
			}

			$data['customer_info'] = implode("\n", array(
				$data['customer'],
				$data['customer_address'],
				$data['customer_location']
			));

			if($data['customer_account_number'])
			{
				$data['customer_info'] .= "\n" . $this->lang->line('sales_account_number') . ": " . $data['customer_account_number'];
			}
			if($customer_info->tax_id != '')
			{
				$data['customer_info'] .= "\n" . $this->lang->line('sales_tax_id') . ": " . $customer_info->tax_id;
			}
			$data['tax_id'] = $customer_info->tax_id;
		}

		return $customer_info;
	}

	private function _load_sale_data($sale_id)
	{
		$this->sale_lib->clear_all();
		$cash_rounding = $this->sale_lib->reset_cash_rounding();
		$data['cash_rounding'] = $cash_rounding;

		$sale_info = $this->Sale->get_info($sale_id)->row_array();
		$this->sale_lib->copy_entire_sale($sale_id);
		$data = array();
		$data['cart'] = $this->sale_lib->get_cart();
		$data['payments'] = $this->sale_lib->get_payments();
		$data['selected_payment_type'] = $this->sale_lib->get_payment_type();

		$tax_details = $this->tax_lib->get_taxes($data['cart'], $sale_id);
		$data['taxes'] = $this->Sale->get_sales_taxes($sale_id);
		$data['discount'] = $this->sale_lib->get_discount();
		$data['transaction_time'] = to_datetime(strtotime($sale_info['sale_time']));
		$data['transaction_date'] = to_date(strtotime($sale_info['sale_time']));
		$data['show_stock_locations'] = $this->Stock_location->show_locations('sales');

		$data['include_hsn'] = ($this->config->item('include_hsn') == '1');

		// Returns 'subtotal', 'total', 'cash_total', 'payment_total', 'amount_due', 'cash_amount_due', 'payments_cover_total'
		$totals = $this->sale_lib->get_totals($tax_details[0]);
		$this->session->set_userdata('cash_adjustment_amount', $totals['cash_adjustment_amount']);
		$data['subtotal'] = $totals['subtotal'];
		$data['payments_total'] = $totals['payment_total'];
		$data['payments_cover_total'] = $totals['payments_cover_total'];
		$data['cash_mode'] = $this->session->userdata('cash_mode');
		$data['prediscount_subtotal'] = $totals['prediscount_subtotal'];
		$data['cash_total'] = $totals['cash_total'];
		$data['non_cash_total'] = $totals['total'];
		$data['cash_amount_due'] = $totals['cash_amount_due'];
		$data['non_cash_amount_due'] = $totals['amount_due'];

		if($data['cash_mode'] && ($data['selected_payment_type'] === $this->lang->line('sales_cash') || $data['payments_total'] > 0))
		{
			$data['total'] = $totals['cash_total'];
			$data['amount_due'] = $totals['cash_amount_due'];
		}
		else
		{
			$data['total'] = $totals['total'];
			$data['amount_due'] = $totals['amount_due'];
		}

		$data['amount_change'] = $data['amount_due'] * -1;

		$employee_info = $this->Employee->get_info($this->sale_lib->get_employee());
		$data['employee'] = $employee_info->first_name . ' ' . mb_substr($employee_info->last_name, 0, 1);
		$this->_load_customer_data($this->sale_lib->get_customer(), $data);

		$data['sale_id_num'] = $sale_id;
		$data['sale_id'] = 'POS ' . $sale_id;
		$data['comments'] = $sale_info['comment'];
		$data['invoice_number'] = $sale_info['invoice_number'];
		$data['quote_number'] = $sale_info['quote_number'];
		$data['sale_status'] = $sale_info['sale_status'];

		$data['company_info'] = implode("\n", array(
			$this->config->item('address'),
			$this->config->item('phone')
		));
		if($this->config->item('account_number'))
		{
			$data['company_info'] .= "\n" . $this->lang->line('sales_account_number') . ": " . $this->config->item('account_number');
		}
		if($this->config->item('tax_id') != '')
		{
			$data['company_info'] .= "\n" . $this->lang->line('sales_tax_id') . ": " . $this->config->item('tax_id');
		}

		$data['barcode'] = $this->barcode_lib->generate_receipt_barcode($data['sale_id']);
		$data['print_after_sale'] = FALSE;
		$data['price_work_orders'] = FALSE;

		if($this->sale_lib->get_mode() == 'sale_invoice')
		{
			$data['mode_label'] = $this->lang->line('sales_invoice');
			$data['customer_required'] = $this->lang->line('sales_customer_required');
		}
		elseif($this->sale_lib->get_mode() == 'sale_quote')
		{
			$data['mode_label'] = $this->lang->line('sales_quote');
			$data['customer_required'] = $this->lang->line('sales_customer_required');
		}
		elseif($this->sale_lib->get_mode() == 'sale_work_order')
		{
			$data['mode_label'] = $this->lang->line('sales_work_order');
			$data['customer_required'] = $this->lang->line('sales_customer_required');
		}
		elseif($this->sale_lib->get_mode() == 'return')
		{
			$data['mode_label'] = $this->lang->line('sales_return');
			$data['customer_required'] = $this->lang->line('sales_customer_optional');
		}
		else
		{
			// If in order mode, set label to sales_order instead of sales_receipt
			if($this->sale_lib->is_order_mode())
			{
				$data['mode_label'] = $this->lang->line('sales_order');
			}
			else
			{
				$data['mode_label'] = $this->lang->line('sales_receipt');
			}
			$data['customer_required'] = $this->lang->line('sales_customer_optional');
		}

		$invoice_type = $this->config->item('invoice_type');
		$data['invoice_view'] = $invoice_type;

		return $this->xss_clean($data);
	}

	public function _reload($data = array())
	{
		// Log the current mode for debugging purposes
		log_message('debug', 'SALES_RELOAD - Current mode: ' . $this->sale_lib->get_mode());
		
		// Get the cart and debug its contents
		$cart = $this->sale_lib->get_cart();
		log_message('debug', 'SALES_RELOAD - Cart contents: ' . print_r($cart, true));
		$resource_enable = $this->config->item('resource_enable'); // Use resource_enable for resource management
		$sale_id = $this->session->userdata('sale_id');
		$from_tables = $this->input->get('from_tables') !== NULL ? $this->input->get('from_tables') : FALSE;
		$from_resources = $this->input->get('from_resources') !== NULL ? $this->input->get('from_resources') : FALSE;
		
		// Check if we're resuming a suspended sale via URL parameter
		$suspended_sale_id = $this->input->get('sale_id');
		if($suspended_sale_id !== NULL) {
			// Clear any existing sale data
			$this->sale_lib->clear_all();
			
			// Copy the suspended sale to the current sale
			if($suspended_sale_id > 0) {
				$this->load->model('Sale_suspended');
				
				// Get info about the suspended sale
				$query = $this->Sale_suspended->get_sale($suspended_sale_id);
				if($query && $query->num_rows() > 0) {
					$suspended_sale = $query->row();
					
					// Copy the entire sale data
					$this->sale_lib->copy_entire_sale($suspended_sale_id);
					
					// Set appropriate register mode
					if(isset($suspended_sale->sale_type) && $suspended_sale->sale_type == SALE_TYPE_ORDER) {
						$this->sale_lib->set_mode('sale_order');
					} else {
						// Use default sale mode
						$this->change_register_mode($suspended_sale->sale_type ?? SALE_TYPE_POS);
					}
					
					// Show success message
					$this->session->set_flashdata('success', 'Sale resumed successfully.');
				} else {
					$this->session->set_flashdata('error', 'Could not find the suspended sale.');
				}
			}
			
			// Don't redirect to tables view
			$from_tables = TRUE;
		}
		
		// Check if we have a resource selection parameter
		$resource_selected = $this->input->get('resource_selected');
		if($resource_selected !== NULL) {
			// If we have a direct resource selection parameter, set the resource
			$this->load->model('Resource');
			$resource = $this->Resource->get_info($resource_selected);
			
			// Only proceed if resource exists
			if(!empty($resource->resource_id)) {
				// Clear any existing sale first
				$this->sale_lib->clear_all();
				
				// Set the resource
				$this->sale_lib->set_resource($resource_selected);
				
				// Add a success message
				$this->session->set_flashdata('success', 'New sale started for resource: ' . $resource->resource_name);
			} else {
				$this->session->set_flashdata('error', 'The selected resource does not exist');
			}
			
			// Don't redirect to resources view, continue to sales register
			$from_tables = TRUE;
		}
		
		// For backward compatibility - also check for table_selected parameter
		$table_selected = $this->input->get('table_selected');
		if($table_selected !== NULL) {
			// Redirect to resource selection with the same ID (assuming table IDs map to resource IDs)
			redirect(site_url('sales_resources/select_resource/' . $table_selected));
			return;
		} else if($resource_enable == TRUE && ($sale_id == '' || $sale_id == -1) && $this->sale_lib->get_cart() == NULL && !$from_tables && !$from_resources) {
			// Check if we're coming from a register mode change
			$is_mode_change = $this->input->post('mode') !== NULL;
			
			// Only redirect to resources view if not changing register mode
			if (!$is_mode_change) {
				// Redirect to resources view instead of tables view
				redirect(site_url('sales_resources/view_resources'));
				return;
			}
		}
		
		$sale_id = $this->session->userdata('sale_id');
		if($sale_id == '')
		{
			$sale_id = -1;
			$this->session->set_userdata('sale_id', -1);
		}
		$cash_rounding = $this->sale_lib->reset_cash_rounding();

		// cash_rounding indicates only that the site is configured for cash rounding
		$data['cash_rounding'] = $cash_rounding;

		$data['cart'] = $this->sale_lib->get_cart();
		$customer_info = $this->_load_customer_data($this->sale_lib->get_customer(), $data, TRUE);

		$data['modes'] = $this->sale_lib->get_register_mode_options();
		$data['mode'] = $this->sale_lib->get_mode();
		// Use resource data instead of dinner_table
		$data['selected_resource'] = $this->sale_lib->get_resource();
		$data['empty_resources'] = $this->sale_lib->get_empty_tables($data['selected_resource']); // Using get_empty_tables for compatibility
		
		// Add resource-related data
		$data['selected_resource'] = $this->sale_lib->get_resource();
		$data['empty_resources'] = $this->sale_lib->get_empty_resources($data['selected_resource']);
		$data['table_headers'] = $this->xss_clean(get_sales_manage_table_headers());
        $data['stock_location'] = $this->xss_clean($this->sale_lib->get_sale_location());
        $data['stock_locations'] = $this->xss_clean($this->Stock_location->get_allowed_locations());
		$data['tax_exclusive_subtotal'] = $this->sale_lib->get_subtotal(TRUE, TRUE);
		$tax_details = $this->tax_lib->get_taxes($data['cart']);
		$data['taxes'] = $tax_details[0];
		$data['discount'] = $this->sale_lib->get_discount();
		$data['payments'] = $this->sale_lib->get_payments();

		// Returns 'subtotal', 'total', 'cash_total', 'payment_total', 'amount_due', 'cash_amount_due', 'payments_cover_total'
		$totals = $this->sale_lib->get_totals($tax_details[0]);

		$data['item_count'] = $totals['item_count'];
		$data['total_units'] = $totals['total_units'];
		$data['subtotal'] = $totals['subtotal'];
		$data['total'] = $totals['total'];
		$data['payments_total'] = $totals['payment_total'];
		$data['payments_cover_total'] = $totals['payments_cover_total'];

		// cash_mode indicates whether this sale is going to be processed using cash_rounding
		$cash_mode = $this->session->userdata('cash_mode');
		$data['cash_mode'] = $cash_mode;
		$data['prediscount_subtotal'] = $totals['prediscount_subtotal'];
		$data['cash_total'] = $totals['cash_total'];
		$data['non_cash_total'] = $totals['total'];
		$data['cash_amount_due'] = $totals['cash_amount_due'];
		$data['non_cash_amount_due'] = $totals['amount_due'];

		$data['selected_payment_type'] = $this->sale_lib->get_payment_type();

		if($data['cash_mode'] && ($data['selected_payment_type'] == $this->lang->line('sales_cash') || $data['payments_total'] > 0))
		{
			$data['total'] = $totals['cash_total'];
			$data['amount_due'] = $totals['cash_amount_due'];
		}
		else
		{
			$data['total'] = $totals['total'];
			$data['amount_due'] = $totals['amount_due'];
		}

		$data['amount_change'] = $data['amount_due'] * -1;

		$data['comment'] = $this->sale_lib->get_comment();
		$data['email_receipt'] = $this->sale_lib->is_email_receipt();

		if($customer_info && $this->config->item('customer_reward_enable') == TRUE)
		{
			$data['payment_options'] = $this->Sale->get_payment_options(TRUE, TRUE);
		}
		else
		{
			$data['payment_options'] = $this->Sale->get_payment_options();
		}

		$data['items_module_allowed'] = $this->Employee->has_grant('items', $this->Employee->get_logged_in_employee_info()->person_id);
		$data['change_price'] = $this->Employee->has_grant('sales_change_price', $this->Employee->get_logged_in_employee_info()->person_id);

		$temp_invoice_number = $this->sale_lib->get_invoice_number();
		$invoice_format = $this->config->item('sales_invoice_format');

		if ($temp_invoice_number == NULL || $temp_invoice_number == '')
		{
			$temp_invoice_number = $this->token_lib->render($invoice_format, array(), FALSE);
		}

		$data['invoice_number'] = $temp_invoice_number;

		$data['print_after_sale'] = $this->sale_lib->is_print_after_sale();
		$data['price_work_orders'] = $this->sale_lib->is_price_work_orders();

		$data['pos_mode'] = $data['mode'] == 'sale' || $data['mode'] == 'return';
		$data['order_mode'] = $this->sale_lib->is_order_mode();
		$data['customer_required'] = $data['order_mode'] || $this->config->item('customer_required');

		$data['quote_number'] = $this->sale_lib->get_quote_number();
		$data['work_order_number'] = $this->sale_lib->get_work_order_number();

		if($this->sale_lib->get_mode() == 'sale_invoice')
		{
			$data['mode_label'] = $this->lang->line('sales_invoice');
			$data['customer_required'] = $this->lang->line('sales_customer_required');
		}
		elseif($this->sale_lib->get_mode() == 'sale_quote')
		{
			$data['mode_label'] = $this->lang->line('sales_quote');
			$data['customer_required'] = $this->lang->line('sales_customer_required');
		}
		elseif($this->sale_lib->get_mode() == 'sale_work_order')
		{
			$data['mode_label'] = $this->lang->line('sales_work_order');
			$data['customer_required'] = $this->lang->line('sales_customer_required');
		}
		elseif($this->sale_lib->get_mode() == 'return')
		{
			$data['mode_label'] = $this->lang->line('sales_return');
			$data['customer_required'] = $this->lang->line('sales_customer_optional');
		}
		else
		{
			// If in order mode, set label to sales_order instead of sales_receipt
			if($data['order_mode'])
			{
				$data['mode_label'] = $this->lang->line('sales_order');
			}
			else
			{
				$data['mode_label'] = $this->lang->line('sales_receipt');
			}
			$data['customer_required'] = $this->lang->line('sales_customer_optional');
		}

		// Get the sales register UI setting (default to 'standard' if not set)
		$data['sales_register_ui'] = $this->config->item('sales_register_ui') ?: 'standard';

		if ($data['sales_register_ui'] == 'classic')
		{
			$this->load->model('Item');
			$data['categories'] = $this->Item->get_item_categories();
			// Items will be loaded via AJAX by classic-sales.js
		}

		$data = $this->xss_clean($data);

		$data['orders_count'] = $this->Sale->get_orders_count();
		$data['suspended_sales_count'] = $this->Sale->get_suspended_sales_count();
		$this->load->view("sales/register", $data);
	}

	public function fetch_items()
	{
		$this->load->model('Item');
		$per_page = 12; // Items per page (approx. 2 rows)
		$page = $this->input->get('page') ? $this->input->get('page') : 1;
		$category = $this->input->get('category') ? $this->input->get('category') : '';

		$offset = ($page - 1) * $per_page;
		$stock_location_id = $this->sale_lib->get_sale_location();

		$items_result = $this->Item->get_paginated_items($stock_location_id, $per_page, $offset, $category)->result_array();
		$total_rows = $this->Item->count_all_items($stock_location_id, $category);

		$CI =& get_instance();
		$items = array_map(function($item) use ($CI) {
			$item['unit_price'] = to_currency($item['unit_price']);

			if($item['stock_type'] == '0') { // Stocked item
				$item['stock_status'] = ($item['quantity'] > 0) ? $CI->lang->line('sales_in_stock') . ': ' . to_quantity_decimals($item['quantity']) : $CI->lang->line('sales_out_of_stock');
			} else { // Non-stocked item
				$item['stock_status'] = '';
			}

			$item['attributes'] = implode(' ', array($item['attribute_values'], $item['attribute_dtvalues']));

			return $item;
		}, $items_result);

		header('Content-Type: application/json');
		echo json_encode([
			'items' => $items,
			'total_pages' => ceil($total_rows / $per_page),
			'current_page' => (int)$page
		]);
	}

	public function receipt($sale_id)
	{
		$data = $this->_load_sale_data($sale_id);
		$this->load->view('sales/receipt', $data);
		$this->sale_lib->clear_all();
	}

	public function invoice($sale_id)
	{
		$data = $this->_load_sale_data($sale_id);

		$this->load->view('sales/'.$data['invoice_view'], $data);
		$this->sale_lib->clear_all();
	}

	public function edit($sale_id)
	{
		$data = array();

		$sale_info = $this->xss_clean($this->Sale->get_info($sale_id)->row_array());
		$data['selected_customer_id'] = $sale_info['customer_id'];
		$data['selected_customer_name'] = $sale_info['customer_name'];
		$employee_info = $this->Employee->get_info($sale_info['employee_id']);
		$data['selected_employee_id'] = $sale_info['employee_id'];
		$data['selected_employee_name'] = $this->xss_clean($employee_info->first_name . ' ' . $employee_info->last_name);
		$data['sale_info'] = $sale_info;
		$balance_due = round($sale_info['amount_due'] - $sale_info['amount_tendered'] + $sale_info['cash_refund'], totals_decimals(), PHP_ROUND_HALF_UP);
		if(!$this->sale_lib->reset_cash_rounding() && $balance_due < 0)
		{
			$balance_due = 0;
		}

		$data['payments'] = array();
		foreach($this->Sale->get_sale_payments($sale_id)->result() as $payment)
		{
			foreach(get_object_vars($payment) as $property => $value)
			{
				$payment->$property = $this->xss_clean($value);
			}
			$data['payments'][] = $payment;
		}

		$data['payment_type_new'] = PAYMENT_TYPE_UNASSIGNED;
		$data['payment_amount_new'] = $balance_due;

		$data['balance_due'] = $balance_due != 0;

		// don't allow gift card to be a payment option in a sale transaction edit because it's a complex change
		$payment_options = $this->Sale->get_payment_options(FALSE);

		if($this->sale_lib->reset_cash_rounding())
		{
			$payment_options[$this->lang->line('sales_cash_adjustment')] = $this->lang->line('sales_cash_adjustment');
		}

		$data['payment_options'] = $this->xss_clean($payment_options);

		// Set up a slightly modified list of payment types for new payment entry
		$payment_options["--"] = $this->lang->line('common_none_selected_text');

		$data['new_payment_options'] = $this->xss_clean($payment_options);

		$this->load->view('sales/form', $data);
	}

	public function delete($sale_id = -1, $update_inventory = TRUE)
	{
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
		$has_grant = $this->Employee->has_grant('sales_delete', $employee_id);

		if(!$has_grant)
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('sales_not_authorized')));
		}
		else
		{
			$sale_ids = $sale_id == -1 ? $this->input->post('ids') : array($sale_id);

			if($this->Sale->delete_list($sale_ids, $employee_id, $update_inventory))
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('sales_successfully_deleted') . ' ' .
					count($sale_ids) . ' ' . $this->lang->line('sales_one_or_multiple'), 'ids' => $sale_ids));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('sales_unsuccessfully_deleted')));
			}
		}
	}

	public function restore($sale_id = -1, $update_inventory = TRUE)
	{
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
		$has_grant = $this->Employee->has_grant('sales_delete', $employee_id);

		if(!$has_grant)
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('sales_not_authorized')));
		}
		else
		{
			$sale_ids = $sale_id == -1 ? $this->input->post('ids') : array($sale_id);

			if($this->Sale->restore_list($sale_ids, $employee_id, $update_inventory))
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('sales_successfully_restored') . ' ' .
					count($sale_ids) . ' ' . $this->lang->line('sales_one_or_multiple'), 'ids' => $sale_ids));
			}
			else
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('sales_unsuccessfully_restored')));
			}
		}
	}

	/**
	 * This saves the sale from the update sale view (sales/form).
	 * It only updates the sales table and payments.
	 * @param int $sale_id
	 */
	public function save($sale_id = -1)
	{
		$newdate = $this->input->post('date');
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;

		$date_formatter = date_create_from_format($this->config->item('dateformat') . ' ' . $this->config->item('timeformat'), $newdate);
		$sale_time = $date_formatter->format('Y-m-d H:i:s');

		$sale_data = array(
			'sale_time' => $sale_time,
			'customer_id' => $this->input->post('customer_id') != '' ? $this->input->post('customer_id') : NULL,
			'employee_id' => $this->input->post('employee_id') != '' ? $this->input->post('employee_id') : NULL,
			'comment' => $this->input->post('comment'),
			'invoice_number' => $this->input->post('invoice_number') != '' ? $this->input->post('invoice_number') : NULL
		);

		// In order to maintain tradition the only element that can change on prior payments is the payment type
		$payments = array();
		$amount_tendered = 0;
		$number_of_payments = $this->input->post('number_of_payments');
		for($i = 0; $i < $number_of_payments; ++$i)
		{
			$payment_id = $this->input->post('payment_id_' . $i);
			$payment_type = $this->input->post('payment_type_' . $i);
			$payment_amount = $this->input->post('payment_amount_' . $i);
			$refund_type = $this->input->post('refund_type_' . $i);
			$cash_refund = $this->input->post('refund_amount_' . $i);

			if($payment_type == $this->lang->line('sales_cash_adjustment'))
			{
				$cash_adjustment = CASH_ADJUSTMENT_TRUE;
			}
			else
			{
				$cash_adjustment = CASH_ADJUSTMENT_FALSE;
			}

			if(!$cash_adjustment)
			{
				$amount_tendered += $payment_amount - $cash_refund;
			}

			// if the refund is not cash ...
			if(empty(strstr($refund_type, $this->lang->line('sales_cash'))))
			{
				// ... and it's positive ...
				if($cash_refund > 0)
				{
					// ... change it to be a new negative payment (a "non-cash refund")
					$payment_type = $refund_type;
					$payment_amount = $payment_amount - $cash_refund;
					$cash_refund = 0.00;
				}
			}


			$payments[] = array('payment_id' => $payment_id, 'payment_type' => $payment_type, 'payment_amount' => $payment_amount, 'cash_refund' => $cash_refund, 'cash_adjustment' => $cash_adjustment,  'employee_id' => $employee_id);
		}

		$payment_id = -1;
		$payment_amount = $this->input->post('payment_amount_new');
		$payment_type = $this->input->post('payment_type_new');

		if($payment_type != PAYMENT_TYPE_UNASSIGNED && $payment_amount <> 0)
		{
			$cash_refund = 0;
			if($payment_type == $this->lang->line('sales_cash_adjustment'))
			{
				$cash_adjustment = CASH_ADJUSTMENT_TRUE;
			}
			else
			{
				$cash_adjustment = CASH_ADJUSTMENT_FALSE;
				$amount_tendered += $payment_amount;
				$sale_info = $this->Sale->get_info($sale_id)->row_array();

				if($amount_tendered > $sale_info['amount_due'])
				{
					$cash_refund = $amount_tendered - $sale_info['amount_due'];
				}
			}

			$payments[] = array('payment_id' => $payment_id, 'payment_type' => $payment_type, 'payment_amount' => $payment_amount, 'cash_refund' => $cash_refund, 'cash_adjustment' => $cash_adjustment, 'employee_id' => $employee_id);
		}

		$this->Inventory->update('POS '.$sale_id, ['trans_date' => $sale_time]);
		if($this->Sale->update($sale_id, $sale_data, $payments))
		{
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('sales_successfully_updated'), 'id' => $sale_id));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('sales_unsuccessfully_updated'), 'id' => $sale_id));
		}
	}

	/**
	 * This is used to cancel a suspended pos sale, quote.
	 * Completed sales (POS Sales or Invoiced Sales) can not be removed from the system
	 * Work orders can be canceled but are not physically removed from the sales history
	 */
	public function cancel()
	{
		$sale_id = $this->sale_lib->get_sale_id();
		if($sale_id != -1 && $sale_id != '')
		{
			$sale_type = $this->sale_lib->get_sale_type();

			if($this->config->item('resource_enable') == TRUE)
			{
				$resource_id = $this->sale_lib->get_resource();
				// Load Resource model if not already loaded
				$this->load->model('Resource');
				$this->Resource->release($resource_id);
			}

			if($sale_type == SALE_TYPE_WORK_ORDER)
			{
				$this->Sale->update_sale_status($sale_id, CANCELED);
			}
			else
			{
				$this->Sale->delete($sale_id, FALSE);
				$this->session->set_userdata('sale_id', -1);
			}
		}
		else
		{
			$this->sale_lib->remove_temp_items();
		}

		$this->sale_lib->clear_all();
		$this->_reload();
	}

	public function discard_suspended_sale()
	{
		$suspended_id = $this->sale_lib->get_suspended_id();
		$this->sale_lib->clear_all();
		$this->Sale->delete_suspended_sale($suspended_id);
		$this->_reload();
	}

	/**
	 * Suspend the current sale.
	 * If the current sale is already suspended then update the existing suspended sale.
	 * Otherwise create it as a new suspended sale
	 */
	public function suspend()
	{
		$sale_id = $this->sale_lib->get_sale_id();
		$resource_id = $this->sale_lib->get_resource(); // Get resource ID directly
		$cart = $this->sale_lib->get_cart();
		$payments = $this->sale_lib->get_payments();
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
		$customer_id = $this->sale_lib->get_customer();
		$invoice_number = $this->sale_lib->get_invoice_number();
		$work_order_number = $this->sale_lib->get_work_order_number();
		$quote_number = $this->sale_lib->get_quote_number();
		
		// Determine sale type based on current mode
		$sale_type = $this->sale_lib->get_sale_type();
		if($sale_type == '')
		{
			// Set sale type based on current register mode
			if ($this->sale_lib->is_order_mode())
			{
				$sale_type = SALE_TYPE_ORDER;
			}
			else if ($this->sale_lib->is_return_mode())
			{
				$sale_type = SALE_TYPE_RETURN;
			}
			else
			{
				$sale_type = SALE_TYPE_POS;
			}
		}
		
		// Log the sale type for debugging
		log_message('debug', 'SUSPEND - Using sale_type: ' . $sale_type . ' for mode: ' . $this->sale_lib->get_mode());
		$comment = $this->sale_lib->get_comment();
		$sale_status = SUSPENDED;
		
		// Debug: Log detailed cart contents for troubleshooting
		log_message('debug', 'SUSPEND - Cart contents before save: ' . print_r($cart, TRUE));
		log_message('debug', 'SUSPEND - Cart item count: ' . count($cart));
		
		// Check if the cart is empty
		if(empty($cart)) {
			log_message('error', 'SUSPEND - Cart is empty! Cannot save items.');
		} else {
			// Log details of each item in the cart
			foreach($cart as $item) {
				log_message('debug', 'SUSPEND - Cart item: ID=' . $item['item_id'] . ', Quantity=' . $item['quantity'] . ', Location=' . (isset($item['item_location']) ? $item['item_location'] : 'undefined'));
			}
		}

		$data = array();
		$sales_taxes = array(array(), array());
		$sale_data = array(
			'sale_type' => $sale_type,
			'discount_amount' => 0,
			'discount_type' => 0,
			'resource' => $resource_id // Always include resource_id directly
		);
		if($this->Sale->save($sale_id, $sale_data, $payments, $employee_id, $customer_id, $comment, $cart, $sales_taxes, array(), array(), $invoice_number, $work_order_number, $quote_number, $sale_status) == '-1')
		{
			$data['error'] = $this->lang->line('sales_unsuccessfully_suspended_sale');
		}
		else
		{
			$data['success'] = $this->lang->line('sales_successfully_suspended_sale');
		}

		$this->sale_lib->clear_all();

		$this->_reload($data);
	}

	/**
	 * List suspended sales
	 */
	public function suspended()
	{
		$data = array();
		$customer_id = $this->sale_lib->get_customer();
		$data['suspended_sales'] = $this->xss_clean($this->Sale->get_all_suspended($customer_id));
		$this->load->view('sales/suspended', $data);
	}

	public function order($sale_id = -1)
	{
		// Check if sale_id is provided and valid
		if($sale_id == -1)
		{
			$sale_id = $this->session->userdata('sale_id');
		}

		// Get the sale information
		$sale_info = $this->Sale->get_info($sale_id)->row_array();
		
		// Only proceed if this is a sales order (sale_type=5)
		if(empty($sale_info) || !isset($sale_info['sale_type']) || $sale_info['sale_type'] != 5)
		{
			$this->session->set_flashdata('error', $this->lang->line('sales_no_order_found'));
			redirect('sales');
			return; // Ensure we stop execution if redirecting
		}
		
		// Prepare data for view
		$data = $this->_load_sale_data($sale_id);
		$data['receipt_title'] = $this->lang->line('sales_order');
		$data['print_after_sale'] = false;
		$data['sale_id'] = $sale_id; // Ensure sale_id is available in the view
		$data['sale_type'] = $sale_info['sale_type']; // Make sure sale_type is in the data
		
		// Load the order view (use explicit sales/order.php path)
		$this->load->view('sales/order', $data);
		$this->sale_lib->clear_all(); // Clear sale lib cache after loading the view
	}

	public function orders()
	{
		$data = array();
		$data['sale_status'] = '0'; // Completed sales
		$data['sale_type'] = '5'; // Sales orders
		$data['orders'] = $this->xss_clean($this->Sale->get_all_orders());
		$this->load->view('sales/orders', $data);
	}

	/**
	 * Unsuspended sales are now left in the tables and are only removed
	 * when they are intentionally cancelled.
	 */
	public function unsuspend($direct_sale_id = NULL)
	{
		try {
			// Allow both direct URL parameter and POST parameter
			$sale_id = $direct_sale_id !== NULL ? $direct_sale_id : $this->input->post('suspended_sale_id');
			
			// Add debug info
			$this->session->set_flashdata('info', 'Resuming sale: ' . $sale_id);
			
			// Log request info for debugging
			log_message('debug', 'UNSUSPEND - POST data: ' . print_r($_POST, true));
			log_message('debug', 'UNSUSPEND - Direct sale ID: ' . $direct_sale_id);
			log_message('debug', 'UNSUSPEND - Final sale ID to unsuspend: ' . $sale_id);
			
			// Make sure we have a valid sale ID
			if (empty($sale_id)) {
				$this->session->set_flashdata('error', 'No sale ID was provided to unsuspend');
				redirect(site_url('sales'));
				return;
			}
			
			$this->sale_lib->clear_all();

			if($sale_id > 0)
			{
				// Load the Sale_suspended model if not already loaded
				if (!isset($this->Sale_suspended)) {
					$this->load->model('Sale_suspended');
				}
				
				// Try to determine the sale type from the suspended sale record
				$sale_type = SALE_TYPE_POS; // Default to POS type
				
				log_message('debug', 'UNSUSPEND - Sale ID: ' . $sale_id);
				
				// Direct check first - does this sale ID exist?
				$sale_exists = $this->Sale->exists($sale_id);
				log_message('debug', 'UNSUSPEND - Sale exists check: ' . ($sale_exists ? 'Yes' : 'No'));
				
				// Direct check first - is this sale suspended?
				$sale_status = $this->Sale->get_sale_status($sale_id);
				log_message('debug', 'UNSUSPEND - Sale status: ' . $sale_status);
				
				// Get suspended sale using the correct method
				$query = $this->Sale_suspended->get_sale($sale_id);
				
				if ($query && $query->num_rows() > 0)
				{
					$suspended_sale = $query->row();
					log_message('debug', 'UNSUSPEND - Sale info found: ' . print_r($suspended_sale, true));
					
					// Directly check the sale_type field first (this is the most reliable method)
					if (isset($suspended_sale->sale_type))
					{
						$sale_type = $suspended_sale->sale_type;
						log_message('debug', 'UNSUSPEND - Found specific sale_type in DB: ' . $sale_type);
						
						// Extra check for order type specifically
						if ($sale_type == SALE_TYPE_ORDER)
						{
							log_message('debug', 'UNSUSPEND - Confirmed order type from sale_type=SALE_TYPE_ORDER');
						}
					}
					// Fall back to other detection methods if sale_type isn't available
					else
					{
						// Check if suspended is set to 'order' explicitly
						if (isset($suspended_sale->suspended) && $suspended_sale->suspended == 'order')
						{
							$sale_type = SALE_TYPE_ORDER;
							log_message('debug', 'UNSUSPEND - Found order type by suspended=order');
						}
						// Check if comment contains 'order' as a fallback
						else if (isset($suspended_sale->comment) && stripos($suspended_sale->comment, 'order') !== false)
						{
							$sale_type = SALE_TYPE_ORDER;
							log_message('debug', 'UNSUSPEND - Assuming order type from comment containing "order"');
						}
					}
					
					// Copy the sale items - Wrap in try/catch to catch any errors
					try {
						log_message('debug', 'UNSUSPEND - About to call copy_entire_sale');
						$this->sale_lib->copy_entire_sale($sale_id);
						log_message('debug', 'UNSUSPEND - copy_entire_sale completed successfully');
					} catch (Exception $e) {
						// Log any exception that occurred during copy_entire_sale
						log_message('error', 'UNSUSPEND - Error in copy_entire_sale: ' . $e->getMessage());
						log_message('error', 'UNSUSPEND - Error trace: ' . $e->getTraceAsString());
						$this->session->set_flashdata('error', 'Error resuming sale: ' . $e->getMessage());
						redirect(site_url('sales'));
						return;
					}
				} else {
					// No suspended sale found
					log_message('error', 'UNSUSPEND - No suspended sale found with ID: ' . $sale_id);
					$this->session->set_flashdata('error', 'Could not find suspended sale with ID: ' . $sale_id);
					redirect(site_url('sales'));
					return;
				}
				
				// Set the appropriate register mode based on the sale type
				log_message('debug', 'UNSUSPEND - Setting register mode based on sale_type: ' . $sale_type);
			
				if ($sale_type == SALE_TYPE_ORDER)
				{
					log_message('debug', 'UNSUSPEND - Setting mode to sale_order for SALE_TYPE_ORDER');
					$this->sale_lib->set_mode('sale_order');
				}
				else 
				{
					log_message('debug', 'UNSUSPEND - Setting mode based on default flow');
					$this->change_register_mode($sale_type);
				}
			}
			
			// Check that we have items in cart after loading the suspended sale
			$cart = $this->sale_lib->get_cart();
			log_message('debug', 'UNSUSPEND - Cart after unsuspend: ' . (empty($cart) ? 'EMPTY!' : count($cart) . ' items'));
			
			// Redirect with status message
			$this->_reload(['success' => 'Sale resumed successfully']);
		} catch (Exception $e) {
			// Catch any other exceptions that might occur
			log_message('error', 'UNSUSPEND - Unhandled exception: ' . $e->getMessage());
			log_message('error', 'UNSUSPEND - Error trace: ' . $e->getTraceAsString());
			$this->session->set_flashdata('error', 'Error resuming sale: ' . $e->getMessage());
			redirect(site_url('sales'));
		}
	}
	
	public function sales_keyboard_help()
	{
		$this->load->view('sales/help');
	}

	public function check_invoice_number()
	{
		$sale_id = $this->input->post('sale_id');
		$invoice_number = $this->input->post('invoice_number');
		$exists = !empty($invoice_number) && $this->Sale->check_invoice_number_exists($invoice_number, $sale_id);
		echo !$exists ? 'true' : 'false';
	}

	public function get_filtered($cart)
	{
		$filtered_cart = array();
		foreach($cart as $id => $item)
		{
			if($item['print_option'] == PRINT_ALL) // always include
			{
				$filtered_cart[$id] = $item;
			}
			elseif($item['print_option'] == PRINT_PRICED && $item['price'] != 0)  // include only if the price is not zero
			{
				$filtered_cart[$id] = $item;
			}
			// print_option 2 is never included
		}

		return $filtered_cart;
	}

	public function change_item_number()
	{
		$item_id = $this->input->post('item_id');
		$item_number = $this->input->post('item_number');
		$this->Item->update_item_number($item_id, $item_number);
		$cart = $this->sale_lib->get_cart();
		$x = $this->search_cart_for_item_id($item_id, $cart);
		if($x != NULL)
		{
			$cart[$x]['item_number'] = $item_number;
		}
		$this->sale_lib->set_cart($cart);
	}

	public function change_item_name()
	{
		$item_id = $this->input->post('item_id');
		$name = $this->input->post('item_name');
		$this->Item->update_item_name($item_id, $name);
		$cart = $this->sale_lib->get_cart();
		$x = $this->search_cart_for_item_id($item_id, $cart);
		if($x != NULL) {
			$cart[$x]['name'] = $name;
		}
		$this->sale_lib->set_cart($cart);
	}

	public function change_item_description()
	{
		$item_id = $this->input->post('item_id');
		$description = $this->input->post('item_description');
		$this->Item->update_item_description($item_id, $description);
		$cart = $this->sale_lib->get_cart();
		$x = $this->search_cart_for_item_id($item_id, $cart);
		if($x != NULL)
		{
			$cart[$x]['description'] = $description;
		}
		$this->sale_lib->set_cart($cart);
	}

	public function search_cart_for_item_id($id, $array)
	{
		foreach($array as $key => $val)
		{
			if($val['item_id'] === $id)
			{
				return $key;
			}
		}

		return NULL;
	}

	/**
	 * Displays a visualization of dinner tables grouped by location
	 * Tables status (available/occupied) and pending amounts are shown
	 */
	public function view_tables()
	{
		$resource_enable = $this->config->item('resource_enable'); // Use resource_enable for resource management
		if($resource_enable != TRUE)
		{
			redirect(site_url('sales'));
			return;
		}
		
		// Redirect to the view_resources method in the Sales_resources controller
		// This ensures we use the new resource system instead of the dinner table system
		redirect(site_url('sales_resources/view_resources'));
	}
	
	/**
     * Starts a new sale for the selected resource (previously dinner table)
     * @deprecated Use select_resource method in Sales_resources controller instead
     * @param int $resource_id The ID of the resource to use for the sale
     */
    public function select_dinner_table($resource_id = -1)
    {
        // Display information about the method call to help with debugging
        $this->session->set_flashdata('warning', 'Redirecting to resources system');
        
        $resource_enable = $this->config->item('resource_enable'); // Use resource_enable for resource management
        
        if(!$resource_enable)
        {
            $this->session->set_flashdata('error', 'Resource management is not enabled in configuration');
            redirect(site_url('sales'));
            return;
        }
        
        // Redirect to the select_resource method in Sales_resources controller
        if($resource_id != -1)
        {
            // Simply redirect to the resources controller
            redirect(site_url('sales_resources/select_resource/' . $resource_id));
        }
        else
        {
            $this->session->set_flashdata('error', $this->lang->line('sales_resource_not_found'));
            redirect(site_url('sales_resources/view_resources'));
        }
    }
}
