import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/theme.dart';
import '../providers/staff_auth_provider.dart';
import '../widgets/staff_common_widgets.dart';
import 'tabs/dashboard_tab.dart';
import 'tabs/menu_tab.dart';
import 'tabs/orders_tab.dart';
import 'tabs/reports_tab.dart';
import 'tabs/store_tab.dart';

class RoleRouterShell extends StatefulWidget {
  const RoleRouterShell({super.key});

  @override
  State<RoleRouterShell> createState() => _RoleRouterShellState();
}

class _RoleRouterShellState extends State<RoleRouterShell> {
  int _tabIndex = 0;
  String? _ordersInitialFilter;
  int _refreshTick = 0;

  static const _titles = [
    'Restaurant Dashboard',
    'Live Orders',
    'Sales & Reports',
    'Menu & Products',
    'Store Settings',
  ];

  void _goToOrders([String? filter]) {
    setState(() {
      _ordersInitialFilter = filter;
      _tabIndex = 1;
    });
  }

  void _goToTab(int index) {
    setState(() => _tabIndex = index);
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final user = auth.user;
    final isAccepting = !(user?.isClosed ?? false);

    final pages = [
      DashboardTab(
        key: ValueKey('dash_$_refreshTick'),
        onNavigateTab: _goToTab,
        onNavigateOrders: _goToOrders,
      ),
      OrdersTab(
        key: ValueKey('orders_${_refreshTick}_$_ordersInitialFilter'),
        initialFilter: _ordersInitialFilter,
      ),
      ReportsTab(key: ValueKey('reports_$_refreshTick')),
      MenuTab(key: ValueKey('menu_$_refreshTick')),
      StoreTab(key: ValueKey('store_$_refreshTick')),
    ];

    return Scaffold(
      backgroundColor: StaffTheme.cream,
      appBar: PreferredSize(
        preferredSize: const Size.fromHeight(64),
        child: Container(
          color: StaffTheme.surface,
          child: SafeArea(
            bottom: false,
            child: Container(
              height: 64,
              padding: const EdgeInsets.symmetric(horizontal: 14),
              decoration: const BoxDecoration(
                border: Border(bottom: BorderSide(color: StaffTheme.border)),
              ),
              child: Row(
                children: [
                  ClipRRect(
                    borderRadius: BorderRadius.circular(8),
                    child: Image.asset('assets/logo.jpg', width: 34, height: 34, fit: BoxFit.cover),
                  ),
                  Container(
                    width: 1,
                    height: 28,
                    margin: const EdgeInsets.symmetric(horizontal: 10),
                    color: StaffTheme.border,
                  ),
                  Expanded(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          _titles[_tabIndex],
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 15, color: StaffTheme.ink),
                        ),
                        Text(
                          user?.name ?? 'Staff',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary),
                        ),
                      ],
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                    decoration: BoxDecoration(
                      color: (isAccepting ? StaffTheme.deepGreen : StaffTheme.danger).withValues(alpha: 0.08),
                      borderRadius: BorderRadius.circular(20),
                      border: Border.all(
                        color: (isAccepting ? StaffTheme.deepGreen : StaffTheme.danger).withValues(alpha: 0.45),
                      ),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Container(
                          width: 7,
                          height: 7,
                          decoration: BoxDecoration(
                            color: isAccepting ? StaffTheme.deepGreen : StaffTheme.danger,
                            shape: BoxShape.circle,
                          ),
                        ),
                        const SizedBox(width: 5),
                        Text(
                          isAccepting ? 'ONLINE' : 'OFFLINE',
                          style: TextStyle(
                            fontSize: 11,
                            fontWeight: FontWeight.w800,
                            color: isAccepting ? StaffTheme.deepGreen : StaffTheme.danger,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 4),
                  const NotificationBellAction(),
                  IconButton(
                    tooltip: 'Refresh',
                    icon: const Icon(Icons.refresh, color: StaffTheme.ink),
                    onPressed: () {
                      setState(() => _refreshTick++);
                      auth.refreshUnreadCount();
                    },
                  ),
                  IconButton(
                    tooltip: 'Sign Out',
                    icon: const Icon(Icons.logout, color: StaffTheme.danger),
                    onPressed: () => auth.logout(),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
      body: pages[_tabIndex],
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          border: Border(top: BorderSide(color: StaffTheme.border)),
        ),
        child: NavigationBar(
          backgroundColor: StaffTheme.surface,
          selectedIndex: _tabIndex,
          indicatorColor: StaffTheme.gold.withValues(alpha: 0.22),
          onDestinationSelected: (i) => setState(() {
            if (i != 1) _ordersInitialFilter = null;
            _tabIndex = i;
          }),
          destinations: const [
            NavigationDestination(icon: Icon(Icons.grid_view_outlined), selectedIcon: Icon(Icons.grid_view_rounded, color: StaffTheme.ink), label: 'Dashboard'),
            NavigationDestination(icon: Icon(Icons.receipt_long_outlined), selectedIcon: Icon(Icons.receipt_long, color: StaffTheme.ink), label: 'Orders'),
            NavigationDestination(icon: Icon(Icons.bar_chart_outlined), selectedIcon: Icon(Icons.bar_chart, color: StaffTheme.ink), label: 'Reports'),
            NavigationDestination(icon: Icon(Icons.restaurant_outlined), selectedIcon: Icon(Icons.restaurant, color: StaffTheme.ink), label: 'Menu'),
            NavigationDestination(icon: Icon(Icons.storefront_outlined), selectedIcon: Icon(Icons.storefront, color: StaffTheme.ink), label: 'Store'),
          ],
        ),
      ),
    );
  }
}
