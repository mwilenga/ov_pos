import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../theme/app_theme.dart';
import '../../data/repositories/sales_repository_provider.dart';
import '../../data/repositories/config_repository.dart';
import '../../providers/auth_provider.dart';
import '../../providers/stock_location_provider.dart';
import '../../core/utils/currency_formatter.dart';
import '../../routes/app_routes.dart';
import '../checkout_screen/checkout_screen.dart';
import '../sales_register_screen/sales_register_screen.dart';

class ReceiptsScreen extends ConsumerStatefulWidget {
  const ReceiptsScreen({super.key});

  @override
  ConsumerState<ReceiptsScreen> createState() => _ReceiptsScreenState();
}

class _ReceiptsScreenState extends ConsumerState<ReceiptsScreen> {
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  List<Map<String, dynamic>> _allReceipts = [];
  List<Map<String, dynamic>> _filteredReceipts = [];
  bool _isLoading = true;
  String _currencySymbol = '\$';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = false;

  @override
  void initState() {
    super.initState();
    _loadReceipts();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadReceipts() async {
    setState(() => _isLoading = true);

    try {
      final configRepo = ref.read(configRepositoryProvider);
      final salesRepo = ref.read(salesRepositoryProvider);
      
      // Load currency settings
      final symbol = await configRepo.getConfig('currency_symbol');
      final decimalsStr = await configRepo.getConfig('currency_decimals');
      final thousandsSepStr = await configRepo.getConfig('thousands_separator');
      
      // Get employee ID
      final authState = ref.read(authProvider);
      int? employeeId = authState.employee?.personId;
      
      if (employeeId == null) {
        final personIdStr = await configRepo.getConfig('person_id');
        if (personIdStr != null) {
          employeeId = int.tryParse(personIdStr);
        }
      }
      
      if (employeeId == null) {
        setState(() => _isLoading = false);
        return;
      }
      
      // Get location ID
      final locationId = ref.read(selectedLocationProvider) ?? 1;
      
      // Fetch all receipts
      final receipts = await salesRepo.getAllReceipts(employeeId, locationId);
      
      setState(() {
        _currencySymbol = symbol ?? '\$';
        _currencyDecimals = int.tryParse(decimalsStr ?? '2') ?? 2;
        _useThousandsSeparator = thousandsSepStr == '1';
        _allReceipts = receipts;
        _filteredReceipts = receipts;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
    }
  }

  void _onSearch(String query) {
    setState(() {
      _searchQuery = query;
      if (query.isEmpty) {
        _filteredReceipts = _allReceipts;
      } else {
        _filteredReceipts = _allReceipts.where((receipt) {
          final id = receipt['id'].toString().toLowerCase();
          final searchLower = query.toLowerCase();
          return id.contains(searchLower);
        }).toList();
      }
    });
  }

  Future<void> _navigateToReceipt(Map<String, dynamic> receipt) async {
    final salesRepo = ref.read(salesRepositoryProvider);
    final saleId = receipt['saleId'] as int;
    
    // Fetch complete receipt details
    final details = await salesRepo.getReceiptDetails(saleId);
    
    if (details == null) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Receipt not found')),
        );
      }
      return;
    }
    
    // Convert items to CartItem objects
    final items = (details['items'] as List<dynamic>).map((item) {
      return CartItem(
        product: Product(
          id: '0',
          name: item['name'] as String,
          category: '',
          price: (item['price'] as num).toDouble(),
          stockQty: (item['quantity'] as num).toInt(),
          imageUrl: '',
          semanticLabel: item['name'] as String,
          sku: '',
          stockType: 0,
        ),
        quantity: (item['quantity'] as num).toInt(),
        discountPercent: (item['discount'] as num?)?.toDouble(),
      );
    }).toList();
    
    // Convert payments to PaymentRecord objects
    final payments = (details['payments'] as List<dynamic>).map((payment) {
      return PaymentRecord(
        method: payment['method'] as String,
        amount: (payment['amount'] as num).toDouble(),
        timestamp: payment['timestamp'] as DateTime,
      );
    }).toList();
    
    // Navigate to receipt preview screen with complete data
    if (mounted) {
      Navigator.pushNamed(
        context,
        AppRoutes.receiptScreen,
        arguments: {
          'transactionId': details['id'],
          'cartItems': items,
          'subtotal': details['subtotal'] ?? 0.0,
          'taxAmount': details['tax'] ?? 0.0,
          'totalDiscount': 0.0,
          'grandTotal': details['amount'],
          'payments': payments,
          'dateTime': details['time'],
        },
      );
    }
  }

  @override
  Widget build(BuildContext context) {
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
          'Receipts',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
      ),
      body: Column(
        children: [
          _buildSearchBar(),
          if (_isLoading)
            const Expanded(
              child: Center(
                child: CircularProgressIndicator(color: AppTheme.primary),
              ),
            )
          else if (_filteredReceipts.isEmpty)
            Expanded(
              child: Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(
                      Icons.receipt_long_rounded,
                      size: 64,
                      color: AppTheme.muted.withAlpha(100),
                    ),
                    const SizedBox(height: 16),
                    Text(
                      _searchQuery.isEmpty ? 'No receipts found' : 'No matching receipts',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 16,
                        color: AppTheme.muted,
                      ),
                    ),
                  ],
                ),
              ),
            )
          else
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.all(16),
                itemCount: _filteredReceipts.length,
                itemBuilder: (context, index) {
                  final receipt = _filteredReceipts[index];
                  return _buildReceiptCard(receipt);
                },
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildSearchBar() {
    return Container(
      color: AppTheme.surface,
      padding: const EdgeInsets.fromLTRB(12, 12, 12, 12),
      child: Container(
        height: 42,
        decoration: BoxDecoration(
          color: AppTheme.surfaceVariant,
          borderRadius: BorderRadius.circular(10),
          border: Border.all(color: AppTheme.outlineVariant, width: 1),
        ),
        child: TextField(
          controller: _searchController,
          onChanged: _onSearch,
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            color: AppTheme.onSurface,
          ),
          decoration: InputDecoration(
            hintText: 'Search by receipt number...',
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
    );
  }

  Widget _buildReceiptCard(Map<String, dynamic> receipt) {
    final id = receipt['id'] as String;
    final customer = receipt['customer'] as String? ?? 'Walk-in';
    final amount = receipt['amount'] as double;
    final time = receipt['time'] as DateTime;
    final method = receipt['method'] as String? ?? 'Cash';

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
          onTap: () => _navigateToReceipt(receipt),
          borderRadius: BorderRadius.circular(12),
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 11),
            child: Row(
              children: [
                Container(
                  width: 40,
                  height: 40,
                  decoration: BoxDecoration(
                    color: AppTheme.primary.withAlpha(26),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Icon(
                    Icons.receipt_rounded,
                    size: 20,
                    color: AppTheme.primary,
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
                              color: AppTheme.primary,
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
                              color: AppTheme.success.withAlpha(26),
                              borderRadius: BorderRadius.circular(4),
                            ),
                            child: Text(
                              method,
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 10,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.success,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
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
