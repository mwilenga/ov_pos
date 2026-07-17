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

.table-card {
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

.table-card:hover {
    transform: translateY(-3px);
}

.table-card-header {
    padding: 10px 15px;
    background-color: #f5f5f5;
    border-bottom: 1px solid #eee;
}

.table-card-title {
    margin: 0;
    font-size: 16px;
    color: #333;
    font-weight: 600;
}

.table-card-amount {
    color: #d9534f;
    font-weight: bold;
    margin-top: 5px;
}

.table-card-content {
    padding: 10px 15px;
}

.location-info {
    margin-top: 5px;
    color: #666;
    font-size: 13px;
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

.table_holder{
    max-width: 100%;
    overflow-x: auto;
}

.legend-item {
    display: flex;
    align-items: center;
}


</style>

<div id="table_holder">
    <div class="container">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Tables</h3>
            </div>
            <div class="panel-body">
                <!-- Filter controls -->
                <div class="filters-container">
                    <h3 class="filter-title">Tables</h3>
                    <div class="filter-row">
                        <div class="btn-group">
                            <button type="button" class="btn filter-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" id="employee-filter-btn">
                                Employee <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu employee-dropdown">
                                <li><a href="#" data-filter="all-employees">All Employees</a></li>
                                <?php 
                                // Collect all unique employees from tables
                                $employees = array();
                                foreach($locations as $location_id => $location) {
                                    foreach($location['tables'] as $table_id => $table) {
                                        if($table['status']['occupied'] && !empty($table['status']['employee_name'])) {
                                            $employee_id = $table['status']['employee_id'];
                                            $employee_name = $table['status']['employee_name'];
                                            if(!isset($employees[$employee_id])) {
                                                $employees[$employee_id] = $employee_name;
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
                                Availability <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu availability-dropdown">
                                <li><a href="#" data-filter="all-availability">All</a></li>
                                <li><a href="#" data-filter="available">Available</a></li>
                                <li><a href="#" data-filter="occupied">Occupied</a></li>
                            </ul>
                        </div>
                        <div id="title_bar_sp" class="btn-toolbar">
                            <button class='btn btn-info btn-sm pull-right' onclick="window.location.href='<?php echo site_url('sales?from_tables=true'); ?>'">
                                <span class="glyphicon glyphicon-shopping-cart">&nbsp;</span><?php echo $this->lang->line('sales_register'); ?>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Table cards -->
                <div class="tables-container">
                    <?php foreach($locations as $location_id => $location): ?>
                        <div class="location-section" data-location-id="<?php echo $location_id; ?>">
                            <h3 class="location-title"><?php echo $location['location_name']; ?></h3>
                            
                            <div class="card-container">
                <?php foreach($location['tables'] as $table_id => $table): ?>
                    <div class="table-card <?php echo $table['status']['occupied'] ? 'occupied' : 'available'; ?>" <?php if($table['status']['occupied'] && !empty($table['status']['employee_id'])): ?>data-employee-id="<?php echo $table['status']['employee_id']; ?>"<?php endif; ?>>
                        <div class="table-card-header">
                            <h4 class="table-card-title"><?php echo $table['name']; ?></h4>
                            <?php if($table['status']['occupied']): ?>
                                <div class="table-card-amount">
                                    <?php echo to_currency($table['status']['pending_amount']); ?>
                                    <?php if(isset($suspended_sale['customer_name'])): ?>
                                        <div><?php echo $suspended_sale['customer_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="table-card-content">
                            <?php if($table['status']['occupied'] && !empty($table['status']['employee_name'])): ?>
                                <div style="margin-bottom: 5px; font-size: 0.9em;">
                                    <i class="glyphicon glyphicon-user"></i> <?php echo $table['status']['employee_name']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="location-info">
                                <?php echo $location['location_name']; ?>
                                <span class="status-indicator <?php echo $table['status']['occupied'] ? 'occupied' : 'available'; ?>"></span>
                            </div>
                            
                            <?php if($table['status']['occupied']): ?>
                                <div style="margin-top: 10px;">
                                    <a href="<?php echo site_url('sales') . '?sale_id=' . $table['status']['sale_id']; ?>" class="btn btn-warning btn-sm btn-block">
                                        <span class="glyphicon glyphicon-share-alt"></span> <?php echo $this->lang->line('sales_unsuspend_sale'); ?>
                                    </a>
                                </div>
                            <?php else: ?>
                                <div style="margin-top: 10px;">
                                    <a href="<?php echo site_url('sales') . '?table_selected=' . $table_id; ?>" class="btn btn-success btn-sm btn-block">
                                        <span class="glyphicon glyphicon-plus-sign"></span> <?php echo $this->lang->line('sales_new_sale'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                                <?php endforeach; ?>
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
    if(!sessionStorage.getItem('table_employee_filter')) {
        // Use the logged-in employee ID from the server
        sessionStorage.setItem('table_employee_filter', 'employee-<?php echo $logged_in_employee_id; ?>');
    }
    
    // Add visual indicator for the current employee filter
    var defaultEmployeeFilter = sessionStorage.getItem('table_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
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
        sessionStorage.setItem('table_employee_filter', 'employee-<?php echo $logged_in_employee_id; ?>');
        $('#employee-filter-btn')
            .html(loggedInName + ' <span class="caret"></span>')
            .addClass('active')
            .css('width', 'auto')
            .css('min-width', Math.max(loggedInName.length * 8, 150) + 'px');
    }
    
    // Auto refresh the page every 30 seconds to keep table status up to date
    var refreshTimeout = setTimeout(function() {
        var locationFilter = sessionStorage.getItem('table_location_filter') || 'all-locations';
        var availabilityFilter = sessionStorage.getItem('table_availability_filter') || 'all-availability';
        var employeeFilter = sessionStorage.getItem('table_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
        
        // Preserve filters when refreshing
        window.location.href = window.location.pathname + 
            '?location_filter=' + locationFilter + 
            '&availability_filter=' + availabilityFilter + 
            '&employee_filter=' + employeeFilter;
    }, 30000);
    
    // Clear any unnecessary class assignments (we're using PHP to set these)
    $('.table-card.available.occupied').removeClass('occupied').addClass('available');
    
    // Filter functionality
    function applyFilters() {
        var locationFilter = sessionStorage.getItem('table_location_filter') || 'all-locations';
        var availabilityFilter = sessionStorage.getItem('table_availability_filter') || 'all-availability';
        var employeeFilter = sessionStorage.getItem('table_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
        
        console.log('Applying filters - Location:', locationFilter, 'Availability:', availabilityFilter, 'Employee:', employeeFilter);
        
        // Show all tables and locations initially
        $('.table-card').show();
        $('.location-section').show();
        
        // Apply location filter first
        if (locationFilter !== 'all-locations') {
            var locationId = locationFilter.replace('location-', '');
            $('.location-section').hide();
            $('.location-section[data-location-id="' + locationId + '"]').show();
        }
        
        // Then apply availability filter
        if (availabilityFilter === 'available') {
            $('.table-card.occupied').hide();
        } else if (availabilityFilter === 'occupied') {
            $('.table-card.available').hide();
        }
        
        // Finally, apply employee filter
        if (employeeFilter !== 'all-employees') {
            var employeeId = employeeFilter.replace('employee-', '');
            $('.table-card:visible').each(function() {
                // Hide tables that don't match the selected employee
                if ($(this).data('employee-id') != employeeId) {
                    $(this).hide();
                }
            });
        }
        
        updateFilterButtonState();
    }
    
    function updateFilterButtonState() {
        var locationFilter = sessionStorage.getItem('table_location_filter') || 'all-locations';
        var availabilityFilter = sessionStorage.getItem('table_availability_filter') || 'all-availability';
        var employeeFilter = sessionStorage.getItem('table_employee_filter') || 'employee-<?php echo $logged_in_employee_id; ?>';
        
        console.log('Updating button states - Location:', locationFilter, 'Availability:', availabilityFilter, 'Employee:', employeeFilter);
        
        // Update Location dropdown text
        if (locationFilter === 'all-locations') {
            $('.location-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Location <span class="caret"></span>');
        } else {
            var locationName = $('.location-dropdown a[data-filter="' + locationFilter + '"]').text().trim();
            if (locationName) {
                $('.location-dropdown').closest('.btn-group').find('.dropdown-toggle').html(locationName + ' <span class="caret"></span>');
            } else {
                // Reset if we can't find the location name
                sessionStorage.setItem('table_location_filter', 'all-locations');
                $('.location-dropdown').closest('.btn-group').find('.dropdown-toggle').html('Location <span class="caret"></span>');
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
                sessionStorage.setItem('table_employee_filter', defaultFilter);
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
                sessionStorage.setItem('table_availability_filter', 'all-availability');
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
        sessionStorage.setItem('table_location_filter', filter);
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
            
        sessionStorage.setItem('table_employee_filter', filter);
        applyFilters();
    });
    
    // Handle availability filter clicks
    $('.availability-dropdown a').on('click', function(e) {
        e.preventDefault();
        var filter = $(this).data('filter');
        console.log('Availability filter clicked:', filter);
        sessionStorage.setItem('table_availability_filter', filter);
        applyFilters();
    });
    
    
    // Apply filters on page load
    applyFilters();
});
</script>

<?php $this->load->view("partial/footer"); ?>
