import 'package:flutter/foundation.dart';
import '../models/staff_models.dart';
import '../services/staff_api_service.dart';

class StaffAuthProvider extends ChangeNotifier {
  StaffUser? _user;
  List<String> _capabilities = [];
  bool _loading = false;
  int _unreadNotifications = 0;

  StaffUser? get user => _user;
  List<String> get capabilities => _capabilities;
  bool get isAuthenticated => _user != null;
  bool get isLoading => _loading;
  int get unreadNotifications => _unreadNotifications;
  String get role => _user?.primaryRole ?? '';

  bool hasCap(String cap) => _capabilities.contains(cap);

  bool get isManager =>
      role == 'super-admin' || role == 'Restaurant' || role == 'branch';

  Future<void> loadSession() async {
    _loading = true;
    notifyListeners();
    try {
      final token = await StaffApiService.instance.loadToken();
      if (token != null && token.isNotEmpty) {
        final me = await StaffApiService.instance.getMe();
        _user = me.user;
        _capabilities = me.capabilities;
        await refreshUnreadCount();
      }
    } catch (_) {
      await StaffApiService.instance.clearToken();
      _user = null;
      _capabilities = [];
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> login(String email, String password) async {
    _loading = true;
    notifyListeners();
    try {
      await StaffApiService.instance.login(email, password);
      final me = await StaffApiService.instance.getMe();
      _user = me.user;
      _capabilities = me.capabilities;
      await refreshUnreadCount();
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> refreshUnreadCount() async {
    if (!isAuthenticated) return;
    try {
      final res = await StaffApiService.instance.getNotifications();
      _unreadNotifications = res.unreadCount;
      notifyListeners();
    } catch (_) {}
  }

  /// Opens or closes the branch for customer orders.
  Future<void> setAcceptingOrders(bool accepting) async {
    await StaffApiService.instance.toggleBranchAvailability(!accepting);
    try {
      _user = (await StaffApiService.instance.getMe()).user;
      notifyListeners();
    } catch (_) {
      // The change is saved; the profile refreshes on the next load.
    }
  }

  Future<void> logout() async {
    await StaffApiService.instance.logout();
    _user = null;
    _capabilities = [];
    _unreadNotifications = 0;
    notifyListeners();
  }
}
