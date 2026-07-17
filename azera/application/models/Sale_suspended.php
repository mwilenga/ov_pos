<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sale_suspended extends CI_Model {
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Count all suspended sales for an employee
     * @param int $employee_id
     * @return int
     */
    public function count_all($employee_id) {
        try {
            // First, check the structure of the sales table
            $fields = $this->db->list_fields('sales');
            
            $this->db->where('employee_id', $employee_id);
            
            // Use sale_status = 1 to identify suspended sales
            $this->db->where('sale_status', 1);
            log_message('debug', 'Using sale_status = 1 to identify suspended sales');
            
            $count = $this->db->count_all_results('sales');
            
            if ($this->db->error()['code'] !== 0) {
                log_message('error', 'Database error in count_all: ' . print_r($this->db->error(), true));
                return false;
            }
            
            return $count;
            
        } catch (Exception $e) {
            log_message('error', 'Exception in count_all: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all suspended sales for an employee
     * @param int $employee_id
     * @return CI_DB_result
     */
    public function get_all($employee_id) {
        try {
            // First, let's check the structure of the sales table
            $fields = $this->db->list_fields('sales');
            log_message('debug', 'Sales table fields: ' . print_r($fields, true));
            
            // Define all possible fields with their default values
            $possible_fields = [
                'sale_id' => 's.sale_id',
                'sale_time' => 's.sale_time',
                'comment' => 's.comment',
                'invoice_number' => 's.invoice_number',
                'quote_number' => 's.quote_number',
                'work_order_number' => 's.work_order_number',
                'customer_id' => 's.customer_id',
                'employee_id' => 's.employee_id',
                'payment_type' => 's.payment_type',
                'sale_status' => 's.sale_status',
                'suspended' => 's.suspended',
                'sale_type' => 's.sale_type', // Explicitly include sale_type for order detection
                'subtotal' => '0 as subtotal',
                'tax' => '0 as tax',
                'total' => '0 as total'
            ];
            
            // Always force include sale_type field
            $fields[] = 'sale_type';
            
            // Build the select fields based on what's available in the database
            $select_fields = [];
            
            // Add fields that exist in the database
            foreach ($possible_fields as $field => $select) {
                if (in_array($field, $fields)) {
                    $select_fields[] = 's.' . $field;
                } elseif (strpos($select, ' as ') !== false) {
                    $select_fields[] = $select; // Keep the alias for calculated fields
                }
            }
            
            // Always add customer info
            $select_fields[] = 'c.person_id as customer_id';
            $select_fields[] = 'CONCAT(c.first_name, " ", c.last_name) as customer_name';
            
            // Add total calculation
            $select_fields[] = '(SELECT SUM(quantity_purchased * item_unit_price) FROM ' . $this->db->dbprefix('sales_items') . ' WHERE sale_id = s.sale_id) as total';
            
            $this->db->select(implode(', ', $select_fields), false);
            $this->db->from('sales s');
            $this->db->join('people c', 'c.person_id = s.customer_id', 'left');
            $this->db->where('s.employee_id', $employee_id);
            
            // Use sale_status = 1 to identify suspended sales
            $this->db->where('s.sale_status', 1);
            log_message('debug', 'Using sale_status = 1 to identify suspended sales');
            
            $this->db->order_by('s.sale_time', 'desc');
            
            $query = $this->db->get();
            
            if ($this->db->error()['code'] !== 0) {
                log_message('error', 'Database error in get_all: ' . print_r($this->db->error(), true));
                return false;
            }
            
            return $query;
            
        } catch (Exception $e) {
            log_message('error', 'Exception in get_all: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get suspended sale by ID
     * @param int $sale_id
     * @return CI_DB_result
     */
    public function get_sale($sale_id) {
        try {
            // First, get the structure of the sales table
            $fields = $this->db->list_fields('sales');
            
            // Define all possible fields with their default values
            $possible_fields = [
                'sale_id' => 'sale_id',
                'sale_time' => 'sale_time',
                'comment' => 'comment',
                'invoice_number' => 'invoice_number',
                'quote_number' => 'quote_number',
                'work_order_number' => 'work_order_number',
                'customer_id' => 'customer_id',
                'employee_id' => 'employee_id',
                'payment_type' => 'payment_type',
                'sale_status' => 'sale_status',
                'suspended' => 'suspended',
                'sale_type' => 'sale_type', // Explicitly include sale_type for order detection
                'subtotal' => '0 as subtotal',
                'tax' => '0 as tax',
                'total' => '0 as total',
                'discount_amount' => '0 as discount_amount',
                'discount_type' => '0 as discount_type',
            ];
            
            // Always force include sale_type field regardless of what's in the database
            // This ensures we can properly detect sales orders
            $fields[] = 'sale_type';
            
            // Build the select fields based on what's available in the database
            $select_fields = [];
            
            // Add fields that exist in the database
            foreach ($possible_fields as $field => $select) {
                if (in_array($field, $fields)) {
                    $select_fields[] = $field;
                } elseif (strpos($select, ' as ') !== false) {
                    $select_fields[] = $select; // Keep the alias for calculated fields
                }
            }
            
            $this->db->select(implode(', ', $select_fields));
            $this->db->from('sales');
            $this->db->where('sale_id', $sale_id);
            
            // Use sale_status = 1 to identify suspended sales
            $this->db->where('sale_status', 1);
            log_message('debug', 'Using sale_status = 1 to identify suspended sales');
            
            $query = $this->db->get();
            
            if ($this->db->error()['code'] !== 0) {
                log_message('error', 'Database error in get_sale: ' . print_r($this->db->error(), true));
                return false;
            }
            
            return $query;
            
        } catch (Exception $e) {
            log_message('error', 'Exception in get_sale: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a suspended sale
     * @param int $sale_id
     * @return bool
     */
    public function delete($sale_id) {
        $this->db->where('sale_id', $sale_id);
        $this->db->where('sale_status', 1); // Ensure it's a suspended sale
        return $this->db->delete('sales');
    }
}
