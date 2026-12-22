import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class StaffLoginScreen extends StatefulWidget {
  const StaffLoginScreen({super.key});

  @override
  State<StaffLoginScreen> createState() => _StaffLoginScreenState();
}

class _StaffLoginScreenState extends State<StaffLoginScreen> {
  final _emailCtrl = TextEditingController();
  final _passCtrl = TextEditingController(text: 'password');
  bool _submitting = false;
  String? _error;

  static const _dummyAccounts = [
    ('Manager', 'branch@thestoveclub.test'),
    ('Cashier', 'cashier@thestoveclub.test'),
    ('Kitchen', 'kitchen@thestoveclub.test'),
    ('Waiter', 'waiter@thestoveclub.test'),
    ('Rider', 'rider@thestoveclub.test'),
  ];

  @override
  void dispose() {
    _emailCtrl.dispose();
    _passCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    setState(() {
      _submitting = true;
      _error = null;
    });
    try {
      await context.read<StaffAuthProvider>().login(_emailCtrl.text, _passCtrl.text);
    } catch (e) {
      setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('The Stove Club • Staff'),
        actions: [
          IconButton(
            tooltip: 'Local Server Settings',
            icon: const Icon(Icons.dns_outlined),
            onPressed: () => showServerConfigDialog(context),
          ),
        ],
      ),
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 420),
            child: Card(
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    Text('Staff Sign In', style: Theme.of(context).textTheme.headlineSmall),
                    const SizedBox(height: 6),
                    const Text(
                      'Sign in with your staff account. Your role automatically opens your workspace.',
                      style: TextStyle(color: StaffTheme.textSecondary, fontSize: 13),
                    ),
                    const SizedBox(height: 18),
                    TextField(
                      controller: _emailCtrl,
                      keyboardType: TextInputType.emailAddress,
                      decoration: const InputDecoration(labelText: 'Email'),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: _passCtrl,
                      obscureText: true,
                      decoration: const InputDecoration(labelText: 'Password'),
                    ),
                    if (_error != null) ...[
                      const SizedBox(height: 12),
                      Text(_error!, style: const TextStyle(color: StaffTheme.danger, fontSize: 13)),
                    ],
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: _submitting ? null : _submit,
                      child: _submitting
                          ? const SizedBox(height: 18, width: 18, child: CircularProgressIndicator(strokeWidth: 2))
                          : const Text('Sign In'),
                    ),
                    const SizedBox(height: 18),
                    const Text(
                      'Quick Fill (Local Dummy Accounts):',
                      style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: StaffTheme.textSecondary),
                    ),
                    const SizedBox(height: 8),
                    Wrap(
                      spacing: 8,
                      runSpacing: 6,
                      children: _dummyAccounts
                          .map(
                            (acc) => ActionChip(
                              label: Text(acc.$1, style: const TextStyle(fontSize: 12)),
                              onPressed: () {
                                _emailCtrl.text = acc.$2;
                                _passCtrl.text = 'password';
                              },
                            ),
                          )
                          .toList(),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
