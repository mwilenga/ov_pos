import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../core/app_export.dart';
import '../widgets/custom_error_widget.dart';
import '../providers/config_provider.dart';
import '../presentation/login_screen/login_screen.dart';
import '../presentation/device_setup_screen/device_setup_screen.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();

  bool hasShownError = false;

  // 🚨 CRITICAL: Custom error handling - DO NOT REMOVE
  ErrorWidget.builder = (FlutterErrorDetails details) {
    if (!hasShownError) {
      hasShownError = true;

      // Reset flag after 3 seconds to allow error widget on new screens
      Future.delayed(Duration(seconds: 5), () {
        hasShownError = false;
      });

      return CustomErrorWidget(errorDetails: details);
    }
    return SizedBox.shrink();
  };

  // 🚨 CRITICAL: Device orientation lock - DO NOT REMOVE
  Future.wait([
    SystemChrome.setPreferredOrientations([DeviceOrientation.portraitUp]),
  ]).then((value) {
    runApp(
      const ProviderScope(
        child: MyApp(),
      ),
    );
  });
}

class MyApp extends ConsumerWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Watch configuration state
    final configState = ref.watch(configProvider);
    
    return Sizer(
      builder: (context, orientation, screenType) {
        // Show loading screen while configuration is being loaded
        if (configState.isLoading) {
          return MaterialApp(
            title: 'posregister',
            theme: AppTheme.lightTheme,
            debugShowCheckedModeBanner: false,
            home: const Scaffold(
              body: Center(
                child: CircularProgressIndicator(),
              ),
            ),
          );
        }
        
        // Determine home screen based on configuration
        final homeScreen = configState.isConfigured 
            ? const LoginScreen()
            : const DeviceSetupScreen();
        
        return MaterialApp(
          title: 'posregister',
          theme: AppTheme.lightTheme,
          darkTheme: AppTheme.darkTheme,
          themeMode: ThemeMode.light,
          debugShowCheckedModeBanner: false,
          home: homeScreen,
          routes: AppRoutes.routes,
        );
      },
    );
  }
}
