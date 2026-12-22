import 'package:flutter/foundation.dart';

import '../services/api_service.dart';

class AuthProvider extends ChangeNotifier {
  final ApiService _api = ApiService();

  Map<String, dynamic>? user;
  bool loaded = false;

  bool get isLoggedIn => user != null;
  String get name => user?['name']?.toString() ?? '';
  String get email => user?['email']?.toString() ?? '';
  String get phone => user?['phone']?.toString() ?? '';

  Future<void> load() async {
    user = await _api.me();
    loaded = true;
    notifyListeners();
  }

  Future<void> login({required String email, required String password}) async {
    final data = await _api.login(email: email, password: password);
    user = data['user'] is Map
        ? Map<String, dynamic>.from(data['user'] as Map)
        : await _api.me();
    notifyListeners();
  }

  Future<void> register({
    required String name,
    required String email,
    required String phone,
    required String password,
  }) async {
    final data = await _api.register(
      name: name,
      email: email,
      phone: phone,
      password: password,
    );
    user = data['user'] is Map
        ? Map<String, dynamic>.from(data['user'] as Map)
        : await _api.me();
    notifyListeners();
  }

  Future<void> logout() async {
    await _api.logout();
    user = null;
    notifyListeners();
  }
}
