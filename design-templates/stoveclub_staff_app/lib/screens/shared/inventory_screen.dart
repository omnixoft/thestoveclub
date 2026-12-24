import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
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
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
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
          _error = null;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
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
          title: Text(item.name, style: sans(20, weight: FontWeight.w700)),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                initialValue: type,
                items: (isManager ? ['purchase', 'wastage', 'adjustment'] : ['wastage'])
                    .map((t) => DropdownMenuItem(value: t, child: Text(sentence(t))))
                    .toList(),
                onChanged: (v) => setDialogState(() => type = v ?? type),
                decoration: const InputDecoration(labelText: 'What happened', fillColor: StaffTheme.cream),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: qtyCtrl,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: InputDecoration(labelText: 'Quantity (${item.unit})', fillColor: StaffTheme.cream),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: noteCtrl,
                decoration: const InputDecoration(labelText: 'Note (optional)', fillColor: StaffTheme.cream),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                final qty = double.tryParse(qtyCtrl.text.trim());
                if (qty == null || qty == 0) return;
                try {
                  await StaffApiService.instance.recordStockMovement({
                    'inventory_item_id': item.id,
                    'type': type,
                    'quantity': qty,
                    if (noteCtrl.text.trim().isNotEmpty) 'note': noteCtrl.text.trim(),
                  });
                } catch (e) {
                  if (ctx.mounted) Navigator.pop(ctx);
                  if (mounted) showError(context, e);
                  return;
                }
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

    return Scaffold(
      appBar: AppBar(title: const Text('Stock')),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? EmptyState(
                    icon: Icons.cloud_off_rounded,
                    title: 'Stock did not load',
                    body: _error!,
                    action: OutlinedButton(onPressed: _load, child: const Text('Try again')),
                  )
                : _items.isEmpty
                    ? const EmptyState(
                        icon: Icons.inventory_2_outlined,
                        title: 'No stock items yet',
                        body: 'Items added on the website will show up here.',
                      )
                    : ListView(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.fromLTRB(18, 8, 18, 24),
                        children: [
                          if (_budget != null) ...[_value(), const SizedBox(height: 12)],
                          PanelRows(children: [for (final item in _items) _item(item, isManager)]),
                        ],
                      ),
      ),
    );
  }

  Widget _value() {
    final quiet = sans(14, color: StaffTheme.mint);
    final low = (_budget!['low_stock_count'] as num?)?.toInt() ?? 0;
    return Panel(
      color: StaffTheme.pine,
      padding: const EdgeInsets.fromLTRB(22, 18, 22, 20),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.end,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Stock value', style: quiet),
                FittedBox(
                  fit: BoxFit.scaleDown,
                  child: Text(
                    money(_budget!['current_stock_value'] as num? ?? 0),
                    style: sans(32, weight: FontWeight.w800, color: Colors.white, spacing: -0.8, height: 1.2),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(width: 12),
          Column(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(
                '$low',
                style: sans(26, weight: FontWeight.w800, color: low > 0 ? StaffTheme.gold : Colors.white, height: 1.2),
              ),
              Text('running low', style: quiet),
            ],
          ),
        ],
      ),
    );
  }

  Widget _item(InventoryItemModel item, bool isManager) {
    return InfoRow(
      icon: item.isLowStock ? Icons.warning_amber_rounded : Icons.inventory_2_outlined,
      title: item.name,
      subtitle: '${sentence(item.category)}, keep at least ${quantity(item.minimumQuantity)} ${item.unit}',
      onTap: () => _recordMovementDialog(item, isManager: isManager),
      trailing: Column(
        crossAxisAlignment: CrossAxisAlignment.end,
        children: [
          Text(
            '${quantity(item.currentQuantity)} ${item.unit}',
            style: sans(15, weight: FontWeight.w700, color: item.isLowStock ? StaffTheme.danger : StaffTheme.deepGreen),
          ),
          Text(
            item.isLowStock ? 'Low' : 'Update',
            style: sans(13, color: item.isLowStock ? StaffTheme.danger : StaffTheme.textSecondary),
          ),
        ],
      ),
    );
  }
}
