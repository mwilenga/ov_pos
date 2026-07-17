<?php
/**
 * Dashboard Widgets Template
 * 
 * This file contains reusable dashboard widgets that can be included in different dashboards
 * Each widget is designed to be self-contained and configurable
 */
?>

<div class="dashboard-widgets">
    <!-- Sample widget structure - this will be expanded later -->
    <div class="widget widget-small" id="widget-quick-stats">
        <div class="widget-header">
            <h4><?php echo $this->lang->line('common_quick_stats'); ?></h4>
        </div>
        <div class="widget-content">
            <div class="row">
                <div class="col-xs-4 text-center">
                    <div class="stat-value">0</div>
                    <div class="stat-label"><?php echo $this->lang->line('module_sales'); ?></div>
                </div>
                <div class="col-xs-4 text-center">
                    <div class="stat-value">0</div>
                    <div class="stat-label"><?php echo $this->lang->line('module_items'); ?></div>
                </div>
                <div class="col-xs-4 text-center">
                    <div class="stat-value">0</div>
                    <div class="stat-label"><?php echo $this->lang->line('module_customers'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Placeholder for additional widgets -->
    <!-- These will be implemented as needed based on dashboard requirements -->
</div>
