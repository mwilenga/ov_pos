import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../providers/stock_location_provider.dart';
import '../../../routes/app_routes.dart';
import '../../common/widgets/user_profile_widget.dart';

class RegisterAppBarWidget extends ConsumerWidget
    implements PreferredSizeWidget {
  final int cartItemCount;
  final int suspendedSalesCount;
  final VoidCallback? onClearCart;
  final VoidCallback? onCartTap;
  final VoidCallback? onSuspendedSalesTap;

  const RegisterAppBarWidget({
    super.key,
    required this.cartItemCount,
    this.suspendedSalesCount = 0,
    this.onClearCart,
    this.onCartTap,
    this.onSuspendedSalesTap,
  });

  @override
  Size get preferredSize => const Size.fromHeight(64);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final locationNameAsync = ref.watch(currentLocationNameProvider);
    
    return AppBar(
      backgroundColor: AppTheme.surface,
      elevation: 0,
      scrolledUnderElevation: 1,
      shadowColor: Colors.black.withAlpha(20),
      automaticallyImplyLeading: false,
      titleSpacing: 16,
      title: Row(
        children: [
          GestureDetector(
            onTap: () {
              Navigator.pushNamedAndRemoveUntil(
                context,
                AppRoutes.dashboardScreen,
                (route) => false,
              );
            },
            child: Container(
              width: 34,
              height: 34,
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(8),
              ),
              child: ClipRRect(
                borderRadius: BorderRadius.circular(8),
                child: Image.asset(
                  'assets/images/vendbox_logo.png',
                  width: 34,
                  height: 34,
                  fit: BoxFit.cover,
                ),
              ),
            ),
          ),
          const SizedBox(width: 10),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisSize: MainAxisSize.min,
            children: [
              Text(
                'Sales Register',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 16,
                  fontWeight: FontWeight.w700,
                  color: AppTheme.onSurface,
                ),
              ),
              locationNameAsync.when(
                data: (locationName) => Text(
                  locationName,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 11,
                    fontWeight: FontWeight.w500,
                    color: AppTheme.muted,
                  ),
                ),
                loading: () => Text(
                  'Loading...',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 11,
                    fontWeight: FontWeight.w400,
                    color: AppTheme.muted,
                  ),
                ),
                error: (_, __) => Text(
                  'Unknown Location',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 11,
                    fontWeight: FontWeight.w400,
                    color: AppTheme.muted,
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
      actions: [
        if (onClearCart != null)
          IconButton(
            icon: const Icon(
              Icons.delete_sweep_outlined,
              color: AppTheme.warning,
              size: 22,
            ),
            tooltip: 'Clear cart',
            onPressed: () => _showClearConfirm(context),
          ),
        if (onCartTap != null)
          Stack(
            clipBehavior: Clip.none,
            children: [
              IconButton(
                icon: const Icon(
                  Icons.shopping_cart_outlined,
                  color: AppTheme.onSurface,
                  size: 22,
                ),
                onPressed: onCartTap,
              ),
              if (cartItemCount > 0)
                Positioned(
                  right: 6,
                  top: 6,
                  child: Container(
                    width: 18,
                    height: 18,
                    decoration: BoxDecoration(
                      color: AppTheme.primary,
                      shape: BoxShape.circle,
                    ),
                    child: Center(
                      child: Text(
                        cartItemCount > 9 ? '9+' : '$cartItemCount',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 10,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                        ),
                      ),
                    ),
                  ),
                ),
            ],
          ),
        if (onSuspendedSalesTap != null)
          Stack(
            clipBehavior: Clip.none,
            children: [
              IconButton(
                icon: const Icon(
                  Icons.pause_circle_outline_rounded,
                  color: AppTheme.warning,
                  size: 22,
                ),
                onPressed: onSuspendedSalesTap,
                tooltip: 'Suspended Sales',
              ),
              if (suspendedSalesCount > 0)
                Positioned(
                  right: 6,
                  top: 6,
                  child: Container(
                    width: 18,
                    height: 18,
                    decoration: BoxDecoration(
                      color: AppTheme.warning,
                      shape: BoxShape.circle,
                    ),
                    child: Center(
                      child: Text(
                        suspendedSalesCount > 9 ? '9+' : '$suspendedSalesCount',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 10,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                        ),
                      ),
                    ),
                  ),
                ),
            ],
          ),
        UserProfileIconButton(
          tooltip: 'Cashier profile',
        ),
        const SizedBox(width: 4),
      ],
    );
  }

  void _showClearConfirm(BuildContext context) {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Text(
          'Clear Cart?',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
          ),
        ),
        content: Text(
          'All items in the current transaction will be removed. This action cannot be undone.',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            color: AppTheme.onSurfaceVariant,
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: Text(
              'Cancel',
              style: GoogleFonts.ibmPlexSans(color: AppTheme.muted),
            ),
          ),
          FilledButton(
            onPressed: () {
              Navigator.pop(ctx);
              onClearCart?.call();
            },
            style: FilledButton.styleFrom(backgroundColor: AppTheme.error),
            child: Text(
              'Clear Cart',
              style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w600),
            ),
          ),
        ],
      ),
    );
  }
}
