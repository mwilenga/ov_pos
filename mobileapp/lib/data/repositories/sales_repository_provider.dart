import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'sales_repository.dart';
import './database_provider.dart';
import '../services/api_service.dart';

final salesRepositoryProvider = Provider<SalesRepository>((ref) {
  final database = ref.watch(appDatabaseProvider);
  final apiService = ref.watch(apiServiceProvider);
  return SalesRepository(database, apiService);
});
