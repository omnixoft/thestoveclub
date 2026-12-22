import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/theme.dart';
import '../providers/auth_provider.dart';
import '../providers/profile_provider.dart';
import '../services/api_service.dart';
import 'auth_screen.dart';

class SavedAddressesScreen extends StatefulWidget {
  const SavedAddressesScreen({super.key});

  @override
  State<SavedAddressesScreen> createState() => _SavedAddressesScreenState();
}

class _SavedAddressesScreenState extends State<SavedAddressesScreen> {
  List<Map<String, dynamic>> _addresses = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final auth = context.read<AuthProvider>();
    if (!auth.isLoggedIn) {
      setState(() => _loading = false);
      return;
    }
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final list = await ApiService().getAddresses();
      if (mounted) setState(() => _addresses = list);
    } catch (e) {
      if (mounted) setState(() => _error = e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _addAddressDialog() async {
    final labelCtrl = TextEditingController(text: 'Home');
    final addressCtrl = TextEditingController();
    final phoneCtrl = TextEditingController(text: context.read<ProfileProvider>().phone);
    bool isDefault = _addresses.isEmpty;

    await showDialog<void>(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setDialogState) => AlertDialog(
          title: const Text('Add Address'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(
                  controller: labelCtrl,
                  decoration: const InputDecoration(labelText: 'Label (e.g. Home, Office)'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: addressCtrl,
                  maxLines: 2,
                  decoration: const InputDecoration(labelText: 'Full Address'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: phoneCtrl,
                  keyboardType: TextInputType.phone,
                  decoration: const InputDecoration(labelText: 'Phone'),
                ),
                CheckboxListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Set as default'),
                  value: isDefault,
                  onChanged: (v) => setDialogState(() => isDefault = v ?? false),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (addressCtrl.text.trim().isEmpty) return;
                await ApiService().saveAddress({
                  'label': labelCtrl.text.trim().isEmpty ? 'Home' : labelCtrl.text.trim(),
                  'address': addressCtrl.text.trim(),
                  if (phoneCtrl.text.trim().isNotEmpty) 'phone': phoneCtrl.text.trim(),
                  'is_default': isDefault,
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
    final auth = context.watch<AuthProvider>();
    final profile = context.read<ProfileProvider>();

    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(title: const Text('Saved Addresses')),
      floatingActionButton: auth.isLoggedIn
          ? FloatingActionButton(
              onPressed: _addAddressDialog,
              child: const Icon(Icons.add),
            )
          : null,
      body: !auth.isLoggedIn
          ? Center(
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Text('Sign in to sync and manage your saved addresses.'),
                    const SizedBox(height: 12),
                    ElevatedButton(
                      onPressed: () async {
                        await Navigator.push(context, MaterialPageRoute(builder: (_) => const AuthScreen()));
                        if (mounted) _load();
                      },
                      child: const Text('Login / Register'),
                    ),
                  ],
                ),
              ),
            )
          : _loading
              ? const Center(child: CircularProgressIndicator())
              : _error != null
                  ? Center(child: Text(_error!))
                  : _addresses.isEmpty
                      ? const Center(child: Text('No saved addresses yet. Tap + to add one.'))
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _addresses.length,
                          itemBuilder: (_, i) {
                            final a = _addresses[i];
                            final isDefault = a['is_default'] == true || a['is_default'] == 1;
                            return Card(
                              margin: const EdgeInsets.only(bottom: 10),
                              child: ListTile(
                                leading: Icon(
                                  isDefault ? Icons.home : Icons.location_on_outlined,
                                  color: AppTheme.primary,
                                ),
                                title: Text(
                                  '${a['label'] ?? 'Address'}${isDefault ? ' (Default)' : ''}',
                                  style: const TextStyle(fontWeight: FontWeight.w800),
                                ),
                                subtitle: Text('${a['address'] ?? ''}\n${a['phone'] ?? ''}'),
                                isThreeLine: true,
                                onTap: () async {
                                  await profile.save(
                                    name: profile.name,
                                    phone: (a['phone'] ?? profile.phone).toString(),
                                    address: (a['address'] ?? '').toString(),
                                  );
                                  if (context.mounted) {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      const SnackBar(content: Text('Address selected for checkout')),
                                    );
                                  }
                                },
                              ),
                            );
                          },
                        ),
    );
  }
}
