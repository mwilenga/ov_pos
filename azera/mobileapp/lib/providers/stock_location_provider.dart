import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:drift/drift.dart';
import '../data/database/app_database.dart';
import '../data/repositories/config_repository.dart';
import '../data/repositories/database_provider.dart';

/// Entity class for stock location
class StockLocationEntity {
  final int locationId;
  final String locationName;
  final bool deleted;

  StockLocationEntity({
    required this.locationId,
    required this.locationName,
    this.deleted = false,
  });
}

/// Provider for selected stock location ID
final selectedLocationProvider = StateNotifierProvider<SelectedLocationNotifier, int?>((ref) {
  return SelectedLocationNotifier(ref);
});

class SelectedLocationNotifier extends StateNotifier<int?> {
  final Ref ref;
  
  SelectedLocationNotifier(this.ref) : super(null) {
    _loadSavedLocation();
  }

  Future<void> _loadSavedLocation() async {
    final configRepo = ref.read(configRepositoryProvider);
    final savedLocation = await configRepo.getConfig('selected_location_id');
    if (savedLocation != null) {
      state = int.tryParse(savedLocation);
    }
  }

  Future<void> setLocation(int locationId) async {
    state = locationId;
    final configRepo = ref.read(configRepositoryProvider);
    await configRepo.setConfig('selected_location_id', locationId.toString());
  }

  Future<void> clear() async {
    state = null;
    final configRepo = ref.read(configRepositoryProvider);
    await configRepo.setConfig('selected_location_id', '');
  }
}

/// Provider for allowed locations for current employee
final allowedLocationsProvider = FutureProvider<List<StockLocationEntity>>((ref) async {
  final db = ref.watch(appDatabaseProvider);
  final configRepo = ref.watch(configRepositoryProvider);
  
  // Get current employee's person_id
  final personIdStr = await configRepo.getConfig('person_id');
  if (personIdStr == null) {
    return [];
  }
  
  final personId = int.tryParse(personIdStr);
  if (personId == null) {
    return [];
  }

  // Query locations this employee has access to
  final query = db.select(db.stockLocations).join([
    innerJoin(
      db.employeeLocationPermissions,
      db.employeeLocationPermissions.locationId.equalsExp(db.stockLocations.locationId),
    ),
  ])
    ..where(db.employeeLocationPermissions.personId.equals(personId))
    ..where(db.employeeLocationPermissions.module.equals('items'))
    ..where(db.stockLocations.deleted.equals(false));

  final results = await query.get();

  return results.map((row) {
    final location = row.readTable(db.stockLocations);
    return StockLocationEntity(
      locationId: location.locationId,
      locationName: location.locationName,
      deleted: location.deleted,
    );
  }).toList();
});

/// Provider for current location name
final currentLocationNameProvider = FutureProvider<String>((ref) async {
  final selectedLocationId = ref.watch(selectedLocationProvider);
  
  if (selectedLocationId == null) {
    return 'No Location';
  }

  final allowedLocations = await ref.watch(allowedLocationsProvider.future);
  
  final location = allowedLocations.firstWhere(
    (loc) => loc.locationId == selectedLocationId,
    orElse: () => StockLocationEntity(locationId: 0, locationName: 'Unknown'),
  );

  return location.locationName;
});
