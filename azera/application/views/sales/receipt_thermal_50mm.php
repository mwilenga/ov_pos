<?php
// 50mm Thermal Receipt Template

// Common settings for thermal printer
$font_size = 11; // smaller than 80mm
$max_width = 384; // approx. 42 chars per line

?>
<div id="receipt_wrapper" class="thermal-50mm" style="font-size:<?php echo $font_size; ?>px; max-width:<?php echo $max_width; ?>px; margin:0 auto;">
	<div id="receipt_header">
		<?php
		if($this->config->item('company_logo') != '')
		{
		?>
			<div id="company_name" style="text-align:center; margin-bottom:5px;">
				<img id="image" src="<?php echo base_url('uploads/' . $this->config->item('company_logo')); ?>" alt="company_logo" style="max-width:70%; height:auto;" />
			</div>
		<?php
		}
		?>

		<?php
		if($this->config->item('receipt_show_company_name'))
		{
		?>
			<div id="company_name" style="text-align:center; font-size:1.2em; font-weight:bold;"><?php echo $this->config->item('company'); ?></div>
		<?php
		}
		?>

		<div id="company_address" style="text-align:center; font-size:0.9em;"><?php echo nl2br($this->config->item('address')); ?></div>
		<div id="company_phone" style="text-align:center; font-size:0.9em;"><?php echo $this->config->item('phone'); ?></div>
		<div id="sale_receipt" style="text-align:center; font-size:1.2em; font-weight:bold; margin:10px 0 5px 0;"><?php echo $this->lang->line('sales_receipt'); ?></div>
		<div id="sale_time" style="text-align:center; font-size:0.9em; margin-bottom:5px;"><?php echo $transaction_time ?></div>
	</div>

	<div id="receipt_general_info" style="margin-top:10px; border-top:1px dashed #000; padding-top:5px;">
		<?php
		if(isset($customer))
		{
		?>
			<div id="customer" style="font-size:0.9em;"><?php echo $this->lang->line('customers_customer').": ".$customer; ?></div>
		<?php
		}
		?>

		<div id="sale_id" style="font-size:0.9em;"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></div>

		<?php
		if(!empty($invoice_number))
		{
		?>
			<div id="invoice_number" style="font-size:0.9em;"><?php echo $this->lang->line('sales_invoice_number').": ".$invoice_number; ?></div>
		<?php
		}
		?>

		<div id="employee" style="font-size:0.9em;"><?php echo $this->lang->line('employees_employee').": ".$employee; ?></div>
	</div>

	<div style="clear:both; height:5px; border-top:1px dashed #000; margin-top:5px;"></div>

	<!-- Simplified table for narrow receipt -->
	<table id="receipt_items" style="width:100%; border-collapse:collapse;">
		<!-- Item headers -->
		<tr style="border-bottom:1px solid #000; font-weight:bold; font-size:0.9em;">
			<th style="text-align:left; width:100%;" colspan="2"><?php echo $this->lang->line('sales_description_abbrv'); ?></th>
		</tr>
		
		<?php
		foreach($cart as $line=>$item)
		{
			if($item['print_option'] == PRINT_YES)
			{
			?>
				<!-- Item name row -->
				<tr>
					<td colspan="2" style="text-align:left; font-size:0.9em; font-weight:bold;">
						<?php echo ucfirst($item['name'] . ' ' . $item['attribute_values']); ?>
					</td>
				</tr>
				
				<!-- Price, quantity and total in single row -->
				<tr>
					<td style="text-align:left; font-size:0.8em;">
						<?php echo to_currency($item['price']) . ' x ' . to_quantity_decimals($item['quantity']); ?>
					</td>
					<td style="text-align:right; font-size:0.9em;">
						<?php echo to_currency($item[($this->config->item('receipt_show_total_discount') ? 'total' : 'discounted_total')]); ?>
					</td>
				</tr>
				
				<?php
				if($this->config->item('receipt_show_description') && !empty($item['description']))
				{
				?>
					<tr>
						<td colspan="2" style="text-align:left; font-size:0.8em; font-style:italic; padding-left:5px;">
							<?php echo $item['description']; ?>
						</td>
					</tr>
				<?php
				}
				
				if($item['discount'] > 0)
				{
				?>
					<tr>
						<td style="text-align:left; font-size:0.8em;">
							<?php 
							if($item['discount_type'] == FIXED) {
								echo $this->lang->line("sales_discount") . ': ' . to_currency($item['discount']);
							}
							elseif($item['discount_type'] == PERCENT) {
								echo $this->lang->line("sales_discount_included") . ': ' . to_decimals($item['discount']) . '%';
							}	
							?>
						</td>
						<td style="text-align:right; font-size:0.8em;"><?php echo to_currency($item['discounted_total']); ?></td>
					</tr>
				<?php
				}
				// Add a small spacer between items
				?>
				<tr><td colspan="2" style="height:3px;"></td></tr>
				<?php
			}
		}
		?>

		<tr><td colspan="2" style="border-top:1px dashed #000; height:5px;">&nbsp;</td></tr>

		<?php
		if($this->config->item('receipt_show_total_discount') && $discount > 0)
		{
		?>
			<tr>
				<td style="text-align:left; font-size:0.9em;"><?php echo $this->lang->line('sales_sub_total'); ?></td>
				<td style="text-align:right; font-size:0.9em;"><?php echo to_currency($prediscount_subtotal); ?></td>
			</tr>
			<tr>
				<td style="text-align:left; font-size:0.9em;"><?php echo $this->lang->line('sales_customer_discount'); ?></td>
				<td style="text-align:right; font-size:0.9em;"><?php echo to_currency($discount * -1); ?></td>
			</tr>
		<?php
		}
		?>

		<?php
		if($this->config->item('receipt_show_taxes'))
		{
		?>
			<tr>
				<td style="text-align:left; font-size:0.9em;"><?php echo $this->lang->line('sales_sub_total'); ?></td>
				<td style="text-align:right; font-size:0.9em;"><?php echo to_currency($subtotal); ?></td>
			</tr>
			<?php
			foreach($taxes as $tax_group_index=>$tax)
			{
			?>
				<tr>
					<td style="text-align:left; font-size:0.8em;"><?php echo (float)$tax['tax_rate'] . '% ' . $tax['tax_group']; ?></td>
					<td style="text-align:right; font-size:0.8em;"><?php echo to_currency_tax($tax['sale_tax_amount']); ?></td>
				</tr>
			<?php
			}
			?>
		<?php
		}
		?>

		<tr>
			<td style="text-align:left; font-weight:bold; font-size:1em; border-top:1px solid #000; padding-top:5px;"><?php echo $this->lang->line('sales_total'); ?></td>
			<td style="text-align:right; font-weight:bold; font-size:1em; border-top:1px solid #000; padding-top:5px;"><?php echo to_currency($total); ?></td>
		</tr>

		<?php
		$only_sale_check = FALSE;
		$show_giftcard_remainder = FALSE;
		foreach($payments as $payment_id=>$payment)
		{
			$only_sale_check |= $payment['payment_type'] == $this->lang->line('sales_check');
			$splitpayment = explode(':', $payment['payment_type']);
			$show_giftcard_remainder |= $splitpayment[0] == $this->lang->line('sales_giftcard');
		?>
			<tr>
				<td style="text-align:left; font-size:0.9em;"><?php echo $splitpayment[0]; ?> </td>
				<td style="text-align:right; font-size:0.9em;"><?php echo to_currency( $payment['payment_amount'] * -1 ); ?></td>
			</tr>
		<?php
		}
		?>

		<?php
		if(isset($cur_giftcard_value) && $show_giftcard_remainder)
		{
		?>
			<tr>
				<td style="text-align:left; font-size:0.9em;"><?php echo $this->lang->line('sales_giftcard_balance'); ?></td>
				<td style="text-align:right; font-size:0.9em;"><?php echo to_currency($cur_giftcard_value); ?></td>
			</tr>
		<?php
		}
		?>
		<tr>
			<td style="text-align:left; font-weight:bold; font-size:1em;"> <?php echo $this->lang->line($amount_change >= 0 ? ($only_sale_check ? 'sales_check_balance' : 'sales_change_due') : 'sales_amount_due'); ?> </td>
			<td style="text-align:right; font-weight:bold; font-size:1em;"><?php echo to_currency($amount_change); ?></td>
		</tr>
	</table>

	<div style="margin-top:10px; text-align:center; border-top:1px dashed #000; padding-top:5px;">
		<div id="sale_return_policy" style="font-size:0.8em; text-align:center;">
			<?php echo nl2br($this->config->item('return_policy')); ?>
		</div>
		
		<div id="barcode" style="margin-top:10px; text-align:center;">
			<img src='data:image/png;base64,<?php echo $barcode; ?>' style="max-width:80%; height:auto;"/><br>
			<span style="font-size:0.8em;"><?php echo $sale_id; ?></span>
		</div>
		
		<div style="font-size:0.8em; margin-top:5px;">
			<?php echo $this->lang->line('sales_thank_you'); ?>
		</div>

		<div style="font-size:0.9em; margin-top:10px; font-weight:bold;">
			<?php echo $this->lang->line('common_powered_by'); ?>
		</div>
	</div>
</div>
