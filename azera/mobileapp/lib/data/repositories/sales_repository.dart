import 'package:drift/drift.dart';
import 'package:flutter/foundation.dart';
import '../database/app_database.dart';
import '../services/api_service.dart';
import '../models/sale_model.dart';
import '../../presentation/sales_register_screen/sales_register_screen.dart';

class SalesRepository {
  final AppDatabase _db;
  final ApiService _apiService;

  SalesRepository(this._db, this._apiService);

  /// Create sale offline-first
  /// Saves to local DB immediately, queues for sync
  Future<int> createSale(SaleModel sale) async {
    int saleId = 0;
    
    await _db.transaction(() async {
      // Insert sale
      saleId = await _db.into(_db.sales).insert(
        SalesCompanion.insert(
          saleTime: sale.saleTime,
          customerId: Value(sale.customerId),
          employeeId: sale.employeeId,
          comment: Value(sale.comment),
          subtotal: Value(sale.subtotal),
          tax: Value(sale.tax),
          total: Value(sale.total),
          invoiceNumber: Value(sale.invoiceNumber),
          synced: const Value(false),
        ),
      );

      // Insert sale items
      for (final item in sale.items) {
        await _db.into(_db.saleItems).insert(
          SaleItemsCompanion.insert(
            saleId: saleId,
            itemId: item.itemId,
            description: item.description,
            serialNumber: Value(item.serialNumber),
            lineNumber: item.lineNumber,
            quantityPurchased: item.quantityPurchased,
            itemCostPrice: item.itemCostPrice,
            itemUnitPrice: item.itemUnitPrice,
            discountPercent: Value(item.discountPercent),
            itemTax: Value(item.itemTax),
            itemLocation: item.itemLocation,
          ),
        );
        
        // Update local inventory
        final currentQty = await (_db.selectOnly(_db.itemQuantities)
              ..where(_db.itemQuantities.itemId.equals(item.itemId))
              ..where(_db.itemQuantities.locationId.equals(item.itemLocation))
              ..addColumns([_db.itemQuantities.quantity]))
            .map((row) => row.read(_db.itemQuantities.quantity))
            .getSingleOrNull();

        if (currentQty != null) {
          await (_db.update(_db.itemQuantities)
                ..where((t) => t.itemId.equals(item.itemId))
                ..where((t) => t.locationId.equals(item.itemLocation)))
              .write(ItemQuantitiesCompanion(
            quantity: Value(currentQty - item.quantityPurchased),
          ));
        }
      }

      // Insert payments
      for (final payment in sale.payments) {
        await _db.into(_db.salesPayments).insert(
          SalesPaymentsCompanion.insert(
            saleId: saleId,
            paymentType: payment.paymentType,
            paymentAmount: payment.paymentAmount,
            paymentDate: payment.paymentDate,
            employeeName: Value(payment.employeeName),
            comment: Value(payment.comment),
          ),
        );
      }

      // Add to sync queue
      await _db.into(_db.syncQueue).insert(
        SyncQueueCompanion.insert(
          entityType: 'sale',
          entityId: saleId,
          operation: 'create',
          payload: _buildSyncPayload(sale, saleId),
          createdAt: DateTime.now(),
        ),
      );
    });

    return saleId;
  }

  /// Get today's sales total for employee and location
  Future<double> getTodaySalesTotal(int employeeId, int locationId) async {
    final today = DateTime.now();
    final startOfDay = DateTime(today.year, today.month, today.day);
    final endOfDay = startOfDay.add(const Duration(days: 1));

    // Get sales for today by this employee (exclude suspended sales)
    final salesQuery = _db.select(_db.sales)
      ..where((t) => t.employeeId.equals(employeeId))
      ..where((t) => t.saleTime.isBiggerOrEqualValue(startOfDay))
      ..where((t) => t.saleTime.isSmallerThanValue(endOfDay))
      ..where((t) => t.saleStatus.equals('completed'));

    try {
      final todaySales = await salesQuery.get();
      
      // Filter by location using sale items
      double total = 0.0;
      for (final sale in todaySales) {
        // Check if this sale has items from the specified location
        final hasItemsFromLocation = await (_db.select(_db.saleItems)
              ..where((t) => t.saleId.equals(sale.saleId))
              ..where((t) => t.itemLocation.equals(locationId)))
            .get();
        
        if (hasItemsFromLocation.isNotEmpty) {
          total += sale.total;
        }
      }
      
      return total;
    } catch (e) {
      return 0.0;
    }
  }

  /// Get today's transaction count for employee and location
  Future<int> getTodayTransactionCount(int employeeId, int locationId) async {
    final today = DateTime.now();
    final startOfDay = DateTime(today.year, today.month, today.day);
    final endOfDay = startOfDay.add(const Duration(days: 1));

    final salesQuery = _db.select(_db.sales)
      ..where((t) => t.employeeId.equals(employeeId))
      ..where((t) => t.saleTime.isBiggerOrEqualValue(startOfDay))
      ..where((t) => t.saleTime.isSmallerThanValue(endOfDay))
      ..where((t) => t.saleStatus.equals('completed'));

    final todaySales = await salesQuery.get();
    
    // Count sales that have items from the specified location
    int count = 0;
    for (final sale in todaySales) {
      final hasItemsFromLocation = await (_db.select(_db.saleItems)
            ..where((t) => t.saleId.equals(sale.saleId))
            ..where((t) => t.itemLocation.equals(locationId)))
          .get();
      
      if (hasItemsFromLocation.isNotEmpty) {
        count++;
      }
    }
    
    return count;
  }

  /// Get recent transactions for employee and location
  Future<List<Map<String, dynamic>>> getRecentTransactions(int employeeId, int locationId, {int limit = 5}) async {
    final today = DateTime.now();
    final startOfDay = DateTime(today.year, today.month, today.day);
    final endOfDay = startOfDay.add(const Duration(days: 1));

    final salesQuery = _db.select(_db.sales)
      ..where((t) => t.employeeId.equals(employeeId))
      ..where((t) => t.saleTime.isBiggerOrEqualValue(startOfDay))
      ..where((t) => t.saleTime.isSmallerThanValue(endOfDay))
      ..where((t) => t.saleStatus.equals('completed'))
      ..orderBy([(t) => OrderingTerm.desc(t.saleTime)]);

    final todaySales = await salesQuery.get();
    
    final List<Map<String, dynamic>> transactions = [];
    
    for (final sale in todaySales) {
      if (transactions.length >= limit) break;
      
      // Check if this sale has items from the specified location
      final hasItemsFromLocation = await (_db.select(_db.saleItems)
            ..where((t) => t.saleId.equals(sale.saleId))
            ..where((t) => t.itemLocation.equals(locationId)))
          .get();
      
      if (hasItemsFromLocation.isEmpty) {
        continue;
      }
      
      // Get payment method
      final payments = await (_db.select(_db.salesPayments)
            ..where((t) => t.saleId.equals(sale.saleId)))
          .get();
      
      final paymentMethod = payments.isNotEmpty ? payments.first.paymentType : 'Cash';
      
      transactions.add({
        'id': 'POS-${sale.saleId}',
        'customer': 'Walk-in', // TODO: Get customer name if customerId is set
        'amount': sale.total,
        'time': sale.saleTime,
        'method': paymentMethod,
        'saleId': sale.saleId,
      });
    }
    
    return transactions;
  }

  /// Suspend a sale with cart items
  Future<int> suspendSale({
    required List<CartItem> cartItems,
    required double subtotal,
    required double tax,
    required double total,
    required int employeeId,
    int? customerId,
    String? comment,
    List<dynamic>? payments,
  }) async {
    int saleId = 0;
    
    await _db.transaction(() async {
      // Insert suspended sale
      saleId = await _db.into(_db.sales).insert(
        SalesCompanion.insert(
          saleTime: DateTime.now(),
          customerId: Value(customerId),
          employeeId: employeeId,
          comment: Value(comment),
          subtotal: Value(subtotal),
          tax: Value(tax),
          total: Value(total),
          saleStatus: const Value('suspended'),
          synced: const Value(false),
        ),
      );

      // Insert sale items
      for (final cartItem in cartItems) {
        await _db.into(_db.saleItems).insert(
          SaleItemsCompanion.insert(
            saleId: saleId,
            itemId: int.parse(cartItem.product.id),
            description: cartItem.product.name,
            serialNumber: const Value(null), // No serial number for POS
            lineNumber: 1, // Default line number
            quantityPurchased: cartItem.quantity.toDouble(),
            itemCostPrice: cartItem.product.price * 0.7, // Assume 70% cost
            itemUnitPrice: cartItem.product.price,
            discountPercent: Value(cartItem.discountPercent ?? 0.0),
            itemLocation: 1, // TODO: Get from selected location provider
          ),
        );
      }

      // Insert payments if provided
      debugPrint('DEBUG: suspendSale - payments to save: ${payments?.length ?? 0}');
      if (payments != null && payments.isNotEmpty) {
        for (final payment in payments) {
          debugPrint('DEBUG: suspendSale - saving payment: $payment');
          // Handle both PaymentRecord objects and Map<String, dynamic>
          String method;
          double amount;
          DateTime timestamp;
          
          if (payment is Map<String, dynamic>) {
            method = payment['method'] as String;
            amount = (payment['amount'] as num).toDouble();
            timestamp = payment['timestamp'] as DateTime;
          } else {
            // Assume PaymentRecord-like object
            method = payment.method as String;
            amount = (payment.amount as num).toDouble();
            timestamp = payment.timestamp as DateTime;
          }
          
          await _db.into(_db.salesPayments).insert(
            SalesPaymentsCompanion.insert(
              saleId: saleId,
              paymentType: method,
              paymentAmount: amount,
              paymentDate: timestamp,
            ),
          );
        }
      }
    });

    return saleId;
  }

  /// Get all suspended sales for employee
  Future<List<Map<String, dynamic>>> getSuspendedSales(int employeeId) async {
    final salesQuery = _db.select(_db.sales)
      ..where((t) => t.employeeId.equals(employeeId))
      ..where((t) => t.saleStatus.equals('suspended'))
      ..orderBy([(t) => OrderingTerm.desc(t.saleTime)]);

    final suspendedSales = await salesQuery.get();
    
    final List<Map<String, dynamic>> sales = [];
    
    for (final sale in suspendedSales) {
      // Get items count for this sale
      final saleItems = await (_db.select(_db.saleItems)
            ..where((t) => t.saleId.equals(sale.saleId)))
          .get();
      
      sales.add({
        'id': 'POS-${sale.saleId}',
        'customer': 'Walk-in', // TODO: Get customer name if customerId is set
        'amount': sale.total ?? 0.0,
        'time': sale.saleTime,
        'saleId': sale.saleId,
        'itemsCount': saleItems.length,
      });
    }
    
    return sales;
  }

  /// Update an existing suspended sale with new cart data
  Future<void> updateSuspendedSale({
    required int saleId,
    required List<CartItem> cartItems,
    required double subtotal,
    required double tax,
    required double total,
    required int employeeId,
    int? customerId,
    String? comment,
    List<dynamic>? payments,
  }) async {
    // Update the main sale record
    await (_db.update(_db.sales)
          ..where((t) => t.saleId.equals(saleId)))
        .write(
          SalesCompanion(
            subtotal: Value(subtotal),
            tax: Value(tax),
            total: Value(total),
            customerId: customerId != null ? Value(customerId) : const Value.absent(),
            comment: comment != null ? Value(comment) : const Value.absent(),
          ),
        );
    
    // Delete existing sale items for this sale
    await (_db.delete(_db.saleItems)
          ..where((t) => t.saleId.equals(saleId)))
        .go();
    
    // Add new sale items
    for (int i = 0; i < cartItems.length; i++) {
      final cartItem = cartItems[i];
      await _db.into(_db.saleItems).insert(
        SaleItemsCompanion.insert(
          saleId: saleId,
          itemId: int.parse(cartItem.product.id),
          description: cartItem.product.name,
          serialNumber: const Value(null), // No serial number for POS
          lineNumber: i + 1,
          quantityPurchased: cartItem.quantity.toDouble(),
          itemCostPrice: 0.0, // TODO: Get from item data
          itemUnitPrice: cartItem.product.price,
          discountPercent: Value(cartItem.discountPercent ?? 0.0),
          itemTax: const Value(0.0), // TODO: Calculate if needed
          itemLocation: 1, // TODO: Get from current location
        ),
      );
    }

    // Update payments if provided
    debugPrint('DEBUG: updateSuspendedSale - payments to save: ${payments?.length ?? 0}');
    if (payments != null && payments.isNotEmpty) {
      // Delete existing payments for this sale
      await (_db.delete(_db.salesPayments)
            ..where((t) => t.saleId.equals(saleId)))
          .go();
      
      // Add new payments
      for (final payment in payments) {
        debugPrint('DEBUG: updateSuspendedSale - saving payment: $payment');
        // Handle both PaymentRecord objects and Map<String, dynamic>
        String method;
        double amount;
        DateTime timestamp;
        
        if (payment is Map<String, dynamic>) {
          method = payment['method'] as String;
          amount = (payment['amount'] as num).toDouble();
          timestamp = payment['timestamp'] as DateTime;
        } else {
          // Assume PaymentRecord-like object
          method = payment.method as String;
          amount = (payment.amount as num).toDouble();
          timestamp = payment.timestamp as DateTime;
        }
        
        await _db.into(_db.salesPayments).insert(
          SalesPaymentsCompanion.insert(
            saleId: saleId,
            paymentType: method,
            paymentAmount: amount,
            paymentDate: timestamp,
          ),
        );
      }
    }
  }

  /// Delete a sale (used for removing suspended sales after completion)
  Future<void> deleteSale(int saleId) async {
    // Delete sale items first (foreign key constraint)
    await (_db.delete(_db.saleItems)
          ..where((t) => t.saleId.equals(saleId)))
        .go();
    
    // Delete sale payments
    await (_db.delete(_db.salesPayments)
          ..where((t) => t.saleId.equals(saleId)))
        .go();
    
    // Delete the sale
    await (_db.delete(_db.sales)
          ..where((t) => t.saleId.equals(saleId)))
        .go();
  }

  /// Get suspended sales count for employee
  Future<int> getSuspendedSalesCount(int employeeId) async {
    final salesQuery = _db.select(_db.sales)
      ..where((t) => t.employeeId.equals(employeeId))
      ..where((t) => t.saleStatus.equals('suspended'));

    final suspendedSales = await salesQuery.get();
    return suspendedSales.length;
  }

  /// Get all receipts for employee and location
  Future<List<Map<String, dynamic>>> getAllReceipts(int employeeId, int locationId) async {
    final salesQuery = _db.select(_db.sales)
      ..where((t) => t.employeeId.equals(employeeId))
      ..where((t) => t.saleStatus.equals('completed'))
      ..orderBy([(t) => OrderingTerm.desc(t.saleTime)]);

    final allSales = await salesQuery.get();
    
    final List<Map<String, dynamic>> receipts = [];
    
    for (final sale in allSales) {
      // Check if this sale has items from the specified location
      final hasItemsFromLocation = await (_db.select(_db.saleItems)
            ..where((t) => t.saleId.equals(sale.saleId))
            ..where((t) => t.itemLocation.equals(locationId)))
          .get();
      
      if (hasItemsFromLocation.isEmpty) continue;
      
      // Get payment method
      final payments = await (_db.select(_db.salesPayments)
            ..where((t) => t.saleId.equals(sale.saleId)))
          .get();
      
      final paymentMethod = payments.isNotEmpty ? payments.first.paymentType : 'Cash';
      
      receipts.add({
        'id': 'POS-${sale.saleId}',
        'customer': 'Walk-in', // TODO: Get customer name if customerId is set
        'amount': sale.total,
        'subtotal': sale.subtotal,
        'tax': sale.tax,
        'time': sale.saleTime,
        'method': paymentMethod,
        'saleId': sale.saleId,
        'items': <dynamic>[], // Will be populated if needed
        'payments': <dynamic>[], // Will be populated if needed
      });
    }
    
    return receipts;
  }

  /// Get complete receipt details by saleId
  Future<Map<String, dynamic>?> getReceiptDetails(int saleId) async {
    final sale = await (_db.select(_db.sales)
          ..where((t) => t.saleId.equals(saleId)))
        .getSingleOrNull();
    
    if (sale == null) return null;
    
    // Get sale items
    final saleItems = await (_db.select(_db.saleItems)
          ..where((t) => t.saleId.equals(saleId)))
        .get();
    
    // Get item details for each sale item
    final items = <Map<String, dynamic>>[];
    double totalDiscount = 0.0;
    
    for (final saleItem in saleItems) {
      final item = await (_db.select(_db.items)
            ..where((t) => t.itemId.equals(saleItem.itemId)))
          .getSingleOrNull();
      
      if (item != null) {
        final itemTotal = saleItem.itemUnitPrice * saleItem.quantityPurchased;
        final discountAmount = itemTotal * (saleItem.discountPercent / 100);
        totalDiscount += discountAmount;
        
        items.add({
          'name': item.name,
          'quantity': saleItem.quantityPurchased,
          'price': saleItem.itemUnitPrice,
          'discount': saleItem.discountPercent,
          'total': itemTotal - discountAmount,
          'originalItemId': item.itemId, // Store original item ID
        });
      }
    }
    
    // Get payments
    final salePayments = await (_db.select(_db.salesPayments)
          ..where((t) => t.saleId.equals(saleId)))
        .get();
    
    final payments = salePayments.map((p) => {
      'method': p.paymentType,
      'amount': p.paymentAmount,
      'timestamp': p.paymentDate,
    }).toList();
    
    return {
      'id': 'POS-${sale.saleId}',
      'customer': 'Walk-in',
      'amount': sale.total ?? 0.0,
      'subtotal': sale.subtotal ?? 0.0,
      'tax': sale.tax ?? 0.0,
      'totalDiscount': totalDiscount,
      'time': sale.saleTime,
      'items': items,
      'payments': payments,
      'saleId': sale.saleId,
    };
  }

  /// Get unsynced sales
  Future<List<Sale>> getUnsyncedSales() async {
    return await (_db.select(_db.sales)
          ..where((t) => t.synced.equals(false)))
        .get();
  }

  /// Mark sale as synced
  Future<void> markSynced(int saleId, int remoteSaleId) async {
    await (_db.update(_db.sales)..where((t) => t.saleId.equals(saleId))).write(
      SalesCompanion(
        synced: const Value(true),
        remoteSaleId: Value(remoteSaleId),
        lastSyncedAt: Value(DateTime.now()),
      ),
    );
  }

  /// Sync sale to backend
  Future<bool> syncSale(int saleId) async {
    try {
      final sale = await (_db.select(_db.sales)
            ..where((t) => t.saleId.equals(saleId)))
          .getSingle();

      final items = await (_db.select(_db.saleItems)
            ..where((t) => t.saleId.equals(saleId)))
          .get();

      final payments = await (_db.select(_db.salesPayments)
            ..where((t) => t.saleId.equals(saleId)))
          .get();

      final response = await _apiService.post('/api/sales', data: {
        'employee_id': sale.employeeId,
        'customer_id': sale.customerId,
        'sale_time': sale.saleTime.toIso8601String(),
        'comment': sale.comment,
        'items': items
            .map((item) => {
                  'item_id': item.itemId,
                  'quantity': item.quantityPurchased,
                  'unit_price': item.itemUnitPrice,
                  'cost_price': item.itemCostPrice,
                  'location_id': item.itemLocation,
                })
            .toList(),
        'payments': payments
            .map((payment) => {
                  'payment_type': payment.paymentType,
                  'payment_amount': payment.paymentAmount,
                })
            .toList(),
      });

      if (response.data['success'] == true) {
        final remoteSaleId = response.data['sale_id'] as int;
        await markSynced(saleId, remoteSaleId);
        
        // Remove from sync queue
        await (_db.delete(_db.syncQueue)
              ..where((t) => t.entityType.equals('sale'))
              ..where((t) => t.entityId.equals(saleId)))
            .go();
        
        return true;
      }
      
      return false;
    } catch (e) {
      // Update sync queue with error
      await (_db.update(_db.syncQueue)
            ..where((t) => t.entityType.equals('sale'))
            ..where((t) => t.entityId.equals(saleId)))
          .write(
        SyncQueueCompanion(
          retryCount: Value((await _getSyncQueueRetryCount(saleId)) + 1),
          lastError: Value(e.toString()),
        ),
      );
      
      return false;
    }
  }

  /// Get retry count from sync queue
  Future<int> _getSyncQueueRetryCount(int saleId) async {
    final queue = await (_db.select(_db.syncQueue)
          ..where((t) => t.entityType.equals('sale'))
          ..where((t) => t.entityId.equals(saleId)))
        .getSingleOrNull();
    
    return queue?.retryCount ?? 0;
  }

  /// Build sync payload
  String _buildSyncPayload(SaleModel sale, int localSaleId) {
    return '''
    {
      "local_sale_id": $localSaleId,
      "employee_id": ${sale.employeeId},
      "sale_time": "${sale.saleTime.toIso8601String()}",
      "items": ${sale.items.map((i) => i.toJson()).toList()},
      "payments": ${sale.payments.map((p) => p.toJson()).toList()}
    }
    ''';
  }

  /// Get sale by ID
  Future<Sale?> getSaleById(int saleId) async {
    return await (_db.select(_db.sales)..where((t) => t.saleId.equals(saleId)))
        .getSingleOrNull();
  }

  /// Get sale items
  Future<List<SaleItem>> getSaleItems(int saleId) async {
    return await (_db.select(_db.saleItems)
          ..where((t) => t.saleId.equals(saleId)))
        .get();
  }

  /// Get sale payments
  Future<List<SalesPayment>> getSalePayments(int saleId) async {
    return await (_db.select(_db.salesPayments)
          ..where((t) => t.saleId.equals(saleId)))
        .get();
  }
}
