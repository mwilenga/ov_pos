import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../core/utils/currency_formatter.dart';
import '../checkout_screen.dart';

class PaymentMethodWidget extends StatelessWidget {
  final TabController tabController;
  final PaymentMethod selectedMethod;
  final double grandTotal;
  final double cashTendered;
  final double changeAmount;
  final bool isProcessing;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final ValueChanged<double> onCashTenderedChanged;
  final VoidCallback onProcessPayment;

  const PaymentMethodWidget({
    super.key,
    required this.tabController,
    required this.selectedMethod,
    required this.grandTotal,
    required this.cashTendered,
    required this.changeAmount,
    required this.isProcessing,
    this.currencySymbol = '₱',
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
    required this.onCashTenderedChanged,
    required this.onProcessPayment,
  });

  @override
  Widget build(BuildContext context) {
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
          // Section header
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 0),
            child: Row(
              children: [
                Container(
                  width: 32,
                  height: 32,
                  decoration: BoxDecoration(
                    color: AppTheme.secondaryContainer,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Icon(
                    Icons.payments_outlined,
                    size: 16,
                    color: AppTheme.secondary,
                  ),
                ),
                const SizedBox(width: 10),
                Text(
                  'Payment Method',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 15,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.onSurface,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Payment method tabs
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: Container(
              height: 40,
              decoration: BoxDecoration(
                color: AppTheme.surfaceVariant,
                borderRadius: BorderRadius.circular(10),
              ),
              child: TabBar(
                controller: tabController,
                indicator: BoxDecoration(
                  color: AppTheme.primary,
                  borderRadius: BorderRadius.circular(8),
                ),
                indicatorSize: TabBarIndicatorSize.tab,
                dividerColor: Colors.transparent,
                labelColor: Colors.white,
                unselectedLabelColor: AppTheme.muted,
                labelStyle: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                ),
                unselectedLabelStyle: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  fontWeight: FontWeight.w400,
                ),
                tabs: const [
                  Tab(text: 'Cash'),
                  Tab(text: 'Card'),
                  Tab(text: 'Split'),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),

          // Tab content
          SizedBox(
            height: 280,
            child: TabBarView(
              controller: tabController,
              children: [
                _CashPaymentTab(
                  grandTotal: grandTotal,
                  cashTendered: cashTendered,
                  changeAmount: changeAmount,
                  onCashTenderedChanged: onCashTenderedChanged,
                  currencySymbol: currencySymbol,
                  currencyDecimals: currencyDecimals,
                  useThousandsSeparator: useThousandsSeparator,
                ),
                _CardPaymentTab(
                  grandTotal: grandTotal,
                  currencySymbol: currencySymbol,
                  currencyDecimals: currencyDecimals,
                  useThousandsSeparator: useThousandsSeparator,
                ),
                _SplitPaymentTab(
                  grandTotal: grandTotal,
                  currencySymbol: currencySymbol,
                  currencyDecimals: currencyDecimals,
                  useThousandsSeparator: useThousandsSeparator,
                ),
              ],
            ),
          ),

          // Confirm Sale button
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 8, 16, 16),
            child: _ConfirmSaleButton(
              selectedMethod: selectedMethod,
              grandTotal: grandTotal,
              cashTendered: cashTendered,
              isProcessing: isProcessing,
              currencySymbol: currencySymbol,
              currencyDecimals: currencyDecimals,
              useThousandsSeparator: useThousandsSeparator,
              onProcessPayment: onProcessPayment,
            ),
          ),
        ],
      ),
    );
  }
}

class _CashPaymentTab extends StatefulWidget {
  final double grandTotal;
  final double cashTendered;
  final double changeAmount;
  final ValueChanged<double> onCashTenderedChanged;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;

  const _CashPaymentTab({
    required this.grandTotal,
    required this.cashTendered,
    required this.changeAmount,
    required this.onCashTenderedChanged,
    this.currencySymbol = '₱',
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  State<_CashPaymentTab> createState() => _CashPaymentTabState();
}

class _CashPaymentTabState extends State<_CashPaymentTab> {
  String _displayValue = '0.00';

  @override
  void initState() {
    super.initState();
    if (widget.cashTendered > 0) {
      _displayValue = widget.cashTendered.toStringAsFixed(2);
    }
  }

  void _onNumpadTap(String value) {
    setState(() {
      if (value == 'C') {
        _displayValue = '0.00';
        widget.onCashTenderedChanged(0.0);
        return;
      }
      if (value == '⌫') {
        if (_displayValue.length > 1) {
          _displayValue = _displayValue.substring(0, _displayValue.length - 1);
        } else {
          _displayValue = '0';
        }
      } else if (value == '.') {
        if (!_displayValue.contains('.')) {
          _displayValue = '$_displayValue.';
        }
      } else {
        if (_displayValue == '0' || _displayValue == '0.00') {
          _displayValue = value;
        } else {
          // Limit decimal places to 2
          if (_displayValue.contains('.')) {
            final parts = _displayValue.split('.');
            if (parts[1].length < 2) {
              _displayValue = '$_displayValue$value';
            }
          } else {
            _displayValue = '$_displayValue$value';
          }
        }
      }
      final parsed = double.tryParse(_displayValue) ?? 0.0;
      widget.onCashTenderedChanged(parsed);
    });
  }

  void _onQuickAmount(double amount) {
    setState(() {
      _displayValue = amount.toStringAsFixed(2);
      widget.onCashTenderedChanged(amount);
    });
  }

  List<double> get _quickAmounts {
    final gt = widget.grandTotal;
    final rounded = (gt / 5).ceil() * 5.0;
    return [
      gt,
      rounded,
      rounded + 5,
      rounded + 10,
    ].where((a) => a >= gt).toSet().toList()..sort();
  }

  @override
  Widget build(BuildContext context) {
    final tendered = double.tryParse(_displayValue) ?? 0.0;
    final change = (tendered - widget.grandTotal).clamp(0.0, double.infinity);
    final isInsufficient = tendered > 0 && tendered < widget.grandTotal;

    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 0, 16, 0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Amount display
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            decoration: BoxDecoration(
              color: AppTheme.surfaceVariant,
              borderRadius: BorderRadius.circular(12),
              border: Border.all(
                color: isInsufficient
                    ? AppTheme.error
                    : tendered >= widget.grandTotal
                    ? AppTheme.success
                    : AppTheme.outlineVariant,
                width: 1.5,
              ),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Cash Tendered',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 12,
                    color: AppTheme.muted,
                    fontWeight: FontWeight.w500,
                  ),
                ),
                Text(
                  '\$$_displayValue',
                  style: GoogleFonts.ibmPlexMono(
                    fontSize: 22,
                    fontWeight: FontWeight.w700,
                    color: isInsufficient
                        ? AppTheme.error
                        : tendered >= widget.grandTotal
                        ? AppTheme.success
                        : AppTheme.onSurface,
                    fontFeatures: const [FontFeature.tabularFigures()],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 10),

          // Change due
          AnimatedContainer(
            duration: const Duration(milliseconds: 200),
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
            decoration: BoxDecoration(
              color: change > 0
                  ? AppTheme.successContainer
                  : AppTheme.surfaceVariant,
              borderRadius: BorderRadius.circular(10),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Change Due',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    fontWeight: FontWeight.w600,
                    color: change > 0 ? AppTheme.success : AppTheme.muted,
                  ),
                ),
                Text(
                  formatCurrency(change, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals),
                  style: GoogleFonts.ibmPlexMono(
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                    color: change > 0 ? AppTheme.success : AppTheme.muted,
                    fontFeatures: const [FontFeature.tabularFigures()],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 10),

          // Quick amount buttons
          SizedBox(
            height: 36,
            child: ListView.separated(
              scrollDirection: Axis.horizontal,
              itemCount: _quickAmounts.length,
              separatorBuilder: (_, __) => const SizedBox(width: 8),
              itemBuilder: (context, index) {
                final amount = _quickAmounts[index];
                final isExact = amount == widget.grandTotal;
                return GestureDetector(
                  onTap: () => _onQuickAmount(amount),
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 14,
                      vertical: 8,
                    ),
                    decoration: BoxDecoration(
                      color: isExact
                          ? AppTheme.primary
                          : AppTheme.primaryContainer,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Text(
                      isExact
                          ? 'Exact ${formatCurrency(amount, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals)}'
                          : formatCurrency(amount, widget.currencySymbol, useThousands: false, decimals: 0),
                      style: GoogleFonts.ibmPlexMono(
                        fontSize: 12,
                        fontWeight: FontWeight.w600,
                        color: isExact ? Colors.white : AppTheme.primary,
                      ),
                    ),
                  ),
                );
              },
            ),
          ),
          const SizedBox(height: 12),

          // Numpad
          _NumpadWidget(onTap: _onNumpadTap),
          const SizedBox(height: 8),
        ],
      ),
    );
  }
}

class _NumpadWidget extends StatelessWidget {
  final ValueChanged<String> onTap;

  const _NumpadWidget({required this.onTap});

  static const List<String> _keys = [
    '7',
    '8',
    '9',
    '4',
    '5',
    '6',
    '1',
    '2',
    '3',
    '.',
    '0',
    '⌫',
  ];

  @override
  Widget build(BuildContext context) {
    return GridView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 3,
        crossAxisSpacing: 8,
        mainAxisSpacing: 8,
        childAspectRatio: 2.2,
      ),
      itemCount: _keys.length,
      itemBuilder: (context, index) {
        final key = _keys[index];
        return _NumpadKey(
          label: key,
          onTap: () => onTap(key),
          isBackspace: key == '⌫',
        );
      },
    );
  }
}

class _NumpadKey extends StatefulWidget {
  final String label;
  final VoidCallback onTap;
  final bool isBackspace;

  const _NumpadKey({
    required this.label,
    required this.onTap,
    this.isBackspace = false,
  });

  @override
  State<_NumpadKey> createState() => _NumpadKeyState();
}

class _NumpadKeyState extends State<_NumpadKey>
    with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _scale;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 80),
      reverseDuration: const Duration(milliseconds: 100),
    );
    _scale = Tween<double>(
      begin: 1.0,
      end: 0.94,
    ).animate(CurvedAnimation(parent: _controller, curve: Curves.easeOutCubic));
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTapDown: (_) => _controller.forward(),
      onTapUp: (_) {
        _controller.reverse();
        widget.onTap();
      },
      onTapCancel: () => _controller.reverse(),
      child: ScaleTransition(
        scale: _scale,
        child: Container(
          decoration: BoxDecoration(
            color: widget.isBackspace
                ? AppTheme.errorContainer
                : AppTheme.surfaceVariant,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: AppTheme.outlineVariant, width: 1),
          ),
          child: Center(
            child: widget.isBackspace
                ? const Icon(
                    Icons.backspace_outlined,
                    size: 18,
                    color: AppTheme.error,
                  )
                : Text(
                    widget.label,
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 18,
                      fontWeight: FontWeight.w600,
                      color: AppTheme.onSurface,
                    ),
                  ),
          ),
        ),
      ),
    );
  }
}

class _CardPaymentTab extends StatelessWidget {
  final double grandTotal;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  const _CardPaymentTab({
    required this.grandTotal,
    this.currencySymbol = '₱',
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 0, 16, 8),
      child: Column(
        children: [
          // Card terminal simulation
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [AppTheme.primary, AppTheme.primaryLight],
              ),
              borderRadius: BorderRadius.circular(16),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Card Terminal',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 13,
                        fontWeight: FontWeight.w500,
                        color: Colors.white.withAlpha(204),
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 8,
                        vertical: 4,
                      ),
                      decoration: BoxDecoration(
                        color: AppTheme.success.withAlpha(51),
                        borderRadius: BorderRadius.circular(6),
                        border: Border.all(
                          color: AppTheme.success.withAlpha(102),
                        ),
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 6,
                            height: 6,
                            decoration: const BoxDecoration(
                              color: AppTheme.success,
                              shape: BoxShape.circle,
                            ),
                          ),
                          const SizedBox(width: 4),
                          Text(
                            'Ready',
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 10,
                              fontWeight: FontWeight.w600,
                              color: Colors.white,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 20),
                Text(
                  formatCurrency(grandTotal, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals),
                  style: GoogleFonts.ibmPlexMono(
                    fontSize: 32,
                    fontWeight: FontWeight.w700,
                    color: Colors.white,
                    fontFeatures: const [FontFeature.tabularFigures()],
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  'Amount to charge',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 12,
                    color: Colors.white.withAlpha(179),
                  ),
                ),
                const SizedBox(height: 20),
                Row(
                  children: [
                    _CardTypeChip(
                      icon: Icons.credit_card_rounded,
                      label: 'Chip',
                    ),
                    const SizedBox(width: 8),
                    _CardTypeChip(
                      icon: Icons.contactless_rounded,
                      label: 'Tap',
                    ),
                    const SizedBox(width: 8),
                    _CardTypeChip(icon: Icons.swipe_rounded, label: 'Swipe'),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),
          Container(
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: AppTheme.infoContainer,
              borderRadius: BorderRadius.circular(10),
            ),
            child: Row(
              children: [
                const Icon(
                  Icons.info_outline_rounded,
                  size: 16,
                  color: AppTheme.info,
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: Text(
                    'Present, tap, or swipe the customer\'s card on the terminal to proceed.',
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 12,
                      color: AppTheme.info,
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 8),
        ],
      ),
    );
  }
}

class _CardTypeChip extends StatelessWidget {
  final IconData icon;
  final String label;
  const _CardTypeChip({required this.icon, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.white.withAlpha(38),
        borderRadius: BorderRadius.circular(6),
        border: Border.all(color: Colors.white.withAlpha(64), width: 1),
      ),
      child: Row(
        children: [
          Icon(icon, size: 13, color: Colors.white),
          const SizedBox(width: 4),
          Text(
            label,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 11,
              fontWeight: FontWeight.w500,
              color: Colors.white,
            ),
          ),
        ],
      ),
    );
  }
}

class _SplitPaymentTab extends StatefulWidget {
  final double grandTotal;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  const _SplitPaymentTab({
    required this.grandTotal,
    this.currencySymbol = '₱',
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
  });

  @override
  State<_SplitPaymentTab> createState() => _SplitPaymentTabState();
}

class _SplitPaymentTabState extends State<_SplitPaymentTab> {
  double _cashPortion = 0;

  double get _cardPortion =>
      (widget.grandTotal - _cashPortion).clamp(0, widget.grandTotal);

  @override
  Widget build(BuildContext context) {
    final cashPercent = widget.grandTotal > 0
        ? (_cashPortion / widget.grandTotal).clamp(0.0, 1.0)
        : 0.0;

    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 0, 16, 8),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Total: ${formatCurrency(widget.grandTotal, widget.currencySymbol, useThousands: widget.useThousandsSeparator, decimals: widget.currencyDecimals)}',
            style: GoogleFonts.ibmPlexMono(
              fontSize: 14,
              fontWeight: FontWeight.w700,
              color: AppTheme.primary,
              fontFeatures: const [FontFeature.tabularFigures()],
            ),
          ),
          const SizedBox(height: 12),
          // Split slider
          Row(
            children: [
              const Icon(
                Icons.money_rounded,
                size: 16,
                color: AppTheme.success,
              ),
              const SizedBox(width: 6),
              Expanded(
                child: SliderTheme(
                  data: SliderTheme.of(context).copyWith(
                    activeTrackColor: AppTheme.secondary,
                    inactiveTrackColor: AppTheme.primaryContainer,
                    thumbColor: AppTheme.primary,
                    overlayColor: AppTheme.primary.withAlpha(31),
                    trackHeight: 6,
                    thumbShape: const RoundSliderThumbShape(
                      enabledThumbRadius: 10,
                    ),
                  ),
                  child: Slider(
                    value: _cashPortion,
                    min: 0,
                    max: widget.grandTotal,
                    onChanged: (v) => setState(() => _cashPortion = v),
                  ),
                ),
              ),
              const Icon(
                Icons.credit_card_rounded,
                size: 16,
                color: AppTheme.primary,
              ),
            ],
          ),
          const SizedBox(height: 10),
          // Split display
          Row(
            children: [
              Expanded(
                child: _SplitPortionCard(
                  label: 'Cash',
                  amount: _cashPortion,
                  color: AppTheme.primary,
                  bgColor: AppTheme.primaryContainer,
                  icon: Icons.payments_rounded,
                  currencySymbol: widget.currencySymbol,
                  currencyDecimals: widget.currencyDecimals,
                  useThousandsSeparator: widget.useThousandsSeparator,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: _SplitPortionCard(
                  label: 'Card',
                  amount: _cardPortion,
                  color: AppTheme.secondary,
                  bgColor: AppTheme.secondaryContainer,
                  icon: Icons.credit_card_rounded,
                  currencySymbol: widget.currencySymbol,
                  currencyDecimals: widget.currencyDecimals,
                  useThousandsSeparator: widget.useThousandsSeparator,
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          // Progress bar
          ClipRRect(
            borderRadius: BorderRadius.circular(6),
            child: LinearProgressIndicator(
              value: cashPercent,
              backgroundColor: AppTheme.primaryContainer,
              color: AppTheme.success,
              minHeight: 8,
            ),
          ),
          const SizedBox(height: 8),
        ],
      ),
    );
  }
}

class _SplitPortionCard extends StatelessWidget {
  final String label;
  final double amount;
  final Color color;
  final Color bgColor;
  final IconData icon;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;

  const _SplitPortionCard({
    required this.label,
    required this.amount,
    required this.color,
    required this.bgColor,
    required this.icon,
    required this.currencySymbol,
    required this.currencyDecimals,
    required this.useThousandsSeparator,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: bgColor,
        borderRadius: BorderRadius.circular(10),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(icon, size: 14, color: color),
              const SizedBox(width: 4),
              Text(
                label,
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 11,
                  fontWeight: FontWeight.w600,
                  color: color,
                ),
              ),
            ],
          ),
          const SizedBox(height: 4),
          Text(
            formatCurrency(amount, currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals),
            style: GoogleFonts.ibmPlexMono(
              fontSize: 16,
              fontWeight: FontWeight.w700,
              color: color,
              fontFeatures: const [FontFeature.tabularFigures()],
            ),
          ),
        ],
      ),
    );
  }
}

class _ConfirmSaleButton extends StatelessWidget {
  final PaymentMethod selectedMethod;
  final double grandTotal;
  final double cashTendered;
  final bool isProcessing;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final VoidCallback onProcessPayment;

  const _ConfirmSaleButton({
    required this.selectedMethod,
    required this.grandTotal,
    required this.cashTendered,
    required this.isProcessing,
    this.currencySymbol = '₱',
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
    required this.onProcessPayment,
  });

  bool get _canConfirm {
    if (selectedMethod == PaymentMethod.cash) {
      return cashTendered >= grandTotal;
    }
    return true;
  }

  String get _buttonLabel {
    switch (selectedMethod) {
      case PaymentMethod.cash:
        return 'Confirm Cash Payment';
      case PaymentMethod.card:
        return 'Confirm Card Payment';
      case PaymentMethod.split:
        return 'Confirm Split Payment';
      default:
        return 'Confirm Payment';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        if (selectedMethod == PaymentMethod.cash &&
            cashTendered > 0 &&
            cashTendered < grandTotal)
          Padding(
            padding: const EdgeInsets.only(bottom: 8),
            child: Row(
              children: [
                const Icon(
                  Icons.warning_amber_rounded,
                  size: 14,
                  color: AppTheme.warning,
                ),
                const SizedBox(width: 6),
                Text(
                  'Insufficient cash. Need ${formatCurrency((grandTotal - cashTendered), currencySymbol, useThousands: useThousandsSeparator, decimals: currencyDecimals)} more.',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 12,
                    color: AppTheme.warning,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
        SizedBox(
          width: double.infinity,
          height: 50,
          child: FilledButton.icon(
            onPressed: (_canConfirm && !isProcessing) ? onProcessPayment : null,
            icon: isProcessing
                ? const SizedBox(
                    width: 18,
                    height: 18,
                    child: CircularProgressIndicator(
                      strokeWidth: 2,
                      color: Colors.white,
                    ),
                  )
                : const Icon(Icons.check_circle_outline_rounded, size: 20),
            label: AnimatedSwitcher(
              duration: const Duration(milliseconds: 200),
              child: Text(
                isProcessing ? 'Processing...' : _buttonLabel,
                key: ValueKey(isProcessing),
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 15,
                  fontWeight: FontWeight.w700,
                ),
              ),
            ),
            style: FilledButton.styleFrom(
              backgroundColor: AppTheme.secondary,
              disabledBackgroundColor: AppTheme.outlineVariant,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
          ),
        ),
      ],
    );
  }
}
