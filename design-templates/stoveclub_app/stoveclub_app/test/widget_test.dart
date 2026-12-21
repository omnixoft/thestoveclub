import 'package:flutter_test/flutter_test.dart';
import 'package:stoveclub_app/main.dart';

void main() {
  testWidgets('App launches splash screen', (WidgetTester tester) async {
    await tester.pumpWidget(const StoveClubApp());
    expect(find.text('The Stove Club'), findsOneWidget);
  });
}
