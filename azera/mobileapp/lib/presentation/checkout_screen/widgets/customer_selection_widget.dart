import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';

class Customer {
  final String id;
  final String name;
  final String phone;
  final String email;

  const Customer({
    required this.id,
    required this.name,
    required this.phone,
    required this.email,
  });
}

// Mock customer list
final List<Customer> _mockCustomers = [
  const Customer(
    id: 'C001',
    name: 'Alice Johnson',
    phone: '+1 555-0101',
    email: 'alice@example.com',
  ),
  const Customer(
    id: 'C002',
    name: 'Bob Martinez',
    phone: '+1 555-0102',
    email: 'bob@example.com',
  ),
  const Customer(
    id: 'C003',
    name: 'Carol White',
    phone: '+1 555-0103',
    email: 'carol@example.com',
  ),
  const Customer(
    id: 'C004',
    name: 'David Lee',
    phone: '+1 555-0104',
    email: 'david@example.com',
  ),
  const Customer(
    id: 'C005',
    name: 'Emma Davis',
    phone: '+1 555-0105',
    email: 'emma@example.com',
  ),
  const Customer(
    id: 'C006',
    name: 'Frank Wilson',
    phone: '+1 555-0106',
    email: 'frank@example.com',
  ),
];

class CustomerSelectionWidget extends StatelessWidget {
  final Customer? selectedCustomer;
  final ValueChanged<Customer?> onCustomerSelected;

  const CustomerSelectionWidget({
    super.key,
    required this.selectedCustomer,
    required this.onCustomerSelected,
  });

  void _openCustomerPicker(BuildContext context) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => _CustomerPickerSheet(
        selectedCustomer: selectedCustomer,
        onCustomerSelected: (c) {
          onCustomerSelected(c);
          Navigator.pop(ctx);
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withAlpha(15),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: InkWell(
        onTap: () => _openCustomerPicker(context),
        borderRadius: BorderRadius.circular(16),
        child: Padding(
          padding: const EdgeInsets.all(14),
          child: Row(
            children: [
              Container(
                width: 36,
                height: 36,
                decoration: BoxDecoration(
                  color: selectedCustomer != null
                      ? AppTheme.secondaryContainer
                      : AppTheme.surfaceVariant,
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Icon(
                  selectedCustomer != null
                      ? Icons.person_rounded
                      : Icons.person_add_alt_1_rounded,
                  size: 18,
                  color: selectedCustomer != null
                      ? AppTheme.secondary
                      : AppTheme.muted,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: selectedCustomer != null
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            selectedCustomer!.name,
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 14,
                              fontWeight: FontWeight.w600,
                              color: AppTheme.onSurface,
                            ),
                          ),
                          const SizedBox(height: 2),
                          Text(
                            selectedCustomer!.phone,
                            style: GoogleFonts.ibmPlexSans(
                              fontSize: 12,
                              color: AppTheme.muted,
                            ),
                          ),
                        ],
                      )
                    : Text(
                        'Select Customer (Optional)',
                        style: GoogleFonts.ibmPlexSans(
                          fontSize: 14,
                          color: AppTheme.muted,
                        ),
                      ),
              ),
              if (selectedCustomer != null)
                GestureDetector(
                  onTap: () => onCustomerSelected(null),
                  child: Container(
                    width: 28,
                    height: 28,
                    decoration: BoxDecoration(
                      color: AppTheme.surfaceVariant,
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: const Icon(
                      Icons.close_rounded,
                      size: 14,
                      color: AppTheme.muted,
                    ),
                  ),
                )
              else
                const Icon(
                  Icons.keyboard_arrow_down_rounded,
                  size: 20,
                  color: AppTheme.muted,
                ),
            ],
          ),
        ),
      ),
    );
  }
}

class _CustomerPickerSheet extends StatefulWidget {
  final Customer? selectedCustomer;
  final ValueChanged<Customer?> onCustomerSelected;

  const _CustomerPickerSheet({
    required this.selectedCustomer,
    required this.onCustomerSelected,
  });

  @override
  State<_CustomerPickerSheet> createState() => _CustomerPickerSheetState();
}

class _CustomerPickerSheetState extends State<_CustomerPickerSheet> {
  final TextEditingController _searchController = TextEditingController();
  List<Customer> _filtered = _mockCustomers;

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  void _onSearch(String query) {
    final q = query.toLowerCase();
    setState(() {
      _filtered = _mockCustomers
          .where(
            (c) =>
                c.name.toLowerCase().contains(q) ||
                c.phone.contains(q) ||
                c.email.toLowerCase().contains(q),
          )
          .toList();
    });
  }

  @override
  Widget build(BuildContext context) {
    final bottomPadding = MediaQuery.of(context).viewInsets.bottom;

    return Container(
      margin: const EdgeInsets.fromLTRB(12, 0, 12, 12),
      decoration: BoxDecoration(
        color: AppTheme.surface,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          // Handle
          Center(
            child: Container(
              margin: const EdgeInsets.only(top: 12, bottom: 8),
              width: 36,
              height: 4,
              decoration: BoxDecoration(
                color: AppTheme.outlineVariant,
                borderRadius: BorderRadius.circular(2),
              ),
            ),
          ),
          // Header
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 4, 16, 12),
            child: Row(
              children: [
                Container(
                  width: 32,
                  height: 32,
                  decoration: BoxDecoration(
                    color: AppTheme.secondaryContainer,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Icon(
                    Icons.people_alt_rounded,
                    size: 16,
                    color: AppTheme.secondary,
                  ),
                ),
                const SizedBox(width: 10),
                Text(
                  'Select Customer',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 16,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.onSurface,
                  ),
                ),
              ],
            ),
          ),
          // Search
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 0, 16, 12),
            child: TextField(
              controller: _searchController,
              onChanged: _onSearch,
              autofocus: true,
              decoration: InputDecoration(
                hintText: 'Search by name, phone, or email…',
                prefixIcon: const Icon(
                  Icons.search_rounded,
                  size: 18,
                  color: AppTheme.muted,
                ),
                suffixIcon: _searchController.text.isNotEmpty
                    ? IconButton(
                        icon: const Icon(
                          Icons.clear_rounded,
                          size: 16,
                          color: AppTheme.muted,
                        ),
                        onPressed: () {
                          _searchController.clear();
                          _onSearch('');
                        },
                      )
                    : null,
                contentPadding: const EdgeInsets.symmetric(
                  horizontal: 14,
                  vertical: 10,
                ),
                filled: true,
                fillColor: AppTheme.surfaceVariant,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: BorderSide.none,
                ),
                enabledBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: const BorderSide(
                    color: AppTheme.outlineVariant,
                    width: 1,
                  ),
                ),
                focusedBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: const BorderSide(
                    color: AppTheme.primary,
                    width: 1.5,
                  ),
                ),
              ),
            ),
          ),
          const Divider(height: 1, color: AppTheme.outlineVariant),
          // Walk-in customer option
          _CustomerTile(
            name: 'Walk-in Customer',
            subtitle: 'No customer account',
            icon: Icons.storefront_rounded,
            iconColor: AppTheme.muted,
            iconBg: AppTheme.surfaceVariant,
            isSelected: widget.selectedCustomer == null,
            onTap: () => widget.onCustomerSelected(null),
          ),
          const Divider(height: 1, color: AppTheme.outlineVariant),
          // Customer list
          ConstrainedBox(
            constraints: BoxConstraints(
              maxHeight: MediaQuery.of(context).size.height * 0.35,
            ),
            child: _filtered.isEmpty
                ? Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      children: [
                        const Icon(
                          Icons.search_off_rounded,
                          size: 36,
                          color: AppTheme.muted,
                        ),
                        const SizedBox(height: 8),
                        Text(
                          'No customers found',
                          style: GoogleFonts.ibmPlexSans(
                            fontSize: 14,
                            color: AppTheme.muted,
                          ),
                        ),
                      ],
                    ),
                  )
                : ListView.separated(
                    shrinkWrap: true,
                    itemCount: _filtered.length,
                    separatorBuilder: (_, __) => const Divider(
                      height: 1,
                      color: AppTheme.outlineVariant,
                    ),
                    itemBuilder: (_, i) {
                      final c = _filtered[i];
                      return _CustomerTile(
                        name: c.name,
                        subtitle: c.phone,
                        icon: Icons.person_rounded,
                        iconColor: AppTheme.secondary,
                        iconBg: AppTheme.secondaryContainer,
                        isSelected: widget.selectedCustomer?.id == c.id,
                        onTap: () => widget.onCustomerSelected(c),
                      );
                    },
                  ),
          ),
          SizedBox(height: bottomPadding + 16),
        ],
      ),
    );
  }
}

class _CustomerTile extends StatelessWidget {
  final String name;
  final String subtitle;
  final IconData icon;
  final Color iconColor;
  final Color iconBg;
  final bool isSelected;
  final VoidCallback onTap;

  const _CustomerTile({
    required this.name,
    required this.subtitle,
    required this.icon,
    required this.iconColor,
    required this.iconBg,
    required this.isSelected,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        child: Row(
          children: [
            Container(
              width: 36,
              height: 36,
              decoration: BoxDecoration(
                color: iconBg,
                borderRadius: BorderRadius.circular(10),
              ),
              child: Icon(icon, size: 18, color: iconColor),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    name,
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: AppTheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    subtitle,
                    style: GoogleFonts.ibmPlexSans(
                      fontSize: 12,
                      color: AppTheme.muted,
                    ),
                  ),
                ],
              ),
            ),
            if (isSelected)
              Container(
                width: 22,
                height: 22,
                decoration: BoxDecoration(
                  color: AppTheme.secondary,
                  borderRadius: BorderRadius.circular(11),
                ),
                child: const Icon(
                  Icons.check_rounded,
                  size: 14,
                  color: Colors.white,
                ),
              ),
          ],
        ),
      ),
    );
  }
}
