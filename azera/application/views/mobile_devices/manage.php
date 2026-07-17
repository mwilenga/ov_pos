<?php $this->load->view('partial/header'); ?>

<script type="text/javascript">
$(document).ready(function()
{
    <?php $this->load->view('partial/bootstrap_tables_locale'); ?>

    table_support.init({
        resource: '<?php echo site_url("mobile_devices");?>',
        headers: <?php echo $table_headers; ?>,
        pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
        uniqueId: 'device_id',
        queryParams: function() {
            return $.extend(arguments[0], {
                status: $("#status_filter").val()
            });
        },
        onLoadSuccess: function(response) {
            // Update status badges
            $('table').find('td').each(function() {
                var text = $(this).text().trim();
                if (text === 'active') {
                    $(this).html('<span class="label label-success">Active</span>');
                } else if (text === 'disabled') {
                    $(this).html('<span class="label label-danger">Disabled</span>');
                } else if (text === 'pending') {
                    $(this).html('<span class="label label-warning">Pending</span>');
                }
            });
        }
    });

    // Status filter change handler
    $("#status_filter").change(function() {
        table_support.refresh();
    });

    // View device details
    $(document).on('click', '.view-device', function(e) {
        e.preventDefault();
        var device_id = $(this).data('device-id');
        window.location.href = '<?php echo site_url("mobile_devices/view"); ?>/' + device_id;
    });

    // Toggle device status
    $(document).on('click', '.toggle-status', function(e) {
        e.preventDefault();
        var device_id = $(this).data('device-id');
        var current_status = $(this).data('current-status');
        var new_status = current_status === 'active' ? 'disabled' : 'active';
        
        if (confirm('<?php echo $this->lang->line("mobile_devices_confirm_status_change"); ?>')) {
            $.post('<?php echo site_url("mobile_devices/toggle_status"); ?>', 
                { device_id: device_id, status: new_status },
                function(response) {
                    if (response.success) {
                        show_feedback('success', response.message, '<?php echo $this->lang->line("common_success"); ?>');
                        table_support.refresh();
                    } else {
                        show_feedback('error', response.message, '<?php echo $this->lang->line("common_error"); ?>');
                    }
                }, 'json');
        }
    });

    // Delete device
    $('#delete').click(function(e) {
        e.preventDefault();
        var selected_ids = table_support.selected_ids();
        
        if (selected_ids.length === 0) {
            show_feedback('warning', '<?php echo $this->lang->line("mobile_devices_select_devices"); ?>', '<?php echo $this->lang->line("common_warning"); ?>');
            return;
        }

        if (confirm('<?php echo $this->lang->line("mobile_devices_confirm_delete"); ?>')) {
            $.post('<?php echo site_url("mobile_devices/bulk_delete"); ?>', 
                { device_ids: selected_ids },
                function(response) {
                    if (response.success) {
                        show_feedback('success', response.message, '<?php echo $this->lang->line("common_success"); ?>');
                        table_support.refresh();
                    } else {
                        show_feedback('error', response.message, '<?php echo $this->lang->line("common_error"); ?>');
                    }
                }, 'json');
        }
    });
});
</script>

<div id="title_bar" class="btn-toolbar print_hide">
    <button class='btn btn-info btn-sm pull-right' onclick="window.location.href='<?php echo site_url("mobile_devices/api_keys"); ?>'"
            title='<?php echo $this->lang->line('mobile_devices_manage_api_keys'); ?>'>
        <span class="glyphicon glyphicon-lock">&nbsp;</span><?php echo $this->lang->line('mobile_devices_api_keys'); ?>
    </button>
</div>

<div id="toolbar">
    <div class="pull-left form-inline" role="toolbar">
        <button id="delete" class="btn btn-default btn-sm print_hide">
            <span class="glyphicon glyphicon-trash">&nbsp;</span><?php echo $this->lang->line('common_delete'); ?>
        </button>
        
        <select id="status_filter" class="form-control input-sm">
            <option value="all"><?php echo $this->lang->line('mobile_devices_all_statuses'); ?></option>
            <option value="active"><?php echo $this->lang->line('mobile_devices_status_active'); ?></option>
            <option value="disabled"><?php echo $this->lang->line('mobile_devices_status_disabled'); ?></option>
            <option value="pending"><?php echo $this->lang->line('mobile_devices_status_pending'); ?></option>
        </select>
    </div>
</div>

<div id="table_holder">
    <table id="table"></table>
</div>

<?php $this->load->view('partial/footer'); ?>
