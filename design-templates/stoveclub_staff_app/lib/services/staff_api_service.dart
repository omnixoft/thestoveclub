import 'package:dio/dio.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../core/config.dart';
import '../models/staff_models.dart';

class StaffApiService {
  StaffApiService._();
  static final StaffApiService instance = StaffApiService._();

  static const _tokenKey = 'staff_auth_token';
  final FlutterSecureStorage _storage = const FlutterSecureStorage();
  String? _token;

  late final Dio _dio = Dio(
    BaseOptions(
      baseUrl: '${StaffConfig.apiBaseUrl}/api/v1',
      connectTimeout: const Duration(seconds: 12),
      receiveTimeout: const Duration(seconds: 15),
      headers: {'Accept': 'application/json'},
    ),
  )..interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          final prefs = await SharedPreferences.getInstance();
          final override = prefs.getString(StaffConfig.serverOverrideKey);
          if (override != null && override.trim().isNotEmpty) {
            final clean = override.trim().replaceAll(RegExp(r'/+$'), '');
            options.baseUrl = '$clean/api/v1';
          } else {
            options.baseUrl = '${StaffConfig.apiBaseUrl}/api/v1';
          }
          if (_token != null && _token!.isNotEmpty) {
            options.headers['Authorization'] = 'Bearer $_token';
          }
          handler.next(options);
        },
      ),
    );

  Future<String?> loadToken() async {
    _token = await _storage.read(key: _tokenKey);
    return _token;
  }

  Future<void> saveToken(String token) async {
    _token = token;
    await _storage.write(key: _tokenKey, value: token);
  }

  Future<void> clearToken() async {
    _token = null;
    await _storage.delete(key: _tokenKey);
  }

  Future<void> setServerOverride(String? url) async {
    final prefs = await SharedPreferences.getInstance();
    if (url == null || url.trim().isEmpty) {
      await prefs.remove(StaffConfig.serverOverrideKey);
    } else {
      final formatted = url.trim().startsWith('http') ? url.trim() : 'http://${url.trim()}';
      await prefs.setString(StaffConfig.serverOverrideKey, formatted);
    }
  }

  Future<String?> getServerOverride() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(StaffConfig.serverOverrideKey);
  }

  String extractError(Object e) {
    if (e is DioException) {
      final data = e.response?.data;
      if (data is Map<String, dynamic>) {
        if (data['message'] != null) return data['message'].toString();
        if (data['errors'] is Map) {
          final first = (data['errors'] as Map).values.first;
          if (first is List && first.isNotEmpty) return first.first.toString();
        }
      }
      final status = e.response?.statusCode;
      return status == null
          ? 'Cannot reach the server. Check your internet connection and try again.'
          : 'Server error ($status). Please try again.';
    }
    return e.toString();
  }

  Future<String> login(String email, String password) async {
    final res = await _dio.post('/auth/login', data: {
      'email': email.trim(),
      'password': password,
      'device_name': 'stoveclub_staff_app',
    });
    final token = (res.data['data']?['token'] ?? res.data['token']).toString();
    await saveToken(token);
    return token;
  }

  Future<void> logout() async {
    try {
      await _dio.post('/auth/logout');
    } catch (_) {}
    await clearToken();
  }

  Future<({StaffUser user, List<String> capabilities})> getMe() async {
    final res = await _dio.get('/staff/me');
    final data = res.data['data'] as Map<String, dynamic>;
    return (
      user: StaffUser.fromJson(data['user'] as Map<String, dynamic>),
      capabilities: (data['capabilities'] as List<dynamic>? ?? []).map((e) => e.toString()).toList(),
    );
  }

  Future<Map<String, dynamic>> getDashboard() async {
    final res = await _dio.get('/staff/dashboard');
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<Map<String, dynamic>> getReports({String period = 'today'}) async {
    final res = await _dio.get('/staff/reports', queryParameters: {'period': period});
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<List<StaffOrder>> getOrders({String? status, String? type, String? date}) async {
    final res = await _dio.get('/staff/orders', queryParameters: {
      if (status != null) 'status': status,
      if (type != null) 'type': type,
      if (date != null) 'date': date,
    });
    final list = res.data['data']['orders'] as List<dynamic>;
    return list.map((e) => StaffOrder.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<StaffOrder> updateOrderStatus(int id, String status, {String? note}) async {
    final res = await _dio.patch('/staff/orders/$id/status', data: {
      'status': status,
      if (note != null) 'note': note,
    });
    return StaffOrder.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<StaffOrder> assignRider(int orderId, int riderId) async {
    final res = await _dio.post('/staff/orders/$orderId/assign-rider', data: {'rider_id': riderId});
    return StaffOrder.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<StaffOrder> collectPayment(int orderId, {String method = 'cash'}) async {
    final res = await _dio.post('/staff/orders/$orderId/collect-payment', data: {'method': method});
    return StaffOrder.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<Map<String, dynamic>> createOrder({
    required String orderType,
    int? tableId,
    int? branchId,
    String? customerName,
    String? customerPhone,
    String? note,
    required List<Map<String, dynamic>> items,
  }) async {
    final res = await _dio.post('/staff/orders', data: {
      'order_type': orderType,
      if (tableId != null) 'table_id': tableId,
      if (branchId != null) 'branch_id': branchId,
      if (customerName != null) 'delivery_name': customerName,
      if (customerPhone != null) 'delivery_phone': customerPhone,
      if (note != null) 'note': note,
      'items': items,
    });
    return Map<String, dynamic>.from(res.data as Map);
  }

  Future<List<RiderInfo>> getRiders({bool availableOnly = false}) async {
    final res = await _dio.get('/staff/riders', queryParameters: {
      if (availableOnly) 'available_only': 1,
    });
    final list = res.data['data'] as List<dynamic>;
    return list.map((e) => RiderInfo.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<void> updateRiderLocation(double lat, double lng, {bool isOnline = true}) async {
    await _dio.post('/staff/rider/location', data: {
      'latitude': lat,
      'longitude': lng,
      'is_online': isOnline,
    });
  }

  Future<List<StaffTable>> getTables() async {
    final res = await _dio.get('/staff/tables');
    final list = res.data['data'] as List<dynamic>;
    return list.map((e) => StaffTable.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<StaffTable> updateTableStatus(int id, String status, {String? customerName, String? note}) async {
    final res = await _dio.patch('/staff/tables/$id/status', data: {
      'status': status,
      if (customerName != null) 'customer_name': customerName,
      if (note != null) 'note': note,
    });
    return StaffTable.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<Map<String, dynamic>> getMenu() async {
    final res = await _dio.get('/staff/menu');
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<void> toggleProductAvailability(int productId, bool isAvailable) async {
    await _dio.patch('/staff/products/$productId/availability', data: {'is_available': isAvailable});
  }

  Future<Map<String, dynamic>> toggleBranchAvailability(bool isClosed, {String? reason}) async {
    final res = await _dio.patch('/staff/branch/availability', data: {
      'is_closed': isClosed,
      if (reason != null) 'close_reason': reason,
    });
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  // Attendance
  Future<Map<String, dynamic>> checkIn({double? lat, double? lng}) async {
    final res = await _dio.post('/staff/attendance/check-in', data: {
      if (lat != null) 'latitude': lat,
      if (lng != null) 'longitude': lng,
    });
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<Map<String, dynamic>> checkOut({double? lat, double? lng}) async {
    final res = await _dio.post('/staff/attendance/check-out', data: {
      if (lat != null) 'latitude': lat,
      if (lng != null) 'longitude': lng,
    });
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<Map<String, dynamic>> getMyAttendance({String? month}) async {
    final res = await _dio.get('/staff/attendance/me', queryParameters: {
      if (month != null) 'month': month,
    });
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<Map<String, dynamic>> getPresentNow() async {
    final res = await _dio.get('/staff/attendance/present-now');
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  Future<Map<String, dynamic>> getAttendanceReport({String? month}) async {
    final res = await _dio.get('/staff/attendance/report', queryParameters: {
      if (month != null) 'month': month,
    });
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  // Inventory
  Future<List<InventoryItemModel>> getInventoryItems() async {
    final res = await _dio.get('/staff/inventory/items');
    final list = res.data['data'] as List<dynamic>;
    return list.map((e) => InventoryItemModel.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<InventoryItemModel> createInventoryItem(Map<String, dynamic> payload) async {
    final res = await _dio.post('/staff/inventory/items', data: payload);
    return InventoryItemModel.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<void> recordStockMovement(Map<String, dynamic> payload) async {
    await _dio.post('/staff/inventory/movements', data: payload);
  }

  /// What each dish uses up: {id, product_id, product_name, variant_name, ingredient_name, unit, quantity}.
  Future<List<Map<String, dynamic>>> getRecipes() async {
    final res = await _dio.get('/staff/inventory/recipes');
    return List<Map<String, dynamic>>.from(res.data['data'] as List);
  }

  Future<void> saveRecipe({required int productId, String? size, required int itemId, required double quantity}) async {
    await _dio.post('/staff/inventory/recipes', data: {
      'product_id': productId,
      'variant_name': size,
      'inventory_item_id': itemId,
      'quantity': quantity,
    });
  }

  Future<void> deleteRecipe(int id) async {
    await _dio.delete('/staff/inventory/recipes/$id');
  }

  Future<Map<String, dynamic>> getInventoryBudget({String? month}) async {
    final res = await _dio.get('/staff/inventory/budget', queryParameters: {
      if (month != null) 'month': month,
    });
    return Map<String, dynamic>.from(res.data['data'] as Map);
  }

  // Notifications
  Future<({int unreadCount, List<AppNotificationModel> items})> getNotifications() async {
    final res = await _dio.get('/staff/notifications');
    final data = res.data['data'] as Map<String, dynamic>;
    final list = data['notifications'] as List<dynamic>;
    return (
      unreadCount: (data['unread_count'] as num?)?.toInt() ?? 0,
      items: list.map((e) => AppNotificationModel.fromJson(e as Map<String, dynamic>)).toList(),
    );
  }

  Future<void> markNotificationRead(int id) async {
    await _dio.post('/staff/notifications/$id/read');
  }

  Future<void> markAllNotificationsRead() async {
    await _dio.post('/staff/notifications/read-all');
  }
}
