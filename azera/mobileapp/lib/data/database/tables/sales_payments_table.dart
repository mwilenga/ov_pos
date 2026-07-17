import 'package:drift/drift.dart';

/// Sales payments table - payment records for sales
/// Matches ospos_sales_payments from VendBox database
class SalesPayments extends Table {
  IntColumn get paymentId => integer().autoIncrement()();
  IntColumn get saleId => integer()();
  TextColumn get paymentType => text().withLength(max: 40)(); // cash, credit_card, etc.
  RealColumn get paymentAmount => real()();
  DateTimeColumn get paymentDate => dateTime()();
  TextColumn get employeeName => text().withLength(max: 255).nullable()();
  TextColumn get comment => text().withLength(max: 255).nullable()();
}
