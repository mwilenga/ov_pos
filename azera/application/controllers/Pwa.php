<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pwa extends CI_Controller {
    
    public function manifest() {
        // Set the content type to application/manifest+json
        $this->output->set_content_type('application/manifest+json');
        
        // Path to the manifest file
        $manifest_path = FCPATH . 'public/pwa/manifest.json';
        
        // Check if the manifest file exists
        if (file_exists($manifest_path)) {
            // Read and output the manifest file
            readfile($manifest_path);
        } else {
            // Return a 404 if the manifest file doesn't exist
            show_404();
        }
    }
    
    /**
     * Display the secondary customer display
     */
    public function secondary_display() {
        $this->load->model('Appconfig');
        
        $data = array(
            'company' => $this->config->item('company'),
            'website' => $this->config->item('website'),
            'address' => $this->config->item('address'),
            'phone' => $this->config->item('phone'),
            'email' => $this->config->item('email'),
            'receipt_show_company_name' => $this->config->item('receipt_show_company_name'),
            'receipt_show_taxes' => $this->config->item('receipt_show_taxes'),
            'receipt_show_total_discount' => $this->config->item('receipt_show_total_discount'),
            'receipt_show_description' => $this->config->item('receipt_show_description'),
            'receipt_show_serialnumber' => $this->config->item('receipt_show_serialnumber'),
            'theme' => $this->config->item('theme'),
            'currency_symbol' => $this->config->item('currency_symbol'),
            'tax_decimals' => $this->config->item('tax_decimals'),
            'quantity_decimals' => $this->config->item('quantity_decimals'),
            'currency_side' => $this->config->item('currency_side')
        );
        
        $this->load->view('pwa/secondary-display', $data);
    }
}
