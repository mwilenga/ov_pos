import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../data/repositories/sales_repository.dart';
import '../data/repositories/employees_repository.dart';
import '../data/services/api_service.dart';

final salesRepositoryProvider = Provider<SalesRepository>((ref) {
  final db = ref.watch(appDatabaseProvider);
  final apiService = ref.watch(apiServiceProvider);
  return SalesRepository(db, apiService);
});
