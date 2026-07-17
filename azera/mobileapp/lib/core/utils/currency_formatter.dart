import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:intl/intl.dart';
import '../../data/repositories/config_repository.dart';

/// Currency formatter utility with thousands separator support
/// 
/// This formatter respects the company's configuration for:
/// - Currency symbol (e.g., TZS, $, €)
/// - Decimal places (default: 2)
/// - Thousands separator (enabled/disabled in web config)
/// 
/// Example usage in widgets:
/// ```dart
/// // In a ConsumerWidget or ConsumerStatefulWidget:
/// @override
/// Widget build(BuildContext context, WidgetRef ref) {
///   final formatter = ref.watch(currencyFormatterProvider).value;
///   if (formatter == null) return CircularProgressIndicator();
///   
///   return Text(formatter.format(1234.56)); // Output: TZS1,234.56 (with separator)
/// }
/// 
/// // Or use the helper function for inline formatting:
/// Text(formatCurrency(1234.56, currencySymbol, useThousands: true, decimals: 2))
/// ```
class CurrencyFormatter {
  final String symbol;
  final int decimals;
  final bool useThousandsSeparator;
  late final NumberFormat _numberFormat;

  CurrencyFormatter({
    this.symbol = '₱',
    this.decimals = 2,
    this.useThousandsSeparator = false,
  }) {
    // Setup number format with or without thousands separator
    _numberFormat = NumberFormat.currency(
      symbol: '',
      decimalDigits: decimals,
      locale: useThousandsSeparator ? 'en_US' : null,
    );
  }

  /// Format amount with currency symbol
  /// Example: format(1234.56) => "TZS1,234.56" (with separator) or "TZS1234.56" (without)
  String format(double amount) {
    if (useThousandsSeparator) {
      return '$symbol${_numberFormat.format(amount)}';
    }
    return '$symbol${amount.toStringAsFixed(decimals)}';
  }

  /// Format amount without currency symbol
  /// Example: formatNoSymbol(1234.56) => "1,234.56" (with separator) or "1234.56" (without)
  String formatNoSymbol(double amount) {
    if (useThousandsSeparator) {
      return _numberFormat.format(amount);
    }
    return amount.toStringAsFixed(decimals);
  }
}

/// Provider for currency formatter
/// Automatically loads configuration from database
final currencyFormatterProvider = FutureProvider<CurrencyFormatter>((ref) async {
  final configRepo = ref.watch(configRepositoryProvider);
  
  final symbol = await configRepo.getConfig('currency_symbol');
  final decimalsStr = await configRepo.getConfig('currency_decimals');
  final thousandsSepStr = await configRepo.getConfig('thousands_separator');
  
  return CurrencyFormatter(
    symbol: symbol ?? '₱',
    decimals: int.tryParse(decimalsStr ?? '2') ?? 2,
    useThousandsSeparator: thousandsSepStr == '1',
  );
});

/// Helper function to format currency inline without provider
/// Use this when you already have config values available
/// 
/// Example:
/// ```dart
/// Text(formatCurrency(1234.56, 'TZS', useThousands: true, decimals: 2))
/// // Output: TZS1,234.56
/// ```
String formatCurrency(
  double amount,
  String currencySymbol, {
  bool useThousands = false,
  int decimals = 2,
}) {
  if (useThousands) {
    final formatter = NumberFormat.currency(
      symbol: '',
      decimalDigits: decimals,
      locale: 'en_US',
    );
    return '$currencySymbol${formatter.format(amount)}';
  }
  return '$currencySymbol${amount.toStringAsFixed(decimals)}';
}
