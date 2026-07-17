<?php $this->load->view("partial/header"); ?>

<style>
/* Filter Styles */
.filters-container {
    margin-bottom: 20px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 15px;
}

.filter-title {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 18px;
    font-weight: 600;
}

.filter-group {
    display: inline-block;
    margin-right: 10px;
}

.filter-btn {
    border-radius: 4px;
    margin-right: 5px;
    background-color: #00A65A;
    border: 1px solid #ddd;
    padding: 6px 15px;
}

.filter-btn:hover,
.filter-btn:active,
.filter-btn:focus {
    background-color: #00A65A !important;
    border-color: #00A65A !important;
    color: white !important;
}

.filter-btn.active {
    background-color: #00A65A;
    border-color: #00A65A;
    color: #white; !important; /* Force white text when active */
    font-weight: 600;
}

.logged-in-employee {
    font-weight: bold;
    background-color: #f0f0f0;
}

.filter-btn.dropdown-toggle {
    min-width: 150px;
    max-width: 250px;
    text-align: left;
    position: relative;
    background-color: #f5f5f5;
    border: 1px solid #ddd;
    color: #333;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    padding-right: 25px; /* Make room for the caret */
}

.filter-btn .caret {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
}

/* Card Styles */
.card-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    justify-content: flex-start;
    margin-bottom: 30px;
}

.resource-card {
    width: 220px;
    background-color: #f9f9f9;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s;
    position: relative;
    border: none;
    margin-bottom: 10px;
}

.resource-card:hover {
    transform: translateY(-3px);
}

.resource-card-header {
    padding: 10px 15px;
    background-color: #f5f5f5;
    border-bottom: 1px solid #eee;
}

.resource-card-title {
    margin: 0;
    font-size: 16px;
    color: #333;
    font-weight: 600;
}

.resource-card-amount {
    color: #d9534f;
    font-weight: bold;
    margin-top: 5px;
}

.resource-card-content {
    padding: 10px 15px;
}

.location-info {
    margin-top: 5px;
    color: #666;
    font-size: 13px;
}

.resource-type-badge {
    display: inline-block;
    padding: 2px 6px;
    margin-left: 5px;
    background-color: #5bc0de;
    color: white;
    font-size: 11px;
    border-radius: 3px;
    vertical-align: middle;
}

.status-indicator {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-left: 5px;
    vertical-align: middle;
}

.status-indicator.available {
    background-color: #5cb85c;
}

.status-indicator.occupied {
    background-color: #d9534f;
}

.location-title {
    margin: 20px 0 15px;
    padding-bottom: 5px;
    border-bottom: 1px solid #eee;
    color: #333;
    font-size: 18px;
    font-weight: 600;
}

/* Legend styles */
.availability-legend {
    margin-top: 20px;
    border-top: 1px solid #eee;
    padding-top: 15px;
}

.legend-title {
    font-weight: 600;
    margin-bottom: 8px;
}

.legend-items {
    display: flex;
    gap: 20px;
}

.resource_holder{
    max-width: 100%;
    overflow-x: auto;
}

.legend-item {
    display: flex;
    align-items: center;
}

</style>

<div id="resource_holder">
    <div class="container">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Resources</h3>
            </div>
            <div class="panel-body">
                <!-- Filter controls -->
                <div class="filters-container">
                    <h3 class="filter-title">Resources</h3>
                    <div class="filter-row">
                        <div class="btn-group">
                            <button type="button" class="btn filter-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" id="employee-filter-btn">
                                Employee <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu employee-dropdown">
                                <li><a href="#" data-filter="all-employees">All Employees</a></li>
                                <?php 
                                // Collect all unique employees from resources
                                $employees = array();
                                foreach($locations as $location_id => $location) {
                                    if(isset($location['resources'])) {
                                        foreach($location['resources'] as $resource_id => $resource) {
                                            if($resource['status']['occupied'] && !empty($resource['status']['employee_name'])) {
                                                $employee_id = $resource['status']['employee_id'];
                                                $employee_name = $resource['status']['employee_name'];
                                                if(!isset($employees[$employee_id])) {
                                                    $employees[$employee_id] = $employee_name;
                                                }
                                            }
                                        }
                                    }
                                }
                                
                                // Add the logged-in employee if not already in the list
                                if(!isset($employees[$logged_in_employee_id])) {
                                    $employees[$logged_in_employee_id] = $logged_in_employee_name;
                                }
                                
                                // Sort employees by name
                                asort($employees);
                                foreach($employees as $emp_id => $emp_name): ?>
                                    <li><a href="#" data-filter="employee-<?php echo $emp_id; ?>" <?php if($emp_id == $logged_in_employee_id): ?>class="logged-in-employee"<?php endif; ?>><?php echo $emp_name; ?><?php if($emp_id == $logged_in_employee_id): ?> (You)<?php endif; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn filter-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Location <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu location-dropdown">
                                <li><a href="#" data-filter="all-locations">All Locations</a></li>
                                <?php foreach($locations as $loc_id => $loc): ?>
                                    <li><a href="#" data-filter="location-<?php echo $loc_id; ?>"><?php echo $loc['location_name']; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn filter-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Resource Type <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu resource-type-dropdown">
                                <li><a href="#" data-filter="all-types">All Types</a></li>
                                <?php 
                                // Collect all unique resource types
                                $resource_types = array();
                                foreach($locations as $location_id => $location) {
                                    if(isset($location['resources'])) {
                                        foreach($location['resources'] as $resource_id => $resource) {
                                            $resource_type_id = $resource['resource_type_id'];
                                            $resource_type = $resource['resource_type'];
                                            if(!isset($resource_types[$resource_type_id])) {
                                                $resource_types[$resource_type_id] = $resource_type;
                                            }
                                        }
                                    }
                                }
                                
                                // Sort resource types by name
                                asort($resource_types);
                                foreach($resource_types as $type_id => $type_name): ?>
                                    <li><a href="#" data-filter="type-<?php echo $type_id; ?>"><?php echo $type_name; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn filter-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Availability <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu availability-dropdown">
                                <li><a href="#" data-filter="all-availability">All</a></li>
                                <li><a href="#" data-filter="available">Available</a></li>
                                <li><a href="#" data-filter="occupied">Occupied</a></li>
                            </ul>
                        </div>
                        <div id="title_bar_sp" class="btn-toolbar">
                            <button class='btn btn-info btn-sm pull-right' onclick="window.location.href='<?php echo site_url('sales?from_resources=true'); ?>'">
                                <span class="glyphicon glyphicon-shopping-cart">&nbsp;</span><?php echo $this->lang->line('sales_register'); ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Resource cards -->
                <div class="resources-container">
                    <?php foreach($locations as $location_id => $location): ?>
                        <div class="location-section" data-location-id="<?php echo $location_id; ?>">
                            <h3 class="location-title"><?php echo $location['location_name']; ?></h3>
                            
                            <div class="card-container">
                                <?php if(isset($location['resources'])): ?>
                                    <?php foreach($location['resources'] as $resource_id => $resource): ?>
                                        <div class="resource-card <?php echo $resource['status']['occupied'] ? 'occupied' : 'available'; ?>" 
                                            <?php if($resource['status']['occupied'] && !empty($resource['status']['employee_id'])): ?>data-employee-id="<?php echo $resource['status']['employee_id']; ?>"<?php endif; ?>
                                            data-resource-type-id="<?php echo $resource['resource_type_id']; ?>">
                                            <div class="resource-card-header">
                                                <h4 class="resource-card-title">
                                                    <?php echo $resource['resource_name']; ?>
                                                    <span class="resource-type-badge"><?php echo $resource['resource_type']; ?></span>
                                                </h4>
                                                <?php if($resource['status']['occupied']): ?>
                                                    <div class="resource-card-amount">
                                                        <?php echo to_currency($resource['status']['pending_amount']); ?>
                                                        <?php if(isset($resource['status']['customer_name'])): ?>
                                                            <div><?php echo $resource['status']['customer_name']; ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="resource-card-content">
                                                <?php if($resource['status']['occupied'] && !empty($resource['status']['employee_name'])): ?>
                                                    <div style="margin-bottom: 5px; font-size: 0.9em;">
                                                        <i class="glyphicon glyphicon-user"></i> <?php echo $resource['status']['employee_name']; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="location-info">
                                                    <?php echo $location['location_name']; ?>
                                                    <span class="status-indicator <?php echo $resource['status']['occupied'] ? 'occupied' : 'available'; ?>"></span>
                                                </div>
                                                
                                                <?php if($resource['status']['occupied']): ?>
                                                    <div style="margin-top: 10px;">
                                                        <?php 
                                                        // Determine the appropriate action label based on the sale type
                                                        $action_label = $this->lang->line('sales_unsuspend_sale');
                                                        $btn_class = "btn-warning";
                                                        $icon = "glyphicon-share-alt";
                                                        
                                                        if (isset($resource['status']['sale_type']) && $resource['status']['sale_type'] == SALE_TYPE_ORDER) {
                                                            $action_label = $this->lang->line('sales_resume_order');
                                                            $btn_class = "btn-primary";
                                                        }
                                                        ?>
                                                        <a href="<?php echo site_url('sales') . '?sale_id=' . $resource['status']['sale_id']; ?>" class="btn <?php echo $btn_class; ?> btn-sm btn-block">
                                                            <span class="glyphicon <?php echo $icon; ?>"></span> <?php echo $action_label; ?>
                                                        </a>
                                                    </div>
                                                <?php else: ?>
                                                    <div style="margin-top: 10px;">
                                                        <a href="<?php echo site_url('sales_resources/select_resource/' . $resource_id); ?>" class="btn btn-success btn-sm btn-block">
                                                            <span class="glyphicon glyphicon-plus-sign"></span> <?php echo $this->lang->line('sales_new_sale'); ?>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Availability Legend -->
                <div class="availability-legend" style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px;">
                    <div class="legend-title">Availability</div>
                    <div class="legend-items" style="display: flex; gap: 20px; margin-top: 10px;">
                        <div class="legend-item">
                            <span class="status-indicator available" style="display: inline-block; width: 12px; height: 12px; background-color: #5cb85c; border-radius: 50%; margin-right: 5px;"></span>
                            Available
                        </div>
                        <div class="legend-item">
                            <span class="status-indicator occupied" style="display: inline-block; width: 12px; height: 12px; background-color: #d9534f; border-radius: 50%; margin-right: 5px;"></span>
                            Occupied
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Set default filter to logged-in employee (if not already set)
    if(!sessionStorage.getItem('resource_employee_filter')) {
        // Use the logged-in employee ID from the server
        sessionStorage.setItem('resource_employee_filter', 'employee-<?php echo $logged_in_employee_id; ?>');
    }
    
    // Add visual indicator for the current employee filter
    var defaultEmployeeFilter = sessionStorage.getItem('resource_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
    var defaultEmployeeName = $('.employee-dropdown a[data-filter="' + defaultEmployeeFilter + '"]').text().trim();
    if (defaultEmployeeName) {
        $('#employee-filter-btn')
            .html(defaultEmployeeName + ' <span class="caret"></span>')
            .addClass('active')
            .css('width', 'auto')
            .css('min-width', Math.max(defaultEmployeeName.length * 8, 150) + 'px');
    } else {
        // If we can't find the employee name, default to showing the logged-in employee name
        var loggedInName = '<?php echo $logged_in_employee_name; ?>';
        sessionStorage.setItem('resource_employee_filter', 'employee-<?php echo $logged_in_employee_id; ?>');
        $('#employee-filter-btn')
            .html(loggedInName + ' <span class="caret"></span>')
            .addClass('active')
            .css('width', 'auto')
            .css('min-width', Math.max(loggedInName.length * 8, 150) + 'px');
    }
    
    // Auto refresh the page every 30 seconds to keep resource status up to date
    var refreshTimeout = setTimeout(function() {
        var locationFilter = sessionStorage.getItem('resource_location_filter') || 'all-locations';
        var typeFilter = sessionStorage.getItem('resource_type_filter') || 'all-types';
        var availabilityFilter = sessionStorage.getItem('resource_availability_filter') || 'all-availability';
        var employeeFilter = sessionStorage.getItem('resource_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
        
        // Preserve filters when refreshing
        window.location.href = window.location.pathname + 
            '?location_filter=' + locationFilter + 
            '&type_filter=' + typeFilter +
            '&availability_filter=' + availabilityFilter + 
            '&employee_filter=' + employeeFilter;
    }, 30000);
    
    // Clear any unnecessary class assignments
    $('.resource-card.available.occupied').removeClass('occupied').addClass('available');
    
    // Filter functionality
    function applyFilters() {
        var locationFilter = sessionStorage.getItem('resource_location_filter') || 'all-locations';
        var typeFilter = sessionStorage.getItem('resource_type_filter') || 'all-types';
        var availabilityFilter = sessionStorage.getItem('resource_availability_filter') || 'all-availability';
        var employeeFilter = sessionStorage.getItem('resource_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
        
        console.log('Applying filters - Location:', locationFilter, 'Type:', typeFilter, 'Availability:', availabilityFilter, 'Employee:', employeeFilter);
        
        // Show all resources and locations initially
        $('.resource-card').show();
        $('.location-section').show();
        
        // Apply location filter first
        if (locationFilter !== 'all-locations') {
            var locationId = locationFilter.replace('location-', '');
            $('.location-section').hide();
            $('.location-section[data-location-id="' + locationId + '"]').show();
        }
        
        // Then apply resource type filter
        if (typeFilter !== 'all-types') {
            var typeId = typeFilter.replace('type-', '');
            $('.resource-card:visible').each(function() {
                if ($(this).data('resource-type-id') != typeId) {
                    $(this).hide();
                }
            });
        }
        
        // Then apply availability filter
        if (availabilityFilter === 'available') {
            $('.resource-card.occupied').hide();
        } else if (availabilityFilter === 'occupied') {
            $('.resource-card.available').hide();
        }
        
        // Finally, apply employee filter
        if (employeeFilter !== 'all-employees') {
            var employeeId = employeeFilter.replace('employee-', '');
            $('.resource-card:visible').each(function() {
                // Hide resources that don't match the selected employee
                if ($(this).data('employee-id') != employeeId) {
                    $(this).hide();
                }
            });
        }
        
        updateFilterButtonState();
    }
    
    function updateFilterButtonState() {
        var locationFilter = sessionStorage.getItem('resource_location_filter') || 'all-locations';
        var typeFilter = sessionStorage.getItem('resource_type_filter') || 'all-types';
        var availabilityFilter = sessionStorage.getItem('resource_availability_filter') || 'all-availability';
        var employeeFilter = sessionStorage.getItem('resource_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
        
        console.log('Updating button states - Location:', locationFilter, 'Type:', typeFilter, 'Availability:', availabilityFilter, 'Employee:', employeeFilter);
        
        // Update Location dropdown text
        if (locationFilter === 'all-locations') {
            $('.location-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Location <span class="caret"></span>');
        } else {
            var locationName = $('.location-dropdown a[data-filter="' + locationFilter + '"]').text().trim();
            if (locationName) {
                $('.location-dropdown').closest('.btn-group').find('.dropdown-toggle').html(locationName + ' <span class="caret"></span>');
            } else {
                // Reset if we can't find the location name
                sessionStorage.setItem('resource_location_filter', 'all-locations');
                $('.location-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Location <span class="caret"></span>');
            }
        }
        
        // Update Resource Type dropdown text
        if (typeFilter === 'all-types') {
            $('.resource-type-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Resource Type <span class="caret"></span>');
        } else {
            var typeName = $('.resource-type-dropdown a[data-filter="' + typeFilter + '"]').text().trim();
            if (typeName) {
                $('.resource-type-dropdown').closest('.btn-group').find('.dropdown-toggle').html(typeName + ' <span class="caret"></span>');
            } else {
                // Reset if we can't find the type name
                sessionStorage.setItem('resource_type_filter', 'all-types');
                $('.resource-type-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Resource Type <span class="caret"></span>');
            }
        }
        
        // Update Employee dropdown text and add active state
        if (employeeFilter === 'all-employees') {
            $('.employee-dropdown').closest('.btn-group').find('.dropdown-toggle')
                .html('Employee <span class="caret"></span>')
                .removeClass('active');
        } else {
            var employeeSelector = 'a[data-filter="' + employeeFilter + '"]';
            var employeeName = $('.employee-dropdown ' + employeeSelector).text().trim();
            if (employeeName) {
                var $button = $('.employee-dropdown').closest('.btn-group').find('.dropdown-toggle');
                $button
                    .html(employeeName + ' <span class="caret"></span>')
                    .addClass('active')
                    .css('width', 'auto')
                    .css('min-width', Math.max(employeeName.length * 8, 150) + 'px');
            } else {
                // Reset to logged-in employee if we can't find the employee name
                var defaultFilter = 'employee-<?php echo $logged_in_employee_id; ?>';
                sessionStorage.setItem('resource_employee_filter', defaultFilter);
                var defaultName = '<?php echo $logged_in_employee_name; ?>';
                var $button = $('.employee-dropdown').closest('.btn-group').find('.dropdown-toggle');
                $button
                    .html(defaultName + ' <span class="caret"></span>')
                    .addClass('active')
                    .css('width', 'auto')
                    .css('min-width', Math.max(defaultName.length * 8, 150) + 'px');
            }
        }
        
        // Update Availability dropdown text
        if (availabilityFilter === 'all-availability') {
            $('.availability-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Availability <span class="caret"></span>');
        } else {
            var availabilitySelector = 'a[data-filter="' + availabilityFilter + '"]';
            var availabilityName = $('.availability-dropdown ' + availabilitySelector).text().trim();
            if (availabilityName) {
                $('.availability-dropdown').closest('.btn-group').find('.dropdown-toggle').html(availabilityName + ' <span class="caret"></span>');
            } else {
                // Reset if we can't find the availability name
                sessionStorage.setItem('resource_availability_filter', 'all-availability');
                $('.availability-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Availability <span class="caret"></span>');
            }
        }
    }
    
    // Initialize Bootstrap dropdowns
    $('.dropdown-toggle').dropdown();
    
    // Handle location filter clicks
    $('.location-dropdown a').on('click', function(e) {
        e.preventDefault();
        var filter = $(this).data('filter');
        console.log('Location filter clicked:', filter);
        sessionStorage.setItem('resource_location_filter', filter);
        applyFilters();
    });
    
    // Handle resource type filter clicks
    $('.resource-type-dropdown a').on('click', function(e) {
        e.preventDefault();
        var filter = $(this).data('filter');
        console.log('Resource type filter clicked:', filter);
        sessionStorage.setItem('resource_type_filter', filter);
        applyFilters();
    });
    
    // Handle employee filter clicks
    $('.employee-dropdown a').on('click', function(e) {
        e.preventDefault();
        var filter = $(this).data('filter');
        var employeeName = $(this).text().trim();
        console.log('Employee filter clicked:', filter, employeeName);
        
        // Update button text and styling immediately
        var $button = $('.employee-dropdown').closest('.btn-group').find('.dropdown-toggle');
        $button
            .html(employeeName + ' <span class="caret"></span>')
            .addClass('active')
            .css('width', 'auto')
            .css('min-width', Math.max(employeeName.length * 8, 150) + 'px');
            
        sessionStorage.setItem('resource_employee_filter', filter);
        applyFilters();
    });
    
    // Handle availability filter clicks
    $('.availability-dropdown a').on('click', function(e) {
        e.preventDefault();
        var filter = $(this).data('filter');
        console.log('Availability filter clicked:', filter);
        sessionStorage.setItem('resource_availability_filter', filter);
        applyFilters();
    });
    
    // Apply filters on page load
    applyFilters();
});
</script>

<?php $this->load->view("partial/footer"); ?>
