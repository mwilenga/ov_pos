import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import '../../../theme/app_theme.dart';
import '../../../providers/stock_location_provider.dart';

class LocationSelectionDialog extends ConsumerWidget {
  const LocationSelectionDialog({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final allowedLocationsAsync = ref.watch(allowedLocationsProvider);
    final selectedLocationId = ref.watch(selectedLocationProvider);

    return Dialog(
      backgroundColor: AppTheme.surface,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
      ),
      child: Container(
        constraints: const BoxConstraints(maxWidth: 400),
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(
                  Icons.warehouse_rounded,
                  color: AppTheme.primary,
                  size: 24,
                ),
                const SizedBox(width: 12),
                Text(
                  'Select Stock Location',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                    color: AppTheme.onSurface,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Text(
              'Choose the stock location you want to work with',
              style: GoogleFonts.ibmPlexSans(
                fontSize: 13,
                color: AppTheme.muted,
              ),
            ),
            const SizedBox(height: 24),
            allowedLocationsAsync.when(
              data: (locations) {
                if (locations.isEmpty) {
                  return Padding(
                    padding: const EdgeInsets.all(16),
                    child: Text(
                      'No stock locations available',
                      style: GoogleFonts.ibmPlexSans(
                        fontSize: 14,
                        color: AppTheme.muted,
                      ),
                    ),
                  );
                }

                return Column(
                  children: locations.map((location) {
                    final isSelected = location.locationId == selectedLocationId;
                    return Padding(
                      padding: const EdgeInsets.only(bottom: 8),
                      child: InkWell(
                        onTap: () async {
                          await ref.read(selectedLocationProvider.notifier).setLocation(location.locationId);
                          if (context.mounted) {
                            Navigator.of(context).pop(true);
                          }
                        },
                        borderRadius: BorderRadius.circular(12),
                        child: Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: isSelected ? AppTheme.primaryContainer : AppTheme.background,
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(
                              color: isSelected ? AppTheme.primary : Colors.grey.shade300,
                              width: isSelected ? 2 : 1,
                            ),
                          ),
                          child: Row(
                            children: [
                              Icon(
                                isSelected ? Icons.check_circle_rounded : Icons.radio_button_unchecked_rounded,
                                color: isSelected ? AppTheme.primary : AppTheme.muted,
                                size: 22,
                              ),
                              const SizedBox(width: 12),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      location.locationName,
                                      style: GoogleFonts.ibmPlexSans(
                                        fontSize: 15,
                                        fontWeight: isSelected ? FontWeight.w600 : FontWeight.w500,
                                        color: AppTheme.onSurface,
                                      ),
                                    ),
                                    if (isSelected) ...[
                                      const SizedBox(height: 2),
                                      Text(
                                        'Currently active',
                                        style: GoogleFonts.ibmPlexSans(
                                          fontSize: 11,
                                          color: AppTheme.primary,
                                        ),
                                      ),
                                    ],
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                    );
                  }).toList(),
                );
              },
              loading: () => const Center(
                child: Padding(
                  padding: EdgeInsets.all(16),
                  child: CircularProgressIndicator(),
                ),
              ),
              error: (error, stack) => Padding(
                padding: const EdgeInsets.all(16),
                child: Text(
                  'Error loading locations',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 14,
                    color: AppTheme.error,
                  ),
                ),
              ),
            ),
            const SizedBox(height: 16),
            Align(
              alignment: Alignment.centerRight,
              child: TextButton(
                onPressed: () => Navigator.of(context).pop(false),
                child: Text(
                  'Cancel',
                  style: GoogleFonts.ibmPlexSans(
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    color: AppTheme.muted,
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
