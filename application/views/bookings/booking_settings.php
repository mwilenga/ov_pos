<?php $this->load->view("partial/header"); ?>

<div class="container">
	<div class="row">
		<div class="col-md-12">
			<h3><?php echo $this->lang->line('bookings_settings'); ?></h3>
			
			<?php echo form_open('bookings/save_settings', array('id'=>'booking_settings_form', 'class'=>'form-horizontal')); ?>
			
			<!-- Operational Settings -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4><?php echo $this->lang->line('bookings_operational_settings'); ?></h4>
				</div>
				<div class="panel-body">
					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_allow_double_booking'); ?>
						</label>
						<div class="col-xs-8">
							<label class="radio-inline">
								<input type="radio" name="booking_allow_double_booking" value="1" 
									<?php echo $this->config->item('booking_allow_double_booking') == '1' ? 'checked' : ''; ?>> 
								<?php echo $this->lang->line('common_yes'); ?>
							</label>
							<label class="radio-inline">
								<input type="radio" name="booking_allow_double_booking" value="0" 
									<?php echo $this->config->item('booking_allow_double_booking') == '0' ? 'checked' : ''; ?>> 
								<?php echo $this->lang->line('common_no'); ?>
							</label>
							<p class="help-block"><?php echo $this->lang->line('bookings_allow_double_booking_desc'); ?></p>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3" for="booking_max_per_employee">
							<?php echo $this->lang->line('bookings_max_per_employee'); ?>
						</label>
						<div class="col-xs-8">
							<input type="number" name="booking_max_per_employee" id="booking_max_per_employee" 
								   class="form-control" min="1" max="20"
								   value="<?php echo $this->config->item('booking_max_per_employee'); ?>"/>
							<p class="help-block"><?php echo $this->lang->line('bookings_max_per_employee_desc'); ?></p>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3" for="booking_default_status">
							<?php echo $this->lang->line('bookings_default_status'); ?>
						</label>
						<div class="col-xs-8">
							<?php echo form_dropdown('booking_default_status', $booking_statuses, 
								$this->config->item('booking_default_status'), 
								'class="form-control" id="booking_default_status"'); ?>
							<p class="help-block"><?php echo $this->lang->line('bookings_default_status_desc'); ?></p>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_allow_outside_business_hours'); ?>
						</label>
						<div class="col-xs-8">
							<label class="radio-inline">
								<input type="radio" name="booking_allow_outside_business_hours" value="1" 
									<?php echo $this->config->item('booking_allow_outside_business_hours') == '1' ? 'checked' : ''; ?>> 
								<?php echo $this->lang->line('common_yes'); ?>
							</label>
							<label class="radio-inline">
								<input type="radio" name="booking_allow_outside_business_hours" value="0" 
									<?php echo $this->config->item('booking_allow_outside_business_hours') == '0' ? 'checked' : ''; ?>> 
								<?php echo $this->lang->line('common_no'); ?>
							</label>
							<p class="help-block"><?php echo $this->lang->line('bookings_allow_outside_business_hours_desc'); ?></p>
						</div>
					</div>
				</div>
			</div>

			<!-- Reminder Settings -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4><?php echo $this->lang->line('bookings_reminder_settings'); ?></h4>
				</div>
				<div class="panel-body">
					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_send_reminders'); ?>
						</label>
						<div class="col-xs-8">
							<label class="radio-inline">
								<input type="radio" name="booking_send_reminders" value="1" 
									<?php echo $this->config->item('booking_send_reminders') == '1' ? 'checked' : ''; ?>> 
								<?php echo $this->lang->line('common_yes'); ?>
							</label>
							<label class="radio-inline">
								<input type="radio" name="booking_send_reminders" value="0" 
									<?php echo $this->config->item('booking_send_reminders') == '0' ? 'checked' : ''; ?>> 
								<?php echo $this->lang->line('common_no'); ?>
							</label>
							<p class="help-block"><?php echo $this->lang->line('bookings_send_reminders_desc'); ?></p>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_reminder_1st'); ?>
						</label>
						<div class="col-xs-8">
							<div class="row">
								<div class="col-xs-4">
									<label><?php echo $this->lang->line('bookings_hours_before'); ?></label>
									<input type="number" name="booking_reminder_1st_hours_before" 
										   class="form-control" min="1" max="168"
										   value="<?php echo $this->config->item('booking_reminder_1st_hours_before'); ?>"/>
								</div>
							</div>
							<div class="row" style="margin-top: 10px;">
								<div class="col-xs-12">
									<label><?php echo $this->lang->line('bookings_reminder_template'); ?></label>
									<select name="booking_reminder_1st_template_id" class="form-control">
										<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
										<?php foreach($message_templates as $template): ?>
										<option value="<?php echo $template->template_id; ?>" 
											<?php echo $this->config->item('booking_reminder_1st_template_id') == $template->template_id ? 'selected' : ''; ?>>
											<?php echo $template->name; ?>
										</option>
										<?php endforeach; ?>
									</select>
									<p class="help-block"><?php echo $this->lang->line('bookings_reminder_template_desc'); ?></p>
									<div id="preview_reminder_1st" class="well well-sm" style="display:none; margin-top:10px; background-color:#f9f9f9;">
										<strong><?php echo $this->lang->line('messages_template_preview'); ?>:</strong><br>
										<span class="text-muted"></span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_reminder_2nd'); ?>
						</label>
						<div class="col-xs-8">
							<div class="row">
								<div class="col-xs-4">
									<label><?php echo $this->lang->line('bookings_hours_before'); ?></label>
									<input type="number" name="booking_reminder_2nd_hours_before" 
										   class="form-control" min="1" max="168"
										   value="<?php echo $this->config->item('booking_reminder_2nd_hours_before'); ?>"/>
								</div>
							</div>
							<div class="row" style="margin-top: 10px;">
								<div class="col-xs-12">
									<label><?php echo $this->lang->line('bookings_reminder_template'); ?></label>
									<select name="booking_reminder_2nd_template_id" class="form-control">
										<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
										<?php foreach($message_templates as $template): ?>
										<option value="<?php echo $template->template_id; ?>" 
											<?php echo $this->config->item('booking_reminder_2nd_template_id') == $template->template_id ? 'selected' : ''; ?>>
											<?php echo $template->name; ?>
										</option>
										<?php endforeach; ?>
									</select>
									<p class="help-block"><?php echo $this->lang->line('bookings_reminder_template_desc'); ?></p>
									<div id="preview_reminder_2nd" class="well well-sm" style="display:none; margin-top:10px; background-color:#f9f9f9;">
										<strong><?php echo $this->lang->line('messages_template_preview'); ?>:</strong><br>
										<span class="text-muted"></span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Calendar Settings -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4><?php echo $this->lang->line('bookings_calendar_settings'); ?></h4>
				</div>
				<div class="panel-body">
					<div class="form-group">
						<label class="control-label col-xs-3" for="booking_calendar_min_time">
							<?php echo $this->lang->line('bookings_calendar_min_time'); ?>
						</label>
						<div class="col-xs-8">
							<input type="time" name="booking_calendar_min_time" id="booking_calendar_min_time" 
								   class="form-control"
								   value="<?php echo $this->config->item('booking_calendar_min_time') ?: '07:00'; ?>"/>
							<p class="help-block"><?php echo $this->lang->line('bookings_calendar_min_time_desc'); ?></p>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3" for="booking_calendar_max_time">
							<?php echo $this->lang->line('bookings_calendar_max_time'); ?>
						</label>
						<div class="col-xs-8">
							<input type="time" name="booking_calendar_max_time" id="booking_calendar_max_time" 
								   class="form-control"
								   value="<?php echo $this->config->item('booking_calendar_max_time') ?: '21:00'; ?>"/>
							<p class="help-block"><?php echo $this->lang->line('bookings_calendar_max_time_desc'); ?></p>
						</div>
					</div>
				</div>
			</div>

			<!-- Notification Templates -->
			<div class="panel panel-default">
				<div class="panel-heading">
					<h4><?php echo $this->lang->line('bookings_notification_settings'); ?></h4>
				</div>
				<div class="panel-body">
					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_notify_on_booked'); ?>
						</label>
						<div class="col-xs-8">
							<select name="booking_notify_booked_template_id" class="form-control">
								<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
								<?php foreach($message_templates as $template): ?>
								<option value="<?php echo $template->template_id; ?>" 
									<?php echo $this->config->item('booking_notify_booked_template_id') == $template->template_id ? 'selected' : ''; ?>>
									<?php echo $template->name; ?>
								</option>
								<?php endforeach; ?>
							</select>
							<p class="help-block"><?php echo $this->lang->line('bookings_notification_template_desc'); ?></p>
							<div id="preview_booked" class="well well-sm" style="display:none; margin-top:10px; background-color:#f9f9f9;">
								<strong><?php echo $this->lang->line('messages_template_preview'); ?>:</strong><br>
								<span class="text-muted"></span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_notify_on_confirmed'); ?>
						</label>
						<div class="col-xs-8">
							<select name="booking_notify_confirmed_template_id" class="form-control">
								<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
								<?php foreach($message_templates as $template): ?>
								<option value="<?php echo $template->template_id; ?>" 
									<?php echo $this->config->item('booking_notify_confirmed_template_id') == $template->template_id ? 'selected' : ''; ?>>
									<?php echo $template->name; ?>
								</option>
								<?php endforeach; ?>
							</select>
							<p class="help-block"><?php echo $this->lang->line('bookings_notification_template_desc'); ?></p>
							<div id="preview_confirmed" class="well well-sm" style="display:none; margin-top:10px; background-color:#f9f9f9;">
								<strong><?php echo $this->lang->line('messages_template_preview'); ?>:</strong><br>
								<span class="text-muted"></span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-xs-3">
							<?php echo $this->lang->line('bookings_notify_on_cancelled'); ?>
						</label>
						<div class="col-xs-8">
							<select name="booking_notify_cancelled_template_id" class="form-control">
								<option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
								<?php foreach($message_templates as $template): ?>
								<option value="<?php echo $template->template_id; ?>" 
									<?php echo $this->config->item('booking_notify_cancelled_template_id') == $template->template_id ? 'selected' : ''; ?>>
									<?php echo $template->name; ?>
								</option>
								<?php endforeach; ?>
							</select>
							<p class="help-block"><?php echo $this->lang->line('bookings_notification_template_desc'); ?></p>
							<div id="preview_cancelled" class="well well-sm" style="display:none; margin-top:10px; background-color:#f9f9f9;">
								<strong><?php echo $this->lang->line('messages_template_preview'); ?>:</strong><br>
								<span class="text-muted"></span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="form-group">
				<div class="col-xs-offset-3 col-xs-8">
					<button type="submit" class="btn btn-primary">
						<span class="glyphicon glyphicon-floppy-disk"></span> <?php echo $this->lang->line('common_save'); ?>
					</button>
					<a href="<?php echo site_url('bookings'); ?>" class="btn btn-default">
						<span class="glyphicon glyphicon-arrow-left"></span> <?php echo $this->lang->line('bookings_back_to_bookings'); ?>
					</a>
				</div>
			</div>

			<?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function() {
	// Form submission
	$("#booking_settings_form").submit(function(e) {
		e.preventDefault();
		
		$.ajax({
			url: $(this).attr('action'),
			type: 'POST',
			data: $(this).serialize(),
			dataType: 'json',
			success: function(response) {
				$.notify({ message: response.message }, { type: response.success ? 'success' : 'danger' });
			}
		});
	});

	// Template preview functionality
	function loadTemplatePreview(templateId, targetPreviewId) {
		if(templateId) {
			$.ajax({
				url: '<?php echo site_url("messages/get_template"); ?>/' + templateId,
				type: 'GET',
				dataType: 'json',
				success: function(response) {
					if(response.success && response.template) {
						$('#' + targetPreviewId).text(response.template.content).show();
					}
				}
			});
		} else {
			$('#' + targetPreviewId).hide();
		}
	}

	// 1st Reminder template change
	$('select[name="booking_reminder_1st_template_id"]').change(function() {
		loadTemplatePreview($(this).val(), 'preview_reminder_1st');
	});

	// 2nd Reminder template change
	$('select[name="booking_reminder_2nd_template_id"]').change(function() {
		loadTemplatePreview($(this).val(), 'preview_reminder_2nd');
	});

	// Booking Created template change
	$('select[name="booking_notify_booked_template_id"]').change(function() {
		loadTemplatePreview($(this).val(), 'preview_booked');
	});

	// Booking Confirmed template change
	$('select[name="booking_notify_confirmed_template_id"]').change(function() {
		loadTemplatePreview($(this).val(), 'preview_confirmed');
	});

	// Booking Cancelled template change
	$('select[name="booking_notify_cancelled_template_id"]').change(function() {
		loadTemplatePreview($(this).val(), 'preview_cancelled');
	});

	// Load initial previews if templates are already selected
	var reminder1stTemplateId = $('select[name="booking_reminder_1st_template_id"]').val();
	if(reminder1stTemplateId) {
		loadTemplatePreview(reminder1stTemplateId, 'preview_reminder_1st');
	}

	var reminder2ndTemplateId = $('select[name="booking_reminder_2nd_template_id"]').val();
	if(reminder2ndTemplateId) {
		loadTemplatePreview(reminder2ndTemplateId, 'preview_reminder_2nd');
	}

	var bookedTemplateId = $('select[name="booking_notify_booked_template_id"]').val();
	if(bookedTemplateId) {
		loadTemplatePreview(bookedTemplateId, 'preview_booked');
	}

	var confirmedTemplateId = $('select[name="booking_notify_confirmed_template_id"]').val();
	if(confirmedTemplateId) {
		loadTemplatePreview(confirmedTemplateId, 'preview_confirmed');
	}

	var cancelledTemplateId = $('select[name="booking_notify_cancelled_template_id"]').val();
	if(cancelledTemplateId) {
		loadTemplatePreview(cancelledTemplateId, 'preview_cancelled');
	}
});
</script>

<?php $this->load->view("partial/footer"); ?>
