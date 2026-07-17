import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../widgets/route_guard_widget.dart';
import '../../providers/permission_provider.dart';

/// Helper class for permission-aware navigation
class PermissionNavigationHelper {
  /// Navigate to a route with permission check
  static Future<void> navigateWithPermission(
    BuildContext context,
    WidgetRef ref,
    String route,
    String moduleId, {
    String? moduleName,
    bool replace = false,
  }) async {
    if (canAccessModule(ref, moduleId)) {
      if (replace) {
        Navigator.of(context).pushReplacementNamed(route);
      } else {
        Navigator.of(context).pushNamed(route);
      }
    } else {
      _showAccessDeniedDialog(context, moduleName ?? moduleId);
    }
  }

  /// Check if user can access a module
  static bool canAccessModule(WidgetRef ref, String moduleId) {
    return ref.read(moduleAccessProvider(moduleId));
  }

  /// Get accessible routes from a list of route-module mappings
  static List<Map<String, String>> getAccessibleRoutes(
    WidgetRef ref,
    List<Map<String, String>> routeModuleMappings,
  ) {
    return routeModuleMappings.where((mapping) {
      final moduleId = mapping['moduleId'];
      return moduleId == null || canAccessModule(ref, moduleId);
    }).toList();
  }

  /// Show access denied dialog
  static void _showAccessDeniedDialog(BuildContext context, String moduleName) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Access Denied'),
        content: Text('You don\'t have permission to access $moduleName.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('OK'),
          ),
        ],
      ),
    );
  }

  /// Create a menu item with permission check
  static Widget createPermissionAwareMenuItem({
    required String moduleId,
    required String label,
    required String subtitle,
    required IconData icon,
    required Color color,
    required Color containerColor,
    String? route,
    VoidCallback? onTap,
  }) {
    return Consumer(
      builder: (context, ref, child) {
        final hasAccess = ref.watch(moduleAccessProvider(moduleId));

        if (!hasAccess) {
          return _buildDisabledMenuItem(
            label: label,
            subtitle: subtitle,
            icon: icon,
            color: color,
            containerColor: containerColor,
          );
        }

        return _buildEnabledMenuItem(
          label: label,
          subtitle: subtitle,
          icon: icon,
          color: color,
          containerColor: containerColor,
          onTap: onTap ?? (route != null ? () => _navigate(context, ref, route, moduleId, label) : null),
        );
      },
    );
  }

  static Widget _buildEnabledMenuItem({
    required String label,
    required String subtitle,
    required IconData icon,
    required Color color,
    required Color containerColor,
    VoidCallback? onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: Colors.white,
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
                color: containerColor,
                borderRadius: BorderRadius.circular(10.0),
              ),
              child: Icon(icon, size: 20, color: color),
            ),
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  label,
                  style: const TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.w700,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  subtitle,
                  style: TextStyle(
                    fontSize: 10,
                    color: Colors.grey[600],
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

  static Widget _buildDisabledMenuItem({
    required String label,
    required String subtitle,
    required IconData icon,
    required Color color,
    required Color containerColor,
  }) {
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
                label,
                style: TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w700,
                  color: Colors.grey[600],
                ),
              ),
              const SizedBox(height: 2),
              Text(
                'No access',
                style: TextStyle(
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

  static void _navigate(BuildContext context, WidgetRef ref, String route, String moduleId, String moduleName) {
    navigateWithPermission(context, ref, route, moduleId, moduleName: moduleName);
  }
}
