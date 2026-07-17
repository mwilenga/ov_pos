<?php echo form_open('bookings/save_booking', array('id'=>'booking_form', 'class'=>'form-horizontal')); ?>
	<fieldset>
		<div class="form-group">
			<label class="control-label col-xs-3" for="customer_id">
				<?php echo $this->lang->line('bookings_customer'); ?>
				<span class="required">*</span>
			</label>
			<div class="col-xs-8">
				<?php if($booking_info->booking_id && $booking_info->booking_id != -1): ?>
					<!-- EDIT MODE: Customer readonly -->
					<input type="text" name="customer_name" id="customer_name" 
						   class="form-control" 
						   value="<?php echo isset($customer_name) ? $customer_name : ''; ?>"
						   readonly style="background-color: #f5f5f5; cursor: not-allowed;"/>
					<input type="hidden" name="customer_id" id="customer_id" 
						   value="<?php echo $booking_info->customer_id; ?>"/>
					<small class="help-block text-muted">Customer cannot be changed once booking is created</small>
				<?php else: ?>
					<!-- NEW MODE: Customer selectable with autocomplete -->
					<div class="input-group">
						<input type="text" name="customer_name" id="customer_name" 
							   class="form-control" 
							   placeholder="Search or add customer..."
							   value="<?php echo isset($customer_name) ? $customer_name : ''; ?>"
							   required/>
						<input type="hidden" name="customer_id" id="customer_id" 
							   value="<?php echo $booking_info->customer_id; ?>"/>
						<span class="input-group-btn">
							<button type="button" class="btn btn-primary" id="quick_add_customer">
								<span class="glyphicon glyphicon-plus"></span> Add
							</button>
						</span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label col-xs-3" for="source">
				<?php echo $this->lang->line('bookings_source'); ?>
				<span class="required">*</span>
			</label>
			<div class="col-xs-8">
				<?php echo form_dropdown('source', $booking_sources, $booking_info->source, 
					'class="form-control" id="source"'); ?>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label col-xs-3" for="booking_datetime">
				<?php echo $this->lang->line('bookings_date_time'); ?>
				<span class="required">*</span>
			</label>
			<div class="col-xs-8">
				<input type="datetime-local" name="booking_datetime" id="booking_datetime" 
					   class="form-control"
					   value="<?php echo $booking_info->booking_datetime ? date('Y-m-d\TH:i', strtotime($booking_info->booking_datetime)) : ''; ?>"
					   <?php if(!$booking_info->booking_id || $booking_info->booking_id == -1): ?>
					   min="<?php echo date('Y-m-d\TH:i'); ?>"
					   <?php endif; ?>
					   required/>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label col-xs-3">
				<?php echo $this->lang->line('bookings_services'); ?>
				<span class="required">*</span>
			</label>
			<div class="col-xs-8">
				<div id="items_container">
					<?php if(!empty($booking_items)): ?>
						<?php foreach($booking_items as $index => $item): ?>
						<div class="input-group" style="margin-bottom: 10px;">
							<input type="text" class="form-control item-search" 
								   placeholder="<?php echo $this->lang->line('bookings_select_service'); ?>"
								   value="<?php echo $item->name; ?>"/>
							<input type="hidden" name="item_ids[]" value="<?php echo $item->item_id; ?>"/>
							<span class="input-group-addon" style="padding: 0; border: 0; background: transparent;">
								<input type="number" name="quantities[]" class="form-control" 
									   value="<?php echo $item->quantity; ?>" 
									   min="1" placeholder="Qty" style="width: 80px; border-left: 0;"/>
							</span>
							<span class="input-group-btn">
								<button type="button" class="btn btn-danger remove-item">
									<span class="glyphicon glyphicon-remove"></span>
								</button>
							</span>
						</div>
						<?php endforeach; ?>
					<?php else: ?>
						<div class="input-group" style="margin-bottom: 10px;">
							<input type="text" class="form-control item-search" 
								   placeholder="<?php echo $this->lang->line('bookings_select_service'); ?>"/>
							<input type="hidden" name="item_ids[]" value=""/>
							<span class="input-group-addon" style="padding: 0; border: 0; background: transparent;">
								<input type="number" name="quantities[]" class="form-control" 
									   value="1" min="1" placeholder="Qty" style="width: 80px; border-left: 0;"/>
							</span>
							<span class="input-group-btn">
								<button type="button" class="btn btn-danger remove-item">
									<span class="glyphicon glyphicon-remove"></span>
								</button>
							</span>
						</div>
					<?php endif; ?>
				</div>
				<button type="button" class="btn btn-sm btn-success" id="add_item">
					<span class="glyphicon glyphicon-plus"></span> <?php echo $this->lang->line('bookings_add_item'); ?>
				</button>
				<div style="margin-top: 10px;">
					<div style="font-weight: bold; margin-bottom: 5px;">
						<?php echo $this->lang->line('bookings_total_duration'); ?>: <span id="duration_value">0</span> <?php echo $this->lang->line('bookings_minutes'); ?>
					</div>
					<div style="font-weight: bold; color: #28a745;">
						Total Price: <span id="total_price">0.00</span>
					</div>
				</div>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label col-xs-3" for="employee_ids">
				<?php echo $this->lang->line('bookings_assigned_employees'); ?>
			</label>
			<div class="col-xs-8">
				<select name="employee_ids[]" id="employee_ids" class="form-control" multiple size="5">
					<?php 
					$this->load->model('Employee');
					$employees = $this->Employee->get_all()->result();
					$assigned_employee_ids = array_column($assigned_employees, 'employee_id');
					foreach($employees as $employee): 
					?>
					<option value="<?php echo $employee->person_id; ?>"
						<?php echo in_array($employee->person_id, $assigned_employee_ids) ? 'selected' : ''; ?>>
						<?php echo $employee->first_name . ' ' . $employee->last_name; ?>
					</option>
					<?php endforeach; ?>
				</select>
				<small class="help-block"><?php echo $this->lang->line('common_hold_ctrl_to_select_multiple'); ?></small>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label col-xs-3" for="booking_status">
				<?php echo $this->lang->line('bookings_status'); ?>
			</label>
			<div class="col-xs-8">
				<?php echo form_dropdown('booking_status', $booking_statuses, 
					$booking_info->booking_status ? $booking_info->booking_status : $this->config->item('booking_default_status'), 
					'class="form-control" id="booking_status"'); ?>
			</div>
		</div>

		<div class="form-group">
			<label class="control-label col-xs-3" for="remarks">
				<?php echo $this->lang->line('bookings_remarks'); ?>
			</label>
			<div class="col-xs-8">
				<textarea name="remarks" id="remarks" class="form-control" rows="3"><?php echo $booking_info->remarks; ?></textarea>
			</div>
		</div>

		<input type="hidden" name="booking_id" value="<?php echo $booking_info->booking_id; ?>"/>
	</fieldset>
<?php echo form_close(); ?>



<script type="text/javascript">
// Currency formatting function
function formatCurrency(amount) {
	var currencySymbol = '<?php echo $this->config->item('currency_symbol'); ?>';
	var useThousandsSep = '<?php echo $this->config->item('thousands_separator'); ?>';
	var decimals = <?php echo $this->config->item('currency_decimals'); ?>;
	var currencySide = <?php echo currency_side() ? 'true' : 'false'; ?>;
	
	var thousandsSep = useThousandsSep === '1' ? ',' : '';
	var decimalsSep = '.';
	
	var parts = parseFloat(amount).toFixed(decimals).split('.');
	
	if(thousandsSep) {
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSep);
	}
	
	var formatted = parts.join(decimalsSep);
	
	return currencySide ? formatted + ' ' + currencySymbol : currencySymbol + ' ' + formatted;
}

// Initialize booking form
(function() {
	// Customer autocomplete (only for new bookings)
	<?php if(!$booking_info->booking_id || $booking_info->booking_id == -1): ?>
	$("#customer_name").autocomplete({
		source: '<?php echo site_url("customers/suggest"); ?>',
		minLength: 2,
		select: function(event, ui) {
			$("#customer_name").val(ui.item.label);
			$("#customer_id").val(ui.item.value);
			return false;
		}
	});

	// Quick add customer button
	$("#quick_add_customer").click(function() {
		var customerForm = '<div id="quick_customer_form">' +
			'<div class="form-group">' +
			'<label>First Name <span class="required">*</span></label>' +
			'<input type="text" id="quick_first_name" class="form-control" required/>' +
			'</div>' +
			'<div class="form-group">' +
			'<label>Last Name <span class="required">*</span></label>' +
			'<input type="text" id="quick_last_name" class="form-control" required/>' +
			'</div>' +
			'<div class="form-group">' +
			'<label>Phone Number <span class="required">*</span></label>' +
			'<input type="text" id="quick_phone" class="form-control" required/>' +
			'</div>' +
			'</div>';
		
		BootstrapDialog.show({
			title: 'Add New Customer',
			message: customerForm,
			buttons: [{
				label: 'Cancel',
				action: function(dialog) {
					dialog.close();
				}
			}, {
				label: 'Save',
				cssClass: 'btn-primary',
				action: function(dialog) {
					var firstName = $("#quick_first_name").val();
					var lastName = $("#quick_last_name").val();
					var phone = $("#quick_phone").val();
					
					if(!firstName || !lastName || !phone) {
						alert('Please fill in all required fields');
						return false;
					}
					
					$.ajax({
						url: '<?php echo site_url("bookings/quick_add_customer"); ?>',
						type: 'POST',
						data: {
							first_name: firstName,
							last_name: lastName,
							phone_number: phone
						},
						success: function(response) {
							var resp = JSON.parse(response);
							if(resp.success) {
								$("#customer_id").val(resp.customer_id);
								$("#customer_name").val(firstName + ' ' + lastName);
								dialog.close();
							} else {
								alert(resp.message);
							}
						}
					});
					return false;
				}
			}]
		});
	});
	<?php endif; ?>

	// Item autocomplete
	function initItemAutocomplete(element) {
		$(element).autocomplete({
			source: '<?php echo site_url("bookings/suggest_items"); ?>',
			minLength: 2,
			select: function(event, ui) {
				$(this).val(ui.item.label);
				$(this).next('input[name="item_ids[]"]').val(ui.item.value);
				calculateTotals();
				return false;
			}
		});
	}

	$('.item-search').each(function() {
		initItemAutocomplete(this);
	});

	// Recalculate when quantity changes
	$(document).on('change', 'input[name="quantities[]"]', function() {
		calculateTotals();
	});

	// Add item button
	$("#add_item").click(function() {
		var newItem = '<div class="input-group" style="margin-bottom: 10px;">' +
			'<input type="text" class="form-control item-search" placeholder="<?php echo $this->lang->line('bookings_select_service'); ?>"/>' +
			'<input type="hidden" name="item_ids[]" value=""/>' +
			'<span class="input-group-addon" style="padding: 0; border: 0; background: transparent;">' +
			'<input type="number" name="quantities[]" class="form-control" value="1" min="1" placeholder="Qty" style="width: 80px; border-left: 0;"/>' +
			'</span>' +
			'<span class="input-group-btn">' +
			'<button type="button" class="btn btn-danger remove-item">' +
			'<span class="glyphicon glyphicon-remove"></span>' +
			'</button>' +
			'</span>' +
			'</div>';
		
		$("#items_container").append(newItem);
		initItemAutocomplete($("#items_container .item-search").last());
	});

	// Remove item button
	$(document).on('click', '.remove-item', function() {
		if($("#items_container .input-group").length > 1) {
			$(this).closest('.input-group').remove();
			calculateTotals();
		}
	});

	// Calculate total duration and price
	function calculateTotals() {
		var totalDuration = 0;
		var totalPrice = 0;
		
		$("#items_container .input-group").each(function(index) {
			var itemId = $(this).find('input[name="item_ids[]"]').val();
			var quantity = parseInt($(this).find('input[name="quantities[]"]').val()) || 0;
			
			if(itemId && quantity > 0) {
				$.ajax({
					url: '<?php echo site_url("items/get_info"); ?>/' + itemId,
					async: false,
					dataType: 'json',
					success: function(data) {
						if(data.booking_slot_duration) {
							totalDuration += parseInt(data.booking_slot_duration) * quantity;
						}
						if(data.unit_price) {
							var itemPrice = parseFloat(data.unit_price);
							totalPrice += itemPrice * quantity;
						}
					}
				});
			}
		});
		
		$("#duration_value").text(totalDuration);
		$("#total_price").text(formatCurrency(totalPrice));
	}

	// Form submission handler - prevent validate plugin conflicts
	$("#booking_form").off('submit').on('submit', function(e) {
		e.preventDefault();
		
		// Validate required fields
		var customer_id = $("#customer_id").val();
		var booking_datetime = $("#booking_datetime").val();
		var source = $("#source").val();
		
		if(!customer_id) {
			alert("Customer is required");
			return false;
		}
		
		if(!booking_datetime) {
			alert("Date and time is required");
			return false;
		}
		
		if(!source) {
			alert("Source is required");
			return false;
		}
		
		// Check items
		var hasItems = false;
		$('input[name="item_ids[]"]').each(function() {
			if($(this).val()) {
				hasItems = true;
				return false;
			}
		});

		if(!hasItems) {
			alert("<?php echo $this->lang->line('bookings_items_required'); ?>");
			return false;
		}

		// Disable submit button during submission
		var submitBtn = $(this).find('button[type="submit"]');
		submitBtn.prop('disabled', true);
		
		$.ajax({
			url: $(this).attr('action'),
			type: 'POST',
			data: $(this).serialize(),
			context: this, // Keep form context
			success: function(response) {
				var resp = JSON.parse(response);
				if(resp.success) {
					// Close modal
					$('.modal').modal('hide');
					
					// Refresh calendar if it exists (calendar view)
					if(typeof calendar !== 'undefined') {
						calendar.refetchEvents();
					}
					
					// Refresh table if it exists (list view)
					if(typeof $('#table').bootstrapTable !== 'undefined') {
						$('#table').bootstrapTable('refresh');
					}
					
					// Show success message
					if(typeof $.notify !== 'undefined') {
						$.notify(resp.message, {type: 'success'});
					} else {
						alert(resp.message);
					}
				} else {
					// Show error message but keep modal open for corrections
					alert(resp.message);
					// Re-enable submit button
					submitBtn.prop('disabled', false);
				}
			},
			error: function(xhr, status, error) {
				// Handle AJAX errors but keep modal open
				alert('An error occurred while saving. Please try again.');
				// Re-enable submit button
				submitBtn.prop('disabled', false);
			},
			dataType: 'text'
		});
	});

	// Initialize totals
	setTimeout(function() {
		calculateTotals();
	}, 500);
	
	// Prevent validate plugin from attaching to form
	if(typeof $.fn.validate !== 'undefined') {
		$("#booking_form").validate().destroy();
	}
})();
</script>
