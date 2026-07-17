/// API Configuration Constants
class ApiConstants {
  // Default Base URL for VendBox API (used before device registration)
  // This will be replaced with the user-configured backend URL
  static const String defaultBaseUrl = 'http://localhost/vendbox.v1/public/index.php';
  
  // API Endpoints
  static const String apiPrefix = '/api';
  
  // Authentication endpoints
  static const String loginEndpoint = '$apiPrefix/login';
  static const String logoutEndpoint = '$apiPrefix/logout';
  static const String changePasswordEndpoint = '$apiPrefix/change-password';
  static const String employeesActiveEndpoint = '$apiPrefix/employees_active';
  
  // Timeout durations
  static const Duration connectionTimeout = Duration(seconds: 30);
  static const Duration receiveTimeout = Duration(seconds: 30);
  
  // Request headers
  static Map<String, String> get defaultHeaders => {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };
  
  // Helper to build full URL (for reference, actual URL comes from ApiService)
  static String buildUrl(String baseUrl, String endpoint) {
    return '$baseUrl$endpoint';
  }
}
