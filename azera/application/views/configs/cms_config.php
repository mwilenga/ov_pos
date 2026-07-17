<?php echo form_open('config/save_cms/', array('id' => 'cms_config_form', 'class' => 'form-horizontal')); ?>
    <div id="config_wrapper">
        <fieldset id="cms_config_info">
            <div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>
            <ul id="cms_error_message_box" class="error_message_box"></ul>

            <?php echo form_submit(array(
                'name' => 'submit_cms',
                'id' => 'submit_cms',
                'value' => $this->lang->line('common_submit'),
                'class' => 'btn btn-primary btn-sm pull-right')); ?>
        </fieldset>
    </div>
<?php echo form_close(); ?>

<script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{
    $('#cms_config_form').validate($.extend(form_support.handler, {
        errorLabelContainer: "#cms_error_message_box",
        submitHandler: function(form) {
            $(form).ajaxSubmit({
                success: function(response) {
                    $.notify(response.message, { type: response.success ? 'success' : 'danger'} )
                },
                dataType: 'json'
            });
        }
    }));
});
</script>
