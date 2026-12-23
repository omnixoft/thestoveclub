import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';

class MenuTab extends StatefulWidget {
  const MenuTab({super.key});

  @override
  State<MenuTab> createState() => _MenuTabState();
}

class _MenuTabState extends State<MenuTab> {
  List<Map<String, dynamic>> _products = [];
  bool _loading = true;
  String _search = '';

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final data = await StaffApiService.instance.getMenu();
      if (mounted) {
        setState(() => _products = List<Map<String, dynamic>>.from(data['products'] as List? ?? []));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final canToggle = context.watch<StaffAuthProvider>().hasCap('toggle_products');
    final filtered = _products.where((p) {
      if (_search.trim().isEmpty) return true;
      return p['name'].toString().toLowerCase().contains(_search.trim().toLowerCase());
    }).toList();

    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(16, 12, 16, 8),
          child: TextField(
            onChanged: (v) => setState(() => _search = v),
            decoration: InputDecoration(
              hintText: 'Search items by name...',
              prefixIcon: const Icon(Icons.search, size: 20),
              isDense: true,
              border: OutlineInputBorder(borderRadius: StaffTheme.radius),
            ),
          ),
        ),
        Expanded(
          child: RefreshIndicator(
            onRefresh: _load,
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : filtered.isEmpty
                    ? ListView(
                        children: const [
                          SizedBox(height: 120),
                          Icon(Icons.fastfood_outlined, size: 54, color: Colors.black26),
                          SizedBox(height: 12),
                          Center(child: Text('No products found', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700))),
                        ],
                      )
                    : ListView.builder(
                        padding: const EdgeInsets.all(16),
                        itemCount: filtered.length,
                        itemBuilder: (_, i) {
                          final p = filtered[i];
                          final avail = p['is_available'] == true;
                          return Card(
                            margin: const EdgeInsets.only(bottom: 10),
                            child: ListTile(
                              leading: CircleAvatar(
                                backgroundColor: StaffTheme.sage,
                                child: const Icon(Icons.restaurant, color: StaffTheme.ink, size: 20),
                              ),
                              title: Text(p['name'].toString(), style: const TextStyle(fontWeight: FontWeight.w800)),
                              subtitle: Text('${StaffConfig.currency} ${p['price']}'),
                              trailing: Switch(
                                value: avail,
                                activeThumbColor: Colors.white,
                                activeTrackColor: StaffTheme.deepGreen,
                                onChanged: canToggle
                                    ? (val) async {
                                        await StaffApiService.instance.toggleProductAvailability((p['id'] as num).toInt(), val);
                                        setState(() => p['is_available'] = val);
                                      }
                                    : null,
                              ),
                            ),
                          );
                        },
                      ),
          ),
        ),
      ],
    );
  }
}
