import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'core/theme.dart';
import 'providers/auth_provider.dart';
import 'providers/cart_provider.dart';
import 'providers/profile_provider.dart';
import 'screens/splash_screen.dart';
import 'screens/main_shell.dart';
import 'screens/profile_setup_screen.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  FlutterError.onError = (details) {
    FlutterError.presentError(details);
  };
  ErrorWidget.builder = (details) {
    return Material(
      color: Colors.white,
      child: Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(
                Icons.error_outline,
                color: AppTheme.primary,
                size: 42,
              ),
              const SizedBox(height: 12),
              const Text(
                'Something went wrong',
                style: TextStyle(fontWeight: FontWeight.w800, fontSize: 16),
              ),
              const SizedBox(height: 8),
              Text(
                details.exceptionAsString(),
                textAlign: TextAlign.center,
                style: const TextStyle(
                  color: AppTheme.textSecondary,
                  fontSize: 12,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  };
  final cart = CartProvider();
  final profile = ProfileProvider();
  final auth = AuthProvider();
  await Future.wait([
    cart.loadSavedLocation(),
    cart.loadSavedCart(),
    profile.load(),
    auth.load(),
  ]);
  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider.value(value: cart),
        ChangeNotifierProvider.value(value: profile),
        ChangeNotifierProvider.value(value: auth),
      ],
      child: const StoveClubApp(),
    ),
  );
}

class StoveClubApp extends StatelessWidget {
  const StoveClubApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'The Stove Club',
      debugShowCheckedModeBanner: false,
      // Tablets: keep the phone layout at a comfortable width in the middle.
      builder: (context, child) => ColoredBox(
        color: AppTheme.background,
        child: Center(
          child: ConstrainedBox(constraints: const BoxConstraints(maxWidth: 680), child: child),
        ),
      ),
      theme: AppTheme.lightTheme,
      home: const SplashScreen(),
      routes: {
        '/main': (_) => const MainShell(),
        '/profile-setup': (_) => const ProfileSetupScreen(),
      },
    );
  }
}
