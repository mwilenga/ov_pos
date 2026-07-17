import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:uuid/uuid.dart';
import 'dart:io' show Platform;
import 'package:flutter/foundation.dart' show kIsWeb;
import '../services/api_service.dart';
import 'config_repository.dart';

/// Repository for device registration and management
class DeviceRepository {
  final ApiService _apiService;
  final ConfigRepository _configRepository;

  DeviceRepository(this._apiService, this._configRepository);

  /// Generate a unique device UUID
  String generateDeviceUuid() {
    const uuid = Uuid();
    return uuid.v4();
  }

  /// Get device type (android, ios, web)
  String getDeviceType() {
    if (kIsWeb) {
      return 'web';
    } else if (Platform.isAndroid) {
      return 'android';
    } else if (Platform.isIOS) {
      return 'ios';
    } else {
      return 'unknown';
    }
  }

  /// Register device with backend
  Future<Map<String, dynamic>> registerDevice({
    required String backendUrl,
    required String apiKey,
    required String deviceName,
  }) async {
    try {
      // Update API service base URL before making request
      _apiService.updateBaseUrl(backendUrl);
      
      // Generate device UUID
      final deviceUuid = generateDeviceUuid();
      final deviceType = getDeviceType();

      // Prepare registration data
      final registrationData = {
        'device_uuid': deviceUuid,
        'device_name': deviceName,
        'device_type': deviceType,
        'api_key': apiKey,
        'app_version': '1.0.0', // TODO: Get from package_info
        'os_version': Platform.operatingSystemVersion,
      };

      // Call registration API
      final response = await _apiService.post(
        '/api/devices/register',
        data: registrationData,
      );

      if (response.data['success'] == true) {
        // Save device info to local database
        await _configRepository.saveDeviceInfo(
          backendUrl: backendUrl,
          deviceId: response.data['device_id'].toString(),
          deviceUuid: deviceUuid,
          apiKey: apiKey,
        );

        return {
          'success': true,
          'device_id': response.data['device_id'],
          'message': 'Device registered successfully',
        };
      } else {
        return {
          'success': false,
          'message': response.data['message'] ?? 'Registration failed',
        };
      }
    } catch (e) {
      String errorMessage = 'Network error. Please check your connection.';
      
      // Provide more specific error messages
      if (e.toString().contains('Connection refused')) {
        errorMessage = 'Cannot connect to server. Please check if the server is running and the URL is correct.';
      } else if (e.toString().contains('timeout')) {
        errorMessage = 'Connection timeout. Please check your internet connection and try again.';
      } else if (e.toString().contains('No address associated with hostname')) {
        errorMessage = 'Invalid hostname. Please check the backend URL and ensure the domain is correct.';
      } else if (e.toString().contains('Network is unreachable')) {
        errorMessage = 'Network is unreachable. Please check your internet connection.';
      } else if (e.toString().contains('SSL') || e.toString().contains('certificate')) {
        errorMessage = 'SSL/Certificate error. Please check if the server has a valid SSL certificate or use HTTP instead of HTTPS.';
      }
      
      return {
        'success': false,
        'message': errorMessage,
        'debug_error': e.toString(), // Include original error for debugging
      };
    }
  }

  /// Validate backend URL format
  bool isValidBackendUrl(String url) {
    if (url.isEmpty) return false;
    
    try {
      // Remove trailing slashes for validation
      String normalizedUrl = url.trim();
      while (normalizedUrl.endsWith('/')) {
        normalizedUrl = normalizedUrl.substring(0, normalizedUrl.length - 1);
      }
      
      final uri = Uri.parse(normalizedUrl);
      return uri.hasScheme && 
             (uri.scheme == 'http' || uri.scheme == 'https') &&
             uri.host.isNotEmpty &&
             !uri.host.contains('localhost'); // Prevent localhost usage
    } catch (e) {
      return false;
    }
  }

  /// Send heartbeat to backend
  Future<void> sendHeartbeat({int? employeeId}) async {
    try {
      final credentials = await _configRepository.getDeviceCredentials();
      
      if (credentials['device_id'] != null) {
        await _apiService.post(
          '/api/devices/heartbeat',
          data: {'employee_id': employeeId},
        );
      }
    } catch (e) {
      // Silently fail - heartbeat is not critical
    }
  }
}

/// Riverpod provider for DeviceRepository
final deviceRepositoryProvider = Provider<DeviceRepository>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  final configRepository = ref.watch(configRepositoryProvider);
  return DeviceRepository(apiService, configRepository);
});
