import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/app_export.dart';
import '../../data/database/app_database.dart';
import '../../data/repositories/items_repository_provider.dart';
import '../../data/repositories/config_repository.dart';
import '../../providers/sync_provider.dart';
import '../../providers/stock_location_provider.dart';
import '../common/widgets/user_profile_widget.dart';

class ItemsInventoryScreen extends ConsumerStatefulWidget {
  const ItemsInventoryScreen({super.key});

  @override
  ConsumerState<ItemsInventoryScreen> createState() => _ItemsInventoryScreenState();
}

class _ItemsInventoryScreenState extends ConsumerState<ItemsInventoryScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String _selectedCategory = 'All';
  List<String> _categories = ['All'];
  List<ItemEntity> _dbItems = [];
  Map<int, double> _itemQuantities = {};
  bool _isLoading = true;
  String _currencySymbol = '₱';

  // Adapter: Convert ItemEntity to _InventoryItem
  _InventoryItem _toInventoryItem(ItemEntity item) {
    final qty = _itemQuantities[item.itemId] ?? 0;
    return _InventoryItem(
      id: item.itemId.toString(),
      name: item.name,
      sku: item.itemNumber ?? 'N/A',
      category: item.category,
      price: item.unitPrice,
      cost: item.costPrice,
      stock: qty.toInt(),
      reorderPoint: item.reorderLevel.toInt(),
      unit: 'unit',
      imageUrl: '',
    );
  }

  List<_InventoryItem> get _items => _dbItems.map(_toInventoryItem).toList();

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _loadItems();
    
    // Listen to location changes and reload items
    ref.listenManual(selectedLocationProvider, (previous, next) {
      if (previous != next) {
        _loadItems();
      }
    });
  }

  Future<void> _loadItems() async {
    setState(() => _isLoading = true);
    
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final itemsRepo = ref.read(itemsRepositoryProvider);
      
      // Load currency symbol from config
      final symbol = await configRepo.getConfig('currency_symbol');
      if (symbol != null && symbol.isNotEmpty) {
        setState(() => _currencySymbol = symbol);
      }
      
      // Get selected location
      final currentLocationId = ref.read(selectedLocationProvider) ?? 1;
      
      // Load items
      final items = await itemsRepo.searchItems();
      
      // Load categories
      final categories = await itemsRepo.getCategories();
      
      // Load quantities for each item at the selected location
      final quantities = <int, double>{};
      for (final item in items) {
        final qty = await itemsRepo.getItemQuantity(item.itemId, currentLocationId);
        quantities[item.itemId] = qty;
      }
      
      setState(() {
        _dbItems = items;
        _categories = ['All', ...categories];
        _itemQuantities = quantities;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
    }
  }

  @override
  void dispose() {
    _tabController.dispose();
    _searchController.dispose();
    super.dispose();
  }

  List<_InventoryItem> get _filteredItems {
    return _items.where((item) {
      final matchesSearch =
          _searchQuery.isEmpty ||
          item.name.toLowerCase().contains(_searchQuery.toLowerCase()) ||
          item.sku.toLowerCase().contains(_searchQuery.toLowerCase());
      final matchesCategory =
          _selectedCategory == 'All' || item.category == _selectedCategory;
      return matchesSearch && matchesCategory;
    }).toList();
  }

  int get _lowStockCount =>
      _items.where((i) => i.stock > 0 && i.stock <= i.reorderPoint).length;
  int get _outOfStockCount => _items.where((i) => i.stock == 0).length;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(
        backgroundColor: AppTheme.surface,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded, color: AppTheme.onSurface),
          onPressed: () => Navigator.pop(context),
        ),
        title: Text(
          'Items & Inventory',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: AppTheme.primary),
            onPressed: _isLoading ? null : () async {
              setState(() => _isLoading = true);
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Text('Syncing items from server...', style: GoogleFonts.ibmPlexSans()),
                  duration: const Duration(seconds: 2),
                ),
              );
              
              try {
                // Sync items from backend
                final itemsRepo = ref.read(itemsRepositoryProvider);
                await itemsRepo.syncItems();
                
                // Reload local data
                await _loadItems();
                
                if (mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text('Items synced successfully!', style: GoogleFonts.ibmPlexSans()),
                      duration: const Duration(seconds: 1),
                      backgroundColor: AppTheme.success,
                    ),
                  );
                }
              } catch (e) {
                setState(() => _isLoading = false);
                if (mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text('Sync failed: ${e.toString()}', style: GoogleFonts.ibmPlexSans()),
                      duration: const Duration(seconds: 2),
                      backgroundColor: AppTheme.error,
                    ),
                  );
                }
              }
            },
            tooltip: 'Sync from server',
          ),
          IconButton(
            icon: const Icon(Icons.add_rounded, color: AppTheme.primary),
            onPressed: () => _showAddItemDialog(context),
            tooltip: 'Add Item',
          ),
          UserProfileIconButton(
            tooltip: 'User Profile',
          ),
        ],
        bottom: TabBar(
          controller: _tabController,
          labelStyle: GoogleFonts.ibmPlexSans(
            fontSize: 13,
            fontWeight: FontWeight.w600,
          ),
          unselectedLabelStyle: GoogleFonts.ibmPlexSans(
            fontSize: 13,
            fontWeight: FontWeight.w400,
          ),
          labelColor: AppTheme.primary,
          unselectedLabelColor: AppTheme.muted,
          indicatorColor: AppTheme.primary,
          indicatorWeight: 2.5,
          tabs: const [
            Tab(text: 'All Items'),
            Tab(text: 'Stock Alerts'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: [_buildAllItemsTab(), _buildStockAlertsTab()],
      ),
    );
  }

  Widget _buildAllItemsTab() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }
    final filtered = _filteredItems;
    return Column(
      children: [
        Container(
          color: AppTheme.surface,
          padding: const EdgeInsets.fromLTRB(16, 12, 16, 0),
          child: Column(
            children: [
              // Search bar
              Container(
                height: 42,
                decoration: BoxDecoration(
                  color: AppTheme.surfaceVariant,
                  borderRadius: BorderRadius.circular(10.0),
                  border: Border.all(color: AppTheme.outlineVariant),
                ),
                child: Row(
                  children: [
                    const SizedBox(width: 12),
                    const Icon(
                      Icons.search_rounded,
                      size: 18,
                      color: AppTheme.muted,
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: TextField(
                        controller: _searchController,
                        onChanged: (v) => setState(() => _searchQuery = v),
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 13,
                          color: AppTheme.onSurface,
                        ),
                        decoration: InputDecoration(
                          hintText: 'Search items or SKU...',
                          hintStyle: GoogleFonts.ibmPlexSans(
                            fontSize: 13,
                            color: AppTheme.muted,
                          ),
                          border: InputBorder.none,
                          isDense: true,
                          contentPadding: EdgeInsets.zero,
                        ),
                      ),
                    ),
                    if (_searchQuery.isNotEmpty)
                      GestureDetector(
                        onTap: () {
                          _searchController.clear();
                          setState(() => _searchQuery = '');
                        },
                        child: const Padding(
                          padding: EdgeInsets.only(right: 10),
                          child: Icon(
                            Icons.close_rounded,
                            size: 16,
                            color: AppTheme.muted,
                          ),
                        ),
                      ),
                  ],
                ),
              ),
              const SizedBox(height: 10),
              // Category chips
              SizedBox(
                height: 32,
                child: ListView.separated(
                  scrollDirection: Axis.horizontal,
                  itemCount: _categories.length,
                  separatorBuilder: (_, __) => const SizedBox(width: 6),
                  itemBuilder: (context, index) {
                    final cat = _categories[index];
                    final selected = _selectedCategory == cat;
                    return GestureDetector(
                      onTap: () => setState(() => _selectedCategory = cat),
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 12,
                          vertical: 6,
                        ),
                        decoration: BoxDecoration(
                          color: selected
                              ? AppTheme.primary
                              : AppTheme.surfaceVariant,
                          borderRadius: BorderRadius.circular(20.0),
                          border: Border.all(
                            color: selected
                                ? AppTheme.primary
                                : AppTheme.outlineVariant,
                          ),
                        ),
                        child: Text(
                          cat,
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            color: selected ? Colors.white : AppTheme.muted,
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(height: 12),
            ],
          ),
        ),
        Container(height: 1, color: AppTheme.outlineVariant),
        Expanded(
          child: filtered.isEmpty
              ? Center(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      const Icon(
                        Icons.inventory_2_outlined,
                        size: 48,
                        color: AppTheme.muted,
                      ),
                      const SizedBox(height: 12),
                      Text(
                        'No items found',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 15,
                          fontWeight: FontWeight.w600,
                          color: AppTheme.onSurface,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        'Try a different search or category',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 13,
                          color: AppTheme.muted,
                        ),
                      ),
                    ],
                  ),
                )
              : ListView.separated(
                  padding: const EdgeInsets.fromLTRB(16, 12, 16, 24),
                  itemCount: filtered.length,
                  separatorBuilder: (_, __) => const SizedBox(height: 8),
                  itemBuilder: (context, index) {
                    return _ItemCard(
                      item: filtered[index],
                      currencySymbol: _currencySymbol,
                      onAdjustStock: () =>
                          _showStockAdjustDialog(context, filtered[index]),
                    );
                  },
                ),
        ),
      ],
    );
  }

  Widget _buildStockAlertsTab() {
    final lowStock = _items
        .where((i) => i.stock > 0 && i.stock <= i.reorderPoint)
        .toList();
    final outOfStock = _items.where((i) => i.stock == 0).toList();

    return ListView(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
      children: [
        // Summary row
        Row(
          children: [
            Expanded(
              child: _AlertSummaryCard(
                label: 'Low Stock',
                count: _lowStockCount,
                color: AppTheme.warning,
                containerColor: AppTheme.warningContainer,
                icon: Icons.warning_amber_rounded,
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: _AlertSummaryCard(
                label: 'Out of Stock',
                count: _outOfStockCount,
                color: AppTheme.error,
                containerColor: AppTheme.errorContainer,
                icon: Icons.remove_shopping_cart_rounded,
              ),
            ),
          ],
        ),
        if (outOfStock.isNotEmpty) ...[
          const SizedBox(height: 20),
          _SectionHeader(
            title: 'Out of Stock',
            color: AppTheme.error,
            icon: Icons.remove_shopping_cart_rounded,
          ),
          const SizedBox(height: 8),
          ...outOfStock.map(
            (item) => Padding(
              padding: const EdgeInsets.only(bottom: 8),
              child: _ItemCard(
                item: item,
                currencySymbol: _currencySymbol,
                onAdjustStock: () => _showStockAdjustDialog(context, item),
              ),
            ),
          ),
        ],
        if (lowStock.isNotEmpty) ...[
          const SizedBox(height: 20),
          _SectionHeader(
            title: 'Low Stock',
            color: AppTheme.warning,
            icon: Icons.warning_amber_rounded,
          ),
          const SizedBox(height: 8),
          ...lowStock.map(
            (item) => Padding(
              padding: const EdgeInsets.only(bottom: 8),
              child: _ItemCard(
                item: item,
                currencySymbol: _currencySymbol,
                onAdjustStock: () => _showStockAdjustDialog(context, item),
              ),
            ),
          ),
        ],
        if (lowStock.isEmpty && outOfStock.isEmpty)
          Center(
            child: Padding(
              padding: const EdgeInsets.only(top: 60),
              child: Column(
                children: [
                  const Icon(
                    Icons.check_circle_outline_rounded,
                    size: 52,
                    color: AppTheme.success,
                  ),
                  const SizedBox(height: 12),
                  Text(
                    'All items are well-stocked',
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 15,
                      fontWeight: FontWeight.w600,
                      color: AppTheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'No stock alerts at this time',
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 13,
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

  void _showStockAdjustDialog(BuildContext context, _InventoryItem item) {
    final controller = TextEditingController();
    String adjustType = 'add';

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setDialogState) => AlertDialog(
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(16.0),
          ),
          title: Text(
            'Adjust Stock',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 16,
              fontWeight: FontWeight.w700,
            ),
          ),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                item.name,
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 14,
                  fontWeight: FontWeight.w600,
                  color: AppTheme.onSurface,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                'Current stock: ${item.stock} ${item.unit}(s)',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  color: AppTheme.muted,
                ),
              ),
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: GestureDetector(
                      onTap: () => setDialogState(() => adjustType = 'add'),
                      child: Container(
                        padding: const EdgeInsets.symmetric(vertical: 10),
                        decoration: BoxDecoration(
                          color: adjustType == 'add'
                              ? AppTheme.successContainer
                              : AppTheme.surfaceVariant,
                          borderRadius: BorderRadius.circular(8.0),
                          border: Border.all(
                            color: adjustType == 'add'
                                ? AppTheme.success
                                : AppTheme.outlineVariant,
                          ),
                        ),
                        child: Center(
                          child: Text(
                            '+ Add',
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 13,
                              fontWeight: FontWeight.w600,
                              color: adjustType == 'add'
                                  ? AppTheme.success
                                  : AppTheme.muted,
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: GestureDetector(
                      onTap: () => setDialogState(() => adjustType = 'remove'),
                      child: Container(
                        padding: const EdgeInsets.symmetric(vertical: 10),
                        decoration: BoxDecoration(
                          color: adjustType == 'remove'
                              ? AppTheme.errorContainer
                              : AppTheme.surfaceVariant,
                          borderRadius: BorderRadius.circular(8.0),
                          border: Border.all(
                            color: adjustType == 'remove'
                                ? AppTheme.error
                                : AppTheme.outlineVariant,
                          ),
                        ),
                        child: Center(
                          child: Text(
                            '− Remove',
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 13,
                              fontWeight: FontWeight.w600,
                              color: adjustType == 'remove'
                                  ? AppTheme.error
                                  : AppTheme.muted,
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              TextField(
                controller: controller,
                keyboardType: TextInputType.number,
                style: GoogleFonts.ibmPlexSans(fontSize: 14),
                decoration: InputDecoration(
                  hintText: 'Enter quantity',
                  hintStyle: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    color: AppTheme.muted,
                  ),
                  filled: true,
                  fillColor: AppTheme.surfaceVariant,
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8.0),
                    borderSide: const BorderSide(
                      color: AppTheme.outlineVariant,
                    ),
                  ),
                  enabledBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8.0),
                    borderSide: const BorderSide(
                      color: AppTheme.outlineVariant,
                    ),
                  ),
                  focusedBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(8.0),
                    borderSide: const BorderSide(
                      color: AppTheme.primary,
                      width: 2,
                    ),
                  ),
                  isDense: true,
                  contentPadding: const EdgeInsets.symmetric(
                    horizontal: 12,
                    vertical: 12,
                  ),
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
                  fontSize: 13,
                  color: AppTheme.muted,
                ),
              ),
            ),
            ElevatedButton(
              onPressed: () async {
                final qty = int.tryParse(controller.text) ?? 0;
                if (qty > 0) {
                  final itemId = int.parse(item.id);
                  final adjustment = adjustType == 'add' ? qty.toDouble() : -qty.toDouble();
                  
                  Navigator.pop(ctx);
                  
                  // Show loading
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(
                      content: Text('Adjusting inventory...', style: GoogleFonts.ibmPlexSans()),
                      duration: const Duration(seconds: 1),
                    ),
                  );
                  
                  // Call API
                  final itemsRepo = ref.read(itemsRepositoryProvider);
                  final success = await itemsRepo.adjustInventory(
                    itemId: itemId,
                    locationId: 1, // Default location
                    adjustment: adjustment,
                    comment: 'Mobile inventory adjustment',
                  );
                  
                  if (success) {
                    // Reload items to get updated quantities
                    await _loadItems();
                  }
                  
                  // Show success message
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: Text(
                          'Stock updated for ${item.name}',
                          style: GoogleFonts.ibmPlexSans(fontSize: 13),
                        ),
                        behavior: SnackBarBehavior.floating,
                        backgroundColor: AppTheme.success,
                        duration: const Duration(seconds: 2),
                      ),
                    );
                  }
                }
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: AppTheme.primary,
                padding: const EdgeInsets.symmetric(
                  horizontal: 20,
                  vertical: 10,
                ),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8.0),
                ),
              ),
              child: Text(
                'Confirm',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 13,
                  fontWeight: FontWeight.w600,
                  color: Colors.white,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showAddItemDialog(BuildContext context) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(
          'Add Item feature coming soon',
          style: GoogleFonts.ibmPlexSans(fontSize: 13),
        ),
        behavior: SnackBarBehavior.floating,
        duration: const Duration(seconds: 2),
      ),
    );
  }
}

// ─── Item Card ─────────────────────────────────────────────────────────────

class _ItemCard extends StatelessWidget {
  final _InventoryItem item;
  final String currencySymbol;
  final VoidCallback onAdjustStock;
  const _ItemCard({required this.item, required this.currencySymbol, required this.onAdjustStock});

  @override
  Widget build(BuildContext context) {
    final stockStatus = item.stock == 0
        ? _StockStatus.outOfStock
        : item.stock <= item.reorderPoint
        ? _StockStatus.low
        : _StockStatus.ok;

    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(12.0),
        border: Border.all(
          color: stockStatus == _StockStatus.outOfStock
              ? AppTheme.error.withAlpha(80)
              : stockStatus == _StockStatus.low
              ? AppTheme.warning.withAlpha(80)
              : AppTheme.outlineVariant,
          width: 1,
        ),
      ),
      child: Row(
        children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(8.0),
            child: Image.network(
              item.imageUrl,
              width: 52,
              height: 52,
              fit: BoxFit.cover,
              errorBuilder: (_, __, ___) => Container(
                width: 52,
                height: 52,
                color: AppTheme.surfaceVariant,
                child: const Icon(
                  Icons.inventory_2_outlined,
                  size: 24,
                  color: AppTheme.muted,
                ),
              ),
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
                        item.name,
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 13,
                          fontWeight: FontWeight.w700,
                          color: AppTheme.onSurface,
                        ),
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                    const SizedBox(width: 6),
                    _StockBadge(status: stockStatus, stock: item.stock),
                  ],
                ),
                if (item.sku != 'N/A' && item.sku.isNotEmpty) ...[
                  const SizedBox(height: 2),
                  Row(
                    children: [
                      Icon(
                        Icons.qr_code_scanner_rounded,
                        size: 12,
                        color: AppTheme.muted,
                      ),
                      const SizedBox(width: 4),
                      Text(
                        item.sku,
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 10,
                          color: AppTheme.muted,
                        ),
                      ),
                    ],
                  ),
                ],
                const SizedBox(height: 6),
                Row(
                  children: [
                    _InfoPill(
                      label: '$currencySymbol${item.price.toStringAsFixed(2)}',
                      color: AppTheme.primary,
                    ),
                    const SizedBox(width: 6),
                    _InfoPill(
                      label: '${item.stock} ${item.unit}(s)',
                      color: stockStatus == _StockStatus.outOfStock
                          ? AppTheme.error
                          : stockStatus == _StockStatus.low
                          ? AppTheme.warning
                          : AppTheme.success,
                    ),
                    const Spacer(),
                    GestureDetector(
                      onTap: onAdjustStock,
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 10,
                          vertical: 5,
                        ),
                        decoration: BoxDecoration(
                          color: AppTheme.primaryContainer,
                          borderRadius: BorderRadius.circular(6.0),
                        ),
                        child: Text(
                          'Adjust',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 11,
                            fontWeight: FontWeight.w600,
                            color: AppTheme.primary,
                          ),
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
    );
  }
}

class _StockBadge extends StatelessWidget {
  final _StockStatus status;
  final int stock;
  const _StockBadge({required this.status, required this.stock});

  @override
  Widget build(BuildContext context) {
    final color = status == _StockStatus.outOfStock
        ? AppTheme.error
        : status == _StockStatus.low
        ? AppTheme.warning
        : AppTheme.success;
    final bgColor = status == _StockStatus.outOfStock
        ? AppTheme.errorContainer
        : status == _StockStatus.low
        ? AppTheme.warningContainer
        : AppTheme.successContainer;
    final label = status == _StockStatus.outOfStock
        ? 'Out of Stock'
        : status == _StockStatus.low
        ? 'Low Stock'
        : 'In Stock';

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
      decoration: BoxDecoration(
        color: bgColor,
        borderRadius: BorderRadius.circular(20.0),
      ),
      child: Text(
        label,
        style: GoogleFonts.ibmPlexSans(
          fontSize: 9,
          fontWeight: FontWeight.w700,
          color: color,
        ),
      ),
    );
  }
}

class _InfoPill extends StatelessWidget {
  final String label;
  final Color color;
  const _InfoPill({required this.label, required this.color});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 3),
      decoration: BoxDecoration(
        color: color.withAlpha(20),
        borderRadius: BorderRadius.circular(6.0),
      ),
      child: Text(
        label,
        style: GoogleFonts.ibmPlexSans(
          fontSize: 11,
          fontWeight: FontWeight.w600,
          color: color,
        ),
      ),
    );
  }
}

class _AlertSummaryCard extends StatelessWidget {
  final String label;
  final int count;
  final Color color;
  final Color containerColor;
  final IconData icon;
  const _AlertSummaryCard({
    required this.label,
    required this.count,
    required this.color,
    required this.containerColor,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(12.0),
        border: Border.all(color: color.withAlpha(60)),
      ),
      child: Row(
        children: [
          Container(
            width: 38,
            height: 38,
            decoration: BoxDecoration(
              color: containerColor,
              borderRadius: BorderRadius.circular(10.0),
            ),
            child: Icon(icon, size: 20, color: color),
          ),
          const SizedBox(width: 10),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                count.toString(),
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 22,
                  fontWeight: FontWeight.w800,
                  color: color,
                ),
              ),
              Text(
                label,
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 11,
                  color: AppTheme.muted,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _SectionHeader extends StatelessWidget {
  final String title;
  final Color color;
  final IconData icon;
  const _SectionHeader({
    required this.title,
    required this.color,
    required this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Icon(icon, size: 16, color: color),
        const SizedBox(width: 6),
        Text(
          title,
          style: GoogleFonts.ibmPlexSans(
            fontSize: 13,
            fontWeight: FontWeight.w700,
            color: color,
          ),
        ),
      ],
    );
  }
}

// ─── Data Classes ──────────────────────────────────────────────────────────

enum _StockStatus { ok, low, outOfStock }

class _InventoryItem {
  final String id;
  final String name;
  final String sku;
  final String category;
  final double price;
  final double cost;
  final int stock;
  final int reorderPoint;
  final String unit;
  final String imageUrl;

  const _InventoryItem({
    required this.id,
    required this.name,
    required this.sku,
    required this.category,
    required this.price,
    required this.cost,
    required this.stock,
    required this.reorderPoint,
    required this.unit,
    required this.imageUrl,
  });

  _InventoryItem copyWith({int? stock}) {
    return _InventoryItem(
      id: id,
      name: name,
      sku: sku,
      category: category,
      price: price,
      cost: cost,
      stock: stock ?? this.stock,
      reorderPoint: reorderPoint,
      unit: unit,
      imageUrl: imageUrl,
    );
  }
}
