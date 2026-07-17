import 'package:drift/drift.dart';

/// Sales table - offline sales transactions
/// Matches ospos_sales from VendBox database
class Sales extends Table {
  IntColumn get saleId => integer().autoIncrement()();
  DateTimeColumn get saleTime => dateTime()();
  IntColumn get customerId => integer().nullable()();
  IntColumn get employeeId => integer()();
  TextColumn get comment => text().withLength(max: 255).nullable()();
  RealColumn get subtotal => real().withDefault(const Constant(0.0))();
  RealColumn get tax => real().withDefault(const Constant(0.0))();
  RealColumn get total => real().withDefault(const Constant(0.0))();
  IntColumn get invoiceNumber => integer().nullable()();
  
  // Sale status for suspended sales
  TextColumn get saleStatus => text().withLength(max: 20).withDefault(const Constant('completed'))();
  
  // Sync tracking
  BoolColumn get synced => boolean().withDefault(const Constant(false))();
  DateTimeColumn get lastSyncedAt => dateTime().nullable()();
  IntColumn get remoteSaleId => integer().nullable()(); // VendBox sale ID after sync
}
