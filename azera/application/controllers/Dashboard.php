<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard Controller
 * 
 * This controller handles all dashboard-related functionality
 */
class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // Common functionality
        $this->load->library('session');
        $this->load->helper('url');
        
        // Try to load models only if they exist
        // Using try/catch to avoid fatal errors if models don't exist
        try {
            if (file_exists(APPPATH . 'models/reports/Summary_sales.php')) {
                $this->load->model('reports/Summary_sales');
            }
            if (file_exists(APPPATH . 'models/reports/Summary_profits.php')) {
                $this->load->model('reports/Summary_profits');
            }
            if (file_exists(APPPATH . 'models/reports/Inventory_summary.php')) {
                $this->load->model('reports/Inventory_summary');
            }
            if (file_exists(APPPATH . 'models/reports/Summary_expenses_categories.php')) {
                $this->load->model('reports/Summary_expenses_categories');
            }
            if (file_exists(APPPATH . 'models/reports/Summary_items.php')) {
                $this->load->model('reports/Summary_items');
            }
            if (file_exists(APPPATH . 'models/reports/Summary_categories.php')) {
                $this->load->model('reports/Summary_categories');
            }
            
            // Load Receiving model for accounts payable widget
            $this->load->model('Receiving');
        } catch (Exception $e) {
            // Log error but continue execution
            log_message('error', 'Error loading report models: ' . $e->getMessage());
        }
    }

    /**
     * Default dashboard view
     */
    public function index()
    {
        $dashboard_id = 'default';
        $this->view($dashboard_id);
    }

    /**
     * View specific dashboard
     * 
     * @param string $dashboard_id Dashboard identifier
     */
    public function view($dashboard_id = 'default')
    {
        // Get available dashboards (can be expanded later)
        $available_dashboards = array(
            'default' => $this->lang->line('common_default_dashboard'),
            'sales' => $this->lang->line('common_sales_dashboard'),
            'inventory' => $this->lang->line('common_inventory_dashboard')
        );

        $data = array(
            'dashboard_id' => $dashboard_id,
            'available_dashboards' => $available_dashboards,
            'currency_symbol' => $this->config->item('currency_symbol')
        );

        $this->load->view('dashboard/dashboard', $data);
    }

    /**
     * Get summary metrics data for dashboard
     * Returns sales, profit, transactions, and item counts based on date range
     */
    public function get_summary_data()
    {
        // Set content type to JSON to ensure proper response
        $this->output->set_content_type('application/json');
        
        // Get date range parameters
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        
        // Validate dates
        if (empty($start_date) || empty($end_date)) {
            $this->output->set_status_header(400);
            echo json_encode(array('success' => FALSE, 'message' => 'Missing date parameters'));
            return;
        }
        
        try {
            // Get previous period for comparison (same duration, immediately before)
            $current_period_days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
            $prev_end_date = date('Y-m-d', strtotime($start_date . ' -1 day'));
            $prev_start_date = date('Y-m-d', strtotime($prev_end_date . " -{$current_period_days} days"));
            
            // Get sales data
            $sales_data = $this->_get_sales_data($start_date, $end_date);
            $prev_sales_data = $this->_get_sales_data($prev_start_date, $prev_end_date);
            $sales_change = $this->_calculate_change($sales_data['total'], $prev_sales_data['total']);
            
            // Get profit data
            $profit_data = $this->_get_profit_data($start_date, $end_date);
            $prev_profit_data = $this->_get_profit_data($prev_start_date, $prev_end_date);
            $profit_change = $this->_calculate_change($profit_data['total'], $prev_profit_data['total']);
            
            // Get total expenses
            $expenses_total = $this->_get_total_expenses($start_date, $end_date);
            $prev_expenses_total = $this->_get_total_expenses($prev_start_date, $prev_end_date);
            $expenses_change = $this->_calculate_change($expenses_total, $prev_expenses_total);
            
            // Get total inventory value
            $inventory_value = $this->_get_total_inventory_value();
            // We don't calculate change for inventory value as it's not date-dependent
            $inventory_change = array('percent' => 0, 'icon' => 'equals');

            // Get top selling products
            $top_selling_products = $this->_get_top_selling_products($start_date, $end_date);

            // Get low inventory data
            $this->load->model('reports/Inventory_low');
            $low_inventory_data = $this->Inventory_low->getData([]);
            $low_inventory_items = $low_inventory_data; // No limit since frontend handles pagination
            
            // Load locale helper for number formatting
            $this->load->helper('locale');
            
            // Build response with properly formatted values
            $data = array(
                'currency_symbol' => $this->config->item('currency_symbol'),
                'sales' => array(
                    'total' => to_currency_no_money($sales_data['total']), // Format as currency without symbol
                    'raw_total' => $sales_data['total'], // Raw value for calculations
                    'change' => $sales_change
                ),
                'profit' => array(
                    'total' => to_currency_no_money($profit_data['total']), // Format as currency without symbol
                    'raw_total' => $profit_data['total'], // Raw value for calculations
                    'change' => $profit_change
                ),
                'expenses' => array(
                    'total' => to_currency_no_money($expenses_total), // Format as currency without symbol
                    'raw_total' => $expenses_total, // Raw value for calculations
                    'change' => $expenses_change
                ),
                'inventory' => array(
                    'total' => to_currency_no_money($inventory_value), // Format as currency without symbol
                    'raw_total' => $inventory_value, // Raw value for calculations
                    'change' => $inventory_change
                ),
                'top_selling_products' => $top_selling_products,
            'low_inventory_items' => $low_inventory_items
            );
            
            // Return success response with proper content type
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array('success' => TRUE, 'data' => $data)));
            
        } catch (Exception $e) {
            // Handle any exceptions
            $this->output->set_status_header(500);
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array('success' => FALSE, 'message' => $e->getMessage())));
        }
    }
    
    /**
     * Get profit/loss chart data for the dashboard
     */
    public function get_chart_data() {
        try {
            // Get date range from request
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');
            
            if (empty($start_date) || empty($end_date)) {
                throw new Exception('Missing required parameters: start_date and end_date');
            }
            
            // Convert to DateTime objects for easier date manipulation
            $start = new DateTime($start_date);
            $end = new DateTime($end_date);
            $interval = $start->diff($end);
            
            // Determine the appropriate time grouping based on date range
            $days_diff = $interval->days;
            $grouping = 'daily'; // Default to daily
            
            if ($days_diff > 60) {
                $grouping = 'monthly';
            } elseif ($days_diff > 14) {
                $grouping = 'weekly';
            }
            
            // Initialize chart arrays
            $chart_data = array();
            $labels = array();
            $sales_values = array();
            $profit_values = array();
            
            // Load the Summary_sales model if not already loaded
            if (!isset($this->Summary_sales)) {
                $this->load->model('reports/Summary_sales');
            }
            
            // Current date for iteration
            $current = clone $start;
            
            // Create base inputs for report model
            $base_inputs = array(
                'sale_type' => 'complete', // Only completed sales
                'location_id' => 'all'     // All locations
            );
            
            // Generate data based on grouping
            if ($grouping === 'daily') {
                while ($current <= $end) {
                    $date_label = $current->format('Y-m-d');
                    $next_date = clone $current;
                    $next_date->modify('+1 day');
                    
                    // Get data for this specific day
                    $inputs = array_merge($base_inputs, array(
                        'start_date' => $date_label,
                        'end_date' => $date_label
                    ));
                    
                    $report_data = $this->Summary_sales->getSummaryData($inputs);
                    
                    $labels[] = $current->format('M d');
                    $sales_values[] = isset($report_data['total']) ? (float)$report_data['total'] : 0;
                    $profit_values[] = isset($report_data['profit']) ? (float)$report_data['profit'] : 0;
                    
                    $current->modify('+1 day');
                }
            } elseif ($grouping === 'weekly') {
                while ($current <= $end) {
                    $week_start = clone $current;
                    $week_end = clone $current;
                    $week_end->modify('+6 days');
                    
                    if ($week_end > $end) {
                        $week_end = clone $end;
                    }
                    
                    // Get data for this specific week
                    $inputs = array_merge($base_inputs, array(
                        'start_date' => $week_start->format('Y-m-d'),
                        'end_date' => $week_end->format('Y-m-d')
                    ));
                    
                    $report_data = $this->Summary_sales->getSummaryData($inputs);
                    
                    $labels[] = $week_start->format('M d') . ' - ' . $week_end->format('M d');
                    $sales_values[] = isset($report_data['total']) ? (float)$report_data['total'] : 0;
                    $profit_values[] = isset($report_data['profit']) ? (float)$report_data['profit'] : 0;
                    
                    $current->modify('+7 days');
                }
            } else { // monthly
                while ($current <= $end) {
                    $month_start = clone $current;
                    $month_end = clone $current;
                    $month_end->modify('last day of this month');
                    
                    if ($month_end > $end) {
                        $month_end = clone $end;
                    }
                    
                    // Get data for this specific month
                    $inputs = array_merge($base_inputs, array(
                        'start_date' => $month_start->format('Y-m-d'),
                        'end_date' => $month_end->format('Y-m-d')
                    ));
                    
                    $report_data = $this->Summary_sales->getSummaryData($inputs);
                    
                    $labels[] = $current->format('M Y');
                    $sales_values[] = isset($report_data['total']) ? (float)$report_data['total'] : 0;
                    $profit_values[] = isset($report_data['profit']) ? (float)$report_data['profit'] : 0;
                    
                    $current->modify('first day of next month');
                }
            }
            
            // Build chart data response
            $chart_data = array(
                'currency_symbol' => $this->config->item('currency_symbol'),
                'labels' => $labels,
                'datasets' => array(
                    array(
                        'label' => 'Sales',
                        'data' => $sales_values,
                        'borderColor' => '#fd7e14',
                        'backgroundColor' => 'rgba(253, 126, 20, 0.1)'
                    ),
                    array(
                        'label' => 'Profit',
                        'data' => $profit_values,
                        'borderColor' => '#007bff',
                        'backgroundColor' => 'rgba(0, 123, 255, 0.1)'
                    )
                )
            );
            
            // Return success response with chart data
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => true,
                    'data' => $chart_data
                )));
                
        } catch (Exception $e) {
            // Return error response
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => false,
                    'message' => $e->getMessage()
                )));
        }
    }
    
    /**
     * Get sales data for a date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array Sales data
     */
    private function _get_sales_data($start_date, $end_date)
    {
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sale_type' => 'complete', // Only completed sales
            'location_id' => 'all'     // All locations
        );
        
        // Check if Summary_sales model is loaded
        if (isset($this->Summary_sales)) {
            // Get summary data from the report model
            $report_data = $this->Summary_sales->getSummaryData($inputs);
            
            // Format the total for consistency
            return array(
                'total' => isset($report_data['total']) ? $report_data['total'] : 0,
                'daily' => array() // Daily breakdown could be implemented separately
            );
        }
        
        // Fallback if model isn't available
        return array(
            'total' => 0,
            'daily' => array()
        );
    }
    
    /**
     * Get profit data for a date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array Profit data
     */
    private function _get_profit_data($start_date, $end_date)
    {
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sale_type' => 'complete', // Only completed sales
            'location_id' => 'all'     // All locations
        );
        
        // Check if Summary_sales model is loaded
        if (isset($this->Summary_sales)) {
            // Get summary data from the report model
            $report_data = $this->Summary_sales->getSummaryData($inputs);
            
            // Return profit specifically
            return array(
                'total' => isset($report_data['profit']) ? $report_data['profit'] : 0,
                'daily' => array() // Daily breakdown could be implemented separately
            );
        }
        
        // Fallback if model isn't available
        return array(
            'total' => 0,
            'daily' => array()
        );
    }
    
    /**
     * Get transaction count for a date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return int Transaction count
     */
    private function _get_transaction_count($start_date, $end_date)
    {
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sale_type' => 'complete', // Only completed sales
            'location_id' => 'all'     // All locations
        );
        
        // Check if Summary_sales model is loaded
        if (!isset($this->Summary_sales)) {
            $this->load->model('reports/Summary_sales');
        }
        
        // Get report data - this will include sales count
        $report_data = $this->Summary_sales->getData($inputs);
        
        // Sum up total transactions from all days in the report
        $transaction_count = 0;
        if (is_array($report_data)) {
            foreach ($report_data as $row) {
                if (isset($row['sales'])) {
                    $transaction_count += $row['sales'];
                }
            }
        }
        
        return $transaction_count;
    }
    
    /**
     * Get total inventory value
     * 
     * @return float Total inventory value
     */
    private function _get_total_inventory_value()
    {
        // Load the Inventory_summary model if not already loaded
        if (!isset($this->Inventory_summary)) {
            $this->load->model('reports/Inventory_summary');
        }
        
        // Create inputs for report model - only items with quantity more than zero
        $inputs = array(
            'item_count' => 'more_than_zero', // Only items with stock
            'location_id' => 'all'            // All locations
        );
        
        // Get inventory data
        $inventory_data = $this->Inventory_summary->getData($inputs);
        
        // Get summary data with totals
        $summary_data = $this->Inventory_summary->getSummaryData($inventory_data);
        
        // Return total inventory value
        return isset($summary_data['total_inventory_value']) ? $summary_data['total_inventory_value'] : 0;
    }
    
    /**
     * Get total expenses for a date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return float Total expenses amount
     */
    private function _get_total_expenses($start_date, $end_date)
    {
        // Load the Summary_expenses_categories model if not already loaded
        if (!isset($this->Summary_expenses_categories)) {
            $this->load->model('reports/Summary_expenses_categories');
        }
        
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date
        );
        
        // Get summary data from expenses report model
        $report_data = $this->Summary_expenses_categories->getSummaryData($inputs);
        
        // Return the total expenses amount (includes tax)
        return isset($report_data['expenses_total_amount']) ? 
               ($report_data['expenses_total_amount'] + $report_data['expenses_total_tax_amount']) : 0;
    }

    /**
     * Get top 5 best selling products for a date range
     *
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
        // Return the top 5 items
        return array_slice($report_data, 0, 10);
    }
    
    /**
     * Calculate percentage change between two values
     * 
     * @param float $current Current value
     * @param float $previous Previous value
     * @return int Percentage change (rounded)
     */
    private function _calculate_change($current, $previous)
    {
        if ($previous == 0) {
            return 0; // No change if previous value is zero
        }
        
        $change = (($current - $previous) / abs($previous)) * 100;
        return round($change);
    }
    
    /**
     * Get top selling products for a date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array Top 5 best selling products
     */
    private function _get_top_selling_products($start_date, $end_date)
    {
        // Load the Summary_items model if not already loaded
        if (!isset($this->Summary_items)) {
            $this->load->model('reports/Summary_items');
        }
        
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sale_type' => 'complete',
            'location_id' => 'all'
        );
        
        // Get data from the report model
        $report_data = $this->Summary_items->getData($inputs);
        
        // Sort by quantity purchased in descending order
        usort($report_data, function($a, $b) {
            return $b['quantity_purchased'] <=> $a['quantity_purchased'];
        });
        
        // Return the top 5 items
        return array_slice($report_data, 0, 10);
    }
    
    /**
     * Get cash flow data for the dashboard chart
     */
    public function get_cashflow_data()
    {
        try {
            // Get date range from request
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');
            
            // Default to last 30 days if no date range provided
            if (empty($start_date) || empty($end_date)) {
                $end_date = date('Y-m-d');
                $start_date = date('Y-m-d', strtotime('-30 days'));
            }
            
            // Calculate date difference to determine grouping
            $date_diff = abs(strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
            
            // Set grouping based on date range
            if ($date_diff <= 31) {
                $grouping = 'daily';
            } else if ($date_diff <= 92) { // ~3 months
                $grouping = 'weekly';
            } else {
                $grouping = 'monthly';
            }
            
            // Prepare data structure
            $labels = array();
            $cash_in = array();
            $cash_out = array();
            $net_cash = array();
            
            // Get sales data (cash in)
            $sales_data = $this->_get_cashflow_sales_data($start_date, $end_date, $grouping);
            
            // Get expenses data (cash out)
            $expenses_data = $this->_get_cashflow_expenses_data($start_date, $end_date, $grouping);
            
            // Combine labels from both datasets and sort
            $all_dates = array_unique(array_merge(array_keys($sales_data), array_keys($expenses_data)));
            sort($all_dates);
            
            // Fill in the data arrays
            foreach ($all_dates as $date) {
                // Get display-friendly date format (exactly like profit/loss chart)
                $display_date = $this->_format_date_for_grouping($date, $grouping, true);
                $labels[] = $display_date;
                
                $current_sales = isset($sales_data[$date]) ? $sales_data[$date] : 0;
                $current_expenses = isset($expenses_data[$date]) ? $expenses_data[$date] : 0;
                
                $cash_in[] = $current_sales;
                $cash_out[] = -$current_expenses; // Represent cash out as negative for proper chart visualization
                $net_cash[] = $current_sales - $current_expenses;
            }
            
            // Format the chart data
            $chart_data = array(
                'labels' => $labels,
                'cash_in' => $cash_in,
                'cash_out' => $cash_out,
                'net_cash' => $net_cash,
                'currency_symbol' => $this->config->item('currency_symbol') ?: '$'
            );
            
            // Return success response with chart data
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => true,
                    'data' => $chart_data
                )));
                
        } catch (Exception $e) {
            // Return error response
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => false,
                    'message' => $e->getMessage()
                )));
        }
    }
    
    /**
     * Get cash flow sales data grouped by time period
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @param string $grouping Grouping type (daily, weekly, monthly)
     * @return array Sales data grouped by time period
     */
    private function _get_cashflow_sales_data($start_date, $end_date, $grouping)
    {
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'sale_type' => 'complete', // Only completed sales
            'location_id' => 'all'     // All locations
        );
        
        $grouped_sales = array();
        
        // Check if Summary_sales model is loaded
        if (isset($this->Summary_sales)) {
            // Get detailed data with dates from the report model
            $report_data = $this->Summary_sales->getData($inputs);
            
            if (!empty($report_data)) {
                foreach ($report_data as $row) {
                    if (isset($row['sale_date'])) {
                        $date = $row['sale_date'];
                        $amount = isset($row['total']) ? (float)$row['total'] : 0;
                        
                        // Format date based on grouping
                        $formatted_date = $this->_format_date_for_grouping($date, $grouping);
                        
                        // Add to grouped array
                        if (!isset($grouped_sales[$formatted_date])) {
                            $grouped_sales[$formatted_date] = 0;
                        }
                        $grouped_sales[$formatted_date] += $amount;
                    }
                }
            }
        }
        
        return $grouped_sales;
    }
    
    /**
     * Get cash flow expenses data grouped by time period
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @param string $grouping Grouping type (daily, weekly, monthly)
     * @return array Expenses data grouped by time period
     */
    private function _get_cashflow_expenses_data($start_date, $end_date, $grouping)
    {
        // Create inputs for report model
        $inputs = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'location_id' => 'all'     // All locations
        );
        
        $grouped_expenses = array();
        
        // Check if Summary_expenses_categories model is loaded
        if (isset($this->Summary_expenses_categories)) {
            // Get detailed data with dates from the report model
            $report_data = $this->Summary_expenses_categories->getData($inputs);
            
            if (!empty($report_data)) {
                foreach ($report_data as $row) {
                    if (isset($row['date'])) {
                        $date = $row['date'];
                        $amount = isset($row['amount']) ? (float)$row['amount'] : 0;
                        
                        // Format date based on grouping
                        $formatted_date = $this->_format_date_for_grouping($date, $grouping);
                        
                        // Add to grouped array
                        if (!isset($grouped_expenses[$formatted_date])) {
                            $grouped_expenses[$formatted_date] = 0;
                        }
                        $grouped_expenses[$formatted_date] += $amount;
                    }
                }
            }
        }
        
        // Get receiving payment data (cash out) and add to expenses
        $receiving_payments = $this->_get_cashflow_receiving_payments_data($start_date, $end_date, $grouping);
        
        // Merge receiving payments into expenses data
        foreach ($receiving_payments as $date => $amount) {
            if (!isset($grouped_expenses[$date])) {
                $grouped_expenses[$date] = 0;
            }
            $grouped_expenses[$date] += $amount;
        }
        
        return $grouped_expenses;
    }
    
    /**
     * Get cash flow data from receiving payments (cash out) grouped by time period
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @param string $grouping Grouping type (daily, weekly, monthly)
     * @return array Receiving payments data grouped by time period
     */
    private function _get_cashflow_receiving_payments_data($start_date, $end_date, $grouping)
    {
        $grouped_payments = array();
        
        // Load Payment model if not already loaded
        $this->load->model('Payment');
        
        // Query to get receiving payments with cashflow='OUT'
        $this->db->select('payments.payment_date, payments.payment_amount');
        $this->db->from('payments');
        $this->db->join('receivings_payments_map', 'receivings_payments_map.payment_id = payments.payment_id');
        $this->db->where('payments.cashflow', 'OUT');
        $this->db->where('payments.payment_date >=', $start_date);
        $this->db->where('payments.payment_date <=', $end_date . ' 23:59:59');
        
        $query = $this->db->get();
        $payments_data = $query->result_array();
        
        if (!empty($payments_data)) {
            foreach ($payments_data as $row) {
                if (isset($row['payment_date'])) {
                    $date = substr($row['payment_date'], 0, 10); // Extract date part (YYYY-MM-DD)
                    $amount = isset($row['payment_amount']) ? (float)$row['payment_amount'] : 0;
                    
                    // Format date based on grouping
                    $formatted_date = $this->_format_date_for_grouping($date, $grouping);
                    
                    // Add to grouped array
                    if (!isset($grouped_payments[$formatted_date])) {
                        $grouped_payments[$formatted_date] = 0;
                    }
                    $grouped_payments[$formatted_date] += $amount;
                }
            }
        }
        
        return $grouped_payments;
    }
    
    /**
     * Format a date for the specified grouping
     * 
     * @param string $date Date in YYYY-MM-DD format
     * @param string $grouping Grouping type (daily, weekly, monthly)
     * @param boolean $display_format Whether to return in display format (e.g., 'Jan 2025') or storage format (e.g., 'YYYY-MM-DD')
     * @return string Formatted date string
     */
    private function _format_date_for_grouping($date, $grouping, $display_format = false)
    {
        $timestamp = strtotime($date);
        
        // Get the raw date value for storage
        switch ($grouping) {
            case 'daily':
                $formatted_date = date('Y-m-d', $timestamp);
                // If display format requested, convert to readable format
                if ($display_format) {
                    return date('M d', $timestamp); // Jan 01
                }
                return $formatted_date;
                
            case 'weekly':
                // Get the first day of the week (assuming week starts on Monday)
                $week_start_ts = strtotime('monday this week', $timestamp);
                $week_start = date('Y-m-d', $week_start_ts);
                
                // If display format requested, show range
                if ($display_format) {
                    $week_end_ts = strtotime('+6 days', $week_start_ts);
                    return date('M d', $week_start_ts) . ' - ' . date('M d', $week_end_ts);
                }
                return $week_start;
                
            case 'monthly':
                $formatted_date = date('Y-m-01', $timestamp); // First day of the month
                // If display format requested, convert to readable format
                if ($display_format) {
                    return date('M Y', $timestamp); // Jan 2025
                }
                return $formatted_date;
                
            default:
                return $date;
        }
    }
    
    /**
     * Get accounts receivable data (total unpaid sales invoices)
     * Uses the Summary_receivables model for consistency with the report
     */
    public function get_receivables_data()
    {
        // Log start of function execution
        log_message('debug', 'Dashboard::get_receivables_data - Start of execution');
        
        try {
            // Get date range from request
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');
            
            // Log the input parameters
            log_message('debug', 'Dashboard::get_receivables_data - Params: start_date=' . $start_date . ', end_date=' . $end_date);
            
            if (empty($start_date) || empty($end_date)) {
                log_message('debug', 'Dashboard::get_receivables_data - Missing date parameters, using default date range');
                // Default to last 30 days if no date range provided
                $end_date = date('Y-m-d');
                $start_date = date('Y-m-d', strtotime('-30 days'));
            }
            
            // Load Summary_receivables model
            $this->load->model('reports/Summary_receivables');
            
            // Use the model's getSummaryData method to get receivables data
            log_message('debug', 'Dashboard::get_receivables_data - Using Summary_receivables model with dates: ' . $start_date . ' to ' . $end_date);
            $report_data = $this->Summary_receivables->getSummaryData(array(
                'start_date' => $start_date,
                'end_date' => $end_date
            ));
            
            log_message('debug', 'Dashboard::get_receivables_data - Report data: ' . var_export($report_data, true));
            
            // Extract the total_balance_due from the summary data and round to whole number like payables
            $total_receivables = isset($report_data['total_balance_due']) ? round($report_data['total_balance_due']) : 0;
            
            // Return success response with receivables data
            $response_data = array(
                'success' => true,
                'data' => array(
                    'total_receivables' => $total_receivables,
                    'currency_symbol' => $this->config->item('currency_symbol') ?: '$'
                )
            );
            
            log_message('debug', 'Dashboard::get_receivables_data - Returning success response: ' . json_encode($response_data));
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($response_data));
                
        } catch (Exception $e) {
            // Log the error
            log_message('error', 'Dashboard::get_receivables_data - Error: ' . $e->getMessage());
            log_message('error', 'Dashboard::get_receivables_data - Stack trace: ' . $e->getTraceAsString());
            
            // Return error response
            $error_response = array(
                'success' => false,
                'message' => $e->getMessage()
            );
            
            log_message('debug', 'Dashboard::get_receivables_data - Returning error response: ' . json_encode($error_response));
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($error_response));
        }
    }
    
    /**
     * Get accounts payable data (total unpaid receivings)
     */
    public function get_payables_data()
    {
        // Log start of function execution
        log_message('debug', 'Dashboard::get_payables_data - Start of execution');
        
        try {
            // Get date range from request
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');
            
            // Log the input parameters
            log_message('debug', 'Dashboard::get_payables_data - Params: start_date=' . $start_date . ', end_date=' . $end_date);
            
            if (empty($start_date) || empty($end_date)) {
                log_message('debug', 'Dashboard::get_payables_data - Missing date parameters, using default date range');
                // Default to last 30 days if no date range provided
                $end_date = date('Y-m-d');
                $start_date = date('Y-m-d', strtotime('-30 days'));
            }
            
            // Calculate total unpaid receivings
            log_message('debug', 'Dashboard::get_payables_data - About to call _get_total_payables() with dates: ' . $start_date . ' to ' . $end_date);
            $total_payables = $this->_get_total_payables($start_date, $end_date);
            log_message('debug', 'Dashboard::get_payables_data - Result from _get_total_payables(): ' . var_export($total_payables, true));
            
            // Return success response with payables data
            $response_data = array(
                'success' => true,
                'data' => array(
                    'total_payables' => $total_payables,
                    'currency_symbol' => $this->config->item('currency_symbol') ?: '$'
                )
            );
            
            log_message('debug', 'Dashboard::get_payables_data - Returning success response: ' . json_encode($response_data));
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($response_data));
                
        } catch (Exception $e) {
            // Log the error
            log_message('error', 'Dashboard::get_payables_data - Error: ' . $e->getMessage());
            log_message('error', 'Dashboard::get_payables_data - Stack trace: ' . $e->getTraceAsString());
            
            // Return error response
            $error_response = array(
                'success' => false,
                'message' => $e->getMessage()
            );
            
            log_message('debug', 'Dashboard::get_payables_data - Returning error response: ' . json_encode($error_response));
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($error_response));
        }
    }
    
    // The _get_total_receivables method has been replaced with direct usage of the Summary_receivables model
    // in the get_receivables_data() method for consistency with the report logic

    /**
     * Calculate total accounts payable (unpaid receivings)
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return float Total amount of unpaid receivings
     */
    private function _get_total_payables($start_date = null, $end_date = null)
    {
        log_message('debug', 'Dashboard::_get_total_payables - Starting calculation of total payables');
        log_message('debug', 'Dashboard::_get_total_payables - Date range: ' . $start_date . ' to ' . $end_date);
        
        try {
        // First make sure the correct tables exist
        $this->load->model('Payment');
        
        // Create a safe query with table prefixes
        $receivings_table = $this->db->dbprefix('receivings');
        $receivings_items_table = $this->db->dbprefix('receivings_items');
        $payments_table = $this->db->dbprefix('payments');
        $receivings_payments_map_table = $this->db->dbprefix('receivings_payments_map');
        
        // Build the query manually to ensure proper table prefixing
        $sql = "SELECT SUM(receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) as total_payable
               FROM (
                   SELECT r.receiving_id, 
                          SUM(ri.item_unit_price * ri.quantity_purchased * ri.receiving_quantity) as total
                   FROM {$receivings_table} r
                   JOIN {$receivings_items_table} ri ON r.receiving_id = ri.receiving_id
                   GROUP BY r.receiving_id
               ) receiving_totals
               LEFT JOIN (
                   SELECT rpm.receiving_id, SUM(p.payment_amount) as total_paid
                   FROM {$receivings_payments_map_table} rpm
                   JOIN {$payments_table} p ON p.payment_id = rpm.payment_id
                   GROUP BY rpm.receiving_id
               ) payment_sum ON receiving_totals.receiving_id = payment_sum.receiving_id
               WHERE (receiving_totals.total - IFNULL(payment_sum.total_paid, 0)) > 0
               AND EXISTS (SELECT 1 FROM {$receivings_table} r WHERE r.receiving_id = receiving_totals.receiving_id";
        
        // If receiving_status is a field in the database, add it to the query
        if ($this->db->field_exists('receiving_status', 'receivings')) {
            $sql .= " AND r.receiving_status = 'received'";
        }
        
        $sql .= ")"; // Close the EXISTS clause
        
        // Apply date range filter if dates are provided
        $params = array();
        if ($start_date !== null && $end_date !== null) {
            // Add date filters to the EXISTS clause since that's where receiving_time is accessible
            $sql = str_replace("WHERE r.receiving_id = receiving_totals.receiving_id", 
                       "WHERE r.receiving_id = receiving_totals.receiving_id AND DATE(r.receiving_time) >= ? AND DATE(r.receiving_time) <= ?", 
                       $sql);
            $params[] = $start_date;
            $params[] = $end_date;
            log_message('debug', 'Dashboard::_get_total_payables - Applied date filters: ' . $start_date . ' to ' . $end_date);
        }
        
        log_message('debug', 'Dashboard::_get_total_payables - Final SQL: ' . $sql);
        log_message('debug', 'Dashboard::_get_total_payables - Params: ' . print_r($params, true));
        
        $query = $this->db->query($sql, $params);
        
        if ($this->db->error()['code']) {
            $error = $this->db->error();
            log_message('error', 'Dashboard::_get_total_payables - Database error: ' . $error['message']);
            throw new Exception('Database error: ' . $error['message']);
        }
        
        $result = $query->row();
        $total_payable = $result && property_exists($result, 'total_payable') && $result->total_payable !== null ? 
                        (float)$result->total_payable : 0;
        
        log_message('debug', 'Dashboard::_get_total_payables - Total payables calculated: ' . $total_payable);
        return $total_payable;
        
    } catch (Exception $e) {
        log_message('error', 'Dashboard::_get_total_payables - Error: ' . $e->getMessage());
        log_message('error', 'Dashboard::_get_total_payables - Stack trace: ' . $e->getTraceAsString());
        throw $e;
    }
}
    
    /**
     * Get category sales data for pie chart
     */
    public function get_category_data() {
        try {
            // Log start of function execution
            log_message('debug', 'Dashboard::get_category_data - Start of execution');
            
            // Get date range from request
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');
            
            // Log the input parameters
            log_message('debug', 'Dashboard::get_category_data - Params: start_date=' . $start_date . ', end_date=' . $end_date);
            
            if (empty($start_date) || empty($end_date)) {
                throw new Exception('Missing required parameters: start_date and end_date');
            }
            
            // Verify the model is loaded and accessible
            if (!class_exists('Summary_categories') && !$this->load->is_loaded('Summary_categories')) {
                log_message('error', 'Dashboard::get_category_data - Summary_categories model not loaded');
                $this->load->model('reports/Summary_categories');
                log_message('debug', 'Dashboard::get_category_data - Loaded Summary_categories model explicitly');
            } else {
                log_message('debug', 'Dashboard::get_category_data - Summary_categories model already loaded');
            }
            
            // Create inputs for report model
            $inputs = array(
                'start_date' => $start_date,
                'end_date' => $end_date,
                'sale_type' => 'complete', // Only completed sales
                'location_id' => 'all'     // All locations
            );
            
            // Log the inputs being sent to the model
            log_message('debug', 'Dashboard::get_category_data - Inputs to report model: ' . json_encode($inputs));
            
            // Get data from the report model
            log_message('debug', 'Dashboard::get_category_data - About to call Summary_categories->getData()');
            $report_data = $this->Summary_categories->getData($inputs);
            
            // Log the raw report data for inspection
            log_message('debug', 'Dashboard::get_category_data - Raw report data: ' . json_encode($report_data));
            log_message('debug', 'Dashboard::get_category_data - Report data count: ' . count($report_data));
            
            // Sort data by total sales value (descending)
            usort($report_data, function($a, $b) {
                return $b['total'] - $a['total'];
            });
            
            // Get top 7 categories and combine the rest into 'Others'
            $top_categories = array_slice($report_data, 0, 7);
            $other_categories = array_slice($report_data, 7);
            
            // Prepare chart data arrays
            $labels = [];
            $values = [];
            $colors = [
                '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69',
                '#f8f9fc' // Color for 'Others'
            ];
            
            // Add top categories to chart data
            foreach ($top_categories as $category) {
                $labels[] = $category['category'];
                $values[] = floatval($category['total']);
            }
            
            // Calculate 'Others' total
            $others_total = 0;
            foreach ($other_categories as $category) {
                $others_total += floatval($category['total']);
            }
            
            // Add 'Others' to chart data if there are additional categories
            if ($others_total > 0) {
                $labels[] = 'Others';
                $values[] = $others_total;
            }
            
            // Build chart data response
            $chart_data = array(
                'currency_symbol' => $this->config->item('currency_symbol'),
                'labels' => $labels,
                'values' => $values,
                'colors' => $colors
            );
            
            // Log the final chart data for debugging
            log_message('debug', 'Dashboard::get_category_data - Final chart data: ' . json_encode($chart_data));
            
            // Return success response with chart data
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => true,
                    'data' => $chart_data
                )));
            
            log_message('debug', 'Dashboard::get_category_data - Successfully sent JSON response');
                
        } catch (Exception $e) {
            // Log the exception for debugging
            log_message('error', 'Dashboard::get_category_data - Exception: ' . $e->getMessage());
            // Return error response
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success' => false,
                    'message' => $e->getMessage()
                )));
        }
    }
}
