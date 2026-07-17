import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../routes/app_routes.dart';
import '../../../theme/app_theme.dart';
import '../../../data/services/api_service.dart';
import '../../../data/database/app_database.dart';
import '../../../data/repositories/config_repository.dart';
import '../../../data/repositories/database_provider.dart';
import '../../../providers/auth_provider.dart';
import '../../../data/models/employee_model.dart';
import './user_selection_widget.dart';

class PasscodeEntryWidget extends ConsumerStatefulWidget {
  final PosUser user;
  final VoidCallback onBack;

  const PasscodeEntryWidget({
    super.key,
    required this.user,
    required this.onBack,
  });

  @override
  ConsumerState<PasscodeEntryWidget> createState() => _PasscodeEntryWidgetState();
}

class _PasscodeEntryWidgetState extends ConsumerState<PasscodeEntryWidget>
    with SingleTickerProviderStateMixin {
  String _passcode = '';
  bool _isLoading = false;
  bool _hasError = false;
  late AnimationController _shakeController;
  late Animation<double> _shakeAnimation;

  @override
  void initState() {
    super.initState();
    _shakeController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 400),
    );
    _shakeAnimation = Tween<double>(begin: 0, end: 1).animate(
      CurvedAnimation(parent: _shakeController, curve: Curves.elasticIn),
    );
  }

  @override
  void dispose() {
    _shakeController.dispose();
    super.dispose();
  }

  void _onKeyPress(String key) {
    if (_isLoading) return;
    if (_passcode.length >= 4) return;

    setState(() {
      _hasError = false;
      _passcode += key;
    });

    if (_passcode.length == 4) {
      _verifyPasscode();
    }
  }

  void _onDelete() {
    if (_isLoading || _passcode.isEmpty) return;
    setState(() {
      _hasError = false;
      _passcode = _passcode.substring(0, _passcode.length - 1);
    });
  }

  Future<void> _verifyPasscode() async {
    setState(() => _isLoading = true);

    try {
      final apiService = ref.read(apiServiceProvider);
      
      final response = await apiService.post(
        '/api/login/pin',
        data: {
          'person_id': widget.user.id,
          'pin': _passcode,
        },
      );

      if (!mounted) return;

      if (response.data['success'] == true) {
        print('PIN Debug - API response successful, extracting employee data');
        
        // Extract employee data from API response
        final employeeData = response.data['employee'];
        final token = response.data['token'] as String?;
        
        print('PIN Debug - Employee data: $employeeData');
        print('PIN Debug - Token: $token');
        
        // Create EmployeeModel with permissions from API response
        print('PIN Debug - About to create EmployeeModel from JSON');
        EmployeeModel employee;
        try {
          employee = EmployeeModel.fromJson(employeeData);
          print('PIN Debug - EmployeeModel created: ${employee.firstName} ${employee.lastName}');
          print('PIN Debug - Modules loaded: ${employee.modules.length}');
        } catch (e) {
          print('PIN Debug - Error creating EmployeeModel: $e');
          print('PIN Debug - Employee data that failed: $employeeData');
          rethrow;
        }
        
        // Save token and employee info to SharedPreferences
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', token ?? '');
        await prefs.setInt('person_id', employee.personId);
        await prefs.setString('username', employee.username);
        await prefs.setString('first_name', employee.firstName);
        await prefs.setString('last_name', employee.lastName);
        await prefs.setString('email', employee.email);
        await prefs.setString('phone_number', employee.phoneNumber);
        
        // Update auth provider with full employee data (including permissions)
        print('PIN Debug - About to call updateAuthState');
        final authNotifier = ref.read(authProvider.notifier);
        authNotifier.updateAuthState(employee, token);
        print('PIN Debug - updateAuthState completed');
        
        // Save employee location permissions
        final db = ref.read(appDatabaseProvider);
        final configRepo = ref.read(configRepositoryProvider);
        
        // Save person_id and employee info to config
        await configRepo.setConfig('person_id', widget.user.id);
        await configRepo.setConfig('employee_name', widget.user.name);
        await configRepo.setConfig('employee_role', widget.user.role);
        await configRepo.setConfig('login_time', DateTime.now().toIso8601String());
        
        final personId = int.parse(widget.user.id);
        
        // Clear existing permissions for this employee
        await (db.delete(db.employeeLocationPermissions)
          ..where((t) => t.personId.equals(personId))
        ).go();
        
        // Save new location permissions
        if (widget.user.allowedLocations != null && widget.user.allowedLocations!.isNotEmpty) {
          for (final loc in widget.user.allowedLocations!) {
            await db.into(db.employeeLocationPermissions).insert(
              EmployeeLocationPermissionsCompanion.insert(
                personId: personId,
                locationId: loc['location_id'] is String 
                    ? int.parse(loc['location_id'] as String)
                    : loc['location_id'] as int,
                module: 'items',
              ),
            );
          }
          
          // Check if user has a previously selected location
          final savedLocationId = await configRepo.getConfig('selected_location_id');
          final allowedLocationIds = widget.user.allowedLocations!
              .map((loc) => loc['location_id'] is String 
                  ? int.parse(loc['location_id'] as String)
                  : loc['location_id'] as int)
              .toList();
          
          // If saved location is still valid, keep it; otherwise use first allowed location
          if (savedLocationId != null && 
              savedLocationId.isNotEmpty &&
              allowedLocationIds.contains(int.tryParse(savedLocationId))) {
            // Keep existing selection
          } else {
            // Set first allowed location as default
            final firstLocationId = widget.user.allowedLocations![0]['location_id'] is String 
                ? int.parse(widget.user.allowedLocations![0]['location_id'] as String)
                : widget.user.allowedLocations![0]['location_id'] as int;
            await configRepo.setConfig('selected_location_id', firstLocationId.toString());
          }
        }
        
        // Auth state already updated via updateAuthState above
        print('PIN Debug - Auth state updated with permissions from API response');
        
        // Success - navigate to dashboard
        if (!mounted) return;
        print('PIN Debug - About to show success SnackBar');
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(
              'Welcome, ${widget.user.name.split(' ').first}! Shift started.',
              style: GoogleFonts.ibmPlexSans(color: Colors.white),
            ),
            backgroundColor: AppTheme.success,
            duration: const Duration(seconds: 2),
          ),
        );
        
        if (!mounted) return;
        print('PIN Debug - About to navigate to dashboard');
        Navigator.pushNamedAndRemoveUntil(
          context,
          AppRoutes.dashboardScreen,
          (route) => false,
        );
        print('PIN Debug - Navigation to dashboard completed');
      } else {
        // Invalid PIN
        setState(() {
          _isLoading = false;
          _hasError = true;
          _passcode = '';
        });
        _shakeController.forward(from: 0);
      }
    } catch (e) {
      print('PIN Debug - Exception in PIN login: $e');
      print('PIN Debug - Stack trace: ${StackTrace.current}');
      
      if (!mounted) return;
      
      // Error occurred
      setState(() {
        _isLoading = false;
        _hasError = true;
        _passcode = '';
      });
      _shakeController.forward(from: 0);
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            'Login error: $e',
            style: GoogleFonts.ibmPlexSans(color: Colors.white),
          ),
          backgroundColor: AppTheme.error,
          duration: const Duration(seconds: 2),
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        // User avatar + name
        CircleAvatar(
          radius: 32,
          backgroundColor: widget.user.avatarColor.withAlpha(30),
          child: Text(
            widget.user.initials,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 20,
              fontWeight: FontWeight.w700,
              color: widget.user.avatarColor,
            ),
          ),
        ),
        const SizedBox(height: 10),
        Text(
          widget.user.name,
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: AppTheme.onSurface,
          ),
        ),
        const SizedBox(height: 2),
        Text(
          widget.user.role,
          style: GoogleFonts.ibmPlexSans(fontSize: 13, color: AppTheme.muted),
        ),
        const SizedBox(height: 24),

        // Passcode dots
        AnimatedBuilder(
          animation: _shakeAnimation,
          builder: (context, child) {
            final offset = _hasError
                ? ((_shakeAnimation.value * 4).round() % 2 == 0 ? -8.0 : 8.0) *
                      _shakeAnimation.value
                : 0.0;
            return Transform.translate(offset: Offset(offset, 0), child: child);
          },
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: List.generate(4, (index) {
              final filled = index < _passcode.length;
              return AnimatedContainer(
                duration: const Duration(milliseconds: 150),
                margin: const EdgeInsets.symmetric(horizontal: 8),
                width: 18,
                height: 18,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: _hasError
                      ? AppTheme.error
                      : filled
                      ? AppTheme.primary
                      : Colors.transparent,
                  border: Border.all(
                    color: _hasError
                        ? AppTheme.error
                        : filled
                        ? AppTheme.primary
                        : AppTheme.outline,
                    width: 2,
                  ),
                ),
              );
            }),
          ),
        ),

        if (_hasError) ...[
          const SizedBox(height: 10),
          Text(
            'Incorrect passcode. Try again.',
            style: GoogleFonts.ibmPlexSans(
              fontSize: 12,
              color: AppTheme.error,
              fontWeight: FontWeight.w500,
            ),
          ),
        ],

        const SizedBox(height: 28),

        // Numpad
        _buildNumpad(),

        const SizedBox(height: 20),

        // Switch user
        TextButton.icon(
          onPressed: _isLoading ? null : widget.onBack,
          icon: const Icon(Icons.swap_horiz_rounded, size: 16),
          label: const Text('Switch User'),
          style: TextButton.styleFrom(
            foregroundColor: AppTheme.muted,
            textStyle: GoogleFonts.ibmPlexSans(
              fontSize: 13,
              fontWeight: FontWeight.w500,
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildNumpad() {
    final keys = [
      ['1', '2', '3'],
      ['4', '5', '6'],
      ['7', '8', '9'],
      ['', '0', 'del'],
    ];

    return Column(
      children: keys.map((row) {
        return Padding(
          padding: const EdgeInsets.only(bottom: 10),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: row.map((key) {
              if (key.isEmpty) {
                return const SizedBox(width: 72, height: 56);
              }
              if (key == 'del') {
                return _NumpadKey(
                  onTap: _onDelete,
                  child: _isLoading
                      ? const SizedBox(
                          width: 18,
                          height: 18,
                          child: CircularProgressIndicator(
                            strokeWidth: 2,
                            color: AppTheme.muted,
                          ),
                        )
                      : const Icon(
                          Icons.backspace_outlined,
                          size: 20,
                          color: AppTheme.muted,
                        ),
                );
              }
              return _NumpadKey(
                onTap: () => _onKeyPress(key),
                child: Text(
                  key,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 22,
                    fontWeight: FontWeight.w600,
                    color: AppTheme.onSurface,
                  ),
                ),
              );
            }).toList(),
          ),
        );
      }).toList(),
    );
  }
}

class _NumpadKey extends StatelessWidget {
  final VoidCallback onTap;
  final Widget child;

  const _NumpadKey({required this.onTap, required this.child});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 8),
      child: Material(
        color: AppTheme.surfaceVariant,
        borderRadius: BorderRadius.circular(12),
        child: InkWell(
          onTap: onTap,
          borderRadius: BorderRadius.circular(12),
          child: SizedBox(width: 72, height: 56, child: Center(child: child)),
        ),
      ),
    );
  }
}
