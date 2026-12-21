import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:stoveclub_app/main.dart';
import 'package:stoveclub_app/providers/auth_provider.dart';
import 'package:stoveclub_app/providers/cart_provider.dart';
import 'package:stoveclub_app/providers/profile_provider.dart';

void main() {
  testWidgets('App launches splash screen', (WidgetTester tester) async {
    SharedPreferences.setMockInitialValues({});
    await tester.pumpWidget(
      MultiProvider(
        providers: [
          ChangeNotifierProvider(create: (_) => CartProvider()),
          ChangeNotifierProvider(create: (_) => ProfileProvider()),
          ChangeNotifierProvider(create: (_) => AuthProvider()),
        ],
        child: const StoveClubApp(),
      ),
    );
    expect(find.text('The Stove Club'), findsWidgets);
    // Let the splash timer finish so no timers are left pending.
    await tester.pump(const Duration(milliseconds: 1700));
    await tester.pump();
  });
}
