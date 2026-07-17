import 'dart:typed_data';
import 'dart:io';
import 'package:flutter/foundation.dart';
import 'printer_service.dart';

/// Real Z92 POS Printer Service Implementation
/// This service communicates with the actual Z92 printer hardware
class RealZ92PrinterService implements PrinterService {
  bool _isInitialized = false;
  PrinterStatus _currentStatus = PrinterStatus.unknown;
  Socket? _socket;
  String _printerAddress = '192.168.1.100'; // Default Z92 IP
  int _printerPort = 9100; // Default ESC/POS port
  
  @override
  Future<bool> initialize() async {
    try {
      debugPrint('RealZ92PrinterService: Initializing Z92 printer...');
      
      // Try to connect to Z92 printer via network
      _socket = await Socket.connect(_printerAddress, _printerPort)
          .timeout(const Duration(seconds: 5));
      
      if (_socket != null) {
        _currentStatus = PrinterStatus.ready;
        _isInitialized = true;
        
        debugPrint('RealZ92PrinterService: Connected to Z92 printer at $_printerAddress:$_printerPort');
        
        // Initialize printer with ESC/POS commands
        await _sendRawBytes(Uint8List.fromList(_getInitializationCommands()));
        
        return true;
      } else {
        debugPrint('RealZ92PrinterService: Failed to connect to Z92 printer');
        _currentStatus = PrinterStatus.offline;
        return false;
      }
    } catch (e) {
      debugPrint('RealZ92PrinterService: Initialization error: $e');
      _currentStatus = PrinterStatus.error;
      _isInitialized = false;
      return false;
    }
  }
  
  @override
  Future<void> printReceipt(ReceiptData receipt) async {
    if (!_isInitialized || _socket == null) {
      throw Exception('Z92 Printer not initialized or not connected');
    }
    
    try {
      debugPrint('RealZ92PrinterService: Printing receipt for ${receipt.transactionId}');
      
      // Build ESC/POS commands for receipt
      final commands = <int>[];
      
      // Add receipt content
      commands.addAll(_getReceiptCommands(receipt));
      
      // Add paper cut command
      commands.addAll(_getPaperCutCommand());
      
      // Send to printer
      await _sendRawBytes(Uint8List.fromList(commands));
      
      debugPrint('RealZ92PrinterService: Receipt sent to Z92 printer');
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to print receipt: $e');
      throw Exception('Failed to print receipt on Z92: $e');
    }
  }
  
  @override
  Future<void> printText(String text) async {
    if (!_isInitialized || _socket == null) {
      throw Exception('Z92 Printer not initialized or not connected');
    }
    
    try {
      debugPrint('RealZ92PrinterService: Printing text: "$text"');
      
      final commands = <int>[];
      
      // Reset printer
      commands.addAll([0x1B, 0x40]);
      
      // Set text to normal size
      commands.addAll([0x1B, 0x21, 0x00]);
      
      // Add text bytes
      commands.addAll(text.codeUnits);
      
      // Add line feed
      commands.addAll([0x0A, 0x0A]);
      
      await _sendRawBytes(Uint8List.fromList(commands));
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to print text: $e');
      throw Exception('Failed to print text on Z92: $e');
    }
  }
  
  @override
  Future<void> printImage(String imagePath) async {
    if (!_isInitialized || _socket == null) {
      throw Exception('Z92 Printer not initialized or not connected');
    }
    
    try {
      debugPrint('RealZ92PrinterService: Printing image: $imagePath');
      
      // For now, print a placeholder for images
      await printText('[Image: $imagePath]');
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to print image: $e');
      throw Exception('Failed to print image on Z92: $e');
    }
  }
  
  @override
  Future<void> printBarcode(String data) async {
    if (!_isInitialized || _socket == null) {
      throw Exception('Z92 Printer not initialized or not connected');
    }
    
    try {
      debugPrint('RealZ92PrinterService: Printing barcode: $data');
      
      final commands = <int>[];
      
      // Select barcode type (CODE39)
      commands.addAll([0x1D, 0x6B, 0x04]);
      
      // Add barcode data
      commands.addAll(data.codeUnits);
      
      // End barcode
      commands.add(0x00);
      
      // Add line feed
      commands.add(0x0A);
      
      await _sendRawBytes(Uint8List.fromList(commands));
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to print barcode: $e');
      throw Exception('Failed to print barcode on Z92: $e');
    }
  }
  
  @override
  Future<void> printQRCode(String data) async {
    if (!_isInitialized || _socket == null) {
      throw Exception('Z92 Printer not initialized or not connected');
    }
    
    try {
      debugPrint('RealZ92PrinterService: Printing QR code: $data');
      
      final commands = <int>[];
      
      // Select QR code model
      commands.addAll([0x1D, 0x28, 0x6B, 0x04, 0x00, 0x31, 0x41, 0x32, 0x00]);
      
      // Set QR code size
      commands.addAll([0x1D, 0x28, 0x6B, 0x03, 0x00, 0x31, 0x43, 0x08]);
      
      // Set QR code error correction
      commands.addAll([0x1D, 0x28, 0x6B, 0x03, 0x00, 0x31, 0x45, 0x02]);
      
      // Store QR code data
      final dataBytes = data.codeUnits;
      commands.addAll([0x1D, 0x28, 0x6B, dataBytes.length + 3, 0x00, 0x31, 0x50, 0x30]);
      commands.addAll(dataBytes);
      
      // Print QR code
      commands.addAll([0x1D, 0x28, 0x6B, 0x03, 0x00, 0x31, 0x51, 0x30]);
      
      await _sendRawBytes(Uint8List.fromList(commands));
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to print QR code: $e');
      throw Exception('Failed to print QR code on Z92: $e');
    }
  }
  
  @override
  Future<void> cutPaper() async {
    if (!_isInitialized || _socket == null) {
      throw Exception('Z92 Printer not initialized or not connected');
    }
    
    try {
      debugPrint('RealZ92PrinterService: Cutting paper');
      
      final commands = _getPaperCutCommand();
      await _sendRawBytes(Uint8List.fromList(commands));
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to cut paper: $e');
      // Don't throw exception for paper cutting failure
    }
  }
  
  @override
  Future<PrinterStatus> getStatus() async {
    try {
      if (_socket == null) {
        _currentStatus = PrinterStatus.offline;
        return _currentStatus;
      }
      
      // Try to check printer status (simplified)
      _currentStatus = PrinterStatus.ready;
      return _currentStatus;
    } catch (e) {
      debugPrint('RealZ92PrinterService: Failed to get status: $e');
      _currentStatus = PrinterStatus.error;
      return _currentStatus;
    }
  }
  
  @override
  Future<void> dispose() async {
    try {
      debugPrint('RealZ92PrinterService: Disposing...');
      
      if (_socket != null) {
        await _socket!.close();
        _socket = null;
      }
      
      _isInitialized = false;
      _currentStatus = PrinterStatus.unknown;
    } catch (e) {
      debugPrint('RealZ92PrinterService: Error disposing: $e');
    }
  }
  
  /// Send raw bytes to printer
  Future<void> _sendRawBytes(Uint8List bytes) async {
    if (_socket == null) {
      throw Exception('Printer not connected');
    }
    
    try {
      _socket!.add(bytes);
      await _socket!.flush();
      
      // Small delay to ensure data is sent
      await Future.delayed(const Duration(milliseconds: 100));
    } catch (e) {
      throw Exception('Failed to send data to printer: $e');
    }
  }
  
  /// Get printer initialization commands
  List<int> _getInitializationCommands() {
    return [
      0x1B, 0x40, // ESC @ - Initialize printer
      0x1B, 0x21, 0x00, // ESC ! 00 - Normal text
    ];
  }
  
  /// Get ESC/POS commands for receipt
  List<int> _getReceiptCommands(ReceiptData receipt) {
    final commands = <int>[];
    
    // Reset printer
    commands.addAll([0x1B, 0x40]);
    
    // Center align for header
    commands.addAll([0x1B, 0x61, 0x01]);
    
    // Store name (bold)
    commands.addAll([0x1B, 0x21, 0x08]);
    commands.addAll(receipt.storeName.codeUnits);
    commands.add(0x0A);
    
    // Normal text
    commands.addAll([0x1B, 0x21, 0x00]);
    
    // Store address
    commands.addAll(receipt.storeAddress.codeUnits);
    commands.add(0x0A);
    
    // Store phone
    commands.addAll('Tel: ${receipt.storePhone}'.codeUnits);
    commands.add(0x0A);
    
    // Add some spacing
    commands.addAll([0x0A, 0x0A]);
    
    // Center align for receipt title
    commands.addAll([0x1B, 0x61, 0x01]);
    
    // Receipt title (bold and centered)
    commands.addAll([0x1B, 0x21, 0x08]);
    commands.addAll(receipt.receiptTitle.codeUnits);
    commands.add(0x0A);
    
    // Add some spacing
    commands.addAll([0x0A, 0x0A]);
    
    // Left align for details
    commands.addAll([0x1B, 0x61, 0x00]);
    
    // Transaction details with left-aligned labels and right-aligned values on same line
    final formattedDateTime = _formatDate(receipt.transactionDate);
    final parts = formattedDateTime.split(' ');
    final dateOnly = parts[0]; // DD/MM/YYYY
    final timeOnly = parts[1]; // HH:MM
    
    // Helper function to create aligned line with fixed value starting position
    String createAlignedLine(String label, String value) {
      final valueStartPosition = 20; // Fixed position where all values should start
      final labelLength = label.length;
      final spacesNeeded = (valueStartPosition - labelLength).clamp(1, valueStartPosition);
      
      // Create the line with proper spacing
      final spaces = ' ' * spacesNeeded;
      return '$label$spaces$value';
    }
    
    // Print each line with left-aligned label and right-aligned value on same line
    commands.addAll(createAlignedLine('Transaction ID:', receipt.transactionId).codeUnits);
    commands.add(0x0A); // New line
    
    commands.addAll(createAlignedLine('Date:', dateOnly).codeUnits);
    commands.add(0x0A); // New line
    
    commands.addAll(createAlignedLine('Time:', timeOnly).codeUnits);
    commands.add(0x0A); // New line
    
    commands.addAll(createAlignedLine('Cashier:', receipt.cashierName).codeUnits);
    commands.add(0x0A); // New line
    
    commands.addAll(createAlignedLine('Register:', 'Terminal 1').codeUnits);
    commands.add(0x0A); // New line
    
    // Left align for the rest
    commands.addAll([0x1B, 0x61, 0x00]); // Left align
    
    // Separator line
    commands.addAll('----------------------------------------'.codeUnits);
    commands.add(0x0A);
    
    // Table header
    commands.addAll('Item             Qty     Price     Total'.codeUnits);
    commands.add(0x0A);
    commands.addAll('----------------------------------------'.codeUnits);
    commands.add(0x0A);
    
    // Items
    for (final item in receipt.items) {
      final name = item.name.padRight(16);
      final qty = item.quantity.toString().padLeft(3);
      final price = _formatCurrency(item.unitPrice).padLeft(9);
      final total = _formatCurrency(item.totalPrice).padLeft(9);
      
      commands.addAll('$name $qty $price $total'.codeUnits);
      commands.add(0x0A);
    }
    
    // Separator line
    commands.addAll('----------------------------------------'.codeUnits);
    commands.add(0x0A);
    
    // Totals with fixed positioning for consistent vertical alignment
    commands.addAll(createAlignedLine('Subtotal:', _formatCurrency(receipt.subtotal)).codeUnits);
    commands.add(0x0A);
    
    commands.addAll(createAlignedLine('Tax:', _formatCurrency(receipt.tax)).codeUnits);
    commands.add(0x0A);
    
    commands.addAll([0x1B, 0x21, 0x08]); // Bold for total
    commands.addAll(createAlignedLine('Total:', _formatCurrency(receipt.total)).codeUnits);
    commands.addAll([0x1B, 0x21, 0x00]); // Normal text
    commands.add(0x0A);
    
    // Add spacing
    commands.add(0x0A);
    
    // Payments with fixed positioning for consistent vertical alignment
    for (final payment in receipt.payments) {
      commands.addAll(createAlignedLine('${payment.method}:', _formatCurrency(payment.amount)).codeUnits);
      commands.add(0x0A);
    }
    
    // Change with fixed positioning
    if (receipt.change > 0) {
      commands.addAll(createAlignedLine('Change:', _formatCurrency(receipt.change)).codeUnits);
      commands.add(0x0A);
    }
    
    // Footer
    commands.add(0x0A);
    commands.addAll([0x1B, 0x61, 0x01]); // Center align
    commands.addAll('Thank you for your purchase!'.codeUnits);
    commands.add(0x0A);
    commands.add(0x0A);
    
    return commands;
  }
  
  /// Get paper cut command
  List<int> _getPaperCutCommand() {
    return [0x1D, 0x56, 0x00]; // GS V 00 - Full cut
  }
  
  /// Format currency amount
  String _formatCurrency(double amount) {
    return '₱${amount.toStringAsFixed(2)}';
  }
  
  /// Format date for receipt
  String _formatDate(DateTime date) {
    return '${date.day.toString().padLeft(2, '0')}/${date.month.toString().padLeft(2, '0')}/${date.year} ${date.hour.toString().padLeft(2, '0')}:${date.minute.toString().padLeft(2, '0')}';
  }
  
  /// Set printer configuration
  void setPrinterConfiguration({
    String? address,
    int? port,
  }) {
    if (address != null) {
      _printerAddress = address;
    }
    if (port != null) {
      _printerPort = port;
    }
    
    debugPrint('RealZ92PrinterService: Configuration updated - Address: $_printerAddress, Port: $_printerPort');
  }
}
