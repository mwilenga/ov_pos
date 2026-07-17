import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/constants/api_constants.dart';

/// API Service for making HTTP requests to VendBox backend
class ApiService {
  late final Dio _dio;
  String? _deviceId;
  String? _apiKey;
  
  ApiService({String? baseUrl}) {
    _dio = Dio(BaseOptions(
      baseUrl: baseUrl ?? ApiConstants.defaultBaseUrl,
      connectTimeout: ApiConstants.connectionTimeout,
      receiveTimeout: ApiConstants.receiveTimeout,
      headers: ApiConstants.defaultHeaders,
    ));
    
    _setupInterceptors();
  }
  
  /// Update base URL dynamically
  void updateBaseUrl(String baseUrl) {
    _dio.options.baseUrl = baseUrl;
  }
  
  /// Set device credentials for authenticated requests
  void setDeviceCredentials(String deviceId, String apiKey) {
    _deviceId = deviceId;
    _apiKey = apiKey;
  }
  
  /// Clear device credentials
  void clearDeviceCredentials() {
    _deviceId = null;
    _apiKey = null;
  }
  
  void _setupInterceptors() {
    _dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) {
          // Add device credentials to headers if available
          if (_deviceId != null && _apiKey != null) {
            options.headers['X-Device-ID'] = _deviceId;
            options.headers['X-API-Key'] = _apiKey;
          }
          
          // Log request with full URL for debugging
          final fullUrl = '${_dio.options.baseUrl}${options.path}';
          print('REQUEST[${options.method}] => URL: $fullUrl');
          print('REQUEST[${options.method}] => HEADERS: ${options.headers}');
          if (options.data != null) {
            print('REQUEST[${options.method}] => DATA: ${options.data}');
          }
          return handler.next(options);
        },
        onResponse: (response, handler) {
          // Log response
          print('RESPONSE[${response.statusCode}] => DATA: ${response.data}');
          return handler.next(response);
        },
        onError: (error, handler) {
          // Enhanced error logging
          final fullUrl = '${_dio.options.baseUrl}${error.requestOptions.path}';
          print('ERROR[${error.response?.statusCode}] => URL: $fullUrl');
          print('ERROR[${error.response?.statusCode}] => TYPE: ${error.type}');
          print('ERROR[${error.response?.statusCode}] => MESSAGE: ${error.message}');
          if (error.error != null) {
            print('ERROR[${error.response?.statusCode}] => ERROR: ${error.error}');
          }
          if (error.response?.data != null) {
            print('ERROR[${error.response?.statusCode}] => RESPONSE: ${error.response?.data}');
          }
          return handler.next(error);
        },
      ),
    );
  }
  
  /// GET request
  Future<Response> get(
    String endpoint, {
    Map<String, dynamic>? queryParameters,
    Options? options,
  }) async {
    try {
      return await _dio.get(
        endpoint,
        queryParameters: queryParameters,
        options: options,
      );
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }
  
  /// POST request
  Future<Response> post(
    String endpoint, {
    dynamic data,
    Map<String, dynamic>? queryParameters,
    Options? options,
  }) async {
    try {
      return await _dio.post(
        endpoint,
        data: data,
        queryParameters: queryParameters,
        options: options,
      );
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }
  
  /// PUT request
  Future<Response> put(
    String endpoint, {
    dynamic data,
    Map<String, dynamic>? queryParameters,
    Options? options,
  }) async {
    try {
      return await _dio.put(
        endpoint,
        data: data,
        queryParameters: queryParameters,
        options: options,
      );
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }
  
  /// DELETE request
  Future<Response> delete(
    String endpoint, {
    dynamic data,
    Map<String, dynamic>? queryParameters,
    Options? options,
  }) async {
    try {
      return await _dio.delete(
        endpoint,
        data: data,
        queryParameters: queryParameters,
        options: options,
      );
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }
  
  /// Handle Dio errors
  Exception _handleError(DioException error) {
    switch (error.type) {
      case DioExceptionType.connectionTimeout:
      case DioExceptionType.sendTimeout:
      case DioExceptionType.receiveTimeout:
        return Exception('Connection timeout. Please check your internet connection.');
      
      case DioExceptionType.badResponse:
        final statusCode = error.response?.statusCode;
        if (statusCode == 401) {
          return Exception('Unauthorized. Please login again.');
        } else if (statusCode == 404) {
          return Exception('Resource not found.');
        } else if (statusCode == 500) {
          return Exception('Server error. Please try again later.');
        }
        return Exception('Request failed with status: $statusCode');
      
      case DioExceptionType.cancel:
        return Exception('Request cancelled.');
      
      default:
        return Exception('Network error. Please check your connection.');
    }
  }
}

/// Riverpod provider for ApiService
final apiServiceProvider = Provider<ApiService>((ref) {
  return ApiService();
});
