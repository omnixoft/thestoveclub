class AppConfig {
  /// Backend the app talks to.
  ///
  /// Default is the LOCAL Laravel server (Android emulator reaches the
  /// laptop at 10.0.2.2), so dummy/test data never touches the live
  /// website. Override at run/build time when needed:
  ///
  /// Physical phone on same Wi-Fi (use your laptop's IPv4 address):
  ///   flutter run --dart-define=API_BASE_URL=http://192.168.1.10:8000
  ///
  /// Live production build (later, when going live):
  ///   flutter build apk --dart-define=API_BASE_URL=https://thestoveclub.com.pk
  static const String apiBaseUrl = String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'https://thestoveclub.com.pk',
  );
  static const String appName = 'The Stove Club';
  static const String currency = 'Rs.';
}
