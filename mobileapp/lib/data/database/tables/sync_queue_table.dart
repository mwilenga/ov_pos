import 'package:drift/drift.dart';

/// Sync queue table - tracks pending sync operations
class SyncQueue extends Table {
  IntColumn get id => integer().autoIncrement()();
  TextColumn get entityType => text().withLength(max: 50)(); // 'sale', 'inventory_adjustment', etc.
  IntColumn get entityId => integer()(); // Local ID of the entity
  TextColumn get operation => text().withLength(max: 20)(); // 'create', 'update', 'delete'
  TextColumn get payload => text()(); // JSON payload for the sync
  DateTimeColumn get createdAt => dateTime()();
  IntColumn get retryCount => integer().withDefault(const Constant(0))();
  TextColumn get lastError => text().nullable()();
  BoolColumn get synced => boolean().withDefault(const Constant(false))();
  DateTimeColumn get syncedAt => dateTime().nullable()();
}
