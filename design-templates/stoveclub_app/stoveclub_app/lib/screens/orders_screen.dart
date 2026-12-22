import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../providers/auth_provider.dart';
import '../providers/profile_provider.dart';
import '../services/api_service.dart';
import '../widgets/app_widgets.dart';
import 'track_order_screen.dart';

class OrdersScreen extends StatefulWidget {
  const OrdersScreen({super.key});

  @override
  State<OrdersScreen> createState() => _OrdersScreenState();
}

class _OrdersScreenState extends State<OrdersScreen> {
  final _api = ApiService();
  List<OrderSummary> _orders = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) => _load());
  }

  Future<void> _load() async {
    final profile = context.read<ProfileProvider>();
    final auth = context.read<AuthProvider>();
    if (auth.isLoggedIn) {
      try {
        final list = await _api.getMyOrders();
        if (mounted) {
          setState(() {
            _orders = list;
            _loading = false;
            _error = list.isEmpty ? 'Abhi tak koi order nahi.' : null;
          });
        }
        return;
      } catch (_) {
        // Fall through to guest phone lookup.
      }
    }
    if (profile.phone.trim().isEmpty) {
      setState(() {
        _loading = false;
        _error = 'Profile mein phone number save karein taake orders dikhein.';
        _orders = [];
      });
      return;
    }

    setState(() {
      _loading = true;
      _error = null;
    });

    try {
      final list = await _api.getOrdersByPhone(profile.phone);
      if (mounted) {
        setState(() {
          _orders = list;
          _loading = false;
        });
      }
    } catch (_) {
      // Fallback: track locally saved order IDs (works even if GET /orders not deployed).
      try {
        final ids = await profile.getSavedOrderIds();
        final summaries = <OrderSummary>[];
        for (final id in ids) {
          final s = await _api.getOrderSummary(id, phone: profile.phone);
          if (s != null) summaries.add(s);
        }
        if (mounted) {
          setState(() {
            _orders = summaries;
            _loading = false;
            _error = summaries.isEmpty
                ? 'Abhi tak koi order nahi, ya pehle wale orders sync nahi hue.'
                : null;
          });
        }
      } catch (e) {
        if (mounted) {
          setState(() {
            _error = e.toString().replaceFirst(RegExp(r'^Exception:\s*'), '');
            _loading = false;
          });
        }
      }
    }
  }

  String _statusLabel(String status) => switch (status) {
    'pending' => 'Received',
    'accepted' => 'Accepted',
    'preparing' => 'Preparing',
    'ready' => 'Ready',
    'dispatched' => 'On the Way',
    'delivered' => 'Delivered',
    'cancelled' => 'Cancelled',
    _ => status,
  };

  Color _statusColor(String status) => switch (status) {
    'delivered' => Colors.green,
    'cancelled' => Colors.red,
    'dispatched' => Colors.blue,
    _ => AppTheme.primary,
  };

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(
        title: const Text('My Orders'),
        actions: [
          IconButton(onPressed: _load, icon: const Icon(Icons.refresh_rounded)),
        ],
      ),
      body: _loading
          ? const Center(
              child: CircularProgressIndicator(color: AppTheme.primary),
            )
          : _error != null
          ? AppEmptyState(
              icon: Icons.receipt_long_outlined,
              title: 'Orders unavailable',
              subtitle: _error,
              actionLabel: 'Retry',
              onAction: _load,
            )
          : _orders.isEmpty
          ? const AppEmptyState(
              icon: Icons.receipt_long_outlined,
              title: 'No orders yet',
              subtitle: 'Apna pehla order place karein — yahan dikhega',
            )
          : RefreshIndicator(
              onRefresh: _load,
              color: AppTheme.primary,
              child: ListView.separated(
                padding: const EdgeInsets.all(16),
                itemCount: _orders.length,
                separatorBuilder: (_, __) => const SizedBox(height: 10),
                itemBuilder: (_, i) {
                  final o = _orders[i];
                  final color = _statusColor(o.status);
                  return Material(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(16),
                    child: InkWell(
                      borderRadius: BorderRadius.circular(16),
                      onTap: () => Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) =>
                              TrackOrderScreen(initialOrderId: o.orderId),
                        ),
                      ),
                      child: Container(
                        padding: const EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(16),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.04),
                              blurRadius: 10,
                              offset: const Offset(0, 3),
                            ),
                          ],
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                Expanded(
                                  child: Text(
                                    o.orderId,
                                    style: const TextStyle(
                                      fontWeight: FontWeight.w800,
                                    ),
                                  ),
                                ),
                                Container(
                                  padding: const EdgeInsets.symmetric(
                                    horizontal: 10,
                                    vertical: 4,
                                  ),
                                  decoration: BoxDecoration(
                                    color: color.withValues(alpha: 0.12),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Text(
                                    _statusLabel(o.status),
                                    style: TextStyle(
                                      color: color,
                                      fontWeight: FontWeight.w800,
                                      fontSize: 12,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 10),
                            Text(
                              '${AppConfig.currency} ${o.total.toStringAsFixed(0)}  •  ${o.orderType}',
                              style: const TextStyle(
                                color: AppTheme.textSecondary,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                            if (o.createdAt != null) ...[
                              const SizedBox(height: 4),
                              Text(
                                o.createdAt!,
                                style: const TextStyle(
                                  fontSize: 12,
                                  color: AppTheme.textSecondary,
                                ),
                              ),
                            ],
                            const SizedBox(height: 8),
                            const Row(
                              children: [
                                Text(
                                  'View receipt',
                                  style: TextStyle(
                                    color: AppTheme.primary,
                                    fontWeight: FontWeight.w700,
                                  ),
                                ),
                                SizedBox(width: 4),
                                Icon(
                                  Icons.receipt_long,
                                  size: 16,
                                  color: AppTheme.primary,
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ),
                  );
                },
              ),
            ),
    );
  }
}
