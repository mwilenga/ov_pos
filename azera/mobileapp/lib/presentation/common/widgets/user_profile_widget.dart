import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../providers/auth_provider.dart';
import '../../../data/repositories/config_repository.dart';
import '../../../routes/app_routes.dart';

/// Consistent user profile widget for use across all screens
class UserProfileWidget extends ConsumerWidget {
  final double radius;
  final double iconSize;
  final VoidCallback? onTap;

  const UserProfileWidget({
    super.key,
    this.radius = 16,
    this.iconSize = 22,
    this.onTap,
  });

  /// Get user initials from first and last name
  Future<String> getUserInitials(WidgetRef ref) async {
    final authState = ref.read(authProvider);
    final employee = authState.employee;
    
    // Debug: Print auth state info
    print('AuthState isAuthenticated: ${authState.isAuthenticated}');
    print('Employee: ${employee?.toString()}');
    
    if (employee != null) {
      final firstName = employee.firstName.trim();
      final lastName = employee.lastName.trim();
      
      print('FirstName: "$firstName", LastName: "$lastName"');
      
      if (firstName.isNotEmpty && lastName.isNotEmpty) {
        final initials = '${firstName[0]}${lastName[0]}'.toUpperCase();
        print('Generated initials: $initials');
        return initials;
      } else if (firstName.isNotEmpty) {
        final initials = firstName.substring(0, firstName.length > 1 ? 2 : 1).toUpperCase();
        print('Generated initials from firstName: $initials');
        return initials;
      } else if (lastName.isNotEmpty) {
        final initials = lastName.substring(0, lastName.length > 1 ? 2 : 1).toUpperCase();
        print('Generated initials from lastName: $initials');
        return initials;
      }
    }
    
    // Fallback: Get employee name from config (like dashboard does)
    print('Auth provider has no employee data, checking config');
    
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final employeeName = await configRepo.getConfig('employee_name');
      
      if (employeeName != null && employeeName.isNotEmpty) {
        print('Found employee name in config: $employeeName');
        final nameParts = employeeName.trim().split(' ');
        if (nameParts.length >= 2) {
          final initials = '${nameParts[0][0]}${nameParts[1][0]}'.toUpperCase();
          print('Generated initials from config name: $initials');
          return initials;
        } else if (nameParts.isNotEmpty && nameParts[0].isNotEmpty) {
          final initials = nameParts[0].substring(0, nameParts[0].length > 1 ? 2 : 1).toUpperCase();
          print('Generated initials from config single name: $initials');
          return initials;
        }
      }
    } catch (e) {
      print('Error accessing config: $e');
    }
    
    print('Using ultimate fallback: US');
    return 'US'; // Ultimate fallback
  }

  void _showUserMenu(BuildContext context, WidgetRef ref) {
    final authState = ref.read(authProvider);
    final employee = authState.employee;
    
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => Container(
        padding: const EdgeInsets.all(20),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // User info header
            Row(
              children: [
                CircleAvatar(
                  radius: 24,
                  backgroundColor: AppTheme.primaryContainer,
                  child: FutureBuilder<String>(
                    future: getUserInitials(ref),
                    builder: (context, snapshot) {
                      final initials = snapshot.data ?? 'US';
                      return Text(
                        initials,
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: AppTheme.primary,
                        ),
                      );
                    },
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      if (employee != null) ...[
                        Text(
                          '${employee.firstName} ${employee.lastName}',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 18,
                            fontWeight: FontWeight.w600,
                            color: AppTheme.onSurface,
                          ),
                        ),
                        Text(
                          employee.email,
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 14,
                            color: AppTheme.onSurfaceVariant,
                          ),
                        ),
                      ] else ...[
                        Text(
                          'User',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 18,
                            fontWeight: FontWeight.w600,
                            color: AppTheme.onSurface,
                          ),
                        ),
                        Text(
                          'Logged in',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 14,
                            color: AppTheme.onSurfaceVariant,
                          ),
                        ),
                      ],
                    ],
                  ),
                ),
                IconButton(
                  onPressed: () => Navigator.pop(context),
                  icon: const Icon(Icons.close),
                ),
              ],
            ),
            const SizedBox(height: 24),
            
            // Menu options
            ListTile(
              leading: const Icon(Icons.person_outline),
              title: Text(
                'Profile',
                style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w500),
              ),
              onTap: () {
                Navigator.pop(context);
                Navigator.pushNamed(context, AppRoutes.profileScreen);
              },
            ),
            const Divider(),
            ListTile(
              leading: const Icon(Icons.logout, color: AppTheme.error),
              title: Text(
                'Logout',
                style: GoogleFonts.ibmPlexSans(
                  fontWeight: FontWeight.w500,
                  color: AppTheme.error,
                ),
              ),
              onTap: () {
                Navigator.pop(context);
                _showLogoutConfirmation(context, ref);
              },
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  void _showLogoutConfirmation(BuildContext context, WidgetRef ref) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Text(
          'Logout?',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
          ),
        ),
        content: Text(
          'Are you sure you want to logout? You will need to login again to continue.',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            color: AppTheme.onSurfaceVariant,
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text(
              'Cancel',
              style: GoogleFonts.ibmPlexSans(color: AppTheme.muted),
            ),
          ),
          FilledButton(
            onPressed: () {
              Navigator.pop(context); // Close dialog
              _performLogout(context, ref);
            },
            style: FilledButton.styleFrom(backgroundColor: AppTheme.error),
            child: Text(
              'Logout',
              style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w600),
            ),
          ),
        ],
      ),
    );
  }

  void _performLogout(BuildContext context, WidgetRef ref) {
    // Clear auth state
    final authNotifier = ref.read(authProvider.notifier);
    authNotifier.logout();
    
    // Navigate to login screen
    Navigator.of(context).pushNamedAndRemoveUntil(
      '/login',
      (route) => false,
    );
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return FutureBuilder<String>(
      future: getUserInitials(ref),
      builder: (context, snapshot) {
        final userInitials = snapshot.data ?? 'US';
        
        return GestureDetector(
          onTap: onTap ?? () {
            _showUserMenu(context, ref);
          },
          child: CircleAvatar(
            radius: radius,
            backgroundColor: AppTheme.primaryContainer,
            child: Text(
              userInitials,
              style: GoogleFonts.ibmPlexSans(
                fontSize: radius > 20 ? 13 : 11,
                fontWeight: FontWeight.w700,
                color: AppTheme.primary,
              ),
            ),
          ),
        );
      },
    );
  }
}

/// Icon button version for AppBar actions
class UserProfileIconButton extends ConsumerWidget {
  final VoidCallback? onTap;
  final String? tooltip;

  const UserProfileIconButton({
    super.key,
    this.onTap,
    this.tooltip = 'User Profile',
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return IconButton(
      icon: CircleAvatar(
        radius: 12,
        backgroundColor: AppTheme.primaryContainer,
        child: FutureBuilder<String>(
          future: getUserInitials(ref),
          builder: (context, snapshot) {
            final initials = snapshot.data ?? 'US';
            return Text(
              initials,
              style: GoogleFonts.ibmPlexSans(
                fontSize: 9,
                fontWeight: FontWeight.w700,
                color: AppTheme.primary,
              ),
            );
          },
        ),
      ),
      onPressed: onTap ?? () {
        _showUserMenu(context, ref);
      },
      tooltip: tooltip,
    );
  }
  
  // Copy the same methods from UserProfileWidget
  void _showUserMenu(BuildContext context, WidgetRef ref) {
    final authState = ref.read(authProvider);
    final employee = authState.employee;
    
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => Container(
        padding: const EdgeInsets.all(20),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // User info header
            Row(
              children: [
                CircleAvatar(
                  radius: 24,
                  backgroundColor: AppTheme.primaryContainer,
                  child: FutureBuilder<String>(
                    future: getUserInitials(ref),
                    builder: (context, snapshot) {
                      final initials = snapshot.data ?? 'US';
                      return Text(
                        initials,
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: AppTheme.primary,
                        ),
                      );
                    },
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      if (employee != null) ...[
                        Text(
                          '${employee.firstName} ${employee.lastName}',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 18,
                            fontWeight: FontWeight.w600,
                            color: AppTheme.onSurface,
                          ),
                        ),
                        Text(
                          employee.email,
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 14,
                            color: AppTheme.onSurfaceVariant,
                          ),
                        ),
                      ] else ...[
                        Text(
                          'User',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 18,
                            fontWeight: FontWeight.w600,
                            color: AppTheme.onSurface,
                          ),
                        ),
                        Text(
                          'Logged in',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 14,
                            color: AppTheme.onSurfaceVariant,
                          ),
                        ),
                      ],
                    ],
                  ),
                ),
                IconButton(
                  onPressed: () => Navigator.pop(context),
                  icon: const Icon(Icons.close),
                ),
              ],
            ),
            const SizedBox(height: 24),
            
            // Menu options
            ListTile(
              leading: const Icon(Icons.person_outline),
              title: Text(
                'Profile',
                style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w500),
              ),
              onTap: () {
                Navigator.pop(context);
                Navigator.pushNamed(context, AppRoutes.profileScreen);
              },
            ),
            const Divider(),
            ListTile(
              leading: const Icon(Icons.logout, color: AppTheme.error),
              title: Text(
                'Logout',
                style: GoogleFonts.ibmPlexSans(
                  fontWeight: FontWeight.w500,
                  color: AppTheme.error,
                ),
              ),
              onTap: () {
                Navigator.pop(context);
                _showLogoutConfirmation(context, ref);
              },
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  void _showLogoutConfirmation(BuildContext context, WidgetRef ref) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Text(
          'Logout?',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
          ),
        ),
        content: Text(
          'Are you sure you want to logout? You will need to login again to continue.',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            color: AppTheme.onSurfaceVariant,
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text(
              'Cancel',
              style: GoogleFonts.ibmPlexSans(color: AppTheme.muted),
            ),
          ),
          FilledButton(
            onPressed: () {
              Navigator.pop(context); // Close dialog
              _performLogout(context, ref);
            },
            style: FilledButton.styleFrom(backgroundColor: AppTheme.error),
            child: Text(
              'Logout',
              style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w600),
            ),
          ),
        ],
      ),
    );
  }

  void _performLogout(BuildContext context, WidgetRef ref) {
    // Clear auth state
    final authNotifier = ref.read(authProvider.notifier);
    authNotifier.logout();
    
    // Navigate to login screen
    Navigator.of(context).pushNamedAndRemoveUntil(
      '/login',
      (route) => false,
    );
  }
  
  Future<String> getUserInitials(WidgetRef ref) async {
    final authState = ref.read(authProvider);
    final employee = authState.employee;
    
    // Debug: Print auth state info
    print('AuthState isAuthenticated: ${authState.isAuthenticated}');
    print('Employee: ${employee?.toString()}');
    
    if (employee != null) {
      final firstName = employee.firstName.trim();
      final lastName = employee.lastName.trim();
      
      print('FirstName: "$firstName", LastName: "$lastName"');
      
      if (firstName.isNotEmpty && lastName.isNotEmpty) {
        final initials = '${firstName[0]}${lastName[0]}'.toUpperCase();
        print('Generated initials: $initials');
        return initials;
      } else if (firstName.isNotEmpty) {
        final initials = firstName.substring(0, firstName.length > 1 ? 2 : 1).toUpperCase();
        print('Generated initials from firstName: $initials');
        return initials;
      } else if (lastName.isNotEmpty) {
        final initials = lastName.substring(0, lastName.length > 1 ? 2 : 1).toUpperCase();
        print('Generated initials from lastName: $initials');
        return initials;
      }
    }
    
    // Fallback: Get employee name from config (like dashboard does)
    print('Auth provider has no employee data, checking config');
    
    try {
      final configRepo = ref.read(configRepositoryProvider);
      final employeeName = await configRepo.getConfig('employee_name');
      
      if (employeeName != null && employeeName.isNotEmpty) {
        print('Found employee name in config: $employeeName');
        final nameParts = employeeName.trim().split(' ');
        if (nameParts.length >= 2) {
          final initials = '${nameParts[0][0]}${nameParts[1][0]}'.toUpperCase();
          print('Generated initials from config name: $initials');
          return initials;
        } else if (nameParts.isNotEmpty && nameParts[0].isNotEmpty) {
          final initials = nameParts[0].substring(0, nameParts[0].length > 1 ? 2 : 1).toUpperCase();
          print('Generated initials from config single name: $initials');
          return initials;
        }
      }
    } catch (e) {
      print('Error accessing config: $e');
    }
    
    print('Using ultimate fallback: US');
    return 'US'; // Ultimate fallback
  }
}
