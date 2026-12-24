import 'package:flutter/material.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../widgets/app_widgets.dart';
import '../widgets/product_card.dart';

class CategoryProductsScreen extends StatefulWidget {
  const CategoryProductsScreen({super.key, required this.home, this.initialCategoryId});

  final HomeData home;
  final int? initialCategoryId;

  @override
  State<CategoryProductsScreen> createState() => _CategoryProductsScreenState();
}

class _CategoryProductsScreenState extends State<CategoryProductsScreen> {
  late int _selected;
  final _search = TextEditingController();
  String _query = '';

  @override
  void initState() {
    super.initState();
    if (widget.initialCategoryId != null) {
      final idx = widget.home.categories.indexWhere((c) => c.id == widget.initialCategoryId);
      _selected = idx >= 0 ? idx + 1 : 0;
    } else {
      _selected = 0;
    }
  }

  List<Product> get _products {
    var list = widget.home.products;
    if (_selected > 0) {
      final id = widget.home.categories[_selected - 1].id;
      list = list.where((p) => p.categoryId == id).toList();
      // Dishes of the same sub category stay together under one heading.
      final groups = list.map((p) => p.subcategory ?? '').toSet().toList()..sort((a, b) => a.isEmpty ? -1 : (b.isEmpty ? 1 : 0));
      list = [for (final g in groups) ...list.where((p) => (p.subcategory ?? '') == g)];
    }
    if (_query.trim().isNotEmpty) {
      final q = _query.toLowerCase();
      list = list.where((p) => p.name.toLowerCase().contains(q)).toList();
    }
    return list;
  }

  /// Heading above dish [i] when a new sub category starts there.
  String? _heading(List<Product> list, int i) {
    final name = list[i].subcategory;
    if (_selected == 0 || name == null || (i > 0 && list[i - 1].subcategory == name)) return null;
    return name;
  }

  @override
  Widget build(BuildContext context) {
    final products = _products;
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(title: const Text('Menu')),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 8, 16, 8),
            child: TextField(
              controller: _search,
              onChanged: (v) => setState(() => _query = v),
              decoration: const InputDecoration(
                hintText: 'Search menu items...',
                prefixIcon: Icon(Icons.search),
              ),
            ),
          ),
          SizedBox(
            height: 48,
            child: ListView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 12),
              children: [
                _chip('All', 0),
                ...widget.home.categories.asMap().entries.map((e) => _chip(e.value.name, e.key + 1)),
              ],
            ),
          ),
          Expanded(
            child: products.isEmpty
                ? const AppEmptyState(
                    icon: Icons.restaurant_menu,
                    title: 'No products found',
                    subtitle: 'Try another category or search',
                  )
                : ListView.separated(
                    padding: const EdgeInsets.fromLTRB(16, 8, 16, 24),
                    itemCount: products.length,
                    separatorBuilder: (_, __) => const SizedBox(height: 10),
                    itemBuilder: (_, i) {
                      final heading = _heading(products, i);
                      final card = ProductCard(product: products[i], restaurant: widget.home.restaurant);
                      if (heading == null) return card;
                      return Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Padding(
                            padding: const EdgeInsets.only(top: 8, bottom: 10),
                            child: Text(heading, style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16)),
                          ),
                          card,
                        ],
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }

  Widget _chip(String label, int index) {
    final selected = _selected == index;
    return Padding(
      padding: const EdgeInsets.only(right: 8),
      child: ChoiceChip(
        label: Text(label),
        selected: selected,
        selectedColor: AppTheme.primary.withValues(alpha: 0.15),
        labelStyle: TextStyle(
          fontWeight: FontWeight.w700,
          color: selected ? AppTheme.primary : AppTheme.textPrimary,
        ),
        onSelected: (_) => setState(() => _selected = index),
      ),
    );
  }

  @override
  void dispose() {
    _search.dispose();
    super.dispose();
  }
}
