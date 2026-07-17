import '../../core/app_export.dart';
import './widgets/login_header_widget.dart';
import './widgets/passcode_entry_widget.dart';
import './widgets/user_selection_widget.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  PosUser? _selectedUser;

  void _onUserSelected(PosUser user) {
    setState(() => _selectedUser = user);
  }

  void _onBack() {
    setState(() => _selectedUser = null);
  }

  @override
  Widget build(BuildContext context) {
    final isTablet = MediaQuery.of(context).size.width >= 600;
    final size = MediaQuery.of(context).size;

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: SafeArea(
        child: isTablet
            ? _TabletLayout(
                selectedUser: _selectedUser,
                onUserSelected: _onUserSelected,
                onBack: _onBack,
                size: size,
              )
            : _PhoneLayout(
                selectedUser: _selectedUser,
                onUserSelected: _onUserSelected,
                onBack: _onBack,
                size: size,
              ),
      ),
    );
  }
}

class _PhoneLayout extends StatelessWidget {
  final Size size;
  final PosUser? selectedUser;
  final void Function(PosUser) onUserSelected;
  final VoidCallback onBack;

  const _PhoneLayout({
    required this.size,
    required this.selectedUser,
    required this.onUserSelected,
    required this.onBack,
  });

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      child: ConstrainedBox(
        constraints: BoxConstraints(
          minHeight:
              size.height -
              MediaQuery.of(context).padding.top -
              MediaQuery.of(context).padding.bottom,
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const LoginHeaderWidget(),
            Padding(
              padding: const EdgeInsets.fromLTRB(24, 0, 24, 32),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  if (selectedUser == null) ...[
                    const SizedBox(height: 8),
                    UserSelectionWidget(onUserSelected: onUserSelected),
                  ] else ...[
                    PasscodeEntryWidget(
                      user: selectedUser!,
                      onBack: onBack,
                    ),
                  ],
                  const SizedBox(height: 24),
                  _FooterText(),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _TabletLayout extends StatelessWidget {
  final Size size;
  final PosUser? selectedUser;
  final void Function(PosUser) onUserSelected;
  final VoidCallback onBack;

  const _TabletLayout({
    required this.size,
    required this.selectedUser,
    required this.onUserSelected,
    required this.onBack,
  });

  @override
  Widget build(BuildContext context) {
    return Center(
      child: SingleChildScrollView(
        padding: const EdgeInsets.symmetric(vertical: 40),
        child: SizedBox(
          width: selectedUser != null ? 400 : 520,
          child: Container(
            decoration: BoxDecoration(
              color: AppTheme.surface,
              borderRadius: BorderRadius.circular(20),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withAlpha(20),
                  blurRadius: 32,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const LoginHeaderWidget(isCard: true),
                Padding(
                  padding: const EdgeInsets.fromLTRB(32, 0, 32, 32),
                  child: Column(
                    children: [
                      if (selectedUser == null)
                        UserSelectionWidget(onUserSelected: onUserSelected)
                      else
                        PasscodeEntryWidget(
                          user: selectedUser!,
                          onBack: onBack,
                        ),
                      const SizedBox(height: 24),
                      _FooterText(),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _FooterText extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Text(
      'Vendbox POS · Powered by Truebits Technologies',
      style: GoogleFonts.ibmPlexSans(
        fontSize: 11,
        color: AppTheme.muted,
        fontWeight: FontWeight.w400,
      ),
      textAlign: TextAlign.center,
    );
  }
}
