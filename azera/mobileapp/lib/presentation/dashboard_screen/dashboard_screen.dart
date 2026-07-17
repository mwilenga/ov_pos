import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../theme/app_theme.dart';
import '../../routes/app_routes.dart';
import '../../data/repositories/config_repository.dart';
import '../../data/repositories/sales_repository_provider.dart';
import '../../providers/sync_provider.dart';
import '../../providers/stock_location_provider.dart';
import '../../providers/permission_provider.dart';
import '../../core/utils/currency_formatter.dart';
import '../checkout_screen/checkout_screen.dart';
import '../sales_register_screen/sales_register_screen.dart';
import '../common/widgets/user_profile_widget.dart';
import '../../common/widgets/permission_guard_widget.dart';
import 'widgets/location_selection_dialog.dart';

class DashboardScreen extends ConsumerStatefulWidget {
  const DashboardScreen({super.key});

  @override
  ConsumerState<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends ConsumerState<DashboardScreen> {
  bool _hasTriggeredSync = false;
  String _employeeName = 'Employee';
  String _companyName = 'VendBox';
  DateTime? _loginTime;
  String _currencySymbol = '₱';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = true;
  
  // Dynamic stats
  double _salesToday = 0.0;
  int _transactionsToday = 0;
  List<Map<String, dynamic>> _recentTransactions = [];
  
  
  String get _greeting {
    final hour = DateTime.now().hour;
    if (hour < 12) return 'Good morning';
    if (hour < 17) return 'Good afternoon';
    return 'Good evening';
  }

  String get _shiftStartTime {
    if (_loginTime == null) return 'Today';
    final hour = _loginTime!.hour;
    final minute = _loginTime!.minute;
    final period = hour >= 12 ? 'PM' : 'AM';
    final displayHour = hour > 12 ? hour - 12 : (hour == 0 ? 12 : hour);
    return '${displayHour.toString().padLeft(2, '0')}:${minute.toString().padLeft(2, '0')} $period';
  }

  String get _formattedDate {
    final now = DateTime.now();
    final months = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
    ];
    final weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    return '${weekdays[now.weekday - 1]}, ${months[now.month - 1]} ${now.day}, ${now.year}';
  }

  @override
  void initState() {
    super.initState();
    _loadEmployeeData();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _triggerInitialSync();
    });
  }

  Future<void> _loadEmployeeData() async {
    final configRepo = ref.read(configRepositoryProvider);
    final name = await configRepo.getConfig('employee_name');
    final company = await configRepo.getConfig('company_name');
    final loginTimeStr = await configRepo.getConfig('login_time');
    final currencySymbol = await configRepo.getConfig('currency_symbol');
    final currencyDecimals = await configRepo.getConfig('currency_decimals');
    final thousandsSeparator = await configRepo.getConfig('thousands_separator');
    
    setState(() {
      _employeeName = name ?? 'Employee';
      _companyName = company ?? 'VendBox';
      _currencySymbol = currencySymbol ?? '₱';
      _currencyDecimals = int.tryParse(currencyDecimals ?? '2') ?? 2;
      _useThousandsSeparator = thousandsSeparator == '1';
      if (loginTimeStr != null) {
        _loginTime = DateTime.tryParse(loginTimeStr);
      }
    });
    
    // Load sales data
    await _loadSalesData();
  }
  
  Future<void> _loadSalesData({int? employeeId}) async {
    try {
      // Ensure employee ID is available
      if (employeeId == null) {
        final configRepo = ref.read(configRepositoryProvider);
        final personIdStr = await configRepo.getConfig('person_id');
        if (personIdStr == null) return;
      }
      
      final empId = employeeId ?? int.parse((await ref.read(configRepositoryProvider).getConfig('person_id'))!);
      
      // Get location ID
      final locationId = ref.read(selectedLocationProvider) ?? 1;
      
      // Fetch sales data
      final salesRepo = ref.read(salesRepositoryProvider);
      final salesToday = await salesRepo.getTodaySalesTotal(empId, locationId);
      final transactionsToday = await salesRepo.getTodayTransactionCount(empId, locationId);
      final recentTransactions = await salesRepo.getRecentTransactions(empId, locationId, limit: 5);
      
      setState(() {
        _salesToday = salesToday;
        _transactionsToday = transactionsToday;
        _recentTransactions = recentTransactions;
      });
    } catch (e) {
      // Handle error silently
    }
  }

  Future<void> _triggerInitialSync() async {
    if (!_hasTriggeredSync) {
      _hasTriggeredSync = true;
      await ref.read(syncProvider.notifier).autoSync();
    }
  }

  @override
  Widget build(BuildContext context) {
    final syncState = ref.watch(syncProvider);
    
    // Listen for location changes
    ref.listen(selectedLocationProvider, (previous, next) {
      if (previous != next) {
        _loadSalesData();
      }
    });

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: SafeArea(
        child: Column(
          children: [
            _buildTopBar(context),
            if (syncState.isSyncing)
              Container(
                color: AppTheme.primary.withAlpha(26),
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                child: Row(
                  children: [
                    const SizedBox(
                      width: 16,
                      height: 16,
                      child: CircularProgressIndicator(strokeWidth: 2, color: AppTheme.primary),
                    ),
                    const SizedBox(width: 12),
                    Text(
                      'Syncing items from VendBox...',
                      style: TextStyle(fontSize: 12, color: AppTheme.primary),
                    ),
                  ],
                ),
              ),
            Expanded(
              child: SingleChildScrollView(
                padding: const EdgeInsets.fromLTRB(16, 0, 16, 24),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const SizedBox(height: 16),
                    _buildGreetingCard(),
                    const SizedBox(height: 20),
                    _buildStatsGrid(),
                    const SizedBox(height: 20),
                    _buildQuickActions(context),
                    const SizedBox(height: 20),
                    _buildRecentTransactions(),
                    const SizedBox(height: 8),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTopBar(BuildContext context) {
    return Container(
      color: AppTheme.surface,
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      child: Row(
        children: [
          Container(
            width: 32,
            height: 32,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(8.0),
            ),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(8.0),
              child: Image.asset(
                'assets/images/vendbox_logo.png',
                width: 32,
                height: 32,
                fit: BoxFit.cover,
              ),
            ),
          ),
          const SizedBox(width: 10),
          Text(
            'Vendbox',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 16,
              fontWeight: FontWeight.w700,
              color: AppTheme.onSurface,
            ),
          ),
          const Spacer(),
          Consumer(
            builder: (context, ref, child) {
              final allowedLocationsAsync = ref.watch(allowedLocationsProvider);
              final currentLocationNameAsync = ref.watch(currentLocationNameProvider);
              
              return allowedLocationsAsync.when(
                data: (locations) {
                  final hasMultipleLocations = locations.length > 1;
                  
                  return InkWell(
                    onTap: hasMultipleLocations ? () async {
                      final changed = await showDialog<bool>(
                        context: context,
                        builder: (context) => const LocationSelectionDialog(),
                      );
                      
                      if (changed == true) {
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(
                            content: Text(
                              'Location switched successfully',
                              style: GoogleFonts.ibmPlexSans(),
                            ),
                            duration: const Duration(seconds: 2),
                          ),
                        );
                      }
                    } : null,
                    borderRadius: BorderRadius.circular(20),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                      decoration: BoxDecoration(
                        color: AppTheme.successContainer,
                        borderRadius: BorderRadius.circular(20.0),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Container(
                            width: 7,
                            height: 7,
                            decoration: const BoxDecoration(
                              color: AppTheme.success,
                              shape: BoxShape.circle,
                            ),
                          ),
                          const SizedBox(width: 5),
                          currentLocationNameAsync.when(
                            data: (locationName) => Text(
                              locationName,
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 11,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.success,
                              ),
                            ),
                            loading: () => Text(
                              'Loading...',
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 11,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.success,
                              ),
                            ),
                            error: (_, __) => Text(
                              'Shift Active',
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 11,
                                fontWeight: FontWeight.w600,
                                color: AppTheme.success,
                              ),
                            ),
                          ),
                          if (hasMultipleLocations) ...[
                            const SizedBox(width: 4),
                            Icon(
                              Icons.arrow_drop_down_rounded,
                              size: 16,
                              color: AppTheme.success,
                            ),
                          ],
                        ],
                      ),
                    ),
                  );
                },
                loading: () => Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                  decoration: BoxDecoration(
                    color: AppTheme.successContainer,
                    borderRadius: BorderRadius.circular(20.0),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Container(
                        width: 7,
                        height: 7,
                        decoration: const BoxDecoration(
                          color: AppTheme.success,
                          shape: BoxShape.circle,
                        ),
                      ),
                      const SizedBox(width: 5),
                      Text(
                        'Shift Active',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: AppTheme.success,
                        ),
                      ),
                    ],
                  ),
                ),
                error: (_, __) => Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                  decoration: BoxDecoration(
                    color: AppTheme.successContainer,
                    borderRadius: BorderRadius.circular(20.0),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Container(
                        width: 7,
                        height: 7,
                        decoration: const BoxDecoration(
                          color: AppTheme.success,
                          shape: BoxShape.circle,
                        ),
                      ),
                      const SizedBox(width: 5),
                      Text(
                        'Shift Active',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: AppTheme.success,
                        ),
                      ),
                    ],
                  ),
                ),
              );
            },
          ),
          const SizedBox(width: 8),
          PopupMenuButton<String>(
            onSelected: (value) {
              if (value == 'logout') {
                Navigator.pushNamedAndRemoveUntil(
                  context,
                  AppRoutes.loginScreen,
                  (route) => false,
                );
              }
            },
            itemBuilder: (context) => [
              PopupMenuItem(
                value: 'logout',
                child: Row(
                  children: [
                    const Icon(
                      Icons.logout_rounded,
                      size: 16,
                      color: AppTheme.error,
                    ),
                    const SizedBox(width: 8),
                    Text(
                      'End Shift & Logout',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 13,
                        color: AppTheme.error,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
              ),
            ],
            child: UserProfileWidget(
              radius: 16,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildGreetingCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF1A237E), Color(0xFF283593), Color(0xFF3949AB)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(16.0),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  _greeting,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    color: Colors.white.withAlpha(180),
                    fontWeight: FontWeight.w400,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  _employeeName.split(' ').first,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 22,
                    fontWeight: FontWeight.w700,
                    color: Colors.white,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  _companyName,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 12,
                    color: Colors.white.withAlpha(160),
                  ),
                ),
                const SizedBox(height: 14),
                Row(
                  children: [
                    _InfoChip(
                      icon: Icons.calendar_today_rounded,
                      label: _formattedDate,
                    ),
                    const SizedBox(width: 8),
                    _InfoChip(
                      icon: Icons.access_time_rounded,
                      label: 'Since $_shiftStartTime',
                    ),
                  ],
                ),
              ],
            ),
          ),
          Container(
            width: 52,
            height: 52,
            decoration: BoxDecoration(
              color: Colors.white.withAlpha(25),
              borderRadius: BorderRadius.circular(14.0),
            ),
            child: const Icon(
              Icons.storefront_rounded,
              color: Colors.white,
              size: 28,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatsGrid() {
    final avgBasket = _transactionsToday > 0 ? _salesToday / _transactionsToday : 0.0;
    
    final stats = [
      _QuickStat(
        label: 'Sales Today',
        value: formatCurrency(
          _salesToday,
          _currencySymbol,
          useThousands: _useThousandsSeparator,
          decimals: _currencyDecimals,
        ),
        icon: Icons.trending_up_rounded,
        color: const Color(0xFF1A237E),
      ),
      _QuickStat(
        label: 'Transactions',
        value: _transactionsToday.toString(),
        icon: Icons.receipt_long_rounded,
        color: const Color(0xFF00897B),
      ),
      _QuickStat(
        label: 'Avg. Basket',
        value: formatCurrency(
          avgBasket,
          _currencySymbol,
          useThousands: _useThousandsSeparator,
          decimals: _currencyDecimals,
        ),
        icon: Icons.shopping_basket_rounded,
        color: const Color(0xFFE65100),
      ),
      const _QuickStat(
        label: 'Void / Returns',
        value: '0',
        icon: Icons.undo_rounded,
        color: Color(0xFFC62828),
      ),
    ];
    
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          "Today's Summary",
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        const SizedBox(height: 10),
        GridView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2,
            crossAxisSpacing: 10,
            mainAxisSpacing: 10,
            childAspectRatio: 1.6,
          ),
          itemCount: stats.length,
          itemBuilder: (context, index) {
            final stat = stats[index];
            return Container(
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(
                color: AppTheme.surface,
                borderRadius: BorderRadius.circular(12.0),
                border: Border.all(color: AppTheme.outlineVariant, width: 1),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        stat.label,
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 11,
                          color: AppTheme.muted,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                      Container(
                        width: 28,
                        height: 28,
                        decoration: BoxDecoration(
                          color: stat.color.withAlpha(20),
                          borderRadius: BorderRadius.circular(8.0),
                        ),
                        child: Icon(stat.icon, size: 15, color: stat.color),
                      ),
                    ],
                  ),
                  Text(
                    stat.value,
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 18,
                      fontWeight: FontWeight.w700,
                      color: AppTheme.onSurface,
                    ),
                    overflow: TextOverflow.ellipsis,
                  ),
                ],
              ),
            );
          },
        ),
      ],
    );
  }

  Widget _buildQuickActions(BuildContext context) {
    // Define all possible buttons with their permissions
    final List<Map<String, dynamic>> allButtons = [
      {
        'label': 'New Sale',
        'icon': Icons.add_shopping_cart_rounded,
        'backgroundColor': AppTheme.primary,
        'foregroundColor': Colors.white,
        'route': AppRoutes.salesRegisterScreen,
        'moduleId': 'sales',
        'flex': 2, // New Sale gets double width
      },
      {
        'label': 'Receipts',
        'icon': Icons.receipt_rounded,
        'backgroundColor': AppTheme.surface,
        'foregroundColor': AppTheme.primary,
        'route': AppRoutes.receiptsScreen,
        'moduleId': 'sales',
        'flex': 1,
      },
      {
        'label': 'Items',
        'icon': Icons.inventory_2_rounded,
        'backgroundColor': AppTheme.surface,
        'foregroundColor': const Color(0xFF6A1B9A),
        'route': AppRoutes.itemsInventoryScreen,
        'moduleId': 'items',
        'flex': 1,
      },
      {
        'label': 'More',
        'icon': Icons.grid_view_rounded,
        'backgroundColor': AppTheme.surface,
        'foregroundColor': AppTheme.secondary,
        'route': AppRoutes.moreMenuScreen,
        'moduleId': null, // Always accessible
        'flex': 1,
      },
    ];

    // Filter buttons based on permissions
    final List<Map<String, dynamic>> visibleButtons = allButtons.where((button) {
      if (button['moduleId'] == null) return true; // Always accessible
      return ref.watch(moduleAccessProvider(button['moduleId'] as String));
    }).toList();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          'Quick Actions',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        const SizedBox(height: 10),
        Row(
          children: _buildResponsiveButtons(visibleButtons),
        ),
      ],
    );
  }

  List<Widget> _buildResponsiveButtons(List<Map<String, dynamic>> buttons) {
    if (buttons.isEmpty) return [];

    final List<Widget> responsiveButtons = [];
    
    for (int i = 0; i < buttons.length; i++) {
      final button = buttons[i];
      
      // Calculate flex based on number of visible buttons
      int flex = button['flex'] as int;
      if (buttons.length == 3) {
        // When there are 3 buttons, distribute space more evenly
        if (button['flex'] == 2) {
          flex = 3; // Give New Sale slightly more space but not double
        } else {
          flex = 2; // Give other buttons equal space
        }
      } else if (buttons.length == 2) {
        // When there are 2 buttons, give them equal space
        flex = 1;
      } else if (buttons.length == 1) {
        // When there's only 1 button, give it full width
        flex = 1;
      }

      responsiveButtons.add(
        Expanded(
          flex: flex,
          child: _buildPermissionAwareButton(button),
        ),
      );

      // Add spacing between buttons (except after the last one)
      if (i < buttons.length - 1) {
        responsiveButtons.add(const SizedBox(width: 10));
      }
    }

    return responsiveButtons;
  }

  Widget _buildPermissionAwareButton(Map<String, dynamic> button) {
    final String label = button['label'] as String;
    final IconData icon = button['icon'] as IconData;
    final Color backgroundColor = button['backgroundColor'] as Color;
    final Color foregroundColor = button['foregroundColor'] as Color;
    final String route = button['route'] as String;
    final String? moduleId = button['moduleId'] as String?;

    if (moduleId == null) {
      // Always accessible button
      return _ActionButton(
        label: label,
        icon: icon,
        backgroundColor: backgroundColor,
        foregroundColor: foregroundColor,
        onTap: () => Navigator.pushNamed(context, route),
      );
    } else {
      // Permission-protected button
      return PermissionGuard(
        moduleId: moduleId,
        child: _ActionButton(
          label: label,
          icon: icon,
          backgroundColor: backgroundColor,
          foregroundColor: foregroundColor,
          onTap: () => Navigator.pushNamed(context, route),
        ),
        fallback: _buildDisabledActionButton(
          label: label,
          icon: icon,
          backgroundColor: Colors.grey[300]!,
          foregroundColor: Colors.grey[600]!,
        ),
      );
    }
  }

  Widget _buildRecentTransactions() {
    if (_recentTransactions.isEmpty) {
      return Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Recent Transactions',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 14,
              fontWeight: FontWeight.w700,
              color: AppTheme.onSurface,
            ),
          ),
          const SizedBox(height: 10),
          Container(
            padding: const EdgeInsets.all(32),
            decoration: BoxDecoration(
              color: AppTheme.surface,
              borderRadius: BorderRadius.circular(12.0),
              border: Border.all(color: AppTheme.outlineVariant, width: 1),
            ),
            child: Center(
              child: Column(
                children: [
                  Icon(
                    Icons.receipt_long_outlined,
                    size: 48,
                    color: AppTheme.muted.withAlpha(128),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'No transactions today',
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 12,
                      color: AppTheme.muted,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      );
    }
    
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              'Recent Transactions',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 14,
                fontWeight: FontWeight.w700,
                color: AppTheme.onSurface,
              ),
            ),
            GestureDetector(
              onTap: () => Navigator.pushNamed(context, AppRoutes.receiptsScreen),
              child: Text(
                'View all',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  color: AppTheme.primary,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 10),
        Container(
          decoration: BoxDecoration(
            color: AppTheme.surface,
            borderRadius: BorderRadius.circular(12.0),
            border: Border.all(color: AppTheme.outlineVariant, width: 1),
          ),
          child: Column(
            children: List.generate(_recentTransactions.length, (index) {
              final txn = _recentTransactions[index];
              final isLast = index == _recentTransactions.length - 1;
              
              // Format time
              final time = txn['time'] as DateTime;
              final hour = time.hour > 12 ? time.hour - 12 : (time.hour == 0 ? 12 : time.hour);
              final minute = time.minute.toString().padLeft(2, '0');
              final period = time.hour >= 12 ? 'PM' : 'AM';
              final timeStr = '$hour:$minute $period';
              
              // Format amount
              final amount = txn['amount'] as double;
              final amountStr = formatCurrency(
                amount,
                _currencySymbol,
                useThousands: _useThousandsSeparator,
                decimals: _currencyDecimals,
              );
              
              return Column(
                children: [
                  InkWell(
                    onTap: () async {
                      final salesRepo = ref.read(salesRepositoryProvider);
                      final saleId = txn['saleId'] as int;
                      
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
                    },
                    child: Padding(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 14,
                        vertical: 11,
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 36,
                            height: 36,
                            decoration: BoxDecoration(
                              color: AppTheme.primaryContainer,
                              borderRadius: BorderRadius.circular(10.0),
                            ),
                            child: const Icon(
                              Icons.receipt_long_rounded,
                              size: 17,
                              color: AppTheme.primary,
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  txn['id'] as String,
                                  style: GoogleFonts.ibmPlexSans(
                                    fontSize: 13,
                                    fontWeight: FontWeight.w600,
                                    color: AppTheme.onSurface,
                                  ),
                                ),
                                const SizedBox(height: 1),
                                Text(
                                  '${txn['customer']} · ${txn['method']}',
                                  style: GoogleFonts.ibmPlexSans(
                                    fontSize: 11,
                                    color: AppTheme.muted,
                                  ),
                                  overflow: TextOverflow.ellipsis,
                                ),
                              ],
                            ),
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.end,
                            children: [
                              Text(
                                amountStr,
                                style: GoogleFonts.ibmPlexSans(
                                  fontSize: 13,
                                  fontWeight: FontWeight.w700,
                                  color: AppTheme.onSurface,
                                ),
                              ),
                              const SizedBox(height: 1),
                              Text(
                                timeStr,
                                style: GoogleFonts.ibmPlexSans(
                                  fontSize: 11,
                                  color: AppTheme.muted,
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                  if (!isLast)
                    Divider(
                      height: 1,
                      thickness: 1,
                      color: AppTheme.outlineVariant,
                      indent: 60,
                      endIndent: 14,
                    ),
                ],
              );
            }),
          ),
        ),
      ],
    );
  }
}

// ─── Supporting Data Classes ───────────────────────────────────────────────

class _QuickStat {
  final String label;
  final String value;
  final IconData icon;
  final Color color;
  const _QuickStat({
    required this.label,
    required this.value,
    required this.icon,
    required this.color,
  });
}

class _RecentTransaction {
  final String id;
  final String customer;
  final String amount;
  final String time;
  final String method;
  const _RecentTransaction({
    required this.id,
    required this.customer,
    required this.amount,
    required this.time,
    required this.method,
  });
}

// ─── Small Reusable Widgets ────────────────────────────────────────────────

class _InfoChip extends StatelessWidget {
  final IconData icon;
  final String label;
  const _InfoChip({required this.icon, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.white.withAlpha(25),
        borderRadius: BorderRadius.circular(20.0),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 11, color: Colors.white.withAlpha(200)),
          const SizedBox(width: 4),
          Text(
            label,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 10,
              color: Colors.white.withAlpha(200),
              fontWeight: FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }
}

  Widget _buildDisabledActionButton({
    required String label,
    required IconData icon,
    required Color backgroundColor,
    required Color foregroundColor,
  }) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 14),
      decoration: BoxDecoration(
        color: backgroundColor,
        borderRadius: BorderRadius.circular(12.0),
        border: Border.all(color: Colors.grey[400]!, width: 1),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, color: foregroundColor, size: 22),
          const SizedBox(height: 5),
          Text(
            label,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 11,
              fontWeight: FontWeight.w600,
              color: foregroundColor,
            ),
          ),
        ],
      ),
    );
  }

class _ActionButton extends StatelessWidget {
  final String label;
  final IconData icon;
  final Color backgroundColor;
  final Color foregroundColor;
  final VoidCallback onTap;

  const _ActionButton({
    required this.label,
    required this.icon,
    required this.backgroundColor,
    required this.foregroundColor,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 14),
        decoration: BoxDecoration(
          color: backgroundColor,
          borderRadius: BorderRadius.circular(12.0),
          border: backgroundColor == AppTheme.surface
              ? Border.all(color: AppTheme.outlineVariant, width: 1)
              : null,
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, color: foregroundColor, size: 22),
            const SizedBox(height: 5),
            Text(
              label,
              style: GoogleFonts.ibmPlexSans(
                fontSize: 11,
                fontWeight: FontWeight.w600,
                color: foregroundColor,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
