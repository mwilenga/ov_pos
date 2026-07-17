<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Secure_Controller.php");

class Receivings extends Secure_Controller
{
	public function __construct()
	{
		parent::__construct('receivings');

		$this->load->library('receiving_lib');
		$this->load->library('token_lib');
		$this->load->library('barcode_lib');
		$this->load->model('itemAttribute');
		$this->load->model('Payment');
	}
	
	/**
	 * Manage receivings listing page. Allows filtering and displaying receivings.
	 */
	public function manage()
	{
		$person_id = $this->session->userdata('person_id');

		if(!$this->Employee->has_grant('reports_receivings', $person_id))
		{
			redirect('no_access/receivings/reports_receivings');
		}
		else
		{
			$this->load->helper('receiving');

			$this->load->helper('tabular');
			
			// Definition of table headers
			$headers = array(
				array('receiving_id' => $this->lang->line('receivings_id')),
				array('receiving_date' => $this->lang->line('receivings_date')),
				array('supplier' => $this->lang->line('receivings_supplier')),
				array('employee' => $this->lang->line('receivings_employee')),
				array('transaction_type' => $this->lang->line('receivings_transaction_type')),
				array('payment_type' => $this->lang->line('common_payment_type')),
				array('total' => $this->lang->line('receivings_total')),
				array('payment_amount' => $this->lang->line('sales_payments_total')),
				array('balance' => $this->lang->line('receivings_balance')),
				array('reference' => $this->lang->line('receivings_reference'))
			);
			
			// Add receipt column
			$headers[] = array('receipt' => '&nbsp', 'sortable' => FALSE, 'escape' => FALSE);

			// Load the Supplier model for filtering
			$this->load->model('Supplier');
			
			// Get suppliers for filter dropdown
			$suppliers = array('' => $this->lang->line('common_all'));
			foreach($this->Supplier->get_all()->result() as $supplier)
			{
				$company_name = !empty($supplier->company_name) ? $supplier->company_name : $supplier->first_name . ' ' . $supplier->last_name;
				$suppliers[$supplier->person_id] = $company_name;
			}
			
			// Get transaction types for filter dropdown
			$transaction_types = array(
				'' => $this->lang->line('common_all'),
				'receiving' => $this->lang->line('receivings_type_receiving'),
				'return' => $this->lang->line('receivings_type_return'),
				'requisition' => $this->lang->line('receivings_type_requisition')
			);

			$data = array(
				'table_headers' => transform_headers($headers),
				'filters' => array(
					'location_id' => $this->Stock_location->get_allowed_locations('receivings'),
					'payment_type' => $this->Receiving->get_payment_options(),
					'supplier_id' => $suppliers,
					'transaction_type' => $transaction_types
				)
			);

			
			$this->load->view('receivings/manage', $data);
		}
	}
	
	/**
	 * Returns receivings table data rows. This will be called with AJAX.
	 */
	public function search()
	{
		$person_id = $this->session->userdata('person_id');

		if(!$this->Employee->has_grant('reports_receivings', $person_id))
		{
			echo json_encode(array('total' => 0, 'rows' => array()));
		}
		else
		{
			$this->load->helper('receiving');
			
			$search = $this->input->get('search');
			$limit = $this->input->get('limit');
			$offset = $this->input->get('offset');
			$sort = $this->input->get('sort');
			$order = $this->input->get('order');
			$count_only = FALSE; // Define count_only variable with default value
			$filters = array(
				'start_date' => $this->input->get('start_date'),
				'end_date' => $this->input->get('end_date'),
				'payment_type' => $this->input->get('payment_type'),
				'supplier_id' => $this->input->get('supplier_id'),
				'transaction_type' => $this->input->get('transaction_type')
			);

			// Get search results
			$receivings = $this->Receiving->search($search, $filters, $limit, $offset, $sort, $order);
			$total_rows = $this->Receiving->search($search, $filters, 0, 0, $sort, $order, TRUE);

			$payment_summary = $this->Receiving->get_payments_summary($filters);
			
			$payment_summary_formatted = get_receivings_manage_payments_summary($payment_summary);

			$data_rows = array();
			foreach($receivings as $receiving)
			{
				$data_rows[] = $this->xss_clean(get_receiving_data_row($receiving));
			}
			
			// Add a summary row with a special ID
			if(!empty($data_rows) && !$count_only)
			{
				$total_payments = 0;
				// Calculate total payments sum
				if(isset($payment_summary['payments']) && is_array($payment_summary['payments']))
				{
					foreach($payment_summary['payments'] as $payment)
					{
						if(isset($payment['payment_amount']))
						{
							// Use bcadd for accurate decimal addition
							$total_payments = bcadd($total_payments, $payment['payment_amount'], 2);
						}
					}
				}

				// Calculate total balance (receiving total - payments total)
				$total_balance = bcsub($payment_summary['receiving_total'], $total_payments, 2);
				
				$data_rows[] = array(
					'receiving_id' => '-', // This ID will be used to identify the summary row
					'receiving_date' => $this->lang->line('sales_total'),
					'total' => to_currency($payment_summary['receiving_total']),
					'payment_amount' => to_currency($total_payments),
					'balance' => to_currency($total_balance)
				);
			}

			// Create response for DataTables
			$response = array(
				'total' => $total_rows,
				'rows' => $data_rows,
				'payment_summary' => $payment_summary_formatted
			);

			echo json_encode($response);
		}
	}

	public function index()
	{
		$this->_reload();
	}

	public function item_search()
	{
		$suggestions = $this->Item->get_search_suggestions($this->input->get('term'), array('search_custom' => FALSE, 'is_deleted' => FALSE), TRUE);
		$suggestions = array_merge($suggestions, $this->Item_kit->get_search_suggestions($this->input->get('term')));

		$suggestions = $this->xss_clean($suggestions);

		echo json_encode($suggestions);
	}

	public function stock_item_search()
	{
		$suggestions = $this->Item->get_stock_search_suggestions($this->input->get('term'), array('search_custom' => FALSE, 'is_deleted' => FALSE), TRUE);
		$suggestions = array_merge($suggestions, $this->Item_kit->get_search_suggestions($this->input->get('term')));

		$suggestions = $this->xss_clean($suggestions);

		echo json_encode($suggestions);
	}

	public function select_supplier()
	{
		$supplier_id = $this->input->post('supplier');
		if($this->Supplier->exists($supplier_id))
		{
			$this->receiving_lib->set_supplier($supplier_id);
		}

		$this->_reload();
	}

	public function change_mode()
	{
		$stock_destination = $this->input->post('stock_destination');
		$stock_source = $this->input->post('stock_source');

		if((!$stock_source || $stock_source == $this->receiving_lib->get_stock_source()) &&
			(!$stock_destination || $stock_destination == $this->receiving_lib->get_stock_destination()))
		{
			$this->receiving_lib->clear_reference();
			$mode = $this->input->post('mode');
			$this->receiving_lib->set_mode($mode);
		}
		elseif($this->Stock_location->is_allowed_location($stock_source, 'receivings'))
		{
			$this->receiving_lib->set_stock_source($stock_source);
			$this->receiving_lib->set_stock_destination($stock_destination);
		}

		$this->_reload();
	}
	
	public function set_comment()
	{
		$this->receiving_lib->set_comment($this->input->post('comment'));
	}

	public function set_print_after_sale()
	{
		$this->receiving_lib->set_print_after_sale($this->input->post('recv_print_after_sale'));
	}
	
	public function set_reference()
	{
		$this->receiving_lib->set_reference($this->input->post('recv_reference'));
	}
	
	public function add()
	{
		$data = array();

		$mode = $this->receiving_lib->get_mode();
		$item_id_or_number_or_item_kit_or_receipt = $this->input->post('item');
		$this->token_lib->parse_barcode($quantity, $price, $item_id_or_number_or_item_kit_or_receipt);
		$quantity = ($mode == 'receive' || $mode == 'requisition') ? $quantity : -$quantity;
		$item_location = $this->receiving_lib->get_stock_source();
		$discount = $this->config->item('default_receivings_discount');
		$discount_type = $this->config->item('default_receivings_discount_type');

		if($mode == 'return' && $this->Receiving->is_valid_receipt($item_id_or_number_or_item_kit_or_receipt))
		{
			$this->receiving_lib->return_entire_receiving($item_id_or_number_or_item_kit_or_receipt);
		}
		elseif($this->Item_kit->is_valid_item_kit($item_id_or_number_or_item_kit_or_receipt))
		{
			$this->receiving_lib->add_item_kit($item_id_or_number_or_item_kit_or_receipt, $item_location, $discount, $discount_type);
		}
		elseif(!$this->receiving_lib->add_item($item_id_or_number_or_item_kit_or_receipt, $quantity, $item_location, $discount,  $discount_type))
		{
			$data['error'] = $this->lang->line('receivings_unable_to_add_item');
		}

		$this->_reload($data);
	}

	public function edit_item($item_id)
	{
		$data = array();

		// Start logging
		log_message('debug', 'DEBUG_RECEIVING: edit_item() called for item_id: ' . $item_id);
		log_message('debug', 'DEBUG_RECEIVING: POST data: ' . json_encode($_POST));

		$this->form_validation->set_rules('price', 'lang:items_price', 'required|callback_numeric');
		$this->form_validation->set_rules('quantity', 'lang:items_quantity', 'required|callback_numeric');
		$this->form_validation->set_rules('discount', 'lang:items_discount', 'required|callback_numeric');

		$description = $this->input->post('description');
		$serialnumber = $this->input->post('serialnumber');
		// Properly handle price with commas
		$price_input = $this->input->post('price');
		$price_input = str_replace(',', '', $price_input);
		$price = parse_decimals($price_input);
		// If price parsing fails, ensure it defaults to a valid number
		if($price === FALSE) {
			$price = 0;
			log_message('debug', 'DEBUG_RECEIVING: Price parsing failed, defaulting to 0');
		}
		$quantity = parse_quantity($this->input->post('quantity'));
		$discount_type = $this->input->post('discount_type');
		// Properly handle discount with commas
		$discount_input = $this->input->post('discount');
		$discount_input = str_replace(',', '', $discount_input);
		$discount = $discount_type ? parse_quantity($discount_input) : parse_decimals($discount_input);
		// If discount parsing fails, ensure it defaults to a valid number
		if($discount === FALSE) {
			$discount = 0;
			log_message('debug', 'DEBUG_RECEIVING: Discount parsing failed, defaulting to 0');
		}

		// Ensure receiving_quantity is a number
		$receiving_quantity = $this->input->post('receiving_quantity');
		if(!is_numeric($receiving_quantity)) {
			$receiving_quantity = (int)$receiving_quantity;
			log_message('debug', 'DEBUG_RECEIVING: Converted receiving_quantity to numeric: ' . $receiving_quantity);
		}

		// Log parsed values
		log_message('debug', 'DEBUG_RECEIVING: Parsed values - price: ' . $price . ', quantity: ' . $quantity . 
			', discount: ' . $discount . ', discount_type: ' . $discount_type . ', receiving_quantity: ' . $receiving_quantity);

		if($this->form_validation->run() != FALSE)
		{
			log_message('debug', 'DEBUG_RECEIVING: Form validation passed, calling receiving_lib->edit_item()');
			$result = $this->receiving_lib->edit_item($item_id, $description, $serialnumber, $quantity, $discount, $discount_type, $price, $receiving_quantity);
			log_message('debug', 'DEBUG_RECEIVING: edit_item result: ' . ($result ? 'true' : 'false'));
		}
		else
		{
			log_message('debug', 'DEBUG_RECEIVING: Form validation failed: ' . validation_errors());
			$data['error'] = $this->lang->line('receivings_error_editing_item');
			log_message('debug', 'DEBUG_RECEIVING: Setting error message: ' . $data['error']);
		}

		log_message('debug', 'DEBUG_RECEIVING: Calling _reload() to refresh the page');
		$this->_reload($data);
	}
	
	public function edit($receiving_id)
	{
		$data = array();

		$data['suppliers'] = array('' => 'No Supplier');
		foreach($this->Supplier->get_all()->result() as $supplier)
		{
			$data['suppliers'][$supplier->person_id] = $this->xss_clean($supplier->first_name . ' ' . $supplier->last_name);
		}
	
		$data['employees'] = array();
		foreach($this->Employee->get_all()->result() as $employee)
		{
			$data['employees'][$employee->person_id] = $this->xss_clean($employee->first_name . ' '. $employee->last_name);
		}
	
		$receiving_info = $this->xss_clean($this->Receiving->get_info($receiving_id)->row_array());
		$data['selected_supplier_name'] = !empty($receiving_info['supplier_id']) ? $receiving_info['company_name'] : '';
		$data['selected_supplier_id'] = $receiving_info['supplier_id'];
		$data['receiving_info'] = $receiving_info;
		
		// Get payment information for this receiving
		$data['payments'] = $this->xss_clean($this->Receiving->get_receiving_payments($receiving_id));
		
		// Calculate total payment amount
		$data['payments_total'] = 0;
		foreach($data['payments'] as $payment)
		{
			$data['payments_total'] += $payment['payment_amount'];
		}
		
		// Get the receiving total amount
		$data['receiving_total'] = $this->Receiving->get_receiving_total($receiving_id);
		
		// Calculate balance
		$data['payment_balance'] = $data['receiving_total'] - $data['payments_total'];
		
		// Get available payment types
		$data['payment_types'] = $this->xss_clean($this->Receiving->get_payment_options());
	
		$this->load->view('receivings/form', $data);
	}

	public function delete_item($item_number)
	{
		$this->receiving_lib->delete_item($item_number);

		$this->_reload();
	}
	
	/**
	 * Add a payment to an existing receiving
	 * 
	 * @param int $receiving_id
	 * @return void
	 */
	public function add_receiving_payment($receiving_id)
	{
		$data = array();
		
		// Log the incoming request
		log_message('debug', 'Adding payment to receiving ID: ' . $receiving_id);
		log_message('debug', 'POST data: ' . json_encode($_POST));
		
		// First check if receiving ID is valid
		$this->db->where('receiving_id', $receiving_id);
		$query = $this->db->get('receivings');
		if($query->num_rows() == 0) {
			log_message('error', 'Invalid receiving ID: ' . $receiving_id);
			$data['error'] = $this->lang->line('common_error_adding_payment');
			$data['details'] = 'Invalid receiving ID';
			
			$this->output->set_content_type('application/json');
			$this->output->set_output(json_encode($data));
			return;
		}
		
		$this->form_validation->set_rules('payment_type', 'lang:common_payment_type', 'required');
		$this->form_validation->set_rules('payment_amount', 'lang:common_payment_amount', 'required|numeric|greater_than[0]');
		
		$data['error'] = false;
		$data['success'] = false;
		$data['debug'] = array(); // For detailed debug info
		
		// Add POST data to debug
		$data['debug']['post'] = $_POST;
		
		if($this->form_validation->run() == FALSE)
		{
			log_message('error', 'Validation failed: ' . validation_errors());
			$data['error'] = $this->lang->line('common_error_adding_payment');
			$data['validation_errors'] = validation_errors();
			$data['debug']['validation_errors'] = validation_errors();
		}
		else
		{
			try {
				$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
				log_message('debug', 'Employee ID: ' . $employee_id);
				$data['debug']['employee_id'] = $employee_id;
				
				$payment = array(
					'payment_type' => $this->input->post('payment_type'),
					'payment_amount' => $this->input->post('payment_amount'),
					'cashflow' => 'OUT', // Default to OUT for receivings
					'payment_date' => date('Y-m-d H:i:s'),
					'employee_id' => $employee_id
				);
				
				log_message('debug', 'Payment data: ' . json_encode($payment));
				$data['debug']['payment_data'] = $payment;
				
				// Check for existing payment with same details
				$this->db->select('payments.payment_id');
				$this->db->from('payments');
				$this->db->join('receivings_payments_map', 'receivings_payments_map.payment_id = payments.payment_id', 'left');
				$this->db->where('payments.payment_type', $payment['payment_type']);
				$this->db->where('payments.payment_amount', $payment['payment_amount']);
				$this->db->where('receivings_payments_map.receiving_id', $receiving_id);
				$existing = $this->db->get()->row();
				
				if($existing) {
					log_message('error', 'Payment already exists with these details');
					$data['error'] = $this->lang->line('common_error_adding_payment');
					$data['details'] = 'Payment already exists with these details';
					$data['debug']['duplicate'] = true;
				} else {
					// Save the payment directly
					$payment_id = $this->Payment->save($payment);
					log_message('debug', 'Payment saved with ID: ' . $payment_id);
					$data['debug']['payment_id'] = $payment_id;
					
					if($payment_id) {
						// Link payment to receiving
						$result = $this->Payment->link_to_receiving($receiving_id, $payment_id);
						log_message('debug', 'Link to receiving result: ' . ($result ? 'success' : 'failed'));
						$data['debug']['link_result'] = $result;
						
						if($result) {
							$data['success'] = true;
							log_message('info', 'Payment successfully added to receiving ' . $receiving_id);
						} else {
							$data['error'] = $this->lang->line('common_error_adding_payment');
							$data['details'] = 'Failed to link payment to receiving';
							log_message('error', 'Failed to link payment to receiving');
							
							// Log the last database error
							log_message('error', 'Database error: ' . $this->db->error()['message']);
							$data['debug']['db_error'] = $this->db->error();
						}
					} else {
						$data['error'] = $this->lang->line('common_error_adding_payment');
						$data['details'] = 'Failed to save payment';
						log_message('error', 'Failed to save payment');
						
						// Log the last database error
						log_message('error', 'Database error: ' . $this->db->error()['message']);
						$data['debug']['db_error'] = $this->db->error();
					}
				}
			} catch (Exception $e) {
				log_message('error', 'Exception: ' . $e->getMessage());
				$data['error'] = $this->lang->line('common_error_adding_payment');
				$data['details'] = 'Exception: ' . $e->getMessage();
				$data['debug']['exception'] = $e->getMessage();
			}
		}
		
		log_message('debug', 'Response: ' . json_encode($data));
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($data));
	}
	
	/**
	 * Get payments for a receiving (AJAX endpoint)
	 * 
	 * @param int $receiving_id
	 * @return void
	 */
	public function get_receiving_payments($receiving_id)
	{
		$data = array();
		
		// Get payment information
		$payments = $this->xss_clean($this->Receiving->get_receiving_payments($receiving_id));
		$data['payments'] = $payments;
		
		// Calculate totals
		$payments_total = 0;
		foreach($payments as $payment) {
			$payments_total += $payment['payment_amount'];
		}
		$data['payments_total'] = $payments_total;
		
		// Get receiving total
		$receiving_total = $this->Receiving->get_receiving_total($receiving_id);
		$data['receiving_total'] = $receiving_total;
		
		// Calculate balance
		$data['payment_balance'] = $receiving_total - $payments_total;
		
		// Get HTML for payments table
		$data['payments_table'] = $this->load->view('receivings/payments_table', $data, true);
		
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($data));
	}
	
	/**
	 * Get the receiving type (transaction type) for a specific receiving
	 * 
	 * @param int $receiving_id
	 * @return void JSON output with receiving_mode
	 */
	public function get_receiving_type()
	{
		$receiving_id = $this->input->get('receiving_id');
		$data = array();
		
		if(!empty($receiving_id))
		{
			$receiving_mode = $this->Receiving->get_receiving_type($receiving_id);
			$data['receiving_mode'] = $receiving_mode;
		}
		else
		{
			$data['error'] = $this->lang->line('receivings_error_id_required');
		}
		
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($data));
	}

	public function delete($receiving_id = -1, $update_inventory = TRUE) 
	{
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
		$receiving_ids = $receiving_id == -1 ? $this->input->post('ids') : array($receiving_id);
	
		if($this->Receiving->delete_list($receiving_ids, $employee_id, $update_inventory))
		{
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('receivings_successfully_deleted') . ' ' .
							count($receiving_ids) . ' ' . $this->lang->line('receivings_one_or_multiple'), 'ids' => $receiving_ids));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('receivings_cannot_be_deleted')));
		}
	}

	public function remove_supplier()
	{
		$this->receiving_lib->clear_reference();
		$this->receiving_lib->remove_supplier();

		$this->_reload();
	}

	public function complete()
	{
		$data = array();
		
		$data['cart'] = $this->receiving_lib->get_cart();
		$data['total'] = $this->receiving_lib->get_total();
		$data['transaction_time'] = to_datetime(time());
		$data['mode'] = $this->receiving_lib->get_mode();
		$data['comment'] = $this->receiving_lib->get_comment();
		$data['reference'] = $this->receiving_lib->get_reference();
		$data['payment_type'] = $this->input->post('payment_type');
		$data['show_stock_locations'] = $this->Stock_location->show_locations('receivings');
		$data['stock_location'] = $this->receiving_lib->get_stock_source();
		if($this->input->post('amount_tendered') != NULL)
		{
			$data['amount_tendered'] = $this->input->post('amount_tendered');
			$data['amount_change'] = to_currency($data['amount_tendered'] - $data['total']);
		}
		
		$employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
		$employee_info = $this->Employee->get_info($employee_id);
		$data['employee'] = $employee_info->first_name . ' ' . $employee_info->last_name;

		$supplier_info = '';
		$supplier_id = $this->receiving_lib->get_supplier();
		if($supplier_id != -1)
		{
			$supplier_info = $this->Supplier->get_info($supplier_id);
			$data['supplier'] = $supplier_info->company_name;
			$data['first_name'] = $supplier_info->first_name;
			$data['last_name'] = $supplier_info->last_name;
			$data['supplier_email'] = $supplier_info->email;
			$data['supplier_address'] = $supplier_info->address_1;
			if(!empty($supplier_info->zip) or !empty($supplier_info->city))
			{
				$data['supplier_location'] = $supplier_info->zip . ' ' . $supplier_info->city;				
			}
			else
			{
				$data['supplier_location'] = '';
			}
		}

		// Get payments from the receiving library
		$data['payments'] = $this->receiving_lib->get_payments();
		
		// Calculate total payments and balance due
		$payments_total = 0;
		foreach($data['payments'] as $payment)
		{
			$payments_total += $payment['payment_amount'];
		}
		$data['payments_total'] = $payments_total;
		$data['balance_due'] = $data['total'] - $payments_total;

		//SAVE receiving to database
		$data['receiving_id'] = 'RECV ' . $this->Receiving->save(
			$data['cart'], 
			$supplier_id, 
			$employee_id, 
			$data['comment'], 
			$data['reference'], 
			$data['payment_type'], 
			$data['payments'],
			$data['stock_location']
		);

		$data = $this->xss_clean($data);

		if($data['receiving_id'] == 'RECV -1')
		{
			$data['error_message'] = $this->lang->line('receivings_transaction_failed');
		}
		else
		{
			$data['barcode'] = $this->barcode_lib->generate_receipt_barcode($data['receiving_id']);				
		}

		$data['print_after_sale'] = $this->receiving_lib->is_print_after_sale();

		$this->load->view("receivings/receipt",$data);

		$this->receiving_lib->clear_all();
	}

	public function requisition_complete()
	{
		if($this->receiving_lib->get_stock_source() != $this->receiving_lib->get_stock_destination()) 
		{
			foreach($this->receiving_lib->get_cart() as $item)
			{
				$this->receiving_lib->delete_item($item['line']);
				$this->receiving_lib->add_item($item['item_id'], $item['quantity'], $this->receiving_lib->get_stock_destination(), $item['discount_type']);
				$this->receiving_lib->add_item($item['item_id'], -$item['quantity'], $this->receiving_lib->get_stock_source(), $item['discount_type']);
			}
			
			$this->complete();
		}
		else 
		{
			$data['error'] = $this->lang->line('receivings_error_requisition');
			$this->_reload($data);	
		}
	}
	
	public function receipt($receiving_id)
	{
		$receiving_info = $this->Receiving->get_info($receiving_id)->row_array();
		$this->receiving_lib->copy_entire_receiving($receiving_id);
		$data['cart'] = $this->receiving_lib->get_cart();
		$data['total'] = $this->receiving_lib->get_total();
		$data['mode'] = $this->receiving_lib->get_mode();
		$data['transaction_time'] = to_datetime(strtotime($receiving_info['receiving_time']));
		$data['show_stock_locations'] = $this->Stock_location->show_locations('receivings');
		$data['payment_type'] = $receiving_info['payment_type'];
		$data['reference'] = $this->receiving_lib->get_reference();
		$data['receiving_id'] = 'RECV ' . $receiving_id;
		$data['barcode'] = $this->barcode_lib->generate_receipt_barcode($data['receiving_id']);
		$employee_info = $this->Employee->get_info($receiving_info['employee_id']);
		$data['employee'] = $employee_info->first_name . ' ' . $employee_info->last_name;

		// Get payments for this receiving
		$data['payments'] = $this->Receiving->get_receiving_payments($receiving_id);
		
		// Calculate payments total
		$payments_total = 0;
		foreach($data['payments'] as $payment)
		{
			$payments_total += $payment['payment_amount'];
		}
		$data['payments_total'] = $payments_total;
		
		// Calculate balance due
		$data['balance_due'] = $data['total'] - $payments_total;

		$supplier_id = $this->receiving_lib->get_supplier();
		if($supplier_id != -1)
		{
			$supplier_info = $this->Supplier->get_info($supplier_id);
			$data['supplier'] = $supplier_info->company_name;
			$data['first_name'] = $supplier_info->first_name;
			$data['last_name'] = $supplier_info->last_name;
			$data['supplier_email'] = $supplier_info->email;
			$data['supplier_address'] = $supplier_info->address_1;
			if(!empty($supplier_info->zip) or !empty($supplier_info->city))
			{
				$data['supplier_location'] = $supplier_info->zip . ' ' . $supplier_info->city;				
			}
			else
			{
				$data['supplier_location'] = '';
			}
		}

		$data['print_after_sale'] = FALSE;

		$data = $this->xss_clean($data);
		
		$this->load->view("receivings/receipt", $data);

		$this->receiving_lib->clear_all();
	}

	private function _reload($data = array())
	{
		$data['cart'] = $this->receiving_lib->get_cart();
		$data['modes'] = array('receive' => $this->lang->line('receivings_receiving'), 'return' => $this->lang->line('receivings_return'));
		$data['mode'] = $this->receiving_lib->get_mode();
		$data['stock_locations'] = $this->Stock_location->get_allowed_locations('receivings');
		$data['show_stock_locations'] = count($data['stock_locations']) > 1;
		if($data['show_stock_locations']) 
		{
			$data['modes']['requisition'] = $this->lang->line('receivings_requisition');
			$data['stock_source'] = $this->receiving_lib->get_stock_source();
			$data['stock_destination'] = $this->receiving_lib->get_stock_destination();
		}

		$data['total'] = $this->receiving_lib->get_total();
		$data['items_module_allowed'] = $this->Employee->has_grant('items', $this->Employee->get_logged_in_employee_info()->person_id);
		$data['comment'] = $this->receiving_lib->get_comment();
		$data['reference'] = $this->receiving_lib->get_reference();
		$data['payment_options'] = $this->Receiving->get_payment_options();
		$data['payments'] = $this->receiving_lib->get_payments();

		$supplier_id = $this->receiving_lib->get_supplier();
		$supplier_info = '';
		if($supplier_id != -1)
		{
			$supplier_info = $this->Supplier->get_info($supplier_id);
			$data['supplier'] = $supplier_info->company_name;
			$data['first_name'] = $supplier_info->first_name;
			$data['last_name'] = $supplier_info->last_name;
			$data['supplier_email'] = $supplier_info->email;
			$data['supplier_address'] = $supplier_info->address_1;
			if(!empty($supplier_info->zip) or !empty($supplier_info->city))
			{
				$data['supplier_location'] = $supplier_info->zip . ' ' . $supplier_info->city;				
			}
			else
			{
				$data['supplier_location'] = '';
			}
		}
		
		$data['print_after_sale'] = $this->receiving_lib->is_print_after_sale();

		$data = $this->xss_clean($data);

		$this->load->view("receivings/receiving", $data);
	}
	
	public function save($receiving_id = -1)
	{
		$newdate = $this->input->post('date');
		
		$date_formatter = date_create_from_format($this->config->item('dateformat') . ' ' . $this->config->item('timeformat'), $newdate);
		$receiving_time = $date_formatter->format('Y-m-d H:i:s');

		$receiving_data = array(
			'receiving_time' => $receiving_time,
			'supplier_id' => $this->input->post('supplier_id') ? $this->input->post('supplier_id') : NULL,
			'employee_id' => $this->input->post('employee_id'),
			'comment' => $this->input->post('comment'),
			'reference' => $this->input->post('reference') != '' ? $this->input->post('reference') : NULL
		);

		$this->Inventory->update('RECV '.$receiving_id, ['trans_date' => $receiving_time]);
		if($this->Receiving->update($receiving_data, $receiving_id))
		{
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('receivings_successfully_updated'), 'id' => $receiving_id));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('receivings_unsuccessfully_updated'), 'id' => $receiving_id));
		}
	}

	public function cancel_receiving()
	{
		$this->receiving_lib->clear_all();

		$this->_reload();
	}
	
	/**
	 * Shows the payment form for a receiving
	 */
	public function payment_form()
	{
		$data['payment_options'] = $this->Receiving->get_payment_options();
		$data['total'] = $this->receiving_lib->get_total();
		
		// Calculate amount due (total - sum of existing payments)
		$payments = $this->receiving_lib->get_payments();
		$payments_total = 0;
		foreach($payments as $payment) {
			$payments_total += $payment['payment_amount'];
		}
		$data['amount_due'] = $data['total'] - $payments_total;
		
		// Get currency symbol from config
		$data['currency_symbol'] = $this->config->item('currency_symbol');
		
		$this->load->view('receivings/form_payment', $data);
	}
	
	/**
	 * Adds a payment to the receiving
	 */
	public function add_payment()
	{
		$data = array();
		
		// Enhanced detailed logging
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: add_payment() called');
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: POST data: ' . json_encode($_POST));
		
		// Get current payment state before adding new payment
		$current_payments = $this->receiving_lib->get_payments();
		$current_total = $this->receiving_lib->get_total();
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Current receiving total: ' . $current_total);
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Existing payments: ' . json_encode($current_payments));
		
		try {
			// Get payment details from POST
			$payment_type = $this->input->post('payment_type');
			$payment_amount_str = $this->input->post('payment_amount');
			
			log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Raw payment amount input: "' . $payment_amount_str . '"');
			
			// Clean up and validate payment amount
			if(empty($payment_amount_str)) {
				log_message('error', 'DEBUG_RECEIVING_PAYMENT: Empty payment amount');
				$data['error'] = $this->lang->line('common_payment_amount_required');
			} else {
				// Remove currency symbols and formatting
				log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Cleaning payment string: "' . $payment_amount_str . '"');
				$payment_amount_str = str_replace('$', '', $payment_amount_str);
				log_message('debug', 'DEBUG_RECEIVING_PAYMENT: After $ removal: "' . $payment_amount_str . '"');
				$payment_amount_str = str_replace(',', '', $payment_amount_str);
				log_message('debug', 'DEBUG_RECEIVING_PAYMENT: After comma removal: "' . $payment_amount_str . '"');
				$payment_amount = (float)$payment_amount_str;
				
				log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Final parsed payment amount: ' . $payment_amount . ' (type: ' . gettype($payment_amount) . ')');
				
				if($payment_amount <= 0) {
					log_message('error', 'DEBUG_RECEIVING_PAYMENT: Invalid payment amount (zero or negative): ' . $payment_amount);
					$data['error'] = $this->lang->line('common_payment_amount_not_zero');
				} else {
					// Add payment to the receiving
					log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Adding payment: type=' . $payment_type . ', amount=' . $payment_amount);
					
					try {
						$this->receiving_lib->add_payment($payment_type, $payment_amount);
						log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Payment added successfully');
						
						// Get updated payment information
						$data['payments'] = $this->receiving_lib->get_payments();
						log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Updated payments list: ' . json_encode($data['payments']));
						
						$data['payment_summary'] = $this->load->view('receivings/payments_summary', $data, true);
						
						// Calculate payment totals for UI update
						$total = $this->receiving_lib->get_total();
						$payments_total = 0;
						foreach($data['payments'] as $payment) {
							$payments_total += $payment['payment_amount'];
						}
						
						log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Receiving total: ' . $total . ', Payments total: ' . $payments_total);
						
						$data['payments_total_formatted'] = to_currency($payments_total);
						$data['amount_due_formatted'] = to_currency($total - $payments_total);
						$data['success'] = true;
						
						log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Payment successfully processed, remaining amount due: ' . ($total - $payments_total));
					} catch (Exception $e) {
						log_message('error', 'DEBUG_RECEIVING_PAYMENT: Error adding payment to receiving_lib: ' . $e->getMessage());
						$data['error'] = 'Error adding payment: ' . $e->getMessage();
					}
				}
			}
		} catch(Exception $e) {
			log_message('error', 'DEBUG_RECEIVING_PAYMENT: Uncaught exception in add_payment: ' . $e->getMessage());
			$data['error'] = $e->getMessage();
		}
		
		// Log the response data being sent back
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Sending response: ' . json_encode($data));
		
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($data));
	}
	
	/**
	 * Deletes a payment from the receiving
	 */
	public function delete_payment()
	{
		$data = array();
		
		// Get payment_id from POST data
		$payment_id = $this->input->post('payment_id');
		
		// Enhanced logging
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: delete_payment() called for payment_id: ' . $payment_id);
		
		// Get current payments before deletion
		$current_payments = $this->receiving_lib->get_payments();
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Current payments before deletion: ' . json_encode($current_payments));
		
		try {
			// Delete the payment
			$this->receiving_lib->delete_payment($payment_id);
			log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Payment deleted successfully');
			
			// Get updated payment information
			$data['payments'] = $this->receiving_lib->get_payments();
			log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Updated payments after deletion: ' . json_encode($data['payments']));
			
			$data['payment_summary'] = $this->load->view('receivings/payments_summary', $data, true);
			
			// Get payment totals for updating the UI
			$total = $this->receiving_lib->get_total();
			$payments_total = 0;
			foreach($data['payments'] as $payment) {
				$payments_total += $payment['payment_amount'];
			}
			
			log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Receiving total: ' . $total . ', Updated payments total: ' . $payments_total);
			
			$data['payments_total_formatted'] = to_currency($payments_total);
			$data['amount_due_formatted'] = to_currency($total - $payments_total);
			
			$data['success'] = true;
			log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Payment deleted successfully, remaining amount due: ' . ($total - $payments_total));
		} catch (Exception $e) {
			log_message('error', 'DEBUG_RECEIVING_PAYMENT: Error deleting payment: ' . $e->getMessage());
			$data['error'] = 'Error deleting payment: ' . $e->getMessage();
			$data['success'] = false;
		}
		
		// Log response data
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Sending response: ' . json_encode($data));
		
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($data));
	}
	
	/**
	 * Validates a payment amount
	 */
	public function payment_check()
	{
		$payment_amount = $this->input->post('payment_amount');
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: payment_check() called with amount: "' . $payment_amount . '"');
		
		// Clean the payment amount string before parsing
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Cleaning payment string: "' . $payment_amount . '"');
		$payment_amount = str_replace('$', '', $payment_amount);
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: After $ removal: "' . $payment_amount . '"');
		$payment_amount = str_replace(',', '', $payment_amount);
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: After comma removal: "' . $payment_amount . '"');
		
		// Convert to float and check if greater than zero
		$parsed_amount = (float)$payment_amount;
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Parsed float amount: ' . $parsed_amount);
		$valid = $parsed_amount > 0;
		
		log_message('debug', 'DEBUG_RECEIVING_PAYMENT: Validation result: ' . ($valid ? 'valid' : 'invalid'));
		
		$this->output->set_content_type('application/json');
		$this->output->set_output(json_encode($valid));
		return $valid;
	}
}
?>
