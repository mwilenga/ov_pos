import '../services/printer_helper.dart';
import 'package:flutter/foundation.dart';

/// Quick printer test utility
/// 
/// Call this function to test if the printer integration is working properly.
/// You can add this to any screen and call it from a button press or during app startup.
class PrinterTestUtil {
  
  /// Quick test of printer functionality
  static Future<void> quickTest() async {
    debugPrint('=== QUICK PRINTER TEST ===');
    
    try {
      // Test 1: Get printer info
      debugPrint('Test 1: Getting printer info...');
      final info = await PrinterHelper.getPrinterInfo();
      debugPrint('Status: ${info['status']}');
      debugPrint('Device: ${info['deviceName']}');
      debugPrint('Ready: ${info['isReady']}');
      
      // Test 2: Ensure printer is ready
      debugPrint('\nTest 2: Ensuring printer is ready...');
      final ready = await PrinterHelper.ensurePrinterReady();
      debugPrint('Ready result: $ready');
      
      // Test 3: Test printing
      debugPrint('\nTest 3: Testing printer...');
      final testResult = await PrinterHelper.testPrinter();
      debugPrint('Test result: $testResult');
      
      // Final status
      final finalInfo = await PrinterHelper.getPrinterInfo();
      debugPrint('\nFinal Status: ${finalInfo['status']}');
      debugPrint('Final Device: ${finalInfo['deviceName']}');
      debugPrint('Final Ready: ${finalInfo['isReady']}');
      
      debugPrint('\n=== QUICK PRINTER TEST COMPLETE ===');
      
      if (finalInfo['isReady']) {
        debugPrint('✅ PRINTER IS WORKING!');
      } else {
        debugPrint('❌ PRINTER IS NOT READY');
      }
    } catch (e) {
      debugPrint('❌ PRINTER TEST FAILED: $e');
      debugPrint('=== QUICK PRINTER TEST FAILED ===');
    }
  }
  
  /// Test printer with detailed debugging
  static Future<void> detailedTest() async {
    await PrinterHelper.debugInitializeAndTest();
  }
  
  /// Simple status check
  static Future<bool> isPrinterWorking() async {
    try {
      final info = await PrinterHelper.getPrinterInfo();
      return info['isReady'] == true;
    } catch (e) {
      debugPrint('Error checking printer status: $e');
      return false;
    }
  }
}
