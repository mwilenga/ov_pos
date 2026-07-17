import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

enum BadgeStatus {
  active,
  inactive,
  pending,
  completed,
  cancelled,
  warning,
  inStock,
  lowStock,
  outOfStock,
}

class StatusBadgeWidget extends StatelessWidget {
  final BadgeStatus status;
  final String? label;
  final double fontSize;

  const StatusBadgeWidget({
    super.key,
    required this.status,
    this.label,
    this.fontSize = 11,
  });

  _BadgeStyle _resolveStyle(BuildContext context) {
    switch (status) {
      case BadgeStatus.active:
      case BadgeStatus.completed:
      case BadgeStatus.inStock:
        return _BadgeStyle(
          bg: const Color(0xFFE8F5E9),
          text: const Color(0xFF2E7D32),
          label: label ?? _defaultLabel,
        );
      case BadgeStatus.pending:
        return _BadgeStyle(
          bg: const Color(0xFFFFF8E1),
          text: const Color(0xFFE65100),
          label: label ?? _defaultLabel,
        );
      case BadgeStatus.cancelled:
      case BadgeStatus.inactive:
      case BadgeStatus.outOfStock:
        return _BadgeStyle(
          bg: const Color(0xFFFFEBEE),
          text: const Color(0xFFC62828),
          label: label ?? _defaultLabel,
        );
      case BadgeStatus.warning:
      case BadgeStatus.lowStock:
        return _BadgeStyle(
          bg: const Color(0xFFFFF3E0),
          text: const Color(0xFFBF360C),
          label: label ?? _defaultLabel,
        );
    }
  }

  String get _defaultLabel {
    switch (status) {
      case BadgeStatus.active:
        return 'Active';
      case BadgeStatus.inactive:
        return 'Inactive';
      case BadgeStatus.pending:
        return 'Pending';
      case BadgeStatus.completed:
        return 'Completed';
      case BadgeStatus.cancelled:
        return 'Cancelled';
      case BadgeStatus.warning:
        return 'Warning';
      case BadgeStatus.inStock:
        return 'In Stock';
      case BadgeStatus.lowStock:
        return 'Low Stock';
      case BadgeStatus.outOfStock:
        return 'Out of Stock';
    }
  }

  @override
  Widget build(BuildContext context) {
    final style = _resolveStyle(context);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
      decoration: BoxDecoration(
        color: style.bg,
        borderRadius: BorderRadius.circular(6),
      ),
      child: Text(
        style.label,
        style: GoogleFonts.ibmPlexSans(
          fontSize: fontSize,
          fontWeight: FontWeight.w600,
          color: style.text,
          letterSpacing: 0.2,
        ),
      ),
    );
  }
}

class _BadgeStyle {
  final Color bg;
  final Color text;
  final String label;

  _BadgeStyle({required this.bg, required this.text, required this.label});
}
