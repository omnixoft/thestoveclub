import 'dart:math';

import 'package:dio/dio.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../core/config.dart';
import '../models/models.dart';

class ApiService {
  ApiService()
    : _dio = Dio(
        BaseOptions(
          baseUrl: AppConfig.apiBaseUrl,
          connectTimeout: const Duration(seconds: 25),
          receiveTimeout: const Duration(seconds: 25),
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
          },
        ),
      );

  final Dio _dio;
  static const _storage = FlutterSecureStorage();
  static const _tokenKey = 'auth_token';

  Future<String?> get token => _storage.read(key: _tokenKey);

  Future<void> saveToken(String? value) async {
    if (value == null) {
      await _storage.delete(key: _tokenKey);
    } else {
      await _storage.write(key: _tokenKey, value: value);
    }
  }

  Future<Options> _authOptions() async {
    final t = await token;
    return Options(headers: t == null ? null : {'Authorization': 'Bearer $t'});
  }

  String _errorMessage(DioException e, String fallback) {
    final data = e.response?.data;
    if (data is Map) {
      final map = asMap(data);
      final errors = map['errors'];
      if (errors is Map && errors.isNotEmpty) {
        final first = errors.values.first;
        if (first is List && first.isNotEmpty) return first.first.toString();
        return first.toString();
      }
      return map['message']?.toString() ?? fallback;
    }
    return e.message ?? fallback;
  }

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String phone,
    required String password,
  }) async {
    try {
      final res = await _dio.post(
        '/api/v1/auth/register',
        data: {
          'name': name,
          'email': email,
          'phone': phone,
          'password': password,
          'password_confirmation': password,
          'device_name': 'flutter-app',
        },
      );
      final data = asMap(asMap(res.data)['data']);
      await saveToken(data['token']?.toString());
      return data;
    } on DioException catch (e) {
      throw Exception(_errorMessage(e, 'Registration failed'));
    }
  }

  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final res = await _dio.post(
        '/api/v1/auth/login',
        data: {
          'email': email,
          'password': password,
          'device_name': 'flutter-app',
        },
      );
      final data = asMap(asMap(res.data)['data']);
      await saveToken(data['token']?.toString());
      return data;
    } on DioException catch (e) {
      throw Exception(_errorMessage(e, 'Login failed'));
    }
  }

  Future<Map<String, dynamic>?> me() async {
    if (await token == null) return null;
    try {
      final res = await _dio.get(
        '/api/v1/auth/me',
        options: await _authOptions(),
      );
      return asMap(asMap(res.data)['data']);
    } on DioException catch (e) {
      if (e.response?.statusCode == 401) await saveToken(null);
      return null;
    }
  }

  Future<void> logout() async {
    try {
      await _dio.post('/api/v1/auth/logout', options: await _authOptions());
    } catch (_) {}
    await saveToken(null);
  }

  Future<List<OrderSummary>> getMyOrders() async {
    final res = await _dio.get(
      '/api/v1/my-orders',
      options: await _authOptions(),
    );
    final data = asMap(res.data);
    return asList(
      data['data'],
    ).whereType<Map>().map((e) => OrderSummary.fromJson(asMap(e))).toList();
  }

  Future<List<Map<String, dynamic>>> getAddresses() async {
    final res = await _dio.get(
      '/api/v1/addresses',
      options: await _authOptions(),
    );
    return asList(asMap(res.data)['data']).whereType<Map>().map(asMap).toList();
  }

  Future<void> saveAddress(Map<String, dynamic> address) async {
    await _dio.post(
      '/api/v1/addresses',
      data: address,
      options: await _authOptions(),
    );
  }

  Future<void> syncAbandonedCart(
    String sessionId,
    List<Map<String, dynamic>> cart,
  ) async {
    try {
      await _dio.post(
        '/api/v1/abandoned-cart',
        data: {'session_id': sessionId, 'cart': cart},
        options: await _authOptions(),
      );
    } catch (_) {
      // Best effort only; never block shopping on analytics sync.
    }
  }

  Future<void> registerDeviceToken(String token, String platform) async {
    try {
      await _dio.post(
        '/api/v1/device-token',
        data: {'token': token, 'platform': platform},
        options: await _authOptions(),
      );
    } catch (_) {}
  }

  Future<Map<String, dynamic>> getReviews() async {
    final res = await _dio.get('/api/v1/reviews');
    return asMap(asMap(res.data)['data']);
  }

  Future<void> submitReview({
    required String orderId,
    required String phone,
    required int rating,
    String? comment,
  }) async {
    try {
      await _dio.post(
        '/api/v1/reviews',
        data: {
          'order_id': orderId,
          'phone': phone,
          'rating': rating,
          'comment': comment,
        },
      );
    } on DioException catch (e) {
      throw Exception(_errorMessage(e, 'Review failed'));
    }
  }

  Future<HomeData> getHome() async {
    final res = await _dio.get('/api/v1/home');
    final data = asMap(res.data);
    if (data['success'] != true) {
      throw Exception(data['message'] ?? 'Failed to load home');
    }
    return HomeData.fromJson(asMap(data['data']));
  }

  Future<List<DeliveryArea>> getAreas(int cityId) async {
    final res = await _dio.get('/api/v1/areas/$cityId');
    final data = asMap(res.data);
    return asList(
      data['data'],
    ).whereType<Map>().map((e) => DeliveryArea.fromJson(asMap(e))).toList();
  }

  Future<List<AreaCoord>> getAreasCoords() async {
    final res = await _dio.get('/api/v1/areas-coords');
    final data = asMap(res.data);
    return asList(
      data['data'],
    ).whereType<Map>().map((e) => AreaCoord.fromJson(asMap(e))).toList();
  }

  Future<double> getDeliveryFee(int areaId) async {
    final res = await _dio.get('/api/v1/delivery-fee/$areaId');
    final data = asMap(res.data);
    return asDouble(asMap(data['data'])['delivery_fee']);
  }

  Future<Map<String, dynamic>> placeOrder(Map<String, dynamic> payload) async {
    try {
      final res = await _dio.post('/api/v1/orders', data: payload);
      return asMap(res.data);
    } on DioException catch (e) {
      final data = e.response?.data;
      if (data is Map) {
        final map = asMap(data);
        final errors = map['errors'];
        String? firstError;
        if (errors is Map && errors.isNotEmpty) {
          final first = errors.values.first;
          if (first is List && first.isNotEmpty) {
            firstError = first.first.toString();
          } else {
            firstError = first.toString();
          }
        }
        throw Exception(
          firstError ??
              map['message']?.toString() ??
              map['error']?.toString() ??
              'Order failed',
        );
      }
      throw Exception(
        e.message ?? 'Order failed. Check internet and try again.',
      );
    }
  }

  Future<Map<String, dynamic>> trackOrder(
    String orderId, {
    String? phone,
  }) async {
    final res = await _dio.get(
      '/api/v1/orders/track/$orderId',
      queryParameters: phone == null || phone.isEmpty ? null : {'phone': phone},
    );
    final data = asMap(res.data);
    if (data['success'] != true) {
      throw Exception(data['message'] ?? 'Order not found');
    }
    return asMap(data['data']);
  }

  Future<List<OrderSummary>> getOrdersByPhone(String phone) async {
    try {
      final res = await _dio.get(
        '/api/v1/orders',
        queryParameters: {'phone': phone},
      );
      final data = asMap(res.data);
      if (data['success'] != true) {
        throw Exception(data['message'] ?? 'Failed to load orders');
      }
      return asList(
        data['data'],
      ).whereType<Map>().map((e) => OrderSummary.fromJson(asMap(e))).toList();
    } on DioException catch (e) {
      throw Exception(
        e.response?.data is Map
            ? (asMap(e.response!.data)['message']?.toString() ??
                  'Orders API unavailable')
            : 'Orders API unavailable',
      );
    }
  }

  Future<OrderSummary?> getOrderSummary(String orderId, {String? phone}) async {
    try {
      final data = await trackOrder(orderId, phone: phone);
      return OrderSummary.fromJson(data);
    } catch (_) {
      return null;
    }
  }

  /// Haversine distance in KM (same as website)
  static double distanceKm(double lat1, double lon1, double lat2, double lon2) {
    const r = 6371.0;
    final dLat = _toRad(lat2 - lat1);
    final dLon = _toRad(lon2 - lon1);
    final a =
        sin(dLat / 2) * sin(dLat / 2) +
        cos(_toRad(lat1)) * cos(_toRad(lat2)) * sin(dLon / 2) * sin(dLon / 2);
    final c = 2 * atan2(sqrt(a), sqrt(1 - a));
    return r * c;
  }

  static double _toRad(double deg) => deg * pi / 180;
}
