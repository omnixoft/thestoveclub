import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:provider/provider.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';
import '../shared/attendance_screen.dart';
import '../shared/inventory_screen.dart';
import '../waiter/waiter_panel.dart';

class DashboardTab extends StatefulWidget {
  final void Function(int tabIndex) onNavigateTab;
  final void Function([String? filter]) onNavigateOrders;

  const DashboardTab({
    super.key,
    required this.onNavigateTab,
    required this.onNavigateOrders,
  });

  @override
  State<DashboardTab> createState() => _DashboardTabState();
}

class _DashboardTabState extends State<DashboardTab> {
  Map<String, dynamic>? _dashboard;
  List<StaffOrder> _recentOrders = [];
  bool _loading = true;
  bool _accepting = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final results = await Future.wait([
        StaffApiService.instance.getDashboard(),
        StaffApiService.instance.getOrders(),
      ]);
      if (mounted) {
        final dash = results[0] as Map<String, dynamic>;
        setState(() {
          _dashboard = dash;
          _accepting = dash['is_accepting_orders'] != false;
          _recentOrders = (results[1] as List<StaffOrder>).take(5).toList();
        });
      }
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _toggleAccepting(bool value) async {
    final auth = context.read<StaffAuthProvider>();
    if (!auth.hasCap('toggle_branch')) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Only managers can change store status')),
      );
      return;
    }
    setState(() => _accepting = value);
    try {
      await StaffApiService.instance.toggleBranchAvailability(!value);
      await auth.loadSession();
    } catch (e) {
      if (mounted) {
        setState(() => _accepting = !value);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e))),
        );
      }
    }
  }

  Future<void> _shareRiderGps() async {
    try {
      var perm = await Geolocator.checkPermission();
      if (perm == LocationPermission.denied) perm = await Geolocator.requestPermission();
      if (perm == LocationPermission.denied || perm == LocationPermission.deniedForever) return;
      final pos = await Geolocator.getCurrentPosition();
      await StaffApiService.instance.updateRiderLocation(pos.latitude, pos.longitude, isOnline: true);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Rider GPS updated')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(StaffApiService.instance.extractError(e))));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final user = auth.user;
    final revenue = (_dashboard?['sales_today'] as num?)?.toDouble() ?? 0;
    final ordersToday = (_dashboard?['orders_today'] as num?)?.toInt() ?? 0;
    final pending = (_dashboard?['pending'] as num?)?.toInt() ?? 0;
    final inKitchen = (_dashboard?['in_kitchen'] as num?)?.toInt() ?? 0;
    final onWay = (_dashboard?['dispatched'] as num?)?.toInt() ?? 0;
    final delivered = (_dashboard?['delivered_today'] as num?)?.toInt() ?? 0;
    final hours = (_dashboard?['operating_hours'] ?? user?.operatingHours ?? 'Hours not set').toString();

    return RefreshIndicator(
      onRefresh: _load,
      child: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                // Dark hero banner card matching video UI in Stove Club theme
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
                        child: Image.asset('assets/logo.jpg', width: 64, height: 42, fit: BoxFit.contain),
                      ),
                      const SizedBox(width: 14),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              user?.branchName ?? user?.restaurantName ?? 'The Stove Club',
                              style: const TextStyle(color: Colors.white, fontSize: 17, fontWeight: FontWeight.w800),
                            ),
                            const SizedBox(height: 3),
                            Text(
                              hours,
                              style: const TextStyle(color: Colors.white70, fontSize: 12),
                            ),
                          ],
                        ),
                      ),
                      Column(
                        children: [
                          Switch(
                            value: _accepting,
                            activeThumbColor: Colors.white,
                            activeTrackColor: StaffTheme.gold,
                            onChanged: _toggleAccepting,
                          ),
                          Text(
                            _accepting ? 'ACCEPTING' : 'CLOSED',
                            style: TextStyle(
                              color: _accepting ? StaffTheme.gold : Colors.redAccent,
                              fontSize: 10,
                              fontWeight: FontWeight.w800,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 20),
                const Text(
                  "Today's Business Overview",
                  style: TextStyle(fontSize: 17, fontWeight: FontWeight.w800, color: StaffTheme.ink),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: _bigStatCard(
                        title: "Today's Revenue",
                        value: '${StaffConfig.currency} ${revenue.toStringAsFixed(0)}',
                        subtitle: 'View full reports →',
                        icon: Icons.payments_outlined,
                        iconBg: StaffTheme.deepGreen.withValues(alpha: 0.12),
                        iconColor: StaffTheme.deepGreen,
                        onTap: () => widget.onNavigateTab(2),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: _bigStatCard(
                        title: "Today's Orders",
                        value: '$ordersToday',
                        subtitle: 'Total received',
                        icon: Icons.shopping_bag_outlined,
                        iconBg: StaffTheme.gold.withValues(alpha: 0.16),
                        iconColor: StaffTheme.gold,
                        onTap: () => widget.onNavigateOrders('all'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: _miniStatusCard(
                        count: pending,
                        label: 'Pending\nOrders',
                        icon: Icons.assignment_late_outlined,
                        iconBg: const Color(0xFFFFF3E0),
                        iconColor: StaffTheme.warning,
                        onTap: () => widget.onNavigateOrders('pending'),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: _miniStatusCard(
                        count: inKitchen,
                        label: 'In Kitchen',
                        icon: Icons.soup_kitchen_outlined,
                        iconBg: const Color(0xFFE0F2FE),
                        iconColor: const Color(0xFF0284C7),
                        onTap: () => widget.onNavigateOrders('kitchen'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: _miniStatusCard(
                        count: onWay,
                        label: 'On the Way',
                        icon: Icons.delivery_dining_outlined,
                        iconBg: StaffTheme.sage,
                        iconColor: StaffTheme.deepGreen,
                        onTap: () => widget.onNavigateOrders('dispatched'),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: _miniStatusCard(
                        count: delivered,
                        label: 'Delivered',
                        icon: Icons.check_circle_outline,
                        iconBg: const Color(0xFFDCFCE7),
                        iconColor: const Color(0xFF15803D),
                        onTap: () => widget.onNavigateOrders('delivered'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                // Role quick actions (Attendance, Inventory, Tables, Rider GPS)
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: [
                    ActionChip(
                      avatar: const Icon(Icons.fingerprint, size: 18, color: StaffTheme.ink),
                      label: const Text('Attendance Check-In'),
                      backgroundColor: StaffTheme.surface,
                      onPressed: () => Navigator.push(
                        context,
                        MaterialPageRoute(builder: (_) => Scaffold(appBar: AppBar(title: const Text('Attendance')), body: const AttendanceScreen())),
                      ),
                    ),
                    if (auth.hasCap('view_inventory'))
                      ActionChip(
                        avatar: const Icon(Icons.inventory_2_outlined, size: 18, color: StaffTheme.ink),
                        label: const Text('Inventory & Stock'),
                        backgroundColor: StaffTheme.surface,
                        onPressed: () => Navigator.push(
                          context,
                          MaterialPageRoute(builder: (_) => Scaffold(appBar: AppBar(title: const Text('Inventory')), body: const InventoryScreen())),
                        ),
                      ),
                    if (auth.hasCap('manage_tables'))
                      ActionChip(
                        avatar: const Icon(Icons.table_restaurant_outlined, size: 18, color: StaffTheme.ink),
                        label: const Text('Tables'),
                        backgroundColor: StaffTheme.surface,
                        onPressed: () => Navigator.push(
                          context,
                          MaterialPageRoute(builder: (_) => Scaffold(appBar: AppBar(title: const Text('Tables')), body: const WaiterPanel())),
                        ),
                      ),
                    if (auth.role == 'rider')
                      ActionChip(
                        avatar: const Icon(Icons.my_location, size: 18, color: StaffTheme.deepGreen),
                        label: const Text('Update GPS'),
                        backgroundColor: StaffTheme.surface,
                        onPressed: _shareRiderGps,
                      ),
                  ],
                ),
                const SizedBox(height: 20),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      'Recent Incoming Orders',
                      style: TextStyle(fontSize: 17, fontWeight: FontWeight.w800, color: StaffTheme.ink),
                    ),
                    TextButton(
                      onPressed: () => widget.onNavigateOrders('all'),
                      child: const Text('View All Orders', style: TextStyle(color: StaffTheme.deepGreen, fontWeight: FontWeight.w700)),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                if (_recentOrders.isEmpty)
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 28),
                    child: Center(
                      child: Text('No orders found today', style: TextStyle(color: StaffTheme.textSecondary, fontSize: 14)),
                    ),
                  )
                else
                  ..._recentOrders.map((o) => StaffOrderCard(order: o)),
              ],
            ),
    );
  }

  Widget _bigStatCard({
    required String title,
    required String value,
    required String subtitle,
    required IconData icon,
    required Color iconBg,
    required Color iconColor,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(16),
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: StaffTheme.surface,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: StaffTheme.border),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(child: Text(title, style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary))),
                Container(
                  padding: const EdgeInsets.all(7),
                  decoration: BoxDecoration(color: iconBg, borderRadius: BorderRadius.circular(10)),
                  child: Icon(icon, size: 18, color: iconColor),
                ),
              ],
            ),
            const SizedBox(height: 10),
            Text(value, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w900, color: StaffTheme.ink)),
            const SizedBox(height: 6),
            Text(subtitle, style: const TextStyle(fontSize: 11, color: StaffTheme.textSecondary)),
          ],
        ),
      ),
    );
  }

  Widget _miniStatusCard({
    required int count,
    required String label,
    required IconData icon,
    required Color iconBg,
    required Color iconColor,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(16),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
        decoration: BoxDecoration(
          color: StaffTheme.surface,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: StaffTheme.border),
        ),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(10),
              decoration: BoxDecoration(color: iconBg, borderRadius: BorderRadius.circular(12)),
              child: Icon(icon, size: 22, color: iconColor),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('$count', style: const TextStyle(fontSize: 19, fontWeight: FontWeight.w900, color: StaffTheme.ink)),
                  Text(label, style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary, height: 1.2)),
                ],
              ),
            ),
            const Icon(Icons.chevron_right, color: StaffTheme.textSecondary, size: 18),
          ],
        ),
      ),
    );
  }
}
