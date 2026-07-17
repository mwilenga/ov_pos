import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../services/api_service.dart';
import 'items_repository.dart';
import 'config_repository.dart';
import './database_provider.dart';

final itemsRepositoryProvider = Provider<ItemsRepository>((ref) {
  final db = ref.watch(appDatabaseProvider);
  final apiService = ref.watch(apiServiceProvider);
  return ItemsRepository(db, apiService);
});
