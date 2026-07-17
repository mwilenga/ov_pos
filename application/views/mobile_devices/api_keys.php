<?php $this->load->view('partial/header'); ?>

<script type="text/javascript">
$(document).ready(function()
{
    // Generate new API key
    $('#generate_key_btn').click(function() {
        var key_name = $('#key_name').val().trim();
        
        if (!key_name) {
            show_feedback('warning', '<?php echo $this->lang->line("mobile_devices_key_name_required"); ?>', '<?php echo $this->lang->line("common_warning"); ?>');
            return;
        }

        $.post('<?php echo site_url("mobile_devices/generate_key"); ?>', 
            { key_name: key_name },
            function(response) {
                if (response.success) {
                    $('#key_name').val('');
                    $('#generated_key').val(response.api_key);
                    $('#key_display_section').show();
                    show_feedback('success', response.message, '<?php echo $this->lang->line("common_success"); ?>');
                    
                    // Refresh the page to show new key
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    show_feedback('error', response.message, '<?php echo $this->lang->line("common_error"); ?>');
                }
            }, 'json');
    });

    // Copy API key to clipboard
    $('#copy_key_btn').click(function() {
        var copyText = document.getElementById('generated_key');
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand('copy');
        show_feedback('success', '<?php echo $this->lang->line("mobile_devices_key_copied"); ?>', '<?php echo $this->lang->line("common_success"); ?>');
    });

    // Show QR code
    $('#show_qr_btn').click(function() {
        var api_key = $('#generated_key').val();
        var qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' + encodeURIComponent(api_key);
        $('#qr_code_image').attr('src', qrCodeUrl);
        $('#qr_code_modal').modal('show');
    });

    // Revoke API key
    $('.revoke-key').click(function() {
        var api_key = $(this).data('api-key');
        
        if (confirm('<?php echo $this->lang->line("mobile_devices_confirm_revoke_key"); ?>')) {
            $.post('<?php echo site_url("mobile_devices/revoke_key"); ?>', 
                { api_key: api_key },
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
});
</script>

<div id="title_bar" class="btn-toolbar print_hide">
    <button class='btn btn-default btn-sm pull-right' onclick="window.location.href='<?php echo site_url("mobile_devices"); ?>'"
            title='<?php echo $this->lang->line('mobile_devices_back_to_devices'); ?>'>
        <span class="glyphicon glyphicon-arrow-left">&nbsp;</span><?php echo $this->lang->line('mobile_devices_back'); ?>
    </button>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="glyphicon glyphicon-plus-sign"></span>
                        <?php echo $this->lang->line('mobile_devices_generate_new_key'); ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="key_name"><?php echo $this->lang->line('mobile_devices_key_name'); ?></label>
                        <input type="text" class="form-control" id="key_name" placeholder="<?php echo $this->lang->line('mobile_devices_key_name_placeholder'); ?>">
                        <p class="help-block"><?php echo $this->lang->line('mobile_devices_key_name_help'); ?></p>
                        <p class="help-block"><strong><?php echo $this->lang->line('mobile_devices_key_format_info'); ?></strong></p>
                    </div>
                    <button id="generate_key_btn" class="btn btn-success">
                        <span class="glyphicon glyphicon-refresh"></span>
                        <?php echo $this->lang->line('mobile_devices_generate_key_button'); ?>
                    </button>

                    <div id="key_display_section" style="display:none; margin-top: 20px;">
                        <div class="alert alert-success">
                            <strong><?php echo $this->lang->line('mobile_devices_key_generated_success'); ?></strong>
                            <p><?php echo $this->lang->line('mobile_devices_key_save_warning'); ?></p>
                        </div>
                        <div class="input-group">
                            <input type="text" class="form-control" id="generated_key" readonly>
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" id="copy_key_btn">
                                    <span class="glyphicon glyphicon-copy"></span> <?php echo $this->lang->line('common_copy'); ?>
                                </button>
                                <button class="btn btn-info" type="button" id="show_qr_btn">
                                    <span class="glyphicon glyphicon-qrcode"></span> <?php echo $this->lang->line('mobile_devices_show_qr'); ?>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="glyphicon glyphicon-info-sign"></span>
                        <?php echo $this->lang->line('mobile_devices_api_key_info'); ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <h4><?php echo $this->lang->line('mobile_devices_how_to_use'); ?></h4>
                    <ol style="padding-left: 20px; margin-left: 0;">
                        <li><?php echo $this->lang->line('mobile_devices_step_1'); ?></li>
                        <li><?php echo $this->lang->line('mobile_devices_step_2'); ?></li>
                        <li><?php echo $this->lang->line('mobile_devices_step_3'); ?></li>
                        <li><?php echo $this->lang->line('mobile_devices_step_4'); ?></li>
                    </ol>
                    <div class="alert alert-warning">
                        <strong><?php echo $this->lang->line('common_important'); ?>:</strong>
                        <?php echo $this->lang->line('mobile_devices_security_note'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <span class="glyphicon glyphicon-list"></span>
                        <?php echo $this->lang->line('mobile_devices_existing_keys'); ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><?php echo $this->lang->line('mobile_devices_key_name'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_api_key'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_status'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_created_by'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_created_at'); ?></th>
                                <th><?php echo $this->lang->line('mobile_devices_used_at'); ?></th>
                                <th><?php echo $this->lang->line('common_actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($api_keys)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        <?php echo $this->lang->line('mobile_devices_no_keys_found'); ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($api_keys as $key): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($key->key_name ?: 'N/A'); ?></td>
                                        <td><code><?php echo htmlspecialchars(substr($key->api_key, 0, 16)); ?>...</code></td>
                                        <td>
                                            <?php if ($key->status === 'active'): ?>
                                                <span class="label label-success">Active</span>
                                            <?php elseif ($key->status === 'used'): ?>
                                                <span class="label label-primary">Used</span>
                                            <?php else: ?>
                                                <span class="label label-danger">Revoked</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($key->created_by_name ?: 'N/A'); ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($key->created_at)); ?></td>
                                        <td><?php echo $key->used_at ? date('Y-m-d H:i', strtotime($key->used_at)) : 'N/A'; ?></td>
                                        <td>
                                            <?php if ($key->status === 'active'): ?>
                                                <button class="btn btn-xs btn-danger revoke-key" data-api-key="<?php echo htmlspecialchars($key->api_key); ?>">
                                                    <span class="glyphicon glyphicon-ban-circle"></span> <?php echo $this->lang->line('mobile_devices_revoke'); ?>
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qr_code_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title"><?php echo $this->lang->line('mobile_devices_qr_code_title'); ?></h4>
            </div>
            <div class="modal-body text-center">
                <p><?php echo $this->lang->line('mobile_devices_qr_code_scan'); ?></p>
                <img id="qr_code_image" src="" alt="QR Code" class="img-responsive" style="margin: 0 auto;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_close'); ?></button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('partial/footer'); ?>
