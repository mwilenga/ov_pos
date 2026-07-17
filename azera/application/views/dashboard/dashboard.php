<?php $this->load->view("partial/header"); ?>

<!-- Include dashboard CSS -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/dashboard.css'); ?>"/>

<div class="dashboard-container">
    <!-- Dashboard selector dropdown - only visible in dashboard view -->
    <div class="dashboard-header">
        <div class="row">
            <div class="col-xs-12 text-center">
                <h3><?php 
                // Get the name of the selected dashboard
                $dashboard_name = isset($available_dashboards[$dashboard_id]) ? $available_dashboards[$dashboard_id] : $this->lang->line('common_dashboard');
                echo $dashboard_name; 
                ?></h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="dashboard-controls">
                    <!-- Centered date picker -->
                    <div class="text-center">
                        <input type="text" class="form-control input-sm" id="daterangepicker" style="width: 230px; display: inline-block;">
                    </div>
                    
                    <!-- Right-aligned dashboard selector -->
                    <div class="pull-right" style="margin-top: -34px;">
                        <select id="dashboard-select" class="form-control input-sm" style="width: 180px;">
                            <?php foreach ($available_dashboards as $id => $name): ?>
                                <option value="<?php echo $id; ?>" <?php echo ($id == $dashboard_id) ? 'selected' : ''; ?>>
                                    <?php echo $name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard content area -->
    <div class="dashboard-content">
        <!-- Summary metric cards -->
        <div class="row summary-cards">
            <!-- Total Sales Card -->
            <div class="col-md-3 col-sm-6">
                <div class="metric-card">
                    <div class="metric-title"><?php echo $this->lang->line('common_total_sales'); ?></div>
                    <div class="metric-value"><?php echo $currency_symbol; ?><span id="total-sales">--</span></div>
                    <div class="metric-change">
                        <span id="sales-change-icon" class=""></span>
                        <span id="sales-change">--</span> <?php echo $this->lang->line('common_from_last_month'); ?>
                    </div>
                    <div class="metric-icon sales-icon"><span class="glyphicon glyphicon-usd"></span></div>
                </div>
            </div>
            
            <!-- Total Profit Card -->
            <div class="col-md-3 col-sm-6">
                <div class="metric-card">
                    <div class="metric-title"><?php echo $this->lang->line('common_total_profit'); ?></div>
                    <div class="metric-value"><?php echo $currency_symbol; ?><span id="total-profit">--</span></div>
                    <div class="metric-change">
                        <span id="profit-change-icon" class=""></span>
                        <span id="profit-change">--</span> <?php echo $this->lang->line('common_from_last_month'); ?>
                    </div>
                    <div class="metric-icon profit-icon"><span class="glyphicon glyphicon-stats"></span></div>
                </div>
            </div>
            
            <!-- Total Expenses Card -->
            <div class="col-md-3 col-sm-6">
                <div class="metric-card">
                    <div class="metric-title"><?php echo $this->lang->line('common_total_expenses'); ?></div>
                    <div class="metric-value"><?php echo $currency_symbol; ?><span id="total-expenses">--</span></div>
                    <div class="metric-change">
                        <span id="expenses-change-icon" class=""></span>
                        <span id="expenses-change">--</span> <?php echo $this->lang->line('common_from_last_month'); ?>
                    </div>
                    <div class="metric-icon expenses-icon"><span class="glyphicon glyphicon-credit-card"></span></div>
                </div>
            </div>
            
            <!-- Total Items Sold Card -->
            <div class="col-md-3 col-sm-6">
                <div class="metric-card">
                    <div class="metric-title"><?php echo $this->lang->line('common_total_items'); ?></div>
                    <div class="metric-value"><span id="total-items">--</span></div>
                    <div class="metric-change">
                        <span id="items-change-icon" class=""></span>
                        <span id="items-change">--</span> <?php echo $this->lang->line('common_from_last_month'); ?>
                    </div>
                    <div class="metric-icon items-icon"><span class="glyphicon glyphicon-tag"></span></div>
                </div>
            </div>
        </div>
        
        <!-- Charts and Quick Links Row -->
        <div class="row equal-height-row">
            <!-- Profit/Loss Chart Widget (60%) -->
            <div class="col-md-8">
                <div class="chart-container">
                    <div class="chart-header">
                        <h4><?php echo $this->lang->line('common_profit_loss'); ?></h4>
                    </div>
                    <div class="chart-body">
                        <canvas id="profit-loss-chart" height="320"></canvas>
                        <div id="chart-loading" class="chart-loading">
                            <i class="glyphicon glyphicon-refresh spin"></i>
                        </div>
                        <div id="chart-no-data" class="chart-no-data" style="display:none;">
                            <?php echo $this->lang->line('common_no_data'); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sales by Category Chart Widget (40%) -->
            <div class="col-md-4">
                <div class="chart-container">
                    <div class="chart-header">
                        <h4><?php echo $this->lang->line('common_sales_by_category'); ?></h4>
                    </div>
                    <div class="chart-body">
                        <canvas id="category-chart" height="320"></canvas>
                        <div id="category-chart-loading" class="chart-loading">
                            <i class="glyphicon glyphicon-refresh spin"></i>
                        </div>
                        <div id="category-chart-no-data" class="chart-no-data" style="display:none;">
                            <?php echo $this->lang->line('common_no_data'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Sellers Widget (30%) -->
            <div class="col-md-6">
                <div class="quick-links-container">
                    <div class="quick-links-header">
                        <h4><?php echo $this->lang->line('common_best_sellers'); ?></h4>
                    </div>
                    <div class="quick-links-body">
                        <div class="top-selling-table">
                            <div class="top-selling-header">
                                <div class="rank-col">#</div>
                                <div class="product-col"><?php echo $this->lang->line('common_product'); ?></div>
                                <div class="qty-col"><?php echo $this->lang->line('common_qty'); ?></div>
                                <div class="sales-col"><?php echo $this->lang->line('common_sales'); ?></div>
                            </div>
                            <div class="top-selling-body" id="top-selling-list" height="320">
                                <!-- Items will be injected by JS -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Low Inventory Widget -->
            <div class="col-md-6">
                <div class="quick-links-container">
                    <div class="quick-links-header">
                        <h4><?php echo $this->lang->line('common_low_inventory'); ?></h4>
                        <div class="inventory-filters">
                            <span class="inventory-filter out-stock active"><?php echo $this->lang->line('common_out_of_stock'); ?></span>
                            <span class="inventory-filter low-stock"><?php echo $this->lang->line('common_low_stock'); ?></span>
                        </div>
                    </div>
                    <div class="quick-links-body">
                        <div class="top-selling-table">
                            <div class="top-selling-header">
                                <div class="rank-col">#</div>
                                <div class="product-col"><?php echo $this->lang->line('common_product'); ?></div>
                                <div class="qty-col"><?php echo $this->lang->line('common_reorder_level'); ?></div>
                                <div class="sales-col"><?php echo $this->lang->line('common_stock'); ?></div>
                            </div>
                            <div class="top-selling-body" id="low-inventory-list" height="320">
                                <!-- Items will be injected by JS -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Accounts Payable Widget (50% Width) and Cash Flow Chart Widget (50% Width) -->
        <div class="row equal-height-row">
            <!-- Accounts Receivable Widget (50%) -->
            <div class="col-md-6">
                <div class="quick-links-container receivables-container">
                    <div class="quick-links-header">
                        <h4><?php echo $this->lang->line('common_receivables'); ?></h4>
                        <div class="pull-right">
                            <a href="javascript:void(0);" id="view-receivables-report" class="small-link">
                                <?php echo $this->lang->line('common_view_report'); ?>
                            </a>
                        </div>
                    </div>
                    <div class="quick-links-body receivables-body">
                        <div class="receivables-content">
                            <h5><?php echo $this->lang->line('common_amount_yet_to_receive'); ?></h5>
                            <div class="receivables-amount">
                                <?php echo $currency_symbol; ?> <span id="total-receivables">--</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
        <!-- Accounts Payable Widget (50%) -->
            <div class="col-md-6">
                <div class="quick-links-container payables-container">
                    <div class="quick-links-header">
                        <h4><?php echo $this->lang->line('common_payables'); ?></h4>
                        <div class="pull-right">
                            <a href="javascript:void(0);" id="view-payables-report" class="small-link">
                                <?php echo $this->lang->line('common_view_report'); ?>
                            </a>
                        </div>
                    </div>
                    <div class="quick-links-body payables-body">
                        <div class="payables-content">
                            <h5><?php echo $this->lang->line('common_amount_yet_to_pay'); ?></h5>
                            <div class="payables-amount">
                                <?php echo $currency_symbol; ?> <span id="total-payables">--</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Cash Flow Chart Widget (50%) -->
            <div class="col-md-12">
                <div class="chart-container">
                    <div class="chart-header">
                        <h4><?php echo $this->lang->line('common_cash_flow'); ?></h4>
                    </div>
                    <div class="chart-body">
                        <canvas id="cashflow-chart" height="320"></canvas>
                        <div id="cashflow-chart-loading" class="chart-loading">
                            <i class="glyphicon glyphicon-refresh spin"></i>
                        </div>
                        <div id="cashflow-chart-no-data" class="chart-no-data" style="display:none;">
                            <?php echo $this->lang->line('common_no_data'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js for rendering charts -->
<script src="<?php echo base_url('js/chart.min.js'); ?>"></script>

<script type="text/javascript">
    var CURRENCY_SYMBOL = '<?php echo $currency_symbol; ?>';

    function formatCurrency(value) {
        return CURRENCY_SYMBOL + parseFloat(value).toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,");
    }
    
    function formatNumber(value) {
        // Format with no decimal places to match the payables format
        return parseFloat(value).toLocaleString('en', {minimumFractionDigits: 0, maximumFractionDigits: 0});
    }
    
    $(document).ready(function() {
        // Load the daterangepicker
        <?php $this->load->view('partial/daterangepicker'); ?>
        
        // Set last 30 days as the default date range
        var thirtyDaysAgo = "<?php echo date($this->config->item('dateformat'), strtotime('-29 days'));?>";
        var today = "<?php echo date($this->config->item('dateformat'));?>";
        
        // Set the daterangepicker start and end dates to last 30 days
        $('#daterangepicker').data('daterangepicker').setStartDate(thirtyDaysAgo);
        $('#daterangepicker').data('daterangepicker').setEndDate(today);
        
        // Initialize date variables for widget data
        var start_date = "<?php echo date('Y-m-d', strtotime('-29 days'));?>";
        var end_date = "<?php echo date('Y-m-d');?>";
        
        // Track current inventory filter
        var currentInventoryFilter = 'out-stock'; // Default to Out of Stock
        
        // Handle inventory filter clicks
        $('.inventory-filter').on('click', function() {
            var filterType = $(this).hasClass('out-stock') ? 'out-stock' : 'low-stock';
            
            // Skip if already active
            if (filterType === currentInventoryFilter) return;
            
            // Update active state
            $('.inventory-filter').removeClass('active');
            $(this).addClass('active');
            currentInventoryFilter = filterType;
            
            // Reset to first page when changing filter
            currentPage = 1;
            
            // Re-render low inventory items based on filter
            renderLowInventoryItems();
        });
        
        // Handle pagination clicks (delegated event for dynamically added controls)
        $('#low-inventory-list').on('click', '.pagination-prev:not(.disabled)', function() {
            currentPage--;
            renderLowInventoryItems();
        });
        
        $('#low-inventory-list').on('click', '.pagination-next:not(.disabled)', function() {
            currentPage++;
            renderLowInventoryItems();
        });

        // Handle date range picker changes
        $("#daterangepicker").on('apply.daterangepicker', function(ev, picker) {
            start_date = picker.startDate.format('YYYY-MM-DD');
            end_date = picker.endDate.format('YYYY-MM-DD');
            refreshDashboardWidgets();
        });

        // Initial load of widget data
        refreshDashboardWidgets();
        
        // Add event handler for the Accounts Payable report link
        $('#view-receivables-report').on('click', function() {
            window.location.href = '<?php echo site_url("reports/summary_receivables"); ?>/' + start_date + '/' + end_date;
        });

        $('#view-payables-report').on('click', function() {
            window.location.href = '<?php echo site_url("reports/summary_payables"); ?>/' + start_date + '/' + end_date;
        });

        // Store low inventory data globally so we can filter it
        var lowInventoryData = [];
        var currentPage = 1;
        var itemsPerPage = 10; // Number of items to show per page
        
        // Function to render low inventory items based on current filter and pagination
        function renderLowInventoryItems() {
            var lowInventoryList = $('#low-inventory-list');
            lowInventoryList.empty(); // Clear previous items
            
            // Filter items based on current filter
            var filteredItems = lowInventoryData.filter(function(item) {
                // Safely parse numeric values with fallbacks for invalid data
                var quantity = parseFloat(item.quantity) || 0;
                var reorderLevel = parseFloat(item.reorder_level) || 0;
                
                if (currentInventoryFilter === 'out-stock') {
                    // Out of Stock: only show items with quantity <= 0
                    return quantity <= 0;
                } else {
                    // Low Stock: show items with quantity > 0 but below reorder level
                    var isLowStock = (quantity > 0 && reorderLevel > 0 && quantity <= reorderLevel);
                    return isLowStock;
                }
            });
            
            // Calculate pagination
            var totalItems = filteredItems.length;
            var totalPages = Math.ceil(totalItems / itemsPerPage);
            
            // Ensure current page is valid
            if (currentPage < 1) currentPage = 1;
            if (currentPage > totalPages) currentPage = totalPages;
            
            // Get current page items
            var startIndex = (currentPage - 1) * itemsPerPage;
            var endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            var currentPageItems = filteredItems.slice(startIndex, endIndex);
            
            console.log('Filtered items:', filteredItems.length, 'Page:', currentPage, 'of', totalPages);
            
            if (currentPageItems && currentPageItems.length > 0) {
                // Render items
                $.each(currentPageItems, function(index, item) {
                    var rank = ('0' + (startIndex + index + 1)).slice(-2); // Format rank with leading zero
                    var stock_display;
                    var quantity = parseFloat(item.quantity) || 0;
                    
                    if (quantity <= 0) {
                        stock_display = '<span class="badge out-of-stock-badge"><?php echo $this->lang->line('common_out_of_stock'); ?></span>';
                    } else {
                        stock_display = formatQuantity(item.quantity);
                    }
                    
                    var row = '<div class="top-selling-row">' +
                                 '<div class="rank-col">' + rank + '</div>' +
                                 '<div class="product-col">' + item.name + '</div>' +
                                 '<div class="qty-col">' + formatQuantity(item.reorder_level) + '</div>' +
                                 '<div class="sales-col">' + stock_display + '</div>' +
                             '</div>';
                    lowInventoryList.append(row);
                });
                
                // Add pagination controls if more than one page
                if (totalPages > 1) {
                    var paginationHtml = '<div class="pagination-controls">';
                    
                    // Previous button
                    if (currentPage > 1) {
                        paginationHtml += '<span class="pagination-prev"><i class="glyphicon glyphicon-chevron-left"></i></span>';
                    } else {
                        paginationHtml += '<span class="pagination-prev disabled"><i class="glyphicon glyphicon-chevron-left"></i></span>';
                    }
                    
                    // Page indicator
                    paginationHtml += '<span class="pagination-info">Page ' + currentPage + ' of ' + totalPages + '</span>';
                    
                    // Next button
                    if (currentPage < totalPages) {
                        paginationHtml += '<span class="pagination-next"><i class="glyphicon glyphicon-chevron-right"></i></span>';
                    } else {
                        paginationHtml += '<span class="pagination-next disabled"><i class="glyphicon glyphicon-chevron-right"></i></span>';
                    }
                    
                    paginationHtml += '</div>';
                    lowInventoryList.append(paginationHtml);
                }
            } else {
                lowInventoryList.append('<div class="no-data-row"><?php echo $this->lang->line('common_no_data'); ?></div>');
            }
        }
        
        // Function to refresh all dashboard widgets based on date range
        function refreshDashboardWidgets() {
            console.log('Refreshing dashboard with date range:', start_date, 'to', end_date);
            
            // Show loading indicators
            $('#total-sales, #total-profit, #total-transactions, #total-items, #total-payables').html('<i class="glyphicon glyphicon-refresh spin"></i>');
            $('#sales-change, #profit-change, #transactions-change, #items-change').html('--');
            $('#chart-loading').show();
            $('#chart-no-data').hide();
            $('#category-chart-loading').show();
            $('#category-chart-no-data').hide();
            $('#cashflow-chart-loading').show();
            $('#cashflow-chart-no-data').hide();
            
            // Fetch accounts receivable data
            $.ajax({
                url: '<?php echo site_url("dashboard/get_receivables_data"); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    if (response.success) {
                        // Update receivables amount
                        $('#total-receivables').text(formatNumber(response.data.total_receivables));
                    } else {
                        console.error('Error loading receivables data:', response.message);
                        $('#total-receivables').text('--');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error loading receivables data:', error);
                    $('#total-receivables').text('--');
                }
            });
            
            // Fetch accounts payable data
            $.ajax({
                url: '<?php echo site_url("dashboard/get_payables_data"); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    if (response.success) {
                        // Update payables amount
                        $('#total-payables').text(formatNumber(response.data.total_payables));
                    } else {
                        console.error('Error loading payables data:', response.message);
                        $('#total-payables').text('--');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error loading payables data:', error);
                    $('#total-payables').text('--');
                }
            });
            
            // Fetch summary metrics data
            $.ajax({
                url: '<?php echo site_url("dashboard/get_summary_data"); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    if (response.success) {
                        updateSummaryMetrics(response.data);
                    } else {
                        console.error('Error loading dashboard data:', response.message);
                        // Show error state
                        showErrorState();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    // Show error state
                    showErrorState();
                }
            });
            
            // Fetch profit/loss chart data
            $.ajax({
                url: '<?php echo site_url("dashboard/get_chart_data"); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    if (response.success && response.data) {
                        updateProfitLossChart(response.data);
                    } else {
                        console.error('Error loading chart data:', response.message);
                        // Show no data message
                        $('#chart-loading').hide();
                        $('#chart-no-data').show();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    // Show no data message
                    $('#chart-loading').hide();
                    $('#chart-no-data').show();
                }
            });
            
            // Fetch category chart data
            console.log('Fetching category chart data via AJAX');
            
            $.ajax({
                url: '<?php echo site_url("dashboard/get_category_data"); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    console.log('Category chart data loaded successfully');
                    if (response.success && response.data) {
                        updateCategoryChart(response.data);
                    } else {
                        console.error('Error loading category chart data:', response.message);
                        // Show no data message
                        $('#category-chart-loading').hide();
                        $('#category-chart-no-data').show();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    console.error('Status:', status);
                    console.error('Response:', xhr.responseText ? xhr.responseText.substring(0, 100) : 'No response');
                    // Show no data message
                    $('#category-chart-loading').hide();
                    $('#category-chart-no-data').show();
                }
            });
            
            // Fetch cash flow chart data
            $.ajax({
                url: '<?php echo site_url("dashboard/get_cashflow_data"); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function(response) {
                    if (response.success && response.data) {
                        updateCashFlowChart(response.data);
                    } else {
                        console.error('Error loading cash flow chart data:', response.message);
                        // Show no data message
                        $('#cashflow-chart-loading').hide();
                        $('#cashflow-chart-no-data').show();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error loading cash flow data:', error);
                    // Show no data message
                    $('#cashflow-chart-loading').hide();
                    $('#cashflow-chart-no-data').show();
                }
            });
        }
        


    function formatQuantity(num) {
        return parseFloat(num).toFixed(1);
    }

    // Format numbers with commas for thousands (only for numeric values)
    function formatNumber(num) {
        if (typeof num === 'number') {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        } else {
            // If already formatted as string, return as is
            return num;
        }
    }
    
    function updateSummaryMetrics(data) {
        

        
        // Update Sales card - backend now sends pre-formatted values
        $('#total-sales').text(formatNumber(data.sales.total));
        updateChangeIndicator('sales', data.sales.change);
        
        // Update Profit card - backend now sends pre-formatted values
        $('#total-profit').text(formatNumber(data.profit.total));
        updateChangeIndicator('profit', data.profit.change);
        
        // Update Expenses card
        $('#total-expenses').text(formatNumber(data.expenses.total));
        updateChangeIndicator('expenses', data.expenses.change);
        
        // Update Inventory Value card
        $('#total-items').text(formatNumber(data.inventory.total));
        updateChangeIndicator('items', data.inventory.change);

        // Update Top Selling Products list
        var topSellingList = $('#top-selling-list');
        topSellingList.empty(); // Clear previous items
        if (data.top_selling_products && data.top_selling_products.length > 0) {
            $.each(data.top_selling_products, function(index, product) {
                var total_sales = product.quantity_purchased * product.unit_price;
                var rank = ('0' + (index + 1)).slice(-2); // Format rank with leading zero
                var row = '<div class="top-selling-row">' +
                              '<div class="rank-col">' + rank + '</div>' +
                              '<div class="product-col">' + product.name + '</div>' +
                              '<div class="qty-col"><span class="badge quantity-badge">' + formatQuantity(product.quantity_purchased) + '</span></div>' +
                              '<div class="sales-col">' + formatCurrency(total_sales) + '</div>' +
                          '</div>';
                topSellingList.append(row);
            });
        } else {
            topSellingList.append('<div class="no-data-row"><?php echo $this->lang->line('common_no_data'); ?></div>');
        }

        // Store low inventory items globally and render based on current filter
        if (data.low_inventory_items && data.low_inventory_items.length > 0) {
            lowInventoryData = data.low_inventory_items;
            renderLowInventoryItems();
        } else {
            lowInventoryData = [];
            var lowInventoryList = $('#low-inventory-list');
            lowInventoryList.empty();
            lowInventoryList.append('<div class="no-data-row"><?php echo $this->lang->line('common_no_data'); ?></div>');
        }
    }
        
        function updateChangeIndicator(metric, changeValue) {
            var changeElement = $('#' + metric + '-change');
            var iconElement = $('#' + metric + '-change-icon');
            
            // Reset classes
            iconElement.removeClass('positive negative glyphicon glyphicon-arrow-up glyphicon-arrow-down');
            
            if (changeValue > 0) {
                // Positive change
                changeElement.text(changeValue + '%');
                changeElement.addClass('positive');
                iconElement.addClass('positive glyphicon glyphicon-arrow-up');
            } else if (changeValue < 0) {
                // Negative change
                changeElement.text(Math.abs(changeValue) + '%');
                changeElement.addClass('negative');
                iconElement.addClass('negative glyphicon glyphicon-arrow-down');
            } else {
                // No change
                changeElement.text('0%');
            }
        }
        
        function showErrorState() {
            $('#total-sales, #total-profit, #total-transactions, #total-items').text('--');
            $('#sales-change, #profit-change, #transactions-change, #items-change').text('Error');
        }
        
        // Chart instance references
        var profitLossChart = null;
        var categoryChart = null;
        
        // Function to update the profit/loss chart with new data
        function updateProfitLossChart(data) {
            // Hide loading indicator
            $('#chart-loading').hide();
            
            // If there's no data, show no-data message
            if (!data || !data.labels || data.labels.length === 0) {
                $('#chart-no-data').show();
                return;
            }
            
            // Get currency symbol
            var currencySymbol = data.currency_symbol || '<?php echo $currency_symbol; ?>';
            
            // Prepare chart configuration
            var chartConfig = {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: data.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += currencySymbol + context.parsed.y.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                                    }
                                    return label;
                                }
                            }
                        },
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                // Include currency symbol in y axis labels
                                callback: function(value) {
                                    return currencySymbol + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                                }
                            },
                            grid: {
                                drawBorder: false,
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                drawBorder: false,
                                color: 'rgba(0,0,0,0.05)'
                            }
                        }
                    },
                    elements: {
                        line: {
                            tension: 0.4 // Smooth curves
                        },
                        point: {
                            radius: 4,
                            hitRadius: 10,
                            hoverRadius: 6
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            };
            
            // If chart already exists, destroy it before creating a new one
            if (profitLossChart) {
                profitLossChart.destroy();
            }
            
            // Create chart
            var ctx = document.getElementById('profit-loss-chart').getContext('2d');
            profitLossChart = new Chart(ctx, chartConfig);
        }
        
        // Function to update the category sales pie chart
        function updateCashFlowChart(data) {
            // Hide loading indicator
            $('#cashflow-chart-loading').hide();
            
            // If there's no data, show no-data message
            if (!data || !data.labels || data.labels.length === 0) {
                $('#cashflow-chart-no-data').show();
                return;
            }
            
            $('#cashflow-chart-no-data').hide();
            
            // Create chart configuration
            var ctx = document.getElementById('cashflow-chart').getContext('2d');
            
            // Destroy existing chart if it exists
            if (window.cashflowChart) {
                window.cashflowChart.destroy();
            }
            
            window.cashflowChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: '<?php echo $this->lang->line("common_cash_in"); ?>',
                            data: data.cash_in,
                            backgroundColor: 'rgba(0, 123, 255, 0.7)',
                            borderWidth: 0
                        },
                        {
                            label: '<?php echo $this->lang->line("common_cash_out"); ?>',
                            data: data.cash_out,
                            backgroundColor: 'rgba(108, 117, 125, 0.7)',
                            borderWidth: 0
                        },
                        {
                            label: '<?php echo $this->lang->line("common_net_cash"); ?>',
                            data: data.net_cash,
                            type: 'line',
                            fill: false,
                            borderColor: '#fd7e14',
                            backgroundColor: 'rgba(253, 126, 20, 0.1)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true
                        },
                        y: {
                            stacked: false,
                            ticks: {
                                callback: function(value) {
                                    return data.currency_symbol + formatNumber(value);
                                }
                            }
                        }
                    },
                    elements: {
                        point: {
                            radius: 3,
                            hitRadius: 10,
                            hoverRadius: 5
                        },
                        line: {
                            tension: 0.2
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.dataset.label || '';
                                    const value = context.raw || 0;
                                    return label + ': ' + data.currency_symbol + formatNumber(value);
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });
        }
        
        function updateCategoryChart(data) {
            // Hide loading indicator
            $('#category-chart-loading').hide();
            
            // If there's no data, show no-data message
            if (!data || !data.labels || data.labels.length === 0) {
                $('#category-chart-no-data').show();
                return;
            }
            
            // Get currency symbol
            var currencySymbol = data.currency_symbol || '<?php echo $currency_symbol; ?>';
            
            // Config for the category pie chart
            var config = {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: data.values,
                        backgroundColor: data.colors,
                        borderWidth: 1
                    }],
                    labels: data.labels
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                boxWidth: 12,
                                padding: 10,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.label || '';
                                    var value = context.raw || 0;
                                    var total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    var percentage = Math.round((value / total) * 100);
                                    return label + ': ' + currencySymbol + value.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + 
                                           ' (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    },
                    cutout: '60%'
                }
            };
            
            // Get chart canvas
            var ctx = document.getElementById('category-chart').getContext('2d');
            
            // Destroy previous chart instance if it exists
            if (categoryChart) {
                categoryChart.destroy();
            }
            
            // Create new chart instance
            categoryChart = new Chart(ctx, config);
        }

        // Handle dashboard selection change
        $('#dashboard-select').change(function() {
            // Get selected dashboard ID
            var dashboardId = $(this).val();
            // Redirect to the selected dashboard
            window.location.href = '<?php echo site_url("dashboard"); ?>/' + dashboardId;
        });

        // Add toggle button to the top-right icons list in the header
        var toggleButton = $('<a class="btn btn-default btn-sm" id="view-toggle-btn" title="<?php echo $this->lang->line("common_menu_toggle"); ?>">' +
            '<span class="glyphicon glyphicon-th-list"></span>' +
            '</a>');
        
        // // Insert the toggle button into the header navbar
        // $('.navbar-right').prepend(toggleButton);

        // Handle toggle button click
        $('#view-toggle-btn').click(function() {
            // Redirect to home (menu view)
            window.location.href = '<?php echo site_url("home"); ?>';
        });

        // Add view toggle buttons to the header area
        var viewToggle = $('<div class="pull-right view-options">' +
            '<a href="<?php echo site_url("home"); ?>" class="btn btn-sm btn-default" title="<?php echo $this->lang->line("common_switch_to_menu"); ?>">' +
            '<span class="glyphicon glyphicon-th-list"> Menu</span>' +
            '</a>' +
            '</div>');
        
        // Add the toggle before the dashboard container
        $('.dashboard-container').before(viewToggle);

        // Load dashboard widgets based on selected dashboard
        loadDashboardWidgets('<?php echo $dashboard_id; ?>');
    });

    function loadDashboardWidgets(dashboardId) {
        // This function would be expanded to load widgets dynamically
        // For now, we'll just show a placeholder message
        var message = 'Loading ' + dashboardId + ' dashboard...';
        $('.dashboard-placeholder').html('<h4>' + message + '</h4>');
    }
    
    // Load dashboard widgets based on selected dashboard
    loadDashboardWidgets('<?php echo $dashboard_id; ?>');

</script>

<?php $this->load->view("partial/footer"); ?>
