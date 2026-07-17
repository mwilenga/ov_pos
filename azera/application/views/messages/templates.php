<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
    dialog_support.init("a.modal-dlg");
</script>

<div id="title_bar" class="btn-toolbar">
	<a href='<?php echo site_url("messages/template/-1"); ?>' 
	   class='btn btn-info btn-sm pull-right modal-dlg' 
	   data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' 
	   title='<?php echo $this->lang->line('messages_new_template'); ?>'>
		<span class="glyphicon glyphicon-plus-sign"></span> <?php echo $this->lang->line('messages_new_template'); ?>
	</a>
	
	<button class='btn btn-default btn-sm pull-right' style="margin-right: 5px;"
			onclick="window.location.href='<?php echo site_url("messages"); ?>'"
			title='<?php echo $this->lang->line('messages_back_to_list'); ?>'>
		<span class="glyphicon glyphicon-arrow-left"></span> <?php echo $this->lang->line('messages_back_to_list'); ?>
	</button>
	
	<h3 class='pull-left' style="margin: 5px 0;"><?php echo $this->lang->line('messages_templates'); ?></h3>
</div>

<div class="container-fluid" style="margin-bottom: 15px;">
	<div class="row">
		<div class="col-md-4">
			<input type="text" id="template_search" class="form-control input-sm" 
				   placeholder="<?php echo $this->lang->line('common_search'); ?>...">
		</div>
		<div class="col-md-8">
			<button id="bulk_delete_btn" class="btn btn-danger btn-sm" style="display: none;">
				<span class="glyphicon glyphicon-trash"></span> <?php echo $this->lang->line('common_delete'); ?> <span id="selected_count"></span>
			</button>
		</div>
	</div>
</div>

<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<?php if(empty($templates)): ?>
				<div class="alert alert-info">
					<p><?php echo $this->lang->line('messages_no_templates_to_display'); ?></p>
				</div>
			<?php else: ?>
				<table class="table table-striped table-hover" id="templates_table">
					<thead>
						<tr>
							<th width="30">
								<input type="checkbox" id="select_all">
							</th>
							<th><?php echo $this->lang->line('messages_template_name'); ?></th>
							<th><?php echo $this->lang->line('messages_type'); ?></th>
							<th><?php echo $this->lang->line('messages_content'); ?></th>
							<th><?php echo $this->lang->line('common_actions'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($templates as $template): ?>
						<tr class="template-row" data-template-name="<?php echo strtolower(htmlspecialchars($template->name)); ?>" data-template-content="<?php echo strtolower(htmlspecialchars($template->content)); ?>">
							<td>
								<input type="checkbox" class="template-checkbox" value="<?php echo $template->template_id; ?>">
							</td>
							<td><?php echo htmlspecialchars($template->name); ?></td>
							<td><span class="label label-info"><?php echo strtoupper($template->type); ?></span></td>
							<td>
								<?php 
								$content = htmlspecialchars($template->content);
								echo strlen($content) > 100 ? substr($content, 0, 100) . '...' : $content;
								?>
							</td>
							<td>
								<a href="<?php echo site_url('messages/template/' . $template->template_id); ?>" 
								   class="btn btn-sm btn-primary modal-dlg"
								   data-btn-submit='<?php echo $this->lang->line('common_submit') ?>'
								   title="<?php echo $this->lang->line('common_edit'); ?>">
									<span class="glyphicon glyphicon-edit"></span>
								</a>
								<button class="btn btn-sm btn-danger delete-template" 
										data-template-id="<?php echo $template->template_id; ?>"
										title="<?php echo $this->lang->line('common_delete'); ?>">
									<span class="glyphicon glyphicon-trash"></span>
								</button>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function() {
	// Search functionality
	$('#template_search').on('keyup', function() {
		var searchTerm = $(this).val().toLowerCase();
		
		$('.template-row').each(function() {
			var templateName = $(this).data('template-name');
			var templateContent = $(this).data('template-content');
			
			if(templateName.indexOf(searchTerm) > -1 || templateContent.indexOf(searchTerm) > -1) {
				$(this).show();
			} else {
				$(this).hide();
			}
		});
	});

	// Select all checkbox
	$('#select_all').change(function() {
		$('.template-checkbox:visible').prop('checked', $(this).prop('checked'));
		updateBulkDeleteButton();
	});

	// Individual checkbox
	$('.template-checkbox').change(function() {
		updateBulkDeleteButton();
		
		// Update select all checkbox state
		var totalVisible = $('.template-checkbox:visible').length;
		var totalChecked = $('.template-checkbox:visible:checked').length;
		$('#select_all').prop('checked', totalVisible > 0 && totalVisible === totalChecked);
	});

	// Update bulk delete button visibility
	function updateBulkDeleteButton() {
		var checkedCount = $('.template-checkbox:checked').length;
		if(checkedCount > 0) {
			$('#bulk_delete_btn').show();
			$('#selected_count').text('(' + checkedCount + ')');
		} else {
			$('#bulk_delete_btn').hide();
		}
	}

	// Bulk delete action
	$('#bulk_delete_btn').click(function() {
		var selectedIds = [];
		$('.template-checkbox:checked').each(function() {
			selectedIds.push($(this).val());
		});

		if(selectedIds.length === 0) {
			return;
		}

		if(confirm('<?php echo $this->lang->line('messages_confirm_template_delete'); ?> (' + selectedIds.length + ' templates)')) {
			$.ajax({
				url: '<?php echo site_url("messages/delete_templates"); ?>',
				type: 'POST',
				data: { template_ids: selectedIds },
				dataType: 'json',
				success: function(response) {
					$.notify({ message: response.message }, { type: response.success ? 'success' : 'danger' });
					if(response.success) {
						location.reload();
					}
				}
			});
		}
	});

	// Single delete
	$('.delete-template').click(function() {
		var templateId = $(this).data('template-id');
		
		if(confirm('<?php echo $this->lang->line('messages_confirm_template_delete'); ?>')) {
			$.ajax({
				url: '<?php echo site_url("messages/delete_template"); ?>',
				type: 'POST',
				data: { template_id: templateId },
				dataType: 'json',
				success: function(response) {
					$.notify({ message: response.message }, { type: response.success ? 'success' : 'danger' });
					if(response.success) {
						location.reload();
					}
				}
			});
		}
	});
});
</script>

<?php $this->load->view("partial/footer"); ?>
