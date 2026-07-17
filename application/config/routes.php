<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'login';
$route['no_access/([^/]+)'] = 'no_access/index/$1';
$route['no_access/([^/]+)/([^/]+)'] = 'no_access/index/$1/$2';

$route['sales/index/([^/]+)'] = 'sales/manage/$1';
$route['sales/index/([^/]+)/([^/]+)'] = 'sales/manage/$1/$2';
$route['sales/index/([^/]+)/([^/]+)/([^/]+)'] = 'sales/manage/$1/$2/$3';

$route['receivings/index/([^/]+)'] = 'receivings/manage/$1';
$route['receivings/index/([^/]+)/([^/]+)'] = 'receivings/manage/$1/$2';
$route['receivings/index/([^/]+)/([^/]+)/([^/]+)'] = 'receivings/manage/$1/$2/$3';

$route['reports/(summary_:any)/([^/]+)/([^/]+)'] = 'reports/$1/$2/$3/$4';
$route['reports/summary_expenses_categories'] = 'reports/date_input_only';
$route['reports/summary_payments'] = 'reports/date_input_only';
$route['reports/summary_discounts'] = 'reports/summary_discounts_input';
$route['reports/summary_:any'] = 'reports/date_input';

$route['reports/(graphical_:any)/([^/]+)/([^/]+)'] = 'reports/$1/$2/$3/$4';
$route['reports/graphical_summary_expenses_categories'] = 'reports/date_input_only';
$route['reports/graphical_summary_discounts'] = 'reports/summary_discounts_input';
$route['reports/graphical_:any'] = 'reports/date_input';

$route['reports/(inventory_:any)/([^/]+)'] = 'reports/$1/$2';
$route['reports/inventory_summary'] = 'reports/inventory_summary_input';
$route['reports/(inventory_summary)/([^/]+)/([^/]+)/([^/]+)'] = 'reports/$1/$2';

$route['reports/(detailed_:any)/([^/]+)/([^/]+)/([^/]+)'] = 'reports/$1/$2/$3/$4';
$route['reports/detailed_sales'] = 'reports/date_input_sales';
$route['reports/detailed_receivings'] = 'reports/date_input_recv';

$route['reports/(specific_:any)/([^/]+)/([^/]+)/([^/]+)'] = 'reports/$1/$2/$3/$4';
$route['reports/specific_customer'] = 'reports/specific_customer_input';
$route['reports/specific_employee'] = 'reports/specific_employee_input';
$route['reports/specific_discount'] = 'reports/specific_discount_input';
$route['reports/specific_supplier'] = 'reports/specific_supplier_input';

// PWA Routes
$route['pwa/manifest\.json'] = 'pwa/manifest';
$route['pwa_sales/suspend_pwa'] = 'pwa_sales/suspend_pwa';
$route['pwa/secondary_display'] = 'pwa/secondary_display';
$route['pwa_sales/restore_suspended_sale'] = 'pwa_sales/restore_suspended_sale';
$route['pwa_sales/delete_suspended_sale'] = 'pwa_sales/delete_suspended_sale';
$route['pwa_sales/get_suspended_sales'] = 'pwa_sales/get_suspended_sales';
$route['pwa_sales/cancel_pwa'] = 'pwa_sales/cancel_pwa';
$route['pwa_sales/get_current_sale_id'] = 'pwa_sales/get_current_sale_id';
$route['items/get_item_quantity_by_location/([^/]+)/([^/]+)'] = 'items/get_item_quantity_by_location/$1/$2';

// Dashboard Routes
$route['dashboard'] = 'home/dashboard';
$route['dashboard/get_summary_data'] = 'dashboard/get_summary_data';
$route['dashboard/get_chart_data'] = 'dashboard/get_chart_data';
$route['dashboard/get_cashflow_data'] = 'dashboard/get_cashflow_data';
$route['dashboard/get_category_data'] = 'dashboard/get_category_data';
$route['dashboard/get_payables_data'] = 'dashboard/get_payables_data';
$route['dashboard/get_receivables_data'] = 'dashboard/get_receivables_data';
$route['dashboard/(:any)'] = 'home/dashboard/$1';

// Debug Routes
$route['groups/debug'] = 'groups/debug';

// Store Routes
$route['store'] = 'store/index';
$route['store/preview/(:any)'] = 'store/preview/$1';
$route['store/products'] = 'store/products';

// Mobile Device Management Routes (Web UI)
$route['mobile_devices'] = 'mobile_devices/index';
$route['mobile_devices/search'] = 'mobile_devices/search';
$route['mobile_devices/view/(:num)'] = 'mobile_devices/view_device/$1';
$route['mobile_devices/api_keys'] = 'mobile_devices/api_keys';
$route['mobile_devices/generate_key'] = 'mobile_devices/generate_key';
$route['mobile_devices/revoke_key'] = 'mobile_devices/revoke_key';
$route['mobile_devices/toggle_status'] = 'mobile_devices/toggle_status';
$route['mobile_devices/delete'] = 'mobile_devices/delete';
$route['mobile_devices/bulk_delete'] = 'mobile_devices/bulk_delete';

// Mobile API Routes
$route['api/employees_active'] = 'api/employees_active';
$route['api/login'] = 'api/login';
$route['api/login/pin'] = 'api/login_pin';
$route['api/logout'] = 'api/logout';
$route['api/devices/register'] = 'api/devices_register';
$route['api/devices/heartbeat'] = 'api/devices_heartbeat';
$route['api/devices/validate'] = 'api/devices_validate';
$route['api/items/sync'] = 'api/items_sync';
$route['api/items/search'] = 'api/items_search';
$route['api/items/(:num)/adjust'] = 'api/items_adjust/$1';
$route['api/items/(:num)'] = 'api/items_detail/$1';
$route['api/sales/sync'] = 'api/sales_sync';
$route['api/sales/(:num)'] = 'api/sales_detail/$1';
$route['api/sales'] = 'api/sales';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
