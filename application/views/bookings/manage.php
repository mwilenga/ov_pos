<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
// Global variables for date range (must be outside document.ready for onclick access)
var start_date = null;
var end_date = null;

$(document).ready(function()
{
	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>
	
	// Custom daterangepicker for bookings (allows future dates)
	$('#daterangepicker').daterangepicker({
		"ranges": {
			"<?php echo $this->lang->line('datepicker_today'); ?>": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d'),date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1);?>"
			],
			"Tomorrow": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+1,date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+2,date('Y'))-1);?>"
			],
			"<?php echo $this->lang->line('datepicker_yesterday'); ?>": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')-1,date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d'),date('Y'))-1);?>"
			],
			"<?php echo $this->lang->line('datepicker_last_7'); ?>": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')-6,date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1);?>"
			],
			"Next 7 Days": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d'),date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+7,date('Y'))-1);?>"
			],
			"<?php echo $this->lang->line('datepicker_last_30'); ?>": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')-29,date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1);?>"
			],
			"Next 30 Days": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d'),date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+30,date('Y'))-1);?>"
			],
			"<?php echo $this->lang->line('datepicker_this_month'); ?>": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),1,date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m')+1,1,date('Y'))-1);?>"
			],
			"<?php echo $this->lang->line('datepicker_last_month'); ?>": [
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m')-1,1,date('Y')));?>",
				"<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),1,date('Y'))-1);?>"
			]
		},
		"locale": {
			"format": '<?php echo dateformat_momentjs($this->config->item("dateformat"))?>',
			"separator": " - ",
			"applyLabel": "<?php echo $this->lang->line('datepicker_apply'); ?>",
			"cancelLabel": "<?php echo $this->lang->line('datepicker_cancel'); ?>",
			"fromLabel": "<?php echo $this->lang->line('datepicker_from'); ?>",
			"toLabel": "<?php echo $this->lang->line('datepicker_to'); ?>",
			"customRangeLabel": "<?php echo $this->lang->line('datepicker_custom'); ?>",
			"daysOfWeek": [
				"<?php echo $this->lang->line('cal_su'); ?>",
				"<?php echo $this->lang->line('cal_mo'); ?>",
				"<?php echo $this->lang->line('cal_tu'); ?>",
				"<?php echo $this->lang->line('cal_we'); ?>",
				"<?php echo $this->lang->line('cal_th'); ?>",
				"<?php echo $this->lang->line('cal_fr'); ?>",
				"<?php echo $this->lang->line('cal_sa'); ?>",
				"<?php echo $this->lang->line('cal_su'); ?>"
			],
			"monthNames": [
				"<?php echo $this->lang->line('cal_january'); ?>",
				"<?php echo $this->lang->line('cal_february'); ?>",
				"<?php echo $this->lang->line('cal_march'); ?>",
				"<?php echo $this->lang->line('cal_april'); ?>",
				"<?php echo $this->lang->line('cal_may'); ?>",
				"<?php echo $this->lang->line('cal_june'); ?>",
				"<?php echo $this->lang->line('cal_july'); ?>",
				"<?php echo $this->lang->line('cal_august'); ?>",
				"<?php echo $this->lang->line('cal_september'); ?>",
				"<?php echo $this->lang->line('cal_october'); ?>",
				"<?php echo $this->lang->line('cal_november'); ?>",
				"<?php echo $this->lang->line('cal_december'); ?>"
			],
			"firstDay": <?php echo $this->lang->line('datepicker_weekstart'); ?>
		},
		"alwaysShowCalendars": true,
		"startDate": "<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d'),date('Y')));?>",
		"endDate": "<?php echo date($this->config->item('dateformat'), mktime(0,0,0,date('m'),date('d')+1,date('Y'))-1);?>",
		"minDate": "<?php echo date($this->config->item('dateformat'), mktime(0,0,0,1,1,2010));?>",
		"maxDate": "<?php echo date($this->config->item('dateformat'), mktime(0,0,0,12,31,date('Y')+10));?>"
	}, function(start, end, label) {
		start_date = start.format('YYYY-MM-DD');
		end_date = end.format('YYYY-MM-DD');
	});
	
	$('#daterangepicker').on('apply.daterangepicker', function(ev, picker) {
		start_date = picker.startDate.format('YYYY-MM-DD');
		end_date = picker.endDate.format('YYYY-MM-DD');
		$("#table").bootstrapTable('refresh');
	});

	table_support.init({
		resource: '<?php echo site_url("bookings");?>',
		headers: <?php echo $table_headers; ?>,
		pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
		uniqueId: 'booking_id',
		queryParams: function(params) {
			// Add filter parameters
			if($("#status_filter").val()) {
				params.status = $("#status_filter").val();
			}
			if($("#source_filter").val()) {
				params.source = $("#source_filter").val();
			}
			if(start_date) {
				params.start_date = start_date;
			}
			if(end_date) {
				params.end_date = end_date;
			}
			if($("#employee_filter").val()) {
				params.employee_id = $("#employee_filter").val();
			}
			return params;
		}
	});

	// Handle filter changes
	$("#status_filter, #source_filter, #employee_filter").change(function() {
		$("#table").bootstrapTable('refresh');
	});
	
	// Force Clear button to always be enabled
	setInterval(function() {
		$("#clear_filters").prop('disabled', false);
	}, 100);

});

// Global function for inline onclick handler
function clearAllFilters() {
	// Reset dropdown values
	$("#status_filter").val('');
	$("#source_filter").val('');
	$("#employee_filter").val('');
	
	// Reset daterangepicker safely
	var drp = $("#daterangepicker").data('daterangepicker');
	if(drp) {
		drp.setStartDate(moment());
		drp.setEndDate(moment().add(1, 'days'));
	}
	$("#daterangepicker").val('');
	
	// Clear date variables
	start_date = null;
	end_date = null;
	
	// Refresh table once after all filters cleared
	$("#table").bootstrapTable('refresh');
}
</script>

<div id="title_bar" class="btn-toolbar">
	<button class='btn btn-info btn-sm pull-right modal-dlg modal-dlg-90' 
			data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' 
			data-href='<?php echo site_url("bookings/new_modal"); ?>'
			title='<?php echo $this->lang->line('bookings_new'); ?>'>
		<span class="glyphicon glyphicon-calendar">&nbsp</span><?php echo $this->lang->line('bookings_new'); ?>
	</button>
	
	<?php if($this->Employee->has_grant('bookings_settings', $this->session->userdata('person_id'))): ?>
	<button class='btn btn-default btn-sm pull-right' 
			onclick="window.location.href='<?php echo site_url("bookings/booking_settings"); ?>'"
			title='<?php echo $this->lang->line('bookings_settings'); ?>'>
		<span class="glyphicon glyphicon-cog">&nbsp</span><?php echo $this->lang->line('bookings_settings'); ?>
	</button>
	<?php endif; ?>
	
	<button class='btn btn-default btn-sm pull-right' 
			onclick="window.location.href='<?php echo site_url("bookings/calendar"); ?>'"
			title='<?php echo $this->lang->line('bookings_calendar_view'); ?>' style="margin-right: 5px;">
		<span class="glyphicon glyphicon-th"></span> <?php echo $this->lang->line('bookings_calendar_view'); ?>
	</button>
	
	<h3 class='pull-left' style="margin: 5px 0;"><?php echo $this->lang->line('bookings_manage'); ?></h3>
</div>

<div id="toolbar">
	<div class="pull-left btn-toolbar">
		<button id="delete" class="btn btn-default btn-sm">
			<span class="glyphicon glyphicon-trash">&nbsp</span><?php echo $this->lang->line("common_delete");?>
		</button>
		
		<!-- Status Filter -->
		<div class="btn-group">
			<select id="status_filter" class="form-control input-sm" style="width: 150px;">
				<option value=""><?php echo $this->lang->line('bookings_filter_by_status'); ?></option>
				<?php foreach($booking_statuses as $status => $label): ?>
				<option value="<?php echo $status; ?>"><?php echo $label; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		
		<!-- Source Filter -->
		<div class="btn-group">
			<select id="source_filter" class="form-control input-sm" style="width: 150px;">
				<option value=""><?php echo $this->lang->line('bookings_filter_by_source'); ?></option>
				<?php foreach($booking_sources as $source => $label): ?>
				<option value="<?php echo $source; ?>"><?php echo $label; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		
		<!-- Date Range Filter -->
		<div class="btn-group">
			<input type="text" id="daterangepicker" class="form-control input-sm" style="width: 240px;" readonly>
		</div>
		
		<!-- Employee Filter -->
		<div class="btn-group">
			<select id="employee_filter" class="form-control input-sm" style="width: 180px;">
				<option value=""><?php echo $this->lang->line('bookings_filter_by_employee'); ?></option>
				<option value="unassigned" style="font-style: italic;"><?php echo $this->lang->line('bookings_unassigned'); ?></option>
				<?php foreach($employees as $employee): ?>
				<option value="<?php echo $employee->person_id; ?>"><?php echo $employee->first_name . ' ' . $employee->last_name; ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		
		<button id="clear_filters" class="btn btn-default btn-sm" data-toggle="clear" onclick="clearAllFilters(); return false;">
			<span class="glyphicon glyphicon-remove-circle">&nbsp</span><?php echo $this->lang->line('common_clear'); ?>
		</button>
	</div>
</div>

<div id="table_holder">
	<table id="table"></table>
</div>

<?php $this->load->view("partial/footer"); ?>
