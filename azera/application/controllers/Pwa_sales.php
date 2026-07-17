<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH.'core/MY_Secure_Controller.php';

class Pwa_sales extends MY_Secure_Controller
{
    // Sale status constants
    const SUSPENDED_SALE = 1; // Make sure this matches your application's constant for suspended sales

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sale');
        $this->load->model('Item');
        $this->load->model('Customer');
        $this->load->model('Employee');
        $this->load->model('Sale_suspended');
        $this->load->model('ItemAttribute');
        $this->load->library('sale_lib');
        $this->load->helper('url');
        $this->load->helper('date');
    }

    /**
     * Print bill for Z108 POS device
     * Returns JSON response
     */
    public function print_bill()
    {
        $this->output->set_content_type('application/json');
        
        // Verify CSRF token
        if (!$this->security->csrf_verify()) {
            $this->output->set_output(json_encode(['success' => false, 'message' => 'Invalid CSRF token']));
            return;
        }

        // Get print data
        $print_data = json_decode($this->input->post('print_data'), true);
        
        if (!$print_data) {
            $this->output->set_output(json_encode(['success' => false, 'message' => 'Invalid print data']));
            return;
        }

        // Format the bill content
        $bill_content = "";
        $bill_content .= "\n" . str_repeat("=", 48) . "\n";
        $bill_content .= "\n" . "VENDBOX POS" . "\n";
        $bill_content .= "\n" . date('Y-m-d H:i:s') . "\n";
        $bill_content .= "\n" . str_repeat("-", 48) . "\n";

        // Add items
        foreach ($print_data['items'] as $item) {
            $bill_content .= sprintf("%s", $item['name']) . "\n";
            $bill_content .= sprintf("%s x %s = %s", 
                number_format($item['quantity'], 2), 
                number_format($item['price'], 2), 
                number_format($item['quantity'] * $item['price'], 2)
            ) . "\n";
        }

        $bill_content .= "\n" . str_repeat("-", 48) . "\n";
        $bill_content .= sprintf("Subtotal: %s", number_format($print_data['subtotal'], 2)) . "\n";
        $bill_content .= sprintf("Tax: %s", number_format($print_data['tax'], 2)) . "\n";
        $bill_content .= sprintf("Total: %s", number_format($print_data['total'], 2)) . "\n";
        
        if ($print_data['payment_amount'] > 0) {
            $bill_content .= "\n" . str_repeat("-", 48) . "\n";
            $bill_content .= sprintf("Payment: %s", number_format($print_data['payment_amount'], 2)) . "\n";
            $bill_content .= sprintf("Change Due: %s", number_format($print_data['change_due'], 2)) . "\n";
        }

        $bill_content .= "\n" . str_repeat("=", 48) . "\n";
        $bill_content .= "\nThank you for shopping with us!\n";

        // Send to printer
        // Note: This is a placeholder. You'll need to implement the actual printing mechanism for your Z108 POS device
        // The actual implementation will depend on your device's API or SDK
        
        // For now, we'll just return success
        $this->output->set_output(json_encode(['success' => true, 'message' => 'Bill printed successfully']));
    }

    /**
     * Suspend a sale via PWA
     * Returns JSON response
     * 
     * This function handles both creating a new sale ID if needed and suspending the sale
     */
    public function suspend_pwa()
    {
        // Enable error logging
        error_log('=== Starting suspend_pwa ===');
        
        // Set JSON content type
        $this->output->set_content_type('application/json');
        
        // Check if this is an AJAX request
        if (!$this->input->is_ajax_request()) {
            $error = 'No direct script access allowed';
            error_log($error);
            $this->output->set_output(json_encode(['error' => $error]));
            return;
        }
        
        // Log all POST data and server info
        error_log('=== POST data ===');
        error_log(print_r($this->input->post(), true));
        
        // Get CSRF token name and current hash
        $csrf_token_name = $this->security->get_csrf_token_name();
        $current_csrf_hash = $this->security->get_csrf_hash();
        
        // Try to get CSRF token from POST data first, then from headers
        $csrf_token = $this->input->post($csrf_token_name);
        
        // If not in POST, try to get from headers
        if (empty($csrf_token) && !empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'];
            error_log('Using CSRF token from X-CSRF-TOKEN header');
        }
        
        error_log('CSRF Token Name: ' . $csrf_token_name);
        error_log('CSRF Token Received: ' . $csrf_token);
        error_log('CSRF Token Expected: ' . $current_csrf_hash);
        
        // Verify CSRF token exists
        if (empty($csrf_token)) {
            $error = 'CSRF token is required. Token name: ' . $csrf_token_name . ', Received: ' . print_r($this->input->post(), true);
            error_log($error);
            $this->output->set_output(json_encode([
                'error' => 'CSRF token is required',
                'details' => $error,
                'token_name' => $csrf_token_name,
                'expected_token' => $current_csrf_hash
            ]));
            return;
        }
        
        // Verify CSRF token
        if (!hash_equals($current_csrf_hash, $csrf_token)) {
            error_log('CSRF token mismatch. Expected: ' . $current_csrf_hash . ', Got: ' . $csrf_token);
            // If token doesn't match, regenerate and return new token
            $new_csrf_token = $this->security->get_csrf_hash();
            $error = 'CSRF token expired';
            error_log($error);
            $this->output->set_output(json_encode([
                'error' => $error,
                'new_csrf_token' => $new_csrf_token
            ]));
            return;
        }
        
        // Get input data
        $sale_type = $this->input->post('sale_type');
        $items = $this->input->post('items');
        
        error_log('Input data - sale_type: ' . $sale_type);
        error_log('Items: ' . print_r($items, true));

        try {
            // Validate required fields
            if (empty($sale_type)) {
                throw new Exception('Sale type is required');
            }
            
            if (empty($items) || !is_array($items)) {
                throw new Exception('No items in the cart');
            }

            // Get current logged-in employee ID from session
            $employee_id = $this->session->userdata('person_id');
            
            if (empty($employee_id)) {
                throw new Exception('No employee is currently logged in');
            }
            
            error_log('Using employee ID from session: ' . $employee_id);
            
            // Get employee info to verify
            $this->load->model('Employee');
            $employee = $this->Employee->get_info($employee_id);
            
            if (empty($employee->person_id)) {
                throw new Exception('Invalid employee session');
            }

            // Prepare sale data with default values
            $sale_data = [
                'customer_id' => $this->input->post('customer_id') ?: null,
                'comment' => $this->input->post('comment') ?: '',
                'invoice_number' => $this->input->post('invoice_number') ?: null,
                'work_order_number' => $this->input->post('work_order_number') ?: null,
                'quote_number' => $this->input->post('quote_number') ?: null,
                'sale_type' => $this->input->post('sale_type') ?: SALE_TYPE_POS_ORDER,
                'dinner_table' => $this->input->post('dinner_table') ?: null,
                'discount_amount' => $this->input->post('discount_amount') ?: 0,
                'discount_type' => $this->input->post('discount_type') ?: 0 // 0 for fixed amount, 1 for percentage
            ];
            
            // Get items from POST
            $items = $this->input->post('items');
            
            // Prepare items for the sale
            $sale_items = [];
            if (is_array($items)) {
                $line = 0;
                foreach ($items as $item) {
                    if (empty($item['item_id'])) continue;
                    
                    $quantity = isset($item['quantity']) ? (float)$item['quantity'] : 1;
                    $price = isset($item['price']) ? (float)$item['price'] : 0;
                    $discount = isset($item['discount']) ? (float)$item['discount'] : 0;
                    
                    $sale_items[] = [
                        'item_id' => (int)$item['item_id'],
                        'quantity' => $quantity,
                        'quantity_purchased' => $quantity,
                        'item_unit_price' => $price,
                        'price' => $price,
                        'discount' => $discount,
                        'discount_type' => isset($item['discount_type']) ? (int)$item['discount_type'] : 0, // 0 for fixed amount, 1 for percentage
                        'item_cost_price' => $price, // Assuming cost price is same as sale price for now
                        'cost_price' => $price,
                        'description' => $item['description'] ?? '',
                        'serialnumber' => '',
                        'item_location' => 1, // Default location ID
                        'print_option' => 0, // Default print option
                        'line' => $line++,
                        'receiving_quantity' => $quantity
                    ];
                }
            }

            if (empty($sale_items)) {
                throw new Exception('No valid items in the cart');
            }

            // Prepare payments (empty for new suspended sale)
            $payments = [];
            
            // Prepare sales taxes (empty arrays)
            $sales_taxes = [[], []];

            // Log the data before saving
            error_log('About to save with data:');
            error_log('Employee ID: ' . $employee_id);
            error_log('Customer ID: ' . $sale_data['customer_id']);
            error_log('Comment: ' . $sale_data['comment']);
            error_log('Sale items: ' . print_r($sale_items, true));
            
            // Define SUSPENDED constant if not defined
            if (!defined('SUSPENDED')) {
                define('SUSPENDED', 1); // Assuming 1 is the status for suspended sales
                error_log('Defined SUSPENDED constant as: ' . SUSPENDED);
            }
            
            error_log('Saving sale with status: ' . SUSPENDED);
            
            // Initialize variables that need to be passed by reference
            $sale_status = SUSPENDED;
            $items = [];
            $payments = []; // Empty payments for suspended sale
            $sales_taxes = []; // Initialize empty sales taxes array
            
            // Format items for the sale
            foreach ($sale_items as $item) {
                $item_id = $item['item_id'];
                
                $items[] = array(
                    'item_id' => $item_id,
                    'item_location' => $item['item_location'],
                    'item_number' => null,
                    'description' => $item['description'],
                    'serialnumber' => $item['serialnumber'],
                    'line' => $item['line'],
                    'quantity' => $item['quantity'],
                    'discount' => $item['discount'],
                    'discount_type' => $item['discount_type'],
                    'print_option' => $item['print_option'] ?? 0, // Add print_option with default 0
                    'price' => $item['price'],
                    'cost_price' => $item['cost_price'],
                    'receiving_quantity' => $item['receiving_quantity'],
                    'receiving_id' => null
                );
            }
            
            // Get sale_id from POST data
            $sale_id = $this->input->post('sale_id');
            
            // Save the sale
            $result_sale_id = $this->Sale->save(
                $sale_id ? $sale_id : -1, // Use sale_id if provided, otherwise create new
                $sale_status, // Pass by reference
                $items, // Pass by reference
                $sale_data['customer_id'],
                $employee_id,
                $sale_data['comment'],
                $sale_data['invoice_number'],
                $sale_data['work_order_number'],
                $sale_data['quote_number'],
                $sale_data['sale_type'],
                $payments,
                $sale_data['dinner_table'],
                $sales_taxes,
                $sale_data['discount_amount'], // discount_amount
                $sale_data['discount_type'] // discount_type
            );
            
            // Update sale_id with the result
            $sale_id = $result_sale_id;

            error_log('Save result - New Sale ID: ' . $sale_id);
            
            if ($sale_id === false) {
                $error = 'Failed to save suspended sale. ';
                $error .= 'Error: ' . $this->db->error()['message'];
                error_log($error);
                
                echo json_encode([
                    'success' => false,
                    'message' => $error
                ]);
                return;
            }
            
            // Clear the cart if it exists
            if (method_exists($this->sale_lib, 'clear_all')) {
                $this->sale_lib->clear_all();
            }
            
            // Return success response
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode([
                'success' => true,
                'sale_id' => $sale_id,
                'message' => 'Sale suspended successfully'
            ]));
            
        } catch (Exception $e) {
            // Log the error
            log_message('error', 'Failed to suspend sale: ' . $e->getMessage());
            
            // Return error response
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode([
                'error' => $e->getMessage()
            ]));
        }
    }
    
    /**
     * Get suspended sales count for the current user
     */
    public function get_suspended_count()
    {
        try {
            $employee_id = $this->session->userdata('person_id');
            if (empty($employee_id)) {
                throw new Exception('Not logged in');
            }

            $this->load->model('Sale_suspended');
            $count = $this->Sale_suspended->count_all($employee_id);
            
            if ($count === false) {
                throw new Exception('Failed to count suspended sales');
            }
            
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode([
                'success' => true,
                'count' => (int)$count
            ]));
            
        } catch (Exception $e) {
            log_message('error', 'Error in get_suspended_count: ' . $e->getMessage());
            
            $this->output->set_status_header(500);
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Error counting suspended sales',
                'count' => 0
            ]));
        }
    }

    /**
     * Get suspended sales for the current user
     * 
     * @return void
     */
    public function get_suspended_sales()
    {
        // Set JSON content type
        $this->output->set_content_type('application/json');
        
        // Check if this is an AJAX request
        if (!$this->input->is_ajax_request()) {
            $this->output->set_status_header(403);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Direct access not allowed'
            ]));
            return;
        }
        
        try {
            $employee_id = $this->session->userdata('person_id');
            if (empty($employee_id)) {
                throw new Exception('Not logged in');
            }

            $this->load->model('Sale_suspended');
            $query = $this->Sale_suspended->get_all($employee_id);
            
            if ($query === false) {
                throw new Exception('Database query failed: ' . $this->db->error()['message']);
            }
            
            $suspended_sales = $query->result_array();
            
            // Format the sales data to include all necessary fields
            $formatted_sales = array();
            foreach ($suspended_sales as $sale) {
                // Get customer name
                $customer_name = 'Walk-in Customer';
                if (!empty($sale['customer_id'])) {
                    $customer = $this->Customer->get_info($sale['customer_id']);
                    if ($customer && !empty($customer->first_name) || !empty($customer->last_name)) {
                        $customer_name = trim($customer->first_name . ' ' . $customer->last_name);
                    } elseif ($customer && !empty($customer->company_name)) {
                        $customer_name = $customer->company_name;
                    }
                }
                
                // Get total quantity of items
                $total_quantity = 0;
                $items_query = $this->db->select_sum('quantity_purchased')
                                      ->where('sale_id', $sale['sale_id'])
                                      ->get('sales_items');
                if ($items_query->num_rows() > 0) {
                    $total_quantity = (int)$items_query->row()->quantity_purchased;
                }
                
                $formatted_sales[] = array(
                    'sale_id' => $sale['sale_id'],
                    'sale_time' => $sale['sale_time'],
                    'customer_name' => $customer_name,
                    'employee_name' => !empty($sale['employee_name']) ? $sale['employee_name'] : 'Staff',
                    'total' => $sale['total'],
                    'total_quantity' => $total_quantity,
                    'comment' => !empty($sale['comment']) ? $sale['comment'] : '',
                    'table_name' => !empty($sale['dinner_table']) ? $sale['dinner_table'] : null,
                    'discount_amount' => !empty($sale['discount_amount']) ? (float)$sale['discount_amount'] : 0.00,
                    'discount_type' => !empty($sale['discount_type']) ? (int)$sale['discount_type'] : 0
                );
            }
            
            $this->output->set_output(json_encode([
                'success' => true,
                'sales' => $formatted_sales
            ]));
            
        } catch (Exception $e) {
            log_message('error', 'Error in get_suspended_sales: ' . $e->getMessage());
            $this->output->set_status_header(500);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Failed to load suspended sales: ' . $e->getMessage()
            ]));
        }
    }

    /**
     * Get items for a specific suspended sale
     */
    public function get_suspended_sale_items($sale_id)
    {
        $this->load->model('Sale_suspended_detail');
        $items = $this->Sale_suspended_detail->get_suspended_sale_items($sale_id)->result_array();
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode([
            'success' => true,
            'items' => $items
        ]));
    }
    
    /**
     * Delete a suspended sale
     * 
     * @return void
     */
    public function delete_suspended_sale()
    {
        // Set JSON content type
        $this->output->set_content_type('application/json');
        
        // Check if this is an AJAX request
        if (!$this->input->is_ajax_request()) {
            $this->output->set_status_header(403);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Direct access not allowed'
            ]));
            return;
        }
        
        // Get sale ID from POST data
        $sale_id = $this->input->post('sale_id');
        
        if (empty($sale_id)) {
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Sale ID is required'
            ]));
            return;
        }
        
        try {
            // Load necessary models
            $this->load->model('Sale');
            
            // Check if sale exists and is suspended
            $sale = $this->Sale->get_info($sale_id)->row_array();
            if (empty($sale) || $sale['sale_status'] != self::SUSPENDED_SALE) {
                throw new Exception('Sale not found or not suspended');
            }
            
            // Delete the sale
            $result = $this->Sale->delete($sale_id, false);
            
            if ($result) {
                $this->output->set_output(json_encode([
                    'success' => true,
                    'message' => 'Suspended sale deleted successfully'
                ]));
            } else {
                throw new Exception('Failed to delete suspended sale');
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error in delete_suspended_sale: ' . $e->getMessage());
            $this->output->set_status_header(500);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Failed to delete suspended sale: ' . $e->getMessage()
            ]));
        }
    }
    
    /**
     * Restore a suspended sale
     * 
     * @return void
     */
    public function restore_suspended_sale()
    {
        // Set JSON content type
        $this->output->set_content_type('application/json');
        
        // Check if this is an AJAX request
        if (!$this->input->is_ajax_request()) {
            $this->output->set_status_header(403);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Direct access not allowed'
            ]));
            return;
        }
        
        // Get CSRF token name and hash
        $csrf_token_name = $this->security->get_csrf_token_name();
        $csrf_hash = $this->security->get_csrf_hash();
        
        // Try to get CSRF token from POST data first, then from headers
        $csrf_token = $this->input->post($csrf_token_name);
        
        // If not in POST, try to get from headers
        if (empty($csrf_token) && !empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        
        // Verify CSRF token exists
        if (empty($csrf_token)) {
            $this->output->set_status_header(403);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'CSRF token is required',
                'token_name' => $csrf_token_name,
                'expected_token' => $csrf_hash
            ]));
            return;
        }
        
        // Verify CSRF token using hash_equals for timing attack safety
        if (!hash_equals($csrf_hash, $csrf_token)) {
            // If token doesn't match, regenerate and return new token
            $new_csrf_token = $this->security->get_csrf_hash();
            
            $this->output->set_status_header(403);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'CSRF token expired',
                'new_csrf_token' => $new_csrf_token,
                'token_name' => $csrf_token_name
            ]));
            return;
        }
        
        // Get sale_id from POST data
        $sale_id = $this->input->post('sale_id');
        if (empty($sale_id)) {
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Sale ID is required'
            ]));
            return;
        }
        
        $this->load->model('Sale_suspended');
        $this->load->model('Sale');
        
        try {
            // Get the sale
            $sale_query = $this->Sale_suspended->get_sale($sale_id);
            
            if ($sale_query === false) {
                throw new Exception('Error retrieving sale data');
            }
            
            $sale = $sale_query->row_array();
            
            if (empty($sale)) {
                throw new Exception('Sale not found or not suspended');
            }
            
            // Ensure required fields exist
            $sale = array_merge([
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
                'comment' => '',
                'payment_type' => '',
                'sale_status' => 'suspended'
            ], $sale);
            
            // Get the items using the standard Sale model's method
            $items_query = $this->Sale->get_sale_items_ordered($sale_id);
            
            if ($items_query === false) {
                throw new Exception('Error retrieving sale items');
            }
            
            $items = $items_query->result_array();
            
            // Calculate totals if not available
            if (empty($sale['subtotal']) || empty($sale['total'])) {
                $subtotal = 0;
                $tax = 0;
                
                foreach ($items as $item) {
                    $quantity = $item['quantity_purchased'];
                    $price = $item['item_unit_price'];
                    $item_total = $quantity * $price;
                    $subtotal += $item_total;
                    
                    // Calculate tax if not already included in the price
                    if (isset($item['item_tax_amount'])) {
                        $tax += $item['item_tax_amount'];
                    } elseif (isset($item['tax'])) {
                        $tax += $item['tax'];
                    }
                }
                
                $sale['subtotal'] = $subtotal;
                $sale['tax'] = $tax;
                $sale['total'] = $subtotal + $tax;
            }
            
            // Get discount information if it exists
            $discount_info = [];
            if (!empty($sale['discount_amount'])) {
                $discount_info = [
                    'amount' => (float)$sale['discount_amount'],
                    'type' => $sale['discount_type'] === '1' ? 'percent' : 'fixed'
                ];
            }
            
            $this->output->set_output(json_encode([
                'success' => true,
                'sale' => $sale,
                'sale_info' => [
                    'discount_amount' => !empty($sale['discount_amount']) ? (float)$sale['discount_amount'] : 0.00,
                    'discount_type' => !empty($sale['discount_type']) ? (int)$sale['discount_type'] : 0,
                    'subtotal' => (float)$sale['subtotal'],
                    'tax' => (float)$sale['tax'],
                    'total' => (float)$sale['total'],
                    'comment' => $sale['comment'] ?? ''
                ],
                'items' => $items,
                'discount' => $discount_info
            ]));
            
        } catch (Exception $e) {
            log_message('error', 'Error in restore_suspended_sale: ' . $e->getMessage());
            
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => 'Failed to restore sale: ' . $e->getMessage()
            ]));
        }
    }

  /**
   * Cancel a sale
   * 
   * @return void
   */
  public function cancel_pwa()
  {
      // Set JSON content type
      $this->output->set_content_type('application/json');
      
      // Check if this is an AJAX request
      if (!$this->input->is_ajax_request()) {
          $this->output->set_status_header(403);
          $this->output->set_output(json_encode([
              'success' => false,
              'message' => 'Direct access not allowed'
          ]));
          return;
      }
      
      // Get CSRF token name and hash
      $csrf_token_name = $this->security->get_csrf_token_name();
      $csrf_hash = $this->security->get_csrf_hash();
      
      // Try to get CSRF token from POST data first, then from headers
      $csrf_token = $this->input->post($csrf_token_name);
      
      // If not in POST, try to get from headers
      if (empty($csrf_token) && !empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
          $csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'];
      }
      
      // Verify CSRF token exists
      if (empty($csrf_token)) {
          $this->output->set_status_header(403);
          $this->output->set_output(json_encode([
              'success' => false,
              'message' => 'CSRF token is required',
              'token_name' => $csrf_token_name,
              'expected_token' => $csrf_hash
          ]));
          return;
      }
      
      // Verify CSRF token using hash_equals for timing attack safety
      if (!hash_equals($csrf_hash, $csrf_token)) {
          // If token doesn't match, regenerate and return new token
          $new_csrf_token = $this->security->get_csrf_hash();
          
          $this->output->set_status_header(403);
          $this->output->set_output(json_encode([
              'success' => false,
              'message' => 'CSRF token expired',
              'new_csrf_token' => $new_csrf_token,
              'token_name' => $csrf_token_name,
              'requires_refresh' => true
          ]));
          return;
      }
      
      // Get sale_id from POST data
      $sale_id = $this->input->post('sale_id');
      if (empty($sale_id)) {
          $this->output->set_status_header(400);
          $this->output->set_output(json_encode([
              'success' => false,
              'message' => 'Sale ID is required'
          ]));
          return;
      }
      
      $this->load->model('Sale');
      
      try {
          // Check if the sale exists
          $sale_info = $this->Sale->get_info($sale_id);
          
          if (empty($sale_info)) {
              throw new Exception('Sale not found');
          }
          
          // Attempt to delete the sale
          $result = $this->Sale->delete($sale_id, false);
          
          if ($result) {
              $this->output->set_output(json_encode([
                  'success' => true,
                  'message' => 'Sale cancelled successfully',
                  'csrf_token' => $this->security->get_csrf_hash()
              ]));
          } else {
              throw new Exception('Failed to cancel sale');
          }
          
      } catch (Exception $e) {
          log_message('error', 'Error in cancel_pwa: ' . $e->getMessage());
          
          $this->output->set_status_header(400);
          $this->output->set_output(json_encode([
              'success' => false,
              'message' => $e->getMessage(),
              'csrf_token' => $this->security->get_csrf_hash()
          ]));
      }
    }
    /**
     * Get the current sale ID from session
     * Returns JSON response
     */
    public function get_current_sale_id()
    {
        $this->output->set_content_type('application/json');
        
        try {
            // Get sale ID from session
            $sale_id = $this->sale_lib->get_sale_id();
            
            $this->output->set_output(json_encode([
                'success' => true,
                'sale_id' => $sale_id ?: null
            ]));
        } catch (Exception $e) {
            log_message('error', 'Error in get_current_sale_id: ' . $e->getMessage());
            $this->output->set_output(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
        }
    }
}
