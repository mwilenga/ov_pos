<?php foreach($tables as $table): ?>
<div class="table-card card" data-table-id="<?php echo $table['resource_id']; ?>" data-resource-type-id="<?php echo $table['resource_type_id']; ?>">
  <div class="card-body">
    <div class="resource-header">
      <span class="table-name"><?php echo $table['resource_name']; ?></span>
      <?php if(isset($table['type_name'])): ?>
      <span class="resource-type badge"><?php echo $table['type_name']; ?></span>
      <?php endif; ?>
    </div>
    <?php if(isset($table['resource_description']) && !empty($table['resource_description'])): ?>
    <span class="resource-description small"><?php echo $table['resource_description']; ?></span>
    <?php endif; ?>
    <span class="delete-table pull-right text-danger">
      <i class="glyphicon glyphicon-trash"></i>
    </span>
  </div>
</div>
<?php endforeach; ?>
