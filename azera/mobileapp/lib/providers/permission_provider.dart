import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../data/models/employee_model.dart';
import '../data/services/api_service.dart';

/// Permission state
class PermissionState {
  final List<ModulePermission> modules;
  final bool isLoading;
  final String? error;

  PermissionState({
    required this.modules,
    this.isLoading = false,
    this.error,
  });

  PermissionState copyWith({
    List<ModulePermission>? modules,
    bool? isLoading,
    String? error,
  }) {
    return PermissionState(
      modules: modules ?? this.modules,
      isLoading: isLoading ?? this.isLoading,
      error: error ?? this.error,
    );
  }
}

/// Permission provider for managing module permissions
class PermissionNotifier extends StateNotifier<PermissionState> {
  final ApiService _apiService;

  PermissionNotifier(this._apiService) : super(PermissionState(modules: []));

  /// Check if user has access to a specific module
  bool hasModuleAccess(String moduleId) {
    return state.modules.any((module) => module.moduleId == moduleId);
  }

  /// Get all accessible module IDs
  List<String> get accessibleModuleIds {
    return state.modules.map((module) => module.moduleId).toList();
  }

  /// Get modules sorted by sort order
  List<ModulePermission> get sortedModules {
    final sorted = List<ModulePermission>.from(state.modules);
    sorted.sort((a, b) => a.sort.compareTo(b.sort));
    return sorted;
  }

  /// Load permissions from authenticated employee
  void loadPermissionsFromEmployee(EmployeeModel employee) {
    state = state.copyWith(
      modules: employee.modules,
      isLoading: false,
      error: null,
    );
  }

  /// Refresh permissions from API
  Future<void> refreshPermissions() async {
    state = state.copyWith(isLoading: true, error: null);

    try {
      final response = await _apiService.get('/api/permissions/refresh');
      
      if (response.data['success'] == true && response.data['modules'] != null) {
        final modules = (response.data['modules'] as List)
            .map((moduleJson) => ModulePermission.fromJson(moduleJson))
            .toList();
        
        state = state.copyWith(
          modules: modules,
          isLoading: false,
        );
      } else {
        state = state.copyWith(
          isLoading: false,
          error: response.data['message'] ?? 'Failed to refresh permissions',
        );
      }
    } catch (e) {
      state = state.copyWith(
        isLoading: false,
        error: 'Failed to refresh permissions: $e',
      );
    }
  }

  /// Check specific module permission via API
  Future<bool> checkModulePermission(String moduleId) async {
    try {
      final response = await _apiService.post(
        '/api/permissions/check',
        data: {'module_id': moduleId},
      );
      
      return response.data['success'] == true && 
             response.data['has_access'] == true &&
             response.data['module_id'] == moduleId;
    } catch (e) {
      print('Error checking module permission: $e');
      return false;
    }
  }

  /// Clear permissions (for logout)
  void clearPermissions() {
    state = PermissionState(modules: []);
  }
}

/// Riverpod providers
final permissionProvider = StateNotifierProvider<PermissionNotifier, PermissionState>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return PermissionNotifier(apiService);
});

/// Provider for checking specific module access
final moduleAccessProvider = Provider.family<bool, String>((ref, moduleId) {
  final permissionState = ref.watch(permissionProvider);
  return permissionState.modules.any((module) => module.moduleId == moduleId);
});

/// Provider for getting sorted accessible modules
final sortedModulesProvider = Provider<List<ModulePermission>>((ref) {
  final permissionState = ref.watch(permissionProvider);
  final sorted = List<ModulePermission>.from(permissionState.modules);
  sorted.sort((a, b) => a.sort.compareTo(b.sort));
  return sorted;
});
