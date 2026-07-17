/// Employee model for API responses
class EmployeeModel {
  final int personId;
  final String username;
  final String firstName;
  final String lastName;
  final String email;
  final String phoneNumber;
  final List<ModulePermission> modules;

  EmployeeModel({
    required this.personId,
    required this.username,
    required this.firstName,
    required this.lastName,
    required this.email,
    required this.phoneNumber,
    required this.modules,
  });

  factory EmployeeModel.fromJson(Map<String, dynamic> json) {
    // Parse modules list
    List<ModulePermission> modules = [];
    if (json['modules'] != null) {
      modules = (json['modules'] as List)
          .map((moduleJson) => ModulePermission.fromJson(moduleJson))
          .toList();
    }
    
    return EmployeeModel(
      personId: json['person_id'] is String 
          ? int.parse(json['person_id'] as String)
          : json['person_id'] as int,
      username: json['username'] as String,
      firstName: json['first_name'] as String,
      lastName: json['last_name'] as String,
      email: json['email'] as String,
      phoneNumber: json['phone_number'] as String? ?? '',
      modules: modules,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'person_id': personId,
      'username': username,
      'first_name': firstName,
      'last_name': lastName,
      'email': email,
      'phone_number': phoneNumber,
      'modules': modules.map((module) => module.toJson()).toList(),
    };
  }

  String get fullName => '$firstName $lastName';

  @override
  String toString() => 'Employee($personId, $username, $fullName)';
}

/// Module permission model
class ModulePermission {
  final String moduleId;
  final String moduleName;
  final int sort;

  ModulePermission({
    required this.moduleId,
    required this.moduleName,
    required this.sort,
  });

  factory ModulePermission.fromJson(Map<String, dynamic> json) {
    return ModulePermission(
      moduleId: json['module_id'] as String,
      moduleName: json['module_name'] as String,
      sort: json['sort'] is String 
          ? int.parse(json['sort'] as String)
          : json['sort'] as int,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'module_id': moduleId,
      'module_name': moduleName,
      'sort': sort,
    };
  }

  @override
  String toString() => 'ModulePermission($moduleId, $moduleName, sort: $sort)';
}

/// Login response model
class LoginResponse {
  final bool success;
  final EmployeeModel? employee;
  final String? token;
  final String? message;

  LoginResponse({
    required this.success,
    this.employee,
    this.token,
    this.message,
  });

  factory LoginResponse.fromJson(Map<String, dynamic> json) {
    return LoginResponse(
      success: json['success'] as bool,
      employee: json['employee'] != null
          ? EmployeeModel.fromJson(json['employee'] as Map<String, dynamic>)
          : null,
      token: json['token'] as String?,
      message: json['message'] as String?,
    );
  }
}

/// Employees list response model
class EmployeesResponse {
  final bool success;
  final List<EmployeeModel> employees;
  final int count;

  EmployeesResponse({
    required this.success,
    required this.employees,
    required this.count,
  });

  factory EmployeesResponse.fromJson(Map<String, dynamic> json) {
    final employeesList = (json['employees'] as List?)
        ?.map((e) => EmployeeModel.fromJson(e as Map<String, dynamic>))
        .toList() ?? [];

    return EmployeesResponse(
      success: json['success'] as bool? ?? false,
      employees: employeesList,
      count: json['count'] as int? ?? employeesList.length,
    );
  }
}
