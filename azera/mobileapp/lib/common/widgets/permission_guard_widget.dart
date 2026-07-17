import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../providers/permission_provider.dart';

/// Widget that conditionally shows content based on module permissions
class PermissionGuard extends ConsumerWidget {
  final String moduleId;
  final Widget child;
  final Widget? fallback;
  final bool useFallback;

  const PermissionGuard({
    super.key,
    required this.moduleId,
    required this.child,
    this.fallback,
    this.useFallback = false,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final hasAccess = ref.watch(moduleAccessProvider(moduleId));

    if (hasAccess) {
      return child;
    }

    // Show fallback if provided and useFallback is true
    if (useFallback && fallback != null) {
      return fallback!;
    }

    // Return empty widget if no access
    return const SizedBox.shrink();
  }
}

/// Widget that shows content only if user has ALL specified module permissions
class AllPermissionsGuard extends ConsumerWidget {
  final List<String> moduleIds;
  final Widget child;
  final Widget? fallback;
  final bool useFallback;

  const AllPermissionsGuard({
    super.key,
    required this.moduleIds,
    required this.child,
    this.fallback,
    this.useFallback = false,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Check all required permissions
    final permissions = moduleIds.map((id) => ref.watch(moduleAccessProvider(id)));
    final hasAllAccess = permissions.every((hasAccess) => hasAccess);

    if (hasAllAccess) {
      return child;
    }

    if (useFallback && fallback != null) {
      return fallback!;
    }

    return const SizedBox.shrink();
  }
}

/// Widget that shows content if user has ANY of the specified module permissions
class AnyPermissionGuard extends ConsumerWidget {
  final List<String> moduleIds;
  final Widget child;
  final Widget? fallback;
  final bool useFallback;

  const AnyPermissionGuard({
    super.key,
    required this.moduleIds,
    required this.child,
    this.fallback,
    this.useFallback = false,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Check if user has any of the required permissions
    final permissions = moduleIds.map((id) => ref.watch(moduleAccessProvider(id)));
    final hasAnyAccess = permissions.any((hasAccess) => hasAccess);

    if (hasAnyAccess) {
      return child;
    }

    if (useFallback && fallback != null) {
      return fallback!;
    }

    return const SizedBox.shrink();
  }
}

/// Widget that shows a "No Access" message when permission is denied
class NoAccessWidget extends StatelessWidget {
  final String? moduleName;
  final IconData? icon;

  const NoAccessWidget({
    super.key,
    this.moduleName,
    this.icon,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(32),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            icon ?? Icons.lock_outline,
            size: 64,
            color: Colors.grey[400],
          ),
          const SizedBox(height: 16),
          Text(
            'Access Denied',
            style: Theme.of(context).textTheme.headlineSmall?.copyWith(
              color: Colors.grey[600],
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            moduleName != null 
                ? 'You don\'t have permission to access $moduleName.'
                : 'You don\'t have permission to access this module.',
            textAlign: TextAlign.center,
            style: Theme.of(context).textTheme.bodyMedium?.copyWith(
              color: Colors.grey[500],
            ),
          ),
          const SizedBox(height: 16),
          Text(
            'Please contact your administrator if you need access.',
            textAlign: TextAlign.center,
            style: Theme.of(context).textTheme.bodySmall?.copyWith(
              color: Colors.grey[400],
            ),
          ),
        ],
      ),
    );
  }
}

/// Extension method for easier permission checking
extension PermissionGuardExtension on Widget {
  Widget withPermission(String moduleId, {Widget? fallback}) {
    return PermissionGuard(
      moduleId: moduleId,
      child: this,
      fallback: fallback,
    );
  }

  Widget withAllPermissions(List<String> moduleIds, {Widget? fallback}) {
    return AllPermissionsGuard(
      moduleIds: moduleIds,
      child: this,
      fallback: fallback,
    );
  }

  Widget withAnyPermission(List<String> moduleIds, {Widget? fallback}) {
    return AnyPermissionGuard(
      moduleIds: moduleIds,
      child: this,
      fallback: fallback,
    );
  }
}
