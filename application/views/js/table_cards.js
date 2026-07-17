$(document).ready(function() {
  var currentLocationId = null;
  
  // Load all locations initially
  loadLocations();
  
  // Location card click handler
  $(document).on('click', '.location-card', function() {
    $('.location-card').removeClass('active');
    $(this).addClass('active');
    currentLocationId = $(this).data('location-id');
    loadResources(currentLocationId);
    $('.location-title').text($(this).find('.location-name').text());
  });
  
  // Delete location handler
  $(document).on('click', '.delete-location', function(e) {
    e.stopPropagation();
    var locationId = $(this).closest('.location-card').data('location-id');
    
    // First check if this location has tables
    $.get(SITE_URL + '/config/check_location_has_tables/' + locationId, function(data) {
      if (data.has_tables) {
        // Show warning
        window.alert(LABELS.location_has_tables_warning);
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
                }
                $.notify({ message: result.message }, { type: 'success' });
              } else {
                $.notify({ message: result.message }, { type: 'danger' });
              }
            }, 'json');
          }
      }
    }, 'json');
  });
  
  // Delete resource handler
  $(document).on('click', '.delete-resource', function(e) {
    e.stopPropagation();
    var resourceId = $(this).closest('.resource-card').data('resource-id');
    
    if (window.confirm(LABELS.confirm_resource_delete)) {
        $.post(SITE_URL + '/config/delete_resource', {
          resource_id: resourceId
        }, function(result) {
          if (result.success) {
            loadResources(currentLocationId);
            loadLocations(); // Refresh location counts
            $.notify({ message: result.message }, { type: 'success' });
          } else {
            $.notify({ message: result.message }, { type: 'danger' });
          }
        }, 'json');
    }
  });
  
  // Add new location button
  $('#add-new-location').click(function() {
    $('#location-id').val('');
    $('#location-name').val('');
    $('#location-modal').modal('show');
  });
  
  // Add new resource button
  $('#add-new-resource').click(function() {
    if (!currentLocationId) {
      window.alert(LABELS.select_location_first);
      return;
    }
    
    $('#resource-id').val('');
    $('#resource-name').val('');
    $('#resource-description').val('');
    $('#resource-location-id').val(currentLocationId);
    $('#resource-modal').modal('show');
  });
  
  // Edit location handler
  $(document).on('dblclick', '.location-card', function() {
    var locationId = $(this).data('location-id');
    var locationName = $(this).find('.location-name').text();
    
    $('#location-id').val(locationId);
    $('#location-name').val(locationName);
    $('#location-modal').modal('show');
  });
  
  // Edit resource handler
  $(document).on('dblclick', '.resource-card', function() {
    var resourceId = $(this).data('resource-id');
    var resourceName = $(this).find('.resource-name').text();
    var resourceDescription = $(this).data('resource-description') || '';
    var resourceTypeId = $(this).data('resource-type-id');
    
    $('#resource-id').val(resourceId);
    $('#resource-name').val(resourceName);
    $('#resource-description').val(resourceDescription);
    $('#resource-type').val(resourceTypeId);
    $('#resource-location-id').val(currentLocationId);
    $('#resource-modal').modal('show');
  });
  
  // Save location
  $('#save-location').click(function() {
    var locationId = $('#location-id').val();
    var locationName = $('#location-name').val();
    
    if (!locationName) {
      window.alert(LABELS.location_name_required);
      return;
    }
    
    $.post(SITE_URL + '/config/save_location', {
      location_id: locationId,
      location_name: locationName
    }, function(result) {
      if (result.success) {
        $('#location-modal').modal('hide');
        loadLocations();
        $.notify({ message: result.message }, { type: 'success' });
      } else {
        $.notify({ message: result.message }, { type: 'danger' });
      }
    }, 'json');
  });
  
  // Save resource
  $('#save-resource').click(function() {
    var resourceId = $('#resource-id').val();
    var resourceName = $('#resource-name').val();
    var resourceDescription = $('#resource-description').val();
    var resourceTypeId = $('#resource-type').val();
    
    if (!resourceName) {
      window.alert(LABELS.resource_name_required);
      return;
    }
    
    $.post(SITE_URL + '/config/save_resource', {
      resource_id: resourceId,
      resource_name: resourceName,
      resource_description: resourceDescription,
      resource_type_id: resourceTypeId,
      location_id: currentLocationId
    }, function(result) {
      if (result.success) {
        $('#resource-modal').modal('hide');
        loadResources(currentLocationId);
        loadLocations(); // Refresh location counts
        $.notify({ message: result.message }, { type: 'success' });
      } else {
        $.notify({ message: result.message }, { type: 'danger' });
      }
    }, 'json');
  });
  
  // Helper functions
  function loadLocations() {
    $.get(SITE_URL + '/config/ajax_location_cards', function(html) {
      $('#location-cards').html(html);
      
      // If we had a selected location, maintain that selection
      if (currentLocationId) {
        $('.location-card[data-location-id="' + currentLocationId + '"]').addClass('active');
      }
    });
  }
  
  function loadResources(locationId) {
    $.get(SITE_URL + '/config/ajax_resource_cards/' + locationId, function(html) {
      $('#resource-cards').html(html);
      updateResourceCount();
    });
  }
  
  function updateResourceCount() {
    var count = $('.resource-card').length;
    $('#resource-count').text(LABELS.total_resources.replace('%d', count));
  }
});
