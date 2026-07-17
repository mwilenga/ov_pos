<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
var start_date = "<?php echo date('Y-m-d') ?>";
var end_date = "<?php echo date('Y-m-d') ?>";

$(document).ready(function()
{
	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>
	<?php $this->load->view('partial/daterangepicker'); ?>

	table_support.init({
		resource: '<?php echo site_url("messages");?>',
		headers: <?php echo $table_headers; ?>,
		pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
		uniqueId: 'message_id',
		queryParams: function(params) {
			// Add filter parameters
			if($("#status_filter").val()) {
				params.status = $("#status_filter").val();
			}
			if($("#source_filter").val()) {
				params.source_module = $("#source_filter").val();
			}
			if($("#template_filter").val()) {
				params.template_id = $("#template_filter").val();
			}
			if(start_date && end_date) {
				params.start_date = start_date;
				params.end_date = end_date;
			}
			return params;
		}
	});

	// Function to update message counter
	function updateMessageCounter() {
		var params = {};
		
		if($("#status_filter").val()) {
			params.status = $("#status_filter").val();
		}
		if($("#source_filter").val()) {
			params.source_module = $("#source_filter").val();
		}
		if($("#template_filter").val()) {
			params.template_id = $("#template_filter").val();
		}
		if(start_date && end_date) {
			params.start_date = start_date;
			params.end_date = end_date;
		}
		
		$.ajax({
			url: '<?php echo site_url("messages/get_message_count"); ?>',
			type: 'GET',
			data: params,
			dataType: 'json',
			success: function(response) {
				if(response.success) {
					$("#message_count").text(response.count.toLocaleString());
				}
			}
		});
	}

	// Handle filter changes
	$("#status_filter, #source_filter, #template_filter").change(function() {
		$("#table").bootstrapTable('refresh');
		updateMessageCounter();
	});

	// Handle date range change
	$('#daterangepicker').on('apply.daterangepicker', function(ev, picker) {
		start_date = picker.startDate.format('YYYY-MM-DD');
		end_date = picker.endDate.format('YYYY-MM-DD');
		$("#table").bootstrapTable('refresh');
		updateMessageCounter();
	});

	// Initial counter update
	updateMessageCounter();
	
	// Force Clear button to always be enabled
	setInterval(function() {
		$("#clear_filters").prop('disabled', false);
	}, 100);
});

// Global function for inline onclick handler
function clearAllMessageFilters() {
	// Reset dropdown values
	$("#status_filter").val('');
	$("#source_filter").val('');
	$("#template_filter").val('');
	
	// Reset date variables and daterangepicker safely
	start_date = "<?php echo date('Y-m-d') ?>";
	end_date = "<?php echo date('Y-m-d') ?>";
	var drp = $('#daterangepicker').data('daterangepicker');
	if(drp) {
		drp.setStartDate("<?php echo date($this->config->item('dateformat')) ?>");
		drp.setEndDate("<?php echo date($this->config->item('dateformat')) ?>");
	}
	
	// Refresh table and counter once after all filters cleared
	$("#table").bootstrapTable('refresh');
	updateMessageCounter();
}
</script>

<div id="title_bar" class="btn-toolbar">
	<button class='btn btn-success btn-sm pull-right' 
			onclick="window.location.href='<?php echo site_url("messages/campaigns"); ?>'"
			title='<?php echo $this->lang->line('messages_campaign'); ?>'>
		<span class="glyphicon glyphicon-bullhorn"></span> <?php echo $this->lang->line('messages_campaign'); ?>
	</button>
	
	<button class='btn btn-primary btn-sm pull-right' style="margin-right: 5px;"
			onclick="window.location.href='<?php echo site_url("messages/templates"); ?>'"
			title='<?php echo $this->lang->line('messages_templates'); ?>'>
		<span class="glyphicon glyphicon-file"></span> <?php echo $this->lang->line('messages_templates'); ?>
	</button>
	
	<h3 class='pull-left' style="margin: 5px 0;"><?php echo $this->lang->line('messages_manage'); ?></h3>
</div>

<!-- Statistics Card -->
<div class="row" style="margin-bottom: 20px;">
	<div class="col-md-3">
		<div class="panel panel-success">
			<div class="panel-body">
				<div class="row">
					<div class="col-xs-3">
						<i class="glyphicon glyphicon-send" style="font-size: 48px;"></i>
					</div>
					<div class="col-xs-9 text-right">
						<div style="font-size: 32px; font-weight: bold;" id="message_count"><?php echo number_format($total_sent); ?></div>
						<div><?php echo $this->lang->line('messages_total_sent'); ?></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="toolbar">
	<div class="btn-group">
		<?php echo form_input(array('name'=>'daterangepicker', 'class'=>'form-control input-sm', 'id'=>'daterangepicker', 'style'=>'width: 250px;')); ?>
	</div>
	
	<div class="btn-group">
		<select id="status_filter" class="form-control input-sm" style="width: 130px;">
			<option value=""><?php echo $this->lang->line('messages_filter_by_status'); ?></option>
			<?php foreach($message_statuses as $status => $label): ?>
			<option value="<?php echo $status; ?>"><?php echo $label; ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	
	<div class="btn-group">
		<select id="source_filter" class="form-control input-sm" style="width: 130px;">
			<option value=""><?php echo $this->lang->line('messages_filter_by_source'); ?></option>
			<?php foreach($source_modules as $module => $label): ?>
			<option value="<?php echo $module; ?>"><?php echo $label; ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	
	<div class="btn-group">
		<select id="template_filter" class="form-control input-sm" style="width: 180px;">
			<option value=""><?php echo $this->lang->line('messages_filter_by_template'); ?></option>
			<?php foreach($message_templates as $template): ?>
			<option value="<?php echo $template->template_id; ?>"><?php echo $template->name; ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	
	<button id="clear_filters" class="btn btn-default btn-sm" data-toggle="clear" onclick="clearAllMessageFilters(); return false;">
		<span class="glyphicon glyphicon-refresh"></span> <?php echo $this->lang->line('common_clear'); ?>
	</button>
</div>

<div id="table_holder">
	<table id="table"></table>
</div>

<?php $this->load->view("partial/footer"); ?>
