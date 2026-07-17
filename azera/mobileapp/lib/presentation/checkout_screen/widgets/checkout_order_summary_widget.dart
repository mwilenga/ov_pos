import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../core/utils/currency_formatter.dart';
import '../../../presentation/sales_register_screen/sales_register_screen.dart';

class CheckoutOrderSummaryWidget extends StatelessWidget {
  final List<CartItem> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final double grandTotal;
  final String currencySymbol;
  final String taxLabel;
  final bool isExpanded;
  final VoidCallback onToggle;
  final bool forceExpanded;
  final int currencyDecimals;
  final bool useThousandsSeparator;

  const CheckoutOrderSummaryWidget({
    super.key,
    required this.cartItems,
    required this.subtotal,
    required this.taxAmount,
    required this.totalDiscount,
    required this.grandTotal,
    required this.currencySymbol,
    required this.taxLabel,
    required this.isExpanded,
    required this.onToggle,
    this.forceExpanded = false,
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  Widget build(BuildContext context) {
    final showExpanded = forceExpanded || isExpanded;

    return Container(
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withAlpha(15),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Header
          InkWell(
            onTap: forceExpanded ? null : onToggle,
            borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Row(
                children: [
                  Container(
                    width: 32,
                    height: 32,
                    decoration: BoxDecoration(
                      color: AppTheme.primaryContainer,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: const Icon(
                      Icons.list_alt_rounded,
                      size: 16,
                      color: AppTheme.primary,
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: Text(
                      'Order Summary',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 15,
                        fontWeight: FontWeight.w700,
                        color: AppTheme.onSurface,
                      ),
                    ),
                  ),
                  Text(
                    '${cartItems.fold(0, (s, i) => s + i.quantity)} items',
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 12,
                      color: AppTheme.muted,
                    ),
                  ),
                  if (!forceExpanded) ...[
                    const SizedBox(width: 6),
                    AnimatedRotation(
                      turns: showExpanded ? 0.5 : 0,
                      duration: const Duration(milliseconds: 200),
                      child: const Icon(
                        Icons.keyboard_arrow_down_rounded,
                        size: 20,
                        color: AppTheme.muted,
                      ),
                    ),
                  ],
                ],
              ),
            ),
          ),

          // Items list
          AnimatedCrossFade(
            firstChild: const SizedBox(height: 0),
            secondChild: Column(
              children: [
                const Divider(height: 1, color: AppTheme.outlineVariant),
                ...cartItems.map((item) => _SummaryItemRow(
                  item: item,
                  currencySymbol: currencySymbol,
                  currencyDecimals: currencyDecimals,
                  useThousandsSeparator: useThousandsSeparator,
                )),
                const Divider(height: 1, color: AppTheme.outlineVariant),
                // Totals
                Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    children: [
                      _SummaryTotalRow(
                        label: 'Subtotal',
                        value: subtotal,
                        currencySymbol: currencySymbol,
                        currencyDecimals: currencyDecimals,
                        useThousandsSeparator: useThousandsSeparator,
                        isBold: false,
                      ),
                      if (totalDiscount > 0) ...[
                        const SizedBox(height: 6),
                        _SummaryTotalRow(
                          label: 'Discount',
                          value: totalDiscount,
                          currencySymbol: currencySymbol,
                          currencyDecimals: currencyDecimals,
                          useThousandsSeparator: useThousandsSeparator,
                          isBold: false,
                          isNegative: true,
                        ),
                      ],
                      const SizedBox(height: 6),
                      _SummaryTotalRow(
                        label: taxLabel,
                        value: taxAmount,
                        currencySymbol: currencySymbol,
                        currencyDecimals: currencyDecimals,
                        useThousandsSeparator: useThousandsSeparator,
                        isBold: false,
                      ),
                      const Padding(
                        padding: EdgeInsets.symmetric(vertical: 10),
                        child: Divider(
                          height: 1,
                          color: AppTheme.outlineVariant,
                        ),
                      ),
                      _SummaryTotalRow(
                        label: 'Grand Total',
                        value: grandTotal,
                        currencySymbol: currencySymbol,
                        currencyDecimals: currencyDecimals,
                        useThousandsSeparator: useThousandsSeparator,
                        isBold: true,
                      ),
                    ],
                  ),
                ),
              ],
            ),
            crossFadeState: showExpanded
                ? CrossFadeState.showSecond
                : CrossFadeState.showFirst,
            duration: const Duration(milliseconds: 250),
          ),
        ],
      ),
    );
  }
}

class _SummaryItemRow extends StatelessWidget {
  final CartItem item;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  const _SummaryItemRow({
    required this.item,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 9),
      child: Row(
        children: [
          Container(
            width: 24,
            height: 24,
            decoration: BoxDecoration(
              color: AppTheme.primaryContainer,
              borderRadius: BorderRadius.circular(6),
            ),
            child: Center(
              child: Text(
                '${item.quantity}',
                style: GoogleFonts.ibmPlexMono(
                  fontSize: 11,
                  fontWeight: FontWeight.w700,
                  color: AppTheme.primary,
                ),
              ),
            ),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Text(
              item.product.name,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: GoogleFonts.ibmPlexSans(
                fontSize: 13,
                fontWeight: FontWeight.w500,
                color: AppTheme.onSurface,
              ),
            ),
          ),
          const SizedBox(width: 8),
          Text(
            formatCurrency(item.lineTotal, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals),
            style: GoogleFonts.ibmPlexMono(
              fontSize: 13,
              fontWeight: FontWeight.w600,
              color: AppTheme.primary,
              fontFeatures: const [FontFeature.tabularFigures()],
            ),
          ),
        ],
      ),
    );
  }
}

class _SummaryTotalRow extends StatelessWidget {
  final String label;
  final double value;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final bool isBold;
  final bool isNegative;

  const _SummaryTotalRow({
    required this.label,
    required this.value,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
    this.isBold = false,
    this.isNegative = false,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: GoogleFonts.ibmPlexSans(
            fontSize: isBold ? 15 : 13,
            fontWeight: isBold ? FontWeight.w700 : FontWeight.w400,
            color: isBold ? AppTheme.onSurface : AppTheme.muted,
          ),
        ),
        Text(
          '${isNegative ? '-' : ''}${formatCurrency(value, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals)}',
          style: GoogleFonts.ibmPlexMono(
            fontSize: isBold ? 18 : 13,
            fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
            color: isNegative
                ? AppTheme.success
                : isBold
                ? AppTheme.primary
                : AppTheme.onSurface,
            fontFeatures: const [FontFeature.tabularFigures()],
          ),
        ),
      ],
    );
  }
}
