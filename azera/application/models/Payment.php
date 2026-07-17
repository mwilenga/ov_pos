<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Payment class
 *
 * Centralized payment handling for sales and receivings
 */
class Payment extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Save a payment to the central payment system
     * 
     * @param array $payment_data Array of payment data
     * @return int ID of the inserted payment
     */
    public function save($payment_data)
    {
        // Ensure payment_date is set if not provided
        if(!isset($payment_data['payment_date']))
        {
            $payment_data['payment_date'] = date('Y-m-d H:i:s');
        }
        
        $this->db->insert('payments', $payment_data);
        return $this->db->insert_id();
    }
    
    /**
     * Link a payment to a receiving
     * 
     * @param int $receiving_id Receiving ID
     * @param int $payment_id Payment ID
     * @return bool Success/failure
     */
    public function link_to_receiving($receiving_id, $payment_id)
    {
        return $this->db->insert('receivings_payments_map', array(
            'receiving_id' => $receiving_id,
            'payment_id' => $payment_id
        ));
    }
    
    /**
     * Link a payment to a sale
     * Future implementation for when sales are migrated to the new system
     * 
     * @param int $sale_id Sale ID
     * @param int $payment_id Payment ID
     * @return bool Success/failure
     */
    public function link_to_sale($sale_id, $payment_id)
    {
        return $this->db->insert('sales_payments_map', array(
            'sale_id' => $sale_id,
            'payment_id' => $payment_id
        ));
    }
    
    /**
     * Get payments for a receiving
     * 
     * @param int $receiving_id Receiving ID
     * @return array Array of payment data
     */
    public function get_receiving_payments($receiving_id)
    {
        $this->db->select('payments.*');
        $this->db->from('payments');
        $this->db->join('receivings_payments_map', 'receivings_payments_map.payment_id = payments.payment_id');
        $this->db->where('receivings_payments_map.receiving_id', $receiving_id);
        
        return $this->db->get()->result_array();
    }
    
    /**
     * Get payment types (from the sales model for now)
     * 
     * @param bool $cash_rounding
     * @return array Array of payment types
     */
    public function get_payment_options($cash_rounding = FALSE)
    {
        // For now, leverage the existing payment options from Sale model
        $this->load->model('Sale');
        return $this->Sale->get_payment_options($cash_rounding);
    }
    
    /**
     * Delete payment and its mapping
     * 
     * @param int $payment_id Payment ID
     * @return bool Success/failure
     */
    public function delete($payment_id)
    {
        // First delete any mappings
        $this->db->where('payment_id', $payment_id);
        $this->db->delete('receivings_payments_map');
        
        // Then delete the payment
        $this->db->where('payment_id', $payment_id);
        return $this->db->delete('payments');
    }
    
    /**
     * Update an existing payment
     * 
     * @param int $payment_id Payment ID
     * @param array $payment_data Updated payment data
     * @return bool Success/failure
     */
    public function update($payment_id, $payment_data)
    {
        $this->db->where('payment_id', $payment_id);
        return $this->db->update('payments', $payment_data);
    }
}
