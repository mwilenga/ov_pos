<?php echo form_open('config/save_message/', array('id' => 'message_config_form', 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal')); ?>
	<div id="config_wrapper">
		<fieldset id="message_config_info">
			<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>
			<ul id="message_error_message_box" class="error_message_box"></ul>

			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('config_msg_url'), 'msg_url', array('class' => 'control-label col-xs-2 required')); ?>
				<div class="col-xs-4">
					<div class="input-group">
						<span class="input-group-addon input-sm"><span class="glyphicon glyphicon-globe"></span></span>
						<?php echo form_input(array(
							'name' => 'msg_url',
							'id' => 'msg_url',
							'class' => 'form-control input-sm required',
							'value'=>$this->config->item('msg_url'))); ?>
					</div>
				</div>
			</div>

			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('config_msg_api_key'), 'msg_api_key', array('class' => 'control-label col-xs-2 required')); ?>
				<div class="col-xs-4">
					<div class="input-group">
						<span class="input-group-addon input-sm"><span class="glyphicon glyphicon-user"></span></span>
						<?php echo form_input(array(
							'name' => 'msg_api_key',
							'id' => 'msg_api_key',
							'class' => 'form-control input-sm required',
							'value'=>$this->config->item('msg_api_key'))); ?>
					</div>
				</div>
			</div>

			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('config_msg_api_secret'), 'msg_api_secret', array('class' => 'control-label col-xs-2 required')); ?>
				<div class="col-xs-4">
					<div class="input-group">
						<span class="input-group-addon input-sm"><span class="glyphicon glyphicon-lock"></span></span>
						<?php echo form_password(array(
							'name' => 'msg_api_secret',
							'id' => 'msg_api_secret',
							'class' => 'form-control input-sm required',
							'value'=>$this->config->item('msg_api_secret'))); ?>
					</div>
				</div>
			</div>
			
			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('config_msg_src'), 'msg_src', array('class' => 'control-label col-xs-2 required')); ?>
				<div class="col-xs-4">
					<div class="input-group">
						<span class="input-group-addon input-sm"><span class="glyphicon glyphicon-bullhorn"></span></span>
						<?php echo form_input(array(
							'name' => 'msg_src',
							'id' => 'msg_src',
							'class' => 'form-control input-sm required',
							'value'=>$this->config->item('msg_src') == NULL ? $this->config->item('company') : $this->config->item('msg_src')));?>
					</div>
				</div>
			</div>
			
			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('config_msg_msg'), 'msg_msg', array('class' => 'control-label col-xs-2')); ?>
				<div class='col-xs-4'>
					<?php echo form_textarea(array(
						'name' => 'msg_msg',
						'id' => 'msg_msg',
						'class' => 'form-control input-sm',
						'value'=>$this->config->item('msg_msg'),
						'placeholder'=>$this->lang->line('config_msg_msg_placeholder')));?>
				</div>
			</div>
			
			<hr>

			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('config_send_test_sms'), 'send_test_sms', array('class' => 'control-label col-xs-2')); ?>
				<div class="col-xs-4">
					<div class="input-group">
						<?php echo form_input(array(
							'name' => 'test_phone_number',
							'id' => 'test_phone_number',
							'class' => 'form-control input-sm',
							'placeholder' => $this->lang->line('config_test_phone_number'))); ?>
						<span class="input-group-btn">
							<button id="send_test_sms" class="btn btn-default btn-sm" type="button"><?php echo $this->lang->line('config_send_test_sms'); ?></button>
						</span>
					</div>
					<span id="test_sms_response"></span>
				</div>
			</div>

			<?php echo form_submit(array(
				'name' => 'submit_message',
				'id' => 'submit_message',
				'value' => $this->lang->line('common_submit'),
				'class' => 'btn btn-primary btn-sm pull-right')); ?>
		</fieldset>
	</div>
<?php echo form_close(); ?>

<script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{
	$('#send_test_sms').click(function()
	{
		var test_sms_data = {
			url: $('#msg_url').val(),
			api_key: $('#msg_api_key').val(),
			api_secret: $('#msg_api_secret').val(),
			sender_id: $('#msg_src').val(),
			phone_number: $('#test_phone_number').val()
		};

		$.post('<?php echo site_url("config/send_test_sms");?>', test_sms_data,
			function(response)
			{
				$('#test_sms_response').html(response.message);
			},
			"json"
		);
	});

	$('#message_config_form').validate($.extend(form_support.handler, {

		errorLabelContainer: "#message_error_message_box",

		rules:
		{
			msg_url: "required",
			msg_api_key: "required",
			msg_api_secret: "required",
			msg_src: "required"
	   	},

		messages:
		{
			msg_url: "<?php echo $this->lang->line('config_msg_url_required'); ?>",
			msg_api_key: "<?php echo $this->lang->line('config_msg_api_key_required'); ?>",
			msg_api_secret: "<?php echo $this->lang->line('config_msg_api_secret_required'); ?>",
			msg_src: "<?php echo $this->lang->line('config_msg_src_required'); ?>"
		}
	}));
});
</script>
