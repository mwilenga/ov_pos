<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<ul id="error_message_box" class="error_message_box"></ul>

<?php echo form_open('groups/save/' . $group_info->group_id, array('id'=>'group_form', 'class'=>'form-horizontal')); ?>
	<fieldset id="group_basic_info">
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_name'), 'name', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
						'name'=>'name',
						'id'=>'name',
						'class'=>'form-control input-sm',
						'value'=>$group_info->name)
						); ?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_description'), 'description', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_textarea(array(
						'name'=>'description',
						'id'=>'description',
						'class'=>'form-control input-sm',
						'value'=>$group_info->description,
						'rows'=>'3')
						); ?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_entity_type'), 'entity_type', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_dropdown('entity_type', $entity_types, $selected_entity_type, array('class'=>'form-control')); ?>
			</div>
		</div>
	</fieldset>
<?php echo form_close(); ?>

<script type="text/javascript">
$(document).ready(function() {
    // Form validation and submission handling
    $('#group_form').validate($.extend({
        submitHandler: function(form) {
            $(form).ajaxSubmit({
                success: function(response) {
                    // Parse response if it's a string
                    if (typeof response === 'string') {
                        try {
                            response = JSON.parse(response);
                        } catch(e) {
                            console.error('Error parsing response', e);
                        }
                    }
                    
                    // Handle the response
                    if (response.success) {
                        dialog_support.hide();
                        table_support.handle_submit('<?php echo site_url('groups'); ?>', response);
                    } else {
                        $.notify(response.message, { type: 'danger' });
                    }
                },
                dataType: 'json'
            });
        },
        rules: {
            name: "required",
            entity_type: "required"
        },
        messages: {
            name: "<?php echo $this->lang->line('common_name_required'); ?>",
            entity_type: "<?php echo $this->lang->line('common_entity_type_required'); ?>"
        }
    }, form_support.error));
});
</script>
