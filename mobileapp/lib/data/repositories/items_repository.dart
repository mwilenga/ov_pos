import 'package:drift/drift.dart';
import '../database/app_database.dart';
import '../services/api_service.dart';
import '../models/item_model.dart' as models;

class ItemsRepository {
  final AppDatabase _db;
  final ApiService _apiService;

  ItemsRepository(this._db, this._apiService);

  /// Sync items from backend to local database
  Future<void> syncItems({String? since, int locationId = 1}) async {
    try {
      final queryParams = {
        if (since != null) 'since': since,
        'location_id': locationId.toString(),
      };

      final response = await _apiService.get(
        '/api/items/sync',
        queryParameters: queryParams,
      );

      if (response.data['success'] == true) {
        final itemsList = response.data['items'] as List<dynamic>;
        final syncTimestamp = DateTime.parse(response.data['sync_timestamp']);

        // Clear existing items (full sync)
        if (since == null) {
          await _db.delete(_db.items).go();
          await _db.delete(_db.itemQuantities).go();
        }

        // Insert items and quantities
        for (final itemJson in itemsList) {
          final item = models.Item.fromJson(itemJson);

          // Insert/update item
          await _db.into(_db.items).insertOnConflictUpdate(
                ItemsCompanion(
                  itemId: Value(item.itemId),
                  name: Value(item.name),
                  category: Value(item.category),
                  supplierId: Value(item.supplierId),
                  itemNumber: Value(item.itemNumber),
                  description: Value(item.description),
                  costPrice: Value(item.costPrice),
                  unitPrice: Value(item.unitPrice),
                  reorderLevel: Value(item.reorderLevel),
                  receivingQuantity: Value(item.receivingQuantity),
                  picFilename: Value(item.picFilename),
                  allowAltDescription: Value(item.allowAltDescription),
                  isSerialized: Value(item.isSerialized),
                  stockType: Value(item.stockType),
                  itemType: Value(item.itemType),
                  deleted: Value(false),
                  allowBooking: Value(item.allowBooking),
                  bookingSlotDuration: Value(item.bookingSlotDuration),
                  maxCapacityPerSlot: Value(item.maxCapacityPerSlot),
                  taxCategoryId: Value(item.taxCategoryId),
                  qtyPerPack: Value(item.qtyPerPack),
                  packName: Value(item.packName),
                  lowSellItemId: Value(item.lowSellItemId),
                  hsnCode: Value(item.hsnCode),
                  lastSyncedAt: Value(syncTimestamp),
                ),
              );

          // Insert/update quantities
          for (final qty in item.quantities) {
            await _db.into(_db.itemQuantities).insertOnConflictUpdate(
                  ItemQuantitiesCompanion(
                    itemId: Value(item.itemId),
                    locationId: Value(qty.locationId),
                    quantity: Value(qty.quantity),
                    lastSyncedAt: Value(syncTimestamp),
                  ),
                );
          }
        }
      }
    } catch (e) {
      rethrow;
    }
  }

  /// Search items locally
  Future<List<ItemEntity>> searchItems({
    String? query,
    String? category,
    int? locationId,
  }) async {
    var selectQuery = _db.select(_db.items);

    if (query != null && query.isNotEmpty) {
      selectQuery = selectQuery
        ..where((item) =>
            item.name.like('%$query%') |
            item.itemNumber.like('%$query%') |
            item.description.like('%$query%'));
    }

    if (category != null && category.isNotEmpty) {
      selectQuery = selectQuery..where((item) => item.category.equals(category));
    }

    selectQuery = selectQuery
      ..where((item) => item.deleted.equals(false))
      ..orderBy([(item) => OrderingTerm.asc(item.name)]);

    return await selectQuery.get();
  }

  /// Get item by ID with quantities
  Future<ItemEntity?> getItemById(int itemId) async {
    return await (_db.select(_db.items)
          ..where((item) => item.itemId.equals(itemId)))
        .getSingleOrNull();
  }

  /// Get item quantities for a specific item
  Future<List<ItemQuantityEntity>> getItemQuantities(int itemId) async {
    return await (_db.select(_db.itemQuantities)
          ..where((qty) => qty.itemId.equals(itemId)))
        .get();
  }

  /// Get categories
  Future<List<String>> getCategories() async {
    final result = await (_db.selectOnly(_db.items)
          ..addColumns([_db.items.category])
          ..groupBy([_db.items.category]))
        .get();
    
    return result.map((row) => row.read(_db.items.category)!).toSet().toList();
  }
  
  /// Adjust inventory quantity
  Future<bool> adjustInventory({
    required int itemId,
    required int locationId,
    required double adjustment,
    String comment = 'Mobile inventory adjustment',
  }) async {
    try {
      final response = await _apiService.post(
        '/api/items/$itemId/adjust',
        data: {
          'location_id': locationId,
          'adjustment': adjustment,
          'comment': comment,
        },
      );
      
      if (response.data['success'] == true) {
        // Update local database with new quantity
        final newQuantity = response.data['new_quantity'] as num;
        await _db.into(_db.itemQuantities).insertOnConflictUpdate(
          ItemQuantitiesCompanion.insert(
            itemId: itemId,
            locationId: locationId,
            quantity: Value(newQuantity.toDouble()),
          ),
        );
        return true;
      }
      return false;
    } catch (e) {
      return false;
    }
  }

  /// Get total item count
  Future<int> getItemCount() async {
    final count = await (_db.selectOnly(_db.items)
          ..addColumns([_db.items.itemId.count()])
          ..where(_db.items.deleted.equals(false)))
        .getSingle();

    return count.read(_db.items.itemId.count()) ?? 0;
  }

  /// Get last sync timestamp
  Future<DateTime?> getLastSyncTimestamp() async {
    final result = await (_db.selectOnly(_db.items)
          ..addColumns([_db.items.lastSyncedAt])
          ..orderBy([OrderingTerm.desc(_db.items.lastSyncedAt)])
          ..limit(1))
        .getSingleOrNull();

    return result?.read(_db.items.lastSyncedAt);
  }

  /// Get all items (for sales screen)
  Future<List<ItemEntity>> getAllItems() async {
    return await (_db.select(_db.items)
          ..where((item) => item.deleted.equals(false))
          ..orderBy([(item) => OrderingTerm.asc(item.name)]))
        .get();
  }

  /// Get item quantity for specific location (for sales screen)
  Future<double> getItemQuantity(int itemId, int locationId) async {
    final result = await (_db.select(_db.itemQuantities)
          ..where((qty) => qty.itemId.equals(itemId) & qty.locationId.equals(locationId)))
        .getSingleOrNull();
    
    return result?.quantity ?? 0.0;
  }
}
