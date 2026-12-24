import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../core/theme.dart';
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
  int _tab = 0;
  String? _ordersFilter;

  static const _tabs = [
    (Icons.home_outlined, Icons.home_rounded, 'Home'),
    (Icons.receipt_long_outlined, Icons.receipt_long_rounded, 'Orders'),
    (Icons.bar_chart_outlined, Icons.bar_chart_rounded, 'Reports'),
    (Icons.restaurant_outlined, Icons.restaurant_rounded, 'Menu'),
    (Icons.storefront_outlined, Icons.storefront_rounded, 'Store'),
  ];

  void _open(int tab, {String? ordersFilter}) {
    setState(() {
      _tab = tab;
      _ordersFilter = ordersFilter;
    });
  }

  @override
  Widget build(BuildContext context) {
    final page = switch (_tab) {
      0 => DashboardTab(
          onNavigateTab: _open,
          onNavigateOrders: ([filter]) => _open(1, ordersFilter: filter),
        ),
      1 => OrdersTab(initialFilter: _ordersFilter),
      2 => const ReportsTab(),
      3 => const MenuTab(),
      _ => const StoreTab(),
    };

    return AnnotatedRegion<SystemUiOverlayStyle>(
      // White status bar icons over the dark Home header.
      value: _tab == 0 ? SystemUiOverlayStyle.light : SystemUiOverlayStyle.dark,
      child: Scaffold(
        body: AnimatedSwitcher(
          duration: const Duration(milliseconds: 180),
          child: KeyedSubtree(
            key: ValueKey(_tab),
            child: _tab == 0 ? page : SafeArea(bottom: false, child: page),
          ),
        ),
        bottomNavigationBar: Material(
          color: StaffTheme.surface,
          borderRadius: const BorderRadius.vertical(top: Radius.circular(26)),
          clipBehavior: Clip.antiAlias,
          child: SafeArea(
            top: false,
            child: Padding(
              padding: const EdgeInsets.fromLTRB(6, 8, 6, 8),
              child: Row(
                children: [
                  for (final (i, tab) in _tabs.indexed) Expanded(child: _navItem(i, tab)),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _navItem(int index, (IconData, IconData, String) tab) {
    final (icon, activeIcon, label) = tab;
    final on = index == _tab;
    return Semantics(
      button: true,
      selected: on,
      child: InkWell(
        onTap: () => _open(index),
        borderRadius: BorderRadius.circular(18),
        child: Padding(
          padding: const EdgeInsets.symmetric(vertical: 4),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              AnimatedContainer(
                duration: const Duration(milliseconds: 180),
                width: 54,
                height: 34,
                decoration: BoxDecoration(
                  color: on ? StaffTheme.pine : StaffTheme.pine.withValues(alpha: 0),
                  borderRadius: BorderRadius.circular(17),
                ),
                child: Icon(on ? activeIcon : icon, size: 22, color: on ? StaffTheme.gold : StaffTheme.textSecondary),
              ),
              const SizedBox(height: 3),
              Text(
                label,
                maxLines: 1,
                style: sans(12, weight: FontWeight.w600, color: on ? StaffTheme.pine : StaffTheme.textSecondary),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
