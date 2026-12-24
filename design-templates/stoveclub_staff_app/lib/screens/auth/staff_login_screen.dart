import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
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
  final _passCtrl = TextEditingController();
  bool _submitting = false;
  bool _hidePassword = true;
  String? _error;

  @override
  void dispose() {
    _emailCtrl.dispose();
    _passCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    FocusScope.of(context).unfocus();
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
    final label = sans(14, weight: FontWeight.w600);
    final photoHeight = (MediaQuery.sizeOf(context).height * 0.34).clamp(180.0, 340.0);

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.light,
      child: Scaffold(
        body: SingleChildScrollView(
          child: Stack(
            children: [
              Image.asset('assets/login.jpg', height: photoHeight, width: double.infinity, fit: BoxFit.cover),
              Container(
                margin: EdgeInsets.only(top: photoHeight - 34),
                padding: const EdgeInsets.fromLTRB(24, 58, 24, 24),
                decoration: const BoxDecoration(
                  color: StaffTheme.cream,
                  borderRadius: BorderRadius.vertical(top: Radius.circular(32)),
                ),
                child: Center(
                  child: ConstrainedBox(
                    constraints: const BoxConstraints(maxWidth: 440),
                    child: AutofillGroup(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          Text('Welcome back', style: Theme.of(context).textTheme.headlineSmall),
                          const SizedBox(height: 6),
                          Text(
                            "Sign in with your staff account. We'll open the right workspace for your role.",
                            style: sans(15, color: StaffTheme.textSecondary, height: 1.4),
                          ),
                          const SizedBox(height: 20),
                          Text('Email', style: label),
                          const SizedBox(height: 6),
                          TextField(
                            controller: _emailCtrl,
                            keyboardType: TextInputType.emailAddress,
                            textInputAction: TextInputAction.next,
                            autocorrect: false,
                            autofillHints: const [AutofillHints.username],
                            decoration: const InputDecoration(hintText: 'name@example.com'),
                          ),
                          const SizedBox(height: 14),
                          Text('Password', style: label),
                          const SizedBox(height: 6),
                          TextField(
                            controller: _passCtrl,
                            obscureText: _hidePassword,
                            textInputAction: TextInputAction.done,
                            autofillHints: const [AutofillHints.password],
                            onSubmitted: (_) => _submitting ? null : _submit(),
                            decoration: InputDecoration(
                              suffixIcon: IconButton(
                                tooltip: _hidePassword ? 'Show password' : 'Hide password',
                                icon: Icon(_hidePassword ? Icons.visibility_outlined : Icons.visibility_off_outlined),
                                color: StaffTheme.textSecondary,
                                onPressed: () => setState(() => _hidePassword = !_hidePassword),
                              ),
                            ),
                          ),
                          if (_error != null) ...[
                            const SizedBox(height: 14),
                            Semantics(
                              liveRegion: true,
                              child: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 15, vertical: 12),
                                decoration: BoxDecoration(
                                  color: const Color(0xFFFBE6E3),
                                  borderRadius: BorderRadius.circular(14),
                                ),
                                child: Text(
                                  _error!,
                                  style: sans(14, weight: FontWeight.w600, color: const Color(0xFF9C231C)),
                                ),
                              ),
                            ),
                          ],
                          const SizedBox(height: 18),
                          ElevatedButton(
                            style: ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(54)),
                            onPressed: _submitting ? null : _submit,
                            child: _submitting
                                ? const SizedBox.square(dimension: 20, child: CircularProgressIndicator(strokeWidth: 2.5))
                                : const Text('Sign in'),
                          ),
                          const SizedBox(height: 8),
                          TextButton.icon(
                            style: TextButton.styleFrom(foregroundColor: StaffTheme.textSecondary),
                            onPressed: () => showServerConfigDialog(context),
                            icon: const Icon(Icons.dns_outlined, size: 19),
                            label: const Text('Server settings'),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ),
              Positioned(
                left: 24,
                top: photoHeight - 34 - 42,
                child: Container(
                  padding: const EdgeInsets.all(5),
                  decoration: const BoxDecoration(color: StaffTheme.cream, shape: BoxShape.circle),
                  child: ClipOval(child: Image.asset('assets/logo.jpg', width: 78, height: 78)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
