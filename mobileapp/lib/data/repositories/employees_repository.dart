import 'package:drift/drift.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../models/employee_model.dart';
import '../services/api_service.dart';
import '../database/app_database.dart';
import '../../core/constants/api_constants.dart';
import './database_provider.dart';

/// Repository for managing employees data
class EmployeesRepository {
  final ApiService _apiService;
  final AppDatabase _database;

  EmployeesRepository(this._apiService, this._database);

  /// Fetch active employees from API
  Future<List<EmployeeModel>> fetchActiveEmployees() async {
    try {
      final response = await _apiService.get(
        ApiConstants.employeesActiveEndpoint,
      );

      final employeesResponse = EmployeesResponse.fromJson(response.data);

      if (employeesResponse.success) {
        // Cache employees in local database
        await _cacheEmployees(employeesResponse.employees);
        return employeesResponse.employees;
      } else {
        throw Exception('Failed to fetch employees');
      }
    } catch (e) {
      // If API fails, try to load from local cache
      return await _getLocalEmployees();
    }
  }

  /// Cache employees to local database
  Future<void> _cacheEmployees(List<EmployeeModel> employees) async {
    for (final employee in employees) {
      await _database.into(_database.employees).insertOnConflictUpdate(
        EmployeesCompanion.insert(
          personId: Value(employee.personId),
          username: employee.username,
          firstName: employee.firstName,
          lastName: employee.lastName,
          email: employee.email,
          synced: const Value(true),
          lastSyncedAt: Value(DateTime.now()),
        ),
      );
    }
  }

  /// Get employees from local database
  Future<List<EmployeeModel>> _getLocalEmployees() async {
    final employees = await _database.select(_database.employees).get();

    return employees.map((e) => EmployeeModel(
      personId: e.personId,
      username: e.username,
      firstName: e.firstName,
      lastName: e.lastName,
      email: e.email,
      phoneNumber: '',
      modules: [], // Local employees don't have permissions initially
    )).toList();
  }

  /// Get employee by person ID from local database
  Future<EmployeeModel?> getEmployeeById(int personId) async {
    final employee = await (
      _database.select(_database.employees)
        ..where((e) => e.personId.equals(personId))
    ).getSingleOrNull();

    if (employee == null) return null;

    return EmployeeModel(
      personId: employee.personId,
      username: employee.username,
      firstName: employee.firstName,
      lastName: employee.lastName,
      email: employee.email,
      phoneNumber: '',
      modules: [], // Local employees don't have permissions initially
    );
  }
}

/// Riverpod provider for EmployeesRepository
final employeesRepositoryProvider = Provider<EmployeesRepository>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  final database = ref.watch(appDatabaseProvider);
  return EmployeesRepository(apiService, database);
});

