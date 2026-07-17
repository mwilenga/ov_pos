<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
$(document).ready(function()
{
	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>

	table_support.init({
		resource: '<?php echo site_url($controller_name);?>',
		headers: <?php echo $table_headers; ?>,
		pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
		uniqueId: 'people.person_id',
		enableActions: function()
		{
			var email_disabled = $("td input:checkbox:checked").parents("tr").find("td a[href^='mailto:']").length == 0;
			$("#email").prop('disabled', email_disabled);
		},
		queryParams: function(params) {
			// Add group_id filter parameter if available
			if($("#group_filter").val()) {
				params.group_id = $("#group_filter").val();
			}
			return params;
		}
	});

	$("#email").click(function(event)
	{
		var recipients = $.map($("tr.selected a[href^='mailto:']"), function(element)
		{
			return $(element).attr('href').replace(/^mailto:/, '');
		});
		location.href = "mailto:" + recipients.join(",");
	});
	
	// Handle group filter changes
	$("#group_filter").change(function() {
		$("#table").bootstrapTable('refresh');
	});
});
</script>

<div id="title_bar" class="btn-toolbar">
	<?php
	if ($controller_name == 'customers' || $controller_name == 'suppliers')
	{
		$title_key = $controller_name == 'customers' ? 'customers_import_items_csv' : 'suppliers_import_items_csv';
	?>
		<button class='btn btn-info btn-sm pull-right modal-dlg' data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' data-href='<?php echo site_url($controller_name."/csv_import"); ?>'
				title='<?php echo $this->lang->line($title_key); ?>'>
			<span class="glyphicon glyphicon-import">&nbsp</span><?php echo $this->lang->line('common_import_csv'); ?>
		</button>
	<?php
	}
	?>
	<button class='btn btn-info btn-sm pull-right modal-dlg' data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' data-href='<?php echo site_url($controller_name."/view"); ?>'
			title='<?php echo $this->lang->line($controller_name . '_new'); ?>'>
		<span class="glyphicon glyphicon-user">&nbsp</span><?php echo $this->lang->line($controller_name . '_new'); ?>
	</button>
</div>

<div id="toolbar">
	<div class="pull-left btn-toolbar">
		<button id="delete" class="btn btn-default btn-sm">
			<span class="glyphicon glyphicon-trash">&nbsp</span><?php echo $this->lang->line("common_delete");?>
		</button>
		<button id="email" class="btn btn-default btn-sm">
			<span class="glyphicon glyphicon-envelope">&nbsp</span><?php echo $this->lang->line("common_email");?>
		</button>
		
		<?php if ($controller_name == 'customers'): ?>
		<!-- Group filter -->
		<div class="btn-group">
			<select id="group_filter" class="form-control">
				<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
				<?php 
				$groups = $this->Group->get_all_customer_groups()->result();
				foreach($groups as $group): ?>
				<option value="<?php echo $group->group_id; ?>"><?php echo $group->name; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php endif; ?>
		
		<?php if ($controller_name == 'suppliers'): ?>
		<!-- Supplier Group filter -->
		<div class="btn-group">
			<select id="group_filter" class="form-control">
				<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
				<?php 
				$groups = $this->Group->get_all_supplier_groups()->result();
				foreach($groups as $group): ?>
				<option value="<?php echo $group->group_id; ?>"><?php echo $group->name; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php endif; ?>
	</div>
</div>

<div id="table_holder">
	<table id="table"></table>
</div>

<?php $this->load->view("partial/footer"); ?>
