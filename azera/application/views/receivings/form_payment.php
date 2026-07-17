<?php echo form_open("receivings/add_payment", array('id'=>'add_payment_form', 'class'=>'form-horizontal')); ?>
    <div class="form-group">
        <label for="payment_type" class="control-label col-xs-3"><?php echo $this->lang->line('common_payment_type'); ?></label>
        <div class="col-xs-9">
            <select name="payment_type" id="payment_type" class="form-control">
                <?php foreach ($payment_options as $payment_option) { ?>
                    <option value="<?php echo $payment_option; ?>"><?php echo $payment_option; ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
    
    <div class="form-group">
        <label for="payment_amount" class="control-label col-xs-3"><?php echo $this->lang->line('common_amount'); ?></label>
        <div class="col-xs-9">
            <div class="input-group input-group-sm">
                <span class="input-group-addon input-sm"><span class="glyphicon glyphicon-<?php echo $currency_symbol == '$' ? 'usd' : 'credit-card'; ?>"></span><?php if($currency_symbol != '$') echo ' '.$currency_symbol; ?></span>
                <input type="text" name="payment_amount" id="payment_amount" class="form-control input-sm" value="<?php echo to_currency_no_money($amount_due); ?>">
            </div>
        </div>
    </div>
<?php echo form_close(); ?>

<script type="text/javascript">
$(document).ready(function()
{
    $('#add_payment_form').validate({
        submitHandler: function(form) {
            $('#payment_type').attr('disabled', false);
            $(form).ajaxSubmit({
                success: function(response)
                {
                    if (response.success) {
                        $('#payment_amount').val('');
                        $('#payment_type').val('Cash');
                        dialog_support.hide();
                        
                        // Update payment summary in the register
                        if (response.payment_summary) {
                            $('#payment_summary').html(response.payment_summary);
                        }
                        
                        // Update payment totals
                        if (response.payments_total_formatted) {
                            $('#payments_total').text(response.payments_total_formatted);
                        }
                        
                        // Update amount due
                        if (response.amount_due_formatted) {
                            $('#amount_due').text(response.amount_due_formatted);
                        }
                        
                        // Refresh the page to ensure all payment data is properly updated
                        window.location.reload();
                    } else if (response.error) {
                        alert(response.error);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error submitting payment: ' + textStatus);
                },
                dataType: 'json'
            });
        },
        
        errorLabelContainer: "#error_message_box",
        rules:
        {
            payment_amount:
            {
                required: true,
                remote:
                {
                    url: "<?php echo site_url('receivings/payment_check'); ?>",
                    type: "post",
                    data: { 'payment_amount' : function() { return $('#payment_amount').val(); } }
                }
            }
        },
        messages:
        {
            payment_amount:
            {
                required: "<?php echo $this->lang->line('common_payment_amount_required'); ?>",
                remote: "<?php echo $this->lang->line('common_payment_amount_not_zero'); ?>"
            }
        }
    });
});
</script>
