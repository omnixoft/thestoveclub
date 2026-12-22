import 'package:flutter/material.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class WaiterPanel extends StatefulWidget {
  const WaiterPanel({super.key});

  @override
  State<WaiterPanel> createState() => _WaiterPanelState();
}

class _WaiterPanelState extends State<WaiterPanel> {
  List<StaffTable> _tables = [];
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
        StaffApiService.instance.getTables(),
        StaffApiService.instance.getOrders(),
      ]);
      if (mounted) {
        setState(() {
          _tables = results[0] as List<StaffTable>;
          _orders = results[1] as List<StaffOrder>;
        });
      }
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _updateTable(StaffTable table, String status) async {
    try {
      await StaffApiService.instance.updateTableStatus(table.id, status);
      await _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(StaffApiService.instance.extractError(e))));
      }
    }
  }

  Future<void> _openCreateOrder(StaffTable table) async {
    try {
      final menu = await StaffApiService.instance.getMenu();
      final products = List<Map<String, dynamic>>.from(menu['products'] as List);
      final selectedQty = <int, int>{};
      if (!mounted) return;

      await showModalBottomSheet<void>(
        context: context,
        isScrollControlled: true,
        builder: (ctx) => DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.8,
          builder: (_, scrollCtrl) => StatefulBuilder(
            builder: (ctx, setSheetState) {
              return Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.all(16),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text('New Dine-In Order (${table.tableName})', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16)),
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
                                    orderType: 'dine_in',
                                    tableId: table.id,
                                    items: items,
                                  );
                                  if (ctx.mounted) Navigator.pop(ctx);
                                  await _load();
                                },
                          child: const Text('Place Order'),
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
              );
            },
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
    return RefreshIndicator(
      onRefresh: _load,
      child: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                Text('Tables (${_tables.length})', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 10),
                GridView.builder(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: 2,
                    crossAxisSpacing: 10,
                    mainAxisSpacing: 10,
                    mainAxisExtent: 120,
                  ),
                  itemCount: _tables.length,
                  itemBuilder: (_, i) {
                    final t = _tables[i];
                    final isFree = t.status == 'available';
                    return Card(
                      child: InkWell(
                        borderRadius: BorderRadius.circular(14),
                        onTap: () => _openCreateOrder(t),
                        onLongPress: () => _updateTable(t, isFree ? 'occupied' : 'available'),
                        child: Padding(
                          padding: const EdgeInsets.all(12),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Text(t.tableName, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 16)),
                                  StatusBadge(
                                    label: t.status,
                                    color: isFree ? StaffTheme.deepGreen : StaffTheme.warning,
                                  ),
                                ],
                              ),
                              Text('${t.seats} seats • Tap to order', style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary)),
                            ],
                          ),
                        ),
                      ),
                    );
                  },
                ),
                const SizedBox(height: 18),
                Text('Active Dine-In Orders (${_orders.length})', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 10),
                ..._orders.map(
                  (o) => StaffOrderCard(
                    order: o,
                    actions: [
                      if (o.status == 'ready')
                        ElevatedButton(
                          style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.deepGreen, foregroundColor: Colors.white),
                          onPressed: () async {
                            await StaffApiService.instance.updateOrderStatus(o.id, 'served');
                            await _load();
                          },
                          child: const Text('Mark Served'),
                        ),
                    ],
                  ),
                ),
              ],
            ),
    );
  }
}
