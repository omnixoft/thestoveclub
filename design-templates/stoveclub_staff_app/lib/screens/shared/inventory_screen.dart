import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class InventoryScreen extends StatefulWidget {
  const InventoryScreen({super.key});

  @override
  State<InventoryScreen> createState() => _InventoryScreenState();
}

class _InventoryScreenState extends State<InventoryScreen> {
  List<InventoryItemModel> _items = [];
  Map<String, dynamic>? _budget;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final auth = context.read<StaffAuthProvider>();
    try {
      final items = await StaffApiService.instance.getInventoryItems();
      Map<String, dynamic>? budget;
      if (auth.hasCap('manage_inventory')) {
        budget = await StaffApiService.instance.getInventoryBudget();
      }
      if (mounted) {
        setState(() {
          _items = items;
          _budget = budget;
        });
      }
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _recordMovementDialog(InventoryItemModel item, {required bool isManager}) async {
    final qtyCtrl = TextEditingController();
    final noteCtrl = TextEditingController();
    String type = isManager ? 'purchase' : 'wastage';

    await showDialog<void>(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setDialogState) => AlertDialog(
          title: Text('Update ${item.name}'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                initialValue: type,
                items: (isManager ? ['purchase', 'wastage', 'adjustment'] : ['wastage'])
                    .map((t) => DropdownMenuItem(value: t, child: Text(t.toUpperCase())))
                    .toList(),
                onChanged: (v) => setDialogState(() => type = v ?? type),
                decoration: const InputDecoration(labelText: 'Movement Type'),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: qtyCtrl,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: InputDecoration(labelText: 'Quantity (${item.unit})'),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: noteCtrl,
                decoration: const InputDecoration(labelText: 'Note (optional)'),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                final qty = double.tryParse(qtyCtrl.text.trim());
                if (qty == null || qty == 0) return;
                await StaffApiService.instance.recordStockMovement({
                  'inventory_item_id': item.id,
                  'type': type,
                  'quantity': qty,
                  if (noteCtrl.text.trim().isNotEmpty) 'note': noteCtrl.text.trim(),
                });
                if (ctx.mounted) Navigator.pop(ctx);
                await _load();
              },
              child: const Text('Save'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final isManager = context.watch<StaffAuthProvider>().hasCap('manage_inventory');

    return RefreshIndicator(
      onRefresh: _load,
      child: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                if (_budget != null)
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
                              const Text('Stock Value', style: TextStyle(color: Colors.white70, fontSize: 12)),
                              Text(
                                '${StaffConfig.currency} ${(_budget!['current_stock_value'] as num).toStringAsFixed(0)}',
                                style: const TextStyle(color: StaffTheme.gold, fontSize: 20, fontWeight: FontWeight.w900),
                              ),
                            ],
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.end,
                            children: [
                              const Text('Low Stock Items', style: TextStyle(color: Colors.white70, fontSize: 12)),
                              Text(
                                '${_budget!['low_stock_count']}',
                                style: const TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                const SizedBox(height: 14),
                Text('Inventory (${_items.length})', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 10),
                ..._items.map(
                  (item) => Card(
                    child: ListTile(
                      title: Text(item.name, style: const TextStyle(fontWeight: FontWeight.w800)),
                      subtitle: Text('${item.category.toUpperCase()} • Min: ${item.minimumQuantity} ${item.unit}'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            crossAxisAlignment: CrossAxisAlignment.end,
                            children: [
                              Text(
                                '${item.currentQuantity} ${item.unit}',
                                style: TextStyle(
                                  fontWeight: FontWeight.w900,
                                  color: item.isLowStock ? StaffTheme.danger : StaffTheme.deepGreen,
                                ),
                              ),
                              if (item.isLowStock) const StatusBadge(label: 'LOW', color: StaffTheme.danger),
                            ],
                          ),
                          IconButton(
                            icon: const Icon(Icons.edit_note),
                            onPressed: () => _recordMovementDialog(item, isManager: isManager),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ],
            ),
    );
  }
}
