import '../services/printer_integration_service.dart';
import '../services/checkout_printer_integration.dart';
import '../services/printer_service.dart';
import '../presentation/checkout_screen/checkout_screen.dart' as checkout;
import '../presentation/sales_register_screen/sales_register_screen.dart' as sales;
import '../data/repositories/config_repository.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter/foundation.dart';

/// Sales Flow Integration Service
/// 
/// This service demonstrates the complete integration of printer functionality
/// into the sales flow of the VendBox POS application.
class SalesFlowIntegration {
  
  /// Initialize printer for the day's operations
  static Future<bool> initializeDailyPrinter(WidgetRef ref) async {
    try {
      debugPrint('SalesFlowIntegration: Initializing daily printer...');
      
      // Get saved printer configuration
      final configRepo = ref.read(configRepositoryProvider);
      final printerDeviceId = await configRepo.getConfig('selected_printer_device_id');
      final printerDeviceType = await configRepo.getConfig('selected_printer_device_type');
      
      if (printerDeviceId == null || printerDeviceType == null) {
        debugPrint('SalesFlowIntegration: No printer configuration found');
        return false;
      }
      
      // Create printer device from configuration
      final device = PrinterDevice(
        id: printerDeviceId,
        name: 'Configured Printer',
        type: _getPrinterDeviceType(printerDeviceType),
        config: {'connection': 'configured'},
      );
      
      // Initialize printer
      final success = await PrinterIntegrationService.initializePrinter(device);
      
      if (success) {
        debugPrint('SalesFlowIntegration: Daily printer initialization successful');
        return true;
      } else {
        debugPrint('SalesFlowIntegration: Daily printer initialization failed');
        return false;
      }
    } catch (e) {
      debugPrint('SalesFlowIntegration: Error initializing daily printer: $e');
      return false;
    }
  }
  
  /// Complete sale with automatic receipt printing
  static Future<Map<String, dynamic>> completeSaleWithReceipt({
    required WidgetRef ref,
    required List<sales.CartItem> cartItems,
    required double subtotal,
    required double tax,
    required double total,
    required List<checkout.PaymentRecord> payments,
    required String cashierName,
    int? customerId,
    String? comment,
  }) async {
    final result = <String, dynamic>{
      'success': false,
      'saleId': 0,
      'message': '',
      'receiptPrinted': false,
    };
    
    try {
      debugPrint('SalesFlowIntegration: Starting sale completion...');
      
      // Get store configuration
      final configRepo = ref.read(configRepositoryProvider);
      final storeName = await configRepo.getConfig('company_name') ?? 'VendBox POS';
      final storeAddress = await configRepo.getConfig('company_address') ?? 'Store Address';
      final storePhone = await configRepo.getConfig('company_phone') ?? '+1234567890';
      
      // Calculate change
      final totalPaid = payments.fold<double>(0.0, (sum, payment) => sum + payment.amount);
      final change = (totalPaid - total).clamp(0.0, double.infinity);
      
      // Simulate sale processing (in real implementation, this would save to database)
      final saleId = DateTime.now().millisecondsSinceEpoch % 1000000;
      
      debugPrint('SalesFlowIntegration: Sale processed with ID: $saleId');
      
      // Print receipt automatically
      bool receiptPrinted = false;
      final isPrinterReady = await PrinterIntegrationService.isPrinterReady();
      
      if (isPrinterReady) {
        try {
          await CheckoutPrinterIntegration.printReceiptAfterSale(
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
          receiptPrinted = true;
          debugPrint('SalesFlowIntegration: Receipt printed successfully');
        } catch (e) {
          debugPrint('SalesFlowIntegration: Failed to print receipt: $e');
          // Don't fail the sale if printing fails
        }
      } else {
        debugPrint('SalesFlowIntegration: Printer not ready, skipping receipt print');
      }
      
      // Update result
      result['success'] = true;
      result['saleId'] = saleId;
      result['message'] = receiptPrinted 
          ? 'Sale completed successfully and receipt printed'
          : 'Sale completed successfully';
      result['receiptPrinted'] = receiptPrinted;
      
      return result;
    } catch (e) {
      debugPrint('SalesFlowIntegration: Error completing sale: $e');
      result['success'] = false;
      result['message'] = 'Failed to complete sale: $e';
      return result;
    }
  }
  
  /// Suspend sale with optional receipt printing
  static Future<Map<String, dynamic>> suspendSaleWithReceipt({
    required WidgetRef ref,
    required List<sales.CartItem> cartItems,
    required double subtotal,
    required double tax,
    required double total,
    required List<checkout.PaymentRecord> payments,
    required String cashierName,
    bool printReceipt = false,
  }) async {
    final result = <String, dynamic>{
      'success': false,
      'suspendedSaleId': 0,
      'message': '',
      'receiptPrinted': false,
    };
    
    try {
      debugPrint('SalesFlowIntegration: Starting sale suspension...');
      
      // Get store configuration
      final configRepo = ref.read(configRepositoryProvider);
      final storeName = await configRepo.getConfig('company_name') ?? 'VendBox POS';
      final storeAddress = await configRepo.getConfig('company_address') ?? 'Store Address';
      final storePhone = await configRepo.getConfig('company_phone') ?? '+1234567890';
      
      // Simulate sale suspension (in real implementation, this would save to database)
      final suspendedSaleId = DateTime.now().millisecondsSinceEpoch % 1000000;
      
      debugPrint('SalesFlowIntegration: Sale suspended with ID: $suspendedSaleId');
      
      // Print receipt for suspended sale if requested
      bool receiptPrinted = false;
      if (printReceipt) {
        final isPrinterReady = await PrinterIntegrationService.isPrinterReady();
        
        if (isPrinterReady) {
          try {
            await CheckoutPrinterIntegration.printSuspendedSaleReceipt(
              saleId: suspendedSaleId,
              storeName: storeName,
              storeAddress: storeAddress,
              storePhone: storePhone,
              cartItems: cartItems,
              subtotal: subtotal,
              tax: tax,
              total: total,
              cashierName: cashierName,
              payments: payments,
            );
            receiptPrinted = true;
            debugPrint('SalesFlowIntegration: Suspended sale receipt printed successfully');
          } catch (e) {
            debugPrint('SalesFlowIntegration: Failed to print suspended sale receipt: $e');
          }
        }
      }
      
      // Update result
      result['success'] = true;
      result['suspendedSaleId'] = suspendedSaleId;
      result['message'] = receiptPrinted 
          ? 'Sale suspended successfully and receipt printed'
          : 'Sale suspended successfully';
      result['receiptPrinted'] = receiptPrinted;
      
      return result;
    } catch (e) {
      debugPrint('SalesFlowIntegration: Error suspending sale: $e');
      result['success'] = false;
      result['message'] = 'Failed to suspend sale: $e';
      return result;
    }
  }
  
  /// Resume suspended sale
  static Future<Map<String, dynamic>> resumeSuspendedSale({
    required int suspendedSaleId,
    required WidgetRef ref,
  }) async {
    final result = <String, dynamic>{
      'success': false,
      'message': '',
      'saleData': <String, dynamic>{},
    };
    
    try {
      debugPrint('SalesFlowIntegration: Resuming suspended sale $suspendedSaleId...');
      
      // In real implementation, this would load the suspended sale from database
      // For now, we'll simulate the data
      final saleData = <String, dynamic>{
        'saleId': suspendedSaleId,
        'cartItems': <sales.CartItem>[],
        'subtotal': 0.0,
        'tax': 0.0,
        'total': 0.0,
        'payments': <checkout.PaymentRecord>[],
        'resumedSaleId': suspendedSaleId,
      };
      
      result['success'] = true;
      result['message'] = 'Suspended sale resumed successfully';
      result['saleData'] = saleData;
      
      return result;
    } catch (e) {
      debugPrint('SalesFlowIntegration: Error resuming suspended sale: $e');
      result['success'] = false;
      result['message'] = 'Failed to resume suspended sale: $e';
      return result;
    }
  }
  
  /// Print end-of-day report
  static Future<bool> printEndOfDayReport({
    required WidgetRef ref,
    required DateTime date,
    required double totalSales,
    required int transactionCount,
    required Map<String, double> paymentBreakdown,
  }) async {
    try {
      debugPrint('SalesFlowIntegration: Printing end-of-day report...');
      
      // Check if printer is ready
      final isPrinterReady = await PrinterIntegrationService.isPrinterReady();
      if (!isPrinterReady) {
        debugPrint('SalesFlowIntegration: Printer not ready for end-of-day report');
        return false;
      }
      
      // Create report text
      final reportText = _generateEndOfDayReport(
        date: date,
        totalSales: totalSales,
        transactionCount: transactionCount,
        paymentBreakdown: paymentBreakdown,
      );
      
      // Print report
      await PrinterIntegrationService.printText(reportText);
      
      debugPrint('SalesFlowIntegration: End-of-day report printed successfully');
      return true;
    } catch (e) {
      debugPrint('SalesFlowIntegration: Error printing end-of-day report: $e');
      return false;
    }
  }
  
  /// Get current printer status for UI display
  static Future<Map<String, dynamic>> getPrinterStatus() async {
    try {
      return await CheckoutPrinterIntegration.getPrinterStatusForUI();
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
  
  /// Clean up printer resources at end of day
  static Future<void> cleanupPrinter() async {
    try {
      debugPrint('SalesFlowIntegration: Cleaning up printer resources...');
      await PrinterIntegrationService.dispose();
      debugPrint('SalesFlowIntegration: Printer cleanup completed');
    } catch (e) {
      debugPrint('SalesFlowIntegration: Error during printer cleanup: $e');
    }
  }
  
  /// Helper method to convert string to PrinterDeviceType
  static PrinterDeviceType _getPrinterDeviceType(String typeString) {
    switch (typeString.toLowerCase()) {
      case 'z92':
        return PrinterDeviceType.z92;
      case 'z91':
        return PrinterDeviceType.z91;
      case 'bluetooth':
        return PrinterDeviceType.bluetooth;
      case 'network':
        return PrinterDeviceType.network;
      case 'usb':
        return PrinterDeviceType.usb;
      default:
        return PrinterDeviceType.z92; // Default fallback
    }
  }
  
  /// Generate end-of-day report text
  static String _generateEndOfDayReport({
    required DateTime date,
    required double totalSales,
    required int transactionCount,
    required Map<String, double> paymentBreakdown,
  }) {
    final buffer = StringBuffer();
    
    buffer.writeln('========================================');
    buffer.writeln('         END OF DAY REPORT');
    buffer.writeln('========================================');
    buffer.writeln('');
    buffer.writeln('Date: ${date.day}/${date.month}/${date.year}');
    buffer.writeln('');
    buffer.writeln('SUMMARY');
    buffer.writeln('----------------------------------------');
    buffer.writeln('Total Sales: ₱${totalSales.toStringAsFixed(2)}');
    buffer.writeln('Transactions: $transactionCount');
    buffer.writeln('');
    
    if (paymentBreakdown.isNotEmpty) {
      buffer.writeln('PAYMENT BREAKDOWN');
      buffer.writeln('----------------------------------------');
      paymentBreakdown.forEach((method, amount) {
        buffer.writeln('${method.padRight(15)}: ₱${amount.toStringAsFixed(2)}');
      });
      buffer.writeln('');
    }
    
    buffer.writeln('========================================');
    buffer.writeln('         END OF REPORT');
    buffer.writeln('========================================');
    
    return buffer.toString();
  }
}
