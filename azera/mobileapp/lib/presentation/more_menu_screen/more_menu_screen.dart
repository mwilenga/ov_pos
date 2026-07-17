
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/app_export.dart';
import '../../providers/sync_provider.dart';
import '../../common/widgets/permission_guard_widget.dart';
import '../../providers/permission_provider.dart';

class MoreMenuScreen extends ConsumerWidget {
  const MoreMenuScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final List<_MenuSection> allSections = [
      _MenuSection(
        title: 'Sales & Transactions',
        items: [
          _MenuItem(
            label: 'Sales',
            subtitle: 'Manage your sales transaction',
            icon: Icons.add_shopping_cart_rounded,
            color: AppTheme.primary,
            containerColor: AppTheme.primaryContainer,
            route: AppRoutes.salesRegisterScreen,
            moduleId: 'sales',
          ),
          _MenuItem(
            label: 'Receipts',
            subtitle: 'View and reprint receipts',
            icon: Icons.receipt_rounded,
            color: const Color(0xFF00897B),
            containerColor: const Color(0xFFE0F2F1),
            route: AppRoutes.receiptsScreen,
            moduleId: 'sales',
          ),
        ],
      ),
      _MenuSection(
        title: 'Inventory',
        items: [
          _MenuItem(
            label: 'Items',
            subtitle: 'Manage products and inventory',
            icon: Icons.inventory_2_rounded,
            color: const Color(0xFF6A1B9A),
            containerColor: const Color(0xFFF3E5F5),
            route: AppRoutes.itemsInventoryScreen,
            moduleId: 'items',
          ),
          _MenuItem(
            label: 'Receiving',
            subtitle: 'Receive stock and purchase orders',
            icon: Icons.move_to_inbox_rounded,
            color: const Color(0xFF1565C0),
            containerColor: const Color(0xFFE3F2FD),
            route: null,
            moduleId: 'receivings',
          ),
        ],
      ),
      _MenuSection(
        title: 'People',
        items: [
          _MenuItem(
            label: 'Customers',
            subtitle: 'Manage customer profiles',
            icon: Icons.people_rounded,
            color: const Color(0xFF2E7D32),
            containerColor: const Color(0xFFE8F5E9),
            route: null,
            moduleId: 'customers',
          ),
          _MenuItem(
            label: 'Suppliers',
            subtitle: 'Manage supplier information',
            icon: Icons.local_shipping_rounded,
            color: const Color(0xFFE65100),
            containerColor: const Color(0xFFFFF3E0),
            route: null,
            moduleId: 'suppliers',
          ),
        ],
      ),
      _MenuSection(
        title: 'Analytics',
        items: [
          _MenuItem(
            label: 'Reports',
            subtitle: 'Sales reports and analytics',
            icon: Icons.bar_chart_rounded,
            color: const Color(0xFFC62828),
            containerColor: const Color(0xFFFFEBEE),
            route: null,
            moduleId: 'reports',
          ),
        ],
      ),
      _MenuSection(
        title: 'System',
        items: [
          _MenuItem(
            label: 'Printer Settings',
            subtitle: 'Configure printer and receipt settings',
            icon: Icons.print_rounded,
            color: const Color(0xFF5D4037),
            containerColor: const Color(0xFFEFEBE9),
            route: AppRoutes.printerSettingsScreen,
          ),
          _MenuItem(
            label: 'Sync Data',
            subtitle: 'Sync items and data from server',
            icon: Icons.sync_rounded,
            color: const Color(0xFF1976D2),
            containerColor: const Color(0xFFE3F2FD),
            route: 'sync', // Special route for sync action
          ),
        ],
      ),
    ];

    // Filter sections to only show those with accessible items
    final List<_MenuSection> visibleSections = allSections.where((section) {
      // Check if section has any accessible items
      return section.items.any((item) {
        // If no moduleId, item is always accessible (system items)
        if (item.moduleId == null) return true;
        // Check if user has permission for this module
        return ref.watch(moduleAccessProvider(item.moduleId!));
      });
    }).toList();

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(
        backgroundColor: AppTheme.surface,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded, color: AppTheme.onSurface),
          onPressed: () => Navigator.pop(context),
        ),
        title: Text(
          'Menu',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        bottom: PreferredSize(
          preferredSize: const Size.fromHeight(1),
          child: Container(height: 1, color: AppTheme.outlineVariant),
        ),
      ),
      body: ListView.builder(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 24),
        itemCount: visibleSections.length,
        itemBuilder: (context, sectionIndex) {
          final section = visibleSections[sectionIndex];
          return Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (sectionIndex > 0) const SizedBox(height: 20),
              Text(
                section.title,
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  color: AppTheme.muted,
                  letterSpacing: 0.8,
                ),
              ),
              const SizedBox(height: 8),
              GridView.builder(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 10,
                  mainAxisSpacing: 10,
                  childAspectRatio: 1.55,
                ),
                itemCount: section.items.length,
                itemBuilder: (context, itemIndex) {
                  final item = section.items[itemIndex];
                  return _MenuCard(item: item);
                },
              ),
            ],
          );
        },
      ),
    );
  }
}

class _MenuCard extends ConsumerWidget {
  final _MenuItem item;
  const _MenuCard({required this.item});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final syncState = ref.watch(syncProvider);
    
    // If no moduleId, show the item (for system items like sync)
    if (item.moduleId == null) {
      return _buildMenuCard(context, ref, syncState);
    }
    
    // Use permission guard for module-specific items
    return PermissionGuard(
      moduleId: item.moduleId!,
      child: _buildMenuCard(context, ref, syncState),
      fallback: _buildNoAccessCard(),
    );
  }
  
  Widget _buildMenuCard(BuildContext context, WidgetRef ref, syncState) {
    return GestureDetector(
      onTap: () async {
        if (item.route == 'sync') {
          // Handle sync action
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(
                'Starting sync...',
                style: GoogleFonts.ibmPlexSans(fontSize: 13),
              ),
              behavior: SnackBarBehavior.floating,
              duration: const Duration(seconds: 1),
            ),
          );
          
          await ref.read(syncProvider.notifier).fullSync(incremental: false);
          
          if (context.mounted) {
            // Re-read state after sync completes to get updated counts
            final updatedSyncState = ref.read(syncProvider);
            
            if (updatedSyncState.hasError) {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Text(
                    'Sync failed: ${updatedSyncState.errorMessage}',
                    style: GoogleFonts.ibmPlexSans(fontSize: 13),
                  ),
                  backgroundColor: Colors.red,
                  behavior: SnackBarBehavior.floating,
                  duration: const Duration(seconds: 3),
                ),
              );
            } else {
              final salesSynced = updatedSyncState.totalSalesSynced ?? 0;
              final itemsSynced = updatedSyncState.totalItems ?? 0;
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Text(
                    'Sync completed! $salesSynced sales pushed, $itemsSynced items synced',
                    style: GoogleFonts.ibmPlexSans(fontSize: 13),
                  ),
                  backgroundColor: Colors.green,
                  behavior: SnackBarBehavior.floating,
                  duration: const Duration(seconds: 2),
                ),
              );
            }
          }
        } else if (item.route != null) {
          Navigator.pushNamed(context, item.route!);
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(
                '${item.label} coming soon',
                style: GoogleFonts.ibmPlexSans(fontSize: 13),
              ),
              behavior: SnackBarBehavior.floating,
              duration: const Duration(seconds: 2),
            ),
          );
        }
      },
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: AppTheme.surface,
          borderRadius: BorderRadius.circular(12.0),
          border: Border.all(color: AppTheme.outlineVariant, width: 1),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Container(
              width: 38,
              height: 38,
              decoration: BoxDecoration(
                color: item.containerColor,
                borderRadius: BorderRadius.circular(10.0),
              ),
              child: syncState.isSyncing && item.route == 'sync'
                  ? const SizedBox(
                      width: 20,
                      height: 20,
                      child: CircularProgressIndicator(
                        strokeWidth: 2,
                        color: Color(0xFF1976D2),
                      ),
                    )
                  : Icon(item.icon, size: 20, color: item.color),
            ),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  item.label,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.onSurface,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  item.subtitle,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 10,
                    color: AppTheme.muted,
                    fontWeight: FontWeight.w400,
                  ),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
  
  Widget _buildNoAccessCard() {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.grey[100],
        borderRadius: BorderRadius.circular(12.0),
        border: Border.all(color: Colors.grey[300]!, width: 1),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Container(
            width: 38,
            height: 38,
            decoration: BoxDecoration(
              color: Colors.grey[300],
              borderRadius: BorderRadius.circular(10.0),
            ),
            child: Icon(Icons.lock_outline, size: 20, color: Colors.grey[600]),
          ),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                item.label,
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 13,
                  fontWeight: FontWeight.w700,
                  color: Colors.grey[600],
                ),
              ),
              const SizedBox(height: 2),
              Text(
                'No access',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 10,
                  color: Colors.grey[500],
                  fontWeight: FontWeight.w400,
                ),
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _MenuSection {
  final String title;
  final List<_MenuItem> items;
  const _MenuSection({required this.title, required this.items});
}

class _MenuItem {
  final String label;
  final String subtitle;
  final IconData icon;
  final Color color;
  final Color containerColor;
  final String? route;
  final String? moduleId;
  const _MenuItem({
    required this.label,
    required this.subtitle,
    required this.icon,
    required this.color,
    required this.containerColor,
    required this.route,
    this.moduleId,
  });
}
