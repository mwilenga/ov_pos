import '../services/printer_integration_service.dart';
import '../services/printer_service.dart';
import '../services/printer_helper.dart';
import '../presentation/checkout_screen/checkout_screen.dart' as checkout;
import '../presentation/sales_register_screen/sales_register_screen.dart' as sales;
import 'package:flutter/foundation.dart';

/// Example service showing how to integrate printing into the checkout process
class CheckoutPrinterIntegration {
  /// Print receipt after successful sale completion
  static Future<void> printReceiptAfterSale({
    required int saleId,
    required String storeName,
    required String storeAddress,
    required String storePhone,
    required List<sales.CartItem> cartItems,
    required double subtotal,
    required double tax,
    required double total,
    required String cashierName,
    required List<checkout.PaymentRecord> payments,
    double change = 0.0,
  }) async {
    try {
      debugPrint('CheckoutPrinterIntegration: Printing receipt for sale $saleId');
      
      // Check if printer is ready and initialize if needed
      final isReady = await PrinterIntegrationService.isPrinterReady();
      if (!isReady) {
        debugPrint('CheckoutPrinterIntegration: Printer not ready, attempting initialization...');
        final initialized = await PrinterHelper.ensurePrinterReady();
        if (!initialized) {
          debugPrint('CheckoutPrinterIntegration: Printer initialization failed, skipping receipt print');
          return;
        }
        debugPrint('CheckoutPrinterIntegration: Printer initialized successfully');
      }

      // Print the receipt
      final success = await PrinterIntegrationService.printSaleReceipt(
        saleId: saleId,
        storeName: storeName,
        storeAddress: storeAddress,
        storePhone: storePhone,
        cartItems: cartItems,
        subtotal: subtotal,
        tax: tax,
        total: total,
        cashierName: cashierName,
        payments: payments,
        change: change,
      );

      if (success) {
        debugPrint('CheckoutPrinterIntegration: Receipt printed successfully for sale $saleId');
      } else {
        debugPrint('CheckoutPrinterIntegration: Failed to print receipt for sale $saleId');
      }
    } catch (e) {
      debugPrint('CheckoutPrinterIntegration: Error printing receipt: $e');
    }
  }

  /// Print receipt for suspended sale
  static Future<void> printSuspendedSaleReceipt({
    required int saleId,
    required String storeName,
    required String storeAddress,
    required String storePhone,
    required List<sales.CartItem> cartItems,
    required double subtotal,
    required double tax,
    required double total,
    required String cashierName,
    required List<checkout.PaymentRecord> payments,
    double change = 0.0,
  }) async {
    try {
      debugPrint('CheckoutPrinterIntegration: Printing suspended sale receipt for sale $saleId');
      
      // Check if printer is ready and initialize if needed
      final isReady = await PrinterIntegrationService.isPrinterReady();
      if (!isReady) {
        debugPrint('CheckoutPrinterIntegration: Printer not ready, attempting initialization...');
        final initialized = await PrinterHelper.ensurePrinterReady();
        if (!initialized) {
          debugPrint('CheckoutPrinterIntegration: Printer initialization failed, skipping receipt print');
          return;
        }
        debugPrint('CheckoutPrinterIntegration: Printer initialized successfully');
      }

      // Print the receipt
      final success = await PrinterIntegrationService.printSuspendedSaleReceipt(
        saleId: saleId,
        storeName: storeName,
        storeAddress: storeAddress,
        storePhone: storePhone,
        cartItems: cartItems,
        subtotal: subtotal,
        tax: tax,
        total: total,
        cashierName: cashierName,
        payments: payments,
        change: change,
        transactionDate: DateTime.now(),
      );

      if (success) {
        debugPrint('CheckoutPrinterIntegration: Suspended sale receipt printed successfully for sale $saleId');
      } else {
        debugPrint('CheckoutPrinterIntegration: Failed to print suspended sale receipt for sale $saleId');
      }
    } catch (e) {
      debugPrint('CheckoutPrinterIntegration: Error printing suspended sale receipt: $e');
    }
  }

  /// Example of how to integrate into checkout completion
  static Future<Map<String, dynamic>> completeSaleWithReceipt({
    required Map<String, dynamic> saleData,
  }) async {
    final result = <String, dynamic>{
      'success': false,
      'message': '',
      'receiptPrinted': false,
    };

    try {
      // Extract sale data
      final saleId = saleData['saleId'] as int? ?? 0;
      final storeName = saleData['storeName'] as String? ?? 'VendBox POS';
      final storeAddress = saleData['storeAddress'] as String? ?? 'Store Address';
      final storePhone = saleData['storePhone'] as String? ?? '+1234567890';
      final cartItems = saleData['cartItems'] as List<sales.CartItem>? ?? [];
      final subtotal = (saleData['subtotal'] as num?)?.toDouble() ?? 0.0;
      final tax = (saleData['tax'] as num?)?.toDouble() ?? 0.0;
      final total = (saleData['total'] as num?)?.toDouble() ?? 0.0;
      final cashierName = saleData['cashierName'] as String? ?? 'Cashier';
      final payments = saleData['payments'] as List<checkout.PaymentRecord>? ?? [];
      final change = (saleData['change'] as num?)?.toDouble() ?? 0.0;
      final autoPrintReceipt = saleData['autoPrintReceipt'] as bool? ?? true;

      // Simulate sale completion (this would be your actual sale processing)
      debugPrint('CheckoutPrinterIntegration: Processing sale $saleId...');
      
      // Here you would normally:
      // 1. Save the sale to database
      // 2. Update inventory
      // 3. Process payments
      // etc.

      result['success'] = true;
      result['message'] = 'Sale completed successfully';

      // Auto-print receipt if enabled and printer is ready
      if (autoPrintReceipt) {
        final isPrinterReady = await PrinterIntegrationService.isPrinterReady();
        if (isPrinterReady) {
          await printReceiptAfterSale(
            saleId: saleId,
            storeName: storeName,
            storeAddress: storeAddress,
            storePhone: storePhone,
            cartItems: cartItems,
            subtotal: subtotal,
            tax: tax,
            total: total,
            cashierName: cashierName,
            payments: payments,
            change: change,
          );
          result['receiptPrinted'] = true;
          result['message'] += ' and receipt printed';
        } else {
          result['message'] += ' (printer not ready)';
        }
      }

      return result;
    } catch (e) {
      debugPrint('CheckoutPrinterIntegration: Error completing sale: $e');
      result['success'] = false;
      result['message'] = 'Error completing sale: $e';
      return result;
    }
  }

  /// Get printer status for UI display
  static Future<Map<String, dynamic>> getPrinterStatusForUI() async {
    try {
      final status = await PrinterIntegrationService.getPrinterStatus();
      final selectedDevice = PrinterIntegrationService.getSelectedDevice();
      
      return {
        'status': status.toString(),
        'isReady': status == PrinterStatus.ready,
        'deviceName': selectedDevice?.name ?? 'No device selected',
        'deviceType': selectedDevice?.type.toString() ?? 'Unknown',
      };
    } catch (e) {
      return {
        'status': 'error',
        'isReady': false,
        'deviceName': 'Error',
        'deviceType': 'Unknown',
        'error': e.toString(),
      };
    }
  }
}
