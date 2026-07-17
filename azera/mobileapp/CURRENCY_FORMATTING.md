# Currency Formatting Guide

## Overview
All currency displays in the VendBox mobile app must respect the company's configuration for thousands separator. This is configured in the web application under **Configuration > Locale**.

## Configuration
The thousands separator setting is:
- Stored in web app config as `thousands_separator` (1 = enabled, 0 = disabled)
- Synced to mobile app during login
- Retrieved from local database when formatting currency

## How to Use

### Method 1: Using CurrencyFormatter Provider (Recommended for Widgets)

For stateful or stateless consumer widgets:

```dart
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/utils/currency_formatter.dart';

class MyWidget extends ConsumerWidget {
  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final formatterAsync = ref.watch(currencyFormatterProvider);
    
    return formatterAsync.when(
      data: (formatter) => Text(formatter.format(1234.56)), // TZS1,234.56
      loading: () => CircularProgressIndicator(),
      error: (_, __) => Text('Error'),
    );
  }
}
```

### Method 2: Using Helper Function (For Inline Formatting)

When you already have currency config values:

```dart
import '../../core/utils/currency_formatter.dart';

// With thousands separator
final formatted = formatCurrency(
  1234.56,
  'TZS',
  useThousands: true,
  decimals: 2,
); // Output: TZS1,234.56

// Without thousands separator
final formatted = formatCurrency(
  1234.56,
  'TZS',
  useThousands: false,
  decimals: 2,
); // Output: TZS1234.56
```

### Method 3: Direct String Formatting (Legacy - Avoid)

**⚠️ DO NOT USE** - This bypasses thousands separator configuration:

```dart
// WRONG - Does not respect thousands separator config
Text('$currencySymbol${amount.toStringAsFixed(2)}')
```

## Files That Need Currency Formatting

All currency displays should use one of the recommended methods above. Key files include:

### Sales & Checkout
- `lib/presentation/sales_register_screen/sales_register_screen.dart`
- `lib/presentation/sales_register_screen/widgets/cart_panel_widget.dart`
- `lib/presentation/sales_register_screen/widgets/product_catalog_widget.dart`
- `lib/presentation/checkout_screen/checkout_screen.dart`
- `lib/presentation/checkout_screen/widgets/checkout_confirmation_widget.dart`
- `lib/presentation/checkout_screen/widgets/checkout_order_summary_widget.dart`
- `lib/presentation/checkout_screen/widgets/payment_input_card_widget.dart`
- `lib/presentation/checkout_screen/widgets/payment_method_widget.dart`
- `lib/presentation/checkout_screen/widgets/payments_list_card_widget.dart`

### Receipt
- `lib/presentation/receipt_screen/receipt_screen.dart`

### Items
- `lib/presentation/items_screen/items_screen.dart`
- `lib/presentation/items_inventory_screen/items_inventory_screen.dart`

## Migration Steps

To update existing code:

1. **Identify** currency displays using `.toStringAsFixed()`
2. **Replace** with `formatCurrency()` helper or provider
3. **Pass** `useThousands` parameter based on config
4. **Test** with both settings enabled and disabled

## Example Migration

**Before:**
```dart
Text('$currencySymbol${amount.toStringAsFixed(2)}')
```

**After (Quick Fix):**
```dart
import '../../core/utils/currency_formatter.dart';

Text(formatCurrency(amount, currencySymbol, useThousands: _useThousandsSeparator, decimals: 2))
```

**After (Best Practice with Provider):**
```dart
final formatter = ref.watch(currencyFormatterProvider).value;
if (formatter == null) return SizedBox();
Text(formatter.format(amount))
```

## Notes

- The thousands separator uses comma (,) as the separator
- Decimal separator is always period (.)
- Format follows en_US locale: `1,234.56`
- All amounts should respect the configured decimal places (usually 2)
