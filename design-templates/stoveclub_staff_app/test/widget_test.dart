import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:stoveclub_staff_app/main.dart';
import 'package:stoveclub_staff_app/providers/staff_auth_provider.dart';

Widget _app() => ChangeNotifierProvider(
      create: (_) => StaffAuthProvider(),
      child: const StoveClubStaffApp(),
    );

void main() {
  setUp(() => SharedPreferences.setMockInitialValues({}));

  testWidgets('Staff app shows login screen when unauthenticated', (tester) async {
    await tester.pumpWidget(_app());
    expect(find.text('Staff Sign In'), findsOneWidget);
  });

  testWidgets('Failed login shows an error and keeps the typed email', (tester) async {
    await tester.pumpWidget(_app());
    await tester.enterText(find.byType(TextField).first, 'someone@example.com');

    // flutter_test answers every HTTP request with status 400.
    final signIn = find.widgetWithText(ElevatedButton, 'Sign In');
    await tester.ensureVisible(signIn);
    await tester.runAsync(() async {
      await tester.tap(signIn);
      await tester.pump();
      await Future<void>.delayed(const Duration(seconds: 1));
    });
    await tester.pump();

    expect(find.text('Server error (400). Please try again.'), findsOneWidget);
    expect(find.text('someone@example.com'), findsOneWidget);
  });
}
