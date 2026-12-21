import 'package:flutter/material.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../services/api_service.dart';
import '../widgets/product_detail_sheet.dart';

class ExploreScreen extends StatefulWidget {
  const ExploreScreen({super.key});

  @override
  State<ExploreScreen> createState() => _ExploreScreenState();
}

class _ExploreScreenState extends State<ExploreScreen> {
  final _api = ApiService();
  final _search = TextEditingController();
  HomeData? _home;
  bool _loading = true;
  String _query = '';

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final data = await _api.getHome();
      if (mounted) setState(() {
        _home = data;
        _loading = false;
      });
    } catch (_) {
      if (mounted) setState(() => _loading = false);
    }
  }

  List<Product> get _results {
    if (_home == null || _query.trim().isEmpty) return [];
    final q = _query.toLowerCase();
    return _home!.products.where((p) => p.name.toLowerCase().contains(q)).toList();
  }

  List<String> get _popular {
    return (_home?.popularProducts ?? []).take(6).map((e) => e.name).toList();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(16, 12, 16, 0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Find Stove Club Items', style: TextStyle(fontSize: 22, fontWeight: FontWeight.w800)),
              const SizedBox(height: 4),
              Text(
                _home?.restaurant.address.isNotEmpty == true
                    ? _home!.restaurant.address
                    : 'Search your favorite food',
                style: const TextStyle(color: AppTheme.textSecondary, fontSize: 12),
              ),
              const SizedBox(height: 14),
              TextField(
                controller: _search,
                onChanged: (v) => setState(() => _query = v),
                decoration: InputDecoration(
                  hintText: 'Search your favorite items',
                  prefixIcon: const Icon(Icons.search),
                  suffixIcon: _query.isEmpty
                      ? null
                      : IconButton(
                          icon: const Icon(Icons.clear),
                          onPressed: () {
                            _search.clear();
                            setState(() => _query = '');
                          },
                        ),
                ),
              ),
              const SizedBox(height: 16),
              if (_query.isEmpty) ...[
                const Text('Popular Searches', style: TextStyle(fontWeight: FontWeight.w800)),
                const SizedBox(height: 10),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: _popular
                      .map(
                        (name) => ActionChip(
                          label: Text(name),
                          onPressed: () {
                            _search.text = name;
                            setState(() => _query = name);
                          },
                          backgroundColor: Colors.white,
                          side: const BorderSide(color: AppTheme.border),
                        ),
                      )
                      .toList(),
                ),
                const SizedBox(height: 20),
                if (_loading)
                  const Center(child: CircularProgressIndicator())
                else
                  Center(
                    child: Column(
                      children: [
                        Image.asset('assets/logo.jpg', width: 90, height: 90, fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) => const Icon(Icons.restaurant, size: 64, color: AppTheme.primary)),
                        const SizedBox(height: 12),
                        const Text('Search products to get started', style: TextStyle(color: AppTheme.textSecondary)),
                      ],
                    ),
                  ),
              ] else if (_results.isEmpty)
                const Expanded(
                  child: Center(
                    child: Text('No Products Found.', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16)),
                  ),
                )
              else
                Expanded(
                  child: ListView.separated(
                    itemCount: _results.length,
                    separatorBuilder: (_, __) => const SizedBox(height: 8),
                    itemBuilder: (_, i) {
                      final p = _results[i];
                      return ListTile(
                        tileColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                        leading: ClipRRect(
                          borderRadius: BorderRadius.circular(10),
                          child: p.image != null
                              ? Image.network(p.image!, width: 54, height: 54, fit: BoxFit.cover)
                              : Container(width: 54, height: 54, color: AppTheme.primarySoft),
                        ),
                        title: Text(p.name, style: const TextStyle(fontWeight: FontWeight.w700)),
                        subtitle: Text('${AppConfig.currency} ${p.price.toStringAsFixed(0)}'),
                        trailing: const Icon(Icons.add_circle, color: AppTheme.primary),
                        onTap: () => showProductDetail(context, p, restaurant: _home?.restaurant),
                      );
                    },
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  void dispose() {
    _search.dispose();
    super.dispose();
  }
}
