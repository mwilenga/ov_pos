<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<ul id="error_message_box" class="error_message_box"></ul>

<?php echo form_open('customers/save_groups', array('id'=>'customer_groups_form', 'class'=>'form-horizontal')); ?>
	<fieldset id="customer_groups">
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_customer'), 'customer', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<p class="form-control-static"><?php echo $customer_info->first_name . ' ' . $customer_info->last_name; ?></p>
				<?php echo form_hidden('customer_id', $customer_id); ?>
			</div>
		</div>
		
		<div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('common_groups'), 'groups', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<div class="form-group table-responsive">
					<table class="table table-striped table-hover">
						<thead>
							<tr>
								<th><?php echo $this->lang->line('common_name'); ?></th>
								<th class="text-center"><?php echo $this->lang->line('common_member'); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$customer_group_ids = array();
							foreach($customer_groups->result() as $group) {
								$customer_group_ids[] = $group->group_id;
							}
							
							foreach($groups->result() as $group): ?>
								<tr>
									<td><?php echo $group->name; ?></td>
									<td class="text-center">
										<?php echo form_checkbox(
												array(
													'name' => 'groups[]',
													'id' => 'group_' . $group->group_id,
													'value' => $group->group_id,
													'checked' => in_array($group->group_id, $customer_group_ids)
												)
											); 
										?>
									</td>
								</tr>
							<?php endforeach; ?>
							
							<?php if(count($groups->result()) == 0): ?>
								<tr>
									<td colspan="2" class="text-center">
										<i><?php echo $this->lang->line('common_no_groups_available'); ?></i>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</fieldset>
<?php echo form_close(); ?>

<script type="text/javascript">
$(document).ready(function() 
{
	$('#customer_groups_form').validate($.extend(form_support.handler, {
		submitHandler: function(form) {
			$(form).ajaxSubmit({
				success: function(response) {
					dialog_support.hide();
					table_support.handle_submit('<?php echo site_url('customers'); ?>', response);
				},
				dataType: 'json'
			});
		}
	}));
});
</script>
