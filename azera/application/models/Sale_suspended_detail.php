<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sale_suspended_detail extends CI_Model {
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get items for a suspended sale
     * @param int $sale_id
     * @return CI_DB_result
     */
    public function get_suspended_sale_items($sale_id) {
        $this->db->select('sales_items.*, items.name, items.description, items.category, items.item_number, items.product_id');
        $this->db->from('sales_items');
        $this->db->join('items', 'items.item_id = sales_items.item_id');
        $this->db->where('sale_id', $sale_id);
        return $this->db->get();
    }
    
    /**
     * Delete items for a suspended sale
     * @param int $sale_id
     * @return bool
     */
    public function delete_by_sale($sale_id) {
        $this->db->where('sale_id', $sale_id);
        return $this->db->delete('sales_items');
    }
}
