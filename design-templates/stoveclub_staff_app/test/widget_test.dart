import 'package:flutter_test/flutter_test.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:stoveclub_staff_app/main.dart';
import 'package:stoveclub_staff_app/providers/staff_auth_provider.dart';

void main() {
  testWidgets('Staff app shows login screen when unauthenticated', (WidgetTester tester) async {
    SharedPreferences.setMockInitialValues({});
    await tester.pumpWidget(
      ChangeNotifierProvider(
        create: (_) => StaffAuthProvider(),
        child: const StoveClubStaffApp(),
      ),
    );
    expect(find.text('Staff Sign In'), findsOneWidget);
  });
}
