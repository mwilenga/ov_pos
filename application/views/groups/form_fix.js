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
