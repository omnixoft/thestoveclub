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
    }
    if (_query.trim().isNotEmpty) {
      final q = _query.toLowerCase();
      list = list.where((p) => p.name.toLowerCase().contains(q)).toList();
    }
    return list;
  }

  @override
  Widget build(BuildContext context) {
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
            child: _products.isEmpty
                ? const AppEmptyState(
                    icon: Icons.restaurant_menu,
                    title: 'No products found',
                    subtitle: 'Try another category or search',
                  )
                : ListView.separated(
                    padding: const EdgeInsets.fromLTRB(16, 8, 16, 24),
                    itemCount: _products.length,
                    separatorBuilder: (_, __) => const SizedBox(height: 10),
                    itemBuilder: (_, i) => ProductCard(
                      product: _products[i],
                      restaurant: widget.home.restaurant,
                    ),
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
