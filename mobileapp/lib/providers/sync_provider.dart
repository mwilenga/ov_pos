import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../data/repositories/items_repository.dart';
import '../data/repositories/items_repository_provider.dart';
import '../data/repositories/sales_repository.dart';
import '../data/repositories/sales_repository_provider.dart';

/// Sync state for tracking sync progress
class SyncState {
  final bool isSyncing;
  final bool hasError;
  final String? errorMessage;
  final DateTime? lastSyncTime;
  final int? totalItems;
  final int? totalSalesSynced;
  final int? failedSales;

  const SyncState({
    this.isSyncing = false,
    this.hasError = false,
    this.errorMessage,
    this.lastSyncTime,
    this.totalItems,
    this.totalSalesSynced,
    this.failedSales,
  });

  SyncState copyWith({
    bool? isSyncing,
    bool? hasError,
    String? errorMessage,
    DateTime? lastSyncTime,
    int? totalItems,
    int? totalSalesSynced,
    int? failedSales,
  }) {
    return SyncState(
      isSyncing: isSyncing ?? this.isSyncing,
      hasError: hasError ?? this.hasError,
      errorMessage: errorMessage ?? this.errorMessage,
      lastSyncTime: lastSyncTime ?? this.lastSyncTime,
      totalItems: totalItems ?? this.totalItems,
      totalSalesSynced: totalSalesSynced ?? this.totalSalesSynced,
      failedSales: failedSales ?? this.failedSales,
    );
  }
}

/// Sync notifier for managing data synchronization
class SyncNotifier extends StateNotifier<SyncState> {
  final ItemsRepository _itemsRepository;
  final SalesRepository _salesRepository;

  SyncNotifier(this._itemsRepository, this._salesRepository) : super(const SyncState());

  /// Sync items from backend
  Future<void> syncItems({bool incremental = false}) async {
    state = state.copyWith(isSyncing: true, hasError: false, errorMessage: null);

    try {
      // Get last sync time for incremental sync
      String? since;
      if (incremental) {
        final lastSync = await _itemsRepository.getLastSyncTimestamp();
        if (lastSync != null) {
          since = lastSync.toIso8601String();
        }
      }

      // Perform sync
      await _itemsRepository.syncItems(since: since, locationId: 1);

      // Get updated counts
      final itemCount = await _itemsRepository.getItemCount();
      final syncTime = DateTime.now();

      state = state.copyWith(
        isSyncing: false,
        lastSyncTime: syncTime,
        totalItems: itemCount,
      );
    } catch (e) {
      state = state.copyWith(
        isSyncing: false,
        hasError: true,
        errorMessage: e.toString(),
      );
    }
  }

  /// Check if sync is needed (more than 1 hour since last sync)
  Future<bool> needsSync() async {
    final lastSync = await _itemsRepository.getLastSyncTimestamp();
    if (lastSync == null) return true;

    final hoursSinceSync = DateTime.now().difference(lastSync).inHours;
    return hoursSinceSync >= 1;
  }

  /// Sync unsynced sales to server
  Future<void> syncSales() async {
    try {
      final unsyncedSales = await _salesRepository.getUnsyncedSales();
      
      if (unsyncedSales.isEmpty) {
        return;
      }

      int successCount = 0;
      int failCount = 0;

      for (final sale in unsyncedSales) {
        final success = await _salesRepository.syncSale(sale.saleId);
        if (success) {
          successCount++;
        } else {
          failCount++;
        }
      }

      state = state.copyWith(
        totalSalesSynced: successCount,
        failedSales: failCount,
      );
    } catch (e) {
      state = state.copyWith(
        hasError: true,
        errorMessage: 'Sales sync failed: $e',
      );
    }
  }

  /// Complete sync: Push sales, then pull items
  Future<void> fullSync({bool incremental = false}) async {
    state = state.copyWith(
      isSyncing: true, 
      hasError: false, 
      errorMessage: null,
      totalSalesSynced: 0,
      failedSales: 0,
    );

    try {
      // STEP 1: Push unsynced sales to server
      await syncSales();

      // STEP 2: Pull items from server
      String? since;
      if (incremental) {
        final lastSync = await _itemsRepository.getLastSyncTimestamp();
        if (lastSync != null) {
          since = lastSync.toIso8601String();
        }
      }

      await _itemsRepository.syncItems(since: since, locationId: 1);

      // Get updated counts
      final itemCount = await _itemsRepository.getItemCount();
      final syncTime = DateTime.now();

      state = state.copyWith(
        isSyncing: false,
        lastSyncTime: syncTime,
        totalItems: itemCount,
      );
    } catch (e) {
      state = state.copyWith(
        isSyncing: false,
        hasError: true,
        errorMessage: e.toString(),
      );
    }
  }

  /// Auto-sync if needed
  Future<void> autoSync() async {
    if (await needsSync()) {
      await fullSync(incremental: false);
    }
  }
}

/// Provider for sync functionality
final syncProvider = StateNotifierProvider<SyncNotifier, SyncState>((ref) {
  final itemsRepo = ref.watch(itemsRepositoryProvider);
  final salesRepo = ref.watch(salesRepositoryProvider);
  return SyncNotifier(itemsRepo, salesRepo);
});
