import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';
import 'recipes_screen.dart';

const _movementNames = {
  'purchase': 'Bought more',
  'wastage': 'Spoiled or wasted',
  'adjustment': 'Correct the count',
};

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

  Future<void> _addItem() async {
    final added = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      builder: (_) => const _NewItemSheet(),
    );
    if (added == true && mounted) await _load();
  }

  Future<void> _recordMovementDialog(InventoryItemModel item, {required bool isManager}) async {
    final qtyCtrl = TextEditingController();
    final noteCtrl = TextEditingController();
    final costCtrl = TextEditingController();
    String type = isManager ? 'purchase' : 'wastage';

    await showDialog<void>(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setDialogState) => AlertDialog(
          title: Text(item.name, style: sans(20, weight: FontWeight.w700)),
          scrollable: true,
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                initialValue: type,
                items: (isManager ? ['purchase', 'wastage', 'adjustment'] : ['wastage'])
                    .map((t) => DropdownMenuItem(value: t, child: Text(_movementNames[t]!)))
                    .toList(),
                onChanged: (v) => setDialogState(() => type = v ?? type),
                decoration: const InputDecoration(labelText: 'What happened', fillColor: StaffTheme.cream),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: qtyCtrl,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: InputDecoration(
                  labelText: 'Quantity (${item.unit})',
                  helperText: type == 'adjustment' ? 'Use -2 to take away 2' : null,
                  fillColor: StaffTheme.cream,
                ),
              ),
              if (type == 'purchase') ...[
                const SizedBox(height: 10),
                TextField(
                  controller: costCtrl,
                  keyboardType: const TextInputType.numberWithOptions(decimal: true),
                  decoration: InputDecoration(
                    labelText: 'Price for 1 ${item.unit} (optional)',
                    fillColor: StaffTheme.cream,
                  ),
                ),
              ],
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
                final cost = type == 'purchase' ? double.tryParse(costCtrl.text.trim()) : null;
                try {
                  await StaffApiService.instance.recordStockMovement({
                    'inventory_item_id': item.id,
                    'type': type,
                    'quantity': qty,
                    if (cost != null) 'unit_cost': cost,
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
      appBar: AppBar(
        title: const Text('Stock'),
        actions: [
          if (isManager && _items.isNotEmpty)
            TextButton(
              onPressed: () => Navigator.push(
                context,
                MaterialPageRoute<void>(builder: (_) => RecipesScreen(items: _items)),
              ),
              child: const Text('Recipes'),
            ),
          if (isManager) IconButton(tooltip: 'Add item', icon: const Icon(Icons.add_rounded), onPressed: _addItem),
        ],
      ),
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
                    ? EmptyState(
                        icon: Icons.inventory_2_outlined,
                        title: 'No stock items yet',
                        body: isManager
                            ? 'Add what you buy, such as chicken, oil or boxes.'
                            : 'Your manager can add items here.',
                        action: isManager
                            ? ElevatedButton(onPressed: _addItem, child: const Text('Add first item'))
                            : null,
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

/// Form for a new stock item. Pops with true once it is saved.
class _NewItemSheet extends StatefulWidget {
  const _NewItemSheet();

  @override
  State<_NewItemSheet> createState() => _NewItemSheetState();
}

class _NewItemSheetState extends State<_NewItemSheet> {
  final _form = GlobalKey<FormState>();
  final _name = TextEditingController();
  final _have = TextEditingController();
  final _minimum = TextEditingController();
  final _cost = TextEditingController();
  String _category = 'meat';
  String _unit = 'kg';
  bool _saving = false;

  @override
  void dispose() {
    for (final c in [_name, _have, _minimum, _cost]) {
      c.dispose();
    }
    super.dispose();
  }

  Future<void> _save() async {
    if (!_form.currentState!.validate()) return;
    setState(() => _saving = true);
    try {
      await StaffApiService.instance.createInventoryItem({
        'name': _name.text.trim(),
        'category': _category,
        'unit': _unit,
        'current_quantity': double.parse(_have.text.trim()),
        'minimum_quantity': double.parse(_minimum.text.trim()),
        'average_cost_per_unit': double.tryParse(_cost.text.trim()) ?? 0,
      });
      if (mounted) Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;
      setState(() => _saving = false);
      showError(context, e);
    }
  }

  Widget _number(TextEditingController controller, String label, {bool needed = true}) => TextFormField(
        controller: controller,
        keyboardType: const TextInputType.numberWithOptions(decimal: true),
        decoration: InputDecoration(labelText: label, fillColor: StaffTheme.cream),
        validator: (v) {
          if (!needed && v!.trim().isEmpty) return null;
          final n = double.tryParse(v!.trim());
          return n == null || n < 0 ? 'Enter a number' : null;
        },
      );

  Widget _choice(String label, String value, List<String> options, ValueChanged<String?> onChanged) =>
      DropdownButtonFormField<String>(
        initialValue: value,
        isExpanded: true,
        items: [for (final o in options) DropdownMenuItem(value: o, child: Text(sentence(o)))],
        onChanged: onChanged,
        decoration: InputDecoration(labelText: label, fillColor: StaffTheme.cream),
      );

  @override
  Widget build(BuildContext context) {
    const gap = SizedBox(height: 12);
    return SingleChildScrollView(
      padding: EdgeInsets.fromLTRB(22, 0, 22, 18 + MediaQuery.viewInsetsOf(context).bottom),
      child: Form(
        key: _form,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('New stock item', style: sans(20, weight: FontWeight.w700)),
            gap,
            TextFormField(
              controller: _name,
              maxLength: 120,
              textCapitalization: TextCapitalization.words,
              decoration: const InputDecoration(labelText: 'Name, e.g. Chicken', counterText: '', fillColor: StaffTheme.cream),
              validator: (v) => v!.trim().isEmpty ? 'Enter a name' : null,
            ),
            gap,
            _choice('Kind', _category, const ['meat', 'dairy', 'dry', 'packaging', 'beverage', 'other'], (v) => _category = v!),
            gap,
            _choice('Counted in', _unit, const ['kg', 'g', 'litre', 'ml', 'piece'], (v) => setState(() => _unit = v!)),
            gap,
            _number(_have, 'How much you have now ($_unit)'),
            gap,
            _number(_minimum, 'Warn me when it falls to ($_unit)'),
            gap,
            _number(_cost, 'Price for 1 $_unit (optional)', needed: false),
            const SizedBox(height: 18),
            ElevatedButton(onPressed: _saving ? null : _save, child: Text(_saving ? 'Saving' : 'Save item')),
          ],
        ),
      ),
    );
  }
}
