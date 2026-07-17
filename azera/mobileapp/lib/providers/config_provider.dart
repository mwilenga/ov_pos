import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../data/repositories/config_repository.dart';
import '../data/services/api_service.dart';

/// Configuration state
class ConfigState {
  final bool isConfigured;
  final bool isLoading;
  final String? backendUrl;
  final String? errorMessage;

  const ConfigState({
    this.isConfigured = false,
    this.isLoading = false,
    this.backendUrl,
    this.errorMessage,
  });

  ConfigState copyWith({
    bool? isConfigured,
    bool? isLoading,
    String? backendUrl,
    String? errorMessage,
  }) {
    return ConfigState(
      isConfigured: isConfigured ?? this.isConfigured,
      isLoading: isLoading ?? this.isLoading,
      backendUrl: backendUrl ?? this.backendUrl,
      errorMessage: errorMessage,
    );
  }
}

/// Configuration provider
class ConfigNotifier extends StateNotifier<ConfigState> {
  final ConfigRepository _configRepository;
  final ApiService _apiService;

  ConfigNotifier(this._configRepository, this._apiService) 
      : super(const ConfigState()) {
    _loadConfiguration();
  }

  /// Load configuration on initialization
  Future<void> _loadConfiguration() async {
    state = state.copyWith(isLoading: true);

    final isConfigured = await _configRepository.isConfigured();
    
    if (isConfigured) {
      final backendUrl = await _configRepository.getBackendUrl();
      final credentials = await _configRepository.getDeviceCredentials();
      
      // Update API service with loaded configuration
      if (backendUrl != null) {
        _apiService.updateBaseUrl(backendUrl);
      }
      
      if (credentials['device_id'] != null && credentials['api_key'] != null) {
        _apiService.setDeviceCredentials(
          credentials['device_id']!,
          credentials['api_key']!,
        );
      }
      
      state = state.copyWith(
        isConfigured: true,
        isLoading: false,
        backendUrl: backendUrl,
      );
    } else {
      state = state.copyWith(
        isConfigured: false,
        isLoading: false,
      );
    }
  }

  /// Reload configuration (after device registration)
  Future<void> reload() async {
    await _loadConfiguration();
  }

  /// Reset configuration (clear all settings)
  Future<void> reset() async {
    await _configRepository.clearAll();
    _apiService.clearDeviceCredentials();
    state = const ConfigState();
  }
}

/// Riverpod provider for ConfigNotifier
final configProvider = StateNotifierProvider<ConfigNotifier, ConfigState>((ref) {
  final configRepository = ref.watch(configRepositoryProvider);
  final apiService = ref.watch(apiServiceProvider);
  return ConfigNotifier(configRepository, apiService);
});

/// Helper provider to check if app is configured
final isAppConfiguredProvider = Provider<bool>((ref) {
  return ref.watch(configProvider).isConfigured;
});
