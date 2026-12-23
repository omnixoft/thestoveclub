import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';
import '../shared/attendance_screen.dart';
import '../shared/inventory_screen.dart';

class StoreTab extends StatefulWidget {
  const StoreTab({super.key});

  @override
  State<StoreTab> createState() => _StoreTabState();
}

class _StoreTabState extends State<StoreTab> {
  bool _isOnline = true;

  @override
  void initState() {
    super.initState();
    _isOnline = !(context.read<StaffAuthProvider>().user?.isClosed ?? false);
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final user = auth.user;

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Container(
          padding: const EdgeInsets.all(18),
          decoration: BoxDecoration(
            color: StaffTheme.ink,
            borderRadius: BorderRadius.circular(18),
          ),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(6),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Image.asset('assets/logo.jpg', width: 62, height: 42, fit: BoxFit.contain),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(user?.name ?? 'Staff', style: const TextStyle(color: Colors.white, fontSize: 17, fontWeight: FontWeight.w800)),
                    const SizedBox(height: 2),
                    Text(user?.email ?? '', style: const TextStyle(color: Colors.white70, fontSize: 13)),
                  ],
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 20),
        const Text('Store Operations', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800)),
        const SizedBox(height: 10),
        Card(
          child: Column(
            children: [
              SwitchListTile(
                title: const Text('Store Ordering Status', style: TextStyle(fontWeight: FontWeight.w800)),
                subtitle: Text(
                  _isOnline ? 'Store is Online & Accepting customer orders' : 'Store is Temporarily Closed',
                  style: TextStyle(color: _isOnline ? StaffTheme.deepGreen : StaffTheme.danger, fontSize: 12),
                ),
                value: _isOnline,
                activeThumbColor: Colors.white,
                activeTrackColor: StaffTheme.deepGreen,
                onChanged: auth.hasCap('toggle_branch')
                    ? (val) async {
                        setState(() => _isOnline = val);
                        await StaffApiService.instance.toggleBranchAvailability(!val);
                        await auth.loadSession();
                      }
                    : null,
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.access_time, color: StaffTheme.ink),
                title: const Text('Operating Hours', style: TextStyle(fontWeight: FontWeight.w700)),
                subtitle: Text(user?.operatingHours ?? '12:00 PM - 12:00 AM'),
                trailing: const Icon(Icons.chevron_right),
              ),
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.fingerprint, color: StaffTheme.ink),
                title: const Text('Attendance & Salary', style: TextStyle(fontWeight: FontWeight.w700)),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => Scaffold(appBar: AppBar(title: const Text('Attendance')), body: const AttendanceScreen())),
                ),
              ),
              if (auth.hasCap('view_inventory')) ...[
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.inventory_2_outlined, color: StaffTheme.ink),
                  title: const Text('Inventory & Stock', style: TextStyle(fontWeight: FontWeight.w700)),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(builder: (_) => Scaffold(appBar: AppBar(title: const Text('Inventory')), body: const InventoryScreen())),
                  ),
                ),
              ],
              const Divider(height: 1),
              ListTile(
                leading: const Icon(Icons.dns_outlined, color: StaffTheme.ink),
                title: const Text('Server URL (Local / Subdomain)', style: TextStyle(fontWeight: FontWeight.w700)),
                trailing: const Icon(Icons.chevron_right),
                onTap: () => showServerConfigDialog(context),
              ),
            ],
          ),
        ),
        const SizedBox(height: 20),
        const Text('Restaurant Information', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800)),
        const SizedBox(height: 10),
        Card(
          child: Column(
            children: [
              _infoTile(Icons.restaurant_menu, 'Restaurant Name', user?.restaurantName ?? 'The Stove Club'),
              const Divider(height: 1),
              _infoTile(Icons.tag, 'Branch / Role', '${user?.branchName ?? 'Main'} • ${auth.role}'),
              const Divider(height: 1),
              _infoTile(Icons.phone_outlined, 'Contact Phone', user?.branchPhone ?? 'Not specified'),
              const Divider(height: 1),
              _infoTile(Icons.location_on_outlined, 'Address', user?.branchAddress ?? 'Not specified'),
              const Divider(height: 1),
              _infoTile(Icons.language, 'Live Website Portal', 'https://thestoveclub.com.pk', isLink: true),
            ],
          ),
        ),
        const SizedBox(height: 20),
        OutlinedButton.icon(
          style: OutlinedButton.styleFrom(
            foregroundColor: StaffTheme.danger,
            side: const BorderSide(color: StaffTheme.danger),
            padding: const EdgeInsets.symmetric(vertical: 14),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          ),
          onPressed: () => auth.logout(),
          icon: const Icon(Icons.logout),
          label: const Text('Sign Out of Portal', style: TextStyle(fontWeight: FontWeight.w800)),
        ),
      ],
    );
  }

  Widget _infoTile(IconData icon, String label, String value, {bool isLink = false}) {
    return ListTile(
      leading: Icon(icon, color: StaffTheme.deepGreen),
      title: Text(label, style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary)),
      subtitle: Text(
        value,
        style: TextStyle(
          fontSize: 14,
          fontWeight: FontWeight.w700,
          color: isLink ? const Color(0xFF0284C7) : StaffTheme.ink,
        ),
      ),
    );
  }
}
