import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class MenuTab extends StatefulWidget {
  const MenuTab({super.key});

  @override
  State<MenuTab> createState() => _MenuTabState();
}

class _MenuTabState extends State<MenuTab> {
  List<Map<String, dynamic>> _products = [];
  Map<String, String> _categories = {};
  String? _category;
  bool _loading = true;
  String _search = '';

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final data = await StaffApiService.instance.getMenu();
      if (!mounted) return;
      setState(() {
        _products = List<Map<String, dynamic>>.from(data['products'] as List? ?? []);
        final used = _products.map((p) => '${p['category_id']}').toSet();
        _categories = {
          for (final c in data['categories'] as List? ?? [])
            if (used.contains('${c['id']}')) '${c['id']}': c['name'].toString(),
        };
        if (!_categories.containsKey(_category)) _category = null;
      });
    } catch (e) {
      if (mounted) showError(context, e);
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _setAvailable(Map<String, dynamic> p, bool available) async {
    setState(() => p['is_available'] = available);
    try {
      await StaffApiService.instance.toggleProductAvailability((p['id'] as num).toInt(), available);
    } catch (e) {
      if (!mounted) return;
      setState(() => p['is_available'] = !available);
      showError(context, e);
    }
  }

  @override
  Widget build(BuildContext context) {
    final canToggle = context.watch<StaffAuthProvider>().hasCap('toggle_products');
    final q = _search.trim().toLowerCase();
    final shown = _products
        .where((p) => _category == null || '${p['category_id']}' == _category)
        .where((p) => p['name'].toString().toLowerCase().contains(q))
        .toList();

    return Column(
      children: [
        const TabHeader('Menu'),
        SearchBox(hint: 'Search dishes', onChanged: (v) => setState(() => _search = v)),
        if (_categories.length > 1)
          FilterPills<String?>(
            items: [(null, 'All', null), for (final c in _categories.entries) (c.key, c.value, null)],
            selected: _category,
            onSelected: (v) => setState(() => _category = v),
          )
        else
          const SizedBox(height: 12),
        Expanded(
          child: RefreshIndicator(
            onRefresh: _load,
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : shown.isEmpty
                    ? const EmptyState(
                        icon: Icons.restaurant_rounded,
                        title: 'No dishes found',
                        body: 'Try a different name or category.',
                      )
                    : ListView.separated(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.fromLTRB(18, 0, 18, 12),
                        itemCount: shown.length,
                        separatorBuilder: (_, _) => const SizedBox(height: 8),
                        itemBuilder: (_, i) => _dish(shown[i], canToggle),
                      ),
          ),
        ),
      ],
    );
  }

  Widget _dish(Map<String, dynamic> p, bool canToggle) {
    final available = p['is_available'] == true;
    final category = _categories['${p['category_id']}'];
    return Panel(
      padding: const EdgeInsets.all(10),
      child: MergeSemantics(
        child: Row(
          children: [
            DishPhoto(url: p['image']?.toString(), faded: !available),
            const SizedBox(width: 13),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    p['name'].toString(),
                    style: sans(15, weight: FontWeight.w600, color: available ? StaffTheme.ink : StaffTheme.textSecondary),
                  ),
                  if (!available)
                    Text('Sold out', style: sans(13, weight: FontWeight.w600, color: StaffTheme.danger))
                  else if (category != null)
                    Text(category, style: sans(13, color: StaffTheme.textSecondary)),
                  const SizedBox(height: 2),
                  Text(
                    money(p['price'] as num),
                    style: sans(15, weight: FontWeight.w700, color: StaffTheme.deepGreen),
                  ),
                ],
              ),
            ),
            Switch(value: available, onChanged: canToggle ? (v) => _setAvailable(p, v) : null),
          ],
        ),
      ),
    );
  }
}
