import '../services/printer_service.dart';
import '../services/printer_service_factory.dart';
import '../services/receipt_data_service.dart';
import '../presentation/checkout_screen/checkout_screen.dart' as checkout;
import '../presentation/sales_register_screen/sales_register_screen.dart' as sales;
import 'package:flutter/foundation.dart';

/// Service for integrating printer functionality with the app
class PrinterIntegrationService {
  static PrinterDevice? _selectedDevice;
  static PrinterService? _currentPrinterService;

  /// Initialize printer service with selected device
  static Future<bool> initializePrinter(PrinterDevice device) async {
    try {
      debugPrint('PrinterIntegrationService: Initializing printer...');
      
      _selectedDevice = device;
      _currentPrinterService = PrinterServiceFactory.create(device);
      
      final success = await _currentPrinterService!.initialize();
      
      if (success) {
        debugPrint('PrinterIntegrationService: Printer initialized successfully');
        return true;
      } else {
        debugPrint('PrinterIntegrationService: Printer initialization failed');
        _currentPrinterService = null;
        return false;
      }
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error initializing printer: $e');
      _currentPrinterService = null;
      return false;
    }
  }

  /// Print receipt for a completed sale
  static Future<bool> printSaleReceipt({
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
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      debugPrint('PrinterIntegrationService: Creating sale receipt...');
      
      // Create receipt data
      final receipt = await ReceiptDataService.createReceiptFromSale(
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

      // Validate receipt data
      if (!ReceiptDataService.validateReceiptData(receipt)) {
        debugPrint('PrinterIntegrationService: Invalid receipt data');
        return false;
      }

      // Print receipt
      await _currentPrinterService!.printReceipt(receipt);
      
      debugPrint('PrinterIntegrationService: Sale receipt printed successfully');
      debugPrint(ReceiptDataService.getReceiptSummary(receipt));
      
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing sale receipt: $e');
      return false;
    }
  }

  /// Print bill for a current sale (without completing it)
  static Future<bool> printBill({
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
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      debugPrint('PrinterIntegrationService: Creating bill...');
      
      // Create bill data
      final bill = await ReceiptDataService.createBillFromSale(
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

      // Validate bill data
      if (!ReceiptDataService.validateBillData(bill)) {
        debugPrint('PrinterIntegrationService: Invalid bill data');
        return false;
      }

      // Print bill
      await _currentPrinterService!.printReceipt(bill);
      
      debugPrint('PrinterIntegrationService: Bill printed successfully');
      debugPrint('Bill ${bill.transactionId}: ${bill.items.length} items, ${bill.total}');
      
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing bill: $e');
      return false;
    }
  }

  /// Print receipt for a suspended sale
  static Future<bool> printSuspendedSaleReceipt({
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
    DateTime? transactionDate,
  }) async {
    try {
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      debugPrint('PrinterIntegrationService: Creating suspended sale receipt...');
      
      // Create receipt data
      final receipt = ReceiptDataService.createReceiptFromSuspendedSale(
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
        transactionDate: transactionDate,
      );

      // Validate receipt data
      if (!ReceiptDataService.validateReceiptData(receipt)) {
        debugPrint('PrinterIntegrationService: Invalid receipt data');
        return false;
      }

      // Print receipt
      await _currentPrinterService!.printReceipt(receipt);
      
      debugPrint('PrinterIntegrationService: Suspended sale receipt printed successfully');
      debugPrint(ReceiptDataService.getReceiptSummary(receipt));
      
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing suspended sale receipt: $e');
      return false;
    }
  }

  /// Print a test receipt
  static Future<bool> printTestReceipt() async {
    try {
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      debugPrint('PrinterIntegrationService: Creating test receipt...');
      
      // Create test receipt
      final receipt = ReceiptDataService.createTestReceipt();

      // Print receipt
      await _currentPrinterService!.printReceipt(receipt);
      
      debugPrint('PrinterIntegrationService: Test receipt printed successfully');
      
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing test receipt: $e');
      return false;
    }
  }

  /// Print custom text
  static Future<bool> printText(String text) async {
    try {
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      await _currentPrinterService!.printText(text);
      
      debugPrint('PrinterIntegrationService: Text printed successfully');
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing text: $e');
      return false;
    }
  }

  /// Print barcode
  static Future<bool> printBarcode(String data) async {
    try {
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      await _currentPrinterService!.printBarcode(data);
      
      debugPrint('PrinterIntegrationService: Barcode printed successfully');
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing barcode: $e');
      return false;
    }
  }

  /// Print QR code
  static Future<bool> printQRCode(String data) async {
    try {
      if (_currentPrinterService == null) {
        debugPrint('PrinterIntegrationService: No printer initialized');
        return false;
      }

      await _currentPrinterService!.printQRCode(data);
      
      debugPrint('PrinterIntegrationService: QR code printed successfully');
      return true;
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error printing QR code: $e');
      return false;
    }
  }

  /// Get current printer status
  static Future<PrinterStatus> getPrinterStatus() async {
    try {
      if (_currentPrinterService == null) {
        return PrinterStatus.unknown;
      }

      return await _currentPrinterService!.getStatus();
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error getting printer status: $e');
      return PrinterStatus.error;
    }
  }

  /// Check if printer is ready
  static Future<bool> isPrinterReady() async {
    final status = await getPrinterStatus();
    return status == PrinterStatus.ready;
  }

  /// Get selected device information
  static PrinterDevice? getSelectedDevice() {
    return _selectedDevice;
  }

  /// Dispose printer service
  static Future<void> dispose() async {
    try {
      if (_currentPrinterService != null) {
        await _currentPrinterService!.dispose();
        _currentPrinterService = null;
      }
      _selectedDevice = null;
      debugPrint('PrinterIntegrationService: Printer disposed');
    } catch (e) {
      debugPrint('PrinterIntegrationService: Error disposing printer: $e');
    }
  }

  /// Print receipt with error handling and user feedback
  static Future<Map<String, dynamic>> printReceiptWithFeedback({
    required Map<String, dynamic> saleData,
  }) async {
    final result = <String, dynamic>{
      'success': false,
      'message': '',
      'error': null,
    };

    try {
      // Check if printer is ready
      if (!await isPrinterReady()) {
        result['message'] = 'Printer is not ready';
        result['error'] = 'PRINTER_NOT_READY';
        return result;
      }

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

      // Print receipt
      final success = await printSaleReceipt(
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
        result['success'] = true;
        result['message'] = 'Receipt printed successfully';
      } else {
        result['message'] = 'Failed to print receipt';
        result['error'] = 'PRINT_FAILED';
      }

      return result;
    } catch (e) {
      result['message'] = 'Error printing receipt: $e';
      result['error'] = 'PRINT_ERROR';
      return result;
    }
  }
}
