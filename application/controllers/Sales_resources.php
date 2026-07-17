<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH . 'controllers/Sales.php';

/**
 * Sales_resources class
 * 
 * Extends the Sales controller to add resource type permissions
 */
class Sales_resources extends Sales
{
    /**
     * View resources table with permissions check
     */
    public function view_resources()
    {
        // Check if resources are enabled
        $resource_enable = $this->config->item('resource_enable');
        
        if(!$resource_enable)
        {
            $this->session->set_flashdata('error', 'Resources management is not enabled in configuration');
            redirect(site_url('sales'));
            return;
        }
        
        // Get all resource locations
        $this->load->model('Resource_location');
        $locations_result = $this->Resource_location->get_all();
        $data['locations'] = array();
        
        // Convert the result object to an array we can work with
        foreach($locations_result->result() as $location)
        {
            $data['locations'][$location->location_id] = array(
                'location_id' => $location->location_id,
                'location_name' => $location->location_name
            );
        }
        
        // Load models needed
        $this->load->model('Resource');
        $this->load->model('Resource_type');
        $this->load->model('Resource_type_access');
        $this->load->model('Sale');
        $this->load->model('Employee');
        $this->load->model('Person');
        
        // Get logged-in employee information
        $employee_id = $this->Employee->get_logged_in_employee_info()->person_id;
        $data['logged_in_employee_id'] = $employee_id;
        $data['logged_in_employee_name'] = $this->Person->get_info($employee_id)->first_name . ' ' . $this->Person->get_info($employee_id)->last_name;
        
        // For each location, load its resources with permission checks
        foreach($data['locations'] as $location_id => $location)
        {
            // Get resources for this location
            $resources = $this->Resource->get_by_location_with_type($location_id);
            $data['locations'][$location_id]['resources'] = array();
            
            // Convert the resources result to an array
            foreach($resources->result() as $resource)
            {
                // Check if employee has permission for this resource type
                if($this->Resource_type_access->is_allowed_resource_type($resource->resource_type_id, 'sales'))
                {
                    $data['locations'][$location_id]['resources'][$resource->resource_id] = array(
                        'resource_id' => $resource->resource_id,
                        'resource_name' => $resource->resource_name,
                        'resource_type_id' => $resource->resource_type_id,
                        'resource_type' => $resource->type_name,
                        'status' => $resource->status,
                        'deleted' => $resource->deleted
                    );
                }
            }
            
            // For each resource, check if it's occupied and calculate pending amount if it is
            foreach($data['locations'][$location_id]['resources'] as $resource_id => $resource)
            {
                // Initialize status info
                $resource_status = array(
                    'occupied' => false, // Will be set to true only if a suspended sale is found
                    'sale_id' => null,
                    'customer_name' => '',
                    'employee_name' => '',
                    'start_time' => '',
                    'pending_amount' => 0
                );
                
                // Check for suspended sales and orders
                // Pass TRUE to include orders in the results
                $suspended_sales = $this->Sale->get_all_suspended(FALSE, TRUE);
                
                // For each suspended sale or order, check if it's using our resource
                foreach($suspended_sales as $sale)
                {
                    // Check if the sale is using this resource
                    if(isset($sale['resource_id']) && $sale['resource_id'] == $resource_id)
                    {
                        $resource_status['occupied'] = true;
                        $resource_status['sale_id'] = $sale['sale_id'];
                        $resource_status['sale_type'] = $sale['sale_type'] ?? NULL;
                        $resource_status['start_time'] = $sale['sale_time'];
                        
                        // Get customer name
                        if(isset($sale['customer_id']) && $sale['customer_id'] > 0) {
                            $this->load->model('Customer');
                            $customer_info = $this->Customer->get_info($sale['customer_id']);
                            $resource_status['customer_name'] = $customer_info->first_name . ' ' . $customer_info->last_name;
                        } else {
                            $resource_status['customer_name'] = '';
                        }
                        
                        // Get employee name
                        if(isset($sale['employee_id']) && $sale['employee_id'] > 0) {
                            $this->load->model('Person');
                            $employee_info = $this->Person->get_info($sale['employee_id']);
                            $resource_status['employee_id'] = $sale['employee_id'];
                            $resource_status['employee_name'] = $employee_info->first_name . ' ' . $employee_info->last_name;
                        } else {
                            $resource_status['employee_name'] = '';
                        }
                        
                        // Calculate pending payment
                        $payments_result = $this->Sale->get_sale_payments($sale['sale_id']);
                        $payment_sum = 0;
                        foreach($payments_result->result_array() as $payment)
                        {
                            $payment_sum += $payment['payment_amount'];
                        }
                        
                        $sale_info = $this->Sale->get_info($sale['sale_id'])->row_array();
                        
                        $resource_status['pending_amount'] = $sale_info['amount_due'] - $payment_sum;
                        break;
                    }
                }
                
                $data['locations'][$location_id]['resources'][$resource_id]['status'] = $resource_status;
            }
        }
        
        $this->load->view('sales/resources', $data);
    }
    
    /**
     * Starts a new sale for the selected resource
     * 
     * @param int $resource_id The ID of the resource to use for the sale
     */
    public function select_resource($resource_id = -1)
    {
        $resource_enable = $this->config->item('resource_enable');
        
        if(!$resource_enable)
        {
            $this->session->set_flashdata('error', 'Resources are not enabled in configuration');
            redirect(site_url('sales'));
            return;
        }
        
        // Make sure the resource exists, is not occupied, and user has permission
        $this->load->model('Resource');
        $this->load->model('Resource_type_access');
        
        if($resource_id != -1)
        {
            $resource = $this->Resource->get_info($resource_id);
            
            // Check if resource exists
            if(empty($resource->resource_id))
            {
                $this->session->set_flashdata('error', $this->lang->line('sales_resource_not_found'));
                redirect(site_url('sales_resources/view_resources'));
                return;
            }
            
            // Check if user has permission for this resource type
            if(!$this->Resource_type_access->is_allowed_resource_type($resource->resource_type_id, 'sales'))
            {
                $this->session->set_flashdata('error', $this->lang->line('sales_no_resource_type_permission'));
                redirect(site_url('sales_resources/view_resources'));
                return;
            }
            
            // Check if resource is already occupied (has a suspended sale)
            $suspended_sales = $this->Sale->get_all_suspended();
            
            foreach($suspended_sales as $sale)
            {
                if(isset($sale['resource_id']) && $sale['resource_id'] == $resource_id)
                {
                    $this->session->set_flashdata('error', $this->lang->line('sales_resource_occupied'));
                    redirect(site_url('sales_resources/view_resources'));
                    return;
                }
            }
            
            // Clear any existing sale
            $this->sale_lib->clear_all();
            
            // Set the resource in the sale lib
            $this->sale_lib->set_resource($resource_id);
            
            // Add success message
            $this->session->set_flashdata('success', 'New sale started for resource: ' . $resource->resource_name);
            
            // Redirect to sales with selected resource
            redirect(site_url('sales') . '?resource_selected=' . $resource_id);
        }
        else
        {
            $this->session->set_flashdata('error', $this->lang->line('sales_resource_not_found'));
            redirect(site_url('sales_resources/view_resources'));
        }
    }
}
?>
