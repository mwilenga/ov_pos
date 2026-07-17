<?php foreach($locations as $location): ?>
<div class="location-card card" data-location-id="<?php echo $location['location_id']; ?>">
  <div class="card-body">
    <span class="location-name"><?php echo $location['location_name']; ?></span>
    <div class="resource-counts">
      <?php if(isset($location['grouped_resources']) && !empty($location['grouped_resources'])): ?>
        <?php foreach($location['grouped_resources'] as $type_name => $count): ?>
          <span class="resource-type-count badge"><?php echo $count; ?> <?php echo $type_name; ?></span>
        <?php endforeach; ?>
      <?php else: ?>
        <span class="table-count badge"><?php echo $location['table_count']; ?> Resources</span>
      <?php endif; ?>
    </div>
    <span class="delete-location pull-right text-danger">
      <i class="glyphicon glyphicon-trash"></i>
    </span>
  </div>
</div>
<?php endforeach; ?>
