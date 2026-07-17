import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../core/app_export.dart';
import '../../data/repositories/sales_repository_provider.dart';
import '../../data/repositories/config_repository.dart';
import '../sales_register_screen/sales_register_screen.dart';

// Payment record model (shared with checkout_screen)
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

class SuspendedSalesScreen extends ConsumerStatefulWidget {
  const SuspendedSalesScreen({super.key});

  @override
  ConsumerState<SuspendedSalesScreen> createState() => _SuspendedSalesScreenState();
}

class _SuspendedSalesScreenState extends ConsumerState<SuspendedSalesScreen> {
  List<Map<String, dynamic>> _suspendedSales = [];
  bool _isLoading = true;
  String _searchQuery = '';
  String _currencySymbol = '₱';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = false;

  @override
  void initState() {
    super.initState();
    _loadConfig();
    _loadSuspendedSales();
  }

  Future<void> _loadConfig() async {
    final configRepo = ref.read(configRepositoryProvider);
    final currencySymbolStr = await configRepo.getConfig('currency_symbol');
    final currencyDecimalsStr = await configRepo.getConfig('currency_decimals');
    final thousandsSeparatorStr = await configRepo.getConfig('thousands_separator');

    setState(() {
      _currencySymbol = currencySymbolStr ?? '₱';
      _currencyDecimals = int.tryParse(currencyDecimalsStr ?? '') ?? 2;
      _useThousandsSeparator = thousandsSeparatorStr == '1';
    });
  }

  Future<void> _loadSuspendedSales() async {
    setState(() => _isLoading = true);
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final personIdStr = await configRepo.getConfig('person_id');
      if (personIdStr == null) return;
      
      final employeeId = int.parse(personIdStr);
      final salesRepo = ref.read(salesRepositoryProvider);
      final suspendedSales = await salesRepo.getSuspendedSales(employeeId);
      
      setState(() {
        _suspendedSales = suspendedSales;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to load suspended sales: $e')),
        );
      }
    }
  }

  Future<void> _unsuspendSale(Map<String, dynamic> suspendedSale) async {
    try {
      final salesRepo = ref.read(salesRepositoryProvider);
      final saleId = suspendedSale['saleId'] as int;
      
      // Get suspended sale details
      final details = await salesRepo.getReceiptDetails(saleId);
      if (details == null) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Suspended sale not found')),
          );
        }
        return;
      }

      // Convert sale details to cart items
      final List<CartItem> cartItems = [];
      final items = details['items'] as List<dynamic>;
      
      for (final item in items) {
        // Create a temporary product for cart item
        // Store the original itemId in the semanticLabel field for later use
        final originalItemId = item['originalItemId'] as int? ?? 0;
        final product = Product(
          id: originalItemId.toString(), // Use actual item ID
          name: item['name'] as String,
          category: 'Suspended',
          price: (item['price'] as num).toDouble(),
          stockQty: 999, // Large number since it's already sold
          imageUrl: '',
          semanticLabel: item['name'] as String,
          sku: '',
          stockType: 0,
        );
        
        cartItems.add(CartItem(
          product: product,
          quantity: (item['quantity'] as num).toInt(),
          discountPercent: (item['discount'] as num?)?.toDouble() ?? 0.0,
        ));
      }

      // Restore payments from suspended sale
      debugPrint('DEBUG: SuspendedSalesScreen - Restoring payments...');
      debugPrint('DEBUG: SuspendedSalesScreen - details keys: ${details.keys.toList()}');
      debugPrint('DEBUG: SuspendedSalesScreen - payments data: ${details['payments']}');
      
      final List<PaymentRecord> restoredPayments = [];
      final paymentsData = details['payments'] as List<dynamic>? ?? [];
      debugPrint('DEBUG: SuspendedSalesScreen - paymentsData length: ${paymentsData.length}');
      
      for (final payment in paymentsData) {
        debugPrint('DEBUG: SuspendedSalesScreen - Processing payment: $payment');
        restoredPayments.add(PaymentRecord(
          method: payment['method'] as String,
          amount: (payment['amount'] as num).toDouble(),
          timestamp: payment['timestamp'] as DateTime,
        ));
      }
      
      debugPrint('DEBUG: SuspendedSalesScreen - restoredPayments length: ${restoredPayments.length}');

      // Navigate to checkout with restored cart and payments
      if (mounted) {
        final arguments = {
          'cartItems': cartItems,
          'subtotal': (details['subtotal'] as num?)?.toDouble() ?? 0.0,
          'taxAmount': (details['tax'] as num?)?.toDouble() ?? 0.0,
          'totalDiscount': (details['totalDiscount'] as num?)?.toDouble() ?? 0.0,
          'grandTotal': (details['amount'] as num?)?.toDouble() ?? 0.0,
          'payments': restoredPayments, // Add restored payments
          'resumedSaleId': saleId, // Flag to indicate this is a resumed sale
        };
        
        debugPrint('DEBUG: SuspendedSalesScreen - arguments keys: ${arguments.keys.toList()}');
        debugPrint('DEBUG: SuspendedSalesScreen - arguments[payments]: ${arguments['payments']}');
        
        Navigator.pushNamed(
          context,
          AppRoutes.checkoutScreen,
          arguments: arguments,
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to resume sale: $e')),
        );
      }
    }
  }

  String formatCurrency(double amount, String symbol, {bool useThousands = false, int decimals = 2}) {
    final buffer = StringBuffer();
    buffer.write(symbol);
    
    // Format number with thousands separator if needed
    String numberStr = amount.toStringAsFixed(decimals);
    if (useThousands) {
      final parts = numberStr.split('.');
      String integerPart = parts[0];
      String decimalPart = parts.length > 1 ? '.${parts[1]}' : '';
      
      // Add thousands separator
      String formatted = '';
      int count = 0;
      for (int i = integerPart.length - 1; i >= 0; i--) {
        formatted = integerPart[i] + formatted;
        count++;
        if (count == 3 && i != 0) {
          formatted = ',' + formatted;
          count = 0;
        }
      }
      numberStr = formatted + decimalPart;
    }
    
    buffer.write(numberStr);
    return buffer.toString();
  }

  List<Map<String, dynamic>> get _filteredSales {
    if (_searchQuery.isEmpty) return _suspendedSales;
    
    return _suspendedSales.where((sale) {
      final id = sale['id'] as String;
      final customer = sale['customer'] as String;
      return id.toLowerCase().contains(_searchQuery.toLowerCase()) ||
             customer.toLowerCase().contains(_searchQuery.toLowerCase());
    }).toList();
  }

  @override
  Widget build(BuildContext context) {
    final filteredSales = _filteredSales;

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(
        backgroundColor: AppTheme.surface,
        elevation: 0,
        title: Text(
          'Suspended Sales',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: AppTheme.onSurface),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: Column(
        children: [
          // Search bar
          Container(
            margin: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: AppTheme.surface,
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: AppTheme.outlineVariant, width: 1),
            ),
            child: TextField(
              onChanged: _onSearch,
              decoration: InputDecoration(
                hintText: 'Search suspended sales...',
                hintStyle: GoogleFonts.ibmPlexSans(
                  fontSize: 14,
                  color: AppTheme.muted,
                ),
                prefixIcon: const Icon(
                  Icons.search_rounded,
                  size: 20,
                  color: AppTheme.muted,
                ),
                suffixIcon: _searchQuery.isNotEmpty
                    ? IconButton(
                        icon: const Icon(
                          Icons.close_rounded,
                          size: 18,
                          color: AppTheme.muted,
                        ),
                        onPressed: () {
                          _searchController.clear();
                          _onSearch('');
                        },
                      )
                    : null,
                border: InputBorder.none,
                enabledBorder: InputBorder.none,
                focusedBorder: InputBorder.none,
                contentPadding: const EdgeInsets.symmetric(vertical: 10),
              ),
            ),
          ),
          
          // Sales list
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator())
                : filteredSales.isEmpty
                    ? _buildEmptyState()
                    : ListView.builder(
                        padding: const EdgeInsets.symmetric(horizontal: 16),
                        itemCount: filteredSales.length,
                        itemBuilder: (context, index) {
                          return _buildSuspendedSaleCard(filteredSales[index]);
                        },
                      ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 64,
            height: 64,
            decoration: BoxDecoration(
              color: AppTheme.surfaceVariant,
              borderRadius: BorderRadius.circular(32),
            ),
            child: const Icon(
              Icons.pause_circle_outline_rounded,
              size: 32,
              color: AppTheme.muted,
            ),
          ),
          const SizedBox(height: 16),
          Text(
            'No suspended sales',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 18,
              fontWeight: FontWeight.w600,
              color: AppTheme.onSurface,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Suspended sales will appear here',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 14,
              color: AppTheme.muted,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSuspendedSaleCard(Map<String, dynamic> suspendedSale) {
    final id = suspendedSale['id'] as String;
    final customer = suspendedSale['customer'] as String? ?? 'Walk-in';
    final amount = (suspendedSale['amount'] as num?)?.toDouble() ?? 0.0;
    final time = suspendedSale['time'] as DateTime;
    final itemsCount = suspendedSale['itemsCount'] as int? ?? 0;

    final hour = time.hour > 12 ? time.hour - 12 : (time.hour == 0 ? 12 : time.hour);
    final minute = time.minute.toString().padLeft(2, '0');
    final period = time.hour >= 12 ? 'PM' : 'AM';
    final timeStr = '$hour:$minute $period';
    
    final dateStr = '${time.month.toString().padLeft(2, '0')}/${time.day.toString().padLeft(2, '0')}/${time.year}';

    final amountStr = formatCurrency(
      amount,
      _currencySymbol,
      useThousands: _useThousandsSeparator,
      decimals: _currencyDecimals,
    );

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppTheme.outlineVariant, width: 1),
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => _unsuspendSale(suspendedSale),
          borderRadius: BorderRadius.circular(12),
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 11),
            child: Row(
              children: [
                Container(
                  width: 40,
                  height: 40,
                  decoration: BoxDecoration(
                    color: AppTheme.warning.withAlpha(26),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Icon(
                    Icons.pause_circle_outline_rounded,
                    size: 20,
                    color: AppTheme.warning,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Text(
                              id,
                              style: GoogleFonts.ibmPlexMono(
                                fontSize: 14,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.onSurface,
                              ),
                            ),
                          ),
                          Text(
                            amountStr,
                            style: GoogleFonts.ibmPlexMono(
                              fontSize: 15,
                              fontWeight: FontWeight.w700,
                              color: AppTheme.warning,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 4),
                      Row(
                        children: [
                          Icon(
                            Icons.person_outline_rounded,
                            size: 12,
                            color: AppTheme.muted,
                          ),
                          const SizedBox(width: 4),
                          Text(
                            customer,
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 12,
                              color: AppTheme.muted,
                            ),
                          ),
                          const SizedBox(width: 12),
                          Icon(
                            Icons.access_time_rounded,
                            size: 12,
                            color: AppTheme.muted,
                          ),
                          const SizedBox(width: 4),
                          Text(
                            '$dateStr $timeStr',
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 12,
                              color: AppTheme.muted,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 2),
                      Row(
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                            decoration: BoxDecoration(
                              color: AppTheme.primary.withAlpha(26),
                              borderRadius: BorderRadius.circular(4),
                            ),
                            child: Text(
                              '$itemsCount items',
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 10,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.primary,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                const SizedBox(width: 8),
                Icon(
                  Icons.play_arrow_rounded,
                  color: AppTheme.primary,
                  size: 20,
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  final TextEditingController _searchController = TextEditingController();

  void _onSearch(String query) {
    setState(() {
      _searchQuery = query;
    });
  }
}
