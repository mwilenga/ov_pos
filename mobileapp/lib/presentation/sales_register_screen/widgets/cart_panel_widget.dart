import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../core/utils/currency_formatter.dart';
import '../../../widgets/empty_state_widget.dart';
import '../../../data/repositories/config_repository.dart';
import '../sales_register_screen.dart';

class CartPanelWidget extends ConsumerStatefulWidget {
  final List<CartItem> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String taxLabel;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final ValueChanged<String> onRemoveFromCart;
  final void Function(String, int) onUpdateQuantity;
  final VoidCallback onProceedToCheckout;
  final VoidCallback onSuspendSale;

  const CartPanelWidget({
    super.key,
    required this.cartItems,
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.taxLabel,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.onRemoveFromCart,
    required this.onUpdateQuantity,
    required this.onProceedToCheckout,
    required this.onSuspendSale,
  });

  @override
  ConsumerState<CartPanelWidget> createState() => _CartPanelWidgetState();
}

class _CartPanelWidgetState extends ConsumerState<CartPanelWidget> {
  String _currencySymbol = '₱';

  @override
  void initState() {
    super.initState();
    _loadCurrency();
  }

  Future<void> _loadCurrency() async {
    final configRepo = ref.read(configRepositoryProvider);
    final symbol = await configRepo.getConfig('currency_symbol');
    if (symbol != null && symbol.isNotEmpty && mounted) {
      setState(() => _currencySymbol = symbol);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      color: AppTheme.surface,
      child: Column(
        children: [
          // Cart header
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            decoration: const BoxDecoration(
              color: AppTheme.surface,
              border: Border(
                bottom: BorderSide(color: AppTheme.outlineVariant, width: 1),
              ),
            ),
            child: Row(
              children: [
                const Icon(
                  Icons.receipt_long_rounded,
                  size: 18,
                  color: AppTheme.primary,
                ),
                const SizedBox(width: 8),
                Text(
                  'Current Transaction',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.onSurface,
                  ),
                ),
                const Spacer(),
                if (widget.cartItems.isNotEmpty)
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 8,
                      vertical: 3,
                    ),
                    decoration: BoxDecoration(
                      color: AppTheme.primaryContainer,
                      borderRadius: BorderRadius.circular(100),
                    ),
                    child: Text(
                      formatCurrency(widget.subtotal, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals),
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 11,
                        fontWeight: FontWeight.w600,
                        color: AppTheme.primary,
                      ),
                    ),
                  ),
              ],
            ),
          ),

          // Cart items list
          Expanded(
            child: widget.cartItems.isEmpty
                ? EmptyStateWidget(
                    icon: Icons.shopping_cart_outlined,
                    title: 'Cart is empty',
                    description:
                        'Tap a product from the catalog to add it to this transaction.',
                  )
                : ListView.separated(
                    padding: const EdgeInsets.symmetric(vertical: 4),
                    itemCount: widget.cartItems.length,
                    separatorBuilder: (_, __) =>
                        const Divider(height: 1, indent: 16, endIndent: 16),
                    itemBuilder: (context, index) {
                      final item = widget.cartItems[index];
                      return _CartItemRow(
                        item: item,
                        currencySymbol: _currencySymbol,
                        currencyDecimals: widget.currencyDecimals,
                        useThousandsSeparator: widget.useThousandsSeparator,
                        onRemove: () => widget.onRemoveFromCart(item.product.id),
                        onIncrease: () => widget.onUpdateQuantity(item.product.id, 1),
                        onDecrease: () => widget.onUpdateQuantity(item.product.id, -1),
                      );
                    },
                  ),
          ),

          // Totals + Checkout
          if (widget.cartItems.isNotEmpty)
            _CartTotalsWidget(
              subtotal: widget.subtotal,
              taxAmount: widget.taxAmount,
              totalDiscount: widget.totalDiscount,
              grandTotal: widget.grandTotal,
              taxLabel: widget.taxLabel,
              currencySymbol: _currencySymbol,
              currencyDecimals: widget.currencyDecimals,
              useThousandsSeparator: widget.useThousandsSeparator,
              onProceedToCheckout: widget.onProceedToCheckout,
              onSuspendSale: widget.onSuspendSale,
            ),
        ],
      ),
    );
  }
}

class _CartItemRow extends StatelessWidget {
  final CartItem item;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final VoidCallback onRemove;
  final VoidCallback onIncrease;
  final VoidCallback onDecrease;

  const _CartItemRow({
    required this.item,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.onRemove,
    required this.onIncrease,
    required this.onDecrease,
  });

  @override
  Widget build(BuildContext context) {
    return Dismissible(
      key: Key('cart-${item.product.id}'),
      direction: DismissDirection.endToStart,
      background: Container(
        alignment: Alignment.centerRight,
        padding: const EdgeInsets.only(right: 16),
        color: AppTheme.errorContainer,
        child: const Icon(
          Icons.delete_outline_rounded,
          color: AppTheme.error,
          size: 22,
        ),
      ),
      onDismissed: (_) => onRemove(),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
        child: Row(
          children: [
            // Product name, barcode, price
            Expanded(
              flex: 3,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    item.product.name,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 13,
                      fontWeight: FontWeight.w600,
                      color: AppTheme.onSurface,
                    ),
                  ),
                  if (item.product.sku.isNotEmpty) ...[
                    const SizedBox(height: 2),
                    Text(
                      item.product.sku,
                      style: GoogleFonts.ibmPlexMono(
                        fontSize: 10,
                        color: AppTheme.muted,
                      ),
                    ),
                  ],
                  const SizedBox(height: 2),
                  Text(
                    '${formatCurrency(item.product.price, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals)} each',
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 10,
                      color: AppTheme.muted,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 12),
            // Quantity controls - centered
            Container(
              height: 28,
              decoration: BoxDecoration(
                color: AppTheme.surfaceVariant,
                borderRadius: BorderRadius.circular(8),
                border: Border.all(color: AppTheme.outlineVariant, width: 1),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  _QtyButton(icon: Icons.remove_rounded, onTap: onDecrease),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 8),
                    child: Text(
                      '${item.quantity}',
                      style: GoogleFonts.ibmPlexMono(
                        fontSize: 13,
                        fontWeight: FontWeight.w700,
                        color: AppTheme.onSurface,
                        fontFeatures: const [FontFeature.tabularFigures()],
                      ),
                    ),
                  ),
                  _QtyButton(icon: Icons.add_rounded, onTap: onIncrease),
                ],
              ),
            ),
            const SizedBox(width: 12),
            // Line total - more space
            Expanded(
              flex: 2,
              child: Text(
                formatCurrency(item.lineTotal, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals),
                textAlign: TextAlign.right,
                style: GoogleFonts.ibmPlexMono(
                  fontSize: 13,
                  fontWeight: FontWeight.w700,
                  color: AppTheme.primary,
                  fontFeatures: const [FontFeature.tabularFigures()],
                ),
              ),
            ),
            const SizedBox(width: 8),
            // Remove button
            IconButton(
              icon: const Icon(
                Icons.close_rounded,
                size: 18,
                color: AppTheme.error,
              ),
              onPressed: onRemove,
              padding: const EdgeInsets.all(4),
              constraints: const BoxConstraints(
                minWidth: 28,
                minHeight: 28,
              ),
              splashRadius: 16,
              tooltip: 'Remove item',
            ),
          ],
        ),
      ),
    );
  }
}

class _QtyButton extends StatelessWidget {
  final IconData icon;
  final VoidCallback onTap;

  const _QtyButton({required this.icon, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(6),
      splashColor: AppTheme.primaryContainer,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 4),
        child: Icon(icon, size: 14, color: AppTheme.primary),
      ),
    );
  }
}

class _CartTotalsWidget extends StatelessWidget {
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String taxLabel;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final VoidCallback onProceedToCheckout;
  final VoidCallback onSuspendSale;

  const _CartTotalsWidget({
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.taxLabel,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.onProceedToCheckout,
    required this.onSuspendSale,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.fromLTRB(16, 12, 16, 16),
      decoration: const BoxDecoration(
        color: AppTheme.surface,
        border: Border(
          top: BorderSide(color: AppTheme.outlineVariant, width: 1),
        ),
      ),
      child: Column(
        children: [
          _TotalsRow(label: 'Subtotal', value: subtotal, currencySymbol: currencySymbol, currencyDecimals: currencyDecimals, useThousandsSeparator: useThousandsSeparator, isSmall: true),
          if (totalDiscount > 0) ...[
            const SizedBox(height: 4),
            _TotalsRow(
              label: 'Discount',
              value: -totalDiscount,
              currencySymbol: currencySymbol,
              currencyDecimals: currencyDecimals,
              useThousandsSeparator: useThousandsSeparator,
              isSmall: true,
              isNegative: true,
            ),
          ],
          const SizedBox(height: 4),
          _TotalsRow(label: taxLabel, value: taxAmount, currencySymbol: currencySymbol, currencyDecimals: currencyDecimals, useThousandsSeparator: useThousandsSeparator, isSmall: true),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 8),
            child: Divider(height: 1, color: AppTheme.outlineVariant),
          ),
          _TotalsRow(label: 'Total Due', value: grandTotal, currencySymbol: currencySymbol, currencyDecimals: currencyDecimals, useThousandsSeparator: useThousandsSeparator, isSmall: false),
          const SizedBox(height: 14),
          Row(
            children: [
              // Suspend Sale Button - Smaller, on the left
              Expanded(
                flex: 2,
                child: SizedBox(
                  height: 48,
                  child: OutlinedButton.icon(
                    onPressed: onSuspendSale,
                    icon: const Icon(Icons.pause_circle_outline_rounded, size: 18),
                    label: Text(
                      'Suspend',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 13,
                        fontWeight: FontWeight.w600,
                        color: AppTheme.warning,
                      ),
                    ),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: AppTheme.warning,
                      side: const BorderSide(color: AppTheme.warning, width: 1.5),
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 12),
              // Proceed to Checkout Button - Larger, on the right
              Expanded(
                flex: 3,
                child: SizedBox(
                  height: 48,
                  child: FilledButton.icon(
                    onPressed: onProceedToCheckout,
                    icon: const Icon(Icons.payment_rounded, size: 20),
                    label: Text(
                      'Proceed to Checkout',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 14,
                        fontWeight: FontWeight.w700,
                        color: Colors.white,
                      ),
                    ),
                    style: FilledButton.styleFrom(
                      backgroundColor: Colors.green,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _TotalsRow extends StatelessWidget {
  final String label;
  final double value;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final bool isSmall;
  final bool isNegative;

  const _TotalsRow({
    required this.label,
    required this.value,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    required this.isSmall,
    this.isNegative = false,
  });

  @override
  Widget build(BuildContext context) {
    final labelStyle = isSmall
        ? GoogleFonts.ibmPlexSans(
            fontSize: 12,
            fontWeight: FontWeight.w400,
            color: AppTheme.muted,
          )
        : GoogleFonts.ibmPlexSans(
            fontSize: 15,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          );
    final valueStyle = isSmall
        ? GoogleFonts.ibmPlexMono(
            fontSize: 12,
            fontWeight: FontWeight.w500,
            color: isNegative ? AppTheme.success : AppTheme.onSurface,
            fontFeatures: const [FontFeature.tabularFigures()],
          )
        : GoogleFonts.ibmPlexMono(
            fontSize: 20,
            fontWeight: FontWeight.w700,
            color: AppTheme.primary,
            fontFeatures: const [FontFeature.tabularFigures()],
          );

    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: labelStyle),
        Text(
          '${isNegative ? '-' : ''}${formatCurrency(value.abs(), currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals)}',
          style: valueStyle,
        ),
      ],
    );
  }
}
