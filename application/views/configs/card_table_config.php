<?php echo form_open('config/save_tables', array('id' => 'table_management_form', 'class' => 'form-horizontal')); ?>

<!-- Include card_layout.css -->
<style>
/* Card Styles for Table Management */
.card {
  border: 1px solid #ddd;
  border-radius: 4px;
  margin-bottom: 10px;
  background-color: #f9f9f9;
  cursor: pointer;
  transition: all 0.2s ease;
}

.location-card.active {
  background-color: #e8f0fe;
  border-color: #5b9bd5;
}

.card:hover {
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.card-body {
  padding: 15px;
  position: relative;
}

.location-name {
  font-weight: bold;
  margin-bottom: 5px;
}

.table-count {
  font-size: 12px;
  color: #ffffff;
}

.delete-location, .delete-table, .delete-resource-type {
  position: absolute;
  top: 15px;
  right: 15px;
  cursor: pointer;
}

.delete-location i, .delete-table i, .delete-resource-type i {
  color: #d9534f;
}

/* Panel Headings */
.panel-heading {
  position: relative;
  min-height: 50px;
}

.panel-heading .btn {
  position: absolute;
  top: 8px;
  right: 10px;
}

.panel-title {
  padding-top: 5px;
  display: inline-block;
}

#table-count {
  margin-top: 15px;
  font-style: italic;
}

/* Location section styling */
#location-cards {
  max-height: 500px;
  overflow-y: auto;
}

/* Table section styling */
#table-cards {
  max-height: 450px;
  overflow-y: auto;
}

#table-cards.disabled {
  opacity: 0.5;
  pointer-events: none;
}
</style>

<div id="config_wrapper">
  <div class="row">
   <!-- Resource Enable toggle -->
   <div class="row">
    <div class="col-md-8">
      <div class="form-group form-group-sm">	
        <?php echo form_label($this->lang->line('config_dinner_table_enable'), 'resource_enable', array('class' => 'control-label col-xs-2')); ?>
        <div class='col-xs-1'>
          <?php echo form_checkbox(array(
            'name' => 'resource_enable',
            'value' => 'resource_enable',
            'id' => 'resource_enable',
            'checked' => $this->config->item('resource_enable')));?>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
  <!-- Submit button for saving configuration -->
    <div class="col-md-3">
      <div class="form-group form-group-sm">
        <div class="col-xs-offset-1 col-xs-1">
          <button type="submit" id="submit" class="btn btn-primary btn-sm"><?php echo $this->lang->line('common_submit'); ?></button>
        </div>
      </div>
    </div>
  </div>
</div>

    <!-- Resource Types Panel -->
    <div class="col-md-3">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title"><?php echo $this->lang->line('config_resource_types'); ?></h3>
          <button type="button" class="btn btn-sm btn-primary pull-right" id="add-new-resource-type">
            <span class="glyphicon glyphicon-plus"></span> <?php echo $this->lang->line('common_add'); ?>
          </button>
        </div>
        <div class="panel-body">
          <div id="resource-type-cards">
            <!-- Resource type cards will be rendered here via AJAX -->
          </div>
        </div>
      </div>
    </div>

    <!-- Location Configuration Panel -->
    <div class="col-md-3">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title"><?php echo $this->lang->line('config_table_locations'); ?></h3>
          <button type="button" class="btn btn-sm btn-primary pull-right" id="add-new-location">
            <span class="glyphicon glyphicon-plus"></span> <?php echo $this->lang->line('common_add'); ?>
          </button>
        </div>
        <div class="panel-body">
          <div id="location-cards">
            <!-- Location cards will be rendered here via AJAX -->
            <!-- This is loaded by ajax_location_cards call -->
          </div>
        </div>
      </div>
    </div>

    <!-- Tables Panel -->
    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title location-title"><?php echo $this->lang->line('config_select_location'); ?></h3>
          <button type="button" class="btn btn-sm btn-primary pull-right" id="add-new-table">
            <span class="glyphicon glyphicon-plus"></span> <?php echo $this->lang->line('common_add'); ?>
          </button>
        </div>
        <div class="panel-body">
          <div id="table-cards">
            <!-- Table cards will be rendered here via AJAX -->
            <!-- This is loaded by ajax_table_cards call -->
          </div>
          <div class="text-muted" id="table-count"><?php echo $this->lang->line('config_total_resources'); ?></div>
        </div>
      </div>
    </div>
  </div>

<!-- Location Modal -->
<div class="modal fade" id="location-modal" tabindex="-1" role="dialog" aria-labelledby="location-modal-label">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="location-modal-label"><?php echo $this->lang->line('config_table_location'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="location-name"><?php echo $this->lang->line('config_table_location_name'); ?></label>
          <input type="text" class="form-control" id="location-name">
          <input type="hidden" id="location-id" value="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-location"><?php echo $this->lang->line('common_save'); ?></button>
      </div>
    </div>
  </div>
</div>

<!-- Table Modal (Resource) -->
<div class="modal fade" id="table-modal" tabindex="-1" role="dialog" aria-labelledby="table-modal-label">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="table-modal-label"><?php echo $this->lang->line('config_dinner_table'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="resource-type"><?php echo $this->lang->line('config_resource_type'); ?></label>
          <select class="form-control" id="resource-type">
            <?php foreach($resource_types as $type): ?>
            <option value="<?php echo $type['resource_type_id']; ?>"><?php echo $type['type_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="table-name"><?php echo $this->lang->line('config_resource_name'); ?></label>
          <input type="text" class="form-control" id="table-name">
          <input type="hidden" id="table-id" value="">
          <input type="hidden" id="resource-location-id" value="">
        </div>
        <div class="form-group">
          <label for="table-description"><?php echo $this->lang->line('config_resource_description'); ?></label>
          <textarea class="form-control" id="table-description" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-table"><?php echo $this->lang->line('common_save'); ?></button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
// Global error tracking
// Log errors to console
function logError(error) {
  console.error('Error:', error);
}

// Debug logging function
function logDebug(message) {
  console.log('[DEBUG]:', message);
}

// Initialize Bootstrap modals
$('#location-modal').modal({show: false});
$('#table-modal').modal({show: false});

// Add modal event handlers for logging
$('#location-modal, #table-modal').each(function() {
  var modalId = this.id;
  $(this).on('show.bs.modal', function(e) {
    logDebug(modalId + ' is about to show');
  });
  $(this).on('shown.bs.modal', function(e) {
    logDebug(modalId + ' has been shown');
  });
});

// Define language strings for use in JavaScript
var LABELS = {
  location_name_required: '<?php echo $this->lang->line('config_table_location_name_required'); ?>',
  table_name_required: '<?php echo $this->lang->line('config_dinner_table_name_required'); ?>',
  confirm_location_delete: '<?php echo $this->lang->line('config_confirm_table_location_delete'); ?>',
  confirm_table_delete: '<?php echo $this->lang->line('config_confirm_dinner_table_delete'); ?>',
  total_tables: '<?php echo $this->lang->line('config_total_tables'); ?>',
  location_has_tables_warning: '<?php echo $this->lang->line('config_location_has_tables'); ?>',
  select_location_first: '<?php echo $this->lang->line('config_select_location_first'); ?>',
  select_location: '<?php echo $this->lang->line('config_select_location'); ?>',
  // Resource type specific labels
  resource_type_name_required: '<?php echo $this->lang->line('config_resource_type_name_required'); ?>',
  confirm_resource_type_delete: '<?php echo $this->lang->line('config_confirm_resource_type_delete'); ?>',
  resources: '<?php echo $this->lang->line('config_resources'); ?>',
  resource_type_has_resources: '<?php echo $this->lang->line('config_resource_type_has_resources'); ?>'
};
var SITE_URL = '<?php echo site_url(); ?>';

$(document).ready(function() {
  // Initialize resource enable/disable toggle
  var enable_disable_resource_enable = (function() {
    var resource_enable = $("#resource_enable").is(":checked");
    $("#add-new-table").prop("disabled", !resource_enable);
    if(!resource_enable) {
      $("#table-cards").addClass("disabled");
    } else {
      $("#table-cards").removeClass("disabled");
    }
    return arguments.callee;
  })();

  $("#resource_enable").change(enable_disable_resource_enable);
  
  // Initialize Bootstrap modals
  $("#location-modal").modal({show: false});
  $("#table-modal").modal({show: false});
  $("#resource-type-modal").modal({show: false});
  
  // Log that modals were initialized
  if (typeof logDebug === 'function') {
    logDebug('Bootstrap modals initialized on page load');
    logDebug('Location modal initialized: ' + ($('#location-modal').length > 0));
    logDebug('Table modal initialized: ' + ($('#table-modal').length > 0));
    logDebug('Resource type modal initialized: ' + ($('#resource-type-modal').length > 0));
  }
  
  // Ensure Enter key works in modals
  $('#location-name').keypress(function(e) {
    if (e.which === 13) { // Enter key
      $('#save-location').click();
      return false;
    }
  });
  
  $('#table-name').keypress(function(e) {
    if (e.which === 13) { // Enter key
      $('#save-table').click();
      return false;
    }
  });
  
  // Improve modal button handling
  $('#add-new-location').off('click').on('click', function(e) {
    e.preventDefault();
    $('#location-id').val('');
    $('#location-name').val('');
    $('#location-modal').modal('show');
    if (typeof logDebug === 'function') {
      logDebug('Add Location button clicked, showing modal manually');
    }
  });
  
  $('#add-new-table').off('click').on('click', function(e) {
    e.preventDefault();
    if ($('.location-card.active').length === 0) {
      window.alert(LABELS.select_location_first || 'Please select a location first');
      if (typeof logDebug === 'function') {
        logDebug('Add Table button clicked but no location selected');
      }
      return false;
    }
    
    // Clear previous values
    $('#table-id').val('');
    $('#table-name').val('');
    $('#table-description').val('');
    $('#resource-location-id').val(currentLocationId);
    
    // Make sure resource types are loaded
    $.ajax({
      url: SITE_URL + '/config_resource_types/ajax_resource_types',
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        if (data.resource_types && data.resource_types.length > 0) {
          // Clear and repopulate the dropdown
          $('#resource-type').empty();
          $.each(data.resource_types, function(index, type) {
            $('#resource-type').append(
              $('<option></option>').val(type.resource_type_id).text(type.type_name)
            );
          });
          
          // Now show the modal
          $('#table-modal').modal('show');
          
          if (typeof logDebug === 'function') {
            logDebug('Add Table button clicked, modal shown with ' + data.resource_types.length + ' resource types');
          }
        } else {
          window.alert('No resource types available. Please create at least one resource type first.');
        }
      },
      error: function(xhr, status, error) {
        console.error('Failed to load resource types:', error);
        window.alert('Failed to load resource types. Please try again.');
      }
    });
  });

  // Load all locations initially
  $.get(SITE_URL + '/config/ajax_location_cards', function(html) {
    $('#location-cards').html(html);
    if (typeof logDebug === 'function') {
      logDebug('Location cards loaded via AJAX');
    }
  }).fail(function(xhr, status, error) {
    if (typeof logError === 'function') {
      logError('Failed to load location cards: ' + error);
    }
  });
});
</script>

<!-- Table Management JavaScript -->
<script>
// Add global variable to track current location
var currentLocationId = null;

// Helper functions for loading data
function loadLocations() {
  $.get(SITE_URL + '/config/ajax_location_cards', function(html) {
    $('#location-cards').html(html);
    
    // If we had a selected location, maintain that selection
    if (currentLocationId) {
      $('.location-card[data-location-id="' + currentLocationId + '"]').addClass('active');
    }
    
    if (typeof logDebug === 'function') {
      logDebug('Location cards refreshed with selected ID: ' + currentLocationId);
    }
  }).fail(function(xhr, status, error) {
    if (typeof logError === 'function') {
      logError('Failed to load locations: ' + error);
    }
  });
}

function loadTables(locationId) {
  $.get(SITE_URL + '/config/ajax_table_cards/' + locationId, function(html) {
    $('#table-cards').html(html);
    updateTableCount();
    
    // Add click handler for table cards to support editing
    $('.table-card').off('click').on('click', function() {
      var resourceId = $(this).data('table-id');
      var resourceTypeId = $(this).data('resource-type-id');
      var resourceName = $(this).find('.table-name').text();
      var resourceDescription = $(this).find('.resource-description').text();
      
      editResource(resourceId, resourceTypeId, resourceName, resourceDescription);
    });
    
    if (typeof logDebug === 'function') {
      logDebug('Resource cards loaded for location: ' + locationId);
    }
  }).fail(function(xhr, status, error) {
    if (typeof logError === 'function') {
      logError('Failed to load resources: ' + error);
    }
  });
}

function updateTableCount() {
  var count = $('.table-card').length;
  $('#table-count').text(count + ' ' + (count === 1 ? LABELS.resources : LABELS.resources));
  if (typeof logDebug === 'function') {
    logDebug('Table count updated: ' + count);
  }
}

// Event handlers bound outside document ready to avoid duplicate binding
// Location card click handler
$(document).on('click', '.location-card', function() {
  $('.location-card').removeClass('active');
  $(this).addClass('active');
  currentLocationId = $(this).data('location-id');
  loadTables(currentLocationId);
  $('.location-title').text($(this).find('.location-name').text());
  
  if (typeof logDebug === 'function') {
    logDebug('Location selected: ' + currentLocationId + ' - ' + $(this).find('.location-name').text());
  }
});

// Delete location handler
$(document).on('click', '.delete-location', function(e) {
  e.stopPropagation();
  var locationId = $(this).closest('.location-card').data('location-id');
  if (typeof logDebug === 'function') {
    logDebug('Attempting to delete location: ' + locationId);
  }
  
  // First check if this location has tables
  $.get(SITE_URL + '/config/check_location_has_tables/' + locationId, function(data) {
    if (data.has_tables) {
      // Show warning
      window.alert(LABELS.location_has_tables_warning);
      if (typeof logDebug === 'function') {
        logDebug('Cannot delete location with tables');
      }
    } else {
      // Confirm deletion
      if (window.confirm(LABELS.confirm_location_delete)) {
        $.post(SITE_URL + '/config/delete_location', {
          location_id: locationId
        }, function(result) {
          if (result.success) {
            loadLocations();
            if (currentLocationId == locationId) {
              // Reset current location
              currentLocationId = null;
              $('#table-cards').empty();
              $('.location-title').text(LABELS.select_location);
              if (typeof logDebug === 'function') {
                logDebug('Reset current location as it was deleted');
              }
            }
            $.notify({ message: result.message }, { type: 'success' });
          } else {
            $.notify({ message: result.message }, { type: 'danger' });
            if (typeof logError === 'function') {
              logError('Failed to delete location: ' + result.message);
            }
          }
        }, 'json');
      }
    }
  }, 'json');
});

// Delete table handler
$(document).on('click', '.delete-table', function(e) {
  e.stopPropagation();
  var tableId = $(this).closest('.table-card').data('table-id');
  if (typeof logDebug === 'function') {
    logDebug('Attempting to delete table: ' + tableId);
  }
  
  if (window.confirm(LABELS.confirm_table_delete)) {
    $.post(SITE_URL + '/config/delete_table', {
      table_id: tableId
    }, function(result) {
      if (result.success) {
        loadTables(currentLocationId);
        loadLocations(); // Refresh location counts
        $.notify({ message: result.message }, { type: 'success' });
      } else {
        $.notify({ message: result.message }, { type: 'danger' });
        if (typeof logError === 'function') {
          logError('Failed to delete table: ' + result.message);
        }
      }
    }, 'json');
  }
});

// Edit location handler (double click)
$(document).on('dblclick', '.location-card', function() {
  var locationId = $(this).data('location-id');
  var locationName = $(this).find('.location-name').text();
  
  $('#location-id').val(locationId);
  $('#location-name').val(locationName);
  $('#location-modal').modal('show');
  if (typeof logDebug === 'function') {
    logDebug('Editing location: ' + locationId + ' - ' + locationName);
  }
});

// Edit resource function
function editResource(resourceId, resourceTypeId, resourceName, resourceDescription) {
  // First, load resource types via AJAX
  $.ajax({
    url: SITE_URL + '/config_resource_types/ajax_resource_types',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.resource_types && data.resource_types.length > 0) {
        // Clear and repopulate the dropdown
        $('#resource-type').empty();
        $.each(data.resource_types, function(index, type) {
          var option = $('<option></option>').val(type.resource_type_id).text(type.type_name);
          
          // Select the current type
          if (type.resource_type_id == resourceTypeId) {
            option.attr('selected', 'selected');
          }
          
          $('#resource-type').append(option);
        });
        
        // Set values in the form
        $('#table-id').val(resourceId);
        $('#table-name').val(resourceName);
        $('#table-description').val(resourceDescription);
        $('#resource-location-id').val(currentLocationId);
        
        // Show the modal
        $('#table-modal').modal('show');
        
        if (typeof logDebug === 'function') {
          logDebug('Editing resource: ' + resourceId + ' - ' + resourceName);
        }
      } else {
        window.alert('No resource types available. Please create at least one resource type first.');
      }
    },
    error: function(xhr, status, error) {
      console.error('Failed to load resource types:', error);
      window.alert('Failed to load resource types. Please try again.');
    }
  });
}

// Edit table handler (double click)
$(document).on('dblclick', '.table-card', function() {
  var resourceId = $(this).data('table-id');
  var resourceTypeId = $(this).data('resource-type-id');
  var resourceName = $(this).find('.table-name').text();
  var resourceDescription = $(this).find('.resource-description').text();
  
  // Call the edit resource function
  editResource(resourceId, resourceTypeId, resourceName, resourceDescription);
});

// Save location handler
$('#save-location').on('click', function() {
  var locationId = $('#location-id').val();
  var locationName = $('#location-name').val();
  
  if (!locationName) {
    window.alert(LABELS.location_name_required);
    if (typeof logDebug === 'function') {
      logDebug('Cannot save location: Name required');
    }
    return;
  }
  
  if (typeof logDebug === 'function') {
    logDebug('Saving location: ID=' + locationId + ', Name=' + locationName);
  }
  
  $.post(SITE_URL + '/config/save_location', {
    location_id: locationId,
    location_name: locationName
  }, function(result) {
    if (result.success) {
      $('#location-modal').modal('hide');
      loadLocations();
      $.notify({ message: result.message }, { type: 'success' });
      if (typeof logDebug === 'function') {
        logDebug('Location saved successfully');
      }
    } else {
      $.notify({ message: result.message }, { type: 'danger' });
      if (typeof logError === 'function') {
        logError('Failed to save location: ' + result.message);
      }
    }
  }, 'json');
});

// Save table handler
$('#save-table').on('click', function() {
  var tableId = $('#table-id').val();
  var tableName = $('#table-name').val();
  var resourceTypeId = $('#resource-type').val();
  var tableDescription = $('#table-description').val();
  
  if (!tableName) {
    window.alert(LABELS.table_name_required);
    if (typeof logDebug === 'function') {
      logDebug('Cannot save table: Name required');
    }
    return;
  }
  
  if (typeof logDebug === 'function') {
    logDebug('Saving resource: ID=' + tableId + ', Name=' + tableName + ', Type=' + resourceTypeId + ', Location=' + currentLocationId);
  }
  
  $.post(SITE_URL + '/config/save_table', {
    table_id: tableId,
    table_name: tableName,
    resource_type_id: resourceTypeId,
    table_description: tableDescription,
    location_id: currentLocationId
  }, function(result) {
    if (result.success) {
      $('#table-modal').modal('hide');
      loadTables(currentLocationId);
      loadLocations(); // Refresh location counts
      $.notify({ message: result.message }, { type: 'success' });
      if (typeof logDebug === 'function') {
        logDebug('Table saved successfully');
      }
    } else {
      $.notify({ message: result.message }, { type: 'danger' });
      if (typeof logError === 'function') {
        logError('Failed to save table: ' + result.message);
      }
    }
  }, 'json');
});

// Initialize modals on DOM ready
$(function() {
  if (typeof logDebug === 'function') {
    logDebug('Running final initialization check...');
  }
  
  // Make sure modals are initialized
  if ($('#location-modal').length > 0) {
    try {
      $('#location-modal').modal({show: false});
      if (typeof logDebug === 'function') {
        logDebug('Location modal initialized');
      }
    } catch(e) {
      if (typeof logError === 'function') {
        logError('Failed to initialize location modal: ' + e.message);
      }
    }
  } else {
    if (typeof logError === 'function') {
      logError('CRITICAL: Location modal element not found in DOM!');
    }
  }
  
  if ($('#table-modal').length > 0) {
    try {
      $('#table-modal').modal({show: false});
      if (typeof logDebug === 'function') {
        logDebug('Table modal initialized');
      }
    } catch(e) {
      if (typeof logError === 'function') {
        logError('Failed to initialize table modal: ' + e.message);
      }
    }
  } else {
    if (typeof logError === 'function') {
      logError('CRITICAL: Table modal element not found in DOM!');
    }
  }
  
  // Add form submission handler to save ONLY the dinner table toggle using AJAX
  $('#table_management_form').on('submit', function(e) {
    e.preventDefault(); // Prevent standard form submission
    
    if (typeof logDebug === 'function') {
      logDebug('Form submission detected - saving ONLY resource enable setting via AJAX');
      logDebug('Resource enabled: ' + $('#resource_enable').is(':checked'));
    }
    
    // Submit ONLY the resource_enable checkbox value via AJAX
    $.ajax({
      url: '<?php echo site_url("config/save_tables"); ?>',
      type: 'POST',
      data: { resource_enable: $('#resource_enable').is(':checked') ? 'resource_enable' : '' },
      dataType: 'json',
      success: function(response) {
        if (response.success) {
          $.notify({ message: response.message }, { type: 'success' });
          if (typeof logDebug === 'function') {
            logDebug('Dinner table configuration saved successfully');
          }
        } else {
          $.notify({ message: response.message }, { type: 'danger' });
          if (typeof logError === 'function') {
            logError('Failed to save dinner table configuration: ' + response.message);
          }
        }
      },
      error: function(xhr, status, error) {
        $.notify({ message: 'Error saving configuration: ' + error }, { type: 'danger' });
        if (typeof logError === 'function') {
          logError('AJAX error while saving dinner table configuration: ' + error);
        }
      }
    });
  });
  
  // Initial load of locations
  loadLocations();
  
  // Initial load of resource types
  loadResourceTypes();
});

// Helper function to load resource types via AJAX
function loadResourceTypes() {
  $.get(SITE_URL + '/config_resource_types/ajax_resource_type_cards', function(html) {
    $('#resource-type-cards').html(html);
  }).fail(function(xhr, status, error) {
    if (typeof logError === 'function') {
      logError('Failed to load resource type cards: ' + error);
    }
  });
}

// Add new resource type button handler - use event delegation to ensure it works
$(document).on('click', '#add-new-resource-type', function(e) {
  e.preventDefault();
  $('#resource-type-id').val('');
  $('#resource-type-name').val('');
  $('#resource-type-description').val('');
  $('#resource-type-modal').modal('show');
});

// Edit resource type handler (double click)
$(document).on('dblclick', '.resource-type-card', function() {
  var resourceTypeId = $(this).data('resource-type-id');
  var resourceTypeName = $(this).find('.resource-type-name').text();
  var resourceTypeDescription = $(this).data('resource-type-description');
  
  $('#resource-type-id').val(resourceTypeId);
  $('#resource-type-name').val(resourceTypeName);
  $('#resource-type-description').val(resourceTypeDescription);
  $('#resource-type-modal').modal('show');
});

// Delete resource type handler
$(document).on('click', '.delete-resource-type', function(e) {
  e.stopPropagation();
  var resourceTypeId = $(this).closest('.resource-type-card').data('resource-type-id');
  
  // First check if this resource type has resources
  $.get(SITE_URL + '/config_resource_types/check_resource_type_has_resources/' + resourceTypeId, function(data) {
    if (data.has_resources) {
      // Show warning
      window.alert(LABELS.resource_type_has_resources || 'This resource type has resources assigned to it and cannot be deleted');
    } else {
      // Confirm deletion
      if (window.confirm(LABELS.confirm_resource_type_delete || 'Are you sure you want to delete this resource type?')) {
        $.post(SITE_URL + '/config_resource_types/delete_resource_type', {
          resource_type_id: resourceTypeId
        }, function(result) {
          if (result.success) {
            // Reload resource type cards
            loadResourceTypes();
            $.notify({ message: result.message }, { type: 'success' });
          } else {
            $.notify({ message: result.message }, { type: 'danger' });
          }
        }, 'json');
      }
    }
  }, 'json');
});

// Save resource type handler - use event delegation to ensure it works even if the modal is dynamically loaded
$(document).on('click', '#save-resource-type', function() {
  console.log('Save resource type button clicked');
  
  // Show loading indicator
  var $btn = $(this);
  var originalText = $btn.html();
  $btn.html('<i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Saving...');
  $btn.prop('disabled', true);
  
  var resourceTypeId = $('#resource-type-id').val();
  var resourceTypeName = $('#resource-type-name').val();
  var resourceTypeDescription = $('#resource-type-description').val();
  
  console.log('Resource Type Data:', {
    'ID': resourceTypeId || 'New (empty)',
    'Name': resourceTypeName,
    'Description': resourceTypeDescription
  });
  
  if (!resourceTypeName) {
    console.error('Validation failed: Resource type name is required');
    window.alert(LABELS.resource_type_name_required || 'Resource Type name is required');
    return;
  }
  
  // Log the URL and data being sent
  var postUrl = SITE_URL + '/config_resource_types/save_resource_type';
  console.log('Sending POST request to:', postUrl);
  
  var postData = {
    resource_type_id: resourceTypeId,
    type_name: resourceTypeName,
    type_description: resourceTypeDescription
  };
  console.log('POST data:', postData);
  
  $.ajax({
    url: postUrl,
    type: 'POST',
    data: postData,
    dataType: 'json',
    success: function(result) {
      console.log('Server response:', result);
      if (result.success) {
        console.log('Resource type saved successfully');
        $('#resource-type-modal').modal('hide');
        // Reload resource type cards
        loadResourceTypes();
        $.notify({ message: result.message }, { type: 'success' });
      } else {
        console.error('Server returned error:', result.message);
        $.notify({ message: result.message }, { type: 'danger' });
      }
    },
    error: function(xhr, status, error) {
      console.error('AJAX error details:', {
        status: status,
        error: error,
        responseText: xhr.responseText
      });
      try {
        var errorObj = JSON.parse(xhr.responseText);
        console.error('Parsed error:', errorObj);
      } catch(e) {
        console.error('Could not parse error response');
      }
      $.notify({ message: 'Error saving resource type: ' + error }, { type: 'danger' });
    },
    complete: function() {
      // Restore button state regardless of success or failure
      $btn.html(originalText);
      $btn.prop('disabled', false);
    }
  });
});
</script>

<!-- Include the Resource Type Modal -->
<?php $this->load->view('partial/resource_type_modal'); ?>

