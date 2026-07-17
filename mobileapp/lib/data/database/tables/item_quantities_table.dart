import 'package:drift/drift.dart';

@DataClassName('ItemQuantityEntity')
class ItemQuantities extends Table {
  IntColumn get itemId => integer().named('item_id')();
  IntColumn get locationId => integer().named('location_id')();
  RealColumn get quantity => real().withDefault(const Constant(0))();
  DateTimeColumn get lastSyncedAt => dateTime().nullable().named('last_synced_at')();

  @override
  Set<Column> get primaryKey => {itemId, locationId};
}
