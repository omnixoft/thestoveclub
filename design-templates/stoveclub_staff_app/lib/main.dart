import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'core/theme.dart';
import 'providers/staff_auth_provider.dart';
import 'screens/auth/staff_login_screen.dart';
import 'screens/role_router_shell.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final auth = StaffAuthProvider();
  await auth.loadSession();

  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider.value(value: auth),
      ],
      child: const StoveClubStaffApp(),
    ),
  );
}

class StoveClubStaffApp extends StatelessWidget {
  const StoveClubStaffApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'The Stove Club Staff',
      debugShowCheckedModeBanner: false,
      // Tablets: keep the phone layout at a comfortable width in the middle.
      builder: (context, child) => ColoredBox(
        color: StaffTheme.cream,
        child: Center(
          child: ConstrainedBox(constraints: const BoxConstraints(maxWidth: 680), child: child),
        ),
      ),
      theme: StaffTheme.lightTheme,
      home: Consumer<StaffAuthProvider>(
        builder: (context, auth, _) {
          // Keep the login screen mounted while signing in, or its error message is lost.
          if (!auth.isAuthenticated) {
            return const StaffLoginScreen();
          }
          return const RoleRouterShell();
        },
      ),
    );
  }
}
