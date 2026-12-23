class StaffConfig {
  /// Default points to the hosted server; the subdomain really is spelled "restuarant".
  /// For physical phone testing, set the laptop IP via the in-app Server dialog
  /// or pass --dart-define=API_BASE_URL=http://<LAPTOP-IP>:8000.
  static const String apiBaseUrl = String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'https://restuarant.hayviral.com',
  );
  static const String serverOverrideKey = 'api_base_url_override';
  static const String appName = 'The Stove Club Staff';
  static const String currency = 'Rs.';
}
