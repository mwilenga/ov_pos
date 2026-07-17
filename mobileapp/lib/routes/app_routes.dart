import 'package:flutter/material.dart';

import '../core/app_export.dart';
import '../presentation/device_setup_screen/device_setup_screen.dart';
import '../presentation/login_screen/login_screen.dart';
import '../presentation/dashboard_screen/dashboard_screen.dart';
import '../presentation/sales_register_screen/sales_register_screen.dart';
import '../presentation/checkout_screen/checkout_screen.dart';
import '../presentation/receipt_screen/receipt_screen.dart';
import '../presentation/more_menu_screen/more_menu_screen.dart';
import '../presentation/items_inventory_screen/items_inventory_screen.dart';
import '../presentation/items_screen/items_screen.dart';
import '../presentation/receipts_screen/receipts_screen.dart';
import '../presentation/suspended_sales_screen/suspended_sales_screen.dart';
import '../presentation/printer_settings_screen/printer_settings_screen.dart';
import '../presentation/profile_screen/profile_screen.dart';
import '../common/widgets/route_guard_widget.dart';

class AppRoutes {
  static const String deviceSetupScreen = '/device_setup';
  static const String loginScreen = '/login';
  static const String dashboardScreen = '/dashboard';
  static const String salesRegisterScreen = '/sales_register';
  static const String checkoutScreen = '/checkout';
  static const String receiptScreen = '/receipt';
  static const String suspendedSalesScreen = '/suspended_sales';
  static const String moreMenuScreen = '/more_menu';
  static const String itemsInventoryScreen = '/items_inventory';
  static const String itemsScreen = '/items';
  static const String receiptsScreen = '/receipts';
  static const String printerSettingsScreen = '/printer_settings';
  static const String profileScreen = '/profile';

  static const String initial = deviceSetupScreen;

  static Map<String, WidgetBuilder> routes = {
    deviceSetupScreen: (context) => const DeviceSetupScreen(),
    loginScreen: (context) => const LoginScreen(),
    dashboardScreen: (context) => const DashboardScreen(),
    salesRegisterScreen: (context) => const SalesRegisterScreen().withRouteGuard('sales', moduleName: 'Sales'),
    checkoutScreen: (context) => const CheckoutScreen().withRouteGuard('sales', moduleName: 'Checkout'),
    receiptScreen: (context) => const ReceiptScreen().withRouteGuard('sales', moduleName: 'Receipts'),
    suspendedSalesScreen: (context) => const SuspendedSalesScreen().withRouteGuard('sales', moduleName: 'Suspended Sales'),
    moreMenuScreen: (context) => const MoreMenuScreen(),
    itemsInventoryScreen: (context) => const ItemsInventoryScreen().withRouteGuard('items', moduleName: 'Items Inventory'),
    itemsScreen: (context) => const ItemsScreen().withRouteGuard('items', moduleName: 'Items'),
    receiptsScreen: (context) => const ReceiptsScreen().withRouteGuard('sales', moduleName: 'Receipt History'),
    printerSettingsScreen: (context) => const PrinterSettingsScreen(),
    profileScreen: (context) => const ProfileScreen(),
  };
}
