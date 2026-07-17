import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/app_export.dart';
import '../../presentation/sales_register_screen/sales_register_screen.dart';
import '../../data/repositories/config_repository.dart';
import '../../data/repositories/sales_repository_provider.dart';
import '../../data/models/sale_model.dart';
import '../../data/models/employee_model.dart';
import '../../providers/auth_provider.dart';
import '../../providers/stock_location_provider.dart';
import '../../services/checkout_printer_integration.dart';
import '../../services/printer_integration_service.dart';
import '../../services/printer_helper.dart';
import '../../services/printer_test_util.dart';
import './widgets/checkout_confirmation_widget.dart';
import './widgets/checkout_order_summary_widget.dart';
import './widgets/customer_selection_widget.dart';
import './widgets/payments_list_card_widget.dart';
import './widgets/payment_input_card_widget.dart';
import '../common/widgets/user_profile_widget.dart';

// Payment record model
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

class CheckoutScreen extends ConsumerStatefulWidget {
  const CheckoutScreen({super.key});

  @override
  ConsumerState<CheckoutScreen> createState() => _CheckoutScreenState();
}

class _CheckoutScreenState extends ConsumerState<CheckoutScreen> {
  String _selectedPaymentMethod = 'Cash';
  double _paymentAmount = 0.0;
  final List<PaymentRecord> _payments = [];
  bool _isProcessing = false;
  bool _isComplete = false;
  String _transactionId = '';
  bool _orderSummaryExpanded = true;
  Customer? _selectedCustomer;
  bool _isSuspendMode = false;
  int? _resumedSaleId; // Track if this is a resumed sale
  
  // Config values
  String _currencySymbol = '₱';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = false;
  double _taxRate = 0.08;
  String _taxName = 'Tax';
  List<String> _paymentMethods = ['Cash'];

  @override
  void initState() {
    super.initState();
    _loadConfig();
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    
    // Check if suspend mode is enabled (moved from initState)
    final args = _getArgs(context);
    _isSuspendMode = args['suspendMode'] as bool? ?? false;
    _resumedSaleId = args['resumedSaleId'] as int?;
    
    // If suspend mode, show suspend dialog immediately
    if (_isSuspendMode) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        _showSuspendDialog();
      });
    }
    
    // Restore payments from resumed sale if any
    debugPrint('DEBUG: Checking for restored payments...');
    debugPrint('DEBUG: args keys: ${args.keys.toList()}');
    debugPrint('DEBUG: args[payments] type: ${args['payments'].runtimeType}');
    debugPrint('DEBUG: args[payments] value: ${args['payments']}');
    
    final restoredPaymentsData = args['payments'] as List? ?? [];
    debugPrint('DEBUG: restoredPaymentsData length: ${restoredPaymentsData.length}');
    
    if (restoredPaymentsData.isNotEmpty) {
      debugPrint('DEBUG: Restoring payments...');
      _payments.clear();
      // Convert dynamic PaymentRecord objects to local PaymentRecord type
      for (final payment in restoredPaymentsData) {
        debugPrint('DEBUG: Processing payment: ${payment.runtimeType} - $payment');
        if (payment is PaymentRecord) {
          debugPrint('DEBUG: Adding PaymentRecord: ${payment.method} - ${payment.amount}');
          _payments.add(payment);
        } else if (payment is Map<String, dynamic>) {
          // Handle case where PaymentRecord comes as Map from different type
          debugPrint('DEBUG: Converting Map to PaymentRecord: $payment');
          _payments.add(PaymentRecord(
            method: payment['method'] as String,
            amount: (payment['amount'] as num).toDouble(),
            timestamp: payment['timestamp'] as DateTime,
          ));
        } else {
          // Handle case where PaymentRecord comes from different class (type mismatch)
          debugPrint('DEBUG: Converting foreign PaymentRecord to local PaymentRecord: $payment');
          try {
            // Use reflection-like approach to access properties
            final method = payment.method as String;
            final amount = (payment.amount as num).toDouble();
            final timestamp = payment.timestamp as DateTime;
            _payments.add(PaymentRecord(
              method: method,
              amount: amount,
              timestamp: timestamp,
            ));
          } catch (e) {
            debugPrint('DEBUG: Failed to convert payment: $e');
          }
        }
      }
      debugPrint('DEBUG: Final _payments length: ${_payments.length}');
    } else {
      debugPrint('DEBUG: No payments to restore');
    }

    // Default payment amount to grand total or remaining balance
    final grandTotal = (args['grandTotal'] as num?)?.toDouble() ?? 0.0;
    if (_paymentAmount == 0.0 && grandTotal > 0) {
      setState(() => _paymentAmount = grandTotal);
    }
    
    // Update payment amount to remaining balance after restoring payments
    if (_payments.isNotEmpty) {
      final remainingBalance = (grandTotal - _totalPayments).clamp(0.0, double.infinity);
      setState(() => _paymentAmount = remainingBalance);
      debugPrint('DEBUG: Updated _paymentAmount to remaining balance: $_paymentAmount');
    }
  }

  
  Future<void> _loadConfig() async {
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final currencySymbol = await configRepo.getConfig('currency_symbol');
      final decimalsStr = await configRepo.getConfig('currency_decimals');
      final thousandsSepStr = await configRepo.getConfig('thousands_separator');
      final taxRateStr = await configRepo.getConfig('default_tax_1_rate');
      final taxNameStr = await configRepo.getConfig('default_tax_1_name');
      
      // Load payment methods from language files
      // For now use hardcoded list, can be enhanced to load from config
      final methods = ['Cash', 'Credit Card', 'Debit Card', 'Mobile Money', 'Check'];
      
      if (mounted) {
        setState(() {
          _currencySymbol = currencySymbol ?? '₱';
          _currencyDecimals = int.tryParse(decimalsStr ?? '2') ?? 2;
          _useThousandsSeparator = thousandsSepStr == 'true';
          _taxRate = double.tryParse(taxRateStr ?? '0.08') ?? 0.08;
          _taxName = taxNameStr ?? 'Tax';
          _paymentMethods = methods;
        });
      }
    } catch (e) {
      // Use defaults if config loading fails
      if (mounted) {
        setState(() {
          _currencySymbol = '₱';
          _currencyDecimals = 2;
          _useThousandsSeparator = false;
          _taxRate = 0.08;
          _taxName = 'Tax';
          _paymentMethods = ['Cash', 'Credit Card', 'Debit Card', 'Mobile Money', 'Check'];
        });
      }
    }
  }

  Future<int> _getSuspendedSalesCount() async {
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final personIdStr = await configRepo.getConfig('person_id');
      if (personIdStr == null) return 0;
      
      final employeeId = int.parse(personIdStr);
      final salesRepo = ref.read(salesRepositoryProvider);
      return await salesRepo.getSuspendedSalesCount(employeeId);
    } catch (e) {
      return 0;
    }
  }

  Map<String, dynamic> _getArgs(BuildContext context) {
    final args = ModalRoute.of(context)?.settings.arguments;
    if (args is Map<String, dynamic>) return args;
    return {
      'cartItems': <CartItem>[],
      'subtotal': 0.0,
      'taxAmount': 0.0,
      'totalDiscount': 0.0,
      'grandTotal': 0.0,
      'payments': <dynamic>[],
    };
  }

  double get _totalPayments => _payments.fold(0.0, (sum, p) => sum + p.amount);
  
  double get _balance {
    final args = _getArgs(context);
    final grandTotal = (args['grandTotal'] as num?)?.toDouble() ?? 0.0;
    return (grandTotal - _totalPayments).clamp(0, double.infinity);
  }
  
  bool get _canCompleteSale => _balance == 0.0;
  
  void _addPayment() {
    if (_paymentAmount <= 0 || _paymentAmount > _balance) return;
    
    setState(() {
      _payments.add(PaymentRecord(
        method: _selectedPaymentMethod,
        amount: _paymentAmount,
        timestamp: DateTime.now(),
      ));
      
      // Reset payment amount to remaining balance
      _paymentAmount = _balance;
    });
  }
  
  void _removePayment(int index) {
    if (index < 0 || index >= _payments.length) return;
    setState(() {
      _payments.removeAt(index);
      // Reset payment amount to remaining balance
      _paymentAmount = _balance;
    });
  }

  Future<void> _completeSale(double grandTotal) async {
    if (!_canCompleteSale) return;
    
    setState(() => _isProcessing = true);
    
    try {
      // Get current employee from auth
      var employee = ref.read(currentEmployeeProvider);
      
      // Fallback: Try to get from config if auth provider returns null
      if (employee == null) {
        final configRepo = ref.read(configRepositoryProvider);
        final personIdStr = await configRepo.getConfig('person_id');
        final employeeName = await configRepo.getConfig('employee_name');
        
        if (personIdStr != null && employeeName != null) {
          // Create temporary employee model from config
          employee = EmployeeModel(
            personId: int.parse(personIdStr),
            firstName: employeeName.split(' ').first,
            lastName: employeeName.split(' ').length > 1 ? employeeName.split(' ').last : '',
            username: employeeName,
            email: '',
            phoneNumber: '',
            modules: [], // Permissions not needed for checkout
          );
        } else {
          throw Exception('No employee logged in');
        }
      }
      
      // Get current location
      final locationId = ref.read(selectedLocationProvider) ?? 1;
      
      // Get cart items from arguments
      final args = _getArgs(context);
      final cartItems = args['cartItems'] as List<CartItem>? ?? [];
      final subtotal = (args['subtotal'] as num?)?.toDouble() ?? 0.0;
      final taxAmount = (args['taxAmount'] as num?)?.toDouble() ?? 0.0;
      
      // Build sale items
      final saleItems = <SaleItemModel>[];
      int lineNumber = 1;
      for (final cartItem in cartItems) {
        int itemId;
        try {
          itemId = int.parse(cartItem.product.id);
        } catch (e) {
          // Skip items with invalid IDs
          continue;
        }
        
        saleItems.add(SaleItemModel(
          itemId: itemId,
          description: cartItem.product.name,
          lineNumber: lineNumber++,
          quantityPurchased: cartItem.quantity.toDouble(),
          itemCostPrice: 0.0, // TODO: Get from item data
          itemUnitPrice: cartItem.product.price,
          itemLocation: locationId,
        ));
      }
      
      // Build sale payments from collected payments
      final salePayments = <SalePaymentModel>[];
      for (final payment in _payments) {
        salePayments.add(SalePaymentModel(
          paymentType: payment.method,
          paymentAmount: payment.amount,
          paymentDate: DateTime.now(),
        ));
      }
      
      // Create sale model
      final sale = SaleModel(
        saleTime: DateTime.now(),
        employeeId: employee.personId,
        comment: 'Mobile POS Sale',
        subtotal: subtotal,
        tax: taxAmount,
        total: grandTotal,
        items: saleItems,
        payments: salePayments,
      );
      
      // Save sale to local database (will be synced later)
      final salesRepo = ref.read(salesRepositoryProvider);
      final saleId = await salesRepo.createSale(sale);
      
      // If this was a resumed sale, delete the original suspended sale
      if (_resumedSaleId != null) {
        await salesRepo.deleteSale(_resumedSaleId!);
      }
      
      final txId = 'POS-$saleId';
      
      if (!mounted) return;
      setState(() {
        _isProcessing = false;
        _isComplete = true;
        _transactionId = txId;
      });

      // Print receipt after successful sale
      await _printReceiptAfterSale(saleId, grandTotal, employee);
    } catch (e) {
      if (!mounted) return;
      setState(() => _isProcessing = false);
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Failed to complete sale: $e'),
          backgroundColor: AppTheme.error,
        ),
      );
    }
  }

  /// Print receipt after successful sale completion
  Future<void> _printReceiptAfterSale(int saleId, double grandTotal, EmployeeModel employee) async {
    try {
      // Get store configuration
      final configRepo = ref.read(configRepositoryProvider);
      final storeName = await configRepo.getConfig('company_name') ?? 'VendBox POS';
      final storeAddress = await configRepo.getConfig('company_address') ?? 'Store Address';
      final storePhone = await configRepo.getConfig('company_phone') ?? '+1234567890';
      
      // Get cart items from arguments
      final args = _getArgs(context);
      final cartItems = args['cartItems'] as List<CartItem>? ?? [];
      final subtotal = (args['subtotal'] as num?)?.toDouble() ?? 0.0;
      final taxAmount = (args['taxAmount'] as num?)?.toDouble() ?? 0.0;
      
      // Calculate change
      final totalPaid = _payments.fold<double>(0.0, (sum, payment) => sum + payment.amount);
      final change = (totalPaid - grandTotal).clamp(0.0, double.infinity);
      
      // Print receipt using integration service
      await CheckoutPrinterIntegration.printReceiptAfterSale(
        saleId: saleId,
        storeName: storeName,
        storeAddress: storeAddress,
        storePhone: storePhone,
        cartItems: cartItems,
        subtotal: subtotal,
        tax: taxAmount,
        total: grandTotal,
        cashierName: '${employee.firstName} ${employee.lastName}',
        payments: _payments,
        change: change,
      );
    } catch (e) {
      // Don't show error to user for printing failures, just log it
      print('Failed to print receipt: $e');
    }
  }

  /// Debug method to test printer (call this from developer tools or add to debug menu)
  void debugTestPrinter() {
    print('=== DEBUG: Testing Printer ===');
    PrinterTestUtil.quickTest();
  }

  void _generateBill() async {
    // Get cart data for bill generation
    final args = _getArgs(context);
    final cartItems = args['cartItems'] as List<CartItem>? ?? [];
    final subtotal = cartItems.fold(0.0, (sum, item) => sum + item.lineTotal);
    final taxAmount = subtotal * _taxRate;
    final grandTotal = subtotal + taxAmount;
    
    // Show loading message
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text('Generating bill for ${cartItems.length} items...'),
        backgroundColor: AppTheme.primary,
        duration: const Duration(seconds: 2),
      ),
    );
    
    try {
      // Get store information from config
      final configRepo = ref.read(configRepositoryProvider);
      final storeName = await configRepo.getConfig('company_name') ?? 'VendBox Store';
      final storeAddress = await configRepo.getConfig('company_address') ?? 'Store Address';
      final storePhone = await configRepo.getConfig('company_phone') ?? 'Store Phone';
      
      // Get cashier name
      final authState = ref.read(authProvider);
      final employee = authState.employee;
      final cashierName = employee != null 
          ? '${employee.firstName} ${employee.lastName}'
          : 'Cashier';
      
      // Generate a temporary bill ID (since sale isn't completed yet)
      final billId = DateTime.now().millisecondsSinceEpoch % 100000;
      
      // Check if printer is ready and initialize if needed
      final isReady = await PrinterIntegrationService.isPrinterReady();
      if (!isReady) {
        debugPrint('Checkout: Printer not ready, attempting initialization...');
        final initialized = await PrinterHelper.ensurePrinterReady();
        if (!initialized) {
          debugPrint('Checkout: Printer initialization failed, skipping bill print');
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text('Failed to initialize printer. Please check printer connection.'),
                backgroundColor: AppTheme.error,
                duration: const Duration(seconds: 4),
              ),
            );
          }
          return;
        }
        debugPrint('Checkout: Printer initialized successfully');
      }

      // Print the bill using the same printer integration as receipts
      // For bills, we pass empty payments list since it's pre-payment
      final success = await PrinterIntegrationService.printBill(
        saleId: billId,
        storeName: storeName,
        storeAddress: storeAddress,
        storePhone: storePhone,
        cartItems: cartItems,
        subtotal: subtotal,
        tax: taxAmount,
        total: grandTotal,
        cashierName: cashierName,
        payments: [], // Bills are pre-payment, no payments yet
        change: 0.0, // No change for bills
      );
      
      if (success) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Bill printed successfully!'),
            backgroundColor: AppTheme.success,
            duration: const Duration(seconds: 3),
          ),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Failed to print bill. Please check printer connection.'),
            backgroundColor: AppTheme.error,
            duration: const Duration(seconds: 4),
          ),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error generating bill: $e'),
          backgroundColor: AppTheme.error,
          duration: const Duration(seconds: 4),
        ),
      );
    }
  }

  void _showSuspendDialog() {
    // Calculate subtotal and tax for suspension
    final args = _getArgs(context);
    final cartItems = args['cartItems'] as List<CartItem>? ?? [];
    final subtotal = cartItems.fold(0.0, (sum, item) => sum + item.lineTotal);
    final taxAmount = subtotal * _taxRate;
    final grandTotal = subtotal + taxAmount;
    
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: AppTheme.surface,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Row(
          children: [
            Container(
              width: 36,
              height: 36,
              decoration: BoxDecoration(
                color: AppTheme.warningContainer,
                borderRadius: BorderRadius.circular(8),
              ),
              child: const Icon(
                Icons.pause_circle_outline_rounded,
                color: AppTheme.warning,
                size: 20,
              ),
            ),
            const SizedBox(width: 10),
            Text(
              'Suspend Sale',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 17,
                fontWeight: FontWeight.w700,
                color: AppTheme.onSurface,
              ),
            ),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'This sale will be put on hold. You can resume it later from the register.',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 14,
                color: AppTheme.muted,
                height: 1.5,
              ),
            ),
            const SizedBox(height: 12),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: AppTheme.surfaceVariant,
                borderRadius: BorderRadius.circular(8),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    '${cartItems.fold(0, (s, i) => s + i.quantity)} items',
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 13,
                      color: AppTheme.onSurfaceVariant,
                    ),
                  ),
                  Text(
                    '\$${grandTotal.toStringAsFixed(2)}',
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                      color: AppTheme.primary,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: Text(
              'Cancel',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: AppTheme.muted,
              ),
            ),
          ),
          FilledButton(
            style: FilledButton.styleFrom(
              backgroundColor: AppTheme.warning,
              foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(8),
              ),
            ),
            onPressed: () async {
              Navigator.pop(ctx);
              
              try {
                // Get employee ID
                final configRepo = ref.read(configRepositoryProvider);
                final personIdStr = await configRepo.getConfig('person_id');
                if (personIdStr == null) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Error: Employee not found')),
                    );
                  }
                  return;
                }
                
                final employeeId = int.parse(personIdStr);
                final salesRepo = ref.read(salesRepositoryProvider);
                
                // Suspend the sale
                if (_resumedSaleId != null) {
                  // Update existing suspended sale
                  await salesRepo.updateSuspendedSale(
                    saleId: _resumedSaleId!,
                    cartItems: cartItems,
                    subtotal: subtotal,
                    tax: taxAmount,
                    total: grandTotal,
                    employeeId: employeeId,
                    customerId: null, // TODO: Get customer if selected
                    comment: null, // TODO: Add comment field if needed
                    payments: _payments, // Pass current payments
                  );
                } else {
                  // Create new suspended sale
                  await salesRepo.suspendSale(
                    cartItems: cartItems,
                    subtotal: subtotal,
                    tax: taxAmount,
                    total: grandTotal,
                    employeeId: employeeId,
                    customerId: null, // TODO: Get customer if selected
                    comment: null, // TODO: Add comment field if needed
                    payments: _payments, // Pass current payments
                  );
                }
                
                if (mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Row(
                        children: [
                          const Icon(
                            Icons.pause_circle_filled_rounded,
                            color: Colors.white,
                            size: 18,
                          ),
                          const SizedBox(width: 8),
                          Text(
                            'Sale suspended successfully',
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 13,
                              fontWeight: FontWeight.w500,
                              color: Colors.white,
                            ),
                          ),
                        ],
                      ),
                      backgroundColor: AppTheme.warning,
                      behavior: SnackBarBehavior.floating,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                      duration: const Duration(seconds: 3),
                    ),
                  );
                  Navigator.pushNamedAndRemoveUntil(
                    context,
                    AppRoutes.salesRegisterScreen,
                    (route) => false,
                  );
                }
              } catch (e) {
                if (mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text('Failed to suspend sale: $e'),
                      backgroundColor: AppTheme.error,
                    ),
                  );
                }
              }
            },
            child: Text(
              'Suspend',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 14,
                fontWeight: FontWeight.w600,
              ),
            ),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final args = _getArgs(context);
    final cartItems = args['cartItems'] as List<CartItem>? ?? [];
    final subtotal = (args['subtotal'] as num?)?.toDouble() ?? 0.0;
    final taxAmount = (args['taxAmount'] as num?)?.toDouble() ?? 0.0;
    final totalDiscount = (args['totalDiscount'] as num?)?.toDouble() ?? 0.0;
    // Calculate grand total from cart items if not provided
    final calculatedGrandTotal = cartItems.fold(0.0, (sum, item) => sum + item.lineTotal) + taxAmount;
    final passedGrandTotal = (args['grandTotal'] as num?)?.toDouble();
    final grandTotal = passedGrandTotal ?? calculatedGrandTotal;
    
    // Debug logging
    print('DEBUG: cartItems length: ${cartItems.length}');
    print('DEBUG: passedGrandTotal: $passedGrandTotal');
    print('DEBUG: calculatedGrandTotal: $calculatedGrandTotal');
    print('DEBUG: final grandTotal: $grandTotal');
    if (cartItems.isNotEmpty) {
      print('DEBUG: first item: ${cartItems.first.product.name} - ${cartItems.first.lineTotal}');
    }
    final isTablet = MediaQuery.of(context).size.width >= 600;

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: _isComplete
          ? null
          : AppBar(
              backgroundColor: AppTheme.surface,
              elevation: 0,
              scrolledUnderElevation: 1,
              shadowColor: Colors.black.withAlpha(20),
              leading: IconButton(
                icon: const Icon(
                  Icons.arrow_back_rounded,
                  color: AppTheme.onSurface,
                ),
                onPressed: () {
                  if (_resumedSaleId != null) {
                    // For resumed sales, go back to sales register with restored cart
                    Navigator.pushNamedAndRemoveUntil(
                      context,
                      AppRoutes.salesRegisterScreen,
                      (route) => false,
                      arguments: {
                        'restoredCartItems': _getArgs(context)['cartItems'] as List<CartItem>?,
                      },
                    );
                  } else {
                    // Normal checkout - just go back
                    Navigator.pop(context);
                  }
                },
              ),
              title: Row(
                children: [
                  if (_resumedSaleId != null) ...[
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: AppTheme.warning.withAlpha(26),
                        borderRadius: BorderRadius.circular(4),
                      ),
                      child: Text(
                        'RESUMED',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 10,
                          fontWeight: FontWeight.w700,
                          color: AppTheme.warning,
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                  ],
                    Flexible(
                      child: Text(
                        'Checkout',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 18,
                          fontWeight: FontWeight.w700,
                          color: AppTheme.onSurface,
                        ),
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                ],
              ),
              actions: [
                // Suspend Sale button in AppBar
                IconButton(
                  icon: const Icon(
                    Icons.pause_circle_outline_rounded,
                    color: AppTheme.warning,
                    size: 22,
                  ),
                  tooltip: 'Suspend Sale',
                  onPressed: () => _showSuspendDialog(),
                ),
                UserProfileIconButton(
                  tooltip: 'User Profile',
                ),
                Container(
                  margin: const EdgeInsets.only(right: 16),
                  padding: const EdgeInsets.symmetric(
                    horizontal: 10,
                    vertical: 5,
                  ),
                  decoration: BoxDecoration(
                    color: AppTheme.primaryContainer,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Row(
                    children: [
                      const Icon(
                        Icons.receipt_outlined,
                        size: 14,
                        color: AppTheme.primary,
                      ),
                      const SizedBox(width: 4),
                      Text(
                        '${cartItems.fold(0, (s, i) => s + i.quantity)} items',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: AppTheme.primary,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
      body: SafeArea(
        child: AnimatedSwitcher(
          duration: const Duration(milliseconds: 350),
          switchInCurve: Curves.easeOutCubic,
          transitionBuilder: (child, animation) {
            return FadeTransition(
              opacity: animation,
              child: SlideTransition(
                position: Tween<Offset>(
                  begin: const Offset(0, 0.05),
                  end: Offset.zero,
                ).animate(animation),
                child: child,
              ),
            );
          },
          child: _isComplete
              ? CheckoutConfirmationWidget(
                  key: const ValueKey('confirmation'),
                  transactionId: _transactionId,
                  grandTotal: grandTotal,
                  payments: _payments,
                  changeAmount: (_totalPayments - grandTotal).clamp(0.0, double.infinity),
                  currencySymbol: _currencySymbol,
                  currencyDecimals: _currencyDecimals,
                  useThousandsSeparator: _useThousandsSeparator,
                  cartItems: cartItems,
                  subtotal: subtotal,
                  taxAmount: taxAmount,
                  totalDiscount: totalDiscount,
                  onNewTransaction: () {
                    Navigator.pushNamedAndRemoveUntil(
                      context,
                      AppRoutes.salesRegisterScreen,
                      (route) => false,
                    );
                  },
                )
              : isTablet
              ? _TabletCheckoutBody(
                  key: const ValueKey('tablet-checkout'),
                  cartItems: cartItems,
                  subtotal: subtotal,
                  taxAmount: taxAmount,
                  totalDiscount: totalDiscount,
                  grandTotal: grandTotal,
                  currencySymbol: _currencySymbol,
                  currencyDecimals: _currencyDecimals,
                  useThousandsSeparator: _useThousandsSeparator,
                  taxLabel: '$_taxName (${(_taxRate * 100).toStringAsFixed(0)}%)',
                  payments: _payments,
                  selectedPaymentMethod: _selectedPaymentMethod,
                  paymentAmount: _paymentAmount,
                  paymentMethods: _paymentMethods,
                  totalPayments: _totalPayments,
                  balance: _balance,
                  canCompleteSale: _canCompleteSale,
                  isProcessing: _isProcessing,
                  orderSummaryExpanded: _orderSummaryExpanded,
                  selectedCustomer: _selectedCustomer,
                  onPaymentMethodChanged: (v) => setState(() => _selectedPaymentMethod = v),
                  onPaymentAmountChanged: (v) => setState(() => _paymentAmount = v),
                  onAddPayment: _addPayment,
                  onDeletePayment: _removePayment,
                  onToggleSummary: () => setState(
                    () => _orderSummaryExpanded = !_orderSummaryExpanded,
                  ),
                  onCompleteSale: () => _completeSale(grandTotal),
                  onCustomerSelected: (c) =>
                      setState(() => _selectedCustomer = c),
                  onSuspendSale: () => _showSuspendDialog(),
                  onGenerateBill: () => _generateBill(),
                )
              : _PhoneCheckoutBody(
                  key: const ValueKey('phone-checkout'),
                  cartItems: cartItems,
                  subtotal: subtotal,
                  taxAmount: taxAmount,
                  totalDiscount: totalDiscount,
                  grandTotal: grandTotal,
                  currencySymbol: _currencySymbol,
                  currencyDecimals: _currencyDecimals,
                  useThousandsSeparator: _useThousandsSeparator,
                  taxLabel: '$_taxName (${(_taxRate * 100).toStringAsFixed(0)}%)',
                  payments: _payments,
                  selectedPaymentMethod: _selectedPaymentMethod,
                  paymentAmount: _paymentAmount,
                  paymentMethods: _paymentMethods,
                  totalPayments: _totalPayments,
                  balance: _balance,
                  canCompleteSale: _canCompleteSale,
                  isProcessing: _isProcessing,
                  orderSummaryExpanded: _orderSummaryExpanded,
                  selectedCustomer: _selectedCustomer,
                  onPaymentMethodChanged: (v) => setState(() => _selectedPaymentMethod = v),
                  onPaymentAmountChanged: (v) => setState(() => _paymentAmount = v),
                  onAddPayment: _addPayment,
                  onDeletePayment: _removePayment,
                  onToggleSummary: () => setState(
                    () => _orderSummaryExpanded = !_orderSummaryExpanded,
                  ),
                  onCompleteSale: () => _completeSale(grandTotal),
                  onCustomerSelected: (c) =>
                      setState(() => _selectedCustomer = c),
                  onSuspendSale: () => _showSuspendDialog(),
                  onGenerateBill: () => _generateBill(),
                ),
        ),
      ),
    );
  }
}

class _PhoneCheckoutBody extends StatelessWidget {
  final List<CartItem> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final String taxLabel;
  final List<PaymentRecord> payments;
  final String selectedPaymentMethod;
  final double paymentAmount;
  final List<String> paymentMethods;
  final double totalPayments;
  final double balance;
  final bool canCompleteSale;
  final bool isProcessing;
  final bool orderSummaryExpanded;
  final Customer? selectedCustomer;
  final ValueChanged<String> onPaymentMethodChanged;
  final ValueChanged<double> onPaymentAmountChanged;
  final VoidCallback onAddPayment;
  final void Function(int index) onDeletePayment;
  final VoidCallback onToggleSummary;
  final VoidCallback onCompleteSale;
  final ValueChanged<Customer?> onCustomerSelected;
  final VoidCallback onSuspendSale;
  final VoidCallback onGenerateBill;

  const _PhoneCheckoutBody({
    super.key,
    required this.cartItems,
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.taxLabel,
    required this.payments,
    required this.selectedPaymentMethod,
    required this.paymentAmount,
    required this.paymentMethods,
    required this.totalPayments,
    required this.balance,
    required this.canCompleteSale,
    required this.isProcessing,
    required this.orderSummaryExpanded,
    required this.selectedCustomer,
    required this.onPaymentMethodChanged,
    required this.onPaymentAmountChanged,
    required this.onAddPayment,
    required this.onDeletePayment,
    required this.onToggleSummary,
    required this.onCompleteSale,
    required this.onCustomerSelected,
    required this.onSuspendSale,
    required this.onGenerateBill,
  });

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      padding: const EdgeInsets.fromLTRB(16, 12, 16, 100),
      child: Column(
        children: [
          // Customer selection
          CustomerSelectionWidget(
            selectedCustomer: selectedCustomer,
            onCustomerSelected: onCustomerSelected,
          ),
          const SizedBox(height: 12),
          // Order summary
          CheckoutOrderSummaryWidget(
            cartItems: cartItems,
            subtotal: subtotal,
            taxAmount: taxAmount,
            totalDiscount: totalDiscount,
            grandTotal: grandTotal,
            currencySymbol: currencySymbol,
            currencyDecimals: currencyDecimals,
            useThousandsSeparator: useThousandsSeparator,
            taxLabel: taxLabel,
            isExpanded: orderSummaryExpanded,
            onToggle: onToggleSummary,
          ),
          const SizedBox(height: 16),
          // Payments list (if any)
          if (payments.isNotEmpty) ...[
            PaymentsListCard(
              payments: payments,
              totalPayments: totalPayments,
              balance: balance,
              currencySymbol: currencySymbol,
              currencyDecimals: currencyDecimals,
              useThousandsSeparator: useThousandsSeparator,
              onDeletePayment: onDeletePayment,
            ),
            const SizedBox(height: 12),
          ],
          // Payment input
          PaymentInputCard(
            selectedMethod: selectedPaymentMethod,
            paymentAmount: paymentAmount,
            paymentMethods: paymentMethods,
            balance: balance,
            currencySymbol: currencySymbol,
            currencyDecimals: currencyDecimals,
            useThousandsSeparator: useThousandsSeparator,
            canCompleteSale: canCompleteSale,
            isProcessing: isProcessing,
            onMethodChanged: onPaymentMethodChanged,
            onAmountChanged: onPaymentAmountChanged,
            onAddPayment: onAddPayment,
            onCompleteSale: onCompleteSale,
          ),
          const SizedBox(height: 12),
          // Action buttons row
          _ActionButtonsRow(
            onSuspendSale: onSuspendSale,
            onGenerateBill: onGenerateBill,
          ),
        ],
      ),
    );
  }
}

class _TabletCheckoutBody extends StatelessWidget {
  final List<CartItem> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final String taxLabel;
  final List<PaymentRecord> payments;
  final String selectedPaymentMethod;
  final double paymentAmount;
  final List<String> paymentMethods;
  final double totalPayments;
  final double balance;
  final bool canCompleteSale;
  final bool isProcessing;
  final bool orderSummaryExpanded;
  final Customer? selectedCustomer;
  final ValueChanged<String> onPaymentMethodChanged;
  final ValueChanged<double> onPaymentAmountChanged;
  final VoidCallback onAddPayment;
  final void Function(int index) onDeletePayment;
  final VoidCallback onToggleSummary;
  final VoidCallback onCompleteSale;
  final ValueChanged<Customer?> onCustomerSelected;
  final VoidCallback onSuspendSale;
  final VoidCallback onGenerateBill;

  const _TabletCheckoutBody({
    super.key,
    required this.cartItems,
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.taxLabel,
    required this.payments,
    required this.selectedPaymentMethod,
    required this.paymentAmount,
    required this.paymentMethods,
    required this.totalPayments,
    required this.balance,
    required this.canCompleteSale,
    required this.isProcessing,
    required this.orderSummaryExpanded,
    required this.selectedCustomer,
    required this.onPaymentMethodChanged,
    required this.onPaymentAmountChanged,
    required this.onAddPayment,
    required this.onDeletePayment,
    required this.onToggleSummary,
    required this.onCompleteSale,
    required this.onCustomerSelected,
    required this.onSuspendSale,
    required this.onGenerateBill,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(20),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Left: Customer + Order summary
          Expanded(
            flex: 50,
            child: SingleChildScrollView(
              child: Column(
                children: [
                  CustomerSelectionWidget(
                    selectedCustomer: selectedCustomer,
                    onCustomerSelected: onCustomerSelected,
                  ),
                  const SizedBox(height: 16),
                  CheckoutOrderSummaryWidget(
                    cartItems: cartItems,
                    subtotal: subtotal,
                    taxAmount: taxAmount,
                    totalDiscount: totalDiscount,
                    grandTotal: grandTotal,
                    currencySymbol: currencySymbol,
                    currencyDecimals: currencyDecimals,
                    useThousandsSeparator: useThousandsSeparator,
                    taxLabel: taxLabel,
                    isExpanded: true,
                    onToggle: onToggleSummary,
                    forceExpanded: true,
                  ),
                  const SizedBox(height: 16),
                  _ActionButtonsRow(
                    onSuspendSale: onSuspendSale,
                    onGenerateBill: onGenerateBill,
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(width: 20),
          // Right: Payments
          Expanded(
            flex: 50,
            child: Column(
              children: [
                // Payments list (if any)
                if (payments.isNotEmpty) ...[
                  PaymentsListCard(
                    payments: payments,
                    totalPayments: totalPayments,
                    balance: balance,
                    currencySymbol: currencySymbol,
                    currencyDecimals: currencyDecimals,
                    useThousandsSeparator: useThousandsSeparator,
                    onDeletePayment: onDeletePayment,
                  ),
                  const SizedBox(height: 16),
                ],
                // Payment input
                PaymentInputCard(
                  selectedMethod: selectedPaymentMethod,
                  paymentAmount: paymentAmount,
                  paymentMethods: paymentMethods,
                  balance: balance,
                  currencySymbol: currencySymbol,
                  currencyDecimals: currencyDecimals,
                  useThousandsSeparator: useThousandsSeparator,
                  canCompleteSale: canCompleteSale,
                  isProcessing: isProcessing,
                  onMethodChanged: onPaymentMethodChanged,
                  onAmountChanged: onPaymentAmountChanged,
                  onAddPayment: onAddPayment,
                  onCompleteSale: onCompleteSale,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _BillButton extends StatelessWidget {
  final VoidCallback onGenerateBill;
  const _BillButton({required this.onGenerateBill});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      flex: 4,
      child: OutlinedButton.icon(
        onPressed: onGenerateBill,
        style: OutlinedButton.styleFrom(
          foregroundColor: AppTheme.primary,
          side: const BorderSide(color: AppTheme.primary, width: 1.5),
          padding: const EdgeInsets.symmetric(vertical: 14),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(10),
          ),
        ),
        icon: const Icon(Icons.print_outlined, size: 16),
        label: Text(
          'bill',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            fontWeight: FontWeight.w600,
          ),
        ),
      ),
    );
  }
}

class _SuspendSaleButton extends StatelessWidget {
  final VoidCallback onSuspendSale;
  const _SuspendSaleButton({required this.onSuspendSale});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      flex: 6,
      child: OutlinedButton.icon(
        onPressed: onSuspendSale,
        style: OutlinedButton.styleFrom(
          foregroundColor: AppTheme.warning,
          side: const BorderSide(color: AppTheme.warning, width: 1.5),
          padding: const EdgeInsets.symmetric(vertical: 14),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(10),
          ),
        ),
        icon: const Icon(Icons.pause_circle_outline_rounded, size: 18),
        label: Text(
          'Suspend Sale',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            fontWeight: FontWeight.w600,
          ),
        ),
      ),
    );
  }
}

class _ActionButtonsRow extends StatelessWidget {
  final VoidCallback onSuspendSale;
  final VoidCallback onGenerateBill;
  
  const _ActionButtonsRow({
    required this.onSuspendSale,
    required this.onGenerateBill,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        _BillButton(onGenerateBill: onGenerateBill),
        const SizedBox(width: 12),
        _SuspendSaleButton(onSuspendSale: onSuspendSale),
      ],
    );
  }
}
