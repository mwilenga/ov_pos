import 'package:drift/drift.dart';

class EmployeeLocationPermissions extends Table {
  IntColumn get personId => integer()();
  IntColumn get locationId => integer()();
  TextColumn get module => text()();

  @override
  Set<Column> get primaryKey => {personId, locationId, module};
}
