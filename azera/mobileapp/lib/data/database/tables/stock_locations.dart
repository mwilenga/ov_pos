import 'package:drift/drift.dart';

class StockLocations extends Table {
  IntColumn get locationId => integer()();
  TextColumn get locationName => text()();
  BoolColumn get deleted => boolean().withDefault(const Constant(false))();

  @override
  Set<Column> get primaryKey => {locationId};
}
