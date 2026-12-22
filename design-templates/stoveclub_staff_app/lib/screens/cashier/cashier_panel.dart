import 'package:flutter/material.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class CashierPanel extends StatefulWidget {
  const CashierPanel({super.key});

  @override
  State<CashierPanel> createState() => _CashierPanelState();
}

class _CashierPanelState extends State<CashierPanel> {
  Map<String, dynamic>? _dashboard;
  List<StaffOrder> _orders = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final results = await Future.wait([
        StaffApiService.instance.getDashboard(),
        StaffApiService.instance.getOrders(),
      ]);
      if (mounted) {
        setState(() {
          _dashboard = results[0] as Map<String, dynamic>;
          _orders = results[1] as List<StaffOrder>;
        });
      }
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _action(Future<void> Function() fn, String msg) async {
    try {
      await fn();
      await _load();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final salesToday = (_dashboard?['sales_today'] as num?)?.toDouble() ?? 0;

    return RefreshIndicator(
      onRefresh: _load,
      child: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                Card(
                  color: StaffTheme.ink,
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text('Paid Sales Today', style: TextStyle(color: Colors.white70, fontSize: 12)),
                            const SizedBox(height: 4),
                            Text(
                              '${StaffConfig.currency} ${salesToday.toStringAsFixed(0)}',
                              style: const TextStyle(color: StaffTheme.gold, fontSize: 22, fontWeight: FontWeight.w900),
                            ),
                          ],
                        ),
                        Text(
                          '${_dashboard?['orders_today'] ?? 0} orders',
                          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w700),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 14),
                Text('Orders Queue (${_orders.length})', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 10),
                ..._orders.map(
                  (o) => StaffOrderCard(
                    order: o,
                    actions: [
                      if (o.status == 'pending') ...[
                        ElevatedButton(
                          onPressed: () => _action(() => StaffApiService.instance.updateOrderStatus(o.id, 'accepted'), 'Order accepted'),
                          child: const Text('Accept'),
                        ),
                        OutlinedButton(
                          onPressed: () => _action(() => StaffApiService.instance.updateOrderStatus(o.id, 'cancelled'), 'Order cancelled'),
                          child: const Text('Cancel', style: TextStyle(color: StaffTheme.danger)),
                        ),
                      ],
                      if (o.status == 'ready')
                        ElevatedButton(
                          onPressed: () => _action(() => StaffApiService.instance.updateOrderStatus(o.id, 'delivered'), 'Completed'),
                          child: const Text('Complete'),
                        ),
                      if (o.paymentStatus != 'paid' && o.status != 'cancelled')
                        OutlinedButton(
                          onPressed: () => _action(() => StaffApiService.instance.collectPayment(o.id), 'Payment collected'),
                          child: const Text('Collect Cash'),
                        ),
                    ],
                  ),
                ),
              ],
            ),
    );
  }
}
