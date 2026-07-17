<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once("Report.php");

class Summary_receivables extends Report
{
	public function getDataColumns()
	{
		return array(
			array('customer_name' => $this->lang->line('reports_customer')),
			array('sale_id' => $this->lang->line('sales_id')),
			array('sale_time' => $this->lang->line('sales_date'), 'sort_column' => 'sale_time'),
			array('sold_by' => $this->lang->line('reports_employee')),
			array('total_amount' => $this->lang->line('sales_amount_due'), 'sorter' => 'number_sorter'),
			array('amount_paid' => $this->lang->line('sales_amount_tendered'), 'sorter' => 'number_sorter'),
			array('balance_due' => $this->lang->line('sales_balance_due'), 'sorter' => 'number_sorter'),
			array('payment_status' => $this->lang->line('sales_payment_status'))
		);
	}

    /**
     * Get detailed data for accounts receivable report
     * Completely rewritten with direct SQL for robustness
     * Uses sales_items and sales_items_taxes to calculate proper totals
     * 
     * @param array $inputs Input parameters including start_date and end_date
     * @return array Array of receivables data
     */
    public function getData(array $inputs)
    {
        log_message('debug', 'Summary_receivables getData: Running with robust implementation');
        
        try {
            // Create safe query with table prefixes
            $sales_table = $this->db->dbprefix('sales');
            $sales_payments_table = $this->db->dbprefix('sales_payments');
            $people_table = $this->db->dbprefix('people');
            $customers_table = $this->db->dbprefix('customers');
            $sales_items_table = $this->db->dbprefix('sales_items');
            
            // Build the query manually to ensure proper table prefixing
            $sql = "SELECT 
                      s.sale_id,
                      CASE 
                        WHEN customer_p.first_name IS NULL THEN 'Unknown Customer' 
                        ELSE CONCAT(customer_p.first_name, ' ', IFNULL(customer_p.last_name, ''), ' (', IFNULL(customer_c.company_name, ''), ')')
                      END as customer_name,
                      s.sale_time,
                      CASE 
                        WHEN emp.first_name IS NULL THEN 'Unknown Employee' 
                        ELSE CONCAT(emp.first_name, ' ', IFNULL(emp.last_name, ''))
                      END as sold_by,
                      sale_totals.total_amount as total_amount,
                      IFNULL(payment_sum.total_paid, 0) as amount_paid,
                      (sale_totals.total_amount - IFNULL(payment_sum.total_paid, 0)) as balance_due,
                      CASE
                        WHEN (sale_totals.total_amount - IFNULL(payment_sum.total_paid, 0)) <= 0 THEN '{$this->lang->line('sales_paid')}'
                        ELSE '{$this->lang->line('sales_due')}'
                      END as payment_status
                    FROM (
                        SELECT 
                            s.sale_id,
                            -- Calculate total from sales_items, correctly handling discount and discount_type
                            SUM(ROUND(
                                CASE
                                    -- When discount_type=0, it's a flat amount discount
                                    WHEN si.discount_type = 0 THEN (si.item_unit_price * si.quantity_purchased - si.discount)
                                    -- When discount_type=1, it's a percentage discount
                                    ELSE (si.item_unit_price * si.quantity_purchased * (1 - si.discount/100))
                                END, 2)) + 
                            IFNULL((SELECT SUM(sit.item_tax_amount) 
                                   FROM {$this->db->dbprefix('sales_items_taxes')} sit 
                                   WHERE sit.sale_id = s.sale_id), 0) as total_amount
                        FROM {$sales_table} s
                        JOIN {$sales_items_table} si ON s.sale_id = si.sale_id
                        GROUP BY s.sale_id
                    ) sale_totals
                   JOIN {$sales_table} s ON s.sale_id = sale_totals.sale_id
                   LEFT JOIN {$people_table} customer_p ON s.customer_id = customer_p.person_id
                   LEFT JOIN {$customers_table} customer_c ON s.customer_id = customer_c.person_id
                   LEFT JOIN {$people_table} emp ON s.employee_id = emp.person_id
                   LEFT JOIN (
                       SELECT sp.sale_id, SUM(sp.payment_amount) as total_paid
                       FROM {$sales_payments_table} sp
                       GROUP BY sp.sale_id
                   ) payment_sum ON sale_totals.sale_id = payment_sum.sale_id
                   WHERE s.invoice_number IS NOT NULL";
            
            // Apply date range filter if provided
            $params = array();
            if(!empty($inputs['start_date']) && !empty($inputs['end_date']))
            {
                $sql .= " AND DATE(s.sale_time) >= ? AND DATE(s.sale_time) <= ?";
                $params[] = $inputs['start_date'];
                $params[] = $inputs['end_date'];
            }
            
            // Order by most recent sales first
            $sql .= " ORDER BY s.sale_time DESC";
            
            log_message('debug', 'Summary_receivables getData - FINAL SQL QUERY: ' . $sql);
            log_message('debug', 'Summary_receivables getData - Params: ' . print_r($params, true));
            
            // Execute query
            $query = $this->db->query($sql, $params);

            log_message('debug', 'Summary_receivables getData - RAW DB RESULT: ' . print_r($query->result_array(), true));
            
            if ($this->db->error()['code']) {
                $error = $this->db->error();
                log_message('error', 'Summary_receivables getData - Database error: ' . $error['message']);
                return array(); // Return empty array on error
            }
            
            // Get the results as an array
            $result = $query->result_array();
            log_message('debug', 'Summary_receivables getData - Result count: ' . count($result));
            
            return $result;
            
        } catch (Exception $e) {
            log_message('error', 'Summary_receivables getData - Error: ' . $e->getMessage());
            log_message('error', 'Summary_receivables getData - Stack trace: ' . $e->getTraceAsString());
            return array(); // Return empty array on error
        }
    }

    /**
     * Implementation of getSummaryData for account receivables report
     * This uses direct SQL for robustness and consistency
     * Uses sales_items and sales_items_taxes to calculate proper totals
     * 
     * @param array $inputs Input parameters including start_date and end_date
     * @return array Array containing summary data
     */
    public function getSummaryData(array $inputs)
    {
        log_message('debug', 'Summary_receivables getSummaryData: Running robust implementation');
        
        try {
            // Create safe query with table prefixes
            $sales_table = $this->db->dbprefix('sales');
            $sales_payments_table = $this->db->dbprefix('sales_payments');
            $sales_items_table = $this->db->dbprefix('sales_items');
            
            // Build the query manually to ensure proper table prefixing
            $sql = "SELECT 
                      COUNT(DISTINCT s.sale_id) as total_sales,
                      SUM(sale_totals.total_amount) as total_amount,
                      SUM(IFNULL(payment_sum.total_paid, 0)) as total_paid,
                      SUM(sale_totals.total_amount - IFNULL(payment_sum.total_paid, 0)) as total_balance_due
                    FROM (
                        SELECT 
                            s.sale_id,
                            -- Calculate total from sales_items, correctly handling discount and discount_type
                            SUM(ROUND(
                                CASE
                                    -- When discount_type=0, it's a flat amount discount
                                    WHEN si.discount_type = 0 THEN (si.item_unit_price * si.quantity_purchased - si.discount)
                                    -- When discount_type=1, it's a percentage discount
                                    ELSE (si.item_unit_price * si.quantity_purchased * (1 - si.discount/100))
                                END, 2)) + 
                            IFNULL((SELECT SUM(sit.item_tax_amount) 
                                   FROM {$this->db->dbprefix('sales_items_taxes')} sit 
                                   WHERE sit.sale_id = s.sale_id), 0) as total_amount
                        FROM {$sales_table} s
                        JOIN {$sales_items_table} si ON s.sale_id = si.sale_id
                        GROUP BY s.sale_id
                    ) sale_totals
                   JOIN {$sales_table} s ON s.sale_id = sale_totals.sale_id
                   LEFT JOIN (
                       SELECT sp.sale_id, SUM(sp.payment_amount) as total_paid
                       FROM {$sales_payments_table} sp
                       GROUP BY sp.sale_id
                   ) payment_sum ON sale_totals.sale_id = payment_sum.sale_id
                   WHERE s.invoice_number IS NOT NULL";
            
            // Apply date range filter if provided
            $params = array();
            if(!empty($inputs['start_date']) && !empty($inputs['end_date']))
            {
                $sql .= " AND DATE(s.sale_time) >= ? AND DATE(s.sale_time) <= ?";
                $params[] = $inputs['start_date'];
                $params[] = $inputs['end_date'];
            }
            
            log_message('debug', 'Summary_receivables getSummaryData - Final SQL: ' . $sql);
            log_message('debug', 'Summary_receivables getSummaryData - Params: ' . print_r($params, true));
            
            $query = $this->db->query($sql, $params);
            
            if ($this->db->error()['code']) {
                $error = $this->db->error();
                log_message('error', 'Summary_receivables getSummaryData - Database error: ' . $error['message']);
                return array(
                    'total_sales' => 0,
                    'total_amount' => 0,
                    'total_paid' => 0,
                    'total_balance_due' => 0
                );
            }
            
            $result = $query->row_array();
            
            // Return the summary data
            return array(
                'total_sales' => $result['total_sales'],
                'total_amount' => $result['total_amount'],
                'total_paid' => $result['total_paid'],
                'total_balance_due' => $result['total_balance_due']
            );
            
        } catch (Exception $e) {
            log_message('error', 'Summary_receivables getSummaryData - Error: ' . $e->getMessage());
            log_message('error', 'Summary_receivables getSummaryData - Stack trace: ' . $e->getTraceAsString());
            return array(
                'total_sales' => 0,
                'total_amount' => 0,
                'total_paid' => 0,
                'total_balance_due' => 0
            );
        }
    }
}
?>