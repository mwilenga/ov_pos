<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<ul id="error_message_box" class="error_message_box"></ul>

<?php echo form_open("receivings/save/".$receiving_info['receiving_id'], array('id'=>'receivings_edit_form', 'class'=>'form-horizontal')); ?>
	<fieldset id="receiving_basic_info">
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('receivings_receipt_number'), 'supplier', array('class'=>'control-label col-xs-3')); ?>
			<?php echo anchor('receivings/receipt/'.$receiving_info['receiving_id'], 'RECV ' . $receiving_info['receiving_id'], array('target'=>'_blank', 'class'=>'control-label col-xs-8', "style"=>"text-align:left"));?>
		</div>
		
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('receivings_date'), 'date', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
						'name'	=> 'date',
						'value'	=> to_datetime(strtotime($receiving_info['receiving_time'])),
						'id'	=> 'datetime',
						'class'	=> 'datetime form-control input-sm',
        				'readonly' => 'readonly'));
				?>
			</div>
		</div>
		
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('receivings_supplier'), 'supplier', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array('name' => 'supplier_name', 'value' => $selected_supplier_name, 'id' => 'supplier_name', 'class'=>'form-control input-sm'));?>
				<?php echo form_hidden('supplier_id', $selected_supplier_id);?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('receivings_reference'), 'reference', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array('name' => 'reference', 'value' => $receiving_info['reference'], 'id' => 'reference', 'class'=>'form-control input-sm'));?>
			</div>
		</div>
		
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('receivings_employee'), 'employee', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_dropdown('employee_id', $employees, $receiving_info['employee_id'], 'id="employee_id" class="form-control"');?>
			</div>
		</div>
		
		<!-- Receiving Amount Information -->
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_receiving_amount'), 'receiving_amount', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<div class="input-group input-group-sm">
					<span class="input-group-addon"><?php echo $this->config->item('currency_symbol'); ?></span>
					<input type="text" id="receiving_amount" class="form-control input-sm" value="<?php echo to_currency_no_money($receiving_total); ?>" readonly>
				</div>
			</div>
		</div>
	</fieldset>
	
	<!-- Payment Information Section -->
	<fieldset id="receiving_payments_info" class="form-horizontal">
		<div class="form-group form-group-sm">
			<div class="col-xs-12">
				<h4 class="modal-title"><?php echo $this->lang->line('sales_payments_total'); ?></h4>
			</div>
		</div>
		
		<!-- Outstanding Balance Information -->
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_balance'), 'payment_balance', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-4'>
				<div class="input-group input-group-sm">
					<span class="input-group-addon"><?php echo $this->config->item('currency_symbol'); ?></span>
					<input type="text" id="payment_balance" class="form-control input-sm" value="<?php echo to_currency_no_money($payment_balance); ?>" readonly>
				</div>
			</div>
		</div>
		
		<!-- Form to add new payment -->
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_payment_type'), 'payment_type', array('class'=>'control-label col-xs-3')); ?>
			<div class="col-xs-4">
				<select name="payment_type" id="payment_type" class="form-control input-sm">
					<?php foreach ($payment_types as $payment_type => $payment_type_name): ?>
					<option value="<?php echo $payment_type; ?>"><?php echo $payment_type_name; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-xs-4">
				<div class="input-group input-group-sm">
					<span class="input-group-addon"><?php echo $this->config->item('currency_symbol'); ?></span>
					<input type="text" name="payment_amount" id="payment_amount" class="form-control input-sm" value="<?php echo to_currency_no_money($payment_balance > 0 ? $payment_balance : 0); ?>">
				</div>
			</div>
			<div class="col-xs-1">
				<button type="button" id="add_payment_button" class="btn btn-sm btn-primary pull-right" <?php echo $payment_balance <= 0 ? 'disabled' : ''; ?>>
					<span class="glyphicon glyphicon-plus"></span>
				</button>
			</div>
		</div>
		
		<!-- Payments List Container -->
		<div id="payments_list_container" class="form-group form-group-sm">
		<?php if(!empty($payments)): ?>
			<div class="table-responsive">
				<table class="table table-striped table-hover">
					<thead>
						<tr>
							<th><?php echo $this->lang->line('common_date'); ?></th>
							<th><?php echo $this->lang->line('common_payment_type'); ?></th>
							<th class="text-right"><?php echo $this->lang->line('common_amount'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($payments as $payment): ?>
						<tr>
							<td><?php echo to_datetime(strtotime($payment['payment_date'])); ?></td>
							<td><?php echo $payment['payment_type']; ?></td>
							<td class="text-right"><?php echo to_currency($payment['payment_amount']); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
					<tfoot>
						<tr>
							<td colspan="2" class="text-right"><strong><?php echo $this->lang->line('sales_payments_total'); ?></strong></td>
							<td class="text-right"><strong><?php echo to_currency($payments_total); ?></strong></td>
						</tr>
					</tfoot>
				</table>
			</div>
		<?php else: ?>
			<div class="alert alert-info"><?php echo $this->lang->line('common_no_payments_found'); ?></div>
		<?php endif; ?>
		</div>
	</fieldset>
	
	<!-- Comments at the bottom with reduced height -->
	<fieldset id="receiving_comments" class="form-horizontal">
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('receivings_comments'), 'comment', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_textarea(array('name'=>'comment','value'=>$receiving_info['comment'], 'id'=>'comment', 'class'=>'form-control input-sm', 'rows'=>'2'));?>
			</div>
		</div>
	</fieldset>
<?php echo form_close(); ?>
		
<script type="text/javascript">
// Function to refresh payment information via AJAX
function refreshPaymentInfo() {
	$.ajax({
		url: '<?php echo site_url("receivings/get_receiving_payments/" . $receiving_info["receiving_id"]); ?>',
		type: 'GET',
		dataType: 'json',
		success: function(data) {
			// Update payment balance
			$('#payment_balance').val(parseFloat(data.payment_balance).toFixed(2));
			
			// Update payment amount field with the new balance
			var balance = parseFloat(data.payment_balance);
			if(balance > 0) {
				$('#payment_amount').val(balance.toFixed(2));
				$('#add_payment_button').prop('disabled', false);
			} else {
				$('#payment_amount').val('0.00');
				$('#add_payment_button').prop('disabled', true);
			}
			
			// Replace payments list
			$('#payments_list_container').html(data.payments_table);
		},
		error: function(jqXHR, textStatus, errorThrown) {
			console.error('Error refreshing payment info:', textStatus, errorThrown);
		}
	});
}

$(document).ready(function()
{
	<?php $this->load->view('partial/datepicker_locale'); ?>

    $('#datetime').datetimepicker(pickerconfig);

	var fill_value = function(event, ui) {
		event.preventDefault();
		$("input[name='supplier_id']").val(ui.item.value);
		$("input[name='supplier_name']").val(ui.item.label);
	};

	$('#supplier_name').autocomplete({
		source: "<?php echo site_url('suppliers/suggest'); ?>",
		minChars: 0,
		delay: 15, 
		cacheLength: 1,
		appendTo: '.modal-content',
		select: fill_value,
		focus: fill_value
	});

	$('button#delete').click(function()
	{
		dialog_support.hide();
		table_support.do_delete("<?php echo site_url($controller_name); ?>", <?php echo $receiving_info['receiving_id']; ?>);
	});

	// Handle adding payments
	$('#add_payment_button').click(function() {
		var payment_type = $('#payment_type').val();
		var payment_amount = $('#payment_amount').val();
		
		// Remove any non-numeric characters except decimal point
		payment_amount = payment_amount.replace(/[^0-9.]/g, '');
		
		// Basic validation
		if(payment_amount <= 0 || isNaN(payment_amount)) {
			alert('<?php echo $this->lang->line('common_error_adding_payment'); ?>');
			return false;
		}
		
		// Submit payment via AJAX
		$.ajax({
			url: '<?php echo site_url("receivings/add_receiving_payment/" . $receiving_info["receiving_id"]); ?>',
			type: 'POST',
			dataType: 'json',
			data: {
				payment_type: payment_type,
				payment_amount: payment_amount
			},
			success: function(data) {
				console.log('Payment response:', data);
				if(data.success) {
					// Reset payment amount field
					$('#payment_amount').val('');
					
					// Get updated payment information
					refreshPaymentInfo();
				} else {
					var errorMsg = data.error || '<?php echo $this->lang->line("common_error_adding_payment"); ?>';
					
					// Add details if available
					if(data.details) {
						errorMsg += '\n\nDetails: ' + data.details;
					}
					
					// Add validation errors if available
					if(data.validation_errors) {
						errorMsg += '\n\n' + data.validation_errors;
					}
					
					alert(errorMsg);
					
					// Log debug info if available
					if(data.debug) {
						console.log('Debug info:', data.debug);
					}
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.error('AJAX error:', textStatus, errorThrown);
				alert('<?php echo $this->lang->line("common_error_adding_payment"); ?>\n\nError: ' + textStatus);
			}
		});
		
		return false;
	});

	$('#receivings_edit_form').validate($.extend({
		submitHandler: function(form) {
			$(form).ajaxSubmit({
				success: function(response)
				{
					dialog_support.hide();
					table_support.handle_submit("<?php echo site_url($controller_name); ?>", response);
				},
				dataType: 'json'
			});
		}
	}, form_support.error));
});
</script>
