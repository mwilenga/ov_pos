<?php $this->load->view("partial/header"); ?>

<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<fieldset id="template_form_fieldset">
	<?php echo form_open("messages/save_template/", array('id'=>'template_form', 'class'=>'form-horizontal')); ?>
		
		<div class="form-group">
			<label for="name" class="col-sm-3 control-label required">
				<?php echo $this->lang->line('messages_template_name'); ?>
			</label>
			<div class="col-sm-8">
				<input type="text" name="name" id="name" class="form-control" 
					   value="<?php echo $template_info->name; ?>" required/>
			</div>
		</div>

		<div class="form-group">
			<label for="type" class="col-sm-3 control-label required">
				<?php echo $this->lang->line('messages_type'); ?>
			</label>
			<div class="col-sm-8">
				<select name="type" id="type" class="form-control" required>
					<option value="sms" <?php echo $template_info->type == 'sms' ? 'selected' : ''; ?>>SMS</option>
				</select>
			</div>
		</div>

		<div class="form-group">
			<label for="content" class="col-sm-3 control-label required">
				<?php echo $this->lang->line('messages_content'); ?>
			</label>
			<div class="col-sm-8">
				<textarea name="content" id="content" class="form-control" rows="5" required><?php echo $template_info->content; ?></textarea>
				<div style="margin-top: 5px;">
					<span id="char_count" style="font-weight: bold;">0</span> characters
					<span id="sms_count" style="margin-left: 10px; color: #666;">(1 SMS)</span>
					<span id="char_warning" style="margin-left: 10px; color: #d9534f; display: none;">
						<i class="glyphicon glyphicon-warning-sign"></i> Message will be split into multiple SMS
					</span>
				</div>
				<p class="help-block" style="margin-top: 10px;">
					<?php echo $this->lang->line('messages_template_placeholders_info'); ?>
					<br>
					<code>{customer_name}</code>, <code>{booking_code}</code>, <code>{booking_datetime}</code>, 
					<code>{item_name}</code>, <code>{employee_names}</code>, <code>{company_name}</code>
				</p>
			</div>
		</div>

		<div class="form-group">
			<div class="col-sm-offset-3 col-sm-8">
				<button type="submit" class="btn btn-primary">
					<span class="glyphicon glyphicon-floppy-disk"></span>
					<?php echo $this->lang->line('common_save'); ?>
				</button>
				<a href="<?php echo site_url('messages/templates'); ?>" class="btn btn-default">
					<span class="glyphicon glyphicon-arrow-left"></span>
					<?php echo $this->lang->line('common_cancel'); ?>
				</a>
			</div>
		</div>

		<input type="hidden" name="template_id" value="<?php echo $template_info->template_id; ?>"/>
	<?php echo form_close(); ?>
</fieldset>

<script type="text/javascript">
$(document).ready(function()
{
	// Character counter function
	function updateCharCount() {
		var content = $('#content').val();
		var length = content.length;
		var smsCount = 1;
		
		// Calculate SMS count
		if (length > 160) {
			smsCount = Math.ceil(length / 153); // Multi-part SMS uses 153 chars per message
		}
		
		// Update counter display
		$('#char_count').text(length);
		$('#sms_count').text('(' + smsCount + ' SMS' + (smsCount > 1 ? ' parts' : '') + ')');
		
		// Show warning if message will be split
		if (smsCount > 1) {
			$('#char_warning').show();
			$('#sms_count').css('color', '#d9534f');
		} else {
			$('#char_warning').hide();
			$('#sms_count').css('color', '#666');
		}
	}
	
	// Update on page load
	updateCharCount();
	
	// Update on typing
	$('#content').on('input', function() {
		updateCharCount();
	});

	$("#template_form").validate({
		submitHandler: function(form) {
			$.ajax({
				url: $(form).attr('action'),
				type: 'POST',
				data: $(form).serialize(),
				dataType: 'json',
				success: function(response) {
					$.notify({ message: response.message }, { type: response.success ? 'success' : 'danger' });
					if(response.success) {
						window.location.href = '<?php echo site_url("messages/templates"); ?>';
					}
				}
			});
		}
	});
});
</script>

<?php $this->load->view("partial/footer"); ?>
