<?php $this->load->view("partial/header"); ?>

<!-- FullCalendar CSS (Local) -->
<link href='<?php echo base_url(); ?>bower_components/fullcalendar/lib/main.min.css' rel='stylesheet' />

<style>
.calendar-container {
	display: flex;
	gap: 20px;
	padding: 15px;
}

.calendar-sidebar {
	width: 280px;
	flex-shrink: 0;
}

.calendar-main {
	flex: 1;
	min-width: 0;
}

.mini-calendar {
	background: white;
	border: 1px solid #ddd;
	border-radius: 4px;
	padding: 10px;
	margin-bottom: 20px;
}

.filter-section {
	background: white;
	border: 1px solid #ddd;
	border-radius: 4px;
	padding: 15px;
	margin-bottom: 15px;
}

.filter-section h5 {
	margin-top: 0;
	margin-bottom: 10px;
	font-size: 14px;
	font-weight: 600;
	color: #333;
}

/* Filter Tabs */
.filter-tabs {
	display: flex;
	background: #f5f5f5;
	border-radius: 4px;
	padding: 2px;
	margin-bottom: 15px;
}

.filter-tab {
	flex: 1;
	padding: 8px 12px;
	border: none;
	background: transparent;
	font-size: 13px;
	font-weight: 500;
	color: #666;
	cursor: pointer;
	border-radius: 3px;
	transition: all 0.2s;
}

.filter-tab.active {
	background: white;
	color: #333;
	box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.filter-tab:hover:not(.active) {
	color: #333;
}

/* Tab Content */
.tab-content {
	display: none;
}

.tab-content.active {
	display: block;
}

/* Collapsible Header */
.collapsible-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 8px 0;
	margin-bottom: 8px;
	font-size: 12px;
	font-weight: 500;
	color: #666;
	cursor: pointer;
}

.collapsible-header .glyphicon {
	font-size: 10px;
	transition: transform 0.2s;
}

.collapsible-header[aria-expanded="false"] .glyphicon {
	transform: rotate(180deg);
}

/* Filter Rows */
.filter-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 8px 0;
	border-bottom: 1px solid #f0f0f0;
}

.filter-row:last-child {
	border-bottom: none;
}

.filter-row-left {
	display: flex;
	align-items: center;
	gap: 8px;
}

.filter-avatar {
	width: 28px;
	height: 28px;
	border-radius: 50%;
	object-fit: cover;
}

.filter-avatar-fallback {
	width: 28px;
	height: 28px;
	border-radius: 50%;
	background: #3788d8;
	color: white;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 11px;
	font-weight: 600;
}

.filter-name {
	font-size: 13px;
	color: #333;
}

/* Toggle Switch */
.switch {
	position: relative;
	display: inline-block;
	width: 36px;
	height: 20px;
}

.switch input {
	opacity: 0;
	width: 0;
	height: 0;
}

.slider {
	position: absolute;
	cursor: pointer;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background-color: #ccc;
	transition: .3s;
	border-radius: 20px;
}

.slider:before {
	position: absolute;
	content: "";
	height: 16px;
	width: 16px;
	left: 2px;
	bottom: 2px;
	background-color: white;
	transition: .3s;
	border-radius: 50%;
}

input:checked + .slider {
	background-color: #3788d8;
}

input:checked + .slider:before {
	transform: translateX(16px);
}

.fc-event {
	cursor: pointer;
	border: none !important;
	padding: 2px 4px;
	font-size: 12px;
}

.fc-event-title {
	font-weight: 500;
}

.fc-event-time {
	font-size: 11px;
	opacity: 0.9;
}

/* Status colors */
.status-pending { background-color: #ffc107 !important; color: #000 !important; }
.status-confirmed { background-color: #28a745 !important; color: #fff !important; }
.status-cancelled { background-color: #dc3545 !important; color: #fff !important; }
.status-completed { background-color: #6c757d !important; color: #fff !important; }

/* Mini calendar - match daterangepicker styling */
#mini-calendar {
	font-family: Arial, sans-serif;
	font-size: 13px;
	max-width: 270px;
}

#mini-calendar .fc-toolbar {
	padding: 4px 0;
	margin-bottom: 4px;
}

#mini-calendar .fc-toolbar-title {
	font-size: 14px;
	font-weight: 600;
	color: #333;
}

#mini-calendar .fc-button {
	padding: 2px 6px;
	font-size: 16px;
	background: transparent;
	border: none;
	color: #666;
}

#mini-calendar .fc-button:hover {
	background: #eee;
	color: #333;
}

/* Header cells */
#mini-calendar .fc-col-header-cell {
	padding: 4px 2px !important;
	height: 24px !important;
	font-size: 11px;
	font-weight: normal;
	color: #999;
}

/* Day cells - balanced spacing */
#mini-calendar .fc-daygrid-day {
	height: 30px !important;
	cursor: pointer;
	padding: 0 !important;
}

#mini-calendar .fc-daygrid-day:hover {
	background: #f8f8f8;
}

#mini-calendar .fc-daygrid-day-frame {
	height: 30px !important;
	min-height: 30px !important;
	padding: 0 !important;
}

#mini-calendar .fc-daygrid-day-top {
	height: 30px !important;
	padding: 0 !important;
}

#mini-calendar .fc-daygrid-day-number {
	font-size: 13px;
	padding: 0 !important;
	width: 100%;
	height: 30px !important;
	line-height: 30px !important;
	display: block;
	text-align: center;
	color: #333;
	text-decoration: none !important;
}

#mini-calendar a.fc-daygrid-day-number {
	text-decoration: none !important;
	color: #333;
}

/* Today styling - perfect blue circle */
#mini-calendar .fc-day-today {
	background: transparent !important;
}

#mini-calendar .fc-day-today .fc-daygrid-day-number {
	background: #3788d8;
	color: white !important;
	border-radius: 50%;
	width: 28px;
	height: 28px;
	line-height: 28px !important;
	margin: 1px auto;
	font-weight: 600;
}

/* Other month dates - faded */
#mini-calendar .fc-day-other .fc-daygrid-day-number {
	color: #ccc;
}

/* Remove all borders */
#mini-calendar .fc-scrollgrid {
	border: none !important;
}

#mini-calendar td,
#mini-calendar th {
	border: none !important;
	padding: 1px !important;
}

#mini-calendar table {
	border-spacing: 0;
	border-collapse: separate;
}

.fc-button .fc-icon {
	display: none;
}

.fc .fc-toolbar-title {
	font-size: 1.5em;
}

.view-toggle-btn {
	margin-right: 5px;
}

/* Booking view modal - compact spacing */
.booking-view-modal .form-horizontal .form-group {
	margin-bottom: 10px !important;
}

.booking-view-modal .form-horizontal .control-label {
	padding-top: 5px !important;
	padding-bottom: 0 !important;
	margin-bottom: 0 !important;
}

.booking-view-modal .form-control-static {
	padding-top: 5px !important;
	padding-bottom: 5px !important;
	margin-bottom: 0 !important;
	min-height: 0 !important;
}

.booking-view-modal .form-horizontal .form-group:last-child {
	margin-bottom: 0 !important;
}

/* Remove underlines from calendar date headers */
.fc-col-header-cell-cushion {
	text-decoration: none !important;
}

.fc-col-header-cell a {
	text-decoration: none !important;
}
</style>

<div id="title_bar" class="btn-toolbar">
	<button class='btn btn-info btn-sm pull-right modal-dlg modal-dlg-90' 
			data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' 
			data-href='<?php echo site_url("bookings/new_modal"); ?>'
			title='<?php echo $this->lang->line('bookings_new'); ?>'>
		<span class="glyphicon glyphicon-plus-sign"></span> <?php echo $this->lang->line('bookings_new'); ?>
	</button>
	
	<button class='btn btn-default btn-sm pull-right view-toggle-btn' 
			onclick="window.location.href='<?php echo site_url("bookings"); ?>'"
			title='<?php echo $this->lang->line('bookings_list_view'); ?>'>
		<span class="glyphicon glyphicon-list"></span> <?php echo $this->lang->line('bookings_list_view'); ?>
	</button>
	
	<button class='btn btn-primary btn-sm pull-right view-toggle-btn active' disabled
			title='<?php echo $this->lang->line('bookings_calendar_view'); ?>'>
		<span class="glyphicon glyphicon-calendar"></span> <?php echo $this->lang->line('bookings_calendar_view'); ?>
	</button>
	
	<h3 class='pull-left' style="margin: 5px 0;"><?php echo $this->lang->line('bookings_manage'); ?></h3>
</div>

<div class="calendar-container">
	<!-- Sidebar -->
	<div class="calendar-sidebar">
		<!-- Mini Calendar -->
		<div class="mini-calendar">
			<div id="mini-calendar"></div>
		</div>
		
		<!-- Tabbed Filter Section -->
		<div class="filter-section">
			<!-- Filter Tabs -->
			<div class="filter-tabs">
				<button class="filter-tab active" data-tab="team">Team</button>
				<button class="filter-tab" data-tab="service">Service</button>
			</div>
			
			<!-- Team Tab Content -->
			<div id="team-tab" class="tab-content active">
				<div class="collapsible-header" data-toggle="collapse" data-target="#team-members">
					<span>Team members</span>
					<span class="glyphicon glyphicon-chevron-up"></span>
				</div>
				<div id="team-members" class="collapse in">
					<!-- Unassigned Toggle -->
					<div class="filter-row" style="border-bottom: 2px solid #e8e8e8; padding-bottom: 12px; margin-bottom: 8px;">
						<div class="filter-row-left">
							<span class="filter-avatar-fallback" style="background: #999;">
								<span class="glyphicon glyphicon-user" style="font-size: 10px;"></span>
							</span>
							<span class="filter-name" style="font-style: italic; color: #666;">Unassigned</span>
						</div>
						<label class="switch">
							<input type="checkbox" id="unassigned-filter" checked>
							<span class="slider"></span>
						</label>
					</div>
					
					<?php foreach($employees as $employee): ?>
					<div class="filter-row">
						<div class="filter-row-left">
							<span class="filter-avatar-fallback">
								<?php echo strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)); ?>
							</span>
							<span class="filter-name"><?php echo $employee['first_name'] . ' ' . $employee['last_name']; ?></span>
						</div>
						<label class="switch">
							<input type="checkbox" class="employee-filter" value="<?php echo $employee['person_id']; ?>" checked>
							<span class="slider"></span>
						</label>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			
			<!-- Service Tab Content -->
			<div id="service-tab" class="tab-content">
				<div class="collapsible-header" data-toggle="collapse" data-target="#service-list">
					<span>Services</span>
					<span class="glyphicon glyphicon-chevron-up"></span>
				</div>
				<div id="service-list" class="collapse in">
					<?php foreach($services as $service): ?>
					<div class="filter-row">
						<div class="filter-row-left">
							<span class="filter-name"><?php echo $service['name']; ?></span>
						</div>
						<label class="switch">
							<input type="checkbox" class="service-filter" value="<?php echo $service['item_id']; ?>" checked>
							<span class="slider"></span>
						</label>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		
		<!-- Status Filter -->
		<div class="filter-section">
			<h5><?php echo $this->lang->line('bookings_status'); ?></h5>
			<div id="status-filters">
				<div class="filter-row">
					<span class="filter-name"><span class="label label-warning">Pending</span></span>
					<label class="switch">
						<input type="checkbox" class="status-filter" value="Pending" checked>
						<span class="slider"></span>
					</label>
				</div>
				<div class="filter-row">
					<span class="filter-name"><span class="label label-success">Confirmed</span></span>
					<label class="switch">
						<input type="checkbox" class="status-filter" value="Confirmed" checked>
						<span class="slider"></span>
					</label>
				</div>
				<div class="filter-row">
					<span class="filter-name"><span class="label label-danger">Cancelled</span></span>
					<label class="switch">
						<input type="checkbox" class="status-filter" value="Cancelled" checked>
						<span class="slider"></span>
					</label>
				</div>
				<div class="filter-row">
					<span class="filter-name"><span class="label label-default">Completed</span></span>
					<label class="switch">
						<input type="checkbox" class="status-filter" value="Completed" checked>
						<span class="slider"></span>
					</label>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Main Calendar -->
	<div class="calendar-main">
		<div id="calendar"></div>
	</div>
</div>


<!-- FullCalendar JS (Local) -->
<script src='<?php echo base_url(); ?>bower_components/fullcalendar/lib/main.min.js'></script>

<script type="text/javascript">
var calendar;
var miniCalendar;

$(document).ready(function() {
	// Manually trigger modal-dlg for New Booking button
	$('.modal-dlg[data-href*="new_modal"]').off('click').on('click', function(e) {
		e.preventDefault();
		var $btn = $(this);
		var url = $btn.data('href');
		var submitText = $btn.data('btn-submit') || 'Submit';
		
		// Create a container div to prevent script auto-execution
		var $container = $('<div>').load(url, function() {
			BootstrapDialog.show({
				title: 'New Booking',
				message: $container,
				size: BootstrapDialog.SIZE_WIDE,
				buttons: [{
					label: 'Cancel',
					action: function(dialog) {
						dialog.close();
					}
				}, {
					label: submitText,
					cssClass: 'btn-primary',
					action: function(dialog) {
						$('#booking_form').submit();
						return false;
					}
				}]
			});
		});
	});
	
	// Initialize main calendar
	var calendarEl = document.getElementById('calendar');
	calendar = new FullCalendar.Calendar(calendarEl, {
		initialView: 'timeGridWeek',
		headerToolbar: {
			left: 'prev,next today',
			center: 'title',
			right: 'timeGridDay,timeGridWeek,dayGridMonth'
		},
		buttonText: {
			prev: '‹',
			next: '›',
			prevYear: '«',
			nextYear: '»',
			today: 'Today',
			month: 'Month',
			week: 'Week',
			day: 'Day'
		},
		slotMinTime: '<?php echo $this->config->item('booking_calendar_min_time') ?: '07:00'; ?>:00',
		slotMaxTime: '<?php echo $this->config->item('booking_calendar_max_time') ?: '21:00'; ?>:00',
		allDaySlot: false,
		height: 'auto',
		nowIndicator: true,
		eventClick: function(info) {
			// Open booking view modal (read-only)
			var bookingId = info.event.id;
			var url = '<?php echo site_url("bookings/view_details/"); ?>' + bookingId;
			
			// Use jQuery element container to prevent BootstrapDialog from converting newlines to <br>
			var $container = $('<div>').load(url, function() {
				BootstrapDialog.show({
					title: '<?php echo $this->lang->line("bookings_view"); ?>',
					message: $container,
					size: BootstrapDialog.SIZE_NORMAL,
					cssClass: 'booking-view-modal',
					buttons: [{
						label: '<?php echo $this->lang->line("bookings_update"); ?>',
						cssClass: 'btn-info',
						action: function(dialog) {
							dialog.close();
							// Open edit modal
							var editUrl = '<?php echo site_url("bookings/edit_modal/"); ?>' + bookingId;
							var $editContainer = $('<div>').load(editUrl, function() {
								BootstrapDialog.show({
									title: '<?php echo $this->lang->line("bookings_update"); ?>',
									message: $editContainer,
									size: BootstrapDialog.SIZE_WIDE,
									buttons: [{
										label: 'Cancel',
										action: function(editDialog) {
											editDialog.close();
										}
									}, {
										label: '<?php echo $this->lang->line("common_submit"); ?>',
										cssClass: 'btn-primary',
										action: function(editDialog) {
											$('#booking_form').submit();
											return false;
										}
									}]
								});
							});
						}
					}, {
						label: 'Close',
						action: function(dialog) {
							dialog.close();
						}
					}]
				});
			});
		},
		events: function(info, successCallback, failureCallback) {
			loadCalendarEvents(info.start, info.end, successCallback);
		},
		eventDidMount: function(info) {
			// Add status class for color coding
			info.el.classList.add('status-' + info.event.extendedProps.status);
		}
	});
	calendar.render();
	
	// Initialize mini calendar
	var miniCalendarEl = document.getElementById('mini-calendar');
	miniCalendar = new FullCalendar.Calendar(miniCalendarEl, {
		initialView: 'dayGridMonth',
		headerToolbar: {
			left: 'prev',
			center: 'title',
			right: 'next'
		},
		buttonText: {
			prev: '‹',
			next: '›'
		},
		height: 'auto',
		fixedWeekCount: false,
		showNonCurrentDates: true,
		dayHeaderFormat: { weekday: 'short' },
		dateClick: function(info) {
			// Navigate main calendar to clicked date
			try {
				var clickedDate = info.dateStr;
				console.log('Mini calendar clicked:', clickedDate);
				
				if(calendar) {
					// Get current view type
					var currentView = calendar.view.type;
					console.log('Current view:', currentView);
					
					// Navigate to the clicked date
					calendar.gotoDate(clickedDate);
					
					// If we're in month view, switch to week view to show the date better
					if(currentView === 'dayGridMonth') {
						calendar.changeView('timeGridWeek', clickedDate);
					}
					
					console.log('Navigation complete');
				} else {
					console.error('Calendar object not found');
				}
			} catch(e) {
				console.error('Error in dateClick:', e);
			}
		}
	});
	miniCalendar.render();
	
	// Filter tab switching
	$('.filter-tab').click(function() {
		var targetTab = $(this).data('tab');
		
		// Update active tab button
		$('.filter-tab').removeClass('active');
		$(this).addClass('active');
		
		// Show/hide tab content
		$('.tab-content').removeClass('active');
		$('#' + targetTab + '-tab').addClass('active');
	});
	
	// Filter handlers
	$('.employee-filter, .service-filter, .status-filter, #unassigned-filter').change(function() {
		calendar.refetchEvents();
	});
});

function loadCalendarEvents(start, end, successCallback) {
	// Get selected filters
	var employeeIds = [];
	$('.employee-filter:checked').each(function() {
		employeeIds.push($(this).val());
	});
	
	var serviceIds = [];
	$('.service-filter:checked').each(function() {
		serviceIds.push($(this).val());
	});
	
	var statuses = [];
	$('.status-filter:checked').each(function() {
		statuses.push($(this).val());
	});
	
	// Check if unassigned filter is enabled
	var includeUnassigned = $('#unassigned-filter').is(':checked');
	
	$.ajax({
		url: '<?php echo site_url("bookings/get_calendar_events"); ?>',
		type: 'GET',
		data: {
			start: start.toISOString(),
			end: end.toISOString(),
			employee_ids: employeeIds,
			service_ids: serviceIds,
			statuses: statuses,
			include_unassigned: includeUnassigned ? '1' : '0'
		},
		dataType: 'json',
		success: function(response) {
			if(response && Array.isArray(response)) {
				successCallback(response);
			} else {
				console.error('Invalid response format');
				successCallback([]);
			}
		},
		error: function(xhr, status, error) {
			console.error('Calendar events error:', error);
			console.error('Response:', xhr.responseText);
			successCallback([]);
		}
	});
}
</script>

<?php $this->load->view("partial/footer"); ?>
