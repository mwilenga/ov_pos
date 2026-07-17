<div class="form-horizontal">
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_booking_code'); ?>:</label>
		<div class="col-xs-8">
			<p class="form-control-static"><strong><?php echo $booking_info->booking_code; ?></strong></p>
		</div>
	</div>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_customer'); ?>:</label>
		<div class="col-xs-8">
			<p class="form-control-static"><?php echo $customer_name; ?></p>
			<?php if(!empty($customer_phone)): ?>
				<p class="form-control-static"><small><span class="glyphicon glyphicon-phone"></span> <?php echo $customer_phone; ?></small></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_date_time'); ?>:</label>
		<div class="col-xs-8">
			<p class="form-control-static"><?php echo to_datetime(strtotime($booking_info->booking_datetime)); ?></p>
		</div>
	</div>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_source'); ?>:</label>
		<div class="col-xs-8">
			<p class="form-control-static"><?php echo $booking_sources[$booking_info->source]; ?></p>
		</div>
	</div>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_status'); ?>:</label>
		<div class="col-xs-8">
			<?php
			$status_class = '';
			switch($booking_info->booking_status)
			{
				case 'Confirmed': $status_class = 'success'; break;
				case 'Pending': $status_class = 'warning'; break;
				case 'Cancelled': $status_class = 'danger'; break;
				case 'Completed': $status_class = 'info'; break;
				case 'No-show': $status_class = 'default'; break;
				default: $status_class = 'default';
			}
			?>
			<p class="form-control-static">
				<span class="label label-<?php echo $status_class; ?>"><?php echo $booking_info->booking_status; ?></span>
			</p>
		</div>
	</div>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_services'); ?>:</label>
		<div class="col-xs-8">
			<?php if(!empty($booking_items)): ?>
				<table class="table table-condensed table-bordered">
					<thead>
						<tr>
							<th>Service</th>
							<th style="width: 100px;">Quantity</th>
							<th style="width: 120px;">Duration</th>
							<th style="width: 120px;">Price</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$total_duration = 0;
						$total_price = 0;
						foreach($booking_items as $item):
							$total_duration += ($item->booking_slot_duration * $item->quantity);
							$total_price += ($item->unit_price * $item->quantity);
						?>
						<tr>
							<td><?php echo $item->name; ?></td>
							<td class="text-center"><?php echo $item->quantity; ?></td>
							<td class="text-center"><?php echo ($item->booking_slot_duration * $item->quantity); ?> min</td>
							<td class="text-right"><?php echo to_currency($item->unit_price * $item->quantity); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="2" class="text-right">Total:</th>
							<th class="text-center"><?php echo $total_duration; ?> min</th>
							<th class="text-right"><?php echo to_currency($total_price); ?></th>
						</tr>
					</tfoot>
				</table>
			<?php else: ?>
				<p class="form-control-static text-muted">No services selected</p>
			<?php endif; ?>
		</div>
	</div>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_assigned_employees'); ?>:</label>
		<div class="col-xs-8">
			<?php if(!empty($assigned_employees)): ?>
				<ul class="list-unstyled">
					<?php foreach($assigned_employees as $employee): ?>
						<li><span class="glyphicon glyphicon-user"></span> <?php echo $employee->first_name . ' ' . $employee->last_name; ?></li>
					<?php endforeach; ?>
				</ul>
			<?php else: ?>
				<p class="form-control-static text-muted">No employees assigned</p>
			<?php endif; ?>
		</div>
	</div>
	<?php if(!empty($booking_info->remarks)): ?>
	<div class="form-group">
		<label class="control-label col-xs-4"><?php echo $this->lang->line('bookings_remarks'); ?>:</label>
		<div class="col-xs-8">
			<p class="form-control-static"><?php echo nl2br($booking_info->remarks); ?></p>
		</div>
	</div>
	<?php endif; ?>
	<?php if(!empty($booking_info->created_on)): ?>
	<div class="form-group">
		<label class="control-label col-xs-4">Created:</label>
		<div class="col-xs-8">
			<p class="form-control-static"><small class="text-muted"><?php echo to_datetime(strtotime($booking_info->created_on)); ?></small></p>
		</div>
	</div>
	<?php endif; ?>
</div>
