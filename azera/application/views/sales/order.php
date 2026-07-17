<?php $this->load->view("partial/header_print"); ?>

<style>
    @media print {
        .sidebar-container, .wrapper.wrapper-with-sidebar .topbar {
            display: none !important;
        }

        .wrapper.wrapper-with-sidebar .container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
    }
</style>

<?php
if (isset($error_message))
{
	echo "<div class='alert alert-dismissible alert-danger'>".$error_message."</div>";
	exit;
}
?>

<?php if(!empty($customer_email)): ?>
	<script type="text/javascript">
		$(document).ready(function()
		{
			var send_email = function()
			{
				$.get('<?php echo site_url() . "/sales/send_pdf/" . $sale_id_num . "/order"; ?>',
					function(response)
					{
						$.notify( { message: response.message }, { type: response.success ? 'success' : 'danger'} )
					}, 'json'
				);
			};

			$("#show_email_button").click(send_email);

			<?php if(!empty($email_receipt)): ?>
			send_email();
			<?php endif; ?>
		});
	</script>
<?php endif; ?>

<?php $this->load->view('partial/print_receipt', array('print_after_sale'=>$print_after_sale, 'selected_printer'=>'invoice_printer')); ?>

<style>
	.floating-buttons {
		position: fixed;
		top: 30px;
		right: 20px;
		z-index: 1000;
		display: flex;
		flex-direction: column;
		gap: 10px;
	}
	
	.floating-buttons .btn {
		width: 100%;
		text-align: left;
	}
	
	@media print {
		.floating-buttons {
			display: none !important;
		}
	}
</style>

<div class="print_hide floating-buttons" id="control_buttons">
	<a href="javascript:printdoc();"><div class="btn btn-info btn-sm", id="show_print_button"><?php echo '<span class="glyphicon glyphicon-print">&nbsp</span>' . $this->lang->line('common_print'); ?></div></a>
	<?php echo anchor("sales", '<span class="glyphicon glyphicon-shopping-cart">&nbsp</span>' . $this->lang->line('sales_register'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_sales_button')); ?>
	<?php echo anchor("sales/discard_suspended_sale", '<span class="glyphicon glyphicon-remove">&nbsp</span>' . $this->lang->line('sales_discard'), array('class'=>'btn btn-danger btn-sm', 'id'=>'discard_order_button')); ?>
	<?php if(isset($customer_email) && !empty($customer_email)): ?>
		<a href="javascript:void(0);"><div class="btn btn-info btn-sm", id="show_email_button"><?php echo '<span class="glyphicon glyphicon-envelope">&nbsp</span>' . $this->lang->line('sales_send_order'); ?></div></a>
	<?php endif; ?>
</div>

<style>
    /* Professional Order Template Styling - For both screen and print */
    #page-wrap {
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        margin: 0 auto;
        max-width: 800px;
        padding: 15px;
        background-color: white;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        position: relative;
    }
    
    .green-top-bar {
        height: 10px;
        background-color: #009688; /* Teal/green color */
        width: 100%;
        margin-bottom: 30px;
    }
    
    .order-header {
        text-align: right;
        margin: 0 30px 40px -88px;
        font-size: 32px;
        font-weight: bold;
    }
    
    .company-customer-container {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        gap: 20px;
    }
    
    .company-box {
        flex: 1;
    }
    
    .order-customer-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .info-box {
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .info-box-title {
        background-color: #7c54a2;
        color: white;
        padding: 10px;
        font-weight: bold;
        font-size: 15px;
    }
    
    .info-box-content {
        padding: 15px;
        background-color: #f9f9f9;
    }
    
    .company-logo {
        text-align: left;
        margin-bottom: 15px;
    }
    
    .company-logo img {
        max-height: 80px;
    }
    
    .logo-container {
        margin-bottom: 10px;
        text-align: left;
    }
    
    .logo-container img {
        max-width: 140px;
        max-height: 60px;
        height: auto;
    }
    
    .company-details {
        font-size: 13px;
        color: #555;
    }
    
    .customer-info-box {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        background-color: #f9f9f9;
        padding: 15px;
        border: 2px solid #333;
        border-radius: 15px;
        border-color: #f9f9f9;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    
    .info-row:last-child {
        margin-bottom: 0;
    }
    
    .label {
        color: #555;
        font-weight: bold;
    }
    
    .value {
        text-align: right;
    }
    
    .items-section {
        margin-bottom: 30px;
    }
    
    .items-header {
        display: flex;
        border-bottom: 1px solid #ddd;
        padding: 10px 0;
        font-weight: bold;
    }
    
    .item-description-header {
        flex: 3;
    }
    
    .item-qty-header, .item-rate-header, .item-amount-header {
        flex: 1;
        text-align: right;
    }
    
    .items-list {
        margin-top: 5px;
    }
    
    .item-row {
        display: flex;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    
    .item-description {
        flex: 3;
    }
    
    .item-qty, .item-rate, .item-amount {
        flex: 1;
        text-align: right;
    }
    
    .item-description-text {
        font-size: 0.9em;
        color: #777;
        margin-top: 5px;
    }
    
    .text-right {
        text-align: right;
    }
    
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .items-table th {
        background-color: #009688;
        color: white;
        text-align: left;
        padding: 12px 10px;
        font-weight: 500;
    }
    
    .items-table th.text-right {
        text-align: right;
    }
    
    .items-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }
    
    .items-table td.text-right {
        text-align: right;
    }
    
    .items-table .item-description {
        font-size: 12px;
        color: #777;
        margin-top: 4px;
    }
    
    .totals-section {
        width: 40%;
        margin-left: auto;
        margin-bottom: 30px;
    }
    
    .totals-table {
        width: 100%;
    }
    
    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 14px;
    }
    
    .total-label {
        color: #555;
        font-weight: normal;
    }
    
    .total-value {
        text-align: right;
        font-weight: 500;
    }
    
    .grand-total {
        font-weight: bold;
        font-size: 16px;
        border-top: 1px solid #ddd;
        padding-top: 12px;
        margin-top: 8px;
    }
    
    .payment-row {
        color: #009688;
    }
    
    .balance-row {
        font-weight: bold;
        margin-top: 5px;
    }
    
    .footer {
        margin-top: 40px;
        border-top: 1px solid #eee;
        padding-top: 20px;
        text-align: center;
        font-size: 0.9em;
        color: #666;
    }
    
    .footer a {
        color: #333;
        text-decoration: none;
    }
        
    /* Barcode Section */
    .barcode-section {
        text-align: center;
        margin: 30px 0;
    }
    
    .barcode-container {
        margin-bottom: 5px;
    }
    
    .barcode-text {
        color: #3388dd;
        font-size: 0.9em;
    }
    
    .comments-section {
        margin-bottom: 20px;
    }
    
    @media print {
        body {
            margin: 0;
            padding: 0;
            background-color: #fff;
        }
        
        #page-wrap {
            margin: 0;
            padding: 0;
            box-shadow: none;
        }
        
        .print_hide, #control_buttons, #header, .sidebar, #sidebar, .navbar, 
        .dropdown, #footer, .bootstrap-datetimepicker-widget, 
        nav, #mainMenu, .menu, .action-buttons, .btn, .non-printable, 
        .left-bar, .headbar {
            display: none !important;
        }
        
        .content, .content-area, #page-wrap, #content {
            margin: 0 !important;
            padding: 0 !important;
            left: 0 !important;
            width: 100% !important;
            top: 0 !important;
            position: relative !important;
        }
    }
    
    .comments-title {
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .comments-content {
        color: #555;
    }
    
    .payment-message {
        font-size: 13px;
        color: #555;
        margin-bottom: 15px;
    }
    
    .return-policy {
        font-size: 13px;
        color: #555;
        margin-top: 10px;
    }
    
    .barcode-container {
        margin-top: 20px;
        text-align: center;
    }
    
    .barcode img {
        max-width: 250px;
    }
    
    /* Print-specific styles */
    @media print {
        body {
            margin: 0;
            padding: 0;
            background-color: #fff;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }
        
        #page-wrap {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
            box-shadow: none;
        }
        
        .print_hide {
            display: none !important;
        }
        
        .green-top-bar {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
            background-color: #009688 !important;
            color: white !important;
            height: 10px !important;
            margin-bottom: 20px !important;
            display: block !important;
        }
        
        .items-table th {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
            background-color: #009688 !important;
            color: white !important;
        }
        
        .items-section {
            page-break-inside: avoid;
        }
        
        .customer-info-box,
        .header-section,
        .totals-section,
        .footer {
            display: flex !important;
            page-break-inside: avoid;
        }
        
        .barcode-container img {
            max-width: 100%;
            height: auto;
        }
        
        /* Ensure everything renders at full size */
        html, body {
            width: 100%;
            height: 100%;
            overflow: visible;
            font-size: 12pt;
        }
        
        /* Fix text color for all elements to ensure visibility */
        .customer-column,
        .details-column,
        .total-label,
        .total-value,
        .comments-content,
        .return-policy {
            color: #000 !important;
        }
        
        /* Improve table borders for better print clarity */
        .items-table td {
            border-bottom: 1px solid #ccc !important;
        }
        
        /* Ensure grand total row stands out */
        .grand-total {
            font-weight: bold !important;
            font-size: 14pt !important;
            border-top: 1px solid #000 !important;
            padding-top: 8px !important;
        }
    }

    
    .footer-text {
        flex: 2;
        font-size: 12px;
        color: #555;
    }
    
    .footer-barcode {
        flex: 1;
        text-align: right;
    }
    
    .footer-barcode img {
        max-width: 100%;
        height: auto;
    }
    
    .green-top-bar {
        background-color: #7c54a2;
        height: 10px;
        margin-bottom: 20px;
    }
    
    .content-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background-color: #fff;
        /* border: 1px solid #ddd;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); */
    }
    
    .header-section {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    
    .company-info {
        flex: 1;
    }
    
    .logo-placeholder {
        text-align: center;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 5px;
    }
    
    .logo-text {
        font-size: 24px;
        font-weight: bold;
    }
    
    .company-details {
        font-size: 13px;
        color: #555;
    }
    
    .company-contact {
        margin-top: 20px;
    }
    
    .label {
        font-weight: bold;
        margin-right: 10px;
    }
    
    
    .order-info-section {
        margin-bottom: 20px;
    }
    
    
    .customer-column {
        flex: 1;
        margin-right: 20px;
    }
    
    .column-header {
        font-weight: bold;
        margin-bottom: 5px;
        font-size: 12px;
    }
    
    .company-name {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .customer-name {
        margin-bottom: 5px;
    }
    
    .customer-address {
        margin-bottom: 5px;
    }
    
    .customer-city-state {
        margin-bottom: 5px;
    }
    
    .customer-country {
        margin-bottom: 5px;
    }
    
    .details-column {
        flex: 1;
    }
    
    .order-number {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .order-date {
        margin-bottom: 10px;
    }
    
    .order-amount {
        margin-bottom: 10px;
    }
    
    .company-info-container {
        display: flex;
        justify-content: space-between;
        width: 100%;
    }
    
    .company-contact {
        text-align: right;
        font-size: 13px;
        color: #555;
        padding-top: 5px;
    }
    
    .company-contact .label {
        font-weight: 600;
        margin-right: 5px;
    }
</style>

<div id="page-wrap">
    <div class="green-top-bar"></div>
    
    <div class="content-container">
        <!-- Company Logo and Info - Top Left -->
        <div class="header-section">
            <div class="company-info">
                <?php if($this->config->item('company_logo') != ''): ?>
                    <div class="logo-container">
                        <img id="image" src="<?php echo base_url('uploads/' . $this->config->item('company_logo')); ?>" alt="company_logo" />
                    </div>
                <?php else: ?>
                    <div class="logo-placeholder">
                        <div>Replace with</div>
                        <div class="logo-text">LOGO</div>
                    </div>
                <?php endif; ?>
                
                <div class="company-info-container">
                    <div class="company-details">
                        <?php if($this->config->item('company') != ''): ?>
                            <div class="company-name"><?php echo $this->config->item('company'); ?></div>
                        <?php else: ?>
                            <div>Enter company name</div>
                        <?php endif; ?>
                        
                        <?php if($this->config->item('address') != ''): ?>
                            <div><?php echo nl2br($this->config->item('address')); ?></div>
                        <?php else: ?>
                            <div>Address</div>
                        <?php endif; ?>
                        
                        <?php 
                        $city = $this->config->item('city');
                        $state = $this->config->item('state');
                        $zip = $this->config->item('zip');
                        $location_parts = [];
                        
                        if(!empty($city)) $location_parts[] = $city;
                        if(!empty($state)) $location_parts[] = $state;
                        if(!empty($zip)) $location_parts[] = $zip;
                        
                        if(!empty($location_parts)): ?>
                        <div class="city-state-zip">
                            <?php echo implode(', ', $location_parts); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($this->config->item('country'))): ?>
                        <div class="country">
                            <?php echo $this->config->item('country'); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="company-contact">
                        <?php if(!empty($this->config->item('phone'))): ?>
                        <div>
                            
                            <?php echo $this->config->item('phone'); ?>
                            <span class="glyphicon glyphicon-earphone"></span>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($this->config->item('email'))): ?>
                        <div>
                            
                            <?php echo $this->config->item('email'); ?>
                            <span class="glyphicon glyphicon-envelope"></span>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($this->config->item('website'))): ?>
                        <div>
                            
                            <?php echo $this->config->item('website'); ?>
                            <span class="glyphicon glyphicon-globe"></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Order Title - Top Right -->
            <div class="order-header">
                Order
            </div>
        </div>
        
        <!-- Customer and Order Details -->
        <div class="order-info-section">
            <div class="customer-info-box">
                <div class="customer-column">
                    <div class="column-header">Customer:</div>
                    <?php if(!empty($customer)): ?>
                    <div class="company-name">
                        <?php echo $customer; ?>
                    </div>
                    <?php endif; ?>
                    <?php if(isset($first_name) || isset($last_name)): ?>
                    <div class="customer-name">
                        <?php echo ($first_name ?? '') . ' ' . ($last_name ?? ''); ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($customer_address)): ?>
                    <div class="customer-address">
                        <?php echo $customer_address; ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($customer_location)): ?>
                    <div class="customer-city-state">
                        <?php echo $customer_location; ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($customer_email)): ?>
                    <div class="customer-email">
                        <?php echo $customer_email; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="customer-column">
                    <div class="column-header">Ship to</div>
                    <?php if(!empty($customer)): ?>
                    <div class="company-name">
                        <?php echo $customer; ?>
                    </div>
                    <?php endif; ?>
                    <?php if(isset($first_name) || isset($last_name)): ?>
                    <div class="customer-name">
                        <?php echo ($first_name ?? '') . ' ' . ($last_name ?? ''); ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($customer_address)): ?>
                    <div class="customer-address">
                        <?php echo $customer_address; ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($customer_location)): ?>
                    <div class="customer-city-state">
                        <?php echo $customer_location; ?>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($customer_phone)): ?>
                    <div class="customer-phone">
                        <?php echo $this->lang->line('sales_phone') . ': ' . $customer_phone; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="details-column">
                    <div class="column-header">Order Details</div>
                    <div class="order-number">
                        <?php echo $this->lang->line('sales_order') . ' #' . (isset($sale_id) ? $sale_id : $order_number); ?>
                    </div>
                    <div class="order-date">
                        <?php echo $this->lang->line('common_date') . ': ' . $transaction_date; ?>
                    </div>
                    <div class="order-amount">
                        <?php echo $this->lang->line('sales_amount_due') . ': ' . to_currency($total); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Section - Minimalist Style -->
        <div class="items-section">
            <div class="items-header">
                <div class="item-description-header">Description</div>
                <div class="item-qty-header">Qty</div>
                <div class="item-rate-header">Rate</div>
                <div class="item-amount-header">Amount</div>
            </div>
            
            <div class="items-list">
                <?php $subtotal = 0; ?>
                <?php if(!empty($cart)): ?>
                    <?php foreach($cart as $line=>$item): ?>
                        <?php if($item['print_option'] == PRINT_YES): ?>
                            <div class="item-row">
                                <div class="item-description">
                                    <?php echo $item['name']; ?>
                                    <?php if($item['is_serialized'] || $item['allow_alt_description'] && !empty($item['description'])): ?>
                                        <div class="item-description-text"><?php echo $item['description']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="item-qty"><?php echo to_quantity_decimals($item['quantity']); ?></div>
                                <div class="item-rate"><?php echo to_currency($item['price']); ?></div>
                                <div class="item-amount"><?php echo to_currency($item['discounted_total']); ?></div>
                            </div>
                            <?php $subtotal += $item['discounted_total']; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="item-row">
                        <div class="item-description">Enter your product or service description</div>
                        <div class="item-qty">0</div>
                        <div class="item-rate">0</div>
                        <div class="item-amount">$0.00</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

		<!-- Totals Section -->
		<div class="totals-section">
			<div class="totals-table">
				<div class="total-row">
					<div class="total-label">Subtotal</div>
					<div class="total-value"><?php echo to_currency($subtotal); ?></div>
				</div>
				
				<?php foreach($taxes as $tax_group_index=>$tax): ?>
					<div class="total-row">
						<div class="total-label"><?php echo (float)$tax['tax_rate'] . '% ' . $tax['tax_group']; ?></div>
						<div class="total-value"><?php echo to_currency_tax($tax['sale_tax_amount']); ?></div>
					</div>
				<?php endforeach; ?>
				
				<!-- Discount Row if applicable -->
				<?php if($discount > 0): ?>
					<div class="total-row">
						<div class="total-label"><?php echo $this->lang->line('sales_customer_discount'); ?></div>
						<div class="total-value"><?php echo to_currency($discount * -1); ?></div>
					</div>
				<?php endif; ?>
				
				<div class="total-row grand-total">
					<div class="total-label"><?php echo $this->lang->line('sales_total'); ?></div>
					<div class="total-value"><?php echo to_currency($total); ?></div>
				</div>

				<?php
				$only_sale_check = FALSE;
				$show_giftcard_remainder = FALSE;
				
				if(!empty($payments)):
					foreach($payments as $payment_id=>$payment):
						$only_sale_check |= $payment['payment_type'] == $this->lang->line('sales_check');
						$splitpayment = explode(':', $payment['payment_type']);
						$show_giftcard_remainder |= $splitpayment[0] == $this->lang->line('sales_giftcard');
						?>
						<div class="total-row payment-row">
							<div class="total-label"><?php echo $splitpayment[0]; ?></div>
							<div class="total-value"><?php echo to_currency($payment['payment_amount'] * -1); ?></div>
						</div>
					<?php endforeach; ?>

					<?php if(isset($cur_giftcard_value) && $show_giftcard_remainder): ?>
						<div class="total-row">
							<div class="total-label"><?php echo $this->lang->line('sales_giftcard_balance'); ?></div>
							<div class="total-value"><?php echo to_currency($cur_giftcard_value); ?></div>
						</div>
					<?php endif; ?>

					<div class="total-row balance-row">
						<div class="total-label"><?php echo $this->lang->line($amount_change >= 0 ? ($only_sale_check ? 'sales_check_balance' : 'sales_change_due') : 'sales_amount_due'); ?></div>
						<div class="total-value"><?php echo to_currency($amount_change); ?></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
        
        <!-- Barcode Section -->
        <div class="barcode-section">
            <div class="barcode-container">
                <?php
                // Use either sale_id or order_number for the barcode
                $identifier = isset($sale_id) ? $sale_id : (isset($order_number) ? $order_number : null);
                echo "<!-- DEBUG: Using identifier: " . ($identifier ?? 'not set') . " -->\n";
                
                if(isset($identifier) && !empty($identifier)):
                    echo "<!-- DEBUG: Trying to generate barcode for identifier: $identifier -->\n";
                    
                    // Always generate a fresh barcode
                    if(!isset($CI)) { $CI =& get_instance(); }
                    if(!isset($CI->barcode_lib)) { 
                        echo "<!-- DEBUG: Loading barcode_lib -->\n";
                        $CI->load->library('barcode_lib'); 
                    }
                    
                    try {
                        echo "<!-- DEBUG: Generating barcode -->\n";
                        $barcode = $CI->barcode_lib->generate_receipt_barcode($identifier);
                        echo "<!-- DEBUG: Barcode generated, length: " . strlen($barcode) . " -->\n";
                    } catch (Exception $e) {
                        echo "<!-- DEBUG: Exception: " . $e->getMessage() . " -->\n";
                    }
                ?>
                    <img src='data:image/png;base64,<?php echo $barcode; ?>' />
                    <div class="barcode-text"><?php echo $identifier; ?></div>
                <?php else: ?>
                    <!-- Display an explicit message when identifier is missing -->
                    <div class="barcode-text" style="color:red;">Missing order number - cannot generate barcode</div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer Section -->
        <div class="footer">
            <div class="footer-content">
                Powered by <a href="#">Vendbox</a> A product of <a href="#">Truebits</a> Technologies Ltd
            </div>
        </div>

		<?php if(!empty($this->config->item('sales_order_footer'))): ?>
				<div class="order-footer-text">
					<?php echo nl2br($this->config->item('sales_order_footer')); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(window).on("load", function()
	{
		// install firefox addon in order to use this plugin
		if(window.jsPrintSetup)
		{
			<?php if(!$this->Appconfig->get('print_header'))
			{
			?>
			// set page header
			jsPrintSetup.setOption('headerStrLeft', '');
			jsPrintSetup.setOption('headerStrCenter', '');
			jsPrintSetup.setOption('headerStrRight', '');
			<?php
			}

			if(!$this->Appconfig->get('print_footer'))
			{
			?>
			// set empty page footer
			jsPrintSetup.setOption('footerStrLeft', '');
			jsPrintSetup.setOption('footerStrCenter', '');
			jsPrintSetup.setOption('footerStrRight', '');
			<?php
			}
			?>
		}
	});
</script>

<?php $this->load->view("partial/footer_print"); ?>
