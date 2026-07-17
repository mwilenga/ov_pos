<?php $this->load->view("partial/header"); ?>

<style>
    /* Thermal printer classes (visible both in screen and print) */
    .thermal-80mm {
        max-width: 512px;
        margin: 0 auto;
        font-family: monospace;
    }
    
    .thermal-50mm {
        max-width: 384px;
        margin: 0 auto;
        font-family: monospace;
    }
    
    @media print {
        /* Hide UI elements */
        .sidebar-container, .wrapper.wrapper-with-sidebar .topbar {
            display: none !important;
        }

        .wrapper.wrapper-with-sidebar .content {
            padding: 0;
            padding-left: 0;
            width: 90% !important;
        }
        
        #receipt_wrapper {
            width: 100%;
        }
        
        .no-print, .no-print * {
            display: none !important;
        }
        
        /* Thermal printer specific print settings */
        .thermal-80mm {
            width: 80mm !important;
        }
        
        .thermal-50mm {
            width: 50mm !important;
        }
        
        /* Hide other non-essential elements during print */
        .print_hide, #control_buttons, #header, .sidebar, #sidebar, .navbar, 
        .dropdown, #footer, .bootstrap-datetimepicker-widget, 
        nav, #mainMenu, .menu, .action-buttons, .btn, .non-printable, 
        .left-bar, .headbar {
            display: none !important;
        }
        
        /* Ensure proper margins and positioning */
        body {
            margin: 0;
            padding: 0;
            background-color: #fff;
        }
        
        .content, .content-area, #receipt_wrapper, #content {
            margin: 0 !important;
            padding: 0 !important;
            left: 0 !important;
            width: 95% !important;
            top: 0 !important;
            position: relative !important;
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
			$.get('<?php echo site_url() . "/sales/send_receipt/" . $sale_id_num; ?>',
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

<?php $this->load->view('partial/print_receipt', array('print_after_sale'=>$print_after_sale, 'selected_printer'=>'receipt_printer')); ?>

<div class="print_hide" id="control_buttons" style="text-align:right">
	<a href="javascript:printdoc();"><div class="btn btn-info btn-sm", id="show_print_button"><?php echo '<span class="glyphicon glyphicon-print">&nbsp</span>' . $this->lang->line('common_print'); ?></div></a>
	<?php if(!empty($customer_email)): ?>
		<a href="javascript:void(0);"><div class="btn btn-info btn-sm", id="show_email_button"><?php echo '<span class="glyphicon glyphicon-envelope">&nbsp</span>' . $this->lang->line('sales_send_receipt'); ?></div></a>
	<?php endif; ?>
	<?php echo anchor("sales", '<span class="glyphicon glyphicon-shopping-cart">&nbsp</span>' . $this->lang->line('sales_register'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_sales_button')); ?>
	<?php if($this->Employee->has_grant('reports_sales', $this->session->userdata('person_id'))): ?>
		<?php echo anchor("sales/manage", '<span class="glyphicon glyphicon-list-alt">&nbsp</span>' . $this->lang->line('sales_takings'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_takings_button')); ?>
	<?php endif; ?>
</div>

<?php $this->load->view("sales/" . $this->config->item('receipt_template')); ?>

<?php // No standard footer for print view ?>
</div>
</div>
</div>
</body>
</html>
