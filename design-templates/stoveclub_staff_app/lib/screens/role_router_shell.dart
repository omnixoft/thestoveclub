import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/theme.dart';
import '../providers/staff_auth_provider.dart';
import '../widgets/staff_common_widgets.dart';
import 'cashier/cashier_panel.dart';
import 'kitchen/kitchen_panel.dart';
import 'manager/manager_panel.dart';
import 'rider/rider_panel.dart';
import 'shared/attendance_screen.dart';
import 'shared/inventory_screen.dart';
import 'waiter/waiter_panel.dart';

class RoleRouterShell extends StatefulWidget {
  const RoleRouterShell({super.key});

  @override
  State<RoleRouterShell> createState() => _RoleRouterShellState();
}

class _RoleRouterShellState extends State<RoleRouterShell> {
  int _tabIndex = 0;

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final role = auth.role;

    final tabs = <({String label, IconData icon, Widget page})>[
      (
        label: _primaryLabel(role),
        icon: _primaryIcon(role),
        page: _buildPrimaryPanel(role),
      ),
      (
        label: 'Attendance',
        icon: Icons.fingerprint,
        page: const AttendanceScreen(),
      ),
      if (auth.hasCap('view_inventory'))
        (
          label: 'Inventory',
          icon: Icons.inventory_2_outlined,
          page: const InventoryScreen(),
        ),
    ];

    final safeIndex = _tabIndex >= tabs.length ? 0 : _tabIndex;

    return Scaffold(
      appBar: AppBar(
        title: Text('${auth.user?.name ?? 'Staff'} (${role.replaceAll('-', ' ')})'),
        actions: [
          const NotificationBellAction(),
          IconButton(
            tooltip: 'Server Settings',
            icon: const Icon(Icons.dns_outlined),
            onPressed: () => showServerConfigDialog(context),
          ),
          IconButton(
            tooltip: 'Logout',
            icon: const Icon(Icons.logout),
            onPressed: () => context.read<StaffAuthProvider>().logout(),
          ),
        ],
      ),
      body: tabs[safeIndex].page,
      bottomNavigationBar: NavigationBar(
        selectedIndex: safeIndex,
        indicatorColor: StaffTheme.gold.withValues(alpha: 0.25),
        onDestinationSelected: (i) => setState(() => _tabIndex = i),
        destinations: tabs
            .map((t) => NavigationDestination(icon: Icon(t.icon), label: t.label))
            .toList(),
      ),
    );
  }

  String _primaryLabel(String role) {
    switch (role) {
      case 'branch-kitchen':
        return 'Kitchen';
      case 'rider':
        return 'Deliveries';
      case 'waiter':
        return 'Tables';
      case 'branch-cashier':
        return 'Cashier';
      default:
        return 'Manager';
    }
  }

  IconData _primaryIcon(String role) {
    switch (role) {
      case 'branch-kitchen':
        return Icons.soup_kitchen_outlined;
      case 'rider':
        return Icons.delivery_dining_outlined;
      case 'waiter':
        return Icons.table_restaurant_outlined;
      case 'branch-cashier':
        return Icons.point_of_sale_outlined;
      default:
        return Icons.dashboard_outlined;
    }
  }

  Widget _buildPrimaryPanel(String role) {
    switch (role) {
      case 'branch-kitchen':
        return const KitchenPanel();
      case 'rider':
        return const RiderPanel();
      case 'waiter':
        return const WaiterPanel();
      case 'branch-cashier':
        return const CashierPanel();
      default:
        return const ManagerPanel();
    }
  }
}
