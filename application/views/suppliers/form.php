<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<ul id="error_message_box" class="error_message_box"></ul>

<?php echo form_open($controller_name . '/save/' . $person_info->person_id, array('id'=>'supplier_form', 'class'=>'form-horizontal')); ?>
	<ul class="nav nav-tabs nav-justified" data-tabs="tabs">
		<li class="active" role="presentation">
			<a data-toggle="tab" href="#supplier_basic_info"><?php echo $this->lang->line("suppliers_basic_information"); ?></a>
		</li>
		<li role="presentation">
			<a data-toggle="tab" href="#supplier_groups_info"><?php echo $this->lang->line("common_groups"); ?></a>
		</li>
	</ul>

	<div class="tab-content">
		<div class="tab-pane active" id="supplier_basic_info">
			<fieldset>
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('suppliers_company_name'), 'company_name', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'company_name',
					'id'=>'company_name_input',
					'class'=>'form-control input-sm',
					'value'=>$person_info->company_name)
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('suppliers_category'), 'category', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-6'>
				<?php echo form_dropdown('category', $categories, $person_info->category, array('class'=>'form-control', 'id'=>'category'));?>
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label($this->lang->line('suppliers_agency_name'), 'agency_name', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'agency_name',
					'id'=>'agency_name_input',
					'class'=>'form-control input-sm',
					'value'=>$person_info->agency_name)
					);?>
			</div>
		</div>

		<?php $this->load->view("people/form_basic_info"); ?>

		<div class="form-group form-group-sm">	
			<?php echo form_label($this->lang->line('suppliers_account_number'), 'account_number', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'account_number',
					'id'=>'account_number',
					'class'=>'form-control input-sm',
					'value'=>$person_info->account_number)
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('suppliers_tax_id'), 'tax_id', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
						'name'=>'tax_id',
						'id'=>'tax_id',
						'class'=>'form-control input-sm',
						'value'=>$person_info->tax_id)
				);?>
			</div>
		</div>
			</fieldset>
		</div>

		<div class="tab-pane" id="supplier_groups_info">
			<fieldset>
				<div class="form-group form-group-sm" style="margin-top: 20px; margin-bottom: 20px;">
					<?php echo form_label($this->lang->line('common_groups'), 'supplier_groups', array('class'=>'control-label col-xs-3')); ?>
					<div class='col-xs-8'>
						<select name="supplier_groups[]" id="supplier_groups" class="form-control selectpicker" multiple data-live-search="true" data-actions-box="true" data-size="8" data-dropdown-align-right="auto">
							<?php 
							// Display all available supplier groups
							foreach($supplier_groups as $group_id => $group_name): ?>
								<option value="<?php echo $group_id; ?>" <?php echo in_array($group_id, $selected_groups) ? 'selected="selected"' : ''; ?>>
									<?php echo $group_name; ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
			</fieldset>
		</div>
	</div>
<?php echo form_close(); ?>

<style type="text/css">
.bootstrap-select > .dropdown-menu {
	max-height: 300px !important;
	margin-bottom: 20px !important;
}

.bootstrap-select > .dropdown-toggle {
	height: auto;
	min-height: 34px;
	padding: 6px 12px;
}

.dropdown-menu > li > a {
	padding: 8px 20px;
}

.bootstrap-select.open {
	z-index: 9999 !important;
}

.bootstrap-select.btn-group .dropdown-menu {
	padding-bottom: 15px !important;
	margin-top: 0 !important;
}

.modal-body .tab-content {
	padding-bottom: 50px !important;
	min-height: 250px;
}

/* Adjust the dropdown container position */
.bootstrap-select.btn-group {
	margin-bottom: 30px !important;
}

/* Ensure dropdown is fully visible */
.dropdown-menu {
	bottom: auto !important;
	margin-bottom: 30px !important;
}
</style>

<script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{
	// Initialize tabs
	$('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
		// Refresh selectpicker when its tab is activated to fix positioning
		if ($(e.target).attr('href') === '#supplier_groups_info') {
			$('#supplier_groups').selectpicker('refresh');
		}
	});
	
	// Initialize the bootstrap selectpicker with custom options
	$('.selectpicker').selectpicker({
		dropupAuto: false,
		size: 10,
		liveSearch: true,
		container: 'body',
		mobile: false
	});
	
	// Fix dropdown positioning on modal
	$('.selectpicker').on('shown.bs.select', function() {
		var dropdownMenu = $(this).parent().find('.dropdown-menu');
		dropdownMenu.css('bottom', 'auto');
		dropdownMenu.css('max-height', '300px');
		dropdownMenu.css('margin-bottom', '30px');
		dropdownMenu.css('z-index', '9999');
	});

	$('#supplier_form').validate($.extend({
		submitHandler: function(form) {
			$(form).ajaxSubmit({
				success: function(response)
				{
					dialog_support.hide();
					table_support.handle_submit("<?php echo site_url($controller_name); ?>", response);
				},
				dataType: 'json'
			});
		},

		errorLabelContainer: '#error_message_box',
 
		rules:
		{
			company_name: 'required',
			first_name: 'required',
			last_name: 'required',
			email: 'email'
   		},

		messages: 
		{
			company_name: "<?php echo $this->lang->line('suppliers_company_name_required'); ?>",
			first_name: "<?php echo $this->lang->line('common_first_name_required'); ?>",
			last_name: "<?php echo $this->lang->line('common_last_name_required'); ?>",
			email: "<?php echo $this->lang->line('common_email_invalid_format'); ?>"
		}
	}, form_support.error));
});
</script>
