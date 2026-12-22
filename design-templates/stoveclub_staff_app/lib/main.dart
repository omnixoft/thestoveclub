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
      theme: StaffTheme.lightTheme,
      home: Consumer<StaffAuthProvider>(
        builder: (context, auth, _) {
          if (auth.isLoading && !auth.isAuthenticated) {
            return const Scaffold(
              body: Center(child: CircularProgressIndicator()),
            );
          }
          if (!auth.isAuthenticated) {
            return const StaffLoginScreen();
          }
          return const RoleRouterShell();
        },
      ),
    );
  }
}
