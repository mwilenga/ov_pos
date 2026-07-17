import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:barcode_widget/barcode_widget.dart';
import '../../theme/app_theme.dart';
import '../../presentation/sales_register_screen/sales_register_screen.dart';
import '../checkout_screen/checkout_screen.dart';
import '../../routes/app_routes.dart';
import '../../core/app_export.dart';
import '../../data/repositories/config_repository.dart';
import '../../providers/auth_provider.dart';
import '../../core/utils/currency_formatter.dart';
import '../../services/checkout_printer_integration.dart';

class ReceiptScreen extends ConsumerStatefulWidget {
  const ReceiptScreen({super.key});

  @override
  ConsumerState<ReceiptScreen> createState() => _ReceiptScreenState();
}

class _ReceiptScreenState extends ConsumerState<ReceiptScreen>
    with SingleTickerProviderStateMixin {
  late AnimationController _animController;
  late Animation<double> _fadeIn;
  late Animation<Offset> _slideIn;
  bool _isPrinting = false;
  bool _printSuccess = false;
  
  String _companyName = 'POS REGISTER';
  String _address = '123 Commerce Street, Suite 100';
  String _phone = 'Tel: (555) 012-3456';
  String _email = '';
  String _website = '';
  String _companyLogo = '';
  String _currencySymbol = '\$';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = false;
  double _taxRate = 0.0;
  String _taxName = 'Tax';
  String _returnPolicy = 'Returns accepted within 30 days with receipt.';
  String _cashierName = 'Cashier #1';
  String _registerName = 'POS Terminal 01';

  @override
  void initState() {
    super.initState();
    _animController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 600),
    );
    _fadeIn = CurvedAnimation(parent: _animController, curve: Curves.easeOut);
    _slideIn = Tween<Offset>(begin: const Offset(0, 0.06), end: Offset.zero)
        .animate(
          CurvedAnimation(parent: _animController, curve: Curves.easeOutCubic),
        );
    _animController.forward();
    _loadConfig();
  }
  
  Future<void> _loadConfig() async {
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final authState = ref.read(authProvider);
      
      final company = await configRepo.getConfig('company_name');
      final addr = await configRepo.getConfig('company_address');
      final tel = await configRepo.getConfig('company_phone');
      final email = await configRepo.getConfig('company_email');
      final website = await configRepo.getConfig('company_website');
      final logo = await configRepo.getConfig('company_logo');
      final currency = await configRepo.getConfig('currency_symbol');
      final decimalsStr = await configRepo.getConfig('currency_decimals');
      final thousandsSepStr = await configRepo.getConfig('thousands_separator');
      final taxRateStr = await configRepo.getConfig('default_tax_1_rate');
      final taxNameStr = await configRepo.getConfig('default_tax_1_name');
      final policy = await configRepo.getConfig('return_policy');
      // Use device name as register name
      final deviceName = await configRepo.getConfig('device_name');
      final regName = deviceName ?? 'POS Terminal';
      
      // Construct full logo URL
      String logoUrl = '';
      if (logo != null && logo.isNotEmpty) {
        print('DEBUG Receipt: Logo filename from config: $logo');
        final backendUrl = await configRepo.getBackendUrl();
        print('DEBUG Receipt: Backend URL: $backendUrl');
        if (backendUrl != null && backendUrl.isNotEmpty) {
          // Remove /public/index.php from backend URL to get base application URL
          String baseUrl = backendUrl;
          if (baseUrl.contains('/public/index.php')) {
            baseUrl = baseUrl.replaceAll('/public/index.php', '');
          }
          // Remove trailing slash if present
          if (baseUrl.endsWith('/')) {
            baseUrl = baseUrl.substring(0, baseUrl.length - 1);
          }
          // Uploads folder is in public directory
          logoUrl = '$baseUrl/public/uploads/$logo';
          print('DEBUG Receipt: Constructed logo URL: $logoUrl');
        } else {
          print('DEBUG Receipt: Backend URL is null or empty, cannot construct logo URL');
        }
      } else {
        print('DEBUG Receipt: Logo config is null or empty');
      }
      
      // Get cashier name from auth state or saved config
      String cashierName = 'Cashier #1';
      if (authState.employee != null) {
        cashierName = authState.employee!.fullName;
        print('DEBUG Receipt: Employee found - ${authState.employee!.fullName}');
      } else {
        print('DEBUG Receipt: No employee in auth state');
        // Try to get from saved config as fallback
        final savedCashier = await configRepo.getConfig('employee_name');
        if (savedCashier != null && savedCashier.isNotEmpty) {
          cashierName = savedCashier;
          print('DEBUG Receipt: Using saved employee_name - $savedCashier');
        }
      }
      
      if (mounted) {
        setState(() {
          if (company != null) _companyName = company;
          if (addr != null) _address = addr;
          if (tel != null) _phone = tel;
          if (email != null) _email = email;
          if (website != null) _website = website;
          _companyLogo = logoUrl;
          if (currency != null) _currencySymbol = currency;
          _currencyDecimals = int.tryParse(decimalsStr ?? '2') ?? 2;
          _useThousandsSeparator = thousandsSepStr == '1';
          if (taxRateStr != null) _taxRate = double.tryParse(taxRateStr) ?? 0.0;
          if (taxNameStr != null) _taxName = taxNameStr;
          if (policy != null) _returnPolicy = policy;
          if (regName != null) _registerName = regName;
          _cashierName = cashierName;
        });
      }
    } catch (e) {
      // Use defaults on error
    }
  }

  @override
  void dispose() {
    _animController.dispose();
    super.dispose();
  }

  Map<String, dynamic> _getArgs(BuildContext context) {
    final args = ModalRoute.of(context)?.settings.arguments;
    if (args is Map<String, dynamic>) return args;
    return {
      'transactionId': 'TXN-0000000',
      'cartItems': <CartItem>[],
      'subtotal': 0.0,
      'taxAmount': 0.0,
      'totalDiscount': 0.0,
      'grandTotal': 0.0,
      'payments': <PaymentRecord>[],
      'dateTime': DateTime.now(),
    };
  }

  Future<void> _handlePrint() async {
    HapticFeedback.mediumImpact();
    setState(() => _isPrinting = true);
    
    try {
      // Get receipt data from arguments
      final args = ModalRoute.of(context)?.settings.arguments as Map<String, dynamic>?;
      if (args == null) {
        throw Exception('No receipt data available');
      }
      
      // Extract sale data
      final saleId = args['saleId'] as int? ?? 0;
      final cartItems = args['cartItems'] as List<CartItem>? ?? [];
      final subtotal = (args['subtotal'] as num?)?.toDouble() ?? 0.0;
      final taxAmount = (args['taxAmount'] as num?)?.toDouble() ?? 0.0;
      final grandTotal = (args['grandTotal'] as num?)?.toDouble() ?? 0.0;
      final payments = args['payments'] as List<PaymentRecord>? ?? [];
      final change = (args['change'] as num?)?.toDouble() ?? 0.0;
      
      // Get cashier name
      final authState = ref.read(authProvider);
      final cashierName = authState.employee?.fullName ?? _cashierName;
      
      // Print receipt using integration service
      await CheckoutPrinterIntegration.printReceiptAfterSale(
        saleId: saleId,
        storeName: _companyName,
        storeAddress: _address,
        storePhone: _phone,
        cartItems: cartItems,
        subtotal: subtotal,
        tax: taxAmount,
        total: grandTotal,
        cashierName: cashierName,
        payments: payments,
        change: change,
      );
      
      if (!mounted) return;
      setState(() {
        _isPrinting = false;
        _printSuccess = true;
      });
      
      // Reset success state after delay
      await Future.delayed(const Duration(milliseconds: 2200));
      if (!mounted) return;
      setState(() => _printSuccess = false);
    } catch (e) {
      if (!mounted) return;
      setState(() => _isPrinting = false);
      
      // Show error message
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Failed to print receipt: $e'),
          backgroundColor: AppTheme.error,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final args = _getArgs(context);
    final transactionId = args['transactionId'] as String? ?? 'POS-0';
    
    final cartItemsList = args['cartItems'] as List<dynamic>?;
    final cartItems = cartItemsList?.cast<CartItem>() ?? <CartItem>[];
    final subtotal = (args['subtotal'] as num?)?.toDouble() ?? 0.0;
    final taxAmount = (args['taxAmount'] as num?)?.toDouble() ?? 0.0;
    final totalDiscount = (args['totalDiscount'] as num?)?.toDouble() ?? 0.0;
    final grandTotal = (args['grandTotal'] as num?)?.toDouble() ?? 0.0;
    final paymentsList = args['payments'] as List<dynamic>?;
    final payments = paymentsList?.cast<PaymentRecord>() ?? <PaymentRecord>[];
    final dateTime = args['dateTime'] as DateTime? ?? DateTime.now();
    
    // Calculate total tendered and change
    final totalTendered = payments.fold(0.0, (sum, p) => sum + p.amount);
    final changeAmount = (totalTendered - grandTotal).clamp(0.0, double.infinity);

    final taxLabel = _taxRate > 0 ? '$_taxName (${_taxRate.toStringAsFixed(0)}%)' : _taxName;
    
    final dateStr =
        '${dateTime.month.toString().padLeft(2, '0')}/${dateTime.day.toString().padLeft(2, '0')}/${dateTime.year}';
    final timeStr =
        '${dateTime.hour.toString().padLeft(2, '0')}:${dateTime.minute.toString().padLeft(2, '0')}:${dateTime.second.toString().padLeft(2, '0')}';

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(
        backgroundColor: AppTheme.surface,
        elevation: 0,
        scrolledUnderElevation: 1,
        shadowColor: Colors.black.withAlpha(20),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded, color: AppTheme.onSurface),
          onPressed: () => Navigator.pop(context),
        ),
        title: Text(
          'Receipt',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        actions: [
          Padding(
            padding: const EdgeInsets.only(right: 8),
            child: TextButton.icon(
              onPressed: () => Navigator.pushNamedAndRemoveUntil(
                context,
                AppRoutes.salesRegisterScreen,
                (route) => false,
              ),
              icon: const Icon(Icons.add_shopping_cart_rounded, size: 16),
              label: Text(
                'New Sale',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 13,
                  fontWeight: FontWeight.w600,
                ),
              ),
              style: TextButton.styleFrom(foregroundColor: AppTheme.secondary),
            ),
          ),
        ],
      ),
      body: SafeArea(
        child: FadeTransition(
          opacity: _fadeIn,
          child: SlideTransition(
            position: _slideIn,
            child: Column(
              children: [
                // Receipt paper card
                Expanded(
                  child: SingleChildScrollView(
                    padding: const EdgeInsets.fromLTRB(16, 20, 16, 16),
                    child: _ReceiptPaper(
                      companyName: _companyName,
                      address: _address,
                      phone: _phone,
                      email: _email,
                      website: _website,
                      companyLogo: _companyLogo,
                      cashierName: _cashierName,
                      registerName: _registerName,
                      transactionId: transactionId,
                      cartItems: cartItems,
                      subtotal: subtotal,
                      taxLabel: taxLabel,
                      taxAmount: taxAmount,
                      totalDiscount: totalDiscount,
                      grandTotal: grandTotal,
                      payments: payments,
                      changeAmount: changeAmount,
                      dateStr: dateStr,
                      timeStr: timeStr,
                      returnPolicy: _returnPolicy,
                      currencySymbol: _currencySymbol,
                      currencyDecimals: _currencyDecimals,
                      useThousandsSeparator: _useThousandsSeparator,
                    ),
                  ),
                ),
                
                // Action buttons - Full width at bottom
                Container(
                  width: double.infinity,
                  constraints: const BoxConstraints(minWidth: double.infinity),
                  padding: const EdgeInsets.fromLTRB(16, 0, 16, 20),
                  child: _ReceiptActions(
                    isPrinting: _isPrinting,
                    printSuccess: _printSuccess,
                    onPrint: _handlePrint,
                    onNewSale: () => Navigator.pushNamedAndRemoveUntil(
                      context,
                      AppRoutes.salesRegisterScreen,
                      (route) => false,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// ─── Receipt Paper Widget ───────────────────────────────────────────────────

class _ReceiptPaper extends StatelessWidget {
  final String companyName;
  final String address;
  final String phone;
  final String email;
  final String website;
  final String companyLogo;
  final String cashierName;
  final String registerName;
  final String transactionId;
  final List<CartItem> cartItems;
  final double subtotal;
  final String taxLabel;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final List<PaymentRecord> payments;
  final double changeAmount;
  final String dateStr;
  final String timeStr;
  final String returnPolicy;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;

  const _ReceiptPaper({
    required this.companyName,
    required this.address,
    required this.phone,
    required this.email,
    required this.website,
    required this.companyLogo,
    required this.cashierName,
    required this.registerName,
    required this.transactionId,
    required this.cartItems,
    required this.subtotal,
    required this.taxLabel,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.payments,
    required this.changeAmount,
    required this.dateStr,
    required this.timeStr,
    required this.returnPolicy,
    required this.currencySymbol,
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      constraints: const BoxConstraints(maxWidth: 480),
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withAlpha(18),
            blurRadius: 20,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Column(
        children: [
          // Store header
          _ReceiptHeader(
            companyName: companyName,
            address: address,
            phone: phone,
            email: email,
            website: website,
            companyLogo: companyLogo,
          ),

          // Perforated divider
          _PerforatedDivider(),

          // Transaction meta
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 16, 20, 0),
            child: Column(
              children: [
                _MetaRow(
                  label: 'Transaction ID',
                  value: transactionId,
                  isMonospace: true,
                ),
                const SizedBox(height: 6),
                _MetaRow(label: 'Date', value: dateStr),
                const SizedBox(height: 6),
                _MetaRow(label: 'Time', value: timeStr),
                const SizedBox(height: 6),
                _MetaRow(label: 'Cashier', value: cashierName),
                const SizedBox(height: 6),
                _MetaRow(label: 'Register', value: registerName),
              ],
            ),
          ),

          // Perforated divider
          _PerforatedDivider(),

          // Items header
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 12, 20, 8),
            child: Row(
              children: [
                Expanded(
                  flex: 3,
                  child: Text(
                    'ITEM',
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 10,
                      fontWeight: FontWeight.w700,
                      color: AppTheme.muted,
                      letterSpacing: 1.2,
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                SizedBox(
                  width: 32,
                  child: Text(
                    'QTY',
                    textAlign: TextAlign.center,
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 10,
                      fontWeight: FontWeight.w700,
                      color: AppTheme.muted,
                      letterSpacing: 1.2,
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                SizedBox(
                  width: 100,
                  child: Text(
                    'PRICE',
                    textAlign: TextAlign.center,
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 10,
                      fontWeight: FontWeight.w700,
                      color: AppTheme.muted,
                      letterSpacing: 1.2,
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                SizedBox(
                  width: 90,
                  child: Text(
                    'TOTAL',
                    textAlign: TextAlign.right,
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 10,
                      fontWeight: FontWeight.w700,
                      color: AppTheme.muted,
                      letterSpacing: 1.2,
                    ),
                  ),
                ),
              ],
            ),
          ),

          // Thin divider
          const Padding(
            padding: EdgeInsets.symmetric(horizontal: 20),
            child: Divider(height: 1, color: AppTheme.outlineVariant),
          ),

          // Items list
          ...cartItems.map((item) => _ReceiptItemRow(
            item: item,
            currencySymbol: currencySymbol,
            decimals: currencyDecimals,
            useThousands: useThousandsSeparator,
          )),

          if (cartItems.isEmpty)
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 16),
              child: Text(
                'No items',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 13,
                  color: AppTheme.muted,
                ),
              ),
            ),

          // Perforated divider
          _PerforatedDivider(),

          // Totals section
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 12, 20, 16),
            child: Column(
              children: [
                _TotalsRow(label: 'Subtotal', value: subtotal, currencySymbol: currencySymbol, decimals: currencyDecimals, useThousands: useThousandsSeparator),
                if (totalDiscount > 0) ...[
                  const SizedBox(height: 6),
                  _TotalsRow(
                    label: 'Discount',
                    value: totalDiscount,
                    isNegative: true,
                    currencySymbol: currencySymbol,
                    decimals: currencyDecimals,
                    useThousands: useThousandsSeparator,
                  ),
                ],
                const SizedBox(height: 6),
                _TotalsRow(label: taxLabel, value: taxAmount, currencySymbol: currencySymbol, decimals: currencyDecimals, useThousands: useThousandsSeparator),
                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 10),
                  child: Divider(height: 1, color: AppTheme.outlineVariant),
                ),
                _TotalsRow(
                  label: 'TOTAL',
                  value: grandTotal,
                  isBold: true,
                  fontSize: 16,
                  currencySymbol: currencySymbol,
                  decimals: currencyDecimals,
                  useThousands: useThousandsSeparator,
                ),
                const SizedBox(height: 12),
                // Payment details
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: AppTheme.surfaceVariant.withAlpha(100),
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Column(
                    children: [
                      ...payments.asMap().entries.map((entry) {
                        final payment = entry.value;
                        return Padding(
                          padding: EdgeInsets.only(
                            bottom: entry.key < payments.length - 1 ? 6 : 0,
                          ),
                          child: _MetaRow(
                            label: payment.method,
                            value: formatCurrency(payment.amount, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals),
                            isMonospace: true,
                          ),
                        );
                      }),
                      if (changeAmount > 0) ...[
                        const SizedBox(height: 6),
                        _MetaRow(
                          label: 'Change Due:',
                          value: formatCurrency(changeAmount, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals),
                          isMonospace: true,
                          valueColor: AppTheme.success,
                          isBold: true,
                        ),
                      ],
                    ],
                  ),
                ),
              ],
            ),
          ),

          // Perforated divider
          _PerforatedDivider(),

          // Footer
          _ReceiptFooter(
            transactionId: transactionId,
            returnPolicy: returnPolicy,
          ),
        ],
      ),
    );
  }
}

// ─── Receipt Header ──────────────────────────────────────────────────────────

class _ReceiptHeader extends StatelessWidget {
  final String companyName;
  final String address;
  final String phone;
  final String email;
  final String website;
  final String companyLogo;
  
  const _ReceiptHeader({
    required this.companyName,
    required this.address,
    required this.phone,
    required this.email,
    required this.website,
    required this.companyLogo,
  });
  
  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.fromLTRB(20, 24, 20, 20),
      decoration: const BoxDecoration(
        color: AppTheme.primary,
        borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
      ),
      child: Column(
        children: [
          // Company logo or default icon
          if (companyLogo.isNotEmpty)
            ClipRRect(
              borderRadius: BorderRadius.circular(12),
              child: Image.network(
                companyLogo,
                width: 48,
                height: 48,
                fit: BoxFit.cover,
                loadingBuilder: (context, child, loadingProgress) {
                  if (loadingProgress == null) return child;
                  return Container(
                    width: 48,
                    height: 48,
                    decoration: BoxDecoration(
                      color: Colors.white.withAlpha(25),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Center(
                      child: CircularProgressIndicator(
                        color: Colors.white,
                        strokeWidth: 2,
                      ),
                    ),
                  );
                },
                errorBuilder: (context, error, stackTrace) {
                  print('DEBUG Receipt: Image.network error loading logo: $error');
                  print('DEBUG Receipt: Attempted URL: $companyLogo');
                  return Container(
                    width: 48,
                    height: 48,
                    decoration: BoxDecoration(
                      color: Colors.white.withAlpha(25),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(
                      Icons.storefront_rounded,
                      size: 26,
                      color: Colors.white,
                    ),
                  );
                },
              ),
            )
          else
            Container(
              width: 48,
              height: 48,
              decoration: BoxDecoration(
                color: Colors.white.withAlpha(25),
                borderRadius: BorderRadius.circular(12),
              ),
              child: const Icon(
                Icons.storefront_rounded,
                size: 26,
                color: Colors.white,
              ),
            ),
          const SizedBox(height: 10),
          Text(
            companyName.toUpperCase(),
            style: GoogleFonts.ibmPlexMono(
              fontSize: 16,
              fontWeight: FontWeight.w700,
              color: Colors.white,
              letterSpacing: 2.0,
            ),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 4),
          Text(
            address,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 11,
              color: Colors.white.withAlpha(180),
            ),
            textAlign: TextAlign.center,
          ),
          Text(
            phone,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 11,
              color: Colors.white.withAlpha(180),
            ),
            textAlign: TextAlign.center,
          ),
          if (email.isNotEmpty)
            Text(
              email,
              style: GoogleFonts.ibmPlexSans(
                fontSize: 11,
                color: Colors.white.withAlpha(180),
              ),
              textAlign: TextAlign.center,
            ),
          if (website.isNotEmpty)
            Text(
              website,
              style: GoogleFonts.ibmPlexSans(
                fontSize: 11,
                color: Colors.white.withAlpha(180),
              ),
              textAlign: TextAlign.center,
            ),
          const SizedBox(height: 8),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
            decoration: BoxDecoration(
              color: Colors.white.withAlpha(30),
              borderRadius: BorderRadius.circular(20),
            ),
            child: Text(
              'SALES RECEIPT',
              style: GoogleFonts.ibmPlexMono(
                fontSize: 10,
                fontWeight: FontWeight.w700,
                color: Colors.white,
                letterSpacing: 1.5,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// ─── Perforated Divider ───────────────────────────────────────────────────────

class _PerforatedDivider extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: CustomPaint(
        size: const Size(double.infinity, 16),
        painter: _PerforationPainter(),
      ),
    );
  }
}

class _PerforationPainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = AppTheme.outlineVariant
      ..style = PaintingStyle.fill;

    const dotRadius = 5.0;
    const spacing = 14.0;
    final count = (size.width / spacing).floor();
    final startX = (size.width - (count - 1) * spacing) / 2;

    for (int i = 0; i < count; i++) {
      canvas.drawCircle(
        Offset(startX + i * spacing, size.height / 2),
        dotRadius,
        paint,
      );
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

// ─── Receipt Item Row ─────────────────────────────────────────────────────────

class _ReceiptItemRow extends StatelessWidget {
  final CartItem item;
  final String currencySymbol;
  final int decimals;
  final bool useThousands;
  
  const _ReceiptItemRow({
    required this.item,
    this.currencySymbol = '\$',
    this.decimals = 2,
    this.useThousands = false,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 7),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(
            flex: 3,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  item.product.name,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    fontWeight: FontWeight.w500,
                    color: AppTheme.onSurface,
                  ),
                ),
                Text(
                  '${formatCurrency(item.product.price, currencySymbol, useThousands: useThousands, decimals: decimals)} each',
                  style: GoogleFonts.ibmPlexMono(
                    fontSize: 10,
                    color: AppTheme.muted,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(width: 8),
          SizedBox(
            width: 32,
            child: Text(
              'x${item.quantity}',
              textAlign: TextAlign.center,
              style: GoogleFonts.ibmPlexMono(
                fontSize: 12,
                fontWeight: FontWeight.w600,
                color: AppTheme.primary,
              ),
            ),
          ),
          const SizedBox(width: 8),
          SizedBox(
            width: 100,
            child: Text(
              formatCurrency(item.product.price, currencySymbol, useThousands: useThousands, decimals: decimals),
              textAlign: TextAlign.center,
              style: GoogleFonts.ibmPlexMono(
                fontSize: 12,
                color: AppTheme.muted,
                fontFeatures: const [FontFeature.tabularFigures()],
              ),
            ),
          ),
          const SizedBox(width: 8),
          SizedBox(
            width: 90,
            child: Text(
              formatCurrency(item.lineTotal, currencySymbol, useThousands: useThousands, decimals: decimals),
              textAlign: TextAlign.right,
              style: GoogleFonts.ibmPlexMono(
                fontSize: 13,
                fontWeight: FontWeight.w700,
                color: AppTheme.onSurface,
                fontFeatures: const [FontFeature.tabularFigures()],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// ─── Totals Row ───────────────────────────────────────────────────────────────

class _TotalsRow extends StatelessWidget {
  final String label;
  final double value;
  final bool isBold;
  final bool isNegative;
  final Color? valueColor;
  final double fontSize;
  final String currencySymbol;
  final int decimals;
  final bool useThousands;

  const _TotalsRow({
    required this.label,
    required this.value,
    this.isBold = false,
    this.isNegative = false,
    this.valueColor,
    this.fontSize = 13,
    this.currencySymbol = '\$',
    this.decimals = 2,
    this.useThousands = false,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: GoogleFonts.ibmPlexSans(
            fontSize: isBold ? fontSize : 13,
            fontWeight: isBold ? FontWeight.w700 : FontWeight.w400,
            color: isBold ? AppTheme.onSurface : AppTheme.muted,
          ),
        ),
        Text(
          '${isNegative ? '-' : ''}${formatCurrency(value, currencySymbol, useThousands: useThousands, decimals: decimals)}',
          style: GoogleFonts.ibmPlexMono(
            fontSize: isBold ? fontSize : 13,
            fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
            color:
                valueColor ?? (isBold ? AppTheme.primary : AppTheme.onSurface),
            fontFeatures: const [FontFeature.tabularFigures()],
          ),
        ),
      ],
    );
  }
}

// ─── Meta Row ─────────────────────────────────────────────────────────────────

class _MetaRow extends StatelessWidget {
  final String label;
  final String value;
  final bool isMonospace;
  final bool isBold;
  final Color? valueColor;

  const _MetaRow({
    required this.label,
    required this.value,
    this.isMonospace = false,
    this.isBold = false,
    this.valueColor,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: GoogleFonts.ibmPlexSans(fontSize: 12, color: AppTheme.muted),
        ),
        Flexible(
          child: Text(
            value,
            textAlign: TextAlign.right,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: isMonospace
                ? GoogleFonts.ibmPlexMono(
                    fontSize: 12,
                    fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
                    color: valueColor ?? AppTheme.onSurface,
                  )
                : GoogleFonts.ibmPlexSans(
                    fontSize: 12,
                    fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
                    color: valueColor ?? AppTheme.onSurface,
                  ),
          ),
        ),
      ],
    );
  }
}

// ─── Receipt Footer ───────────────────────────────────────────────────────────

class _ReceiptFooter extends StatelessWidget {
  final String transactionId;
  final String returnPolicy;
  
  const _ReceiptFooter({
    required this.transactionId,
    required this.returnPolicy,
  });
  
  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.fromLTRB(20, 16, 20, 24),
      decoration: const BoxDecoration(
        borderRadius: BorderRadius.vertical(bottom: Radius.circular(16)),
      ),
      child: Column(
        children: [
          // Barcode visual
          _BarcodeWidget(transactionId: transactionId),
          const SizedBox(height: 12),
          Text(
            'Thank you for your purchase!',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 13,
              fontWeight: FontWeight.w600,
              color: AppTheme.onSurface,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            'Vendbox - Powered by Truebits Technologies',
            style: GoogleFonts.ibmPlexSans(fontSize: 11, color: AppTheme.muted),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 8),
          Text(
            returnPolicy,
            style: GoogleFonts.ibmPlexSans(fontSize: 10, color: AppTheme.muted),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }
}

// ─── Barcode Widget ───────────────────────────────────────────────────────────

class _BarcodeWidget extends StatelessWidget {
  final String transactionId;
  
  const _BarcodeWidget({required this.transactionId});
  
  @override
  Widget build(BuildContext context) {
    return BarcodeWidget(
      barcode: Barcode.code128(),
      data: transactionId,
      width: 180,
      height: 40,
      drawText: false,
      color: AppTheme.onSurface,
      backgroundColor: Colors.transparent,
      errorBuilder: (context, error) => Container(
        width: 180,
        height: 40,
        alignment: Alignment.center,
        child: Text(
          'Invalid barcode data',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 10,
            color: AppTheme.muted,
          ),
        ),
      ),
    );
  }
}

// ─── Receipt Actions ──────────────────────────────────────────────────────────

class _ReceiptActions extends StatelessWidget {
  final bool isPrinting;
  final bool printSuccess;
  final VoidCallback onPrint;
  final VoidCallback onNewSale;

  const _ReceiptActions({
    required this.isPrinting,
    required this.printSuccess,
    required this.onPrint,
    required this.onNewSale,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        // Print button - Full width and larger
        SizedBox(
          width: double.infinity,
          child: AnimatedSwitcher(
            duration: const Duration(milliseconds: 300),
            child: printSuccess
                ? Container(
                    key: const ValueKey('success'),
                    width: double.infinity,
                    padding: const EdgeInsets.symmetric(vertical: 18),
                    decoration: BoxDecoration(
                      color: Colors.green.shade100,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: Colors.green.shade300),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(
                          Icons.check_circle_rounded,
                          size: 24,
                          color: Colors.green.shade700,
                        ),
                        const SizedBox(width: 12),
                        Text(
                          'Receipt Printed!',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 16,
                            fontWeight: FontWeight.w700,
                            color: Colors.green.shade700,
                          ),
                        ),
                      ],
                    ),
                  )
                : InkWell(
                    key: const ValueKey('print'),
                    onTap: isPrinting ? null : onPrint,
                    borderRadius: BorderRadius.circular(12),
                    child: Container(
                      width: double.infinity,
                      padding: const EdgeInsets.symmetric(vertical: 18),
                      decoration: BoxDecoration(
                        color: isPrinting ? Colors.green.shade400 : Colors.green,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          isPrinting
                              ? const SizedBox(
                                  width: 20,
                                  height: 20,
                                  child: CircularProgressIndicator(
                                    strokeWidth: 2,
                                    color: Colors.white,
                                  ),
                                )
                              : const Icon(Icons.print_rounded, size: 24, color: Colors.white),
                          const SizedBox(width: 12),
                          Text(
                            isPrinting ? 'Sending to Printer…' : 'Print Receipt',
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 16,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
          ),
        ),
        const SizedBox(height: 12),

        // New sale button - Full width and larger
        InkWell(
          onTap: onNewSale,
          borderRadius: BorderRadius.circular(12),
          child: Container(
            width: double.infinity,
            padding: const EdgeInsets.symmetric(vertical: 18),
            decoration: BoxDecoration(
              color: Colors.transparent,
              border: Border.all(color: AppTheme.secondary, width: 2),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(Icons.add_shopping_cart_rounded, size: 24, color: AppTheme.secondary),
                const SizedBox(width: 12),
                Text(
                  'Start New Sale',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 16,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.secondary,
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }
}
