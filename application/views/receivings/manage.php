<?php $this->load->view("partial/header"); ?>

<style>
/* Style for summary row */
tr.summary-row {
	font-weight: bold;
	background-color: #f9f9f9;
}

/* Add some custom styling for the summary row */
.summary-row {
	font-weight: bold;
	background-color: #f8f8f8;
}

.total-row {
	font-size: 1.1em;
	padding-top: 5px;
}

.unpaid-row {
	color: #d9534f;
	font-weight: bold;
}
</style>

<script type="text/javascript">
$(document).ready(function()
{
	// when any filter is clicked and the dropdown window is closed
	$('#filters').on('hidden.bs.select', function(e) {
		table_support.refresh();
	});

	// when supplier filter changes
	$('#supplier_id').on('hidden.bs.select', function(e) {
		table_support.refresh();
	});
	
	// when transaction type filter changes
	$('#transaction_type').on('hidden.bs.select', function(e) {
		table_support.refresh();
	});
	
	// load the preset datarange picker
	<?php $this->load->view('partial/daterangepicker'); ?>

	$("#daterangepicker").on('apply.daterangepicker', function(ev, picker) {
		table_support.refresh();
	});

	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>

	table_support.query_params = function()
	{
		return {
			start_date: start_date,
			end_date: end_date,
			payment_type: $("#filters").val() || [""],
			supplier_id: $("#supplier_id").val(),
			transaction_type: $("#transaction_type").val()
		}
	};

	table_support.init({
		resource: '<?php echo site_url($controller_name);?>',
		headers: <?php echo $table_headers; ?>,
		pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
		uniqueId: 'receiving_id',
		onLoadSuccess: function(response) {
			if(response.payment_summary) {
				$("#payment_summary").html(response.payment_summary);
				
				// Only apply styling to summary row if it exists
				var summaryRow = $("#table tbody tr[data-uniqueid='-']");
				if(summaryRow.length > 0) {
					summaryRow.addClass('summary-row');
					// Remove checkbox from summary row
					summaryRow.find("td.bs-checkbox").html("");
				}
				
				// Ensure all data rows have checkboxes visible
				$("#table tbody tr:not([data-uniqueid='-'])").each(function() {
					if($(this).find("td.bs-checkbox input[type=checkbox]").length === 0) {
						$(this).find("td.bs-checkbox").html('<input type="checkbox" class="btSelectItem" autocomplete="off">');
					}
				});
			}
		},
		queryParams: function() {
			return $.extend(arguments[0], table_support.query_params());
		},
		columns: {
			'receipt': {
				align: 'center'
			}
		}
	});
});
</script>

<?php $this->load->view('partial/print_receipt', array('print_after_sale'=>false, 'selected_printer'=>'takings_printer')); ?>

<div id="title_bar" class="print_hide btn-toolbar">
	<button onclick="javascript:printdoc()" class='btn btn-info btn-sm pull-right'>
		<span class="glyphicon glyphicon-print">&nbsp</span><?php echo $this->lang->line('common_print'); ?>
	</button>
	<?php echo anchor("receivings", '<span class="glyphicon glyphicon-log-in">&nbsp</span>' . $this->lang->line('receivings_register'), array('class'=>'btn btn-info btn-sm pull-right', 'id'=>'show_receivings_button')); ?>
</div>

<div id="toolbar">
	<div class="pull-left form-inline" role="toolbar">
		<button id="delete" class="btn btn-default btn-sm print_hide">
			<span class="glyphicon glyphicon-trash">&nbsp</span><?php echo $this->lang->line("common_delete");?>
		</button>

		<?php echo form_input(array('name'=>'daterangepicker', 'class'=>'form-control input-sm', 'id'=>'daterangepicker')); ?>
		<?php echo form_multiselect('filters[]', $filters['payment_type'], '', array('id'=>'filters', 'data-none-selected-text'=>$this->lang->line('common_none_selected_text'), 'class'=>'selectpicker show-menu-arrow', 'data-selected-text-format'=>'count > 1', 'data-style'=>'btn-default btn-sm', 'data-width'=>'fit')); ?>
		<?php echo form_dropdown('supplier_id', $filters['supplier_id'], '', array('id'=>'supplier_id', 'class'=>'selectpicker show-menu-arrow', 'data-none-selected-text'=>$this->lang->line('common_none_selected_text'), 'data-style'=>'btn-default btn-sm', 'data-width'=>'fit')); ?>
		<?php echo form_dropdown('transaction_type', $filters['transaction_type'], '', array('id'=>'transaction_type', 'class'=>'selectpicker show-menu-arrow', 'data-none-selected-text'=>$this->lang->line('common_none_selected_text'), 'data-style'=>'btn-default btn-sm', 'data-width'=>'fit')); ?>
	</div>
</div>

<div id="table_holder">
	<table id="table"></table>
</div>

<div id="payment_summary">
</div>

<?php $this->load->view("partial/footer"); ?>
