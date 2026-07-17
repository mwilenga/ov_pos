<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Login extends MY_Controller  // Changed from CI_Controller to MY_Controller
{
    public function __construct()
    {
        parent::__construct();  // This will call MY_Controller's __construct
        $this->load->library('migration');
        // Removed $this->load->library('user_agent') since it's already loaded in MY_Controller
    }

    public function index()
    {
        if ($this->input->is_ajax_request() && $this->input->post('username')) {
            $response = ['success' => false];
        
            if (!$this->Employee->login($this->input->post('username'), $this->input->post('password'))) {
                $response['message'] = $this->lang->line('login_invalid_pin');
            } else {
                $response['success'] = true;
                $response['redirect'] = site_url('home');
            }
        
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        if($this->Employee->is_logged_in())
        {
            redirect('home');
        }

        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

        // Check which login form we're using
        if($this->config->item('login_form') == 'pin_code')
        {
            $this->form_validation->set_rules('username', 'lang:login_username', 'required');
            $this->form_validation->set_rules('password', 'lang:login_password', 'required|callback_pin_login_check');
        }
        else
        {
            $this->form_validation->set_rules('username', 'lang:login_username', 'required|callback_login_check');
        }

        if($this->form_validation->run() == FALSE)
        {
            // Always load employees data regardless of login_form configuration
            $data = [
                'employees' => $this->Employee->get_all()->result_array()
            ];
            
            // Use the inherited load_pwa_view method instead of should_serve_pwa
            $this->load_pwa_view('login', $data);
        }
        else
        {
            redirect('home');
        }
    }

    // Removed the should_serve_pwa method since it's now in MY_Controller

    public function pin_login_check($password)
    {
        $username = $this->input->post('username');
        
        if(!$this->installation_check())
        {
            $this->form_validation->set_message('pin_login_check', $this->lang->line('login_invalid_installation'));
            return FALSE;
        }

        if(!$this->migration->is_latest())
        {
            set_time_limit(3600);
            $this->migration->latest();
        }

        if(!$this->Employee->login($username, $password))
        {
            $this->form_validation->set_message('pin_login_check', $this->lang->line('login_invalid_pin'));
            return FALSE;
        }

        if($this->config->item('gcaptcha_enable'))
        {
            $g_recaptcha_response = $this->input->post('g-recaptcha-response');
            if(!$this->gcaptcha_check($g_recaptcha_response))
            {
                $this->form_validation->set_message('pin_login_check', $this->lang->line('login_invalid_gcaptcha'));
                return FALSE;
            }
        }

        return TRUE;
    }

    public function login_check($username)
    {
        // Existing login_check method remains unchanged
        if(!$this->installation_check())
        {
            $this->form_validation->set_message('login_check', $this->lang->line('login_invalid_installation'));
            return FALSE;
        }

        if(!$this->migration->is_latest())
        {
            set_time_limit(3600);
            $this->migration->latest();
        }

        $password = $this->input->post('password');

        if(!$this->Employee->login($username, $password))
        {
            $this->form_validation->set_message('login_check', $this->lang->line('login_invalid_username_and_password'));
            return FALSE;
        }

        if($this->config->item('gcaptcha_enable'))
        {
            $g_recaptcha_response = $this->input->post('g-recaptcha-response');
            if(!$this->gcaptcha_check($g_recaptcha_response))
            {
                $this->form_validation->set_message('login_check', $this->lang->line('login_invalid_gcaptcha'));
                return FALSE;
            }
        }

        return TRUE;
    }

    private function gcaptcha_check($response)
    {
        if(!empty($response))
        {
            $check = array(
                'secret'   => $this->config->item('gcaptcha_secret_key'),
                'response' => $response,
                'remoteip' => $this->input->ip_address()
            );

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($check));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

            $result = curl_exec($ch);

            curl_close($ch);

            $status = json_decode($result, TRUE);

            if(!empty($status['success']))
            {
                return TRUE;
            }
        }

        return FALSE;
    }

    
    private function installation_check()
    {
        // get PHP extensions and check that the required ones are installed
        $extensions = implode(', ', get_loaded_extensions());
        $keys = array('bcmath', 'intl', 'gd', 'openssl', 'mbstring', 'curl');
        $pattern = '/';
        foreach($keys as $key) 
        {
            $pattern .= '(?=.*\b' . preg_quote($key, '/') . '\b)';
        }
        $pattern .= '/i';
        $result = preg_match($pattern, $extensions);

        if(!$result)
        {
            error_log('Check your php.ini');
            error_log('PHP installed extensions: ' . $extensions);
            error_log('PHP required extensions: ' . implode(', ', $keys));
        }

        return $result;
    }
}