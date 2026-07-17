import 'package:drift/drift.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../database/app_database.dart';
import '../database/tables/app_config_table.dart';
import './database_provider.dart';

/// Repository for managing app configuration
class ConfigRepository {
  final AppDatabase _database;

  ConfigRepository(this._database);

  /// Get a configuration value by key
  Future<String?> getConfig(String key) async {
    final config = await (_database.select(_database.appConfig)
          ..where((tbl) => tbl.configKey.equals(key)))
        .getSingleOrNull();
    
    return config?.configValue;
  }

  /// Set a configuration value
  Future<void> setConfig(String key, String value) async {
    await _database.into(_database.appConfig).insertOnConflictUpdate(
      AppConfigCompanion.insert(
        configKey: key,
        configValue: value,
      ),
    );
  }

  /// Delete a configuration value
  Future<void> deleteConfig(String key) async {
    await (_database.delete(_database.appConfig)
          ..where((tbl) => tbl.configKey.equals(key)))
        .go();
  }

  /// Check if app is configured with backend URL
  Future<bool> isConfigured() async {
    final backendUrl = await getConfig(ConfigKeys.backendUrl);
    final deviceId = await getConfig(ConfigKeys.deviceId);
    
    return backendUrl != null && 
           backendUrl.isNotEmpty && 
           deviceId != null && 
           deviceId.isNotEmpty;
  }

  /// Get backend URL
  Future<String?> getBackendUrl() async {
    return await getConfig(ConfigKeys.backendUrl);
  }

  /// Set backend URL
  Future<void> setBackendUrl(String url) async {
    await setConfig(ConfigKeys.backendUrl, url);
  }

  /// Get device credentials
  Future<Map<String, String?>> getDeviceCredentials() async {
    return {
      'device_id': await getConfig(ConfigKeys.deviceId),
      'device_uuid': await getConfig(ConfigKeys.deviceUuid),
      'api_key': await getConfig(ConfigKeys.apiKey),
    };
  }

  /// Save device registration info
  Future<void> saveDeviceInfo({
    required String backendUrl,
    required String deviceId,
    required String deviceUuid,
    required String apiKey,
  }) async {
    await setConfig(ConfigKeys.backendUrl, backendUrl);
    await setConfig(ConfigKeys.deviceId, deviceId);
    await setConfig(ConfigKeys.deviceUuid, deviceUuid);
    await setConfig(ConfigKeys.apiKey, apiKey);
    await setConfig(ConfigKeys.isConfigured, 'true');
  }

  /// Clear all configuration (reset app)
  Future<void> clearAll() async {
    await _database.delete(_database.appConfig).go();
  }
}

/// Riverpod provider for ConfigRepository
final configRepositoryProvider = Provider<ConfigRepository>((ref) {
  final database = ref.watch(appDatabaseProvider);
  return ConfigRepository(database);
});
