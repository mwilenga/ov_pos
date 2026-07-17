import 'package:flutter/foundation.dart';
import 'printer_service.dart';
import 'z92_printer_service.dart';

/// Factory for creating appropriate printer service based on device type
class PrinterServiceFactory {
  /// Create printer service instance for the given device
  static PrinterService create(PrinterDevice device) {
    switch (device.type) {
      case PrinterDeviceType.z92:
        return Z92PrinterService(); // Z92 printer with official SDK
      case PrinterDeviceType.z91:
        return Z91PrinterService();
      case PrinterDeviceType.bluetooth:
        return BluetoothPrinterService();
      case PrinterDeviceType.network:
        return NetworkPrinterService();
      case PrinterDeviceType.usb:
        return UsbPrinterService();
    }
  }
}

/// Fallback Z92 Printer Service Implementation (for testing/demonstration)
class FallbackZ92PrinterService implements PrinterService {
  bool _isInitialized = false;
  PrinterStatus _currentStatus = PrinterStatus.unknown;
  
  @override
  Future<bool> initialize() async {
    try {
      debugPrint('FallbackZ92PrinterService: Initializing...');
      
      // Simulate initialization delay
      await Future.delayed(const Duration(milliseconds: 500));
      
      // Simulate successful initialization
      _currentStatus = PrinterStatus.ready;
      _isInitialized = true;
      
      debugPrint('FallbackZ92PrinterService: Initialized successfully');
      return true;
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Initialization error: $e');
      _isInitialized = false;
      return false;
    }
  }
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    if (!_isInitialized) {
      throw Exception('Printer not initialized');
    }
    
    try {
      debugPrint('FallbackZ92PrinterService: Printing receipt for ${receipt.transactionId}');
      
      // Simulate printing delay
      await Future.delayed(const Duration(seconds: 2));
      
      // Print to debug log instead of actual printer
      debugPrint('\n=== RECEIPT PRINT ===');
      debugPrint(receipt.storeName);
      debugPrint(receipt.storeAddress);
      debugPrint('Tel: ${receipt.storePhone}');
      debugPrint('');
      debugPrint('Transaction ID: ${receipt.transactionId}');
      debugPrint('Date: ${_formatDate(receipt.transactionDate)}');
      debugPrint('Cashier: ${receipt.cashierName}');
      debugPrint('----------------------------------------');
      debugPrint('Item             Qty     Price     Total');
      debugPrint('----------------------------------------');
      
      for (final item in receipt.items) {
        final name = item.name.padRight(16);
        final qty = item.quantity.toString().padLeft(3);
        final price = _formatCurrency(item.unitPrice).padLeft(9);
        final total = _formatCurrency(item.totalPrice).padLeft(9);
        debugPrint('$name $qty $price $total');
      }
      
      debugPrint('----------------------------------------');
      debugPrint('Subtotal: ${_formatCurrency(receipt.subtotal)}');
      debugPrint('Tax: ${_formatCurrency(receipt.tax)}');
      debugPrint('Total: ${_formatCurrency(receipt.total)}');
      debugPrint('');
      
      for (final payment in receipt.payments) {
        debugPrint('${payment.method}: ${_formatCurrency(payment.amount)}');
      }
      
      if (receipt.change > 0) {
        debugPrint('Change: ${_formatCurrency(receipt.change)}');
      }
      
      debugPrint('');
      debugPrint('Thank you for your purchase!');
      debugPrint('=== END RECEIPT ===\n');
      
      debugPrint('FallbackZ92PrinterService: Receipt printed successfully');
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to print receipt: $e');
      throw Exception('Failed to print receipt: $e');
    }
  }
  
  @override
  Future<void> printText(String text) async {
    if (!_isInitialized) {
      throw Exception('Printer not initialized');
    }
    
    try {
      debugPrint('FallbackZ92PrinterService: Printing text: "$text"');
      await Future.delayed(const Duration(milliseconds: 100));
      debugPrint('TEXT: $text');
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to print text: $e');
      throw Exception('Failed to print text: $e');
    }
  }
  
  @override
  Future<void> printImage(String imagePath) async {
    if (!_isInitialized) {
      throw Exception('Printer not initialized');
    }
    
    try {
      debugPrint('FallbackZ92PrinterService: Printing image: $imagePath');
      await Future.delayed(const Duration(milliseconds: 500));
      debugPrint('IMAGE: $imagePath');
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to print image: $e');
      throw Exception('Failed to print image: $e');
    }
  }
  
  @override
  Future<void> printBarcode(String data) async {
    if (!_isInitialized) {
      throw Exception('Printer not initialized');
    }
    
    try {
      debugPrint('FallbackZ92PrinterService: Printing barcode: $data');
      await Future.delayed(const Duration(milliseconds: 300));
      debugPrint('BARCODE: $data');
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to print barcode: $e');
      throw Exception('Failed to print barcode: $e');
    }
  }
  
  @override
  Future<void> printQRCode(String data) async {
    if (!_isInitialized) {
      throw Exception('Printer not initialized');
    }
    
    try {
      debugPrint('FallbackZ92PrinterService: Printing QR code: $data');
      await Future.delayed(const Duration(milliseconds: 300));
      debugPrint('QRCODE: $data');
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to print QR code: $e');
      throw Exception('Failed to print QR code: $e');
    }
  }
  
  @override
  Future<void> cutPaper() async {
    if (!_isInitialized) {
      throw Exception('Printer not initialized');
    }
    
    try {
      debugPrint('FallbackZ92PrinterService: Cutting paper');
      await Future.delayed(const Duration(milliseconds: 200));
      debugPrint('PAPER CUT');
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to cut paper: $e');
      // Don't throw exception for paper cutting failure
    }
  }
  
  @override
  Future<PrinterStatus> getStatus() async {
    try {
      debugPrint('FallbackZ92PrinterService: Getting printer status...');
      await Future.delayed(const Duration(milliseconds: 100));
      _currentStatus = PrinterStatus.ready;
      return _currentStatus;
    } catch (e) {
      debugPrint('FallbackZ92PrinterService: Failed to get status: $e');
      _currentStatus = PrinterStatus.error;
      return _currentStatus;
    }
  }
  
  @override
  Future<void> dispose() async {
    debugPrint('FallbackZ92PrinterService: Disposing...');
    _isInitialized = false;
    _currentStatus = PrinterStatus.unknown;
  }
  
  /// Format currency amount
  String _formatCurrency(double amount) {
    return '₱${amount.toStringAsFixed(2)}';
  }
  
  /// Format date for receipt
  String _formatDate(DateTime date) {
    return '${date.day.toString().padLeft(2, '0')}/${date.month.toString().padLeft(2, '0')}/${date.year} ${date.hour.toString().padLeft(2, '0')}:${date.minute.toString().padLeft(2, '0')}';
  }
}

/// Placeholder implementations for other printer types
class Z91PrinterService implements PrinterService {
  @override
  Future<bool> initialize() async => true;
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    print('Z91: Printing receipt for ${receipt.transactionId}');
  }
  
  @override
  Future<void> printText(String text) async => print('Z91: $text');
  
  @override
  Future<void> printImage(String imagePath) async => print('Z91: Image $imagePath');
  
  @override
  Future<void> printBarcode(String data) async => print('Z91: Barcode $data');
  
  @override
  Future<void> printQRCode(String data) async => print('Z91: QR $data');
  
  @override
  Future<void> cutPaper() async => print('Z91: Cut paper');
  
  @override
  Future<PrinterStatus> getStatus() async => PrinterStatus.ready;
  
  @override
  Future<void> dispose() async {}
}

class BluetoothPrinterService implements PrinterService {
  @override
  Future<bool> initialize() async => true;
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    print('Bluetooth: Printing receipt for ${receipt.transactionId}');
  }
  
  @override
  Future<void> printText(String text) async => print('Bluetooth: $text');
  
  @override
  Future<void> printImage(String imagePath) async => print('Bluetooth: Image $imagePath');
  
  @override
  Future<void> printBarcode(String data) async => print('Bluetooth: Barcode $data');
  
  @override
  Future<void> printQRCode(String data) async => print('Bluetooth: QR $data');
  
  @override
  Future<void> cutPaper() async => print('Bluetooth: Cut paper');
  
  @override
  Future<PrinterStatus> getStatus() async => PrinterStatus.ready;
  
  @override
  Future<void> dispose() async {}
}

class NetworkPrinterService implements PrinterService {
  @override
  Future<bool> initialize() async => true;
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    print('Network: Printing receipt for ${receipt.transactionId}');
  }
  
  @override
  Future<void> printText(String text) async => print('Network: $text');
  
  @override
  Future<void> printImage(String imagePath) async => print('Network: Image $imagePath');
  
  @override
  Future<void> printBarcode(String data) async => print('Network: Barcode $data');
  
  @override
  Future<void> printQRCode(String data) async => print('Network: QR $data');
  
  @override
  Future<void> cutPaper() async => print('Network: Cut paper');
  
  @override
  Future<PrinterStatus> getStatus() async => PrinterStatus.ready;
  
  @override
  Future<void> dispose() async {}
}

class UsbPrinterService implements PrinterService {
  @override
  Future<bool> initialize() async => true;
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    print('USB: Printing receipt for ${receipt.transactionId}');
  }
  
  @override
  Future<void> printText(String text) async => print('USB: $text');
  
  @override
  Future<void> printImage(String imagePath) async => print('USB: Image $imagePath');
  
  @override
  Future<void> printBarcode(String data) async => print('USB: Barcode $data');
  
  @override
  Future<void> printQRCode(String data) async => print('USB: QR $data');
  
  @override
  Future<void> cutPaper() async => print('USB: Cut paper');
  
  @override
  Future<PrinterStatus> getStatus() async => PrinterStatus.ready;
  
  @override
  Future<void> dispose() async {}
}
