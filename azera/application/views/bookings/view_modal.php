<div class="booking-view-details">
	<div class="detail-section">
		<h5 class="section-title">BOOKING INFORMATION</h5>
		<div class="detail-row">
			<span class="detail-label">Booking Code:</span>
			<span class="detail-value"><strong><?php echo $booking_info->booking_code; ?></strong></span>
		</div>
		<div class="detail-row">
			<span class="detail-label">Status:</span>
			<span class="detail-value">
				<span class="label label-<?php echo strtolower($booking_info->booking_status) == 'confirmed' ? 'success' : (strtolower($booking_info->booking_status) == 'pending' ? 'warning' : (strtolower($booking_info->booking_status) == 'cancelled' ? 'danger' : 'default')); ?>">
					<?php echo ucfirst($booking_info->booking_status); ?>
				</span>
			</span>
		</div>
		<div class="detail-row">
			<span class="detail-label">Date & Time:</span>
			<span class="detail-value"><?php echo date('F j, Y g:i A', strtotime($booking_info->booking_datetime)); ?></span>
		</div>
		<div class="detail-row">
			<span class="detail-label">Source:</span>
			<span class="detail-value"><?php echo $booking_info->source ? $booking_info->source : 'N/A'; ?></span>
		</div>
	</div>

	<div class="detail-section">
		<h5 class="section-title">CUSTOMER INFORMATION</h5>
		<div class="detail-row">
			<span class="detail-label">Name:</span>
			<span class="detail-value"><?php echo isset($customer_name) ? $customer_name : 'N/A'; ?></span>
		</div>
		<?php if(isset($customer_email) && $customer_email): ?>
		<div class="detail-row">
			<span class="detail-label">Email:</span>
			<span class="detail-value"><?php echo $customer_email; ?></span>
		</div>
		<?php endif; ?>
		<?php if(isset($customer_phone) && $customer_phone): ?>
		<div class="detail-row">
			<span class="detail-label">Phone:</span>
			<span class="detail-value"><?php echo $customer_phone; ?></span>
		</div>
		<?php endif; ?>
	</div>

	<?php if(!empty($booking_items)): ?>
	<div class="detail-section">
		<h5 class="section-title">SERVICES</h5>
		<?php foreach($booking_items as $item): ?>
		<div class="detail-row">
			<span class="detail-label"><?php echo $item->name; ?></span>
			<span class="detail-value">
				<?php echo $item->quantity; ?> × <?php echo to_currency($item->unit_price); ?>
				<?php if(isset($item->booking_slot_duration) && $item->booking_slot_duration > 0): ?>
					<span class="text-muted" style="margin-left: 10px;">(<?php echo $item->booking_slot_duration; ?> min)</span>
				<?php endif; ?>
			</span>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<?php if(!empty($assigned_employees)): ?>
	<div class="detail-section">
		<h5 class="section-title">ASSIGNED STAFF</h5>
		<?php 
		$this->load->model('Employee');
		foreach($assigned_employees as $emp): 
			$employee = $this->Employee->get_info($emp->employee_id);
		?>
		<div class="detail-row">
			<span class="detail-value"><?php echo $employee->first_name . ' ' . $employee->last_name; ?></span>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<?php if($booking_info->remarks): ?>
	<div class="detail-section">
		<h5 class="section-title">REMARKS</h5>
		<div class="detail-value"><?php echo nl2br(htmlspecialchars($booking_info->remarks)); ?></div>
	</div>
	<?php endif; ?>
</div>

<div class="modal-footer">
	<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	<?php if($this->Employee->has_module_grant('bookings', $this->Employee->get_logged_in_employee_info()->person_id, 'bookings')): ?>
	<button type="button" class="btn btn-primary" onclick="loadEditForm(<?php echo $booking_info->booking_id; ?>)">
		<span class="glyphicon glyphicon-edit"></span> Edit Booking
	</button>
	<?php endif; ?>
</div>

<style>
.booking-view-details {
	padding: 15px;
}

.detail-section {
	margin-bottom: 25px;
	padding-bottom: 15px;
	border-bottom: 1px solid #e8e8e8;
}

.detail-section:last-child {
	border-bottom: none;
	margin-bottom: 0;
}

.section-title {
	font-size: 12px;
	font-weight: 600;
	color: #666;
	margin-bottom: 15px;
	letter-spacing: 0.5px;
}

.detail-row {
	display: flex;
	padding: 8px 0;
	align-items: flex-start;
}

.detail-label {
	width: 140px;
	font-weight: 500;
	color: #666;
	font-size: 13px;
	flex-shrink: 0;
}

.detail-value {
	flex: 1;
	color: #333;
	font-size: 13px;
}
</style>

<script>
function loadEditForm(bookingId) {
	$('#booking-form-content').html(
		'<div class="text-center" style="padding: 40px;">' +
		'<i class="glyphicon glyphicon-refresh spinning"></i>' +
		'<p>Loading edit form...</p>' +
		'</div>'
	);
	
	$.ajax({
		url: '<?php echo site_url("bookings/edit_modal/"); ?>' + bookingId,
		type: 'GET',
		success: function(html) {
			$('#booking-form-content').html(html);
		},
		error: function() {
			$('#booking-form-content').html(
				'<div class="alert alert-danger">' +
				'<strong>Error:</strong> Failed to load edit form.' +
				'</div>'
			);
		}
	});
}
</script>
