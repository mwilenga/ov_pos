/// Sale model for mobile app
class SaleModel {
  final int? saleId;
  final DateTime saleTime;
  final int? customerId;
  final int employeeId;
  final String? comment;
  final double subtotal;
  final double tax;
  final double total;
  final int? invoiceNumber;
  final bool synced;
  final DateTime? lastSyncedAt;
  final int? remoteSaleId;
  final List<SaleItemModel> items;
  final List<SalePaymentModel> payments;

  SaleModel({
    this.saleId,
    required this.saleTime,
    this.customerId,
    required this.employeeId,
    this.comment,
    required this.subtotal,
    required this.tax,
    required this.total,
    this.invoiceNumber,
    this.synced = false,
    this.lastSyncedAt,
    this.remoteSaleId,
    required this.items,
    required this.payments,
  });

  Map<String, dynamic> toJson() {
    return {
      'sale_id': saleId,
      'sale_time': saleTime.toIso8601String(),
      'customer_id': customerId,
      'employee_id': employeeId,
      'comment': comment,
      'subtotal': subtotal,
      'tax': tax,
      'total': total,
      'invoice_number': invoiceNumber,
      'synced': synced,
      'last_synced_at': lastSyncedAt?.toIso8601String(),
      'remote_sale_id': remoteSaleId,
      'items': items.map((item) => item.toJson()).toList(),
      'payments': payments.map((payment) => payment.toJson()).toList(),
    };
  }
}

/// Sale item model
class SaleItemModel {
  final int? saleItemId;
  final int? saleId;
  final int itemId;
  final String description;
  final String? serialNumber;
  final int lineNumber;
  final double quantityPurchased;
  final double itemCostPrice;
  final double itemUnitPrice;
  final double discountPercent;
  final double itemTax;
  final int itemLocation;

  SaleItemModel({
    this.saleItemId,
    this.saleId,
    required this.itemId,
    required this.description,
    this.serialNumber,
    required this.lineNumber,
    required this.quantityPurchased,
    required this.itemCostPrice,
    required this.itemUnitPrice,
    this.discountPercent = 0.0,
    this.itemTax = 0.0,
    required this.itemLocation,
  });

  Map<String, dynamic> toJson() {
    return {
      'item_id': itemId,
      'description': description,
      'quantity': quantityPurchased,
      'unit_price': itemUnitPrice,
      'cost_price': itemCostPrice,
      'location_id': itemLocation,
    };
  }
}

/// Sale payment model
class SalePaymentModel {
  final int? paymentId;
  final int? saleId;
  final String paymentType;
  final double paymentAmount;
  final DateTime paymentDate;
  final String? employeeName;
  final String? comment;

  SalePaymentModel({
    this.paymentId,
    this.saleId,
    required this.paymentType,
    required this.paymentAmount,
    required this.paymentDate,
    this.employeeName,
    this.comment,
  });

  Map<String, dynamic> toJson() {
    return {
      'payment_type': paymentType,
      'payment_amount': paymentAmount,
    };
  }
}
