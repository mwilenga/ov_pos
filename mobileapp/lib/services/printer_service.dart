abstract class PrinterService {
  /// Initialize the printer service
  Future<bool> initialize();
  
  /// Print a complete receipt
  Future<void> printReceipt(ReceiptData receipt);
  
  /// Print simple text
  Future<void> printText(String text);
  
  /// Print image from file path
  Future<void> printImage(String imagePath);
  
  /// Print barcode
  Future<void> printBarcode(String data);
  
  /// Print QR code
  Future<void> printQRCode(String data);
  
  /// Cut paper (if supported)
  Future<void> cutPaper();
  
  /// Get current printer status
  Future<PrinterStatus> getStatus();
  
  /// Dispose resources
  Future<void> dispose();
}

/// Printer device types
enum PrinterDeviceType {
  z92,        // Z92 POS device
  z91,        // Z91 POS device  
  bluetooth,  // Bluetooth printers
  network,    // Network printers
  usb,        // USB printers
}

/// Printer status
enum PrinterStatus {
  ready,       // Ready to print
  printing,    // Currently printing
  paperOut,    // Out of paper
  error,       // Error state
  offline,     // Printer offline
  unknown,     // Unknown status
}

/// Printer device configuration
class PrinterDevice {
  final String id;
  final String name;
  final PrinterDeviceType type;
  final Map<String, dynamic> config;
  
  PrinterDevice({
    required this.id,
    required this.name,
    required this.type,
    required this.config,
  });
  
  /// Create from JSON
  factory PrinterDevice.fromJson(Map<String, dynamic> json) {
    return PrinterDevice(
      id: json['id'] as String,
      name: json['name'] as String,
      type: PrinterDeviceType.z92, // Default to Z92 if type not found
      config: json['config'] as Map<String, dynamic>? ?? {},
    );
  }
  
  /// Convert to JSON
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'type': type.toString(),
      'config': config,
    };
  }
  
  /// Create copy with updated values
  PrinterDevice copyWith({
    String? id,
    String? name,
    PrinterDeviceType? type,
    Map<String, dynamic>? config,
  }) {
    return PrinterDevice(
      id: id ?? this.id,
      name: name ?? this.name,
      type: type ?? this.type,
      config: config ?? this.config,
    );
  }
}

/// Receipt data structure for printing
class ReceiptData {
  final String storeName;
  final String storeAddress;
  final String storePhone;
  final String storeEmail;
  final String storeWebsite;
  final String storeLogo;
  final String transactionId;
  final DateTime transactionDate;
  final List<ReceiptItem> items;
  final List<PaymentRecord> payments;
  final double subtotal;
  final double tax;
  final double total;
  final double change;
  final String cashierName;
  final String receiptTitle;
  
  ReceiptData({
    required this.storeName,
    required this.storeAddress,
    required this.storePhone,
    this.storeEmail = '',
    this.storeWebsite = '',
    this.storeLogo = '',
    required this.transactionId,
    required this.transactionDate,
    required this.items,
    required this.payments,
    required this.subtotal,
    required this.tax,
    required this.total,
    required this.change,
    required this.cashierName,
    this.receiptTitle = 'Sales Receipt',
  });
}

/// Receipt item
class ReceiptItem {
  final String name;
  final int quantity;
  final double unitPrice;
  final double totalPrice;
  final double? discount;
  
  ReceiptItem({
    required this.name,
    required this.quantity,
    required this.unitPrice,
    required this.totalPrice,
    this.discount,
  });
}

/// Payment record for receipt
class PaymentRecord {
  final String method;
  final double amount;
  final DateTime timestamp;
  
  PaymentRecord({
    required this.method,
    required this.amount,
    required this.timestamp,
  });
}
