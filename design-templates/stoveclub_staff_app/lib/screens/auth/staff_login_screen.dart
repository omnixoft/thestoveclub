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
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Stack(
          children: [
            Center(
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(20),
                child: ConstrainedBox(
                  constraints: const BoxConstraints(maxWidth: 420),
                  child: Column(
                    children: [
                      ClipOval(child: Image.asset('assets/logo.jpg', width: 96, height: 96)),
                      const SizedBox(height: 20),
                      _loginCard(context),
                    ],
                  ),
                ),
              ),
            ),
            Align(
              alignment: Alignment.topRight,
              child: IconButton(
                tooltip: 'Local Server Settings',
                icon: const Icon(Icons.dns_outlined, color: StaffTheme.ink),
                onPressed: () => showServerConfigDialog(context),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _loginCard(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 22, vertical: 28),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text(
              'THE STOVE CLUB',
              textAlign: TextAlign.center,
              style: TextStyle(color: StaffTheme.goldDark, fontSize: 12, fontWeight: FontWeight.w900, letterSpacing: 3),
            ),
            const SizedBox(height: 8),
            Text(
              'Staff Sign In',
              textAlign: TextAlign.center,
              style: Theme.of(context).textTheme.headlineSmall?.copyWith(fontSize: 30),
            ),
            const SizedBox(height: 8),
            const Text(
              'Sign in with your staff account. Your role automatically opens your workspace.',
              textAlign: TextAlign.center,
              style: TextStyle(color: StaffTheme.textSecondary, fontSize: 14),
            ),
            const SizedBox(height: 24),
            TextField(
              controller: _emailCtrl,
              keyboardType: TextInputType.emailAddress,
              decoration: const InputDecoration(labelText: 'Email'),
            ),
            const SizedBox(height: 14),
            TextField(
              controller: _passCtrl,
              obscureText: true,
              decoration: const InputDecoration(labelText: 'Password'),
            ),
            if (_error != null) ...[
              const SizedBox(height: 14),
              Semantics(
                liveRegion: true,
                child: Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: StaffTheme.danger.withValues(alpha: 0.06),
                    border: Border.all(color: StaffTheme.danger),
                  ),
                  child: Text(_error!, style: const TextStyle(color: StaffTheme.danger, fontSize: 14)),
                ),
              ),
            ],
            const SizedBox(height: 18),
            ElevatedButton(
              style: ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(54)),
              onPressed: _submitting ? null : _submit,
              child: _submitting
                  ? const SizedBox(height: 18, width: 18, child: CircularProgressIndicator(strokeWidth: 2))
                  : const Text('Sign In'),
            ),
            const Divider(height: 40),
            const Text(
              'Quick Fill (Local Dummy Accounts):',
              style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: StaffTheme.textSecondary),
            ),
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              children: _dummyAccounts
                  .map(
                    (acc) => ActionChip(
                      label: Text(acc.$1, style: const TextStyle(fontSize: 12)),
                      backgroundColor: StaffTheme.sage,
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
    );
  }
}
