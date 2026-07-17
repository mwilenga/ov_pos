import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../data/models/employee_model.dart';
import '../data/services/api_service.dart';
import '../data/repositories/employees_repository.dart';
import '../core/constants/api_constants.dart';
import 'permission_provider.dart';

/// Authentication state
class AuthState {
  final bool isAuthenticated;
  final bool isLoading;
  final EmployeeModel? employee;
  final String? token;
  final String? errorMessage;

  const AuthState({
    this.isAuthenticated = false,
    this.isLoading = false,
    this.employee,
    this.token,
    this.errorMessage,
  });

  AuthState copyWith({
    bool? isAuthenticated,
    bool? isLoading,
    EmployeeModel? employee,
    String? token,
    String? errorMessage,
  }) {
    return AuthState(
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      isLoading: isLoading ?? this.isLoading,
      employee: employee ?? this.employee,
      token: token ?? this.token,
      errorMessage: errorMessage,
    );
  }
}

/// Authentication provider
class AuthNotifier extends StateNotifier<AuthState> {
  final ApiService _apiService;
  final EmployeesRepository _employeesRepository;
  final PermissionNotifier _permissionNotifier;

  AuthNotifier(this._apiService, this._employeesRepository, this._permissionNotifier) : super(const AuthState()) {
    _loadSavedAuth();
  }

  /// Load saved authentication from SharedPreferences
  Future<void> _loadSavedAuth() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('auth_token');
    final personId = prefs.getInt('person_id');
    final username = prefs.getString('username');
    final firstName = prefs.getString('first_name');
    final lastName = prefs.getString('last_name');
    final email = prefs.getString('email');
    final phoneNumber = prefs.getString('phone_number');

    // Debug: Print what we're loading
    print('Auth Debug - Loading from SharedPreferences:');
    print('  token: $token');
    print('  personId: $personId');
    print('  username: $username');
    print('  firstName: $firstName');
    print('  lastName: $lastName');
    print('  email: $email');
    print('  phoneNumber: $phoneNumber');

    if (token != null && personId != null && username != null) {
      // Create employee from saved SharedPreferences data
      final employee = EmployeeModel(
        personId: personId,
        username: username,
        firstName: firstName ?? 'Unknown',
        lastName: lastName ?? 'User',
        email: email ?? '',
        phoneNumber: phoneNumber ?? '',
        modules: [], // Permissions will be loaded from API
      );
      
      print('Auth Debug - Created employee: ${employee.firstName} ${employee.lastName}');
      
      state = state.copyWith(
        isAuthenticated: true,
        employee: employee,
        token: token,
      );
      
      print('Auth Debug - Auth state updated: isAuthenticated=true');
    } else {
      print('Auth Debug - No valid auth data found in SharedPreferences');
    }
  }

  /// Login with username and password
  Future<bool> login(String username, String password) async {
    state = state.copyWith(isLoading: true, errorMessage: null);

    try {
      final response = await _apiService.post(
        ApiConstants.loginEndpoint,
        data: {
          'username': username,
          'password': password,
        },
      );

      final loginResponse = LoginResponse.fromJson(response.data);

      if (loginResponse.success && loginResponse.employee != null) {
        // Save to SharedPreferences
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', loginResponse.token ?? '');
        await prefs.setInt('person_id', loginResponse.employee!.personId);
        await prefs.setString('username', loginResponse.employee!.username);
        await prefs.setString('first_name', loginResponse.employee!.firstName);
        await prefs.setString('last_name', loginResponse.employee!.lastName);
        await prefs.setString('email', loginResponse.employee!.email);
        await prefs.setString('phone_number', loginResponse.employee!.phoneNumber);

        // Debug: Print what we're saving
        print('Auth Debug - Saving to SharedPreferences:');
        print('  token: ${loginResponse.token}');
        print('  personId: ${loginResponse.employee!.personId}');
        print('  username: ${loginResponse.employee!.username}');
        print('  firstName: ${loginResponse.employee!.firstName}');
        print('  lastName: ${loginResponse.employee!.lastName}');
        print('  email: ${loginResponse.employee!.email}');
        print('  phoneNumber: ${loginResponse.employee!.phoneNumber}');

        state = state.copyWith(
          isAuthenticated: true,
          isLoading: false,
          employee: loginResponse.employee,
          token: loginResponse.token,
        );

        // Load permissions into permission provider
        _permissionNotifier.loadPermissionsFromEmployee(loginResponse.employee!);

        print('Auth Debug - Login successful, state updated');
        print('Auth Debug - Loaded ${loginResponse.employee!.modules.length} permissions');
        return true;
      } else {
        state = state.copyWith(
          isAuthenticated: false,
          isLoading: false,
          errorMessage: loginResponse.message ?? 'Login failed',
        );
        return false;
      }
    } catch (e) {
      state = state.copyWith(
        isAuthenticated: false,
        isLoading: false,
        errorMessage: e.toString(),
      );
      return false;
    }
  }

  /// Logout
  Future<void> logout() async {
    try {
      // Call logout API
      await _apiService.post(ApiConstants.logoutEndpoint);
    } catch (e) {
      // Continue with local logout even if API fails
    }

    // Clear local storage
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
    await prefs.remove('person_id');
    await prefs.remove('username');
    await prefs.remove('first_name');
    await prefs.remove('last_name');
    await prefs.remove('email');
    await prefs.remove('phone_number');

    state = const AuthState();
    
    // Clear permissions
    _permissionNotifier.clearPermissions();
  }

  /// Clear error message
  void clearError() {
    state = state.copyWith(errorMessage: null);
  }

  /// Update auth state with employee data (for PIN login)
  void updateAuthState(EmployeeModel employee, String? token) {
    print('Auth Debug - updateAuthState called with employee: ${employee.firstName} ${employee.lastName}');
    print('Auth Debug - Employee modules: ${employee.modules}');
    
    state = state.copyWith(
      isAuthenticated: true,
      isLoading: false,
      employee: employee,
      token: token,
    );

    print('Auth Debug - State updated, isAuthenticated: ${state.isAuthenticated}');
    print('Auth Debug - About to load permissions into permission provider');

    // Load permissions into permission provider
    _permissionNotifier.loadPermissionsFromEmployee(employee);

    print('Auth Debug - PIN Login successful, state updated');
    print('Auth Debug - Loaded ${employee.modules.length} permissions');
  }
  
  /// Set employee after PIN login (for mobile app)
  Future<void> setEmployee(int personId, String name) async {
    print('Auth Debug - setEmployee called with personId: $personId, name: $name');
    
    try {
      // Fetch full employee details
      final employee = await _employeesRepository.getEmployeeById(personId);
      if (employee != null) {
        // Save to SharedPreferences
        final prefs = await SharedPreferences.getInstance();
        await prefs.setInt('person_id', employee.personId);
        await prefs.setString('username', employee.username);
        await prefs.setString('first_name', employee.firstName);
        await prefs.setString('last_name', employee.lastName);
        await prefs.setString('email', employee.email);
        await prefs.setString('phone_number', employee.phoneNumber);
        
        print('Auth Debug - setEmployee: Saved full employee data to SharedPreferences');
        print('Auth Debug - Saved person_id: ${employee.personId}');
        print('Auth Debug - Saved username: ${employee.username}');
        
        state = state.copyWith(
          isAuthenticated: true,
          employee: employee,
        );
      }
    } catch (e) {
      print('Auth Debug - setEmployee: Error fetching employee from DB: $e');
      // Employee not found in local db, create temporary model
      final nameParts = name.split(' ');
      final tempEmployee = EmployeeModel(
        personId: personId,
        firstName: nameParts.first,
        lastName: nameParts.length > 1 ? nameParts.last : '',
        username: name,
        email: '',
        phoneNumber: '',
        modules: [], // Permissions will be loaded from API
      );
      
      // Save temporary employee data to SharedPreferences
      final prefs = await SharedPreferences.getInstance();
      await prefs.setInt('person_id', personId);
      await prefs.setString('username', name);
      await prefs.setString('first_name', tempEmployee.firstName);
      await prefs.setString('last_name', tempEmployee.lastName);
      await prefs.setString('email', tempEmployee.email);
      await prefs.setString('phone_number', tempEmployee.phoneNumber);
      
      print('Auth Debug - setEmployee: Saved temporary employee data to SharedPreferences');
      print('Auth Debug - Saved person_id: $personId');
      print('Auth Debug - Saved username: $name');
      
      state = state.copyWith(
        isAuthenticated: true,
        employee: tempEmployee,
      );
    }
  }
}

/// Riverpod provider for AuthNotifier
final authProvider = StateNotifierProvider<AuthNotifier, AuthState>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  final employeesRepository = ref.watch(employeesRepositoryProvider);
  final permissionNotifier = ref.watch(permissionProvider.notifier);
  return AuthNotifier(apiService, employeesRepository, permissionNotifier);
});

/// Helper provider to check if user is authenticated
final isAuthenticatedProvider = Provider<bool>((ref) {
  return ref.watch(authProvider).isAuthenticated;
});

/// Helper provider to get current employee
final currentEmployeeProvider = Provider<EmployeeModel?>((ref) {
  return ref.watch(authProvider).employee;
});
