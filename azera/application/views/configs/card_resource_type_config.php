<?php echo form_open('config_resource_types/save_resource_types', array('id' => 'resource_type_management_form', 'class' => 'form-horizontal')); ?>

<!-- Include card_layout.css -->
<style>
/* Card Styles for Resource Type Management */
.card {
  border: 1px solid #ddd;
  border-radius: 4px;
  margin-bottom: 10px;
  background-color: #f9f9f9;
  cursor: pointer;
  transition: all 0.2s ease;
}

.resource-type-card.active {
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

.resource-type-name {
  font-weight: bold;
  display: block;
  margin-bottom: 5px;
}

.resource-type-description {
  font-size: 12px;
  color: #777;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 220px;
}

.delete-resource-type {
  position: absolute;
  top: 15px;
  right: 15px;
  cursor: pointer;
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
</style>

<div id="config_wrapper">
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <h3 class="panel-title"><?php echo $this->lang->line('config_resource_type_configuration'); ?></h3>
          <button type="button" class="btn btn-sm btn-primary pull-right" id="add-new-resource-type">
            <span class="glyphicon glyphicon-plus"></span> <?php echo $this->lang->line('common_add'); ?>
          </button>
        </div>
        <div class="panel-body">
          <p class="help-block"><?php echo $this->lang->line('config_resource_type_info'); ?></p>
          <div id="resource-type-cards">
            <!-- Resource type cards will be rendered here via AJAX -->
            <!-- This is loaded by ajax_resource_type_cards call -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Resource Type Modal -->
<div class="modal fade" id="resource-type-modal" tabindex="-1" role="dialog" aria-labelledby="resource-type-modal-label">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="resource-type-modal-label"><?php echo $this->lang->line('config_resource_type'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="resource-type-name"><?php echo $this->lang->line('config_resource_type_name'); ?></label>
          <input type="text" class="form-control" id="resource-type-name">
          <input type="hidden" id="resource-type-id" value="">
        </div>
        <div class="form-group">
          <label for="resource-type-description"><?php echo $this->lang->line('config_resource_type_description'); ?></label>
          <textarea class="form-control" id="resource-type-description" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-resource-type"><?php echo $this->lang->line('common_save'); ?></button>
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
$('#resource-type-modal').modal({show: false});

// Add modal event handlers for logging
$('#resource-type-modal').each(function() {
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
  resource_type_name_required: '<?php echo $this->lang->line('config_resource_type_name_required'); ?>',
  confirm_resource_type_delete: '<?php echo $this->lang->line('config_confirm_resource_type_delete'); ?>',
  resource_type_has_resources: '<?php echo $this->lang->line('config_resource_type_has_resources'); ?>'
};
var SITE_URL = '<?php echo site_url(); ?>';

$(document).ready(function() {
  // Initialize Bootstrap modals
  $("#resource-type-modal").modal({show: false});
  
  // Log that modals were initialized
  if (typeof logDebug === 'function') {
    logDebug('Bootstrap modals initialized on page load');
    logDebug('Resource type modal initialized: ' + ($('#resource-type-modal').length > 0));
  }
  
  // Ensure Enter key works in modals
  $('#resource-type-name, #resource-type-description').keypress(function(e) {
    if (e.which === 13) { // Enter key
      $('#save-resource-type').click();
      return false;
    }
  });
  
  // Improve modal button handling
  $('#add-new-resource-type').off('click').on('click', function(e) {
    e.preventDefault();
    $('#resource-type-id').val('');
    $('#resource-type-name').val('');
    $('#resource-type-description').val('');
    $('#resource-type-modal').modal('show');
    if (typeof logDebug === 'function') {
      logDebug('Add Resource Type button clicked, showing modal');
    }
  });

  // Load resource types initially
  $.get(SITE_URL + '/config_resource_types/ajax_resource_type_cards', function(html) {
    $('#resource-type-cards').html(html);
    if (typeof logDebug === 'function') {
      logDebug('Resource type cards loaded via AJAX');
    }
  }).fail(function(xhr, status, error) {
    if (typeof logError === 'function') {
      logError('Failed to load resource type cards: ' + error);
    }
  });
});
</script>

<!-- Resource Type Management JavaScript -->
<script>
// Event handlers bound outside document ready to avoid duplicate binding
// Edit resource type handler (double click)
$(document).on('dblclick', '.resource-type-card', function() {
  var resourceTypeId = $(this).data('resource-type-id');
  var resourceTypeName = $(this).find('.resource-type-name').text();
  var resourceTypeDescription = $(this).data('resource-type-description');
  
  $('#resource-type-id').val(resourceTypeId);
  $('#resource-type-name').val(resourceTypeName);
  $('#resource-type-description').val(resourceTypeDescription);
  $('#resource-type-modal').modal('show');
  if (typeof logDebug === 'function') {
    logDebug('Editing resource type: ' + resourceTypeId + ' - ' + resourceTypeName);
  }
});

// Delete resource type handler
$(document).on('click', '.delete-resource-type', function(e) {
  e.stopPropagation();
  var resourceTypeId = $(this).closest('.resource-type-card').data('resource-type-id');
  if (typeof logDebug === 'function') {
    logDebug('Attempting to delete resource type: ' + resourceTypeId);
  }
  
  // First check if this resource type has resources
  $.get(SITE_URL + '/config_resource_types/check_resource_type_has_resources/' + resourceTypeId, function(data) {
    if (data.has_resources) {
      // Show warning
      window.alert(LABELS.resource_type_has_resources);
      if (typeof logDebug === 'function') {
        logDebug('Cannot delete resource type with resources');
      }
    } else {
      // Confirm deletion
      if (window.confirm(LABELS.confirm_resource_type_delete)) {
        $.post(SITE_URL + '/config_resource_types/delete_resource_type', {
          resource_type_id: resourceTypeId
        }, function(result) {
          if (result.success) {
            // Reload resource type cards
            $.get(SITE_URL + '/config_resource_types/ajax_resource_type_cards', function(html) {
              $('#resource-type-cards').html(html);
            });
            $.notify({ message: result.message }, { type: 'success' });
          } else {
            $.notify({ message: result.message }, { type: 'danger' });
            if (typeof logError === 'function') {
              logError('Failed to delete resource type: ' + result.message);
            }
          }
        }, 'json');
      }
    }
  }, 'json');
});

// Save resource type handler
$('#save-resource-type').on('click', function() {
  var resourceTypeId = $('#resource-type-id').val();
  var resourceTypeName = $('#resource-type-name').val();
  var resourceTypeDescription = $('#resource-type-description').val();
  
  if (!resourceTypeName) {
    window.alert(LABELS.resource_type_name_required);
    if (typeof logDebug === 'function') {
      logDebug('Cannot save resource type: Name required');
    }
    return;
  }
  
  if (typeof logDebug === 'function') {
    logDebug('Saving resource type: ID=' + resourceTypeId + ', Name=' + resourceTypeName);
  }
  
  $.post(SITE_URL + '/config_resource_types/save_resource_type', {
    resource_type_id: resourceTypeId,
    type_name: resourceTypeName,
    type_description: resourceTypeDescription
  }, function(result) {
    if (result.success) {
      $('#resource-type-modal').modal('hide');
      // Reload resource type cards
      $.get(SITE_URL + '/config_resource_types/ajax_resource_type_cards', function(html) {
        $('#resource-type-cards').html(html);
      });
      $.notify({ message: result.message }, { type: 'success' });
      if (typeof logDebug === 'function') {
        logDebug('Resource type saved successfully');
      }
    } else {
      $.notify({ message: result.message }, { type: 'danger' });
      if (typeof logError === 'function') {
        logError('Failed to save resource type: ' + result.message);
      }
    }
  }, 'json');
});
</script>
