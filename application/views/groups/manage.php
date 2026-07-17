<?php $this->load->view("partial/header"); ?>

<?php
// Add this code to debug session data
if (isset($_GET['debug_session']) && $_GET['debug_session'] == 1) {
    echo '<pre>SESSION DATA: ' . print_r($this->session->all_userdata(), true) . '</pre>';
}

// Handle flash messages and convert to JS notifications
// Only on non-direct page loads (check referrer)
$referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
$is_direct_load = empty($referrer);

// Skip flash messages on direct page loads
if (!$is_direct_load) {
    $success_message = $this->session->flashdata('success');
    if($success_message && trim($success_message) !== '') {
        echo '<script type="text/javascript">$(document).ready(function() { $.notify("' . $success_message . '", {type:"success"}); });</script>';
    }
    
    $error_message = $this->session->flashdata('error');
    if($error_message && trim($error_message) !== '') {
        echo '<script type="text/javascript">$(document).ready(function() { $.notify("' . $error_message . '", {type:"danger"}); });</script>';
    }
}
?>

<script type="text/javascript">
$(document).ready(function()
{
	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>

	table_support.init({
		employee_id: <?php echo $this->Employee->get_logged_in_employee_info()->person_id; ?>,
		resource: '<?php echo site_url($controller_name); ?>',
		headers: <?php echo json_encode($table_headers); ?>,
		pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
		uniqueId: 'group_id',
		enableActions: function()
		{
			var selected_length = $('.selected').length;
			var deleted = false;
			
			$.each($('.selected'), function(index, value)
			{
				deleted = deleted || $(value).find("td:eq(0)").text() == '0';
			});

			return selected_length > 0 && !deleted;
		}
	});
	
	// Handle clicks on delete-group links and the delete button
	function submitDeleteForm(ids) {
		// Create and submit a real HTML form
		var $form = $('<form>').attr({
			method: 'POST',
			action: '<?php echo site_url("groups/ajax_delete"); ?>'
		}).css('display', 'none').appendTo('body');
		
		// Add the group IDs
		if (Array.isArray(ids)) {
			$.each(ids, function(index, id) {
				$('<input>').attr({
					type: 'hidden',
					name: 'ids[]',
					value: id
				}).appendTo($form);
			});
		} else {
			$('<input>').attr({
				type: 'hidden',
				name: 'ids[]',
				value: ids
			}).appendTo($form);
		}
		
		// Add CSRF token
		var csrf_token = $('meta[name="csrf_token"]').attr('content');
		if (csrf_token) {
			$('<input>').attr({
				type: 'hidden',
				name: $('meta[name="csrf_name"]').attr('content') || 'csrf_ospos_v3',
				value: csrf_token
			}).appendTo($form);
		}
		
		// Debug output
		console.log('Submitting delete with IDs:', ids);
		
		// Submit the form and handle response with AJAX
		$.ajax({
			url: $form.attr('action'),
			type: 'POST',
			data: $form.serialize(),
			dataType: 'json',
			success: function(response) {
				console.log('Delete success:', response);
				if (response.success) {
					$.notify(response.message, { type: 'success' });
					// Refresh the table
					table_support.refresh();
				} else {
					$.notify(response.message || 'Delete failed', { type: 'danger' });
				}
			},
			error: function(xhr, status, error) {
				console.error('Delete error:', error);
				console.log('Response:', xhr.responseText);
				
				// Fallback to direct link for this item if AJAX fails
				if (!Array.isArray(ids) || ids.length === 1) {
					var single_id = Array.isArray(ids) ? ids[0] : ids;
					window.location.href = '<?php echo site_url("groups/delete_get"); ?>/' + single_id;
				} else {
					$.notify('Error: ' + error, { type: 'danger' });
				}
			}
		});
		
		// Remove the form after submission
		$form.remove();
	}
	
	// Direct method for individual delete icons with AJAX
	$(document).on('click', '.delete-group', function(e) {
		e.preventDefault();
		var group_id = $(this).data('group-id');
		
		if (confirm('<?php echo $this->lang->line("common_confirm_delete"); ?>')) {
			// Use AJAX instead of form submission
			$.ajax({
				url: '<?php echo site_url("groups/delete"); ?>',
				method: 'POST',
				dataType: 'json',
				data: {
					'ids[]': group_id,
					'<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
				},
				success: function(response) {
					console.log('Delete response:', response);
					if (response.success) {
						$.notify(response.message, { type: 'success' });
						// Refresh the table
						table_support.refresh();
					} else {
						$.notify(response.message || 'Delete failed', { type: 'danger' });
					}
				},
				error: function(xhr, status, error) {
					console.error('Delete error:', error);
					$.notify('Error: ' + error, { type: 'danger' });
				}
			});
		}
	});
	
	// Bulk delete button handler - properly works with table_support selection
	$('#delete').click(function(e) {
		e.preventDefault();
		var selected = table_support.selected_ids();
		
		console.log('Selected IDs for deletion:', selected);
		
		if (selected.length > 0 && confirm('<?php echo $this->lang->line("common_confirm_delete"); ?>')) {
			// Use AJAX for bulk deletion
			$.ajax({
				url: '<?php echo site_url("groups/delete"); ?>',
				method: 'POST',
				dataType: 'json',
				data: function() {
					var data = {
						'<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
					};
					
					// Add each selected ID
					$.each(selected, function(index, id) {
						data['ids[' + index + ']'] = id;
					});
					
					return data;
				}(),
				success: function(response) {
					console.log('Bulk delete response:', response);
					if (response.success) {
						$.notify(response.message, { type: 'success' });
						// Refresh the table
						table_support.refresh();
					} else {
						$.notify(response.message || 'Delete failed', { type: 'danger' });
					}
				},
				error: function(xhr, status, error) {
					console.error('Bulk delete error:', error);
					$.notify('Error: ' + error, { type: 'danger' });
				}
			});
		}
	});
});
</script>

<div id="title_bar" class="btn-toolbar">
	<button class='btn btn-info btn-sm pull-right modal-dlg' data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' data-href='<?php echo site_url($controller_name."/view"); ?>'
			title='<?php echo $this->lang->line($controller_name . '_new'); ?>'>
		<span class="glyphicon glyphicon-plus">&nbsp</span><?php echo $this->lang->line($controller_name . '_new'); ?>
	</button>
</div>

<div id="toolbar">
	<div class="pull-left form-inline" role="toolbar">
		<button id="delete" class="btn btn-default btn-sm print_hide">
			<span class="glyphicon glyphicon-trash">&nbsp</span><?php echo $this->lang->line("common_delete"); ?>
		</button>
	</div>
</div>

<div id="table_holder">
	<table id="table"></table>
</div>

<?php $this->load->view("partial/footer"); ?>
