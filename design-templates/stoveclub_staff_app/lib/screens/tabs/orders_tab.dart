import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/auto_refresh.dart';
import '../../widgets/staff_common_widgets.dart';
import '../shared/new_order_screen.dart';

class OrdersTab extends StatefulWidget {
  final String? initialFilter;

  const OrdersTab({super.key, this.initialFilter});

  @override
  State<OrdersTab> createState() => _OrdersTabState();
}

class _OrdersTabState extends State<OrdersTab> with AutoRefresh {
  List<StaffOrder> _orders = [];
  bool _loading = true;
  String _search = '';
  late String _filter = widget.initialFilter ?? 'all';
  DateTime? _date;

  /// Order being updated, so its buttons cannot be pressed twice.
  int? _busyId;

  @override
  void initState() {
    super.initState();
    _load();
    startAutoRefresh();
  }

  @override
  Future<void> refresh() => _busyId == null ? _load(silent: true) : Future.value();

  Future<void> _load({bool silent = false}) async {
    final date = _date;
    try {
      final list = await StaffApiService.instance.getOrders(
        status: 'pending,accepted,preparing,ready,dispatched,delivered,served,cancelled',
        date: date == null ? null : DateFormat('yyyy-MM-dd').format(date),
      );
      if (mounted && date == _date) setState(() => _orders = list);
    } catch (e) {
      if (mounted && !silent) showError(context, e);
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  bool _matches(StaffOrder o, String filter) => switch (filter) {
        'pending' => o.status == 'pending',
        'kitchen' => o.status == 'accepted' || o.status == 'preparing' || o.status == 'ready',
        'dispatched' => o.status == 'dispatched',
        'delivered' => o.status == 'delivered' || o.status == 'served',
        'cancelled' => o.status == 'cancelled',
        'unpaid' => o.status == 'served' && o.paymentStatus == 'unpaid',
        _ => true,
      };

  int _count(String filter) => _orders.where((o) => _matches(o, filter)).length;

  List<StaffOrder> get _shown {
    final q = _search.trim().toLowerCase();
    return _orders.where((o) {
      if (!_matches(o, _filter)) return false;
      return [o.orderId, o.customerName, o.customerPhone, o.tableName].any((v) => (v ?? '').toLowerCase().contains(q));
    }).toList();
  }

  void _setDate(DateTime? date) {
    setState(() {
      _date = date;
      _loading = true;
    });
    _load();
  }

  Future<void> _pickDate() async {
    final now = DateTime.now();
    final picked = await showDatePicker(
      context: context,
      initialDate: _date ?? now,
      firstDate: DateTime(now.year - 2),
      lastDate: now,
    );
    if (picked != null && mounted) _setDate(picked);
  }

  Future<void> _run(StaffOrder order, Future<void> Function() action, String done) async {
    if (_busyId != null) return;
    setState(() => _busyId = order.id);
    try {
      await action();
      await _load();
      if (mounted) showMessage(context, done);
    } catch (e) {
      if (mounted) showError(context, e);
    } finally {
      if (mounted) setState(() => _busyId = null);
    }
  }

  Future<void> _setStatus(StaffOrder o, String status, String done) =>
      _run(o, () => StaffApiService.instance.updateOrderStatus(o.id, status), done);

  Future<void> _decline(StaffOrder o) async {
    final yes = await confirmAction(
      context,
      title: 'Decline this order?',
      body: '${orderTitle(o)} (${o.orderId}) will be cancelled. This cannot be undone.',
      action: 'Decline order',
    );
    if (yes && mounted) await _setStatus(o, 'cancelled', 'Order declined');
  }

  Future<void> _assignRider(StaffOrder order) async {
    final List<RiderInfo> riders;
    try {
      riders = await StaffApiService.instance.getRiders(availableOnly: true);
    } catch (e) {
      if (mounted) showError(context, e);
      return;
    }
    if (!mounted) return;
    final rider = await showModalBottomSheet<RiderInfo>(
      context: context,
      isScrollControlled: true,
      builder: (ctx) => SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.fromLTRB(22, 0, 22, 18),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            mainAxisSize: MainAxisSize.min,
            children: [
              Text('Who is taking ${order.orderId}?', style: sans(20, weight: FontWeight.w700)),
              const SizedBox(height: 8),
              if (riders.isEmpty)
                Padding(
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  child: Text(
                    'No rider is free right now. A rider has to check in first.',
                    style: sans(15, color: StaffTheme.textSecondary),
                  ),
                ),
              for (final r in riders)
                InfoRow(
                  icon: Icons.delivery_dining_rounded,
                  title: r.name,
                  subtitle: r.phone ?? 'Free now',
                  onTap: () => Navigator.pop(ctx, r),
                ),
            ],
          ),
        ),
      ),
    );
    if (rider != null && mounted) {
      await _run(order, () => StaffApiService.instance.assignRider(order.id, rider.id), 'Assigned to ${rider.name}');
    }
  }

  Future<void> _collect(StaffOrder order) async {
    final method = await showModalBottomSheet<String>(
      context: context,
      builder: (ctx) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(22, 0, 22, 18),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            mainAxisSize: MainAxisSize.min,
            children: [
              Text('Collect ${money(order.total)}', style: sans(20, weight: FontWeight.w700)),
              const SizedBox(height: 8),
              for (final (icon, label, value) in const [
                (Icons.payments_outlined, 'Cash', 'cash'),
                (Icons.credit_card_rounded, 'Card', 'card'),
                (Icons.phone_android_rounded, 'Online transfer', 'online'),
              ])
                InfoRow(icon: icon, title: label, onTap: () => Navigator.pop(ctx, value)),
            ],
          ),
        ),
      ),
    );
    if (method != null && mounted) {
      await _run(order, () => StaffApiService.instance.collectPayment(order.id, method: method), 'Payment collected');
    }
  }

  Future<void> _newOrder() async {
    final placed = await Navigator.push(context, MaterialPageRoute<bool>(builder: (_) => const NewOrderScreen()));
    if (placed == true && mounted) await _load();
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<StaffAuthProvider>();
    final orders = _shown;

    return Column(
      children: [
        TabHeader(
          'Orders',
          actions: [
            RoundButton(icon: Icons.calendar_today_rounded, tooltip: 'Pick a date', onPressed: _pickDate),
            if (auth.hasCap('create_order'))
              RoundButton(
                icon: Icons.add_rounded,
                tooltip: 'New order',
                background: StaffTheme.gold,
                onPressed: _newOrder,
              ),
          ],
        ),
        SearchBox(hint: 'Order number, name or phone', onChanged: (v) => setState(() => _search = v)),
        FilterPills<String>(
          items: [
            ('all', 'All', _count('all')),
            ('pending', 'New', _count('pending')),
            ('unpaid', 'Unpaid bills', _count('unpaid')),
            ('kitchen', 'In kitchen', _count('kitchen')),
            ('dispatched', 'On the way', _count('dispatched')),
            ('delivered', 'Delivered', _count('delivered')),
            ('cancelled', 'Cancelled', _count('cancelled')),
          ],
          selected: _filter,
          onSelected: (v) => setState(() => _filter = v),
        ),
        if (_date != null)
          Padding(
            padding: const EdgeInsets.fromLTRB(22, 0, 10, 4),
            child: Row(
              children: [
                Expanded(
                  child: Text(
                    'Orders from ${DateFormat('d MMMM yyyy').format(_date!)}',
                    style: sans(14, weight: FontWeight.w600),
                  ),
                ),
                TextButton(onPressed: () => _setDate(null), child: const Text('Clear date')),
              ],
            ),
          ),
        Expanded(
          child: RefreshIndicator(
            onRefresh: _load,
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : orders.isEmpty
                    ? EmptyState(
                        icon: Icons.receipt_long_outlined,
                        title: 'No orders here',
                        body: _search.trim().isEmpty
                            ? 'New orders will show up in this list. Pull down to refresh.'
                            : 'Check the order number, name or phone.',
                        action: OutlinedButton(onPressed: _load, child: const Text('Refresh')),
                      )
                    : ListView.builder(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.fromLTRB(18, 0, 18, 12),
                        itemCount: orders.length,
                        itemBuilder: (_, i) => _card(orders[i], auth),
                      ),
          ),
        ),
      ],
    );
  }

  Widget _card(StaffOrder o, StaffAuthProvider auth) {
    final idle = _busyId == null;
    final green = ElevatedButton.styleFrom(backgroundColor: StaffTheme.pine, foregroundColor: Colors.white);
    Widget next(String label, VoidCallback onPressed, {bool gold = false}) =>
        ElevatedButton(style: gold ? null : green, onPressed: idle ? onPressed : null, child: Text(label));

    final kitchen = auth.hasCap('kitchen_queue') || auth.isManager;
    final actions = <Widget>[
      if (o.status == 'pending' && (auth.hasCap('accept_orders') || auth.isManager)) ...[
        TextButton(
          style: TextButton.styleFrom(foregroundColor: StaffTheme.danger),
          onPressed: idle ? () => _decline(o) : null,
          child: const Text('Decline'),
        ),
        next('Accept', () => _setStatus(o, 'accepted', 'Order accepted'), gold: true),
      ],
      if (o.status == 'accepted' && kitchen) next('Start cooking', () => _setStatus(o, 'preparing', 'Cooking started')),
      if (o.status == 'preparing' && kitchen) next('Mark ready', () => _setStatus(o, 'ready', 'Order is ready')),
      if (o.status == 'ready' && o.orderType == 'delivery' && auth.hasCap('assign_rider'))
        next('Assign rider', () => _assignRider(o)),
      if (o.status == 'ready' && o.orderType == 'dine_in' && (auth.hasCap('mark_served') || auth.isManager))
        next('Mark served', () => _setStatus(o, 'served', 'Order served')),
      if (o.status == 'ready' && {'takeaway', 'pickup'}.contains(o.orderType) && (auth.hasCap('accept_orders') || auth.isManager))
        next('Hand over', () => _setStatus(o, 'delivered', 'Order handed over')),
      if (o.status == 'dispatched' && (auth.hasCap('mark_delivered') || auth.isManager))
        next('Mark delivered', () => _setStatus(o, 'delivered', 'Order delivered')),
    ];
    // Not on a brand new order: that one has to be accepted or declined first.
    final canCollect = o.paymentStatus == 'unpaid' &&
        !const {'pending', 'cancelled'}.contains(o.status) &&
        auth.hasCap('collect_payment');

    return StaffOrderCard(
      order: o,
      actions: actions,
      footer: canCollect
          ? OutlinedButton(
              onPressed: idle ? () => _collect(o) : null,
              child: const Text('Collect payment'),
            )
          : null,
    );
  }
}
