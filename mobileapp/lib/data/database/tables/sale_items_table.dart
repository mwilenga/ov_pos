import 'package:drift/drift.dart';

/// Sale items table - individual items in sales
/// Matches ospos_sales_items from VendBox database
class SaleItems extends Table {
  IntColumn get saleItemId => integer().autoIncrement()();
  IntColumn get saleId => integer()();
  IntColumn get itemId => integer()();
  TextColumn get description => text().withLength(max: 255)();
  TextColumn get serialNumber => text().withLength(max: 255).nullable()();
  IntColumn get lineNumber => integer()();
  RealColumn get quantityPurchased => real()();
  RealColumn get itemCostPrice => real()();
  RealColumn get itemUnitPrice => real()();
  RealColumn get discountPercent => real().withDefault(const Constant(0.0))();
  RealColumn get itemTax => real().withDefault(const Constant(0.0))();
  IntColumn get itemLocation => integer()();
}
