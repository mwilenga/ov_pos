import '../services/printer_service.dart';
import '../presentation/checkout_screen/checkout_screen.dart' as checkout;
import '../presentation/sales_register_screen/sales_register_screen.dart' as sales;
import '../data/repositories/config_repository.dart';
import '../data/database/app_database.dart';

/// Service for converting sales data to receipt format
class ReceiptDataService {
  /// Convert sale data to ReceiptData for printing
  static Future<ReceiptData> createReceiptFromSale({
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
    // Fetch additional store info from config (same as receipt preview)
    String storeEmail = '';
    String storeWebsite = '';
    String storeLogo = '';
    
    try {
      final database = AppDatabase();
      final configRepo = ConfigRepository(database);
      storeEmail = await configRepo.getConfig('company_email') ?? '';
      storeWebsite = await configRepo.getConfig('company_website') ?? '';
      storeLogo = await configRepo.getConfig('company_logo') ?? '';
      
      // Close database connection
      await database.close();
    } catch (e) {
      // Fallback to empty strings if config fails
      storeEmail = '';
      storeWebsite = '';
      storeLogo = '';
    }

    // Convert cart items to receipt items
    final receiptItems = cartItems.map((item) {
      return ReceiptItem(
        name: item.product.name,
        quantity: item.quantity,
        unitPrice: item.product.price,
        totalPrice: item.product.price * item.quantity,
      );
    }).toList();

    // Convert payment records to receipt payment format
    final receiptPayments = payments.map((payment) {
      return PaymentRecord(
        method: payment.method,
        amount: payment.amount,
        timestamp: payment.timestamp,
      );
    }).toList();

    return ReceiptData(
      storeName: storeName,
      storeAddress: storeAddress,
      storePhone: storePhone,
      transactionId: 'POS-$saleId',
      transactionDate: DateTime.now(),
      items: receiptItems,
      payments: receiptPayments,
      subtotal: subtotal,
      tax: tax,
      total: total,
      change: change,
      cashierName: cashierName,
      storeEmail: storeEmail,  // Fetched from config
      storeWebsite: storeWebsite, // Fetched from config  
      storeLogo: storeLogo, // Fetched from config
      receiptTitle: 'Sales Receipt',
    );
  }

  /// Convert sale data to Bill ReceiptData for printing
  static Future<ReceiptData> createBillFromSale({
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
    // Fetch additional store info from config (same as receipt)
    String storeEmail = '';
    String storeWebsite = '';
    String storeLogo = '';
    
    try {
      final database = AppDatabase();
      final configRepo = ConfigRepository(database);
      storeEmail = await configRepo.getConfig('company_email') ?? '';
      storeWebsite = await configRepo.getConfig('company_website') ?? '';
      storeLogo = await configRepo.getConfig('company_logo') ?? '';
      
      // Close database connection
      await database.close();
    } catch (e) {
      // Fallback to empty strings if config fails
      storeEmail = '';
      storeWebsite = '';
      storeLogo = '';
    }

    // Convert cart items to receipt items
    final receiptItems = cartItems.map((item) {
      return ReceiptItem(
        name: item.product.name,
        quantity: item.quantity,
        unitPrice: item.product.price,
        totalPrice: item.product.price * item.quantity,
      );
    }).toList();

    // Convert payment records to receipt payment format
    final receiptPayments = payments.map((payment) {
      return PaymentRecord(
        method: payment.method,
        amount: payment.amount,
        timestamp: payment.timestamp,
      );
    }).toList();

    return ReceiptData(
      storeName: storeName,
      storeAddress: storeAddress,
      storePhone: storePhone,
      transactionId: 'BILL-$saleId',
      transactionDate: DateTime.now(),
      items: receiptItems,
      payments: receiptPayments,
      subtotal: subtotal,
      tax: tax,
      total: total,
      change: change,
      cashierName: cashierName,
      storeEmail: storeEmail,  // Fetched from config
      storeWebsite: storeWebsite, // Fetched from config  
      storeLogo: storeLogo, // Fetched from config
      receiptTitle: 'Bill',
    );
  }

  /// Convert suspended sale data to ReceiptData for reprinting
  static ReceiptData createReceiptFromSuspendedSale({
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
  }) {
    // Convert cart items to receipt items
    final receiptItems = cartItems.map((item) {
      return ReceiptItem(
        name: item.product.name,
        quantity: item.quantity,
        unitPrice: item.product.price,
        totalPrice: item.product.price * item.quantity,
      );
    }).toList();

    // Convert payment records to receipt payment format
    final receiptPayments = payments.map((payment) {
      return PaymentRecord(
        method: payment.method,
        amount: payment.amount,
        timestamp: payment.timestamp,
      );
    }).toList();

    return ReceiptData(
      storeName: storeName,
      storeAddress: storeAddress,
      storePhone: storePhone,
      transactionId: 'SUSPENDED_$saleId',
      transactionDate: transactionDate ?? DateTime.now(),
      items: receiptItems,
      payments: receiptPayments,
      subtotal: subtotal,
      tax: tax,
      total: total,
      change: change,
      cashierName: cashierName,
      receiptTitle: 'Sales Receipt',
    );
  }

  /// Create a test receipt for demonstration
  static ReceiptData createTestReceipt() {
    return ReceiptData(
      storeName: 'VendBox POS',
      storeAddress: 'Test Address, City',
      storePhone: '+1234567890',
      transactionId: 'TEST_${DateTime.now().millisecondsSinceEpoch}',
      transactionDate: DateTime.now(),
      items: [
        ReceiptItem(
          name: 'Test Item 1',
          quantity: 2,
          unitPrice: 100.0,
          totalPrice: 200.0,
        ),
        ReceiptItem(
          name: 'Test Item 2',
          quantity: 1,
          unitPrice: 150.0,
          totalPrice: 150.0,
        ),
      ],
      payments: [
        PaymentRecord(
          method: 'Cash',
          amount: 350.0,
          timestamp: DateTime.now(),
        ),
      ],
      subtotal: 350.0,
      tax: 0.0,
      total: 350.0,
      change: 0.0,
      cashierName: 'Test User',
    );
  }

  /// Create a simplified receipt for quick printing
  static ReceiptData createSimpleReceipt({
    required String transactionId,
    required List<String> items,
    required double total,
    required String paymentMethod,
    required String cashierName,
  }) {
    final receiptItems = items.asMap().entries.map((entry) {
      return ReceiptItem(
        name: entry.value,
        quantity: 1,
        unitPrice: total / items.length,
        totalPrice: total / items.length,
      );
    }).toList();

    return ReceiptData(
      storeName: 'VendBox POS',
      storeAddress: 'Store Address',
      storePhone: '+1234567890',
      transactionId: transactionId,
      transactionDate: DateTime.now(),
      items: receiptItems,
      payments: [
        PaymentRecord(
          method: paymentMethod,
          amount: total,
          timestamp: DateTime.now(),
        ),
      ],
      subtotal: total,
      tax: 0.0,
      total: total,
      change: 0.0,
      cashierName: cashierName,
    );
  }

  /// Calculate change amount
  static double calculateChange(double total, double paidAmount) {
    return (paidAmount - total).clamp(0.0, double.infinity);
  }

  /// Format currency for display
  static String formatCurrency(double amount) {
    return '₱${amount.toStringAsFixed(2)}';
  }

  /// Validate receipt data before printing
  static bool validateReceiptData(ReceiptData receipt) {
    // Check required fields
    if (receipt.storeName.isEmpty) return false;
    if (receipt.transactionId.isEmpty) return false;
    if (receipt.items.isEmpty) return false;
    if (receipt.total <= 0) return false;
    if (receipt.cashierName.isEmpty) return false;

    // Check items validity
    for (final item in receipt.items) {
      if (item.name.isEmpty) return false;
      if (item.quantity <= 0) return false;
      if (item.unitPrice < 0) return false;
      if (item.totalPrice < 0) return false;
    }

    // Check payments validity (for receipts)
    if (receipt.payments.isEmpty) return false;
    for (final payment in receipt.payments) {
      if (payment.method.isEmpty) return false;
      if (payment.amount <= 0) return false;
    }

    return true;
  }

  /// Validate bill data before printing (bills don't require payments)
  static bool validateBillData(ReceiptData bill) {
    // Check required fields
    if (bill.storeName.isEmpty) return false;
    if (bill.transactionId.isEmpty) return false;
    if (bill.items.isEmpty) return false;
    if (bill.total <= 0) return false;
    if (bill.cashierName.isEmpty) return false;

    // Check items validity
    for (final item in bill.items) {
      if (item.name.isEmpty) return false;
      if (item.quantity <= 0) return false;
      if (item.unitPrice < 0) return false;
      if (item.totalPrice < 0) return false;
    }

    // Bills don't require payments validation (they're pre-payment)

    return true;
  }

  /// Get receipt summary for logging
  static String getReceiptSummary(ReceiptData receipt) {
    final itemCount = receipt.items.fold<int>(0, (sum, item) => sum + item.quantity);
    final paymentMethods = receipt.payments.map((p) => p.method).join(', ');
    
    return 'Receipt ${receipt.transactionId}: '
           '$itemCount items, ${formatCurrency(receipt.total)}, '
           'Paid via $paymentMethods';
  }
}
