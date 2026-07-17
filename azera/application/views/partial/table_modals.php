<?php
/**
 * Modal dialogs for the table management system
 */
?>
<!-- Location Modal -->
<div class="modal fade" id="location-modal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><?php echo $this->lang->line('config_add_edit_location'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="location-name"><?php echo $this->lang->line('config_table_location'); ?></label>
          <input type="text" class="form-control" id="location-name">
          <input type="hidden" id="location-id">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-location"><?php echo $this->lang->line('common_save'); ?></button>
      </div>
    </div>
  </div>
</div>

<!-- Resource Modal -->
<div class="modal fade" id="resource-modal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><?php echo $this->lang->line('config_add_edit_resource'); ?></h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="resource-type"><?php echo $this->lang->line('config_resource_type'); ?></label>
          <select class="form-control" id="resource-type">
            <?php foreach($resource_types as $type): ?>
            <option value="<?php echo $type['resource_type_id']; ?>"><?php echo $type['type_name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="resource-name"><?php echo $this->lang->line('config_resource_name'); ?></label>
          <input type="text" class="form-control" id="resource-name">
          <input type="hidden" id="resource-id">
          <input type="hidden" id="resource-location-id">
        </div>
        <div class="form-group">
          <label for="resource-description"><?php echo $this->lang->line('config_resource_description'); ?></label>
          <textarea class="form-control" id="resource-description" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('common_cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="save-resource"><?php echo $this->lang->line('common_save'); ?></button>
      </div>
    </div>
  </div>
</div>
