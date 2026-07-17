<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once("Summary_report.php");

class Summary_payables extends Summary_report
{
    protected function _get_data_columns()
    {
        return array(
            array('supplier_name' => $this->lang->line('reports_supplier')),
            array('receiving_id' => $this->lang->line('receivings_id')),
            array('receiving_time' => $this->lang->line('receivings_date'), 'sort_column' => 'receiving_time'),
            array('received_by' => $this->lang->line('reports_employee')),
            array('total_amount' => $this->lang->line('sales_amount_due'), 'sorter' => 'number_sorter'),
            array('amount_paid' => $this->lang->line('sales_amount_tendered'), 'sorter' => 'number_sorter'),
            array('balance_due' => $this->lang->line('sales_balance_due'), 'sorter' => 'number_sorter'),
            array('payment_status' => $this->lang->line('sales_payment_status'))
        );
    }

    /**
     * Implementation of _select from Summary_report base class
     */
    protected function _select(array $inputs)
    {
        // Simplified select that avoids complex aggregations
        $this->db->select(
            "CONCAT(IFNULL(people.first_name, 'Unknown'), ' ', IFNULL(people.last_name, ''), ' (', IFNULL(suppliers.company_name, ''), ')') as supplier_name,
             receivings.receiving_id as receiving_id,
             receivings.receiving_time as receiving_time,
             CONCAT(IFNULL(emp.first_name, 'Unknown'), ' ', IFNULL(emp.last_name, '')) as received_by,
             SUM(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity) as total_amount,
             IFNULL(payment_sum.total_paid, 0) as amount_paid,
             (SUM(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity) - IFNULL(payment_sum.total_paid, 0)) as balance_due,
             IF((SUM(receivings_items.item_unit_price * receivings_items.quantity_purchased * receivings_items.receiving_quantity) - IFNULL(payment_sum.total_paid, 0)) <= 0, '" . $this->lang->line('sales_paid') . "', '" . $this->lang->line('sales_due') . "') as payment_status"
        );
        
        log_message('debug', 'Summary_payables _select: Simplified query being built');
    }
    
    /**
     * Implementation of _from for Summary_report base class
     */
    protected function _from()
    {
        // Main table
        $this->db->from('receivings');
        
        // Join to receivings_items for totals
        $this->db->join('receivings_items', 'receivings.receiving_id = receivings_items.receiving_id');
        
        // Join to get supplier info
        $this->db->join('people', 'receivings.supplier_id = people.person_id', 'left');
        $this->db->join('suppliers', 'receivings.supplier_id = suppliers.person_id', 'left');
        
        // Join to get employee info
        $this->db->join('people as emp', 'receivings.employee_id = emp.person_id', 'left');
        
        // Join to get payment info (subquery)
        // First check if the tables exist to avoid SQL errors
        if ($this->db->table_exists('receivings_payments_map') && $this->db->table_exists('payments')) {
            $this->db->join('(SELECT 
                    receivings_payments_map.receiving_id, 
                    SUM(payments.payment_amount) as total_paid
                  FROM ' . $this->db->dbprefix('receivings_payments_map') . ' as receivings_payments_map
                  JOIN ' . $this->db->dbprefix('payments') . ' as payments 
                    ON payments.payment_id = receivings_payments_map.payment_id
                  GROUP BY receivings_payments_map.receiving_id
                 ) as payment_sum', 'receivings.receiving_id = payment_sum.receiving_id', 'left');
        } else {
            // If tables don't exist, create a dummy subquery to avoid SQL errors
            $this->db->join('(SELECT 
                    NULL as receiving_id, 
                    0 as total_paid
                 ) as payment_sum', 'receivings.receiving_id = payment_sum.receiving_id', 'left');
            log_message('debug', 'Summary_payables _from: Using dummy payment_sum because tables do not exist');
        }
             
        log_message('debug', 'Summary_payables _from: Joins configured');
    }
    
    /**
     * Implementation of _where for Summary_report base class
     */
    protected function _where(array $inputs)
    {
        // Note: We've moved the balance due filter to a post-query filter in getData to avoid SQL errors
        
        // Filter by date range if provided
        if(!empty($inputs['start_date']) && !empty($inputs['end_date']))
        {
            $this->db->where('DATE(receivings.receiving_time) >=', $inputs['start_date']);
            $this->db->where('DATE(receivings.receiving_time) <=', $inputs['end_date']);
            log_message('debug', 'Summary_payables _where: Date range filter applied');
        }
        
        // Filter by receiving_status if the field exists
        if ($this->db->field_exists('receiving_status', 'receivings')) {
            $this->db->where('receivings.receiving_status', 'received');
            log_message('debug', 'Summary_payables _where: Status filter applied');
        }
        
        // Add debugging to see the final SQL query
        log_message('debug', 'FINAL SQL QUERY: ' . $this->db->get_compiled_select('', false));
    }
    
    /**
     * Implementation of _group_order for Summary_report base class
     */
    protected function _group_order()
    {
        // Simplified GROUP BY to avoid SQL errors
        $this->db->group_by('receivings.receiving_id');
        
        // Order by receiving time descending (most recent first)
        $this->db->order_by('receivings.receiving_time', 'desc');
        
        log_message('debug', 'Summary_payables _group_order: Simplified GROUP BY and order set');
    }
    
    /**
     * Override getData to implement a completely custom query execution
     * This matches the dashboard widget's calculation exactly
     * Based on Dashboard::_get_total_payables implementation
     */
    public function getData(array $inputs)
    {
        log_message('debug', 'Summary_payables getData: Running dashboard-aligned implementation');
        
        try {
            // Create safe query with table prefixes - exactly like Dashboard::_get_total_payables
            $receivings_table = $this->db->dbprefix('receivings');
            $receivings_items_table = $this->db->dbprefix('receivings_items');
            $payments_table = $this->db->dbprefix('payments');
            $receivings_payments_map_table = $this->db->dbprefix('receivings_payments_map');
            
            // First get receiving IDs that match our criteria
            $sql = "SELECT 
                      r.receiving_id,
                      CASE 
                        WHEN people.first_name IS NULL THEN 'Unknown Supplier' 
                        ELSE CONCAT(people.first_name, ' ', IFNULL(people.last_name, ''), ' (', IFNULL(suppliers.company_name, ''), ')')
                      END as supplier_name,
                      r.receiving_time as receiving_time,
                      CASE 
                        WHEN emp.first_name IS NULL THEN 'Unknown Employee' 
                        ELSE CONCAT(emp.first_name, ' ', IFNULL(emp.last_name, ''))
                      END as received_by,
                      receiving_totals.total as total_amount,
                      IFNULL(payment_sum.total_paid, 0) as amount_paid,
                      (receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) as balance_due,
                      CASE
                        WHEN (receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) <= 0 THEN '{$this->lang->line('sales_paid')}'
                        ELSE '{$this->lang->line('sales_due')}'
                      END as payment_status
                   FROM (
                       SELECT r.receiving_id, 
                              SUM(ri.item_unit_price * ri.quantity_purchased * ri.receiving_quantity) as total
                       FROM {$receivings_table} r
                       JOIN {$receivings_items_table} ri ON r.receiving_id = ri.receiving_id
                       GROUP BY r.receiving_id
                   ) receiving_totals
                   JOIN {$receivings_table} r ON r.receiving_id = receiving_totals.receiving_id
                   LEFT JOIN {$this->db->dbprefix('people')} people ON r.supplier_id = people.person_id
                   LEFT JOIN {$this->db->dbprefix('suppliers')} suppliers ON r.supplier_id = suppliers.person_id
                   LEFT JOIN {$this->db->dbprefix('people')} emp ON r.employee_id = emp.person_id
                   LEFT JOIN (
                       SELECT rpm.receiving_id, SUM(p.payment_amount) as total_paid
                       FROM {$receivings_payments_map_table} rpm
                       JOIN {$payments_table} p ON p.payment_id = rpm.payment_id
                       GROUP BY rpm.receiving_id
                   ) payment_sum ON receiving_totals.receiving_id = payment_sum.receiving_id
                 WHERE (receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) > 0";
            
            // Filter by receiving_status if applicable
            if ($this->db->field_exists('receiving_status', 'receivings')) {
                $sql .= " AND r.receiving_status = 'received'";
            }
            
            // Apply date range filter if provided
            $params = array();
            if(!empty($inputs['start_date']) && !empty($inputs['end_date']))
            {
                $sql .= " AND DATE(r.receiving_time) >= ? AND DATE(r.receiving_time) <= ?";
                $params[] = $inputs['start_date'];
                $params[] = $inputs['end_date'];
            }
            
            // Order by most recent receivings first
            $sql .= " ORDER BY r.receiving_time DESC";
            
            log_message('debug', 'Summary_payables getData - Final SQL: ' . $sql);
            log_message('debug', 'Summary_payables getData - Params: ' . print_r($params, true));
            
            // Execute query
            $query = $this->db->query($sql, $params);
            
            if ($this->db->error()['code']) {
                $error = $this->db->error();
                log_message('error', 'Summary_payables getData - Database error: ' . $error['message']);
                return array(); // Return empty array on error
            }
            
            // Get the results as an array
            $result = $query->result_array();
            log_message('debug', 'Summary_payables getData - Result count: ' . count($result));
            
            return $result;
            
        } catch (Exception $e) {
            log_message('error', 'Summary_payables getData - Error: ' . $e->getMessage());
            log_message('error', 'Summary_payables getData - Stack trace: ' . $e->getTraceAsString());
            return array(); // Return empty array on error
        }
    }
    
    /**
     * Implementation of getSummaryData for account payables report
     * This matches the dashboard widget's calculation exactly
     * Based on Dashboard::_get_total_payables implementation
     */
    public function getSummaryData(array $inputs)
    {
        log_message('debug', 'Summary_payables getSummaryData: Running dashboard-aligned implementation');
        
        try {
            // Create safe query with table prefixes - exactly like Dashboard::_get_total_payables
            $receivings_table = $this->db->dbprefix('receivings');
            $receivings_items_table = $this->db->dbprefix('receivings_items');
            $payments_table = $this->db->dbprefix('payments');
            $receivings_payments_map_table = $this->db->dbprefix('receivings_payments_map');
            
            // Build the query manually to ensure proper table prefixing
            $sql = "SELECT 
                      COUNT(DISTINCT r.receiving_id) as total_receivings,
                      SUM(receiving_totals.total) as total_amount,
                      SUM(IFNULL(payment_sum.total_paid, 0)) as total_paid,
                      SUM(receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) as total_balance_due
                   FROM (
                       SELECT r.receiving_id, 
                              SUM(ri.item_unit_price * ri.quantity_purchased * ri.receiving_quantity) as total
                       FROM {$receivings_table} r
                       JOIN {$receivings_items_table} ri ON r.receiving_id = ri.receiving_id
                       GROUP BY r.receiving_id
                   ) receiving_totals
                   JOIN {$receivings_table} r ON r.receiving_id = receiving_totals.receiving_id
                   LEFT JOIN (
                       SELECT rpm.receiving_id, SUM(p.payment_amount) as total_paid
                       FROM {$receivings_payments_map_table} rpm
                       JOIN {$payments_table} p ON p.payment_id = rpm.payment_id
                       GROUP BY rpm.receiving_id
                   ) payment_sum ON receiving_totals.receiving_id = payment_sum.receiving_id
                   WHERE (receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) > 0";
            
            // Filter by receiving_status if applicable
            if ($this->db->field_exists('receiving_status', 'receivings')) {
                $sql .= " AND r.receiving_status = 'received'";
            }
            
            // Apply date range filter if provided
            $params = array();
            if(!empty($inputs['start_date']) && !empty($inputs['end_date']))
            {
                $sql .= " AND DATE(r.receiving_time) >= ? AND DATE(r.receiving_time) <= ?";
                $params[] = $inputs['start_date'];
                $params[] = $inputs['end_date'];
            }
            
            log_message('debug', 'Summary_payables getSummaryData - Final SQL: ' . $sql);
            log_message('debug', 'Summary_payables getSummaryData - Params: ' . print_r($params, true));
            
            $query = $this->db->query($sql, $params);
            
            if ($this->db->error()['code']) {
                $error = $this->db->error();
                log_message('error', 'Summary_payables getSummaryData - Database error: ' . $error['message']);
                return array(
                    'total_receivings' => 0,
                    'total_amount' => 0,
                    'total_paid' => 0,
                    'total_balance_due' => 0
                );
            }
            
            $result = $query->row_array();
            log_message('debug', 'Summary_payables getSummaryData result: ' . print_r($result, TRUE));
            
            // If no data found, return empty summary with zeros
            if(empty($result))
            {
                return array(
                    'total_receivings' => 0,
                    'total_amount' => 0,
                    'total_paid' => 0,
                    'total_balance_due' => 0
                );
            }
            
            // Return the data as is - field names already match expected structure
            return $result;
            
        } catch (Exception $e) {
            log_message('error', 'Summary_payables getSummaryData - Error: ' . $e->getMessage());
            log_message('error', 'Summary_payables getSummaryData - Stack trace: ' . $e->getTraceAsString());
            return array(
                'total_receivings' => 0,
                'total_amount' => 0,
                'total_paid' => 0,
                'total_balance_due' => 0
            );
        }
    }
}
?>
