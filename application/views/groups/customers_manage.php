<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
$(document).ready(function()
{
	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>

	table_support.init({
		resource: '<?php echo site_url('groups/customers_search/' . $group_id); ?>',
		headers: <?php echo json_encode(array(
			array('customer_id' => $this->lang->line('common_id')),
			array('first_name' => $this->lang->line('common_first_name')),
			array('last_name' => $this->lang->line('common_last_name')),
			array('email' => $this->lang->line('common_email')),
			array('phone_number' => $this->lang->line('common_phone_number')),
			array('is_member' => $this->lang->line('common_is_member')),
			array('action' => $this->lang->line('common_action'))
		)); ?>,
		pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
		uniqueId: 'customer_id'
	});
});
</script>

<div id="title_bar" class="btn-toolbar">
	<div class="pull-right">
		<a href="<?php echo site_url('groups'); ?>" class="btn btn-info btn-sm">
			<span class="glyphicon glyphicon-list">&nbsp;</span><?php echo $this->lang->line('common_back'); ?>
		</a>
	</div>
</div>

<div id="title_bar" class="btn-toolbar">
	<div id="toolbar">
		<div class="pull-left">
			<h3><?php echo $this->lang->line('common_group') . ': ' . $group_info->name; ?></h3>
		</div>
	</div>
</div>

<div id="table_holder">
	<table id="table"></table>
</div>

<div id="feedback_bar"></div>

<?php $this->load->view("partial/footer"); ?>
