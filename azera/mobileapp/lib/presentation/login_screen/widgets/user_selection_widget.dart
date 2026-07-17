import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:drift/drift.dart' as drift;
import '../../../theme/app_theme.dart';
import '../../../data/services/api_service.dart';
import '../../../data/repositories/config_repository.dart';
import '../../../data/database/app_database.dart';
import '../../../data/repositories/database_provider.dart';

class PosUser {
  final String id;
  final String name;
  final String role;
  final String initials;
  final Color avatarColor;
  final List<Map<String, dynamic>>? allowedLocations;

  const PosUser({
    required this.id,
    required this.name,
    required this.role,
    required this.initials,
    required this.avatarColor,
    this.allowedLocations,
  });
}

class UserSelectionWidget extends ConsumerStatefulWidget {
  final void Function(PosUser user) onUserSelected;

  const UserSelectionWidget({super.key, required this.onUserSelected});

  @override
  ConsumerState<UserSelectionWidget> createState() => _UserSelectionWidgetState();
}

class _UserSelectionWidgetState extends ConsumerState<UserSelectionWidget> {
  bool _isLoading = true;
  List<PosUser> _users = [];
  String? _error;

  @override
  void initState() {
    super.initState();
    _fetchUsers();
  }

  Future<void> _fetchUsers() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });

    try {
      final apiService = ref.read(apiServiceProvider);
      final configRepo = ref.read(configRepositoryProvider);
      final response = await apiService.get('/api/employees_active');

      if (response.data['success'] == true) {
        // Save all config values if provided
        if (response.data['config'] != null) {
          final config = response.data['config'] as Map<String, dynamic>;
          if (config['currency_symbol'] != null) {
            await configRepo.setConfig('currency_symbol', config['currency_symbol']);
          }
          if (config['currency_decimals'] != null) {
            await configRepo.setConfig('currency_decimals', config['currency_decimals'].toString());
          }
          if (config['thousands_separator'] != null) {
            await configRepo.setConfig('thousands_separator', config['thousands_separator'].toString());
          }
          if (config['company_name'] != null) {
            await configRepo.setConfig('company_name', config['company_name']);
          }
          if (config['company_address'] != null) {
            await configRepo.setConfig('company_address', config['company_address']);
          }
          if (config['company_phone'] != null) {
            await configRepo.setConfig('company_phone', config['company_phone']);
          }
          if (config['company_email'] != null) {
            await configRepo.setConfig('company_email', config['company_email']);
          }
          if (config['company_website'] != null) {
            await configRepo.setConfig('company_website', config['company_website']);
          }
          if (config['company_logo'] != null) {
            await configRepo.setConfig('company_logo', config['company_logo']);
          }
          if (config['default_tax_1_rate'] != null) {
            await configRepo.setConfig('default_tax_1_rate', config['default_tax_1_rate']);
          }
          if (config['default_tax_1_name'] != null) {
            await configRepo.setConfig('default_tax_1_name', config['default_tax_1_name']);
          }
          if (config['return_policy'] != null) {
            await configRepo.setConfig('return_policy', config['return_policy']);
          }
          if (config['register_name'] != null) {
            await configRepo.setConfig('register_name', config['register_name']);
          }
          
          // Save stock locations to database
          if (config['stock_locations'] != null) {
            final db = ref.read(appDatabaseProvider);
            final stockLocations = config['stock_locations'] as List;
            
            for (final locData in stockLocations) {
              final loc = locData as Map<String, dynamic>;
              await db.into(db.stockLocations).insertOnConflictUpdate(
                StockLocationsCompanion.insert(
                  locationId: drift.Value(loc['location_id'] is String 
                      ? int.parse(loc['location_id'] as String)
                      : loc['location_id'] as int),
                  locationName: loc['location_name'] as String,
                  deleted: const drift.Value(false),
                ),
              );
            }
          }
        }

        final employeesData = response.data['employees'] as List;
        final users = employeesData.map((emp) {
          final firstName = emp['first_name'] ?? '';
          final lastName = emp['last_name'] ?? '';
          final fullName = '$firstName $lastName'.trim();
          final initials = _getInitials(firstName, lastName);
          final color = _getColorForEmployee(emp['person_id']);

          return PosUser(
            id: emp['person_id'].toString(),
            name: fullName,
            role: emp['username'] ?? 'Employee',
            initials: initials,
            avatarColor: color,
            allowedLocations: emp['allowed_locations'] != null 
              ? List<Map<String, dynamic>>.from(emp['allowed_locations'])
              : null,
          );
        }).toList();

        if (mounted) {
          setState(() {
            _users = users;
            _isLoading = false;
          });
        }
      } else {
        throw Exception(response.data['message'] ?? 'Failed to load employees');
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = 'Unable to load users. Please try again.';
          _isLoading = false;
        });
      }
    }
  }

  String _getInitials(String firstName, String lastName) {
    final first = firstName.isNotEmpty ? firstName[0].toUpperCase() : '';
    final last = lastName.isNotEmpty ? lastName[0].toUpperCase() : '';
    return first + last;
  }

  Color _getColorForEmployee(dynamic personId) {
    final colors = [
      const Color(0xFF1A237E),
      const Color(0xFF00897B),
      const Color(0xFFE65100),
      const Color(0xFF6A1B9A),
      const Color(0xFF1565C0),
      const Color(0xFF2E7D32),
      const Color(0xFFC62828),
      const Color(0xFF5E35B1),
    ];
    final id = personId is int ? personId : int.tryParse(personId.toString()) ?? 0;
    return colors[id % colors.length];
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return _buildLoadingState();
    }

    if (_error != null) {
      return _buildErrorState();
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.center,
      children: [
        Text(
          'Select Your Account',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 16,
            fontWeight: FontWeight.w600,
            color: AppTheme.onSurface,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          'Tap your name to continue',
          style: GoogleFonts.ibmPlexSans(fontSize: 13, color: AppTheme.muted),
        ),
        const SizedBox(height: 16),
        GridView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2,
            crossAxisSpacing: 12,
            mainAxisSpacing: 12,
            childAspectRatio: 1.6,
          ),
          itemCount: _users.length,
          itemBuilder: (context, index) {
            return _UserCard(
              user: _users[index],
              onTap: () => widget.onUserSelected(_users[index]),
            );
          },
        ),
      ],
    );
  }

  Widget _buildLoadingState() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          height: 18,
          width: 160,
          decoration: BoxDecoration(
            color: AppTheme.outlineVariant,
            borderRadius: BorderRadius.circular(4),
          ),
        ),
        const SizedBox(height: 16),
        GridView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2,
            crossAxisSpacing: 12,
            mainAxisSpacing: 12,
            childAspectRatio: 1.6,
          ),
          itemCount: 6,
          itemBuilder: (context, index) {
            return Container(
              decoration: BoxDecoration(
                color: AppTheme.outlineVariant.withAlpha(80),
                borderRadius: BorderRadius.circular(12),
              ),
            );
          },
        ),
      ],
    );
  }

  Widget _buildErrorState() {
    return Column(
      children: [
        const SizedBox(height: 16),
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: AppTheme.errorContainer,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: AppTheme.error.withAlpha(60)),
          ),
          child: Row(
            children: [
              const Icon(
                Icons.error_outline_rounded,
                color: AppTheme.error,
                size: 20,
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Text(
                  _error!,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    color: AppTheme.error,
                  ),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 16),
        OutlinedButton.icon(
          onPressed: _fetchUsers,
          icon: const Icon(Icons.refresh_rounded, size: 18),
          label: const Text('Retry'),
        ),
      ],
    );
  }
}

class _UserCard extends StatelessWidget {
  final PosUser user;
  final VoidCallback onTap;

  const _UserCard({required this.user, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Container(
          decoration: BoxDecoration(
            color: AppTheme.surface,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: AppTheme.outlineVariant, width: 1),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withAlpha(8),
                blurRadius: 6,
                offset: const Offset(0, 2),
              ),
            ],
          ),
          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
          child: Row(
            children: [
              CircleAvatar(
                radius: 20,
                backgroundColor: user.avatarColor.withAlpha(30),
                child: Text(
                  user.initials,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 13,
                    fontWeight: FontWeight.w700,
                    color: user.avatarColor,
                  ),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      user.name,
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 13,
                        fontWeight: FontWeight.w600,
                        color: AppTheme.onSurface,
                      ),
                      overflow: TextOverflow.ellipsis,
                      maxLines: 1,
                    ),
                    const SizedBox(height: 2),
                    Text(
                      user.role,
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 11,
                        color: AppTheme.muted,
                      ),
                      overflow: TextOverflow.ellipsis,
                      maxLines: 1,
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
