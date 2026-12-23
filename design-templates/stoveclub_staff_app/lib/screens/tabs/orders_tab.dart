import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class OrdersTab extends StatefulWidget {
  final String? initialFilter;

  const OrdersTab({super.key, this.initialFilter});

  @override
  State<OrdersTab> createState() => _OrdersTabState();
}

class _OrdersTabState extends State<OrdersTab> {
  List<StaffOrder> _allOrders = [];
  bool _loading = true;
  String _search = '';
  String _filter = 'all';

  @override
  void initState() {
    super.initState();
    _filter = widget.initialFilter ?? 'all';
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final list = await StaffApiService.instance.getOrders(
        status: 'pending,accepted,preparing,ready,dispatched,delivered,served,cancelled',
      );
      if (mounted) setState(() => _allOrders = list);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  List<StaffOrder> get _filtered {
    return _allOrders.where((o) {
      final matchesFilter = switch (_filter) {
        'pending' => o.status == 'pending',
        'kitchen' => o.status == 'accepted' || o.status == 'preparing' || o.status == 'ready',
        'dispatched' => o.status == 'dispatched',
        'delivered' => o.status == 'delivered' || o.status == 'served',
        'cancelled' => o.status == 'cancelled',
        _ => true,
      };
      if (!matchesFilter) return false;
      if (_search.trim().isEmpty) return true;
      final q = _search.trim().toLowerCase();
      return o.orderId.toLowerCase().contains(q) ||
          (o.customerName ?? '').toLowerCase().contains(q) ||
          (o.customerPhone ?? '').toLowerCase().contains(q);
    }).toList();
  }

  int _countFor(String key) {
    return _allOrders.where((o) {
      return switch (key) {
        'pending' => o.status == 'pending',
        'kitchen' => o.status == 'accepted' || o.status == 'preparing' || o.status == 'ready',
        'dispatched' => o.status == 'dispatched',
        'delivered' => o.status == 'delivered' || o.status == 'served',
        'cancelled' => o.status == 'cancelled',
        _ => true,
      };
    }).length;
  }

  Future<void> _runAction(Future<void> Function() fn, String successMsg) async {
    try {
      await fn();
      await _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(successMsg)));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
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
                  width: 320,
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
                          await _runAction(
                            () => StaffApiService.instance.assignRider(order.id, r.id),
                            'Assigned to ${r.name}',
                          );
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

  Future<void> _openNewWalkInOrder() async {
    try {
      final menu = await StaffApiService.instance.getMenu();
      final products = List<Map<String, dynamic>>.from(menu['products'] as List);
      final nameCtrl = TextEditingController();
      final phoneCtrl = TextEditingController();
      String orderType = 'takeaway';
      final selectedQty = <int, int>{};
      if (!mounted) return;

      await showModalBottomSheet<void>(
        context: context,
        isScrollControlled: true,
        builder: (ctx) => DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.85,
          builder: (_, scrollCtrl) => StatefulBuilder(
            builder: (ctx, setSheetState) => Column(
              children: [
                Padding(
                  padding: const EdgeInsets.fromLTRB(16, 14, 16, 8),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('New Walk-in / Phone Order', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 16)),
                      ElevatedButton(
                        onPressed: selectedQty.isEmpty
                            ? null
                            : () async {
                                final items = selectedQty.entries.map((entry) {
                                  final prod = products.firstWhere((p) => (p['id'] as num).toInt() == entry.key);
                                  return {
                                    'product_id': entry.key,
                                    'name': prod['name'],
                                    'price': prod['price'],
                                    'qty': entry.value,
                                    'variant': null,
                                    'option': null,
                                    'addons': '[]',
                                  };
                                }).toList();
                                await StaffApiService.instance.createOrder(
                                  orderType: orderType,
                                  customerName: nameCtrl.text.trim().isEmpty ? null : nameCtrl.text.trim(),
                                  customerPhone: phoneCtrl.text.trim().isEmpty ? null : phoneCtrl.text.trim(),
                                  items: items,
                                );
                                if (ctx.mounted) Navigator.pop(ctx);
                                await _load();
                              },
                        child: const Text('Create Order'),
                      ),
                    ],
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 16),
                  child: Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: nameCtrl,
                          decoration: const InputDecoration(labelText: 'Customer Name (optional)', isDense: true),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: TextField(
                          controller: phoneCtrl,
                          keyboardType: TextInputType.phone,
                          decoration: const InputDecoration(labelText: 'Phone (optional)', isDense: true),
                        ),
                      ),
                    ],
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: Row(
                    children: [
                      ChoiceChip(
                        label: const Text('Takeaway'),
                        selected: orderType == 'takeaway',
                        onSelected: (_) => setSheetState(() => orderType = 'takeaway'),
                      ),
                      const SizedBox(width: 8),
                      ChoiceChip(
                        label: const Text('Pickup'),
                        selected: orderType == 'pickup',
                        onSelected: (_) => setSheetState(() => orderType = 'pickup'),
                      ),
                    ],
                  ),
                ),
                Expanded(
                  child: ListView.builder(
                    controller: scrollCtrl,
                    itemCount: products.length,
                    itemBuilder: (_, i) {
                      final p = products[i];
                      final id = (p['id'] as num).toInt();
                      final qty = selectedQty[id] ?? 0;
                      return ListTile(
                        title: Text(p['name'].toString()),
                        subtitle: Text('${StaffConfig.currency} ${p['price']}'),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(
                              icon: const Icon(Icons.remove_circle_outline),
                              onPressed: qty > 0
                                  ? () => setSheetState(() {
                                        if (qty == 1) {
                                          selectedQty.remove(id);
                                        } else {
                                          selectedQty[id] = qty - 1;
                                        }
                                      })
                                  : null,
                            ),
                            Text('$qty', style: const TextStyle(fontWeight: FontWeight.w800)),
                            IconButton(
                              icon: const Icon(Icons.add_circle_outline),
                              onPressed: () => setSheetState(() => selectedQty[id] = qty + 1),
                            ),
                          ],
                        ),
                      );
                    },
                  ),
                ),
              ],
            ),
          ),
        ),
      );
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(StaffApiService.instance.extractError(e))));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final orders = _filtered;
    final chips = [
      ('all', 'All (${_countFor('all')})'),
      ('pending', 'Pending (${_countFor('pending')})'),
      ('kitchen', 'In Kitchen (${_countFor('kitchen')})'),
      ('dispatched', 'On the Way'),
      ('delivered', 'Delivered'),
      ('cancelled', 'Cancelled'),
    ];

    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(16, 12, 16, 8),
          child: Row(
            children: [
              Expanded(
                child: TextField(
                  onChanged: (v) => setState(() => _search = v),
                  decoration: InputDecoration(
                    hintText: 'Search Order #, Name, Phone...',
                    prefixIcon: const Icon(Icons.search, size: 20),
                    isDense: true,
                    contentPadding: const EdgeInsets.symmetric(vertical: 10, horizontal: 12),
                    border: OutlineInputBorder(borderRadius: StaffTheme.radius),
                  ),
                ),
              ),
              const SizedBox(width: 8),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                decoration: BoxDecoration(
                  color: StaffTheme.sage,
                  borderRadius: StaffTheme.radius,
                  border: Border.all(color: StaffTheme.border),
                ),
                child: const Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Today', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
                    SizedBox(width: 6),
                    Icon(Icons.calendar_today_outlined, size: 16, color: StaffTheme.ink),
                  ],
                ),
              ),
            ],
          ),
        ),
        SizedBox(
          height: 44,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 16),
            itemCount: chips.length,
            separatorBuilder: (_, _) => const SizedBox(width: 8),
            itemBuilder: (_, i) {
              final (key, label) = chips[i];
              final selected = _filter == key;
              return ChoiceChip(
                label: Text(label),
                selected: selected,
                selectedColor: StaffTheme.ink,
                backgroundColor: StaffTheme.surface,
                labelStyle: TextStyle(
                  color: selected ? Colors.white : StaffTheme.ink,
                  fontWeight: FontWeight.w700,
                  fontSize: 12,
                ),
                checkmarkColor: StaffTheme.gold,
                shape: RoundedRectangleBorder(borderRadius: StaffTheme.radius),
                onSelected: (_) => setState(() => _filter = key),
              );
            },
          ),
        ),
        Padding(
          padding: const EdgeInsets.fromLTRB(16, 10, 16, 6),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text('Showing ${orders.length} orders', style: const TextStyle(color: StaffTheme.textSecondary, fontSize: 13)),
              if (auth.hasCap('create_order'))
                TextButton.icon(
                  onPressed: _openNewWalkInOrder,
                  icon: const Icon(Icons.add_circle_outline, size: 18, color: StaffTheme.deepGreen),
                  label: const Text('+ New Walk-in / Phone Order', style: TextStyle(color: StaffTheme.deepGreen, fontWeight: FontWeight.w700, fontSize: 13)),
                ),
            ],
          ),
        ),
        Expanded(
          child: RefreshIndicator(
            onRefresh: _load,
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : orders.isEmpty
                    ? ListView(
                        children: [
                          const SizedBox(height: 90),
                          const Icon(Icons.inbox_outlined, size: 54, color: Colors.black26),
                          const SizedBox(height: 12),
                          const Center(child: Text('No live orders found', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700))),
                          const SizedBox(height: 6),
                          const Center(child: Text('Incoming portal orders will appear here dynamically', style: TextStyle(color: StaffTheme.textSecondary, fontSize: 13))),
                          const SizedBox(height: 18),
                          Center(
                            child: ElevatedButton.icon(
                              style: ElevatedButton.styleFrom(
                                backgroundColor: StaffTheme.ink,
                                foregroundColor: Colors.white,
                                shape: RoundedRectangleBorder(borderRadius: StaffTheme.radius),
                              ),
                              onPressed: _load,
                              icon: const Icon(Icons.refresh, size: 18),
                              label: const Text('Refresh Orders'),
                            ),
                          ),
                        ],
                      )
                    : ListView.builder(
                        padding: const EdgeInsets.all(16),
                        itemCount: orders.length,
                        itemBuilder: (_, i) => _buildOrderCard(orders[i], auth),
                      ),
          ),
        ),
      ],
    );
  }

  Widget _buildOrderCard(StaffOrder o, StaffAuthProvider auth) {
    final actions = <Widget>[];
    if (o.status == 'pending' && (auth.hasCap('accept_orders') || auth.isManager)) {
      actions.add(ElevatedButton(onPressed: () => _runAction(() => StaffApiService.instance.updateOrderStatus(o.id, 'accepted'), 'Accepted'), child: const Text('Accept')));
      actions.add(OutlinedButton(onPressed: () => _runAction(() => StaffApiService.instance.updateOrderStatus(o.id, 'cancelled'), 'Cancelled'), child: const Text('Cancel', style: TextStyle(color: StaffTheme.danger))));
    }
    if (o.status == 'accepted' && (auth.hasCap('kitchen_queue') || auth.isManager)) {
      actions.add(ElevatedButton(onPressed: () => _runAction(() => StaffApiService.instance.updateOrderStatus(o.id, 'preparing'), 'Preparing'), child: const Text('Start Preparing')));
    }
    if (o.status == 'preparing' && (auth.hasCap('kitchen_queue') || auth.isManager)) {
      actions.add(ElevatedButton(
        style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.deepGreen, foregroundColor: Colors.white),
        onPressed: () => _runAction(() => StaffApiService.instance.updateOrderStatus(o.id, 'ready'), 'Marked Ready'),
        child: const Text('Mark Ready'),
      ));
    }
    if (o.status == 'ready' && o.orderType == 'delivery' && auth.hasCap('assign_rider')) {
      actions.add(ElevatedButton.icon(onPressed: () => _assignRiderDialog(o), icon: const Icon(Icons.delivery_dining, size: 18), label: const Text('Assign Rider')));
    }
    if (o.status == 'ready' && o.orderType == 'dine_in' && (auth.hasCap('mark_served') || auth.isManager)) {
      actions.add(ElevatedButton(onPressed: () => _runAction(() => StaffApiService.instance.updateOrderStatus(o.id, 'served'), 'Served'), child: const Text('Mark Served')));
    }
    if (o.status == 'dispatched' && (auth.hasCap('mark_delivered') || auth.isManager)) {
      actions.add(ElevatedButton(
        style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.deepGreen, foregroundColor: Colors.white),
        onPressed: () => _runAction(() => StaffApiService.instance.updateOrderStatus(o.id, 'delivered'), 'Delivered'),
        child: const Text('Mark Delivered'),
      ));
    }
    if (o.paymentStatus != 'paid' && o.status != 'cancelled' && auth.hasCap('collect_payment')) {
      actions.add(OutlinedButton(onPressed: () => _runAction(() => StaffApiService.instance.collectPayment(o.id), 'Payment collected'), child: const Text('Collect Cash')));
    }
    return StaffOrderCard(order: o, actions: actions);
  }
}
