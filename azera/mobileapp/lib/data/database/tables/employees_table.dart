import 'package:drift/drift.dart';

/// Employees table - authentication and user account info
/// Matches ospos_employees from VendBox database
class Employees extends Table {
  IntColumn get personId => integer()();
  TextColumn get username => text().withLength(max: 255).unique()();
  IntColumn get deleted => integer().withDefault(const Constant(0))();
  TextColumn get language => text().withLength(max: 48).nullable()();
  TextColumn get languageCode => text().withLength(max: 8).nullable()();
  
  // Cached from joined ospos_people for offline use
  TextColumn get firstName => text().withLength(max: 255)();
  TextColumn get lastName => text().withLength(max: 255)();
  TextColumn get email => text().withLength(max: 255)();
  
  // Sync tracking
  BoolColumn get synced => boolean().withDefault(const Constant(true))();
  DateTimeColumn get lastSyncedAt => dateTime().nullable()();
  
  @override
  Set<Column> get primaryKey => {personId};
}
