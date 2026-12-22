import 'package:flutter/material.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class KitchenPanel extends StatefulWidget {
  const KitchenPanel({super.key});

  @override
  State<KitchenPanel> createState() => _KitchenPanelState();
}

class _KitchenPanelState extends State<KitchenPanel> {
  List<StaffOrder> _orders = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final list = await StaffApiService.instance.getOrders();
      if (mounted) setState(() => _orders = list);
    } catch (e) {
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _moveStatus(StaffOrder order, String nextStatus) async {
    try {
      await StaffApiService.instance.updateOrderStatus(order.id, nextStatus);
      await _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('${order.orderId} moved to $nextStatus')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    }
  }

  Future<void> _openMenuAvailability() async {
    try {
      final menu = await StaffApiService.instance.getMenu();
      final products = List<Map<String, dynamic>>.from(menu['products'] as List);
      if (!mounted) return;
      await showModalBottomSheet<void>(
        context: context,
        isScrollControlled: true,
        builder: (ctx) => DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.7,
          builder: (_, controller) => StatefulBuilder(
            builder: (ctx, setSheetState) => Column(
              children: [
                const Padding(
                  padding: EdgeInsets.all(16),
                  child: Text('Menu Item Availability', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800)),
                ),
                Expanded(
                  child: ListView.builder(
                    controller: controller,
                    itemCount: products.length,
                    itemBuilder: (_, i) {
                      final p = products[i];
                      final avail = p['is_available'] == true;
                      return SwitchListTile(
                        title: Text(p['name'].toString()),
                        value: avail,
                        onChanged: (val) async {
                          await StaffApiService.instance.toggleProductAvailability((p['id'] as num).toInt(), val);
                          setSheetState(() => p['is_available'] = val);
                        },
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
    final isWide = MediaQuery.of(context).size.width >= 700;

    return RefreshIndicator(
      onRefresh: _load,
      child: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 12, 16, 8),
            child: Row(
              children: [
                Expanded(
                  child: Text(
                    'Kitchen Queue (${_orders.length})',
                    style: Theme.of(context).textTheme.titleLarge,
                  ),
                ),
                OutlinedButton.icon(
                  onPressed: _openMenuAvailability,
                  icon: const Icon(Icons.restaurant_menu, size: 18),
                  label: const Text('86 / Items'),
                ),
                const SizedBox(width: 8),
                IconButton(onPressed: _load, icon: const Icon(Icons.refresh)),
              ],
            ),
          ),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _error != null
                    ? Center(child: Text(_error!, style: const TextStyle(color: StaffTheme.danger)))
                    : _orders.isEmpty
                        ? ListView(
                            children: const [
                              SizedBox(height: 120),
                              Center(child: Text('No active kitchen orders right now.')),
                            ],
                          )
                        : isWide
                            ? GridView.builder(
                                padding: const EdgeInsets.all(16),
                                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                                  crossAxisCount: 2,
                                  crossAxisSpacing: 12,
                                  mainAxisSpacing: 12,
                                  mainAxisExtent: 310,
                                ),
                                itemCount: _orders.length,
                                itemBuilder: (_, i) => SingleChildScrollView(child: _buildCard(_orders[i])),
                              )
                            : ListView.builder(
                                padding: const EdgeInsets.all(16),
                                itemCount: _orders.length,
                                itemBuilder: (_, i) => _buildCard(_orders[i]),
                              ),
          ),
        ],
      ),
    );
  }

  Widget _buildCard(StaffOrder order) {
    final actions = <Widget>[];
    if (order.status == 'accepted') {
      actions.add(
        ElevatedButton.icon(
          onPressed: () => _moveStatus(order, 'preparing'),
          icon: const Icon(Icons.local_fire_department, size: 18),
          label: const Text('Start Preparing'),
        ),
      );
    } else if (order.status == 'preparing') {
      actions.add(
        ElevatedButton.icon(
          style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.deepGreen, foregroundColor: Colors.white),
          onPressed: () => _moveStatus(order, 'ready'),
          icon: const Icon(Icons.check_circle_outline, size: 18),
          label: const Text('Mark Ready'),
        ),
      );
    }
    return StaffOrderCard(order: order, actions: actions);
  }
}
