import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../theme/app_theme.dart';

class NumberPadDialog extends StatefulWidget {
  final double initialValue;
  final String currencySymbol;
  final String title;

  const NumberPadDialog({
    super.key,
    required this.initialValue,
    required this.currencySymbol,
    this.title = 'Enter Amount',
  });

  @override
  State<NumberPadDialog> createState() => _NumberPadDialogState();
}

class _NumberPadDialogState extends State<NumberPadDialog> {
  String _displayValue = '0';
  bool _hasDecimal = false;

  @override
  void initState() {
    super.initState();
    if (widget.initialValue > 0) {
      _displayValue = widget.initialValue.toStringAsFixed(2);
      _hasDecimal = true;
    }
  }

  void _onNumberPressed(String number) {
    setState(() {
      if (_displayValue == '0' && number != '.') {
        _displayValue = number;
      } else {
        // Limit decimal places to 2
        if (_hasDecimal) {
          final parts = _displayValue.split('.');
          if (parts.length > 1 && parts[1].length >= 2) {
            return;
          }
        }
        _displayValue += number;
      }
    });
  }

  void _onDecimalPressed() {
    if (!_hasDecimal) {
      setState(() {
        _displayValue += '.';
        _hasDecimal = true;
      });
    }
  }

  void _onClearPressed() {
    setState(() {
      _displayValue = '0';
      _hasDecimal = false;
    });
  }

  void _onBackspacePressed() {
    setState(() {
      if (_displayValue.length > 1) {
        final lastChar = _displayValue[_displayValue.length - 1];
        if (lastChar == '.') {
          _hasDecimal = false;
        }
        _displayValue = _displayValue.substring(0, _displayValue.length - 1);
      } else {
        _displayValue = '0';
        _hasDecimal = false;
      }
    });
  }

  void _onConfirmPressed() {
    final value = double.tryParse(_displayValue) ?? 0;
    Navigator.of(context).pop(value);
  }

  @override
  Widget build(BuildContext context) {
    return Dialog(
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
      ),
      child: Container(
        padding: const EdgeInsets.all(20),
        constraints: const BoxConstraints(maxWidth: 400),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Header
            Text(
              widget.title,
              style: GoogleFonts.ibmPlexSans(
                fontSize: 16,
                fontWeight: FontWeight.w600,
                color: AppTheme.onSurface,
              ),
            ),
            const SizedBox(height: 16),

            // Display
            Container(
              width: double.infinity,
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 20),
              decoration: BoxDecoration(
                color: AppTheme.primaryContainer,
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                '${widget.currencySymbol}$_displayValue',
                style: GoogleFonts.ibmPlexMono(
                  fontSize: 32,
                  fontWeight: FontWeight.w700,
                  color: AppTheme.primary,
                  fontFeatures: const [FontFeature.tabularFigures()],
                ),
                textAlign: TextAlign.right,
              ),
            ),
            const SizedBox(height: 20),

            // Number pad
            GridView.count(
              shrinkWrap: true,
              crossAxisCount: 3,
              mainAxisSpacing: 12,
              crossAxisSpacing: 12,
              childAspectRatio: 1.2,
              children: [
                _buildNumberButton('1'),
                _buildNumberButton('2'),
                _buildNumberButton('3'),
                _buildNumberButton('4'),
                _buildNumberButton('5'),
                _buildNumberButton('6'),
                _buildNumberButton('7'),
                _buildNumberButton('8'),
                _buildNumberButton('9'),
                _buildActionButton('.', _onDecimalPressed, icon: Icons.circle, iconSize: 8),
                _buildNumberButton('0'),
                _buildActionButton('⌫', _onBackspacePressed, icon: Icons.backspace_outlined),
              ],
            ),
            const SizedBox(height: 16),

            // Action buttons
            Row(
              children: [
                Expanded(
                  child: OutlinedButton(
                    onPressed: _onClearPressed,
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                    child: Text(
                      'Clear',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 2,
                  child: FilledButton(
                    onPressed: _onConfirmPressed,
                    style: FilledButton.styleFrom(
                      backgroundColor: AppTheme.primary,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                    child: Text(
                      'Confirm',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildNumberButton(String number) {
    return Material(
      color: AppTheme.surface,
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        onTap: () => _onNumberPressed(number),
        borderRadius: BorderRadius.circular(12),
        child: Container(
          decoration: BoxDecoration(
            border: Border.all(color: AppTheme.outline, width: 1),
            borderRadius: BorderRadius.circular(12),
          ),
          child: Center(
            child: Text(
              number,
              style: GoogleFonts.ibmPlexMono(
                fontSize: 24,
                fontWeight: FontWeight.w600,
                color: AppTheme.onSurface,
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildActionButton(String label, VoidCallback onPressed, {IconData? icon, double? iconSize}) {
    return Material(
      color: AppTheme.surfaceVariant,
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        onTap: onPressed,
        borderRadius: BorderRadius.circular(12),
        child: Container(
          decoration: BoxDecoration(
            border: Border.all(color: AppTheme.outline, width: 1),
            borderRadius: BorderRadius.circular(12),
          ),
          child: Center(
            child: icon != null
                ? Icon(icon, size: iconSize ?? 20, color: AppTheme.onSurface)
                : Text(
                    label,
                    style: GoogleFonts.ibmPlexMono(
                      fontSize: 24,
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
