import 'package:flutter/material.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';
import '../shared/new_order_screen.dart';

/// Tables and the dine-in orders that are still open.
class WaiterPanel extends StatefulWidget {
  const WaiterPanel({super.key});

  @override
  State<WaiterPanel> createState() => _WaiterPanelState();
}

class _WaiterPanelState extends State<WaiterPanel> {
  List<StaffTable> _tables = [];
  List<StaffOrder> _orders = [];
  bool _loading = true;
  bool _acting = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final tables = await StaffApiService.instance.getTables();
      final orders = await StaffApiService.instance.getOrders(
        type: 'dine_in',
        status: 'pending,accepted,preparing,ready',
      );
      if (!mounted) return;
      setState(() {
        _tables = tables;
        _orders = orders;
      });
    } catch (e) {
      if (mounted) showError(context, e);
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _run(Future<void> Function() action) async {
    if (_acting) return;
    setState(() => _acting = true);
    try {
      await action();
      await _load();
    } catch (e) {
      if (mounted) showError(context, e);
    } finally {
      if (mounted) setState(() => _acting = false);
    }
  }

  Future<void> _openTable(StaffTable table) async {
    final free = table.status == 'available';
    final choice = await showModalBottomSheet<String>(
      context: context,
      builder: (ctx) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(22, 0, 22, 18),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Text(table.tableName, style: sans(20, weight: FontWeight.w700)),
              Text('${table.seats} seats, ${sentence(table.status).toLowerCase()}',
                  style: sans(14, color: StaffTheme.textSecondary)),
              const SizedBox(height: 16),
              ElevatedButton(onPressed: () => Navigator.pop(ctx, 'order'), child: const Text('New order')),
              const SizedBox(height: 8),
              OutlinedButton(
                onPressed: () => Navigator.pop(ctx, free ? 'occupied' : 'available'),
                child: Text(free ? 'Mark as occupied' : 'Mark as free'),
              ),
            ],
          ),
        ),
      ),
    );
    if (choice == null || !mounted) return;
    if (choice != 'order') {
      await _run(() => StaffApiService.instance.updateTableStatus(table.id, choice));
      return;
    }
    final placed = await Navigator.push(
      context,
      MaterialPageRoute<bool>(builder: (_) => NewOrderScreen(table: table)),
    );
    if (placed == true && mounted) await _load();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Tables')),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _tables.isEmpty && _orders.isEmpty
                ? const EmptyState(
                    icon: Icons.table_restaurant_outlined,
                    title: 'No tables yet',
                    body: 'Tables added on the website will show up here.',
                  )
                : ListView(
                    physics: const AlwaysScrollableScrollPhysics(),
                    padding: const EdgeInsets.fromLTRB(18, 8, 18, 12),
                    children: [
                      GridView.builder(
                        shrinkWrap: true,
                        padding: EdgeInsets.zero,
                        physics: const NeverScrollableScrollPhysics(),
                        gridDelegate: SliverGridDelegateWithMaxCrossAxisExtent(
                          maxCrossAxisExtent: 220,
                          crossAxisSpacing: 10,
                          mainAxisSpacing: 10,
                          // Grows with the phone's text size.
                          mainAxisExtent: 38 + MediaQuery.textScalerOf(context).scale(74),
                        ),
                        itemCount: _tables.length,
                        itemBuilder: (_, i) => _tableCard(_tables[i]),
                      ),
                      const SizedBox(height: 22),
                      Padding(
                        padding: const EdgeInsets.only(left: 4, bottom: 10),
                        child: Text('Open table orders', style: Theme.of(context).textTheme.titleLarge),
                      ),
                      if (_orders.isEmpty)
                        Panel(
                          child: Text(
                            'No open orders. Tap a table to start one.',
                            style: sans(15, color: StaffTheme.textSecondary),
                          ),
                        ),
                      for (final o in _orders)
                        StaffOrderCard(
                          order: o,
                          actions: [
                            if (o.status == 'ready')
                              ElevatedButton(
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: StaffTheme.pine,
                                  foregroundColor: Colors.white,
                                ),
                                onPressed: _acting
                                    ? null
                                    : () => _run(() => StaffApiService.instance.updateOrderStatus(o.id, 'served')),
                                child: const Text('Mark served'),
                              ),
                          ],
                        ),
                    ],
                  ),
      ),
    );
  }

  Widget _tableCard(StaffTable t) {
    final free = t.status == 'available';
    return Material(
      color: free ? StaffTheme.surface : StaffTheme.pine,
      borderRadius: StaffTheme.radius,
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => _openTable(t),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                t.tableName,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: sans(19, weight: FontWeight.w700, color: free ? StaffTheme.ink : Colors.white),
              ),
              Text('${t.seats} seats', style: sans(13, color: free ? StaffTheme.textSecondary : StaffTheme.mint)),
              const Spacer(),
              Text(
                free ? 'Free' : sentence(t.status),
                style: sans(14, weight: FontWeight.w700, color: free ? StaffTheme.switchOn : StaffTheme.gold),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
