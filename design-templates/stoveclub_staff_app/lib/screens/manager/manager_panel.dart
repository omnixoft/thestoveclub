import 'package:flutter/material.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class ManagerPanel extends StatefulWidget {
  const ManagerPanel({super.key});

  @override
  State<ManagerPanel> createState() => _ManagerPanelState();
}

class _ManagerPanelState extends State<ManagerPanel> {
  Map<String, dynamic>? _dashboard;
  List<StaffOrder> _orders = [];
  bool _loading = true;
  bool _branchClosed = false;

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

  Future<void> _assignRiderDialog(StaffOrder order) async {
    try {
      final riders = await StaffApiService.instance.getRiders(availableOnly: true);
      if (!mounted) return;
      await showDialog<void>(
        context: context,
        builder: (ctx) => AlertDialog(
          title: Text('Assign Rider (${order.orderId})'),
          content: riders.isEmpty
              ? const Text('No checked-in free riders available right now.')
              : SizedBox(
                  width: 340,
                  child: ListView.builder(
                    shrinkWrap: true,
                    itemCount: riders.length,
                    itemBuilder: (_, i) {
                      final r = riders[i];
                      return ListTile(
                        leading: const Icon(Icons.delivery_dining, color: StaffTheme.deepGreen),
                        title: Text(r.name),
                        subtitle: Text(r.phone ?? 'Checked in • Free'),
                        onTap: () async {
                          Navigator.pop(ctx);
                          await StaffApiService.instance.assignRider(order.id, r.id);
                          await _load();
                        },
                      );
                    },
                  ),
                ),
          actions: [TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Close'))],
        ),
      );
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
    final sales = (_dashboard?['sales_today'] as num?)?.toDouble() ?? 0;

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
                    child: Column(
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Text('Today Sales', style: TextStyle(color: Colors.white70, fontSize: 12)),
                                Text(
                                  '${StaffConfig.currency} ${sales.toStringAsFixed(0)}',
                                  style: const TextStyle(color: StaffTheme.gold, fontSize: 22, fontWeight: FontWeight.w900),
                                ),
                              ],
                            ),
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.end,
                              children: [
                                const Text('Orders Today', style: TextStyle(color: Colors.white70, fontSize: 12)),
                                Text(
                                  '${_dashboard?['orders_today'] ?? 0}',
                                  style: const TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800),
                                ),
                              ],
                            ),
                          ],
                        ),
                        const Divider(color: Colors.white24, height: 22),
                        SwitchListTile(
                          contentPadding: EdgeInsets.zero,
                          title: const Text('Branch Temporarily Closed', style: TextStyle(color: Colors.white, fontSize: 14)),
                          value: _branchClosed,
                          onChanged: (val) async {
                            await StaffApiService.instance.toggleBranchAvailability(val);
                            setState(() => _branchClosed = val);
                          },
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 14),
                Text('All Branch Orders (${_orders.length})', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 10),
                ..._orders.map(
                  (o) => StaffOrderCard(
                    order: o,
                    actions: [
                      if (o.status == 'pending')
                        ElevatedButton(
                          onPressed: () async {
                            await StaffApiService.instance.updateOrderStatus(o.id, 'accepted');
                            await _load();
                          },
                          child: const Text('Accept'),
                        ),
                      if (o.status == 'ready' && o.orderType == 'delivery')
                        ElevatedButton.icon(
                          onPressed: () => _assignRiderDialog(o),
                          icon: const Icon(Icons.delivery_dining, size: 18),
                          label: const Text('Assign Rider'),
                        ),
                      if (o.paymentStatus != 'paid' && o.status != 'cancelled')
                        OutlinedButton(
                          onPressed: () async {
                            await StaffApiService.instance.collectPayment(o.id);
                            await _load();
                          },
                          child: const Text('Mark Paid'),
                        ),
                    ],
                  ),
                ),
              ],
            ),
    );
  }
}
