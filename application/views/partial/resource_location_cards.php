<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<div id="resource-location-cards-container">
    <?php if(empty($locations)): ?>
        <div class="alert alert-info">
            <?php echo $this->lang->line('common_no_items_to_display'); ?>
        </div>
    <?php else: ?>
        <?php foreach($locations as $location): ?>
            <div class="card resource-location-card" 
                 data-location-id="<?php echo $location['location_id']; ?>">
                <div class="card-body">
                    <span class="location-name"><?php echo $location['location_name']; ?></span>
                    <?php if(isset($location['resource_count']) && $location['resource_count'] > 0): ?>
                        <span class="resource-count badge"><?php echo $location['resource_count']; ?></span>
                    <?php endif; ?>
                    <span class="delete-location">
                        <i class="glyphicon glyphicon-trash"></i>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
