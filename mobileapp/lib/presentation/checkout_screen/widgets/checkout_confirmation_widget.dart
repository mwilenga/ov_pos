import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../routes/app_routes.dart';
import '../../../theme/app_theme.dart';
import '../../../core/utils/currency_formatter.dart';
import '../checkout_screen.dart';

class CheckoutConfirmationWidget extends StatefulWidget {
  final String transactionId;
  final double grandTotal;
  final List<PaymentRecord> payments;
  final double changeAmount;
  final VoidCallback onNewTransaction;
  final List<dynamic> cartItems;
  final double subtotal;
  final double taxAmount;
  final double totalDiscount;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;

  const CheckoutConfirmationWidget({
    super.key,
    required this.transactionId,
    required this.grandTotal,
    required this.payments,
    required this.changeAmount,
    required this.onNewTransaction,
    this.cartItems = const [],
    this.subtotal = 0.0,
    this.taxAmount = 0.0,
    this.totalDiscount = 0.0,
    this.currencySymbol = '₱',
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  State<CheckoutConfirmationWidget> createState() =>
      _CheckoutConfirmationWidgetState();
}

class _CheckoutConfirmationWidgetState extends State<CheckoutConfirmationWidget>
    with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _checkScale;
  late Animation<double> _contentFade;
  late Animation<Offset> _contentSlide;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 800),
    );
    _checkScale = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(
        parent: _controller,
        curve: const Interval(0.0, 0.5, curve: Curves.elasticOut),
      ),
    );
    _contentFade = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(
        parent: _controller,
        curve: const Interval(0.4, 0.8, curve: Curves.easeOut),
      ),
    );
    _contentSlide = Tween<Offset>(begin: const Offset(0, 0.2), end: Offset.zero)
        .animate(
          CurvedAnimation(
            parent: _controller,
            curve: const Interval(0.4, 1.0, curve: Curves.easeOutCubic),
          ),
        );
    _controller.forward();
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  String get _primaryPaymentLabel => widget.payments.isNotEmpty ? widget.payments.first.method : 'Cash';
  
  String get _formattedTransactionId {
    if (widget.transactionId.startsWith('TXN-')) {
      final numericPart = widget.transactionId.replaceAll('TXN-', '');
      return 'POS $numericPart';
    }
    return widget.transactionId;
  }

  @override
  Widget build(BuildContext context) {
    final now = DateTime.now();
    final timeStr =
        '${now.hour.toString().padLeft(2, '0')}:${now.minute.toString().padLeft(2, '0')}';
    final dateStr =
        '${now.month.toString().padLeft(2, '0')}/${now.day.toString().padLeft(2, '0')}/${now.year}';

    return Center(
      child: SingleChildScrollView(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            // Success check animation
            ScaleTransition(
              scale: _checkScale,
              child: Container(
                width: 96,
                height: 96,
                decoration: BoxDecoration(
                  color: AppTheme.successContainer,
                  shape: BoxShape.circle,
                  border: Border.all(
                    color: AppTheme.success.withAlpha(77),
                    width: 3,
                  ),
                ),
                child: const Icon(
                  Icons.check_rounded,
                  size: 52,
                  color: AppTheme.success,
                ),
              ),
            ),
            const SizedBox(height: 20),

            FadeTransition(
              opacity: _contentFade,
              child: SlideTransition(
                position: _contentSlide,
                child: Column(
                  children: [
                    Text(
                      'Sale Complete!',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 26,
                        fontWeight: FontWeight.w700,
                        color: AppTheme.onSurface,
                      ),
                    ),
                    const SizedBox(height: 6),
                    Text(
                      'Transaction processed successfully',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 14,
                        color: AppTheme.muted,
                      ),
                    ),
                    const SizedBox(height: 28),

                    // Transaction receipt card
                    Container(
                      width: double.infinity,
                      constraints: const BoxConstraints(maxWidth: 420),
                      decoration: BoxDecoration(
                        color: AppTheme.surface,
                        borderRadius: BorderRadius.circular(16),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withAlpha(18),
                            blurRadius: 16,
                            offset: const Offset(0, 6),
                          ),
                        ],
                      ),
                      child: Column(
                        children: [
                          // Receipt header
                          Container(
                            width: double.infinity,
                            padding: const EdgeInsets.all(16),
                            decoration: const BoxDecoration(
                              color: AppTheme.primaryContainer,
                              borderRadius: BorderRadius.vertical(
                                top: Radius.circular(16),
                              ),
                            ),
                            child: Row(
                              children: [
                                const Icon(
                                  Icons.receipt_long_rounded,
                                  size: 20,
                                  color: AppTheme.primary,
                                ),
                                const SizedBox(width: 8),
                                Text(
                                  'Transaction Receipt',
                                  style: GoogleFonts.ibmPlexSans(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w700,
                                    color: AppTheme.primary,
                                  ),
                                ),
                              ],
                            ),
                          ),
                          // Receipt details
                          Padding(
                            padding: const EdgeInsets.all(16),
                            child: Column(
                              children: [
                                _ReceiptRow(
                                  label: 'Transaction ID',
                                  value: _formattedTransactionId,
                                  isMonospace: true,
                                  isBold: true,
                                ),
                                const SizedBox(height: 10),
                                _ReceiptRow(label: 'Date', value: dateStr),
                                const SizedBox(height: 8),
                                _ReceiptRow(label: 'Time', value: timeStr),
                                const SizedBox(height: 8),
                                _ReceiptRow(
                                  label: 'Payment',
                                  value: _primaryPaymentLabel,
                                ),
                                const Padding(
                                  padding: EdgeInsets.symmetric(vertical: 12),
                                  child: Divider(
                                    height: 1,
                                    color: AppTheme.outlineVariant,
                                  ),
                                ),
                                _ReceiptRow(
                                  label: 'Total Charged',
                                  value: formatCurrency(widget.grandTotal, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals),
                                  isMonospace: true,
                                  isBold: true,
                                  valueColor: AppTheme.primary,
                                ),
                                if (widget.changeAmount > 0) ...[
                                  const SizedBox(height: 8),
                                  _ReceiptRow(
                                    label: 'Change Given',
                                    value: formatCurrency(widget.changeAmount, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals),
                                    isMonospace: true,
                                    isBold: true,
                                    valueColor: AppTheme.success,
                                  ),
                                ],
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 24),

                    // Action buttons
                    Row(
                      children: [
                        Expanded(
                          child: OutlinedButton.icon(
                            onPressed: () {
                              Navigator.pushNamed(
                                context,
                                AppRoutes.receiptScreen,
                                arguments: {
                                  'transactionId': widget.transactionId,
                                  'cartItems': widget.cartItems,
                                  'subtotal': widget.subtotal,
                                  'taxAmount': widget.taxAmount,
                                  'totalDiscount': widget.totalDiscount,
                                  'grandTotal': widget.grandTotal,
                                  'payments': widget.payments,
                                  'dateTime': DateTime.now(),
                                },
                              );
                            },
                            icon: const Icon(Icons.print_outlined, size: 18),
                            label: Text(
                              'Print Receipt',
                              style: GoogleFonts.ibmPlexSans(
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                            style: OutlinedButton.styleFrom(
                              padding: const EdgeInsets.symmetric(vertical: 13),
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(10),
                              ),
                            ),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: FilledButton.icon(
                            onPressed: widget.onNewTransaction,
                            icon: const Icon(
                              Icons.add_shopping_cart_rounded,
                              size: 18,
                            ),
                            label: Text(
                              'New Sale',
                              style: GoogleFonts.ibmPlexSans(
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                            style: FilledButton.styleFrom(
                              padding: const EdgeInsets.symmetric(vertical: 13),
                              backgroundColor: AppTheme.secondary,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(10),
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    SizedBox(
                      width: double.infinity,
                      child: TextButton.icon(
                        onPressed: () {
                          Navigator.pushNamed(context, AppRoutes.receiptsScreen);
                        },
                        icon: const Icon(
                          Icons.history_rounded,
                          size: 16,
                          color: AppTheme.muted,
                        ),
                        label: Text(
                          'View Transaction History',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 13,
                            color: AppTheme.muted,
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _ReceiptRow extends StatelessWidget {
  final String label;
  final String value;
  final bool isMonospace;
  final bool isBold;
  final Color? valueColor;

  const _ReceiptRow({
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
          style: GoogleFonts.ibmPlexSans(
            fontSize: 13,
            color: AppTheme.muted,
            fontWeight: FontWeight.w400,
          ),
        ),
        Text(
          value,
          style: isMonospace
              ? GoogleFonts.ibmPlexMono(
                  fontSize: isBold ? 15 : 13,
                  fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
                  color: valueColor ?? AppTheme.onSurface,
                  fontFeatures: const [FontFeature.tabularFigures()],
                )
              : GoogleFonts.ibmPlexSans(
                  fontSize: 13,
                  fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
                  color: valueColor ?? AppTheme.onSurface,
                ),
        ),
      ],
    );
  }
}
