<style>
@media (min-width: 768px)
{
	.modal-dlg .modal-dialog
	{
		width: 750px !important;
	}
}
</style>
<table id="suspended_sales_table" class="table table-striped table-hover">
	<thead>
		<tr bgcolor="#CCC">
			<th><?php echo $this->lang->line('sales_suspended_doc_id'); ?></th>
			<th><?php echo $this->lang->line('sales_date'); ?></th>
			<?php
			if($this->config->item('resource_enable') == TRUE)
			{
			?>
				<th><?php echo $this->lang->line('sales_table'); ?></th>
			<?php
			}
			?>
			<th><?php echo $this->lang->line('sales_customer'); ?></th>
			<th><?php echo $this->lang->line('sales_employee'); ?></th>
			<th><?php echo $this->lang->line('sales_comments'); ?></th>
			<th><?php echo $this->lang->line('sales_unsuspend_and_delete'); ?></th>
		</tr>
	</thead>
	<tbody>
		<?php
		foreach($suspended_sales as $suspended_sale)
		{
		?>
			<tr>
				<td><?php echo $suspended_sale['doc_id']; ?></td>
				<td><?php echo date($this->config->item('dateformat'), strtotime($suspended_sale['sale_time'])); ?></td>
				<?php
				if($this->config->item('resource_enable') == TRUE)
				{
					$this->load->model('Resource');
				?>
					<td><?php echo $this->Resource->get_name($suspended_sale['resource_id'] ?? null); ?></td>
				<?php
				}
				?>
				<td>
					<?php
					if(isset($suspended_sale['customer_id']))
					{
						$customer = $this->Customer->get_info($suspended_sale['customer_id']);
						echo $customer->first_name . ' ' . $customer->last_name;
					}
					else
					{
					?>
						&nbsp;
					<?php
					}
					?>
				</td>
				<td>
					<?php
					if(isset($suspended_sale['employee_id']))
					{
						$employee = $this->Employee->get_info($suspended_sale['employee_id']);
						echo $employee->first_name . ' ' . $employee->last_name;
					}
					else
					{
					?>
						&nbsp;
					<?php
					}
					?>
				</td>
				<td><?php echo $suspended_sale['comment']; ?></td>
				<td>
					<?php 
					// Add debug information
					log_message('debug', 'SUSPEND_VIEW - Adding direct link for sale_id: ' . $suspended_sale['sale_id']);
					// Create direct link instead of form to avoid form submission issues
					$url = site_url('sales/unsuspend/' . $suspended_sale['sale_id']);
					?>
					<a href="<?php echo $url; ?>" class="btn btn-primary btn-xs pull-right">
						<?php echo $this->lang->line('sales_unsuspend'); ?>
					</a>
				</td>
			</tr>
		<?php
		}
		?>
	</tbody>
</table>

<script>
$(document).ready(function() {
    // Add debug for form submission
    $('.unsuspend-form').on('submit', function(e) {
        // Get the suspended_sale_id
        var sale_id = $(this).find('input[name="suspended_sale_id"]').val();
        console.log('Submitting unsuspend form for sale_id: ' + sale_id);
        
        // Log the form data
        var formData = $(this).serialize();
        console.log('Form data: ' + formData);
        
        // Allow the form to submit normally
        return true;
    });
});
</script>
