import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'permission_guard_widget.dart';
import '../../providers/permission_provider.dart';

/// Widget that protects routes based on permissions
class RouteGuard extends ConsumerWidget {
  final String moduleId;
  final Widget child;
  final String? moduleName;

  const RouteGuard({
    super.key,
    required this.moduleId,
    required this.child,
    this.moduleName,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final hasAccess = ref.watch(moduleAccessProvider(moduleId));

    if (hasAccess) {
      return child;
    }

    // Show no access screen
    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.of(context).pop(),
        ),
        title: Text(
          'Access Denied',
          style: TextStyle(
            color: Colors.grey[800],
            fontWeight: FontWeight.bold,
          ),
        ),
      ),
      body: NoAccessWidget(
        moduleName: moduleName ?? moduleId,
        icon: Icons.lock_outline,
      ),
    );
  }
}

/// Extension for easier route guarding
extension RouteGuardExtension on Widget {
  Widget withRouteGuard(String moduleId, {String? moduleName}) {
    return RouteGuard(
      moduleId: moduleId,
      moduleName: moduleName,
      child: this,
    );
  }
}

/// Helper function to check permissions before navigation
bool canAccessModule(WidgetRef ref, String moduleId) {
  return ref.read(moduleAccessProvider(moduleId));
}

/// Helper function to navigate with permission check
Future<void> navigateWithPermissionCheck(
  BuildContext context,
  WidgetRef ref,
  String route,
  String moduleId, {
  String? moduleName,
}) async {
  if (canAccessModule(ref, moduleId)) {
    Navigator.of(context).pushNamed(route);
  } else {
    // Show access denied dialog
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Access Denied'),
        content: Text(
          moduleName != null 
              ? 'You don\'t have permission to access $moduleName.'
              : 'You don\'t have permission to access this module.',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('OK'),
          ),
        ],
      ),
    );
  }
}
