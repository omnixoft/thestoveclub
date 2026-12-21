import 'dart:math';

import 'package:dio/dio.dart';
import '../core/config.dart';
import '../models/models.dart';

class ApiService {
  ApiService()
      : _dio = Dio(BaseOptions(
          baseUrl: AppConfig.apiBaseUrl,
          connectTimeout: const Duration(seconds: 25),
          receiveTimeout: const Duration(seconds: 25),
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
          },
        ));

  final Dio _dio;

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
    return asList(data['data']).whereType<Map>().map((e) => DeliveryArea.fromJson(asMap(e))).toList();
  }

  Future<List<AreaCoord>> getAreasCoords() async {
    final res = await _dio.get('/api/v1/areas-coords');
    final data = asMap(res.data);
    return asList(data['data']).whereType<Map>().map((e) => AreaCoord.fromJson(asMap(e))).toList();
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
      throw Exception(e.message ?? 'Order failed. Check internet and try again.');
    }
  }

  Future<Map<String, dynamic>> trackOrder(String orderId) async {
    final res = await _dio.get('/api/v1/orders/track/$orderId');
    final data = asMap(res.data);
    if (data['success'] != true) {
      throw Exception(data['message'] ?? 'Order not found');
    }
    return asMap(data['data']);
  }

  Future<List<OrderSummary>> getOrdersByPhone(String phone) async {
    try {
      final res = await _dio.get('/api/v1/orders', queryParameters: {'phone': phone});
      final data = asMap(res.data);
      if (data['success'] != true) {
        throw Exception(data['message'] ?? 'Failed to load orders');
      }
      return asList(data['data']).whereType<Map>().map((e) => OrderSummary.fromJson(asMap(e))).toList();
    } on DioException catch (e) {
      throw Exception(
        e.response?.data is Map
            ? (asMap(e.response!.data)['message']?.toString() ?? 'Orders API unavailable')
            : 'Orders API unavailable',
      );
    }
  }

  Future<OrderSummary?> getOrderSummary(String orderId) async {
    try {
      final data = await trackOrder(orderId);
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
    final a = sin(dLat / 2) * sin(dLat / 2) +
        cos(_toRad(lat1)) * cos(_toRad(lat2)) * sin(dLon / 2) * sin(dLon / 2);
    final c = 2 * atan2(sqrt(a), sqrt(1 - a));
    return r * c;
  }

  static double _toRad(double deg) => deg * pi / 180;
}
