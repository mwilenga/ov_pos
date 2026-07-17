import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';

class DemoCredentialsWidget extends StatelessWidget {
  const DemoCredentialsWidget({super.key});

  static const String _demoEmail = 'cashier@posregister.io';
  static const String _demoPassword = 'Shift@2024';

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppTheme.infoContainer,
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: AppTheme.info.withAlpha(51), width: 1),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              const Icon(
                Icons.info_outline_rounded,
                size: 15,
                color: AppTheme.info,
              ),
              const SizedBox(width: 6),
              Text(
                'Demo Credentials',
                style: GoogleFonts.ibmPlexSans(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  color: AppTheme.info,
                  letterSpacing: 0.3,
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Builder(
            builder: (context) => _CredentialRow(
              label: 'Email',
              value: _demoEmail,
              onCopy: () {
                Clipboard.setData(const ClipboardData(text: _demoEmail));
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Email copied', style: GoogleFonts.ibmPlexSans()),
                    backgroundColor: AppTheme.onSurface,
                    duration: const Duration(seconds: 2),
                  ),
                );
              },
            ),
          ),
          const SizedBox(height: 6),
          Builder(
            builder: (context) => _CredentialRow(
              label: 'Password',
              value: _demoPassword,
              onCopy: () {
                Clipboard.setData(const ClipboardData(text: _demoPassword));
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(
                    content: Text('Password copied', style: GoogleFonts.ibmPlexSans()),
                    backgroundColor: AppTheme.onSurface,
                    duration: const Duration(seconds: 2),
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

class _CredentialRow extends StatelessWidget {
  final String label;
  final String value;
  final VoidCallback onCopy;

  const _CredentialRow({
    required this.label,
    required this.value,
    required this.onCopy,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        SizedBox(
          width: 60,
          child: Text(
            label,
            style: GoogleFonts.ibmPlexSans(
              fontSize: 11,
              fontWeight: FontWeight.w500,
              color: AppTheme.muted,
            ),
          ),
        ),
        Expanded(
          child: Text(
            value,
            style: GoogleFonts.ibmPlexMono(
              fontSize: 12,
              fontWeight: FontWeight.w500,
              color: AppTheme.info,
            ),
          ),
        ),
        GestureDetector(
          onTap: onCopy,
          child: const Icon(Icons.copy_rounded, size: 15, color: AppTheme.info),
        ),
      ],
    );
  }
}
