<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<div id="resource-cards-container">
    <?php if(empty($resources)): ?>
        <div class="alert alert-info">
            <?php echo $this->lang->line('common_no_items_to_display'); ?>
        </div>
    <?php else: ?>
        <?php foreach($resources as $resource): ?>
            <div class="card resource-card" 
                 data-resource-id="<?php echo $resource['resource_id']; ?>"
                 data-resource-type-id="<?php echo $resource['resource_type_id']; ?>"
                 data-resource-description="<?php echo htmlspecialchars($resource['resource_description'] ?? ''); ?>">
                <div class="card-body">
                    <span class="resource-name"><?php echo $resource['resource_name']; ?></span>
                    <?php if(isset($resource['resource_description']) && !empty($resource['resource_description'])): ?>
                        <span class="resource-description"><?php echo $resource['resource_description']; ?></span>
                    <?php endif; ?>
                    <span class="resource-status badge <?php echo ($resource['status'] == 1) ? 'bg-danger' : 'bg-success'; ?>">
                        <?php echo ($resource['status'] == 1) ? 'Occupied' : 'Available'; ?>
                    </span>
                    <span class="delete-resource">
                        <i class="glyphicon glyphicon-trash"></i>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
