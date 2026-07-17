import 'dart:io';
import 'package:flutter/foundation.dart';
import 'real_z92_printer_service.dart';

/// Z92 Printer Configuration Helper
class Z92PrinterConfig {
  static String _printerAddress = '192.168.1.100'; // Default IP
  static int _printerPort = 9100; // Default ESC/POS port
  
  /// Get current printer configuration
  static Map<String, dynamic> getConfig() {
    return {
      'address': _printerAddress,
      'port': _printerPort,
    };
  }
  
  /// Set printer configuration
  static void setConfig({
    String? address,
    int? port,
  }) {
    if (address != null && address.isNotEmpty) {
      _printerAddress = address;
      debugPrint('Z92PrinterConfig: Printer address updated to $_printerAddress');
    }
    
    if (port != null && port > 0 && port <= 65535) {
      _printerPort = port;
      debugPrint('Z92PrinterConfig: Printer port updated to $_printerPort');
    }
  }
  
  /// Get printer address
  static String get address => _printerAddress;
  
  /// Get printer port
  static int get port => _printerPort;
  
  /// Validate IP address format
  static bool isValidIpAddress(String ip) {
    final pattern = RegExp(
      r'^((25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}'
      r'(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$'
    );
    return pattern.hasMatch(ip);
  }
  
  /// Test connection to Z92 printer
  static Future<bool> testConnection({
    String? address,
    int? port,
  }) async {
    final testAddress = address ?? _printerAddress;
    final testPort = port ?? _printerPort;
    
    try {
      debugPrint('Z92PrinterConfig: Testing connection to $testAddress:$testPort');
      
      final socket = await Socket.connect(testAddress, testPort)
          .timeout(const Duration(seconds: 5));
      
      await socket.close();
      debugPrint('Z92PrinterConfig: Connection test successful');
      return true;
    } catch (e) {
      debugPrint('Z92PrinterConfig: Connection test failed: $e');
    }
    
    return false;
  }
  
  /// Apply configuration to existing printer service
  static void applyToPrinterService(RealZ92PrinterService printerService) {
    printerService.setPrinterConfiguration(
      address: _printerAddress,
      port: _printerPort,
    );
  }
  
  /// Common Z92 printer configurations
  static const Map<String, Map<String, dynamic>> commonConfigurations = {
    'Default': {
      'address': '192.168.1.100',
      'port': 9100,
    },
    'Alternative 1': {
      'address': '192.168.0.100',
      'port': 9100,
    },
    'Alternative 2': {
      'address': '10.0.0.100',
      'port': 9100,
    },
    'Custom Port': {
      'address': '192.168.1.100',
      'port': 9100,
    },
  };
  
  /// Get list of available configurations
  static List<String> getAvailableConfigurations() {
    return commonConfigurations.keys.toList();
  }
  
  /// Load configuration by name
  static void loadConfiguration(String configName) {
    final config = commonConfigurations[configName];
    if (config != null) {
      setConfig(
        address: config['address'] as String,
        port: config['port'] as int,
      );
      debugPrint('Z92PrinterConfig: Loaded configuration: $configName');
    }
  }
}
