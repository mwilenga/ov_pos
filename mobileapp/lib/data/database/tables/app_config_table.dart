import 'package:drift/drift.dart';

/// App configuration table for storing dynamic settings
/// Stores backend URL, API key, device credentials, etc.
class AppConfig extends Table {
  TextColumn get configKey => text()();
  TextColumn get configValue => text()();
  DateTimeColumn get updatedAt => dateTime().withDefault(currentDateAndTime)();
  
  @override
  Set<Column> get primaryKey => {configKey};
}

/// Configuration keys used in the app
class ConfigKeys {
  static const String backendUrl = 'backend_url';
  static const String apiKey = 'api_key';
  static const String deviceId = 'device_id';
  static const String deviceUuid = 'device_uuid';
  static const String deviceName = 'device_name';
  static const String lastSyncAt = 'last_sync_at';
  static const String isConfigured = 'is_configured';
}
