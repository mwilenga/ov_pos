# Printer Integration Documentation

## Overview

This document describes the complete printer integration system for the VendBox POS application. The system provides a flexible, extensible architecture for supporting multiple printer types with a unified interface.

## Architecture

### Core Components

1. **PrinterService** (`lib/services/printer_service.dart`)
   - Abstract interface defining all printer operations
   - Defines data models for receipts, items, and payments
   - Enums for printer types and status

2. **PrinterServiceFactory** (`lib/services/printer_service_factory.dart`)
   - Factory pattern for creating printer service instances
   - Currently implements FallbackZ92PrinterService for testing
   - Ready for real Z92 integration when needed

3. **ReceiptDataService** (`lib/services/receipt_data_service.dart`)
   - Converts sales data to receipt format
   - Handles data validation and formatting
   - Provides utility methods for receipt creation

4. **PrinterIntegrationService** (`lib/services/printer_integration_service.dart`)
   - High-level service for printer operations
   - Manages printer lifecycle and error handling
   - Provides convenient methods for common tasks

5. **CheckoutPrinterIntegration** (`lib/services/checkout_printer_integration.dart`)
   - Example integration with checkout process
   - Shows how to use printer service in real scenarios
   - Provides status monitoring for UI

6. **PrinterSettingsScreen** (`lib/presentation/printer_settings_screen/printer_settings_screen.dart`)
   - Complete UI for printer configuration
   - Device selection and testing capabilities
   - Status monitoring and configuration display

## Data Models

### ReceiptData
```dart
class ReceiptData {
  final String storeName;
  final String storeAddress;
  final String storePhone;
  final String transactionId;
  final DateTime transactionDate;
  final List<ReceiptItem> items;
  final List<PaymentRecord> payments;
  final double subtotal;
  final double tax;
  final double total;
  final double change;
  final String cashierName;
}
```

### ReceiptItem
```dart
class ReceiptItem {
  final String name;
  final int quantity;
  final double unitPrice;
  final double totalPrice;
}
```

### PaymentRecord
```dart
class PaymentRecord {
  final String method;
  final double amount;
  final DateTime timestamp;
}
```

### PrinterDevice
```dart
class PrinterDevice {
  final String id;
  final String name;
  final PrinterDeviceType type;
  final Map<String, dynamic> config;
}
```

## Usage Examples

### Basic Receipt Printing
```dart
// Initialize printer
final device = PrinterDevice(
  id: 'z92_builtin',
  name: 'Z92 Built-in Printer',
  type: PrinterDeviceType.z92,
  config: {'connection': 'builtin'},
);

await PrinterIntegrationService.initializePrinter(device);

// Print receipt
await PrinterIntegrationService.printSaleReceipt(
  saleId: 123,
  storeName: 'VendBox POS',
  storeAddress: '123 Main St',
  storePhone: '+1234567890',
  cartItems: cartItems,
  subtotal: 100.0,
  tax: 8.0,
  total: 108.0,
  cashierName: 'John Doe',
  payments: payments,
);
```

### Integration with Checkout
```dart
// In checkout completion
await CheckoutPrinterIntegration.printReceiptAfterSale(
  saleId: saleId,
  storeName: config.companyName,
  storeAddress: config.companyAddress,
  storePhone: config.companyPhone,
  cartItems: cart.items,
  subtotal: cart.subtotal,
  tax: cart.tax,
  total: cart.total,
  cashierName: employee.name,
  payments: payments,
  change: change,
);
```

### Status Monitoring
```dart
final status = await PrinterIntegrationService.getPrinterStatus();
final isReady = await PrinterIntegrationService.isPrinterReady();
final deviceInfo = await CheckoutPrinterIntegration.getPrinterStatusForUI();
```

## Printer Types

### Currently Supported
- **Z92 POS Printer** - Primary target device (fallback implementation)
- **Z91 POS Printer** - Alternative POS device (placeholder)
- **Bluetooth Printer** - Generic Bluetooth support (placeholder)
- **Network Printer** - Network-connected printers (placeholder)
- **USB Printer** - USB-connected printers (placeholder)

### Adding New Printer Types
1. Create new service class implementing `PrinterService`
2. Add new enum value to `PrinterDeviceType`
3. Update factory to create new service
4. Add device configuration in settings screen

## Settings Integration

### Navigation
```
More Menu → System → Printer Settings
```

### Features
- Device selection dropdown
- Real-time status monitoring
- Test printing functions
- Device configuration display
- Connection testing

### Configuration
Settings are stored in the app configuration and can be accessed via:
```dart
final selectedDevice = PrinterIntegrationService.getSelectedDevice();
```

## Error Handling

### Common Error Scenarios
1. **Printer not initialized** - Returns false, logs error
2. **Invalid receipt data** - Validation fails, returns error
3. **Printer offline** - Status monitoring detects, reports error
4. **Connection failure** - Graceful fallback, error reporting

### Error Recovery
- Automatic retry on transient failures
- Graceful degradation when printer unavailable
- User-friendly error messages
- Debug logging for troubleshooting

## Testing

### Test Functions
```dart
// Test receipt printing
await PrinterIntegrationService.printTestReceipt();

// Test text printing
await PrinterIntegrationService.printText('Test message');

// Test barcode printing
await PrinterIntegrationService.printBarcode('123456789');

// Test QR code printing
await PrinterIntegrationService.printQRCode('https://example.com');
```

### Test Receipt Format
```
VendBox POS
Test Address, City
Tel: +1234567890

Transaction ID: TEST_1234567890
Date: 28/03/2026 16:30
Cashier: Test User
----------------------------------------
Item             Qty     Price     Total
----------------------------------------
Test Item 1        2   ₱100.00   ₱200.00
Test Item 2        1   ₱150.00   ₱150.00
----------------------------------------
Subtotal: ₱350.00
Tax: ₱0.00
Total: ₱350.00

Cash: ₱350.00

Thank you for your purchase!
```

## Future Enhancements

### Real Z92 Integration
1. Add `posz92printer` package dependency
2. Replace FallbackZ92PrinterService with real implementation
3. Test with actual Z92 hardware
4. Add device-specific configuration options

### Advanced Features
1. **Multiple printer support** - Configure multiple devices
2. **Print queue management** - Handle multiple print jobs
3. **Custom receipt templates** - User-configurable layouts
4. **Logo printing** - Store logos on receipts
5. **Barcode/QR code generation** - Dynamic code creation
6. **Receipt history** - Store printed receipts
7. **Email receipts** - Digital receipt options

### Integration Points
1. **Sales completion** - Auto-print after sale
2. **Suspended sales** - Print on resume
3. **Inventory adjustments** - Print adjustment reports
4. **End-of-day reports** - Daily summary printing
5. **Customer receipts** - Email/SMS options

## Troubleshooting

### Common Issues
1. **Dropdown layout errors** - Fixed by using Flexible instead of Expanded
2. **Type conflicts** - Resolved with proper imports and prefixes
3. **Null safety** - All types properly handled
4. **Async operations** - Proper Future handling throughout

### Debug Information
All services include comprehensive debug logging:
```dart
debugPrint('PrinterIntegrationService: Operation completed successfully');
```

### Performance Considerations
- Lazy initialization of printer services
- Efficient data conversion
- Minimal memory footprint
- Proper resource cleanup

## Security Considerations
- No sensitive data in debug logs
- Secure printer configuration storage
- Input validation for all data
- Safe error message handling

## Conclusion

The printer integration system provides a robust, extensible foundation for receipt printing in the VendBox POS application. The modular architecture allows for easy expansion and maintenance while providing a consistent interface across different printer types.

The current implementation includes a fully functional fallback system that can be used immediately, with clear upgrade paths to real printer hardware when available.
