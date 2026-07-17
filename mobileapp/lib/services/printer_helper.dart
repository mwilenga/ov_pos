import '../services/printer_integration_service.dart';
import '../services/printer_service.dart';
import 'package:flutter/foundation.dart';

/// Helper service for printer initialization and management
class PrinterHelper {
  
  /// Initialize printer with default Z92 device
  static Future<bool> initializeDefaultPrinter() async {
    try {
      debugPrint('PrinterHelper: Initializing default Z92 printer...');
      
      // Create default Z92 device
      final device = PrinterDevice(
        id: 'z92_builtin',
        name: 'Z92 Built-in Printer',
        type: PrinterDeviceType.z92,
        config: {'connection': 'builtin'},
      );
      
      // Initialize printer
      final success = await PrinterIntegrationService.initializePrinter(device);
      
      if (success) {
        debugPrint('PrinterHelper: Default printer initialized successfully');
        return true;
      } else {
        debugPrint('PrinterHelper: Default printer initialization failed');
        return false;
      }
    } catch (e) {
      debugPrint('PrinterHelper: Error initializing default printer: $e');
      return false;
    }
  }
  
  /// Check if printer is ready and initialize if needed
  static Future<bool> ensurePrinterReady() async {
    try {
      // Check current status
      final isReady = await PrinterIntegrationService.isPrinterReady();
      
      if (isReady) {
        debugPrint('PrinterHelper: Printer is already ready');
        return true;
      }
      
      debugPrint('PrinterHelper: Printer not ready, attempting initialization...');
      
      // Try to initialize default printer
      return await initializeDefaultPrinter();
    } catch (e) {
      debugPrint('PrinterHelper: Error ensuring printer ready: $e');
      return false;
    }
  }
  
  /// Print test receipt to verify printer is working
  static Future<bool> testPrinter() async {
    try {
      debugPrint('PrinterHelper: Testing printer...');
      
      // Ensure printer is ready
      if (!await ensurePrinterReady()) {
        debugPrint('PrinterHelper: Cannot test printer - initialization failed');
        return false;
      }
      
      // Print test receipt
      final success = await PrinterIntegrationService.printTestReceipt();
      
      if (success) {
        debugPrint('PrinterHelper: Printer test successful');
        return true;
      } else {
        debugPrint('PrinterHelper: Printer test failed');
        return false;
      }
    } catch (e) {
      debugPrint('PrinterHelper: Error testing printer: $e');
      return false;
    }
  }
  
  /// Get printer status information
  static Future<Map<String, dynamic>> getPrinterInfo() async {
    try {
      final status = await PrinterIntegrationService.getPrinterStatus();
      final selectedDevice = PrinterIntegrationService.getSelectedDevice();
      
      return {
        'status': status.toString(),
        'isReady': status == PrinterStatus.ready,
        'deviceName': selectedDevice?.name ?? 'No device selected',
        'deviceType': selectedDevice?.type.toString() ?? 'Unknown',
        'deviceId': selectedDevice?.id ?? 'None',
      };
    } catch (e) {
      return {
        'status': 'error',
        'isReady': false,
        'deviceName': 'Error',
        'deviceType': 'Unknown',
        'deviceId': 'None',
        'error': e.toString(),
      };
    }
  }
  
  /// Initialize printer and print test receipt (for debugging)
  static Future<void> debugInitializeAndTest() async {
    debugPrint('=== PRINTER DEBUG INFO ===');
    
    // Get current printer info
    final info = await getPrinterInfo();
    debugPrint('Current printer status: ${info['status']}');
    debugPrint('Device: ${info['deviceName']} (${info['deviceType']})');
    debugPrint('Is ready: ${info['isReady']}');
    
    // Try to initialize if not ready
    if (!info['isReady']) {
      debugPrint('Attempting to initialize printer...');
      final initialized = await initializeDefaultPrinter();
      debugPrint('Initialization result: $initialized');
      
      // Get updated info
      final updatedInfo = await getPrinterInfo();
      debugPrint('Updated printer status: ${updatedInfo['status']}');
      debugPrint('Updated device: ${updatedInfo['deviceName']}');
      debugPrint('Updated is ready: ${updatedInfo['isReady']}');
    }
    
    // Test printer
    debugPrint('Testing printer...');
    final testResult = await testPrinter();
    debugPrint('Test result: $testResult');
    
    debugPrint('=== END PRINTER DEBUG INFO ===');
  }
}
