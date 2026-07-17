import 'dart:io';
import 'package:drift/drift.dart';
import 'package:drift/native.dart';
import 'package:path_provider/path_provider.dart';
import 'package:path/path.dart' as p;

import 'tables/people_table.dart';
import 'tables/employees_table.dart';
import 'tables/app_config_table.dart';
import 'tables/items_table.dart';
import 'tables/item_quantities_table.dart';
import 'tables/stock_locations.dart';
import 'tables/employee_location_permissions.dart';
import 'tables/sales_table.dart';
import 'tables/sale_items_table.dart';
import 'tables/sales_payments_table.dart';
import 'tables/sync_queue_table.dart';

part 'app_database.g.dart';

/// VendBox Mobile App Database
/// Offline-first SQLite database using Drift
@DriftDatabase(tables: [
  People,
  Employees,
  AppConfig,
  Items,
  ItemQuantities,
  StockLocations,
  EmployeeLocationPermissions,
  Sales,
  SaleItems,
  SalesPayments,
  SyncQueue,
])
class AppDatabase extends _$AppDatabase {
  AppDatabase() : super(_openConnection());

  @override
  int get schemaVersion => 6;

  @override
  MigrationStrategy get migration {
    return MigrationStrategy(
      onCreate: (Migrator m) async {
        await m.createAll();
      },
      onUpgrade: (Migrator m, int from, int to) async {
        if (from < 2) {
          // Add AppConfig table in version 2
          await m.createTable(appConfig);
        }
        if (from < 3) {
          // Add Items and ItemQuantities tables in version 3
          await m.createTable(items);
          await m.createTable(itemQuantities);
        }
        if (from < 4) {
          // Add StockLocations and EmployeeLocationPermissions in version 4
          await m.createTable(stockLocations);
          await m.createTable(employeeLocationPermissions);
        }
        if (from < 5) {
          // Add Sales, SaleItems, SalesPayments, and SyncQueue in version 5
          await m.createTable(sales);
          await m.createTable(saleItems);
          await m.createTable(salesPayments);
          await m.createTable(syncQueue);
        }
        if (from < 6) {
          // Add sale_status column to Sales table in version 6
          await m.addColumn(sales, sales.saleStatus);
        }
      },
    );
  }
}

LazyDatabase _openConnection() {
  return LazyDatabase(() async {
    final dbFolder = await getApplicationDocumentsDirectory();
    final file = File(p.join(dbFolder.path, 'vendbox.db'));
    
    return NativeDatabase.createInBackground(file);
  });
}
