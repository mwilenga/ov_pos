<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<div id="resource-type-cards-container">
    <?php if(empty($resource_types)): ?>
        <div class="alert alert-info">
            <?php echo $this->lang->line('items_no_items_to_display'); ?>
        </div>
    <?php else: ?>
        <?php foreach($resource_types as $resource_type): ?>
            <div class="card resource-type-card" 
                 data-resource-type-id="<?php echo $resource_type['resource_type_id']; ?>" 
                 data-resource-type-description="<?php echo htmlspecialchars($resource_type['type_description']); ?>">
                <div class="card-body">
                    <span class="resource-type-name"><?php echo $resource_type['type_name']; ?></span>
                    <span class="resource-type-description"><?php echo $resource_type['type_description']; ?></span>
                    <span class="delete-resource-type">
                        <i class="glyphicon glyphicon-trash"></i>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
