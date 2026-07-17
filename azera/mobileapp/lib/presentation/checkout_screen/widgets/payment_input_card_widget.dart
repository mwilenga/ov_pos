import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../widgets/number_pad_dialog.dart';

class PaymentInputCard extends StatelessWidget {
  final String selectedMethod;
  final double paymentAmount;
  final List<String> paymentMethods;
  final double balance;
  final String currencySymbol;
  final int currencyDecimals;
  final bool useThousandsSeparator;
  final bool canCompleteSale;
  final bool isProcessing;
  final ValueChanged<String> onMethodChanged;
  final ValueChanged<double> onAmountChanged;
  final VoidCallback onAddPayment;
  final VoidCallback onCompleteSale;

  const PaymentInputCard({
    super.key,
    required this.selectedMethod,
    required this.paymentAmount,
    required this.paymentMethods,
    required this.balance,
    required this.currencySymbol,
    this.currencyDecimals = 2,
    this.useThousandsSeparator = false,
    required this.canCompleteSale,
    required this.isProcessing,
    required this.onMethodChanged,
    required this.onAmountChanged,
    required this.onAddPayment,
    required this.onCompleteSale,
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
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Header
            Row(
              children: [
                Container(
                  width: 32,
                  height: 32,
                  decoration: BoxDecoration(
                    color: AppTheme.primaryContainer,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Icon(
                    Icons.add_card_outlined,
                    size: 16,
                    color: AppTheme.primary,
                  ),
                ),
                const SizedBox(width: 10),
                Text(
                  'Payment',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 15,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.onSurface,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),

            // Payment method dropdown
            Text(
              'Payment Method',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 12,
                fontWeight: FontWeight.w600,
                color: AppTheme.muted,
              ),
            ),
            const SizedBox(height: 6),
            Container(
              decoration: BoxDecoration(
                color: AppTheme.surfaceVariant,
                borderRadius: BorderRadius.circular(10),
                border: Border.all(color: AppTheme.outlineVariant),
              ),
              child: DropdownButtonHideUnderline(
                child: DropdownButton<String>(
                  value: selectedMethod,
                  isExpanded: true,
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                  borderRadius: BorderRadius.circular(10),
                  icon: const Icon(Icons.arrow_drop_down_rounded, color: AppTheme.primary),
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    color: AppTheme.onSurface,
                  ),
                  items: paymentMethods.map((method) {
                    return DropdownMenuItem(
                      value: method,
                      child: Text(method),
                    );
                  }).toList(),
                  onChanged: (value) {
                    if (value != null) onMethodChanged(value);
                  },
                ),
              ),
            ),
            const SizedBox(height: 14),

            // Payment amount input
            Text(
              'Amount',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 12,
                fontWeight: FontWeight.w600,
                color: AppTheme.muted,
              ),
            ),
            const SizedBox(height: 6),
            TextField(
              controller: TextEditingController(text: paymentAmount.toStringAsFixed(currencyDecimals))
                ..selection = TextSelection.collapsed(offset: paymentAmount.toStringAsFixed(currencyDecimals).length),
              readOnly: true,
              style: GoogleFonts.ibmPlexMono(
                fontSize: 16,
                fontWeight: FontWeight.w700,
                color: AppTheme.onSurface,
              ),
              decoration: InputDecoration(
                prefixIcon: Padding(
                  padding: const EdgeInsets.only(left: 12, right: 8),
                  child: Center(
                    widthFactor: 1.0,
                    child: Text(
                      currencySymbol,
                      style: GoogleFonts.ibmPlexMono(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: AppTheme.primary,
                      ),
                    ),
                  ),
                ),
                suffixIcon: const Icon(
                  Icons.dialpad_rounded,
                  color: AppTheme.primary,
                  size: 20,
                ),
                prefixIconConstraints: const BoxConstraints(),
                filled: true,
                fillColor: AppTheme.surfaceVariant,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: const BorderSide(color: AppTheme.outlineVariant),
                ),
                enabledBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: const BorderSide(color: AppTheme.outlineVariant),
                ),
                focusedBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: const BorderSide(color: AppTheme.primary, width: 2),
                ),
              ),
              onTap: () async {
                final result = await showDialog<double>(
                  context: context,
                  builder: (context) => NumberPadDialog(
                    initialValue: paymentAmount,
                    currencySymbol: currencySymbol,
                    title: 'Enter Payment Amount',
                  ),
                );
                if (result != null) {
                  onAmountChanged(result);
                }
              },
            ),
            const SizedBox(height: 16),

            // Action button
            SizedBox(
              width: double.infinity,
              height: 48,
              child: FilledButton.icon(
                onPressed: (isProcessing || (canCompleteSale ? false : paymentAmount <= 0))
                    ? null
                    : (canCompleteSale ? onCompleteSale : onAddPayment),
                style: FilledButton.styleFrom(
                  backgroundColor: canCompleteSale ? AppTheme.success : AppTheme.primary,
                  disabledBackgroundColor: AppTheme.outlineVariant,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                icon: isProcessing
                    ? const SizedBox(
                        width: 18,
                        height: 18,
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          color: Colors.white,
                        ),
                      )
                    : Icon(
                        canCompleteSale ? Icons.check_circle_outline_rounded : Icons.add_rounded,
                        size: 20,
                      ),
                label: Text(
                  isProcessing
                      ? 'Processing...'
                      : canCompleteSale
                          ? 'Complete Sale'
                          : 'Add Payment',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 15,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
