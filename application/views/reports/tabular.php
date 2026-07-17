<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
	dialog_support.init("a.modal-dlg");
</script>

<div id="page_title"><?php echo $title ?></div>

<div id="page_subtitle"><?php echo $subtitle ?></div>

<div id="table_holder">
	<table id="table"></table>
</div>

<div id="report_summary">
	<?php
	// Ensure summary_data is an array before iterating
	if (isset($summary_data) && (is_array($summary_data) || is_object($summary_data))) {
		foreach($summary_data as $name => $value) { 
			// Don't apply currency formatting to count/quantity values
			if($name == "total_quantity" || $name == "total_receivings" || $name == "total_sales") {
				?>
				<div class="summary_row"><?php echo $this->lang->line('reports_'.$name) . ': ' .$value; ?></div>
				<?php
			} else {
				?>
				<div class="summary_row"><?php echo $this->lang->line('reports_'.$name) . ': ' . to_currency($value); ?></div>
				<?php
			}
		}
	} else {
		// Handle case when summary_data is not an array
		log_message('error', 'Reports::tabular view - summary_data is not an array: ' . gettype($summary_data));
	}
	?>
</div>

<!-- Debug data structures -->
<div id="debug-info" style="display: none;">
  <h4>Headers:</h4>
  <pre><?php print_r($headers); ?></pre>
  
  <h4>Data:</h4>
  <pre><?php print_r($data); ?></pre>
  
  <h4>Table Data:</h4>
  <pre><?php print_r(isset($data['data']) ? $data['data'] : 'No data found'); ?></pre>
</div>

<script type="text/javascript">
	$(document).ready(function()
	{
		<?php $this->load->view('partial/bootstrap_tables_locale'); ?>
		
		// Debug in console
		console.log('Headers:', <?php echo json_encode($headers); ?>);
		console.log('Data structure:', <?php echo json_encode(isset($data['data']) ? $data['data'] : array()); ?>);

		// Simple direct approach
		$('#table')
			.addClass("table-striped")
			.addClass("table-bordered")
			.bootstrapTable({
				columns: <?php echo transform_headers($headers, TRUE, FALSE); ?>,
				stickyHeader: true,
				stickyHeaderOffsetLeft: $('#table').offset().left + 'px',
				stickyHeaderOffsetRight: $('#table').offset().right + 'px',
				pageSize: <?php echo (int)$this->config->item('lines_per_page'); ?>,
				sortable: true,
				showExport: true,
				exportDataType: 'all',
				exportTypes: ['json', 'xml', 'csv', 'txt', 'sql', 'excel', 'pdf'],
				pagination: true,
				showColumns: true,
				data: <?php 
					// Robust data extraction
					// This handles cases where the tabular data is passed directly in $data
					// or nested inside $data['data'], which is a common pattern for reports.
					$table_data = (isset($data['data']) && is_array($data['data'])) ? $data['data'] : (is_array($data) ? $data : array());
					echo json_encode($table_data);
				?>,
				iconSize: 'sm',
				paginationVAlign: 'bottom',
				escape: false,
				search: true
			});
	});
</script>

<?php $this->load->view("partial/footer"); ?>
