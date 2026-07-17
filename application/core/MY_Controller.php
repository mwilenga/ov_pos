<?php
// application/core/MY_Controller.php

class MY_Controller extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->library('user_agent');
    }

    /**
     * Determines whether to serve PWA version
     */
    protected function should_serve_pwa()
    {
        // Check if PWA is enabled in config
        $pwa_enabled = $this->config->item('enable_pwa') !== FALSE 
            ? (bool)$this->config->item('enable_pwa') 
            : TRUE;

        if (!$pwa_enabled) {
            return FALSE;
        }

        // Allow URL parameter to override (/?pwa=0 or /?pwa=1)
        if ($this->input->get('pwa') !== NULL) {
            return (bool)$this->input->get('pwa');
        }

        // Default to mobile detection
        return $this->agent->is_mobile();
    }

    /**
     * Load view with PWA detection
     * @param string $view The view file name (without extension)
     * @param array $data Data to pass to view
     * @param bool $pwa_folder Whether to look in pwa subfolder
     */
    protected function load_pwa_view($view, $data = array(), $pwa_folder = TRUE)
    {
        if ($this->should_serve_pwa() && $pwa_folder) {
            $this->load->view('pwa/' . $view, $data);
        } else {
            $this->load->view($view, $data);
        }
    }
}