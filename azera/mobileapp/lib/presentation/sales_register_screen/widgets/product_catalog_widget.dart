import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../core/utils/currency_formatter.dart';
import '../../../widgets/loading_skeleton_widget.dart';
import '../../../widgets/empty_state_widget.dart';
import '../../../data/repositories/config_repository.dart';
import '../sales_register_screen.dart';

class ProductCatalogWidget extends ConsumerStatefulWidget {
  final List<Product> products;
  final List<String> categories;
  final String selectedCategory;
  final String searchQuery;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final ValueChanged<String> onSearchChanged;
  final ValueChanged<String> onCategoryChanged;
  final ValueChanged<Product> onAddToCart;
  final List<CartItem> cartItems;

  const ProductCatalogWidget({
    super.key,
    required this.products,
    required this.categories,
    required this.selectedCategory,
    required this.searchQuery,
    required this.onSearchChanged,
    required this.onCategoryChanged,
    required this.currencySymbol,
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
    required this.onAddToCart,
    required this.cartItems,
  });

  @override
  ConsumerState<ProductCatalogWidget> createState() => _ProductCatalogWidgetState();
}

class _ProductCatalogWidgetState extends ConsumerState<ProductCatalogWidget> {
  bool _isLoading = false;
  final _searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _searchController.text = widget.searchQuery;
    _simulateInitialLoad();
  }

  void _simulateInitialLoad() async {
    // TODO: Replace with actual API call to CodeIgniter /api/products
    setState(() => _isLoading = true);
    await Future.delayed(const Duration(milliseconds: 600));
    if (mounted) setState(() => _isLoading = false);
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  int _cartQuantityFor(String productId) {
    final item = widget.cartItems
        .where((i) => i.product.id == productId)
        .firstOrNull;
    return item?.quantity ?? 0;
  }

  @override
  Widget build(BuildContext context) {
    final isTablet = MediaQuery.of(context).size.width >= 600;
    final crossAxisCount = isTablet ? 3 : 2;

    return Column(
      children: [
        // Search + filter bar
        Container(
          color: AppTheme.surface,
          padding: const EdgeInsets.fromLTRB(12, 12, 12, 0),
          child: Column(
            children: [
              // Search bar
              Container(
                height: 42,
                decoration: BoxDecoration(
                  color: AppTheme.surfaceVariant,
                  borderRadius: BorderRadius.circular(10),
                  border: Border.all(color: AppTheme.outlineVariant, width: 1),
                ),
                child: TextField(
                  controller: _searchController,
                  onChanged: widget.onSearchChanged,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 14,
                    color: AppTheme.onSurface,
                  ),
                  decoration: InputDecoration(
                    hintText: 'Search products or SKU...',
                    hintStyle: GoogleFonts.ibmPlexSans(
                      fontSize: 14,
                      color: AppTheme.muted,
                    ),
                    prefixIcon: const Icon(
                      Icons.search_rounded,
                      size: 20,
                      color: AppTheme.muted,
                    ),
                    suffixIcon: widget.searchQuery.isNotEmpty
                        ? IconButton(
                            icon: const Icon(
                              Icons.close_rounded,
                              size: 18,
                              color: AppTheme.muted,
                            ),
                            onPressed: () {
                              _searchController.clear();
                              widget.onSearchChanged('');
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
              const SizedBox(height: 10),
              // Category chips
              SizedBox(
                height: 34,
                child: ListView.separated(
                  scrollDirection: Axis.horizontal,
                  padding: EdgeInsets.zero,
                  itemCount: widget.categories.length,
                  separatorBuilder: (_, __) => const SizedBox(width: 6),
                  itemBuilder: (context, index) {
                    final cat = widget.categories[index];
                    final isSelected = cat == widget.selectedCategory;
                    return GestureDetector(
                      onTap: () => widget.onCategoryChanged(cat),
                      child: AnimatedContainer(
                        duration: const Duration(milliseconds: 150),
                        padding: const EdgeInsets.symmetric(
                          horizontal: 14,
                          vertical: 6,
                        ),
                        decoration: BoxDecoration(
                          color: isSelected
                              ? AppTheme.primary
                              : AppTheme.surfaceVariant,
                          borderRadius: BorderRadius.circular(100),
                          border: Border.all(
                            color: isSelected
                                ? AppTheme.primary
                                : AppTheme.outlineVariant,
                            width: 1,
                          ),
                        ),
                        child: Text(
                          cat,
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            color: isSelected
                                ? Colors.white
                                : AppTheme.onSurfaceVariant,
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(height: 10),
            ],
          ),
        ),
        Container(height: 1, color: AppTheme.outlineVariant),
        // Product grid
        Expanded(
          child: _isLoading
              ? GridView.builder(
                  padding: const EdgeInsets.all(12),
                  gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: crossAxisCount,
                    crossAxisSpacing: 10,
                    mainAxisSpacing: 10,
                    childAspectRatio: 0.75,
                  ),
                  itemCount: crossAxisCount * 3,
                  itemBuilder: (_, __) => const ProductCardSkeletonWidget(),
                )
              : widget.products.isEmpty
              ? EmptyStateWidget(
                  icon: Icons.inventory_2_outlined,
                  title: 'No products found',
                  description:
                      'Try adjusting your search or category filter to find what you\'re looking for.',
                )
              : GridView.builder(
                  padding: const EdgeInsets.all(12),
                  gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: crossAxisCount,
                    crossAxisSpacing: 10,
                    mainAxisSpacing: 10,
                    childAspectRatio: 1.0,
                  ),
                  itemCount: widget.products.length,
                  itemBuilder: (context, index) {
                    final product = widget.products[index];
                    final inCartQty = _cartQuantityFor(product.id);
                    return _ProductCard(
                      product: product,
                      inCartQty: inCartQty,
                      onTap: () => widget.onAddToCart(product),
                      currencySymbol: widget.currencySymbol,
                      currencyDecimals: widget.currencyDecimals,
                      useThousandsSeparator: widget.useThousandsSeparator,
                    );
                  },
                ),
        ),
      ],
    );
  }
}

class _ProductCard extends StatefulWidget {
  final Product product;
  final int inCartQty;
  final VoidCallback onTap;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;

  const _ProductCard({
    required this.product,
    required this.inCartQty,
    required this.onTap,
    required this.currencySymbol,
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  State<_ProductCard> createState() => _ProductCardState();
}

class _ProductCardState extends State<_ProductCard>
    with SingleTickerProviderStateMixin {
  late AnimationController _tapController;
  late Animation<double> _scaleAnimation;

  @override
  void initState() {
    super.initState();
    _tapController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 120),
      reverseDuration: const Duration(milliseconds: 100),
    );
    _scaleAnimation = Tween<double>(begin: 1.0, end: 0.96).animate(
      CurvedAnimation(parent: _tapController, curve: Curves.easeOutCubic),
    );
  }

  @override
  void dispose() {
    _tapController.dispose();
    super.dispose();
  }

  BadgeInfo get _stockBadge {
    if (widget.product.isService) {
      return BadgeInfo('Service', AppTheme.infoContainer, AppTheme.info);
    }
    if (widget.product.stockQty == 0) {
      return BadgeInfo('Out of Stock', AppTheme.errorContainer, AppTheme.error);
    } else if (widget.product.stockQty <= 5) {
      return BadgeInfo(
        'Low: ${widget.product.stockQty}',
        AppTheme.warningContainer,
        AppTheme.warning,
      );
    }
    return BadgeInfo('In Stock', AppTheme.successContainer, AppTheme.success);
  }

  @override
  Widget build(BuildContext context) {
    final isOutOfStock = widget.product.isPhysicalItem && widget.product.stockQty == 0;

    return GestureDetector(
      onTapDown: (_) {
        if (!isOutOfStock) _tapController.forward();
      },
      onTapUp: (_) {
        _tapController.reverse();
        if (!isOutOfStock) widget.onTap();
      },
      onTapCancel: () => _tapController.reverse(),
      child: ScaleTransition(
        scale: _scaleAnimation,
        child: Container(
          decoration: BoxDecoration(
            color: AppTheme.surface,
            borderRadius: BorderRadius.circular(12),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withAlpha(15),
                blurRadius: 10,
                offset: const Offset(0, 3),
              ),
            ],
            border: widget.inCartQty > 0
                ? Border.all(color: AppTheme.primary, width: 2)
                : isOutOfStock
                ? Border.all(color: AppTheme.outlineVariant, width: 1)
                : null,
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Product image
              ClipRRect(
                borderRadius: const BorderRadius.vertical(
                  top: Radius.circular(11),
                ),
                child: Stack(
                  children: [
                    SizedBox(
                      height: 65,
                      width: double.infinity,
                      child: widget.product.imageUrl.isNotEmpty
                          ? Image.network(
                              widget.product.imageUrl,
                              height: 65,
                              fit: BoxFit.cover,
                              errorBuilder: (_, __, ___) => Container(
                                height: 65,
                                color: AppTheme.surfaceVariant,
                                child: const Icon(
                                  Icons.inventory_2_outlined,
                                  size: 28,
                                  color: AppTheme.muted,
                                ),
                              ),
                            )
                          : Container(
                              height: 65,
                              color: AppTheme.surfaceVariant,
                              child: const Icon(
                                Icons.inventory_2_outlined,
                                size: 28,
                                color: AppTheme.muted,
                              ),
                            ),
                    ),
                    if (isOutOfStock)
                      Container(
                        height: 65,
                        color: Colors.black.withAlpha(115),
                        child: Center(
                          child: Text(
                            'OUT OF\nSTOCK',
                            textAlign: TextAlign.center,
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 11,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                              letterSpacing: 0.5,
                            ),
                          ),
                        ),
                      ),
                    // In-cart badge
                    if (widget.inCartQty > 0)
                      Positioned(
                        top: 6,
                        right: 6,
                        child: Container(
                          width: 24,
                          height: 24,
                          decoration: const BoxDecoration(
                            color: AppTheme.primary,
                            shape: BoxShape.circle,
                          ),
                          child: Center(
                            child: Text(
                              '${widget.inCartQty}',
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 11,
                                fontWeight: FontWeight.w700,
                                color: Colors.white,
                              ),
                            ),
                          ),
                        ),
                      ),
                  ],
                ),
              ),
              // Product info
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(8, 7, 8, 7),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        widget.product.name,
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: isOutOfStock
                              ? AppTheme.muted
                              : AppTheme.onSurface,
                          height: 1.3,
                        ),
                      ),
                      const SizedBox(height: 3),
                      Text(
                        widget.product.sku,
                        style: GoogleFonts.ibmPlexMono(
                          fontSize: 10,
                          color: AppTheme.muted,
                        ),
                      ),
                      const Spacer(),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            formatCurrency(widget.product.price, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals),
                            style: GoogleFonts.ibmPlexMono(
                              fontSize: 14,
                              fontWeight: FontWeight.w700,
                              color: isOutOfStock
                                  ? AppTheme.muted
                                  : AppTheme.primary,
                              fontFeatures: const [
                                FontFeature.tabularFigures(),
                              ],
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 5,
                              vertical: 2,
                            ),
                            decoration: BoxDecoration(
                              color: _stockBadge.bgColor,
                              borderRadius: BorderRadius.circular(4),
                            ),
                            child: Text(
                              _stockBadge.label,
                              style: GoogleFonts.ibmPlexSans(
                                fontSize: 9,
                                fontWeight: FontWeight.w600,
                                color: _stockBadge.textColor,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class BadgeInfo {
  final String label;
  final Color bgColor;
  final Color textColor;
  BadgeInfo(this.label, this.bgColor, this.textColor);
}
