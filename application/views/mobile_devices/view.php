<?php $this->load->view('partial/header'); ?>

<script type="text/javascript">
$(document).ready(function()
{
    // Toggle device status
    $('#toggle_status_btn').click(function() {
        var device_id = $(this).data('device-id');
        var current_status = $(this).data('current-status');
        var new_status = current_status === 'active' ? 'disabled' : 'active';
        
        if (confirm('<?php echo $this->lang->line("mobile_devices_confirm_status_change"); ?>')) {
            $.post('<?php echo site_url("mobile_devices/toggle_status"); ?>', 
                { device_id: device_id, status: new_status },
                function(response) {
                    if (response.success) {
                        show_feedback('success', response.message, '<?php echo $this->lang->line("common_success"); ?>');
                        location.reload();
                    } else {
                        show_feedback('error', response.message, '<?php echo $this->lang->line("common_error"); ?>');
                    }
                }, 'json');
        }
    });

    // Delete device
    $('#delete_device_btn').click(function() {
        var device_id = $(this).data('device-id');
        
        if (confirm('<?php echo $this->lang->line("mobile_devices_confirm_delete_single"); ?>')) {
            $.post('<?php echo site_url("mobile_devices/delete"); ?>', 
                { device_id: device_id },
                function(response) {
                    if (response.success) {
                        show_feedback('success', response.message, '<?php echo $this->lang->line("common_success"); ?>');
                        setTimeout(function() {
                            window.location.href = '<?php echo site_url("mobile_devices"); ?>';
                        }, 1500);
                    } else {
                        show_feedback('error', response.message, '<?php echo $this->lang->line("common_error"); ?>');
                    }
                }, 'json');
        }
    });
});
</script>

<div id="title_bar" class="btn-toolbar print_hide">
    <button class='btn btn-default btn-sm pull-right' onclick="window.location.href='<?php echo site_url("mobile_devices"); ?>'"
            title='<?php echo $this->lang->line('mobile_devices_back_to_devices'); ?>'>
        <span class="glyphicon glyphicon-arrow-left">&nbsp;</span><?php echo $this->lang->line('mobile_devices_back'); ?>
    </button>
</div>

<div class="container-fluid">
    <!-- Tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active">
            <a href="#device_sync_tab" aria-controls="device_sync_tab" role="tab" data-toggle="tab">
                <span class="glyphicon glyphicon-phone"></span>
                <?php echo $this->lang->line('mobile_devices_device_details'); ?> & <?php echo $this->lang->line('mobile_devices_sync_history'); ?>
            </a>
        </li>
        <li role="presentation">
            <a href="#activity_logs_tab" aria-controls="activity_logs_tab" role="tab" data-toggle="tab">
                <span class="glyphicon glyphicon-time"></span>
                <?php echo $this->lang->line('mobile_devices_activity_log'); ?>
            </a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" style="margin-top: 20px;">
        <!-- Tab 1: Device Details & Sync History -->
        <div role="tabpanel" class="tab-pane active" id="device_sync_tab">
            <div class="row">
                <div class="col-md-6">
                    <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="glyphicon glyphicon-phone"></span>
                        <?php echo $this->lang->line('mobile_devices_device_details'); ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <th style="width: 40%;"><?php echo $this->lang->line('mobile_devices_device_id'); ?></th>
                                <td><?php echo $device->device_id; ?></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_device_name'); ?></th>
                                <td><strong><?php echo $device->device_name; ?></strong></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_device_uuid'); ?></th>
                                <td><code><?php echo $device->device_uuid; ?></code></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_device_type'); ?></th>
                                <td>
                                    <span class="label label-info"><?php echo ucfirst($device->device_type); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_status'); ?></th>
                                <td>
                                    <?php if ($device->status === 'active'): ?>
                                        <span class="label label-success">Active</span>
                                    <?php elseif ($device->status === 'disabled'): ?>
                                        <span class="label label-danger">Disabled</span>
                                    <?php else: ?>
                                        <span class="label label-warning">Pending</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_api_key'); ?></th>
                                <td><code><?php echo substr($device->api_key, 0, 16); ?>...</code></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_app_version'); ?></th>
                                <td><?php echo $device->app_version ?: 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_os_version'); ?></th>
                                <td><?php echo $device->os_version ?: 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_registered_at'); ?></th>
                                <td><?php echo date('Y-m-d H:i:s', strtotime($device->registered_at)); ?></td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_last_sync'); ?></th>
                                <td>
                                    <?php if ($device->last_sync_at): ?>
                                        <?php echo date('Y-m-d H:i:s', strtotime($device->last_sync_at)); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Never</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_last_login'); ?></th>
                                <td>
                                    <?php if ($device->last_login_at): ?>
                                        <?php echo date('Y-m-d H:i:s', strtotime($device->last_login_at)); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Never</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_ip_address'); ?></th>
                                <td><?php echo $device->ip_address ?: 'N/A'; ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="btn-group btn-group-justified" role="group">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-warning" id="toggle_status_btn" 
                                    data-device-id="<?php echo $device->device_id; ?>" 
                                    data-current-status="<?php echo $device->status; ?>">
                                <span class="glyphicon glyphicon-transfer"></span>
                                <?php echo $device->status === 'active' ? $this->lang->line('mobile_devices_disable') : $this->lang->line('mobile_devices_enable'); ?>
                            </button>
                        </div>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-danger" id="delete_device_btn" 
                                    data-device-id="<?php echo $device->device_id; ?>">
                                <span class="glyphicon glyphicon-trash"></span>
                                <?php echo $this->lang->line('common_delete'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            </div>

            <!-- Sync History Section -->
            <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="glyphicon glyphicon-refresh"></span>
                        <?php echo $this->lang->line('mobile_devices_sync_history'); ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <div id="sync_stats" class="row" style="margin-bottom: 20px;">
                        <div class="col-md-3">
                            <div class="well text-center">
                                <h4 id="total_syncs">-</h4>
                                <small><?php echo $this->lang->line('mobile_devices_total_syncs'); ?></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="well text-center">
                                <h4 id="successful_syncs" class="text-success">-</h4>
                                <small><?php echo $this->lang->line('mobile_devices_successful_syncs'); ?></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="well text-center">
                                <h4 id="failed_syncs" class="text-danger">-</h4>
                                <small><?php echo $this->lang->line('mobile_devices_failed_syncs'); ?></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="well text-center">
                                <h4 id="avg_duration">-</h4>
                                <small><?php echo $this->lang->line('mobile_devices_avg_duration'); ?></small>
                            </div>
                        </div>
                    </div>

                    <table class="table table-striped table-hover" id="sync_history_table">
                        <thead>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_sync_type'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_direction'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_status'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_records'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_started'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_duration'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="sync_history_body">
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <?php echo $this->lang->line('mobile_devices_loading'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
        </div>

        <!-- Tab 2: Activity Logs -->
        <div role="tabpanel" class="tab-pane" id="activity_logs_tab">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="glyphicon glyphicon-time"></span>
                        <?php echo $this->lang->line('mobile_devices_activity_log'); ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <!-- Filters -->
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="glyphicon glyphicon-user"></span></span>
                                <input type="text" class="form-control" id="employee_filter" placeholder="<?php echo $this->lang->line('mobile_devices_filter_employee'); ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                <input type="text" class="form-control" id="date_from_filter" placeholder="<?php echo $this->lang->line('mobile_devices_from_date'); ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                <input type="text" class="form-control" id="date_to_filter" placeholder="<?php echo $this->lang->line('mobile_devices_to_date'); ?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary btn-block" id="apply_filters_btn">
                                <span class="glyphicon glyphicon-filter"></span>
                                <?php echo $this->lang->line('common_filter'); ?>
                            </button>
                        </div>
                    </div>

                    <!-- Activity Logs Table -->
                    <table id="activity_logs_table"
                           class="table table-striped table-hover"
                           data-toggle="table"
                           data-pagination="true"
                           data-page-size="25"
                           data-page-list="[10, 25, 50, 100]"
                           data-search="false"
                           data-show-refresh="true"
                           data-show-columns="true"
                           data-side-pagination="server"
                           data-url="<?php echo site_url('mobile_devices/get_activity_logs'); ?>?device_id=<?php echo $device->device_id; ?>">
                        <thead>
                            <tr>
                                <th data-field="action_type" data-sortable="true"><?php echo $this->lang->line('mobile_devices_action'); ?></th>
                                <th data-field="details"><?php echo $this->lang->line('mobile_devices_details'); ?></th>
                                <th data-field="employee_name" data-sortable="true"><?php echo $this->lang->line('mobile_devices_employee'); ?></th>
                                <th data-field="created_at" data-sortable="true"><?php echo $this->lang->line('mobile_devices_timestamp'); ?></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Load sync statistics
    $.get('<?php echo site_url("mobile_devices/get_sync_stats"); ?>', 
        { device_id: <?php echo $device->device_id; ?>, days: 7 },
        function(response) {
            console.log('Sync stats response:', response);
            if (response.success && response.stats) {
                $('#total_syncs').text(response.stats.total_syncs || 0);
                $('#successful_syncs').text(response.stats.successful_syncs || 0);
                $('#failed_syncs').text(response.stats.failed_syncs || 0);
                
                if (response.stats.avg_duration_seconds) {
                    var seconds = Math.round(response.stats.avg_duration_seconds);
                    $('#avg_duration').text(seconds + 's');
                } else {
                    $('#avg_duration').text('N/A');
                }
            } else if (response.success === false) {
                console.error('Sync stats error:', response.message);
                $('#total_syncs').text('N/A');
                $('#successful_syncs').text('N/A');
                $('#failed_syncs').text('N/A');
                $('#avg_duration').text('N/A');
            }
        }).fail(function(xhr, status, error) {
            console.error('Sync stats AJAX failed:', status, error);
            console.log('Response text:', xhr.responseText);
        });

    // Load sync history
    $.get('<?php echo site_url("mobile_devices/get_sync_history"); ?>', 
        { device_id: <?php echo $device->device_id; ?>, limit: 20 },
        function(response) {
            if (response.success && response.rows) {
                var tbody = $('#sync_history_body');
                tbody.empty();
                
                if (response.rows.length === 0) {
                    tbody.append('<tr><td colspan="6" class="text-center text-muted"><?php echo $this->lang->line("mobile_devices_no_sync_history"); ?></td></tr>');
                } else {
                    $.each(response.rows, function(i, row) {
                        var statusBadge = '';
                        switch(row.status) {
                            case 'completed': statusBadge = '<span class="label label-success">Completed</span>'; break;
                            case 'failed': statusBadge = '<span class="label label-danger">Failed</span>'; break;
                            case 'running': statusBadge = '<span class="label label-info">Running</span>'; break;
                            case 'partial': statusBadge = '<span class="label label-warning">Partial</span>'; break;
                        }
                        
                        var recordsText = row.records_processed;
                        if (row.records_failed > 0) {
                            recordsText += ' <span class="text-danger">(' + row.records_failed + ' failed)</span>';
                        }
                        
                        tbody.append(
                            '<tr>' +
                            '<td>' + row.sync_type + '</td>' +
                            '<td>' + row.direction + '</td>' +
                            '<td>' + statusBadge + '</td>' +
                            '<td>' + recordsText + '</td>' +
                            '<td><small>' + row.started_at + '</small></td>' +
                            '<td>' + row.duration + '</td>' +
                            '</tr>'
                        );
                    });
                }
            }
        }, 'json');

    // Initialize date pickers for activity logs filters
    $('#date_from_filter, #date_to_filter').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    });

    // Apply filters button for activity logs
    $('#apply_filters_btn').click(function() {
        var $table = $('#activity_logs_table');
        var params = {
            device_id: <?php echo $device->device_id; ?>,
            employee: $('#employee_filter').val(),
            date_from: $('#date_from_filter').val(),
            date_to: $('#date_to_filter').val()
        };
        
        // Rebuild URL with filter parameters
        var url = '<?php echo site_url('mobile_devices/get_activity_logs'); ?>';
        var queryParams = [];
        for (var key in params) {
            if (params[key]) {
                queryParams.push(key + '=' + encodeURIComponent(params[key]));
            }
        }
        if (queryParams.length > 0) {
            url += '?' + queryParams.join('&');
        }
        
        $table.bootstrapTable('refresh', {url: url});
    });

    // Initialize activity logs table when tab is shown
    $('a[href="#activity_logs_tab"]').on('shown.bs.tab', function() {
        $('#activity_logs_table').bootstrapTable();
    });
});
</script>

<?php $this->load->view('partial/footer'); ?>
