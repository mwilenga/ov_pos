class Item {
  final int itemId;
  final String name;
  final String category;
  final int? supplierId;
  final String? itemNumber;
  final String description;
  final double costPrice;
  final double unitPrice;
  final double reorderLevel;
  final double receivingQuantity;
  final String? picFilename;
  final bool allowAltDescription;
  final bool isSerialized;
  final int stockType;
  final int itemType;
  final bool allowBooking;
  final int bookingSlotDuration;
  final int maxCapacityPerSlot;
  final int? taxCategoryId;
  final double qtyPerPack;
  final String? packName;
  final int? lowSellItemId;
  final String hsnCode;
  final List<ItemQuantity> quantities;

  Item({
    required this.itemId,
    required this.name,
    required this.category,
    this.supplierId,
    this.itemNumber,
    required this.description,
    required this.costPrice,
    required this.unitPrice,
    required this.reorderLevel,
    required this.receivingQuantity,
    this.picFilename,
    required this.allowAltDescription,
    required this.isSerialized,
    required this.stockType,
    required this.itemType,
    required this.allowBooking,
    required this.bookingSlotDuration,
    required this.maxCapacityPerSlot,
    this.taxCategoryId,
    required this.qtyPerPack,
    this.packName,
    this.lowSellItemId,
    required this.hsnCode,
    this.quantities = const [],
  });

  factory Item.fromJson(Map<String, dynamic> json) {
    return Item(
      itemId: json['item_id'] as int,
      name: json['name'] as String,
      category: json['category'] as String,
      supplierId: json['supplier_id'] as int?,
      itemNumber: json['item_number'] as String?,
      description: json['description'] as String,
      costPrice: (json['cost_price'] as num).toDouble(),
      unitPrice: (json['unit_price'] as num).toDouble(),
      reorderLevel: (json['reorder_level'] as num).toDouble(),
      receivingQuantity: (json['receiving_quantity'] as num).toDouble(),
      picFilename: json['pic_filename'] as String?,
      allowAltDescription: json['allow_alt_description'] as bool,
      isSerialized: json['is_serialized'] as bool,
      stockType: json['stock_type'] as int,
      itemType: json['item_type'] as int,
      allowBooking: json['allow_booking'] as bool,
      bookingSlotDuration: json['booking_slot_duration'] as int,
      maxCapacityPerSlot: json['max_capacity_per_slot'] as int,
      taxCategoryId: json['tax_category_id'] as int?,
      qtyPerPack: (json['qty_per_pack'] as num).toDouble(),
      packName: json['pack_name'] as String?,
      lowSellItemId: json['low_sell_item_id'] as int?,
      hsnCode: json['hsn_code'] as String,
      quantities: (json['quantities'] as List<dynamic>?)
              ?.map((q) => ItemQuantity.fromJson(q as Map<String, dynamic>))
              .toList() ??
          [],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'item_id': itemId,
      'name': name,
      'category': category,
      'supplier_id': supplierId,
      'item_number': itemNumber,
      'description': description,
      'cost_price': costPrice,
      'unit_price': unitPrice,
      'reorder_level': reorderLevel,
      'receiving_quantity': receivingQuantity,
      'pic_filename': picFilename,
      'allow_alt_description': allowAltDescription,
      'is_serialized': isSerialized,
      'stock_type': stockType,
      'item_type': itemType,
      'allow_booking': allowBooking,
      'booking_slot_duration': bookingSlotDuration,
      'max_capacity_per_slot': maxCapacityPerSlot,
      'tax_category_id': taxCategoryId,
      'qty_per_pack': qtyPerPack,
      'pack_name': packName,
      'low_sell_item_id': lowSellItemId,
      'hsn_code': hsnCode,
      'quantities': quantities.map((q) => q.toJson()).toList(),
    };
  }
}

class ItemQuantity {
  final int locationId;
  final double quantity;

  ItemQuantity({
    required this.locationId,
    required this.quantity,
  });

  factory ItemQuantity.fromJson(Map<String, dynamic> json) {
    return ItemQuantity(
      locationId: json['location_id'] as int,
      quantity: (json['quantity'] as num).toDouble(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'location_id': locationId,
      'quantity': quantity,
    };
  }
}
