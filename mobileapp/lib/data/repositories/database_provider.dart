import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../database/app_database.dart';

/// Shared provider for AppDatabase singleton
/// This ensures only one instance of the database is created
final appDatabaseProvider = Provider<AppDatabase>((ref) {
  return AppDatabase();
});
