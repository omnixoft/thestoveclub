import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/config.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../widgets/staff_common_widgets.dart';
import '../shared/attendance_screen.dart';
import '../shared/inventory_screen.dart';

class StoreTab extends StatefulWidget {
  const StoreTab({super.key});

  @override
  State<StoreTab> createState() => _StoreTabState();
}

class _StoreTabState extends State<StoreTab> {
  late bool _accepting = !(context.read<StaffAuthProvider>().user?.isClosed ?? false);

  Future<void> _toggle(bool value) async {
    setState(() => _accepting = value);
    try {
      await context.read<StaffAuthProvider>().setAcceptingOrders(value);
    } catch (e) {
      if (!mounted) return;
      setState(() => _accepting = !value);
      showError(context, e);
    }
  }

  void _open(Widget screen) => Navigator.push(context, MaterialPageRoute<void>(builder: (_) => screen));

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final user = auth.user;
    final quiet = sans(13, color: StaffTheme.mint);
    final branch = user?.branchName;

    return ListView(
      padding: const EdgeInsets.only(bottom: 12),
      children: [
        const TabHeader('Store'),
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 18),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Panel(
                color: StaffTheme.pine,
                padding: const EdgeInsets.all(16),
                child: Row(
                  children: [
                    ClipOval(child: Image.asset('assets/logo.jpg', width: 54, height: 54)),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(user?.name ?? 'Staff', style: sans(18, weight: FontWeight.w700, color: Colors.white)),
                          Text([roleName(auth.role), if (branch != null) branch].join(', '), style: quiet),
                          Text(user?.email ?? '', style: quiet),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 12),
              PanelRows(
                children: [
                  MergeSemantics(
                    child: InfoRow(
                      icon: Icons.storefront_outlined,
                      title: _accepting ? 'Accepting orders' : 'Closed for orders',
                      subtitle: _accepting ? 'Customers can order now' : 'Customers cannot order right now',
                      trailing: Switch(value: _accepting, onChanged: auth.hasCap('toggle_branch') ? _toggle : null),
                    ),
                  ),
                  InfoRow(
                    icon: Icons.schedule_rounded,
                    title: 'Opening hours',
                    subtitle: friendlyHours(user?.operatingHours),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              PanelRows(
                children: [
                  InfoRow(
                    icon: Icons.fingerprint_rounded,
                    title: 'Attendance and salary',
                    onTap: () => _open(const AttendanceScreen()),
                  ),
                  if (auth.hasCap('view_inventory'))
                    InfoRow(
                      icon: Icons.inventory_2_outlined,
                      title: 'Stock',
                      onTap: () => _open(const InventoryScreen()),
                    ),
                  InfoRow(
                    icon: Icons.dns_outlined,
                    title: 'Server settings',
                    onTap: () => showServerConfigDialog(context),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              PanelRows(
                children: [
                  InfoRow(
                    icon: Icons.restaurant_menu_rounded,
                    title: 'Restaurant',
                    subtitle: user?.restaurantName ?? 'The Stove Club',
                  ),
                  InfoRow(icon: Icons.phone_outlined, title: 'Phone', subtitle: user?.branchPhone ?? 'Not added yet'),
                  InfoRow(
                    icon: Icons.location_on_outlined,
                    title: 'Address',
                    subtitle: user?.branchAddress ?? 'Not added yet',
                  ),
                  InfoRow(
                    icon: Icons.language_rounded,
                    title: 'Website',
                    subtitle: StaffConfig.apiBaseUrl.replaceFirst('https://', ''),
                  ),
                ],
              ),
              const SizedBox(height: 8),
              TextButton.icon(
                style: TextButton.styleFrom(foregroundColor: StaffTheme.danger),
                onPressed: auth.logout,
                icon: const Icon(Icons.logout_rounded, size: 20),
                label: const Text('Sign out'),
              ),
            ],
          ),
        ),
      ],
    );
  }
}
