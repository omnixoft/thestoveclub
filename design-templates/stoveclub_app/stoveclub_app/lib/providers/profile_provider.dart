import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ProfileProvider extends ChangeNotifier {
  String name = '';
  String phone = '';
  String address = '';
  bool loaded = false;

  bool get isComplete =>
      name.trim().isNotEmpty && phone.trim().isNotEmpty && address.trim().isNotEmpty;

  Future<void> load() async {
    final prefs = await SharedPreferences.getInstance();
    name = prefs.getString('profile_name') ?? '';
    phone = prefs.getString('profile_phone') ?? '';
    address = prefs.getString('profile_address') ?? '';
    loaded = true;
    notifyListeners();
  }

  Future<void> save({
    required String name,
    required String phone,
    required String address,
  }) async {
    this.name = name.trim();
    this.phone = phone.trim();
    this.address = address.trim();
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('profile_name', this.name);
    await prefs.setString('profile_phone', this.phone);
    await prefs.setString('profile_address', this.address);
    notifyListeners();
  }

  Future<void> addOrderId(String orderId) async {
    final prefs = await SharedPreferences.getInstance();
    final list = prefs.getStringList('my_order_ids') ?? [];
    list.remove(orderId);
    list.insert(0, orderId);
    await prefs.setStringList('my_order_ids', list.take(40).toList());
  }

  Future<List<String>> getSavedOrderIds() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getStringList('my_order_ids') ?? [];
  }
}
