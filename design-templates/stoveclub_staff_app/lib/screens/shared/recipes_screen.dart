import 'package:flutter/material.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

/// What each dish uses up. Stock goes down by these amounts when an order is marked ready.
class RecipesScreen extends StatefulWidget {
  final List<InventoryItemModel> items;

  const RecipesScreen({super.key, required this.items});

  @override
  State<RecipesScreen> createState() => _RecipesScreenState();
}

class _RecipesScreenState extends State<RecipesScreen> {
  List<Map<String, dynamic>> _recipes = [];
  List<Map<String, dynamic>> _dishes = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final recipes = await StaffApiService.instance.getRecipes();
      final menu = await StaffApiService.instance.getMenu();
      if (!mounted) return;
      setState(() {
        _recipes = recipes;
        _dishes = List<Map<String, dynamic>>.from(menu['products'] as List)
          ..sort((a, b) => a['name'].toString().compareTo(b['name'].toString()));
        _error = null;
      });
    } catch (e) {
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _add() async {
    final added = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      builder: (_) => _RecipeSheet(dishes: _dishes, items: widget.items),
    );
    if (added == true && mounted) await _load();
  }

  Future<void> _remove(Map<String, dynamic> r) async {
    final yes = await confirmAction(
      context,
      title: 'Remove this ingredient?',
      body: '${r['product_name']} will no longer use ${r['ingredient_name']}.',
      action: 'Remove',
    );
    if (!yes || !mounted) return;
    try {
      await StaffApiService.instance.deleteRecipe((r['id'] as num).toInt());
      await _load();
    } catch (e) {
      if (mounted) showError(context, e);
    }
  }

  @override
  Widget build(BuildContext context) {
    final byDish = <String, List<Map<String, dynamic>>>{};
    for (final r in _recipes) {
      byDish.putIfAbsent(r['product_name'].toString(), () => []).add(r);
    }
    return Scaffold(
      appBar: AppBar(
        title: const Text('Recipes'),
        actions: [
          if (_dishes.isNotEmpty) IconButton(tooltip: 'Add ingredient', icon: const Icon(Icons.add_rounded), onPressed: _add),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? EmptyState(
                  icon: Icons.cloud_off_rounded,
                  title: 'Recipes did not load',
                  body: _error!,
                  action: OutlinedButton(onPressed: _load, child: const Text('Try again')),
                )
              : byDish.isEmpty
                  ? EmptyState(
                      icon: Icons.menu_book_outlined,
                      title: 'No recipes yet',
                      body: 'Say what one dish uses, e.g. Chicken Mandi uses 0.5 kg chicken. '
                          'Stock then goes down by itself when the order is ready.',
                      action: ElevatedButton(onPressed: _add, child: const Text('Add first recipe')),
                    )
                  : ListView(
                      padding: const EdgeInsets.fromLTRB(18, 8, 18, 24),
                      children: [
                        for (final MapEntry(key: dish, value: lines) in byDish.entries) ...[
                          Panel(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.stretch,
                              children: [
                                Text(dish, style: Theme.of(context).textTheme.titleLarge),
                                for (final r in lines)
                                  Row(
                                    children: [
                                      Expanded(
                                        child: Text(
                                          '${quantity((r['quantity'] as num).toDouble())} ${r['unit']} ${r['ingredient_name']}'
                                          '${r['variant_name'] == null ? '' : ' (${r['variant_name']} only)'}',
                                          style: sans(15),
                                        ),
                                      ),
                                      IconButton(
                                        tooltip: 'Remove ${r['ingredient_name']}',
                                        icon: const Icon(Icons.close_rounded, size: 20),
                                        onPressed: () => _remove(r),
                                      ),
                                    ],
                                  ),
                              ],
                            ),
                          ),
                          const SizedBox(height: 12),
                        ],
                      ],
                    ),
    );
  }
}

class _RecipeSheet extends StatefulWidget {
  final List<Map<String, dynamic>> dishes;
  final List<InventoryItemModel> items;

  const _RecipeSheet({required this.dishes, required this.items});

  @override
  State<_RecipeSheet> createState() => _RecipeSheetState();
}

class _RecipeSheetState extends State<_RecipeSheet> {
  final _quantity = TextEditingController();
  Map<String, dynamic>? _dish;
  InventoryItemModel? _item;
  String? _size;
  bool _saving = false;
  String? _problem;

  @override
  void dispose() {
    _quantity.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    final amount = double.tryParse(_quantity.text.trim());
    if (_dish == null || _item == null || amount == null || amount <= 0) {
      setState(() => _problem = 'Choose a dish, an ingredient and an amount.');
      return;
    }
    setState(() => _saving = true);
    try {
      await StaffApiService.instance.saveRecipe(
        productId: (_dish!['id'] as num).toInt(),
        size: _size,
        itemId: _item!.id,
        quantity: amount,
      );
      if (mounted) Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _saving = false;
        _problem = StaffApiService.instance.extractError(e);
      });
    }
  }

  Widget _pick<T>(String label, T? value, Map<T, String> options, ValueChanged<T?> onChanged) => Padding(
        padding: const EdgeInsets.only(top: 12),
        child: DropdownButtonFormField<T>(
          key: ValueKey('$label${label == 'Size' ? _dish!['id'] : ''}'),
          initialValue: value,
          isExpanded: true,
          items: [
            for (final MapEntry(key: v, value: name) in options.entries)
              DropdownMenuItem(value: v, child: Text(name, overflow: TextOverflow.ellipsis)),
          ],
          onChanged: onChanged,
          decoration: InputDecoration(labelText: label, fillColor: StaffTheme.cream),
        ),
      );

  @override
  Widget build(BuildContext context) {
    final sizes = [for (final v in _dish?['variants'] as List? ?? []) v['name'].toString()];
    return SingleChildScrollView(
      padding: EdgeInsets.fromLTRB(22, 0, 22, 18 + MediaQuery.viewInsetsOf(context).bottom),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        mainAxisSize: MainAxisSize.min,
        children: [
          Text('What does one dish use?', style: sans(20, weight: FontWeight.w700)),
          _pick('Dish', _dish, {for (final d in widget.dishes) d: d['name'].toString()}, (v) {
            setState(() {
              _dish = v;
              _size = null;
            });
          }),
          if (sizes.isNotEmpty)
            _pick<String>('Size', _size ?? '', {'': 'Every size', for (final s in sizes) s: s}, (v) => _size = v!.isEmpty ? null : v),
          _pick('Ingredient', _item, {for (final i in widget.items) i: i.name}, (v) => setState(() => _item = v)),
          const SizedBox(height: 12),
          TextField(
            controller: _quantity,
            keyboardType: const TextInputType.numberWithOptions(decimal: true),
            decoration: InputDecoration(
              labelText: 'Amount for one dish${_item == null ? '' : ' (${_item!.unit})'}',
              errorText: _problem,
              fillColor: StaffTheme.cream,
            ),
          ),
          const SizedBox(height: 18),
          ElevatedButton(onPressed: _saving ? null : _save, child: Text(_saving ? 'Saving' : 'Save')),
        ],
      ),
    );
  }
}
