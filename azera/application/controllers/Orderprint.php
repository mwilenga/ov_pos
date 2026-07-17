<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'core/MY_Secure_Controller.php';

class Order_print extends MY_Secure_Controller
{
	public function __construct()
	{
		parent::__construct('sales'); // Use the same module ID as Sales
		$this->load->library('sale_lib');
		$this->load->library('barcode_lib');
	}
	
	/**
	 * View and print a sales order
	 * This is a dedicated controller to avoid routing conflicts
	 */
	public function index($sale_id = NULL)
	{
		// Get sale_id from URL parameter or POST/GET
		if($sale_id === NULL)
		{
			$sale_id = $this->input->get_post('sale_id');
		}
		
		// Check if we have a sale ID
		if(empty($sale_id))
		{
			$this->session->set_flashdata('error', $this->lang->line('sales_no_order_found'));
			redirect('sales');
			return;
		}
		
		// Load the Sale model if not already loaded
		if(!isset($this->Sale))
		{
			$this->load->model('Sale');
		}
		
		// Get sale information
		$sale_info = $this->Sale->get_info($sale_id)->row_array();
		
		// Verify this is a sales order (sale_type = 5)
		if(empty($sale_info) || !isset($sale_info['sale_type']) || $sale_info['sale_type'] != 5)
		{
			$this->session->set_flashdata('error', $this->lang->line('sales_no_order_found'));
			redirect('sales');
			return;
		}
		
		// Load the sales data
		$data = $this->_load_sale_data($sale_id);
		$data['receipt_title'] = $this->lang->line('sales_order');
		$data['print_after_sale'] = false;
		$data['sale_id'] = $sale_id;
		$data['sale_type'] = $sale_info['sale_type'];
		
		// Load the order view
		$this->load->view('sales/order', $data);
		$this->sale_lib->clear_all();
	}
	
	/**
	 * Helper function to load sale data
	 * Copied from Sales controller
	 */
	private function _load_sale_data($sale_id)
	{
		// This method needs to be reimplemented from Sales controller
		$this->load->model('Sale');
		$sale_info = $this->Sale->get_info($sale_id)->row_array();
		$this->load->model('Customer');
		$customer_info = $this->Customer->get_info($sale_info['customer_id']);
		$this->load->model('Supplier');
		$supplier_info = $this->Supplier->get_info($sale_info['supplier_id']);
		$this->load->model('Tax');
		$tax_info = $this->Tax->get_info($sale_info['sale_id']);
		$data = array();
		
		$data['tax_excluded_subtotal'] = $this->sale_lib->get_subtotal(TRUE);
		
		if($this->config->item('invoice_enable') == '0')
		{
			$data['error'] = $this->lang->line('sales_invoice_enable');
		}
		else
		{
			$data['barcode'] = $this->barcode_lib->generate_receipt_barcode($sale_info['sale_id']);
			$data['sale_info'] = $sale_info;
			$data['tax_info'] = $tax_info;
			$data['sales_items'] = $this->Sale->get_sale_items($sale_info['sale_id'])->result_array();
			$data['sales_payments'] = $this->Sale->get_sale_payments($sale_info['sale_id'])->result_array();
			$data['sales_taxes'] = $this->Sale->get_sale_taxes($sale_info['sale_id'])->result_array();
			
			$data['sales_tables'] = array();
			$data['sales_tickets'] = array();
			
			$data['customer_info'] = $customer_info;
			$data['supplier_info'] = $supplier_info;
			
			$data['is_quote'] = $sale_info['quote_number'] != NULL;
			$data['quote_number'] = $sale_info['quote_number'];
			
			$data['company_info'] = array(
				'company' => $this->config->item('company'),
				'address' => $this->config->item('address'),
				'phone' => $this->config->item('phone'),
				'tax_id' => $this->config->item('tax_id')
			);
			
			$data['receipt_title'] = $this->lang->line('sales_receipt');
			$data['transaction_time'] = date($this->config->item('dateformat') . ' ' . 
				$this->config->item('timeformat'), strtotime($sale_info['sale_time']));
			$data['transaction_date'] = date($this->config->item('dateformat'), strtotime($sale_info['sale_time']));
			$data['show_stock_locations'] = $this->Stock_location->show_locations('sales');
			$data['comment'] = $sale_info['comment'];
			$data['reference'] = $sale_info['reference'];
			$data['cash_rounding'] = $this->session->userdata('cash_rounding');
		}

		return $data;
	}
}
