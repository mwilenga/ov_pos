import 'package:flutter/foundation.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'printer_service.dart';

/// Z92 Printer Service using official ZCS SDK
/// This service communicates with the actual Z92 built-in thermal printer
class Z92PrinterService implements PrinterService {
  static const MethodChannel _channel = MethodChannel('z92_printer');
  bool _isInitialized = false;
  PrinterStatus _currentStatus = PrinterStatus.unknown;
  
  @override
  Future<bool> initialize() async {
    try {
      debugPrint('=== Z92 PRINTER INITIALIZATION START ===');
      debugPrint('Z92PrinterService: Initializing Z92 printer with official SDK...');
      debugPrint('Z92PrinterService: Method channel: ${_channel.name}');
      debugPrint('Z92PrinterService: Current status: $_currentStatus');
      debugPrint('Z92PrinterService: Is initialized: $_isInitialized');
      
      // Show toast that Flutter initialization started
      await Fluttertoast.showToast(
        msg: "Flutter: Starting Z92 initialization...",
        toastLength: Toast.LENGTH_SHORT,
        gravity: ToastGravity.BOTTOM,
      );
      
      // Initialize Z92 SDK via native channel
      debugPrint('Z92PrinterService: Calling native initializePrinter method...');
      final bool result = await _channel.invokeMethod('initializePrinter') ?? false;
      
      debugPrint('Z92PrinterService: Native initialization result: $result');
      
      if (result) {
        _currentStatus = PrinterStatus.ready;
        _isInitialized = true;
        
        debugPrint('Z92PrinterService: ✅ Z92 printer initialized successfully');
        debugPrint('Z92PrinterService: Status updated to: $_currentStatus');
        debugPrint('Z92PrinterService: Initialization flag set to: $_isInitialized');
        
        await Fluttertoast.showToast(
          msg: "✅ Z92 Printer initialized successfully!",
          toastLength: Toast.LENGTH_SHORT,
          gravity: ToastGravity.BOTTOM,
        );
        
        debugPrint('=== Z92 PRINTER INITIALIZATION SUCCESS ===');
        return true;
      } else {
        debugPrint('Z92PrinterService: ❌ Failed to initialize Z92 printer');
        debugPrint('Z92PrinterService: Native SDK returned false');
        debugPrint('Z92PrinterService: Possible causes:');
        debugPrint('Z92PrinterService: - Z92 SDK not found');
        debugPrint('Z92PrinterService: - Z92 hardware not detected');
        debugPrint('Z92PrinterService: - Missing permissions');
        debugPrint('Z92PrinterService: - SDK initialization error');
        
        await Fluttertoast.showToast(
          msg: "❌ Z92 Printer initialization failed",
          toastLength: Toast.LENGTH_LONG,
          gravity: ToastGravity.BOTTOM,
        );
        
        _currentStatus = PrinterStatus.error;
        debugPrint('=== Z92 PRINTER INITIALIZATION FAILED ===');
        return false;
      }
    } on PlatformException catch (e) {
      debugPrint('Z92PrinterService: ❌ PLATFORM EXCEPTION during initialization');
      debugPrint('Z92PrinterService: Exception code: ${e.code}');
      debugPrint('Z92PrinterService: Exception message: ${e.message}');
      debugPrint('Z92PrinterService: Exception details: ${e.details}');
      debugPrint('Z92PrinterService: Exception stacktrace: ${e.stacktrace}');
      
      // Parse detailed error information
      if (e.details is Map) {
        final details = e.details as Map;
        debugPrint('Z92PrinterService: Detailed error information:');
        details.forEach((key, value) {
          debugPrint('Z92PrinterService:   $key: $value');
        });
      }
      
      await Fluttertoast.showToast(
        msg: "Platform Error: ${e.message ?? 'Unknown platform error'}",
        toastLength: Toast.LENGTH_LONG,
        gravity: ToastGravity.BOTTOM,
      );
      
      _currentStatus = PrinterStatus.error;
      _isInitialized = false;
      debugPrint('Z92PrinterService: Status updated to: $_currentStatus');
      debugPrint('Z92PrinterService: Initialization flag reset to: $_isInitialized');
      debugPrint('=== Z92 PRINTER INITIALIZATION PLATFORM EXCEPTION ===');
      return false;
    } catch (e) {
      debugPrint('Z92PrinterService: ❌ GENERAL EXCEPTION during initialization');
      debugPrint('Z92PrinterService: Exception type: ${e.runtimeType}');
      debugPrint('Z92PrinterService: Exception message: $e');
      debugPrint('Z92PrinterService: Stack trace: ${StackTrace.current}');
      
      await Fluttertoast.showToast(
        msg: "Error: ${e.toString()}",
        toastLength: Toast.LENGTH_LONG,
        gravity: ToastGravity.BOTTOM,
      );
      
      _currentStatus = PrinterStatus.error;
      _isInitialized = false;
      debugPrint('Z92PrinterService: Status updated to: $_currentStatus');
      debugPrint('Z92PrinterService: Initialization flag reset to: $_isInitialized');
      debugPrint('=== Z92 PRINTER INITIALIZATION GENERAL EXCEPTION ===');
      return false;
    }
  }
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    if (!_isInitialized) {
      throw Exception('Z92 Printer not initialized');
    }
    
    try {
      debugPrint('=== Z92 RECEIPT PRINT START ===');
      debugPrint('Z92PrinterService: Printing receipt for ${receipt.transactionId}');
      debugPrint('Z92PrinterService: Store: ${receipt.storeName}');
      debugPrint('Z92PrinterService: Items count: ${receipt.items.length}');
      debugPrint('Z92PrinterService: Total: ₱${receipt.total}');
      
      // Show toast that receipt printing is starting
      await Fluttertoast.showToast(
        msg: "Z92: Starting receipt print...",
        toastLength: Toast.LENGTH_SHORT,
        gravity: ToastGravity.BOTTOM,
      );
      
      // Build receipt data for native SDK
      final Map<String, dynamic> receiptData = {
        'storeName': receipt.storeName,
        'storeAddress': receipt.storeAddress,
        'storePhone': receipt.storePhone,
        'storeEmail': receipt.storeEmail,
        'storeWebsite': receipt.storeWebsite,
        'storeLogo': receipt.storeLogo,
        'receiptTitle': receipt.receiptTitle,
        'transactionId': receipt.transactionId,
        'transactionDate': receipt.transactionDate.toIso8601String(),
        'cashierName': receipt.cashierName,
        'subtotal': receipt.subtotal,
        'tax': receipt.tax,
        'total': receipt.total,
        'change': receipt.change,
        'items': receipt.items.map((item) => {
          'name': item.name,
          'quantity': item.quantity,
          'unitPrice': item.unitPrice,
          'totalPrice': item.totalPrice,
        }).toList(),
        'payments': receipt.payments.map((payment) => {
          'method': payment.method,
          'amount': payment.amount,
        }).toList(),
      };
      
      debugPrint('Z92PrinterService: Receipt data prepared with ${receiptData.keys.length} fields');
      debugPrint('Z92PrinterService: Sending to native SDK...');
      
      // Send to native Z92 SDK
      await _channel.invokeMethod('printReceipt', {'receipt': receiptData});
      
      debugPrint('Z92PrinterService: ✅ Receipt printed successfully on Z92 hardware');
      
      await Fluttertoast.showToast(
        msg: "✅ Z92: Receipt printed successfully!",
        toastLength: Toast.LENGTH_SHORT,
        gravity: ToastGravity.BOTTOM,
      );
      
      debugPrint('=== Z92 RECEIPT PRINT SUCCESS ===');
    } catch (e) {
      debugPrint('Z92PrinterService: ❌ Failed to print receipt: $e');
      debugPrint('Z92PrinterService: Exception type: ${e.runtimeType}');
      
      await Fluttertoast.showToast(
        msg: "❌ Z92 Receipt Error: ${e.toString()}",
        toastLength: Toast.LENGTH_LONG,
        gravity: ToastGravity.BOTTOM,
      );
      
      debugPrint('=== Z92 RECEIPT PRINT FAILED ===');
      throw Exception('Failed to print receipt on Z92: $e');
    }
  }
  
  @override
  Future<void> printText(String text) async {
    if (!_isInitialized) {
      throw Exception('Z92 Printer not initialized');
    }
    
    try {
      debugPrint('Z92PrinterService: Printing text: "$text"');
      
      await _channel.invokeMethod('printText', {'text': text});
      
      debugPrint('Z92PrinterService: Text printed successfully');
    } catch (e) {
      debugPrint('Z92PrinterService: Failed to print text: $e');
      throw Exception('Failed to print text on Z92: $e');
    }
  }
  
  @override
  Future<void> printImage(String imagePath) async {
    if (!_isInitialized) {
      throw Exception('Z92 Printer not initialized');
    }
    
    try {
      debugPrint('Z92PrinterService: Printing image: $imagePath');
      
      await _channel.invokeMethod('printImage', {'path': imagePath});
      
      debugPrint('Z92PrinterService: Image printed successfully');
    } catch (e) {
      debugPrint('Z92PrinterService: Failed to print image: $e');
      throw Exception('Failed to print image on Z92: $e');
    }
  }
  
  @override
  Future<void> printBarcode(String data) async {
    if (!_isInitialized) {
      throw Exception('Z92 Printer not initialized');
    }
    
    try {
      debugPrint('Z92PrinterService: Printing barcode: $data');
      
      await _channel.invokeMethod('printBarcode', {'data': data});
      
      debugPrint('Z92PrinterService: Barcode printed successfully');
    } catch (e) {
      debugPrint('Z92PrinterService: Failed to print barcode: $e');
      throw Exception('Failed to print barcode on Z92: $e');
    }
  }
  
  @override
  Future<void> printQRCode(String data) async {
    if (!_isInitialized) {
      throw Exception('Z92 Printer not initialized');
    }
    
    try {
      debugPrint('Z92PrinterService: Printing QR code: $data');
      
      await _channel.invokeMethod('printQRCode', {'data': data});
      
      debugPrint('Z92PrinterService: QR code printed successfully');
    } catch (e) {
      debugPrint('Z92PrinterService: Failed to print QR code: $e');
      throw Exception('Failed to print QR code on Z92: $e');
    }
  }
  
  @override
  Future<void> cutPaper() async {
    if (!_isInitialized) {
      throw Exception('Z92 Printer not initialized');
    }
    
    try {
      debugPrint('Z92PrinterService: Cutting paper');
      
      // Check if cutter is supported and cut if available
      final bool canCut = await _channel.invokeMethod('supportsCutter') ?? false;
      if (canCut) {
        await _channel.invokeMethod('cutPaper');
        debugPrint('Z92PrinterService: Paper cut completed');
      } else {
        debugPrint('Z92PrinterService: Paper cutter not available on this device');
      }
    } catch (e) {
      debugPrint('Z92PrinterService: Failed to cut paper: $e');
      // Don't throw exception for paper cutting failure
    }
  }
  
  @override
  Future<PrinterStatus> getStatus() async {
    try {
      if (!_isInitialized) {
        return PrinterStatus.unknown;
      }
      
      // Get printer status from native Z92 SDK
      final int? statusCode = await _channel.invokeMethod('getPrinterStatus');
      
      switch (statusCode) {
        case 0: // SDK_PRN_STATUS_OK
          _currentStatus = PrinterStatus.ready;
          break;
        case 1: // SDK_PRN_STATUS_PAPEROUT
          _currentStatus = PrinterStatus.offline;
          break;
        case 2: // SDK_PRN_STATUS_OVERHEAT
          _currentStatus = PrinterStatus.error;
          break;
        case 3: // SDK_PRN_STATUS_BUSY
          _currentStatus = PrinterStatus.printing;
          break;
        default:
          _currentStatus = PrinterStatus.ready;
      }
      
      return _currentStatus;
    } catch (e) {
      debugPrint('Z92PrinterService: Failed to get status: $e');
      _currentStatus = PrinterStatus.error;
      return _currentStatus;
    }
  }
  
  @override
  Future<void> dispose() async {
    try {
      debugPrint('Z92PrinterService: Disposing...');
      
      await _channel.invokeMethod('disposePrinter');
      
      _isInitialized = false;
      _currentStatus = PrinterStatus.unknown;
    } catch (e) {
      debugPrint('Z92PrinterService: Error disposing: $e');
    }
  }
  
  /// Debug method to test Z92 connection and show detailed logs
  Future<Map<String, dynamic>> debugConnection() async {
    debugPrint('=== Z92 DEBUG CONNECTION START ===');
    
    final Map<String, dynamic> debugInfo = {
      'timestamp': DateTime.now().toIso8601String(),
      'channel': _channel.name,
      'isInitialized': _isInitialized,
      'currentStatus': _currentStatus.toString(),
    };
    
    try {
      debugPrint('Z92PrinterService: Testing method channel connectivity...');
      
      // Test if method channel is working
      final String? testResult = await _channel.invokeMethod<String>('testConnection');
      debugInfo['methodChannelTest'] = testResult ?? 'No response';
      
      // Test SDK availability
      debugPrint('Z92PrinterService: Testing SDK availability...');
      final bool? sdkAvailable = await _channel.invokeMethod<bool>('checkSdkAvailability');
      debugInfo['sdkAvailable'] = sdkAvailable ?? false;
      
      // Test hardware detection
      debugPrint('Z92PrinterService: Testing hardware detection...');
      final bool? hardwareDetected = await _channel.invokeMethod<bool>('checkHardwareDetection');
      debugInfo['hardwareDetected'] = hardwareDetected ?? false;
      
      debugPrint('Z92PrinterService: ✅ Debug connection test completed');
      debugInfo['success'] = true;
      
    } catch (e) {
      debugPrint('Z92PrinterService: ❌ Debug connection test failed');
      debugPrint('Z92PrinterService: Error: $e');
      debugInfo['success'] = false;
      debugInfo['error'] = e.toString();
      
      if (e is PlatformException) {
        debugInfo['platformError'] = {
          'code': e.code,
          'message': e.message,
          'details': e.details,
        };
      }
    }
    
    debugPrint('Z92PrinterService: Debug info: $debugInfo');
    debugPrint('=== Z92 DEBUG CONNECTION END ===');
    
    return debugInfo;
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
