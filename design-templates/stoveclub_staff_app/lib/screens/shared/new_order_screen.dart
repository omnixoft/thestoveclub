import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

/// One line of the order: a dish with its chosen size, option and add-ons.
class _Line {
  final Map<String, dynamic> product;
  final Map? size;
  final String? option;
  final List<Map> addons;
  int quantity = 1;

  _Line(this.product, {this.size, this.option, this.addons = const []});

  double get price =>
      ((size?['price'] ?? product['price']) as num).toDouble() +
      addons.fold(0.0, (sum, a) => sum + (a['price'] as num));

  String get key => [product['id'], size?['name'], option, ...addons.map((a) => a['id'])].join('|');

  String get details => [size?['name'], option, for (final a in addons) '+ ${a['name']}'].nonNulls.join(', ');
}

/// Walk-in, phone and table orders. Pops with true once the order is placed.
class NewOrderScreen extends StatefulWidget {
  /// Set when opened from a table: the order is then dine-in for that table.
  final StaffTable? table;

  const NewOrderScreen({super.key, this.table});

  @override
  State<NewOrderScreen> createState() => _NewOrderScreenState();
}

class _NewOrderScreenState extends State<NewOrderScreen> {
  final _name = TextEditingController();
  final _phone = TextEditingController();
  final _lines = <String, _Line>{};
  List<Map<String, dynamic>> _products = [];
  List<StaffTable> _tables = [];
  late String _type = widget.table == null ? 'takeaway' : 'dine_in';
  late int? _tableId = widget.table?.id;
  late final _branches = context.read<StaffAuthProvider>().user?.branches ?? const [];
  late int? _branchId = widget.table?.branchId ?? _branches.firstOrNull?.id;
  String _search = '';
  String? _error;
  bool _loading = true;
  bool _placing = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  @override
  void dispose() {
    _name.dispose();
    _phone.dispose();
    super.dispose();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    final needsTables = widget.table == null && context.read<StaffAuthProvider>().hasCap('manage_tables');
    try {
      final menu = await StaffApiService.instance.getMenu();
      final tables = needsTables ? await StaffApiService.instance.getTables() : <StaffTable>[];
      if (!mounted) return;
      setState(() {
        _products = List<Map<String, dynamic>>.from(menu['products'] as List? ?? [])
            .where((p) => p['is_available'] != false)
            .toList();
        _tables = tables;
      });
    } catch (e) {
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  int get _itemCount => _lines.values.fold(0, (sum, l) => sum + l.quantity);

  double get _total => _lines.values.fold(0, (sum, l) => sum + l.price * l.quantity);

  List<StaffTable> get _branchTables =>
      _branches.isEmpty ? _tables : _tables.where((t) => t.branchId == _branchId).toList();

  bool _hasChoices(Map<String, dynamic> p) => ['variants', 'options', 'addons'].any((k) => (p[k] as List? ?? []).isNotEmpty);

  void _setQuantity(_Line line, int quantity) => setState(() {
        if (quantity == 0) {
          _lines.remove(line.key);
        } else {
          _lines.putIfAbsent(line.key, () => line).quantity = quantity.clamp(1, 50);
        }
      });

  Future<void> _choose(Map<String, dynamic> product) async {
    final line = await showModalBottomSheet<_Line>(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      builder: (_) => _ChoiceSheet(product),
    );
    if (line != null && mounted) _setQuantity(line, (_lines[line.key]?.quantity ?? 0) + 1);
  }

  Future<void> _place() async {
    if (_type == 'dine_in' && _tableId == null) {
      showMessage(context, 'Choose a table first');
      return;
    }
    setState(() => _placing = true);
    try {
      await StaffApiService.instance.createOrder(
        orderType: _type,
        tableId: _type == 'dine_in' ? _tableId : null,
        branchId: _branches.isEmpty ? null : _branchId,
        customerName: _name.text.trim().isEmpty ? null : _name.text.trim(),
        customerPhone: _phone.text.trim().isEmpty ? null : _phone.text.trim(),
        items: [
          for (final l in _lines.values)
            {
              'product_id': l.product['id'],
              'qty': l.quantity,
              'variant': l.size,
              'option': l.option,
              'addons': l.addons,
            },
        ],
      );
      if (!mounted) return;
      showMessage(context, 'Order placed');
      Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;
      showError(context, e);
      setState(() => _placing = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final table = widget.table;
    final q = _search.trim().toLowerCase();
    final shown = _products.where((p) => p['name'].toString().toLowerCase().contains(q)).toList();

    return Scaffold(
      appBar: AppBar(
        leading: const CloseButton(),
        title: Text(table == null ? 'New order' : 'New order, ${table.tableName}'),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? EmptyState(
                  icon: Icons.cloud_off_rounded,
                  title: 'Menu did not load',
                  body: _error!,
                  action: ElevatedButton(onPressed: _load, child: const Text('Try again')),
                )
              : Column(
                  children: [
                    if (table == null && _branches.length > 1)
                      FilterPills<int?>(
                        items: [for (final b in _branches) (b.id, b.name, null)],
                        selected: _branchId,
                        onSelected: (v) => setState(() {
                          _branchId = v;
                          _tableId = null;
                        }),
                      ),
                    if (table == null)
                      SegmentBar<String>(
                        items: [
                          ('takeaway', 'Takeaway'),
                          if (_branchTables.isNotEmpty) ('dine_in', 'Dine in'),
                          ('pickup', 'Pickup'),
                        ],
                        selected: _type,
                        onSelected: (v) => setState(() => _type = v),
                      ),
                    if (table == null && _type == 'dine_in')
                      FilterPills<int?>(
                        items: [for (final t in _branchTables) (t.id, t.tableName, null)],
                        selected: _tableId,
                        onSelected: (v) => setState(() => _tableId = v),
                      )
                    else
                      const SizedBox(height: 12),
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 18),
                      child: Row(
                        children: [
                          Expanded(
                            child: TextField(
                              controller: _name,
                              textCapitalization: TextCapitalization.words,
                              decoration: const InputDecoration(hintText: 'Name (optional)'),
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: TextField(
                              controller: _phone,
                              keyboardType: TextInputType.phone,
                              decoration: const InputDecoration(hintText: 'Phone (optional)'),
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 10),
                    SearchBox(hint: 'Search dishes', onChanged: (v) => setState(() => _search = v)),
                    const SizedBox(height: 10),
                    Expanded(
                      child: shown.isEmpty
                          ? const EmptyState(
                              icon: Icons.search_off_rounded,
                              title: 'No dishes found',
                              body: 'Try a different name.',
                            )
                          : ListView.separated(
                              padding: const EdgeInsets.fromLTRB(18, 0, 18, 18),
                              itemCount: shown.length,
                              separatorBuilder: (_, _) => const SizedBox(height: 8),
                              itemBuilder: (_, i) => _dish(shown[i]),
                            ),
                    ),
                  ],
                ),
      bottomNavigationBar: _loading || _error != null
          ? null
          : Material(
              color: StaffTheme.surface,
              borderRadius: const BorderRadius.vertical(top: Radius.circular(26)),
              child: SafeArea(
                top: false,
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(18, 12, 18, 12),
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(54)),
                    onPressed: _itemCount == 0 || _placing ? null : _place,
                    child: _placing
                        ? const SizedBox.square(dimension: 20, child: CircularProgressIndicator(strokeWidth: 2.5))
                        : _itemCount == 0
                            ? const Text('Add a dish to start')
                            : Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Text('Place order ($_itemCount)'),
                                  Text(money(_total)),
                                ],
                              ),
                  ),
                ),
              ),
            ),
    );
  }

  Widget _dish(Map<String, dynamic> p) {
    final name = p['name'].toString();
    final sizes = [for (final v in p['variants'] as List? ?? []) (v['price'] as num).toDouble()]..sort();
    final simple = _Line(p);
    final chosen = _hasChoices(p) ? _lines.values.where((l) => l.product['id'] == p['id']).toList() : <_Line>[];
    return Panel(
      padding: const EdgeInsets.all(10),
      child: Column(
        children: [
          Row(
            children: [
              DishPhoto(url: p['image']?.toString()),
              const SizedBox(width: 13),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(name, style: sans(15, weight: FontWeight.w600)),
                    const SizedBox(height: 2),
                    Text(
                      sizes.isEmpty ? money(p['price'] as num) : 'From ${money(sizes.first)}',
                      style: sans(15, weight: FontWeight.w700, color: StaffTheme.deepGreen),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              if (_hasChoices(p))
                QuantityStepper(name: name, value: 0, onChanged: (_) => _choose(p))
              else
                QuantityStepper(
                  name: name,
                  value: _lines[simple.key]?.quantity ?? 0,
                  onChanged: (v) => _setQuantity(_lines[simple.key] ?? simple, v),
                ),
            ],
          ),
          for (final l in chosen)
            Padding(
              padding: const EdgeInsets.only(top: 8, left: 4),
              child: Row(
                children: [
                  Expanded(
                    child: Text(
                      '${l.details.isEmpty ? 'Plain' : l.details}, ${money(l.price)}',
                      style: sans(14, color: StaffTheme.textSecondary),
                    ),
                  ),
                  QuantityStepper(name: '$name ${l.details}', value: l.quantity, onChanged: (v) => _setQuantity(l, v)),
                ],
              ),
            ),
        ],
      ),
    );
  }
}

/// Asks for the size, option and add-ons of one dish. Pops with the finished line.
class _ChoiceSheet extends StatefulWidget {
  final Map<String, dynamic> product;

  const _ChoiceSheet(this.product);

  @override
  State<_ChoiceSheet> createState() => _ChoiceSheetState();
}

class _ChoiceSheetState extends State<_ChoiceSheet> {
  late final _sizes = List<Map>.from(widget.product['variants'] as List? ?? []);
  late final _options = [for (final o in widget.product['options'] as List? ?? []) o.toString()];
  late final _addons = List<Map>.from(widget.product['addons'] as List? ?? []);
  late Map? _size = _sizes.firstOrNull;
  late String? _option = _options.firstOrNull;
  final _picked = <Map>{};

  _Line get _line => _Line(
        widget.product,
        size: _size,
        option: _option,
        addons: _addons.where(_picked.contains).toList(),
      );

  Widget _row(String label, num? price, bool selected, VoidCallback onTap, {bool many = false}) => ListTile(
        contentPadding: EdgeInsets.zero,
        onTap: onTap,
        leading: Icon(
          many
              ? (selected ? Icons.check_box_rounded : Icons.check_box_outline_blank_rounded)
              : (selected ? Icons.radio_button_checked_rounded : Icons.radio_button_off_rounded),
          color: selected ? StaffTheme.deepGreen : StaffTheme.textSecondary,
        ),
        title: Text(label, style: sans(15, weight: FontWeight.w600)),
        trailing: price == null ? null : Text(money(price), style: sans(15, weight: FontWeight.w700)),
      );

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: SingleChildScrollView(
        padding: const EdgeInsets.fromLTRB(22, 0, 22, 18),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          mainAxisSize: MainAxisSize.min,
          children: [
            Text(widget.product['name'].toString(), style: sans(20, weight: FontWeight.w700)),
            for (final s in _sizes) _row(s['name'].toString(), s['price'] as num, _size == s, () => setState(() => _size = s)),
            if (_options.isNotEmpty) const Divider(),
            for (final o in _options) _row(o, null, _option == o, () => setState(() => _option = o)),
            if (_addons.isNotEmpty) const Divider(),
            for (final a in _addons)
              _row(
                a['name'].toString(),
                a['price'] as num,
                _picked.contains(a),
                () => setState(() => _picked.contains(a) ? _picked.remove(a) : _picked.add(a)),
                many: true,
              ),
            const SizedBox(height: 12),
            ElevatedButton(
              onPressed: () => Navigator.pop(context, _line),
              child: Text('Add, ${money(_line.price)}'),
            ),
          ],
        ),
      ),
    );
  }
}
