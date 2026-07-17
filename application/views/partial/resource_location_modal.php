<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<!-- Resource Location Modal -->
<div class="modal fade" id="resource-location-modal" tabindex="-1" role="dialog" aria-labelledby="resource-location-modal-label">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="resource-location-modal-label"><?php echo $this->lang->line('config_table_location'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="resource-location-name"><?php echo $this->lang->line('config_table_location_name'); ?></label>
          <input type="text" class="form-control" id="resource-location-name">
          <input type="hidden" id="resource-location-id" value="">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-resource-location"><?php echo $this->lang->line('common_save'); ?></button>
      </div>
    </div>
  </div>
</div>
