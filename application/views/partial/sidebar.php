<!-- Modern Two-Panel Sidebar Structure -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/sidebar.css'); ?>"/>

<div class="sidebar-container">
  <!-- Primary sidebar with icons only -->
  <div class="primary-sidebar">
    <?php 
    // Define a mapping of module IDs to their corresponding icons
    $module_icons = array(
      'home' => 'images/menubar/home.png',
      'customers' => 'images/menubar/customers.png',
      'items' => 'images/menubar/items.png',
      'item_kits' => 'images/menubar/item_kits.png',
      'suppliers' => 'images/menubar/suppliers.png',
      'reports' => 'images/menubar/reports.png',
      'receivings' => 'images/menubar/receivings.png',
      'sales' => 'images/menubar/sales.png',
      'employees' => 'images/menubar/employees.png',
      'expenses' => 'images/menubar/expenses.png',
      'expenses_categories' => 'images/menubar/expenses_categories.png',
      'giftcards' => 'images/menubar/giftcards.png',
      'taxes' => 'images/menubar/taxes.png',
      'attributes' => 'images/menubar/attributes.png',
      'cashups' => 'images/menubar/cashups.png',
      'messages' => 'images/menubar/messages.png',
      'groups' => 'images/menubar/customers.png',
      'office' => 'images/menubar/office.png',
      'config' => 'images/menubar/config.png',
      'mobile_devices' => 'images/menubar/config.png',
    );

    // Group modules for submenu structure - this is where we define the grouping
    $module_groups = array(
      // 'home' => array('home'),
      'employees' => array('employees'),
      'items' => array('items', 'item_kits', 'attributes'),
      'customers' => array('customers', 'messages', 'groups'),
      'suppliers' => array('suppliers','messages','groups'),
      'receivings' => array('receivings'),
      'sales' => array('sales', 'giftcards'),
      'expenses' => array('expenses', 'expenses_categories','cashups', 'taxes'),
      'reports' => array('dashboard', 'reports'),
      'config' => array('config', 'mobile_devices', 'office'),
    );

    // Current active module
    $active_module = $this->uri->segment(1);
    $active_group = '';

    // Find the active group
    foreach ($module_groups as $group => $modules) {
      if (in_array($active_module, $modules)) {
        $active_group = $group;
        break;
      }
    }

    // Display main sidebar items (group headers only)
    foreach ($module_groups as $group => $modules) {
      // Check if this group is allowed (if at least one module in the group is allowed)
      $group_allowed = false;
      foreach ($modules as $module_id) {
        foreach ($allowed_modules as $allowed_module) {
          if ($allowed_module->module_id == $module_id) {
            $group_allowed = true;
            break 2;
          }
        }
      }

      // Only show the group if at least one module in it is allowed
      if ($group_allowed) {
        echo '<div class="menu-item ' . ($group == $active_group ? 'active' : '') . '" data-group="' . $group . '">';
        echo '<img src="' . base_url() . $module_icons[$group] . '" class="menu-icon" alt="' . $this->lang->line('module_' . $group) . '">';
        echo '</div>';
      }
    }
    ?>
    
    <!-- Settings and info buttons at bottom -->
    <div class="sidebar-footer">
      <!-- <div class="menu-item" data-group="info">
        <i class="glyphicon glyphicon-info-sign menu-icon"></i>
      </div> -->
      <div class="menu-item" data-group="profile">
        <i class="glyphicon glyphicon-off"></i>
      </div>
    </div>
  </div>

  <!-- Secondary sidebar with submenu items -->
  <div class="secondary-sidebar">
    <?php
    // Generate submenus for each group
    foreach ($module_groups as $group => $modules) {
      echo '<div id="submenu-' . $group . '" class="submenu ' . ($group == $active_group ? 'active' : '') . '">';
      
      // Group title
      echo '<div class="module-title">' . $this->lang->line('module_' . $group) . '</div>';
      
      // Submenu items
      foreach ($modules as $module_id) {
        // Check if this module is allowed
        $module_allowed = false;
        foreach ($allowed_modules as $allowed_module) {
          if ($allowed_module->module_id == $module_id) {
            $module_allowed = true;
            break;
          }
        }

        if ($module_allowed) {
          $is_active = ($module_id == $active_module);
          $highlighted = ($module_id == $group); // Highlight the primary module in each group
          
          // Determine the CSS class based on active state
          $item_class = 'submenu-item';
          if ($is_active) $item_class .= ' active';
          if ($highlighted) $item_class .= ' highlighted';
          
          echo '<a href="' . site_url($module_id) . '" class="' . $item_class . '">';
          echo $this->lang->line('module_' . $module_id);
          echo '</a>';
        }
      }
      
      echo '</div>';
    }

    // // Info submenu
    // echo '<div id="submenu-info" class="submenu">';
    // echo '<div class="module-title">Information</div>';
    // echo '<div class="submenu-item">' . $this->lang->line('common_welcome') . ' ' . $user_info->first_name . ' ' . $user_info->last_name . '</div>';
    // echo '<div class="submenu-item">Version: ' . $this->config->item('application_version') . '</div>';
    // echo '</div>';

    // Settings submenu
    echo '<div id="submenu-profile" class="submenu">';
    echo '<div class="module-title">Profile</div>';
    echo '<a href="' . site_url('home/change_password/' . $user_info->person_id) . '" class="submenu-item modal-dlg" data-btn-submit="' . $this->lang->line('common_submit') . '" title="' . $this->lang->line('employees_change_password') . '">' . $this->lang->line('employees_change_password') . '</a>';
    echo '<a href="javascript:void(0);" id="sidebar-logout" class="logout-link submenu-item">' . $this->lang->line('login_logout') . '</a>';
    echo '</div>';
    ?>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
  // Track sidebar state
  var sidebarState = {
    expanded: false,
    activeGroup: null
  };

  // Try to load saved state from localStorage
  try {
    var savedState = localStorage.getItem('sidebarState');
    if (savedState) {
      sidebarState = JSON.parse(savedState);
    }
  } catch (e) {
    console.log('Could not load sidebar state from localStorage');
  }

  // Function to save sidebar state to localStorage
  function saveSidebarState() {
    try {
      localStorage.setItem('sidebarState', JSON.stringify(sidebarState));
    } catch (e) {
      console.log('Could not save sidebar state to localStorage');
    }
  }

  // Function to toggle sidebar expansion
  function toggleSidebar(groupId) {
    // If clicking the already active group, toggle expansion
    if (sidebarState.activeGroup === groupId && sidebarState.expanded) {
      // Collapse sidebar
      $('.secondary-sidebar').removeClass('expanded');
      $('.wrapper').removeClass('shifted');
      sidebarState.expanded = false;
    } else {
      // Expand sidebar with new group
      // Set active group
      sidebarState.activeGroup = groupId;
      
      // Remove active class from all menu items
      $('.menu-item').removeClass('active');
      
      // Add active class to clicked item
      $('.menu-item[data-group="' + groupId + '"]').addClass('active');
      
      // Hide all submenus
      $('.submenu').removeClass('active');
      
      // Show the corresponding submenu
      $('#submenu-' + groupId).addClass('active');
      
      // Expand the secondary sidebar
      $('.secondary-sidebar').addClass('expanded');
      
      // Adjust content margin
      $('.wrapper').addClass('shifted');
      
      // Update state
      sidebarState.expanded = true;
    }
    
    // Save the updated state
    saveSidebarState();
  }

  // Show submenu when clicking on a main menu item
  $('.menu-item').on('click', function() {
    var groupId = $(this).data('group');
    toggleSidebar(groupId);
  });
  
  // Initialize sidebar based on current active module or saved state
  var currentActiveGroup = null;
  
  // First try to detect active module from URL
  if ($('.menu-item.active').length > 0) {
    currentActiveGroup = $('.menu-item.active').data('group');
  }
  
  // If we have a saved active group, use that instead
  if (sidebarState.activeGroup) {
    currentActiveGroup = sidebarState.activeGroup;
  }
  
  // If we found an active group, initialize the sidebar
  if (currentActiveGroup) {
    // Set active menu item
    $('.menu-item').removeClass('active');
    $('.menu-item[data-group="' + currentActiveGroup + '"]').addClass('active');
    
    // Set active submenu
    $('.submenu').removeClass('active');
    $('#submenu-' + currentActiveGroup).addClass('active');
    
    // Expand sidebar if it was previously expanded
    if (sidebarState.expanded) {
      $('.secondary-sidebar').addClass('expanded');
      $('.wrapper').addClass('shifted');
    }
  }
  
  // Close sidebar when clicking outside
  $(document).on('click', function(e) {
    if (!$(e.target).closest('.sidebar-container').length && 
        !$(e.target).closest('.menu-item').length && 
        sidebarState.expanded) {
      // Collapse sidebar
      $('.secondary-sidebar').removeClass('expanded');
      $('.wrapper').removeClass('shifted');
      sidebarState.expanded = false;
      saveSidebarState();
    }
  });
  
  // Update the JavaScript to use class selector
  $(".logout-link").click(function(event) {
      // Existing logout code
  });

  // Handle ESC key to close sidebar
  $(document).keyup(function(e) {
    if (e.key === "Escape" && sidebarState.expanded) {
      $('.secondary-sidebar').removeClass('expanded');
      $('.wrapper').removeClass('shifted');
      sidebarState.expanded = false;
      saveSidebarState();
    }
  });
});
</script>
