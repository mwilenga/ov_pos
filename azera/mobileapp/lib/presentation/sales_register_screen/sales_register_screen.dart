
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/app_export.dart';
import './widgets/cart_panel_widget.dart';
import './widgets/product_catalog_widget.dart';
import './widgets/register_app_bar_widget.dart';
import '../../data/repositories/items_repository_provider.dart';
import '../../data/database/app_database.dart';
import '../../providers/stock_location_provider.dart';
import '../../data/repositories/config_repository.dart';
import '../../data/repositories/sales_repository_provider.dart';

// Data models for the register
class Product {
  final String id;
  final String name;
  final String category;
  final double price;
  final int stockQty;
  final String imageUrl;
  final String semanticLabel;
  final String sku;
  final int stockType;

  const Product({
    required this.id,
    required this.name,
    required this.category,
    required this.price,
    required this.stockQty,
    required this.imageUrl,
    required this.semanticLabel,
    required this.sku,
    required this.stockType,
  });

  bool get isService => stockType == 1;
  bool get isPhysicalItem => stockType == 0;

  factory Product.fromMap(Map<String, dynamic> map) {
    return Product(
      id: map['id'] as String,
      name: map['name'] as String,
      category: map['category'] as String,
      price: (map['price'] as num).toDouble(),
      stockQty: map['stockQty'] as int,
      imageUrl: map['imageUrl'] as String,
      semanticLabel: map['semanticLabel'] as String,
      sku: map['sku'] as String,
      stockType: map['stockType'] as int,
    );
  }

  Map<String, dynamic> toMap() => {
    'id': id,
    'name': name,
    'category': category,
    'price': price,
    'stockQty': stockQty,
    'imageUrl': imageUrl,
    'semanticLabel': semanticLabel,
    'sku': sku,
    'stockType': stockType,
  };
}

class CartItem {
  final Product product;
  int quantity;
  double? discountPercent;

  CartItem({required this.product, this.quantity = 1, this.discountPercent});

  double get lineTotal {
    final base = product.price * quantity;
    if (discountPercent != null) {
      return base * (1 - discountPercent! / 100);
    }
    return base;
  }

  double get discountAmount {
    if (discountPercent == null) return 0;
    return product.price * quantity * (discountPercent! / 100);
  }
}

class SalesRegisterScreen extends ConsumerStatefulWidget {
  const SalesRegisterScreen({super.key});

  @override
  ConsumerState<SalesRegisterScreen> createState() => _SalesRegisterScreenState();
}

class _SalesRegisterScreenState extends ConsumerState<SalesRegisterScreen>
    with SingleTickerProviderStateMixin {
  // TODO: Replace with Riverpod/Bloc for production
  final List<CartItem> _cartItems = [];
  int _activeTabIndex = 0; // 0 = Products, 1 = Cart (phone only)
  late TabController _tabController;
  int _suspendedSalesCount = 0;

  String _searchQuery = '';
  String _selectedCategory = 'All';

  double _taxRate = 0.08;
  bool _taxIncluded = false;
  String _taxName = 'Tax';
  String _currencySymbol = '₱';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = false;

  List<ItemEntity> _dbItems = [];
  Map<int, int> _itemQuantities = {};
  bool _isLoading = true;

  static final List<Map<String, dynamic>> _productMaps_UNUSED = [
    {
      'id': 'PRD001',
      'name': 'Arabica Coffee Blend',
      'category': 'Beverages',
      'price': 12.99,
      'stockQty': 48,
      'imageUrl':
          'https://images.unsplash.com/photo-1622985345414-3264b2ea5761',
      'semanticLabel': 'Bag of premium arabica coffee beans on wooden surface',
      'sku': 'BEV-CF-001',
    },
    {
      'id': 'PRD002',
      'name': 'Organic Green Tea',
      'category': 'Beverages',
      'price': 8.49,
      'stockQty': 62,
      'imageUrl':
          'https://images.unsplash.com/photo-1641997827830-12fa1d1a238d',
      'semanticLabel': 'Green tea leaves and cup of brewed green tea',
      'sku': 'BEV-GT-002',
    },
    {
      'id': 'PRD003',
      'name': 'Sourdough Loaf',
      'category': 'Bakery',
      'price': 6.75,
      'stockQty': 3,
      'imageUrl':
          'https://images.unsplash.com/photo-1658695985281-88ed686f9167',
      'semanticLabel': 'Freshly baked sourdough bread loaf with golden crust',
      'sku': 'BAK-SD-003',
    },
    {
      'id': 'PRD004',
      'name': 'Almond Croissant',
      'category': 'Bakery',
      'price': 4.25,
      'stockQty': 11,
      'imageUrl':
          'https://images.unsplash.com/photo-1716404616637-eda7067a3e32',
      'semanticLabel': 'Flaky almond croissant with sliced almonds on top',
      'sku': 'BAK-AC-004',
    },
    {
      'id': 'PRD005',
      'name': 'Sparkling Water 500ml',
      'category': 'Beverages',
      'price': 2.99,
      'stockQty': 120,
      'imageUrl':
          'https://img.rocket.new/generatedImages/rocket_gen_img_1670ffb2f-1773395731620.png',
      'semanticLabel':
          'Clear glass bottle of sparkling mineral water with bubbles',
      'sku': 'BEV-SW-005',
    },
    {
      'id': 'PRD006',
      'name': 'Granola Bar Pack',
      'category': 'Snacks',
      'price': 5.50,
      'stockQty': 35,
      'imageUrl':
          'https://images.unsplash.com/photo-1633360821154-1935fb5671e6',
      'semanticLabel':
          'Pack of oat and honey granola bars wrapped in packaging',
      'sku': 'SNK-GB-006',
    },
    {
      'id': 'PRD007',
      'name': 'Dark Chocolate Bar',
      'category': 'Snacks',
      'price': 3.99,
      'stockQty': 28,
      'imageUrl':
          'https://img.rocket.new/generatedImages/rocket_gen_img_1c9117a71-1772748024672.png',
      'semanticLabel':
          'Dark chocolate bar broken into pieces showing rich interior',
      'sku': 'SNK-DC-007',
    },
    {
      'id': 'PRD008',
      'name': 'Fresh Orange Juice',
      'category': 'Beverages',
      'price': 4.99,
      'stockQty': 0,
      'imageUrl':
          'https://img.rocket.new/generatedImages/rocket_gen_img_19a5b3f11-1773182033101.png',
      'semanticLabel':
          'Glass of freshly squeezed orange juice with orange slices',
      'sku': 'BEV-OJ-008',
    },
    {
      'id': 'PRD009',
      'name': 'Cheddar Cheese 200g',
      'category': 'Dairy',
      'price': 7.25,
      'stockQty': 19,
      'imageUrl':
          'https://img.rocket.new/generatedImages/rocket_gen_img_18f631dc4-1772291948987.png',
      'semanticLabel': 'Block of aged cheddar cheese on wooden board',
      'sku': 'DAI-CC-009',
    },
    {
      'id': 'PRD010',
      'name': 'Greek Yogurt 400g',
      'category': 'Dairy',
      'price': 4.75,
      'stockQty': 22,
      'imageUrl':
          'https://img.rocket.new/generatedImages/rocket_gen_img_13fd67ecb-1772112171230.png',
      'semanticLabel':
          'White bowl of thick creamy Greek yogurt with honey drizzle',
      'sku': 'DAI-GY-010',
    },
    {
      'id': 'PRD011',
      'name': 'Trail Mix 300g',
      'category': 'Snacks',
      'price': 6.99,
      'stockQty': 8,
      'imageUrl':
          'https://images.unsplash.com/photo-1671981200629-014c03829abb',
      'semanticLabel': 'Bowl of mixed nuts, dried fruits and seeds trail mix',
      'sku': 'SNK-TM-011',
    },
    {
      'id': 'PRD012',
      'name': 'Whole Milk 1L',
      'category': 'Dairy',
      'price': 3.49,
      'stockQty': 44,
      'imageUrl':
          'https://img.rocket.new/generatedImages/rocket_gen_img_1f2551d50-1769478674930.png',
      'semanticLabel': 'Carton of whole milk on white background',
      'sku': 'DAI-WM-012',
    },
  ];

  List<Product> _allProducts = [];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _tabController.addListener(() {
      if (!_tabController.indexIsChanging) {
        setState(() => _activeTabIndex = _tabController.index);
      }
    });
    _loadConfig();
    _loadItems();
    _loadSuspendedSalesCount();
    
    // Check if we have restored cart items from a resumed sale
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _checkForRestoredCart();
    });
    
    // Listen to location changes and reload items with new quantities
    ref.listenManual(selectedLocationProvider, (previous, next) {
      if (previous != next) {
        _loadItems();
      }
    });
  }

  Future<void> _loadConfig() async {
    final configRepo = ref.read(configRepositoryProvider);
    final taxRateStr = await configRepo.getConfig('default_tax_1_rate');
    final taxNameStr = await configRepo.getConfig('default_tax_1_name');
    final currencySymbolStr = await configRepo.getConfig('currency_symbol');
    final currencyDecimalsStr = await configRepo.getConfig('currency_decimals');
    final thousandsSeparatorStr = await configRepo.getConfig('thousands_separator');

    setState(() {
      _taxRate = double.tryParse(taxRateStr ?? '') ?? 0.08;
      _taxName = taxNameStr ?? 'Tax';
      _currencySymbol = currencySymbolStr ?? '₱';
      _currencyDecimals = int.tryParse(currencyDecimalsStr ?? '') ?? 2;
      _useThousandsSeparator = thousandsSeparatorStr == '1';
    });
  }

  Future<void> _loadSuspendedSalesCount() async {
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final personIdStr = await configRepo.getConfig('person_id');
      if (personIdStr == null) return;
      
      final employeeId = int.parse(personIdStr);
      final salesRepo = ref.read(salesRepositoryProvider);
      final count = await salesRepo.getSuspendedSalesCount(employeeId);
      
      setState(() {
        _suspendedSalesCount = count;
      });
    } catch (e) {
      // Handle error silently
    }
  }

  Future<void> _loadItems() async {
    setState(() => _isLoading = true);
    try {
      final itemsRepo = ref.read(itemsRepositoryProvider);
      final currentLocationState = ref.read(selectedLocationProvider);
      final currentLocationId = currentLocationState ?? 1;
      _dbItems = await itemsRepo.getAllItems();
      for (final item in _dbItems) {
        final qty = await itemsRepo.getItemQuantity(item.itemId, currentLocationId);
        _itemQuantities[item.itemId] = qty.toInt();
      }
      setState(() {
        _allProducts = _dbItems.map((item) => Product(
          id: item.itemId.toString(),
          name: item.name,
          category: item.category,
          price: item.unitPrice,
          stockQty: _itemQuantities[item.itemId] ?? 0,
          imageUrl: item.picFilename ?? '',
          semanticLabel: item.name,
          sku: item.itemNumber ?? '',
          stockType: item.stockType,
        )).toList();
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to load items: $e')),
        );
      }
    }
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  List<Product> get _filteredProducts {
    return _allProducts.where((p) {
      final matchesSearch =
          _searchQuery.isEmpty ||
          p.name.toLowerCase().contains(_searchQuery.toLowerCase()) ||
          p.sku.toLowerCase().contains(_searchQuery.toLowerCase());
      final matchesCategory =
          _selectedCategory == 'All' || p.category == _selectedCategory;
      return matchesSearch && matchesCategory;
    }).toList();
  }

  List<String> get _categories {
    final cats = _allProducts.map((p) => p.category).toSet().toList();
    cats.sort();
    return ['All', ...cats];
  }

  void _addToCart(Product product) {
    if (product.stockQty == 0) return;
    setState(() {
      final existing = _cartItems
          .where((item) => item.product.id == product.id)
          .firstOrNull;
      if (existing != null) {
        existing.quantity++;
      } else {
        _cartItems.add(CartItem(product: product));
      }
    });
  }

  void _removeFromCart(String productId) {
    setState(() {
      _cartItems.removeWhere((item) => item.product.id == productId);
    });
  }

  void _updateQuantity(String productId, int delta) {
    setState(() {
      final item = _cartItems
          .where((i) => i.product.id == productId)
          .firstOrNull;
      if (item == null) return;
      item.quantity = (item.quantity + delta).clamp(1, 99);
    });
  }

  void _clearCart() {
    setState(() => _cartItems.clear());
  }

  void _checkForRestoredCart() {
    final args = ModalRoute.of(context)?.settings.arguments;
    if (args is Map<String, dynamic>) {
      final restoredCartItems = args['restoredCartItems'] as List<CartItem>?;
      if (restoredCartItems != null && restoredCartItems.isNotEmpty) {
        setState(() {
          _cartItems.clear();
          _cartItems.addAll(restoredCartItems);
        });
        
        // Show notification that cart was restored
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                const Icon(
                  Icons.restore_rounded,
                  color: Colors.white,
                  size: 18,
                ),
                const SizedBox(width: 8),
                Text(
                  'Cart restored from suspended sale',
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
      }
    }
  }

  double get _subtotal =>
      _cartItems.fold(0, (sum, item) => sum + item.lineTotal);
  double get _totalDiscount =>
      _cartItems.fold(0, (sum, item) => sum + item.discountAmount);
  double get _taxAmount => _subtotal * _taxRate;
  double get _grandTotal => _subtotal + _taxAmount;

  void _proceedToCheckout() {
    if (_cartItems.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Add items to the cart before checking out'),
          duration: Duration(seconds: 2),
        ),
      );
      return;
    }
    Navigator.pushNamed(
      context,
      AppRoutes.checkoutScreen,
      arguments: {
        'cartItems': _cartItems,
        'subtotal': _subtotal,
        'taxAmount': _taxAmount,
        'totalDiscount': _totalDiscount,
        'grandTotal': _grandTotal,
      },
    );
  }

  void _suspendSaleFromRegister() {
    if (_cartItems.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Add items to the cart before suspending'),
          duration: Duration(seconds: 2),
        ),
      );
      return;
    }
    _showSuspendDialogFromRegister();
  }

  void _showSuspendDialogFromRegister() {
    // Calculate subtotal and tax for suspension
    final subtotal = _subtotal;
    final taxAmount = _taxAmount;
    final grandTotal = _grandTotal;
    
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
                    '${_cartItems.fold(0, (s, i) => s + i.quantity)} items',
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
              style: GoogleFonts.ibmPlexSans(color: AppTheme.muted),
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
                
                // Suspend the sale (always creates new since this is from register)
                await salesRepo.suspendSale(
                  cartItems: _cartItems,
                  subtotal: subtotal,
                  tax: taxAmount,
                  total: grandTotal,
                  employeeId: employeeId,
                  customerId: null, // TODO: Get customer if selected
                  comment: null, // TODO: Add comment field if needed
                  payments: [], // No payments when suspending from register
                );
                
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
                  
                  // Clear cart and refresh suspended sales count
                  setState(() {
                    _cartItems.clear();
                  });
                  _loadSuspendedSalesCount();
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
    final isTablet = MediaQuery.of(context).size.width >= 600;

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: RegisterAppBarWidget(
        cartItemCount: _cartItems.fold(0, (s, i) => s + i.quantity),
        suspendedSalesCount: _suspendedSalesCount,
        onClearCart: _cartItems.isNotEmpty ? _clearCart : null,
        onCartTap: isTablet
            ? null
            : () {
                _tabController.animateTo(1);
                setState(() => _activeTabIndex = 1);
              },
        onSuspendedSalesTap: () {
          Navigator.pushNamed(context, AppRoutes.suspendedSalesScreen);
        },
      ),
      body: SafeArea(
        child: isTablet
            ? _TabletBody(
                filteredProducts: _filteredProducts,
                categories: _categories,
                selectedCategory: _selectedCategory,
                searchQuery: _searchQuery,
                cartItems: _cartItems,
                subtotal: _subtotal,
                taxAmount: _taxAmount,
                totalDiscount: _totalDiscount,
                grandTotal: _grandTotal,
                taxLabel: '${_taxName} (${(_taxRate * 100).toStringAsFixed(0)}%)',
                currencySymbol: _currencySymbol,
                currencyDecimals: _currencyDecimals,
                useThousandsSeparator: _useThousandsSeparator,
                onSearchChanged: (q) => setState(() => _searchQuery = q),
                onCategoryChanged: (c) => setState(() => _selectedCategory = c),
                onAddToCart: _addToCart,
                onRemoveFromCart: _removeFromCart,
                onUpdateQuantity: _updateQuantity,
                onProceedToCheckout: _proceedToCheckout,
                onSuspendSale: _suspendSaleFromRegister,
              )
            : _PhoneBody(
                tabController: _tabController,
                filteredProducts: _filteredProducts,
                categories: _categories,
                selectedCategory: _selectedCategory,
                searchQuery: _searchQuery,
                cartItems: _cartItems,
                subtotal: _subtotal,
                taxAmount: _taxAmount,
                totalDiscount: _totalDiscount,
                grandTotal: _grandTotal,
                taxLabel: '${_taxName} (${(_taxRate * 100).toStringAsFixed(0)}%)',
                currencySymbol: _currencySymbol,
                currencyDecimals: _currencyDecimals,
                useThousandsSeparator: _useThousandsSeparator,
                onSearchChanged: (q) => setState(() => _searchQuery = q),
                onCategoryChanged: (c) => setState(() => _selectedCategory = c),
                onAddToCart: _addToCart,
                onRemoveFromCart: _removeFromCart,
                onUpdateQuantity: _updateQuantity,
                onProceedToCheckout: _proceedToCheckout,
                onSuspendSale: _suspendSaleFromRegister,
                onTabChanged: (i) => setState(() => _activeTabIndex = i),
                activeTabIndex: _activeTabIndex,
              ),
      ),
    );
  }
}

class _TabletBody extends StatelessWidget {
  final List<Product> filteredProducts;
  final List<String> categories;
  final String selectedCategory;
  final String searchQuery;
  final List<CartItem> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String taxLabel;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final ValueChanged<String> onSearchChanged;
  final ValueChanged<String> onCategoryChanged;
  final ValueChanged<Product> onAddToCart;
  final ValueChanged<String> onRemoveFromCart;
  final void Function(String, int) onUpdateQuantity;
  final VoidCallback onProceedToCheckout;
  final VoidCallback onSuspendSale;

  const _TabletBody({
    required this.filteredProducts,
    required this.categories,
    required this.selectedCategory,
    required this.searchQuery,
    required this.cartItems,
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.taxLabel,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.onSearchChanged,
    required this.onCategoryChanged,
    required this.onAddToCart,
    required this.onRemoveFromCart,
    required this.onUpdateQuantity,
    required this.onProceedToCheckout,
    required this.onSuspendSale,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Expanded(
          flex: 60,
          child: ProductCatalogWidget(
            products: filteredProducts,
            categories: categories,
            selectedCategory: selectedCategory,
            searchQuery: searchQuery,
            currencySymbol: currencySymbol,
            currencyDecimals: currencyDecimals,
            useThousandsSeparator: useThousandsSeparator,
            onSearchChanged: onSearchChanged,
            onCategoryChanged: onCategoryChanged,
            onAddToCart: onAddToCart,
            cartItems: cartItems,
          ),
        ),
        Container(width: 1, color: AppTheme.outlineVariant),
        SizedBox(
          width: MediaQuery.of(context).size.width * 0.38,
          child: CartPanelWidget(
            cartItems: cartItems,
            subtotal: subtotal,
            taxAmount: taxAmount,
            totalDiscount: totalDiscount,
            grandTotal: grandTotal,
            taxLabel: taxLabel,
            currencySymbol: currencySymbol,
            currencyDecimals: currencyDecimals,
            useThousandsSeparator: useThousandsSeparator,
            onRemoveFromCart: onRemoveFromCart,
            onUpdateQuantity: onUpdateQuantity,
            onProceedToCheckout: onProceedToCheckout,
            onSuspendSale: onSuspendSale,
          ),
        ),
      ],
    );
  }
}

class _PhoneBody extends StatelessWidget {
  final TabController tabController;
  final List<Product> filteredProducts;
  final List<String> categories;
  final String selectedCategory;
  final String searchQuery;
  final List<CartItem> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String taxLabel;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final ValueChanged<String> onSearchChanged;
  final ValueChanged<String> onCategoryChanged;
  final ValueChanged<Product> onAddToCart;
  final ValueChanged<String> onRemoveFromCart;
  final void Function(String, int) onUpdateQuantity;
  final VoidCallback onProceedToCheckout;
  final VoidCallback onSuspendSale;
  final ValueChanged<int> onTabChanged;
  final int activeTabIndex;

  const _PhoneBody({
    required this.tabController,
    required this.filteredProducts,
    required this.categories,
    required this.selectedCategory,
    required this.searchQuery,
    required this.cartItems,
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.taxLabel,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.onSearchChanged,
    required this.onCategoryChanged,
    required this.onAddToCart,
    required this.onRemoveFromCart,
    required this.onUpdateQuantity,
    required this.onProceedToCheckout,
    required this.onSuspendSale,
    required this.onTabChanged,
    required this.activeTabIndex,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Container(
          color: AppTheme.surface,
          child: TabBar(
            controller: tabController,
            onTap: onTabChanged,
            labelColor: AppTheme.primary,
            unselectedLabelColor: AppTheme.muted,
            indicatorColor: AppTheme.primary,
            indicatorWeight: 3,
            labelStyle: GoogleFonts.ibmPlexSans(
              fontSize: 13,
              fontWeight: FontWeight.w600,
            ),
            unselectedLabelStyle: GoogleFonts.ibmPlexSans(
              fontSize: 13,
              fontWeight: FontWeight.w400,
            ),
            tabs: [
              const Tab(
                text: 'Products',
                icon: Icon(Icons.grid_view_rounded, size: 18),
              ),
              Tab(
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.shopping_cart_outlined, size: 18),
                    const SizedBox(width: 6),
                    const Text('Cart'),
                    if (cartItems.isNotEmpty) ...[
                      const SizedBox(width: 6),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 6,
                          vertical: 2,
                        ),
                        decoration: BoxDecoration(
                          color: AppTheme.primary,
                          borderRadius: BorderRadius.circular(100),
                        ),
                        child: Text(
                          '${cartItems.fold(0, (s, i) => s + i.quantity)}',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 10,
                            fontWeight: FontWeight.w700,
                            color: Colors.white,
                          ),
                        ),
                      ),
                    ],
                  ],
                ),
              ),
            ],
          ),
        ),
        Expanded(
          child: TabBarView(
            controller: tabController,
            children: [
              ProductCatalogWidget(
                products: filteredProducts,
                categories: categories,
                selectedCategory: selectedCategory,
                searchQuery: searchQuery,
                currencySymbol: currencySymbol,
                currencyDecimals: currencyDecimals,
                useThousandsSeparator: useThousandsSeparator,
                onSearchChanged: onSearchChanged,
                onCategoryChanged: onCategoryChanged,
                onAddToCart: onAddToCart,
                cartItems: cartItems,
              ),
              CartPanelWidget(
                cartItems: cartItems,
                subtotal: subtotal,
                taxAmount: taxAmount,
                totalDiscount: totalDiscount,
                grandTotal: grandTotal,
                taxLabel: taxLabel,
                currencySymbol: currencySymbol,
                currencyDecimals: currencyDecimals,
                useThousandsSeparator: useThousandsSeparator,
                onRemoveFromCart: onRemoveFromCart,
                onUpdateQuantity: onUpdateQuantity,
                onProceedToCheckout: onProceedToCheckout,
                onSuspendSale: onSuspendSale,
              ),
            ],
          ),
        ),
      ],
    );
  }
}
