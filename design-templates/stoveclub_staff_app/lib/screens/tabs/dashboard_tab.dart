import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:geolocator/geolocator.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/burner.dart';
import '../../widgets/auto_refresh.dart';
import '../../widgets/staff_common_widgets.dart';
import '../shared/attendance_screen.dart';
import '../shared/inventory_screen.dart';
import '../shared/new_order_screen.dart';
import '../waiter/waiter_panel.dart';

class DashboardTab extends StatefulWidget {
  final void Function(int tabIndex) onNavigateTab;
  final void Function([String? filter]) onNavigateOrders;

  const DashboardTab({super.key, required this.onNavigateTab, required this.onNavigateOrders});

  @override
  State<DashboardTab> createState() => _DashboardTabState();
}

class _DashboardTabState extends State<DashboardTab> with AutoRefresh {
  Map<String, dynamic>? _dashboard;
  List<StaffOrder> _latest = [];
  bool _loading = true;
  bool _accepting = true;

  @override
  void initState() {
    super.initState();
    _accepting = !(context.read<StaffAuthProvider>().user?.isClosed ?? false);
    _load();
    startAutoRefresh();
  }

  @override
  Future<void> refresh() => _load(silent: true);

  Future<void> _load({bool silent = false}) async {
    try {
      final (dashboard, orders) = await (
        StaffApiService.instance.getDashboard(),
        StaffApiService.instance.getOrders(),
      ).wait;
      if (!mounted) return;
      final waiting = dashboard['pending'] as num? ?? 0;
      if (silent && waiting > (_dashboard?['pending'] as num? ?? 0)) {
        SystemSound.play(SystemSoundType.alert);
        HapticFeedback.vibrate();
        showMessage(context, 'New order received');
      }
      orders.sort((a, b) => b.id.compareTo(a.id));
      setState(() {
        _dashboard = dashboard;
        _accepting = dashboard['is_accepting_orders'] != false;
        _latest = orders.take(5).toList();
      });
    } on ParallelWaitError<dynamic, (AsyncError?, AsyncError?)> catch (e) {
      if (mounted && !silent) showError(context, (e.errors.$1 ?? e.errors.$2)!.error);
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _toggleAccepting(bool value) async {
    final auth = context.read<StaffAuthProvider>();
    if (!auth.hasCap('toggle_branch')) {
      showMessage(context, 'Only managers can open or close the store');
      return;
    }
    setState(() => _accepting = value);
    try {
      await auth.setAcceptingOrders(value);
    } catch (e) {
      if (!mounted) return;
      setState(() => _accepting = !value);
      showError(context, e);
    }
  }

  Future<void> _shareRiderGps() async {
    try {
      var perm = await Geolocator.checkPermission();
      if (perm == LocationPermission.denied) perm = await Geolocator.requestPermission();
      if (perm == LocationPermission.denied || perm == LocationPermission.deniedForever) {
        if (mounted) showMessage(context, 'Allow location for this app in your phone settings');
        return;
      }
      final pos = await Geolocator.getCurrentPosition();
      await StaffApiService.instance.updateRiderLocation(pos.latitude, pos.longitude, isOnline: true);
      if (mounted) showMessage(context, 'Location shared');
    } catch (e) {
      if (mounted) showError(context, e);
    }
  }

  Future<void> _push(Widget screen) async {
    await Navigator.push(context, MaterialPageRoute<void>(builder: (_) => screen));
    if (mounted) _load();
  }

  int _count(String key) => (_dashboard?[key] as num?)?.toInt() ?? 0;

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();

    return RefreshIndicator(
      onRefresh: _load,
      edgeOffset: MediaQuery.paddingOf(context).top,
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: EdgeInsets.zero,
        children: [
          _header(auth),
          Padding(
            padding: const EdgeInsets.fromLTRB(18, 14, 18, 24),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                _acceptingRow(auth),
                const SizedBox(height: 14),
                _quickActions(auth),
                const SizedBox(height: 14),
                Row(
                  children: [
                    Expanded(
                      child: Padding(
                        padding: const EdgeInsets.only(left: 4),
                        child: Text('Latest orders', style: Theme.of(context).textTheme.titleLarge),
                      ),
                    ),
                    TextButton(onPressed: () => widget.onNavigateOrders('all'), child: const Text('See all')),
                  ],
                ),
                if (_loading)
                  const Padding(padding: EdgeInsets.all(28), child: Center(child: CircularProgressIndicator()))
                else if (_latest.isEmpty)
                  Panel(
                    child: Text(
                      'No orders yet. New orders will show up here.',
                      style: sans(15, color: StaffTheme.textSecondary),
                    ),
                  )
                else
                  PanelRows(children: [for (final o in _latest) _orderRow(o)]),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _header(StaffAuthProvider auth) {
    final user = auth.user;
    final revenue = _dashboard?['revenue_today'] as num?;
    final orders = _count('orders_today');
    final quiet = sans(13, color: StaffTheme.mint);
    final big = sans(36, weight: FontWeight.w800, color: Colors.white, spacing: -1, height: 1.15);
    BurnerHeat heat(int count, [BurnerHeat on = BurnerHeat.lit]) => count > 0 ? on : BurnerHeat.off;
    final pending = _count('pending');
    final kitchen = _count('in_kitchen') + _count('ready');
    final onTheWay = _count('dispatched');

    return Material(
      color: StaffTheme.pine,
      borderRadius: const BorderRadius.vertical(bottom: Radius.circular(34)),
      child: Padding(
        padding: EdgeInsets.fromLTRB(18, MediaQuery.paddingOf(context).top + 10, 18, 18),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Row(
              children: [
                ClipOval(child: Image.asset('assets/logo.jpg', width: 46, height: 46)),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        user?.branchName ?? user?.restaurantName ?? 'The Stove Club',
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: sans(17, weight: FontWeight.w700, color: Colors.white),
                      ),
                      Text(
                        '${user?.name ?? 'Staff'}, ${roleName(auth.role)}',
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: quiet,
                      ),
                    ],
                  ),
                ),
                const NotificationBellAction(),
              ],
            ),
            const SizedBox(height: 18),
            if (auth.hasCap('view_sales'))
              InkWell(
                onTap: () => widget.onNavigateTab(2),
                borderRadius: StaffTheme.controlRadius,
                child: Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 4),
                  child: Row(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text("Today's revenue", style: quiet),
                            FittedBox(fit: BoxFit.scaleDown, child: Text(money(revenue ?? 0), style: big)),
                          ],
                        ),
                      ),
                      const SizedBox(width: 12),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          Text('$orders', style: sans(26, weight: FontWeight.w800, color: Colors.white, height: 1.15)),
                          Text(orders == 1 ? 'order' : 'orders', style: quiet),
                        ],
                      ),
                    ],
                  ),
                ),
              )
            else
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 4),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [Text("Today's orders", style: quiet), Text('$orders', style: big)],
                ),
              ),
            const SizedBox(height: 14),
            Material(
              color: StaffTheme.pineDark,
              borderRadius: BorderRadius.circular(24),
              child: Padding(
                padding: const EdgeInsets.fromLTRB(6, 12, 6, 12),
                child: Row(
                  children: [
                    for (final (count, label, state, filter) in [
                      (pending, 'New', heat(pending, BurnerHeat.hot), 'pending'),
                      (kitchen, 'In kitchen', heat(kitchen), 'kitchen'),
                      (onTheWay, 'On the way', heat(onTheWay), 'dispatched'),
                      (_count('delivered_today'), 'Delivered', BurnerHeat.off, 'delivered'),
                    ])
                      Expanded(
                        child: Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 2),
                          child: Burner(
                            count: count,
                            label: label,
                            heat: state,
                            onTap: () => widget.onNavigateOrders(filter),
                          ),
                        ),
                      ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _acceptingRow(StaffAuthProvider auth) {
    final hours = friendlyHours((_dashboard?['operating_hours'] ?? auth.user?.operatingHours)?.toString());
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 4),
      child: MergeSemantics(
        child: Row(
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    _accepting ? 'Accepting orders' : 'Closed for orders',
                    style: sans(16, weight: FontWeight.w700, color: _accepting ? StaffTheme.ink : StaffTheme.danger),
                  ),
                  Text(hours, style: sans(13, color: StaffTheme.textSecondary)),
                ],
              ),
            ),
            Switch(value: _accepting, onChanged: _toggleAccepting),
          ],
        ),
      ),
    );
  }

  Widget _quickActions(StaffAuthProvider auth) {
    final actions = [
      (Icons.fingerprint_rounded, 'Attendance', () => _push(const AttendanceScreen())),
      if (auth.hasCap('create_order')) (Icons.add_rounded, 'New order', () => _push(const NewOrderScreen())),
      if (auth.hasCap('manage_tables')) (Icons.table_restaurant_outlined, 'Tables', () => _push(const WaiterPanel())),
      if (auth.hasCap('view_inventory')) (Icons.inventory_2_outlined, 'Stock', () => _push(const InventoryScreen())),
      if (auth.role == 'rider') (Icons.my_location_rounded, 'Share location', _shareRiderGps),
    ];
    return Row(
      children: [
        for (final (i, (icon, label, onTap)) in actions.indexed)
          Expanded(
            child: Padding(
              padding: EdgeInsets.only(left: i == 0 ? 0 : 8),
              child: Material(
                color: StaffTheme.surface,
                borderRadius: BorderRadius.circular(18),
                clipBehavior: Clip.antiAlias,
                child: InkWell(
                  onTap: onTap,
                  child: Padding(
                    padding: const EdgeInsets.fromLTRB(4, 15, 4, 12),
                    child: Column(
                      children: [
                        Icon(icon, color: StaffTheme.deepGreen, size: 25),
                        const SizedBox(height: 7),
                        FittedBox(fit: BoxFit.scaleDown, child: Text(label, style: sans(13, weight: FontWeight.w600))),
                      ],
                    ),
                  ),
                ),
              ),
            ),
          ),
      ],
    );
  }

  Widget _orderRow(StaffOrder o) {
    final items = o.items.fold<int>(0, (sum, i) => sum + i.quantity);
    final finished = const {'delivered', 'served', 'cancelled'}.contains(o.status);
    return InkWell(
      onTap: () => widget.onNavigateOrders(switch (o.status) {
        'accepted' || 'preparing' || 'ready' => 'kitchen',
        'served' => 'delivered',
        final s => s,
      }),
      child: Padding(
        padding: const EdgeInsets.symmetric(vertical: 13),
        child: Row(
          children: [
            SizedBox(
              width: 66,
              child: Align(
                alignment: Alignment.centerLeft,
                child: finished
                    ? Icon(
                        o.status == 'cancelled' ? Icons.cancel_outlined : Icons.check_circle_outline_rounded,
                        color: StaffTheme.statusColor(o.status),
                      )
                    : AgeBadge(o),
              ),
            ),
            const SizedBox(width: 8),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    orderTitle(o),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: sans(15, weight: FontWeight.w700),
                  ),
                  Text(
                    '${sentence(o.orderType)}, $items ${items == 1 ? 'item' : 'items'}',
                    style: sans(13, color: StaffTheme.textSecondary),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(money(o.total), style: sans(15, weight: FontWeight.w700)),
                Text(
                  orderStatusName(o.status),
                  style: sans(13, weight: FontWeight.w600, color: StaffTheme.statusColor(o.status)),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
