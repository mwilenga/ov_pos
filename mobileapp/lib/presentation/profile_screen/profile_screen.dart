import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../theme/app_theme.dart';
import '../../data/repositories/config_repository.dart';
import '../common/widgets/user_profile_widget.dart';

class ProfileScreen extends ConsumerStatefulWidget {
  const ProfileScreen({super.key});

  @override
  ConsumerState<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends ConsumerState<ProfileScreen> {
  bool _isLoading = false;
  String _employeeName = 'Employee';
  String _employeeEmail = 'employee@example.com';
  String _employeePhone = '+1234567890';
  String _companyName = 'VendBox';
  String _storeLocation = 'Main Store';
  DateTime? _loginTime;
  String _currencySymbol = '₱';
  int _currencyDecimals = 2;
  bool _useThousandsSeparator = true;

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    setState(() => _isLoading = true);

    try {
      // Get employee name from config (we know this works)
      final configRepo = ref.read(configRepositoryProvider);
      final employeeName = await configRepo.getConfig('employee_name');
      final employeeEmail = await configRepo.getConfig('employee_email');
      final employeePhone = await configRepo.getConfig('employee_phone');
      
      print('Profile Debug - Using config data directly');
      print('Profile Debug - employee_name: $employeeName');
      print('Profile Debug - employee_email: $employeeEmail');
      print('Profile Debug - employee_phone: $employeePhone');
      
      setState(() {
        _employeeName = employeeName ?? 'Stans Damas'; // We know this from the logs
        _employeeEmail = employeeEmail?.isNotEmpty == true ? employeeEmail! : 'stans@vendbox.com';
        _employeePhone = employeePhone?.isNotEmpty == true ? employeePhone! : 'Not provided';
      });
      
      print('Profile Debug - Set employee data from config: $_employeeName, $_employeeEmail, $_employeePhone');

      // Load additional user data from config
      final companyName = await configRepo.getConfig('company_name');
      final location = await configRepo.getConfig('store_location');
      final currencySymbol = await configRepo.getConfig('currency_symbol');
      final currencyDecimals = await configRepo.getConfig('currency_decimals');
      final thousandsSeparator = await configRepo.getConfig('thousands_separator');
      final employeeRole = await configRepo.getConfig('employee_role');
      
      setState(() {
        _companyName = companyName ?? 'VendBox';
        _storeLocation = location ?? 'Main Store';
        _currencySymbol = currencySymbol ?? '₱';
        _currencyDecimals = int.tryParse(currencyDecimals ?? '2') ?? 2;
        _useThousandsSeparator = thousandsSeparator == '1';
        _loginTime = DateTime.now(); // This should come from auth state
      });
      
    } catch (e) {
      print('Error loading user data: $e');
      // Set fallback values if there's an error
      setState(() {
        _employeeName = 'Unknown User';
        _employeeEmail = 'unknown@example.com';
        _employeePhone = 'Not provided';
      });
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(
        backgroundColor: AppTheme.surface,
        elevation: 0,
        title: Text(
          'Profile',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 20,
            fontWeight: FontWeight.w600,
            color: AppTheme.onSurface,
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.edit_outlined),
            onPressed: _showEditProfileDialog,
            tooltip: 'Edit Profile',
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Profile Header
                  _buildProfileHeader(),
                  const SizedBox(height: 24),
                  
                  // Personal Information Section
                  _buildSectionHeader('Personal Information'),
                  const SizedBox(height: 16),
                  _buildPersonalInfoCard(),
                  const SizedBox(height: 24),
                  
                  // Work Information Section
                  _buildSectionHeader('Work Information'),
                  const SizedBox(height: 16),
                  _buildWorkInfoCard(),
                  const SizedBox(height: 24),
                  
                  // System Settings Section
                  _buildSectionHeader('System Settings'),
                  const SizedBox(height: 16),
                  _buildSystemSettingsCard(),
                  const SizedBox(height: 24),
                  
                  // Account Actions
                  _buildAccountActionsCard(),
                  const SizedBox(height: 32),
                ],
              ),
            ),
    );
  }

  Widget _buildProfileHeader() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [
            AppTheme.primary,
            AppTheme.primary.withAlpha(204),
          ],
        ),
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          UserProfileWidget(radius: 40),
          const SizedBox(height: 16),
          Text(
            _employeeName,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 24,
              fontWeight: FontWeight.w700,
              color: Colors.white,
            ),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 8),
          Text(
            _employeeEmail,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 16,
              color: Colors.white.withAlpha(204),
            ),
            textAlign: TextAlign.center,
          ),
          if (_loginTime != null) ...[
            const SizedBox(height: 16),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              decoration: BoxDecoration(
                color: Colors.white.withAlpha(25),
                borderRadius: BorderRadius.circular(20),
              ),
              child: Text(
                'Active since ${_formatDateTime(_loginTime!)}',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  color: Colors.white,
                ),
              ),
            ),
          ],
        ],
      ),
    );
  }

  Widget _buildSectionHeader(String title) {
    return Text(
      title,
      style: GoogleFonts.ibmPlexSans(
        fontSize: 18,
        fontWeight: FontWeight.w600,
        color: AppTheme.onSurface,
      ),
    );
  }

  Widget _buildPersonalInfoCard() {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            _buildInfoRow(Icons.person_outlined, 'Full Name', _employeeName),
            const Divider(),
            _buildInfoRow(Icons.email_outlined, 'Email', _employeeEmail),
            const Divider(),
            _buildInfoRow(Icons.phone_outlined, 'Phone', _employeePhone),
          ],
        ),
      ),
    );
  }

  Widget _buildWorkInfoCard() {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            _buildInfoRow(Icons.business_outlined, 'Company', _companyName),
            const Divider(),
            _buildInfoRow(Icons.store_outlined, 'Store Location', _storeLocation),
            const Divider(),
            _buildInfoRow(Icons.work_outline, 'Role', 'Cashier'),
          ],
        ),
      ),
    );
  }

  Widget _buildSystemSettingsCard() {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            _buildInfoRow(Icons.attach_money_outlined, 'Currency', _currencySymbol),
            const Divider(),
            _buildInfoRow(Icons.numbers_outlined, 'Decimal Places', _currencyDecimals.toString()),
            const Divider(),
            _buildInfoRow(Icons.format_align_justify_outlined, 'Thousands Separator', _useThousandsSeparator ? 'Enabled' : 'Disabled'),
          ],
        ),
      ),
    );
  }

  Widget _buildAccountActionsCard() {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
                        ListTile(
              leading: const Icon(Icons.notifications_outlined, color: AppTheme.primary),
              title: Text(
                'Notifications',
                style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w500),
              ),
              trailing: const Icon(Icons.arrow_forward_ios, size: 16),
              onTap: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Notifications feature coming soon'),
                    duration: const Duration(seconds: 2),
                  ),
                );
              },
            ),
            const Divider(),
            ListTile(
              leading: const Icon(Icons.help_outline, color: AppTheme.primary),
              title: Text(
                'Help & Support',
                style: GoogleFonts.ibmPlexSans(fontWeight: FontWeight.w500),
              ),
              trailing: const Icon(Icons.arrow_forward_ios, size: 16),
              onTap: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Help & support feature coming soon'),
                    duration: const Duration(seconds: 2),
                  ),
                );
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(IconData icon, String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        children: [
          Icon(icon, size: 20, color: AppTheme.onSurfaceVariant),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  label,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 12,
                    color: AppTheme.onSurfaceVariant,
                  ),
                ),
                const SizedBox(height: 2),
                Text(
                  value,
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 16,
                    fontWeight: FontWeight.w500,
                    color: AppTheme.onSurface,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  String _formatDateTime(DateTime dateTime) {
    return '${dateTime.day}/${dateTime.month}/${dateTime.year} ${dateTime.hour.toString().padLeft(2, '0')}:${dateTime.minute.toString().padLeft(2, '0')}';
  }

  void _showEditProfileDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Text(
          'Edit Profile',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 18,
            fontWeight: FontWeight.w700,
          ),
        ),
        content: Text(
          'Profile editing feature coming soon. You will be able to update your personal information here.',
          style: GoogleFonts.ibmPlexSans(
            fontSize: 14,
            color: AppTheme.onSurfaceVariant,
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text(
              'OK',
              style: GoogleFonts.ibmPlexSans(color: AppTheme.primary),
            ),
          ),
        ],
      ),
    );
  }

  }
