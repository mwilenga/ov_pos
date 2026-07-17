import 'package:drift/drift.dart';

@DataClassName('ItemEntity')
class Items extends Table {
  IntColumn get itemId => integer().named('item_id')();
  TextColumn get name => text().withLength(min: 1, max: 255)();
  TextColumn get category => text().withLength(max: 255)();
  IntColumn get supplierId => integer().nullable().named('supplier_id')();
  TextColumn get itemNumber => text().nullable().withLength(max: 255).named('item_number')();
  TextColumn get description => text().withLength(max: 255)();
  RealColumn get costPrice => real().named('cost_price')();
  RealColumn get unitPrice => real().named('unit_price')();
  RealColumn get reorderLevel => real().named('reorder_level').withDefault(const Constant(0))();
  RealColumn get receivingQuantity => real().named('receiving_quantity').withDefault(const Constant(1))();
  TextColumn get picFilename => text().nullable().withLength(max: 255).named('pic_filename')();
  BoolColumn get allowAltDescription => boolean().named('allow_alt_description').withDefault(const Constant(false))();
  BoolColumn get isSerialized => boolean().named('is_serialized').withDefault(const Constant(false))();
  IntColumn get stockType => integer().named('stock_type').withDefault(const Constant(0))();
  IntColumn get itemType => integer().named('item_type').withDefault(const Constant(0))();
  BoolColumn get deleted => boolean().withDefault(const Constant(false))();
  BoolColumn get allowBooking => boolean().named('allow_booking').withDefault(const Constant(false))();
  IntColumn get bookingSlotDuration => integer().named('booking_slot_duration').withDefault(const Constant(30))();
  IntColumn get maxCapacityPerSlot => integer().named('max_capacity_per_slot').withDefault(const Constant(1))();
  IntColumn get taxCategoryId => integer().nullable().named('tax_category_id')();
  RealColumn get qtyPerPack => real().named('qty_per_pack').withDefault(const Constant(1))();
  TextColumn get packName => text().nullable().withLength(max: 8).named('pack_name')();
  IntColumn get lowSellItemId => integer().nullable().named('low_sell_item_id')();
  TextColumn get hsnCode => text().withLength(max: 32).named('hsn_code').withDefault(const Constant(''))();
  DateTimeColumn get lastSyncedAt => dateTime().nullable().named('last_synced_at')();

  @override
  Set<Column> get primaryKey => {itemId};
}
