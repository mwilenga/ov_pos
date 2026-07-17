<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<!-- Resource Type Modal -->
<div class="modal fade" id="resource-type-modal" tabindex="-1" role="dialog" aria-labelledby="resource-type-modal-label">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="resource-type-modal-label"><?php echo $this->lang->line('config_resource_type'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="resource-type-name"><?php echo $this->lang->line('config_resource_type_name'); ?></label>
          <input type="text" class="form-control" id="resource-type-name">
          <input type="hidden" id="resource-type-id" value="">
        </div>
        <div class="form-group">
          <label for="resource-type-description"><?php echo $this->lang->line('config_resource_type_description'); ?></label>
          <textarea class="form-control" id="resource-type-description" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-resource-type"><?php echo $this->lang->line('common_save'); ?></button>
      </div>
    </div>
  </div>
</div>
