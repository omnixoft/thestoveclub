import 'dart:async';
import 'dart:convert';

import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/models.dart';
import '../services/api_service.dart';

enum OrderType { delivery, pickup }

class CartProvider extends ChangeNotifier {
  final Map<String, CartItem> _items = {};
  OrderType orderType = OrderType.delivery;
  City? selectedCity;
  DeliveryArea? selectedArea;
  Branch? selectedBranch;
  double deliveryFee = 0;
  String? lastOrderId;
  String? restaurantId;

  List<CartItem> get items => _items.values.toList();
  int get itemCount => _items.values.fold(0, (sum, i) => sum + i.quantity);
  double get subtotal => _items.values.fold(0, (sum, i) => sum + i.totalPrice);
  double get grandTotal =>
      subtotal + (orderType == OrderType.delivery ? deliveryFee : 0);

  bool get hasLocation => orderType == OrderType.delivery
      ? selectedArea != null
      : selectedBranch != null;

  String get locationLabel {
    if (orderType == OrderType.pickup && selectedBranch != null) {
      return 'Pickup • ${selectedBranch!.name}';
    }
    if (selectedArea != null) {
      final city = selectedCity?.name;
      return city == null ? selectedArea!.name : '${selectedArea!.name}, $city';
    }
    return 'Select your location';
  }

  void setOrderType(OrderType type) {
    orderType = type;
    notifyListeners();
  }

  void addItem(CartItem item) {
    final key = item.cartKey;
    if (_items.containsKey(key)) {
      _items[key]!.quantity += item.quantity;
    } else {
      _items[key] = item;
    }
    _persistAndSync();
    notifyListeners();
  }

  void updateQuantity(String key, int qty) {
    if (qty <= 0) {
      _items.remove(key);
    } else if (_items.containsKey(key)) {
      _items[key]!.quantity = qty;
    }
    _persistAndSync();
    notifyListeners();
  }

  void removeItem(String key) {
    _items.remove(key);
    _persistAndSync();
    notifyListeners();
  }

  void clear() {
    _items.clear();
    _persistAndSync();
    notifyListeners();
  }

  Future<void> loadSavedCart() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final raw = prefs.getString('saved_cart');
      if (raw == null || raw.isEmpty) return;
      final decoded = jsonDecode(raw);
      if (decoded is! List) return;
      _items.clear();
      for (final entry in decoded.whereType<Map>()) {
        final item = CartItem.fromJson(Map<String, dynamic>.from(entry));
        _items[item.cartKey] = item;
      }
      restaurantId = prefs.getString('saved_cart_restaurant_id');
      notifyListeners();
    } catch (_) {
      // Corrupt saved cart should never block app startup.
    }
  }

  void _persistAndSync() {
    unawaited(_persistAndSyncAsync());
  }

  Future<void> _persistAndSyncAsync() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(
        'saved_cart',
        jsonEncode(_items.values.map((e) => e.toJson()).toList()),
      );
      if (restaurantId != null) {
        await prefs.setString('saved_cart_restaurant_id', restaurantId!);
      }
      var sessionId = prefs.getString('cart_session_id');
      if (sessionId == null) {
        sessionId = 'app-${DateTime.now().microsecondsSinceEpoch}';
        await prefs.setString('cart_session_id', sessionId);
      }
      await ApiService().syncAbandonedCart(
        sessionId,
        _items.values.map((e) => e.toOrderJson()).toList(),
      );
    } catch (_) {}
  }

  void setCity(City? city) {
    selectedCity = city;
    selectedArea = null;
    deliveryFee = 0;
    notifyListeners();
  }

  void setArea(DeliveryArea? area) {
    selectedArea = area;
    deliveryFee = area?.deliveryFee ?? 0;
    notifyListeners();
  }

  void setBranch(Branch? branch) {
    selectedBranch = branch;
    notifyListeners();
  }

  void setLastOrderId(String id) {
    lastOrderId = id;
    notifyListeners();
  }

  Future<void> loadSavedLocation() async {
    final prefs = await SharedPreferences.getInstance();
    final type = prefs.getString('order_type');
    if (type == 'pickup') {
      orderType = OrderType.pickup;
    }
    final cityId = prefs.getInt('city_id');
    final cityName = prefs.getString('city_name');
    if (cityId != null && cityName != null) {
      selectedCity = City(id: cityId, name: cityName);
    }
    final areaId = prefs.getInt('area_id');
    final areaName = prefs.getString('area_name');
    if (areaId != null && areaName != null) {
      selectedArea = DeliveryArea(
        id: areaId,
        name: areaName,
        deliveryFee: prefs.getDouble('delivery_fee') ?? 0,
        deliveryTime: prefs.getString('delivery_time') ?? '30-45 Mins',
      );
      deliveryFee = selectedArea!.deliveryFee;
    }
    final branchId = prefs.getInt('branch_id');
    final branchName = prefs.getString('branch_name');
    if (branchId != null && branchName != null) {
      selectedBranch = Branch(
        id: branchId,
        name: branchName,
        location: prefs.getString('branch_location') ?? '',
      );
    }
    notifyListeners();
  }

  Future<void> saveLocation() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(
      'order_type',
      orderType == OrderType.pickup ? 'pickup' : 'delivery',
    );
    if (selectedCity != null) {
      await prefs.setInt('city_id', selectedCity!.id);
      await prefs.setString('city_name', selectedCity!.name);
    } else {
      await prefs.remove('city_id');
      await prefs.remove('city_name');
    }
    if (selectedArea != null) {
      await prefs.setInt('area_id', selectedArea!.id);
      await prefs.setString('area_name', selectedArea!.name);
      await prefs.setDouble('delivery_fee', selectedArea!.deliveryFee);
      await prefs.setString('delivery_time', selectedArea!.deliveryTime);
    } else {
      await prefs.remove('area_id');
      await prefs.remove('area_name');
    }
    if (selectedBranch != null) {
      await prefs.setInt('branch_id', selectedBranch!.id);
      await prefs.setString('branch_name', selectedBranch!.name);
      await prefs.setString('branch_location', selectedBranch!.location);
    } else {
      await prefs.remove('branch_id');
      await prefs.remove('branch_name');
    }
  }

  List<Map<String, dynamic>> toOrderItems() =>
      _items.values.map((e) => e.toOrderJson()).toList();
}
