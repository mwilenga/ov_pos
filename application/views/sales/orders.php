<style>
@media (min-width: 768px)
{
	.modal-dlg .modal-dialog
	{
		width: 750px !important;
	}
}
</style>
<table id="orders_table" class="table table-striped table-hover">
	<thead>
		<tr bgcolor="#CCC">
			<th><?php echo $this->lang->line('sales_order_id'); ?></th>
			<th><?php echo $this->lang->line('sales_date'); ?></th>
			<th><?php echo $this->lang->line('sales_customer'); ?></th>
			<th><?php echo $this->lang->line('sales_employee'); ?></th>
			<th><?php echo $this->lang->line('sales_comments'); ?></th>
			<th><?php echo $this->lang->line('sales_unsuspend_and_delete'); ?></th>
		</tr>
	</thead>
	<tbody>
		<?php
		foreach($orders as $order)
		{
		?>
			<tr>
				<td>
					<?php echo $order['sales_order_number'] ? $order['sales_order_number'] : $order['sale_id']; ?>
				</td>
				<td><?php echo date($this->config->item('dateformat'), strtotime($order['sale_time'])); ?></td>
				<td>
					<?php
					if(isset($order['customer_id']))
					{
						$customer = $this->Customer->get_info($order['customer_id']);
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
					if(isset($order['employee_id']))
					{
						$employee = $this->Employee->get_info($order['employee_id']);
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
				<td><?php echo $order['comment']; ?></td>
				<td>
					<?php echo form_open('sales/unsuspend'); ?>
						<?php echo form_hidden('suspended_sale_id', $order['sale_id']); ?>
						<input type="submit" name="submit" value="<?php echo $this->lang->line('sales_process_order'); ?>" id="submit" class="btn btn-primary btn-xs pull-right">
					<?php echo form_close(); ?>
				</td>
			</tr>
		<?php
		}
		?>
	</tbody>
</table>
