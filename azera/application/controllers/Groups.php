<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once("Secure_Controller.php");

class Groups extends Secure_Controller
{
    public function __construct()
    {
        parent::__construct('groups');

        $this->load->library('form_validation');
        $this->load->model('Group');
        $this->load->model('Customer');
    }
    
    public function debug()
    {
        // This is a special debugging endpoint
        echo '<h2>Group Database Debug</h2>';
        
        // Check if groups table exists
        $tables = $this->db->list_tables();
        $has_groups_table = in_array($this->db->dbprefix('groups'), $tables);
        echo '<p>Groups table exists: ' . ($has_groups_table ? 'Yes' : 'No') . '</p>';
        
        if($has_groups_table) {
            // Get raw groups data - use proper table prefix
            $this->db->from('groups');
            $groups_query = $this->db->get();
            echo '<p>Found ' . $groups_query->num_rows() . ' groups in database</p>';
            
            if($groups_query->num_rows() == 0) {
                // Insert a test group
                $data = array(
                    'name' => 'Debug Test Group',
                    'description' => 'Created by debug script', 
                    'entity_type' => 0
                );
                
                $this->db->insert('groups', $data);
                echo '<p>Created test group: ' . ($this->db->affected_rows() ? 'Success' : 'Failed') . '</p>';
            }
            
            // Display all groups
            $this->db->from('groups');
            $groups = $this->db->get();
            
            echo '<table border="1" cellpadding="5"><tr><th>ID</th><th>Name</th><th>Description</th><th>Entity Type</th></tr>';
            foreach($groups->result() as $group) {
                echo '<tr>';
                echo '<td>' . $group->group_id . '</td>';
                echo '<td>' . $group->name . '</td>';
                echo '<td>' . $group->description . '</td>';
                echo '<td>' . $this->Group->get_entity_type_name($group->entity_type) . '</td>';
                echo '</tr>';
            }
            echo '</table>';
            
            // Test the search method directly
            echo '<h3>Search Method Test</h3>';
            $search_results = $this->Group->search('', 10, 0);
            echo '<p>Search results count: ' . $search_results->num_rows() . '</p>';
            
            if($search_results->num_rows() > 0) {
                echo '<pre>' . print_r($search_results->result_array(), true) . '</pre>';
            }
        }
    }

    public function index()
    {
        // Direct approach to clear any flash messages
        // This prevents specific issues with toast messages appearing on page load
        // Instead of destroying the whole session, we'll directly remove keys from the session data
        
        // Get raw session data
        $session_data = $this->session->all_userdata();
        
        // Find and remove any flash-related keys
        foreach ($session_data as $key => $value) {
            if (strpos($key, 'flash:') === 0 || $key === 'success' || $key === 'error') {
                $this->session->unset_userdata($key);
            }
        }
        
        $data['table_headers'] = $this->xss_clean(array(
            array('checkbox' => 'select'),
            array('field' => 'group_id', 'title' => $this->lang->line('common_id')),
            array('field' => 'name', 'title' => $this->lang->line('groups_name')),
            array('field' => 'description', 'title' => $this->lang->line('groups_description')),
            array('field' => 'entity_type', 'title' => 'Type'),
            array('field' => 'edit', 'title' => $this->lang->line('common_edit')),
            array('field' => 'delete', 'title' => $this->lang->line('common_delete'))
        ));

        $this->load->view('groups/manage', $data);
    }

    public function search()
    {
        $search = $this->input->get('search');
        $limit = $this->input->get('limit');
        $offset = $this->input->get('offset');
        $sort = $this->input->get('sort');
        $order = $this->input->get('order');
        
        $groups = $this->Group->search($search, isset($limit) ? $limit : 10, isset($offset) ? $offset : 0);
        $total_rows = $this->Group->get_found_rows($search);
        
        $data_rows = array();
        foreach($groups->result() as $group)
        {
            $entity_type_name = $this->Group->get_entity_type_name($group->entity_type);
            
            $data_rows[] = $this->xss_clean(array(
                'checkbox' => $group->group_id,
                'group_id' => $group->group_id,
                'name' => $group->name,
                'description' => $group->description,
                'entity_type' => $entity_type_name,
                'edit' => anchor('groups/view/' . $group->group_id, '<span class="glyphicon glyphicon-edit"></span>',
                    array('class' => 'modal-dlg', 'data-btn-submit' => $this->lang->line('common_submit'), 'title' => $this->lang->line('common_edit'))
                ),
                'delete' => anchor('#', '<span class="glyphicon glyphicon-trash"></span>',
                    array('class' => 'delete-group', 'data-group-id' => $group->group_id, 'title' => $this->lang->line('common_delete'))
                )
            ));
        }
        
        $response = array('total' => $total_rows, 'rows' => $data_rows);
        echo json_encode($response);
    }

    public function view($group_id = -1)
    {
        $data['group_info'] = $this->Group->get_info($group_id);
        $data['entity_types'] = $this->Group->get_entity_types();
        $data['selected_entity_type'] = $data['group_info']->entity_type;

        $this->load->view('groups/form', $data);
    }

    public function save($group_id = -1)
    {
        $this->form_validation->set_rules('name', 'lang:common_name', 'required');
        $this->form_validation->set_rules('entity_type', 'lang:common_entity_type', 'required|integer');

        $group_data = array(
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'entity_type' => $this->input->post('entity_type')
        );

        if($this->form_validation->run() == FALSE)
        {
            $data['group_info'] = $this->xss_clean($group_data);
            $data['entity_types'] = $this->Group->get_entity_types();
            $data['selected_entity_type'] = $data['group_info']['entity_type'];

            $this->load->view('groups/form', $data);
            return;
        }

        if($group_id == -1)
        {
            $group_id = $this->Group->save($group_data);

            if($group_id !== FALSE)
            {
                echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('groups_successful_adding'), 'id' => $group_id));
            }
            else
            {
                echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('groups_error_adding_updating')));
            }
        }
        else
        {
            if($this->Group->save($group_data, $group_id))
            {
                echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('groups_successful_updating'), 'id' => $group_id));
            }
            else
            {
                echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('groups_error_adding_updating')));
            }
        }
    }

    /*
     * Override the delete method from Secure_Controller.
     * Secure_Controller's delete() method returns FALSE by default,
     * which likely causes 'Method not allowed' when the framework checks
     * if the method exists and is accessible.
     */
    public function delete_post()
    {
        // Debug incoming request data
        error_log('Starting delete_post for Groups controller');
        
        // Read raw JSON data if available
        $json_data = json_decode(file_get_contents('php://input'), true);
        
        // Get group IDs to delete from JSON or POST data
        if (!empty($json_data) && isset($json_data['ids'])) {
            // Handle JSON data
            error_log('JSON DATA FOUND: ' . print_r($json_data, true));
            $groups_to_delete = $this->xss_clean($json_data['ids']);
        } else {
            // Fall back to normal POST data
            error_log('POST DATA: ' . print_r($_POST, true));
            $groups_to_delete = $this->xss_clean($this->input->post('ids'));
        }
        
        error_log('Groups to delete (final): ' . print_r($groups_to_delete, true));
        
        // If we have IDs to delete, proceed
        if (!empty($groups_to_delete)) {
            if($this->Group->delete_list($groups_to_delete)) {
                // Return JSON success response instead of using flashdata
                $message = $this->lang->line('groups_successful_deleted') . ' ' .
                    count($groups_to_delete) . ' ' . $this->lang->line('groups_one_or_multiple');
                echo json_encode(array('success' => TRUE, 'message' => $message));
            } else {
                // Return JSON error response
                echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('groups_cannot_be_deleted')));
            }
        } else {
            // Return JSON error response
            echo json_encode(array('success' => FALSE, 'message' => 'No groups specified for deletion'));
        }
    }
    
    /*
     * This is the actual delete method that will be called by CodeIgniter's routing.
     * We're keeping this simple and forwarding to delete_post which does the real work.
     */
    public function delete()
    {
        error_log('DELETE METHOD CALLED - using JSON response approach');
        
        // Read raw JSON data if available
        $json_data = json_decode(file_get_contents('php://input'), true);
        
        // Get group IDs to delete - check both JSON and POST
        if (!empty($json_data) && isset($json_data['ids'])) {
            // Handle JSON data
            error_log('JSON DATA FOUND: ' . print_r($json_data, true));
            $groups_to_delete = $this->xss_clean($json_data['ids']);
        } else {
            // Fall back to normal POST data
            error_log('POST DATA: ' . print_r($_POST, true));
            $groups_to_delete = $this->xss_clean($this->input->post('ids'));
        }
        
        error_log('Groups to delete (final): ' . print_r($groups_to_delete, true));
        
        // If we have IDs to delete, proceed
        if (!empty($groups_to_delete)) {
            if($this->Group->delete_list($groups_to_delete)) {
                // Return JSON success response
                $message = $this->lang->line('groups_successful_deleted') . ' ' .
                    count($groups_to_delete) . ' ' . $this->lang->line('groups_one_or_multiple');
                echo json_encode(array('success' => TRUE, 'message' => $message));
            } else {
                // Return JSON error response
                echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('groups_cannot_be_deleted')));
            }
        } else {
            // Return JSON error response
            echo json_encode(array('success' => FALSE, 'message' => 'No groups specified for deletion'));
        }
    }

    // Customers specific group management
    
    public function customers_manage($group_id)
    {
        $group_info = $this->Group->get_info($group_id);
        
        // Verify this group can be used for customers
        if($group_info->entity_type != Group::ENTITY_TYPE_CUSTOMER && $group_info->entity_type != Group::ENTITY_TYPE_BOTH)
        {
            redirect('groups');
        }
        
        $data['group_id'] = $group_id;
        $data['group_info'] = $group_info;
        $data['entity_type'] = Group::ENTITY_TYPE_CUSTOMER;
        
        $this->load->view('groups/customers_manage', $data);
    }
    
    public function customers_search($group_id)
    {
        $search = $this->input->get('search');
        $limit = $this->input->get('limit');
        $offset = $this->input->get('offset');
        $sort = $this->input->get('sort');
        $order = $this->input->get('order');
        
        // Get all customers in the group
        $customers_in_group = array();
        $group_members = $this->Group->get_entities_in_group($group_id, Group::ENTITY_TYPE_CUSTOMER);
        foreach($group_members->result() as $member)
        {
            $customers_in_group[] = $member->entity_id;
        }
        
        // Get all matching customers
        $customers = $this->Customer->search($search, isset($limit) ? $limit : 10, isset($offset) ? $offset : 0, $sort, $order);
        $total_rows = $this->Customer->get_found_rows($search);
        
        $data_rows = array();
        foreach($customers->result() as $customer)
        {
            // Check if customer is in the group
            $is_member = in_array($customer->person_id, $customers_in_group);
            
            $data_rows[] = $this->xss_clean(array(
                'customer_id' => $customer->person_id,
                'first_name' => $customer->first_name,
                'last_name' => $customer->last_name,
                'email' => $customer->email,
                'phone_number' => $customer->phone_number,
                'is_member' => $is_member ? 'Yes' : 'No',
                'action' => $is_member ?
                    anchor('groups/remove_customer/' . $group_id . '/' . $customer->person_id, '<span class="glyphicon glyphicon-remove"></span>',
                        array('class' => 'modal-dlg', 'data-btn-submit' => $this->lang->line('common_submit'), 'title' => $this->lang->line('groups_remove_member'))
                    ) :
                    anchor('groups/add_customer/' . $group_id . '/' . $customer->person_id, '<span class="glyphicon glyphicon-plus"></span>',
                        array('class' => 'modal-dlg', 'data-btn-submit' => $this->lang->line('common_submit'), 'title' => $this->lang->line('groups_add_member'))
                    )
            ));
        }
        
        echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
    }
    
    public function add_customer($group_id, $customer_id)
    {
        if($this->Group->add_entity($group_id, Group::ENTITY_TYPE_CUSTOMER, $customer_id))
        {
            echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('groups_entity_successful_add')));
        }
        else
        {
            echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('groups_entity_error_add')));
        }
    }
    
    public function remove_customer($group_id, $customer_id)
    {
        if($this->Group->remove_entity($group_id, Group::ENTITY_TYPE_CUSTOMER, $customer_id))
        {
            echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('groups_entity_successful_remove')));
        }
        else
        {
            echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('groups_entity_error_remove')));
        }
    }
}
?>
