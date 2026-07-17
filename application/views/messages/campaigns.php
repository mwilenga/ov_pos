<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
    dialog_support.init("a.modal-dlg");
</script>

<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <h2>Send SMS</h2>
            <?php echo form_open("messages/send_bulk/", array('id'=>'send_sms_form', 'method'=>'post', 'class'=>'form-horizontal')); ?>
                
                <!-- Entity Type Selection -->
                <div class="form-group">
                    <label for="entity_type" class="col-sm-3 control-label">Entity Type</label>
                    <div class="col-sm-9">
                        <select id="entity_type" name="entity_type" class="form-control">
                            <option value="customers">customers</option>
                            <option value="suppliers">suppliers</option>
                        </select>
                    </div>
                </div>
                
                <!-- Group Selection -->
                <div class="form-group">
                    <label for="group_id" class="col-sm-3 control-label">Group</label>
                    <div class="col-sm-9">
                        <select id="group_id" name="group_id" class="form-control">
                            <option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
                            <!-- Groups will be populated via AJAX based on entity type -->
                        </select>
                    </div>
                </div>
                
                <!-- Contacts Selection -->
                <div class="form-group">
                    <label for="contacts" class="col-sm-3 control-label">Contacts</label>
                    <div class="col-sm-9">
                        <div id="contacts_container" class="well well-sm">
                            <!-- Contacts will be populated via AJAX based on group selection -->
                            <div class="alert alert-info" id="no_contacts_message">
                                Please select an entity type and group to view contacts
                            </div>
                        </div>
                        <div id="contacts_counter" style="margin-top: 5px; text-align: right;"></div>
                        <input type="hidden" name="selected_contacts" id="selected_contacts" value="">
                    </div>
                </div>
                
                <!-- Template Selection -->
                <div class="form-group">
                    <label for="template_id" class="col-sm-3 control-label">Use Template</label>
                    <div class="col-sm-9">
                        <select id="template_id" name="template_id" class="form-control">
                            <option value=""><?php echo $this->lang->line('common_none_selected_text'); ?></option>
                            <?php foreach($message_templates as $template): ?>
                            <option value="<?php echo $template->template_id; ?>">
                                <?php echo htmlspecialchars($template->name); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="help-block"><?php echo $this->lang->line('messages_select_template_help'); ?></p>
                    </div>
                </div>

                <!-- Message -->
                <div class="form-group">
                    <label for="message" class="col-sm-3 control-label">Message</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" rows="5" id="message" name="message" placeholder="Enter your message here"></textarea>
                        <p class="help-block"><?php echo $this->lang->line('messages_template_placeholders_info'); ?></p>
                    </div>
                </div>
                
                <!-- Submit button -->
                <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-9">
                        <button type="submit" class="btn btn-primary">Send Now</button>
                    </div>
                </div>
                
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<style>
.contact-chip {
    display: inline-block;
    background-color: #f1f1f1;
    padding: 5px 10px;
    border-radius: 3px;
    margin: 3px;
}
.contact-delete {
    color: #FF0000;
    cursor: pointer;
    margin-left: 5px;
}
</style>

<?php $this->load->view("partial/footer"); ?>

<script type="text/javascript">
$(document).ready(function() {
    
    // Template selection - load template content into message textarea
    $('#template_id').change(function() {
        var templateId = $(this).val();
        
        if(templateId) {
            $.ajax({
                url: '<?php echo site_url("messages/get_template"); ?>/' + templateId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response.success && response.template) {
                        $('#message').val(response.template.content);
                    }
                }
            });
        } else {
            $('#message').val('');
        }
    });
    
    // Handle entity type change - load appropriate groups
    $('#entity_type').change(function() {
        var entity_type = $(this).val();
        loadGroups(entity_type);
        $('#contacts_container').empty();
        $('#no_contacts_message').show();
    });
    
    // Handle group change - load contacts for the selected group
    $('#group_id').change(function() {
        var group_id = $(this).val();
        var entity_type = $('#entity_type').val();
        if (group_id) {
            loadContacts(entity_type, group_id);
        } else {
            $('#contacts_container').empty();
            $('#no_contacts_message').show();
        }
    });
    
    // Load groups for the selected entity type
    function loadGroups(entity_type) {
        $.ajax({
            url: '<?php echo site_url("messages/get_groups"); ?>',
            data: {entity_type: entity_type},
            dataType: 'json',
            success: function(response) {
                var $groupSelect = $('#group_id');
                $groupSelect.empty();
                $groupSelect.append($('<option>').val('').text('<?php echo $this->lang->line("common_none_selected_text"); ?>'));
                
                $.each(response, function(index, group) {
                    $groupSelect.append($('<option>').val(group.group_id).text(group.name));
                });
            }
        });
    }
    
    // Load contacts for the selected group
    function loadContacts(entity_type, group_id) {
        $.ajax({
            url: '<?php echo site_url("messages/get_contacts"); ?>',
            data: {entity_type: entity_type, group_id: group_id},
            dataType: 'json',
            success: function(response) {
                var $contactsContainer = $('#contacts_container');
                $contactsContainer.empty();
                $('#no_contacts_message').hide();
                
                if (response.length === 0) {
                    $contactsContainer.append('<div class="alert alert-warning">No contacts found in this group</div>');
                    return;
                }
                
                $.each(response, function(index, contact) {
                    var contactName = contact.first_name + ' ' + contact.last_name;
                    var contactDisplay = contactName + ' (' + contact.phone_number + ')';
                    var contactHtml = '<div class="contact-chip" ' +
                                     'data-id="' + contact.person_id + '" ' +
                                     'data-phone="' + contact.phone_number + '" ' +
                                     'data-first-name="' + contact.first_name + '" ' +
                                     'data-last-name="' + contact.last_name + '" ' +
                                     'data-email="' + (contact.email || '') + '">' +
                                     contactDisplay +
                                     ' <span class="contact-delete" title="Remove"><i class="glyphicon glyphicon-trash"></i></span>' +
                                     '</div>';
                    $contactsContainer.append(contactHtml);
                });

				updateContactsCounter();
                
                // Handle contact deletion
                $('.contact-delete').click(function() {
                    $(this).parent('.contact-chip').remove();
                    updateSelectedContacts();
					updateContactsCounter();
                });
                
                updateSelectedContacts();
            }
        });
    }
    
    function updateContactsCounter() {
        var count = $('.contact-chip').length;
        $('#contacts_counter').text(count + ' contact(s) loaded');
    }

    // Update hidden field with selected contacts
    function updateSelectedContacts() {
        var selectedContacts = [];
        $('.contact-chip').each(function() {
            selectedContacts.push({
                id: $(this).data('id'),
                phone: $(this).data('phone'),
                first_name: $(this).data('first-name'),
                last_name: $(this).data('last-name'),
                email: $(this).data('email')
            });
        });
        $('#selected_contacts').val(JSON.stringify(selectedContacts));
    }
    
    // Form validation and submission
    $('#send_sms_form').validate({
        rules: {
            message: {
                required: true
            }
        },
        messages: {
            message: {
                required: "<?php echo $this->lang->line('messages_message_required'); ?>"
            }
        },
        submitHandler: function(form) {
            // Check if we have at least one contact selected
            if ($('.contact-chip').length === 0) {
                alert('Please select at least one contact to send SMS');
                return false;
            }
            
            $(form).ajaxSubmit({
                success: function(response) {
                    if (response.success) {
                        $.notify({ message: response.message }, { type: 'success' });
                        $('#message').val('');
                    } else {
                        $.notify({ message: response.message }, { type: 'danger' });
                    }
                },
                dataType: 'json'
            });
        }
    });
    
    // Initialize with customers
    loadGroups('customers');
});
</script>
