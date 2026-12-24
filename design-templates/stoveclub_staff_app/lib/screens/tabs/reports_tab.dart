import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class ReportsTab extends StatefulWidget {
  const ReportsTab({super.key});

  @override
  State<ReportsTab> createState() => _ReportsTabState();
}

class _ReportsTabState extends State<ReportsTab> {
  String _period = 'today';
  Map<String, dynamic>? _report;
  bool _loading = true;
  String? _error;

  static const _periods = [('today', 'Today'), ('yesterday', 'Yesterday'), ('7days', '7 days'), ('month', 'Month')];
  static const _periodNames = {
    'today': 'today',
    'yesterday': 'yesterday',
    '7days': 'last 7 days',
    'month': 'this month',
  };

  bool get _allowed => context.read<StaffAuthProvider>().hasCap('view_sales');

  @override
  void initState() {
    super.initState();
    if (_allowed) _load();
  }

  Future<void> _load() async {
    final period = _period;
    try {
      final data = await StaffApiService.instance.getReports(period: period);
      if (!mounted || period != _period) return;
      setState(() {
        _report = data;
        _error = null;
        _loading = false;
      });
    } catch (e) {
      if (!mounted || period != _period) return;
      setState(() {
        _error = StaffApiService.instance.extractError(e);
        _loading = false;
      });
    }
  }

  num _n(String key) => _report?[key] as num? ?? 0;

  Future<void> _share() async {
    await Clipboard.setData(
      ClipboardData(
        text: 'The Stove Club, ${_periodNames[_period]}: sales ${money(_n('total_revenue'))}, '
            '${_n('successful_orders')} of ${_n('total_orders')} orders completed, '
            'average order ${money(_n('avg_order_value'))}',
      ),
    );
    if (mounted) showMessage(context, 'Report copied. Paste it in any chat to share.');
  }

  @override
  Widget build(BuildContext context) {
    if (!_allowed) {
      return const Column(
        children: [
          TabHeader('Reports'),
          Expanded(
            child: EmptyState(
              icon: Icons.bar_chart_rounded,
              title: 'Reports are for managers and cashiers',
              body: 'Ask your manager if you need sales figures.',
            ),
          ),
        ],
      );
    }
    final ready = !_loading && _error == null;
    return Column(
      children: [
        TabHeader(
          'Reports',
          actions: [RoundButton(icon: Icons.ios_share_rounded, tooltip: 'Copy report', onPressed: ready ? _share : null)],
        ),
        SegmentBar<String>(
          items: _periods,
          selected: _period,
          onSelected: (v) {
            setState(() {
              _period = v;
              _loading = true;
            });
            _load();
          },
        ),
        Expanded(
          child: RefreshIndicator(
            onRefresh: _load,
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _error != null
                    ? EmptyState(
                        icon: Icons.cloud_off_rounded,
                        title: 'Report did not load',
                        body: _error!,
                        action: OutlinedButton(onPressed: _load, child: const Text('Try again')),
                      )
                    : ListView(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.fromLTRB(18, 14, 18, 18),
                        children: [_sales(), const SizedBox(height: 12), _results(), const SizedBox(height: 12), _payments()],
                      ),
          ),
        ),
      ],
    );
  }

  Widget _sales() {
    final quiet = sans(14, color: StaffTheme.mint);
    return Panel(
      color: StaffTheme.pine,
      padding: const EdgeInsets.fromLTRB(22, 18, 22, 20),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('Total sales', style: quiet),
          FittedBox(
            fit: BoxFit.scaleDown,
            child: Text(
              money(_n('total_revenue')),
              style: sans(40, weight: FontWeight.w800, color: Colors.white, spacing: -1.2, height: 1.2),
            ),
          ),
          const SizedBox(height: 6),
          Text.rich(
            TextSpan(
              text: 'Average order ',
              style: quiet,
              children: [
                TextSpan(
                  text: money(_n('avg_order_value')),
                  style: sans(14, weight: FontWeight.w700, color: StaffTheme.gold),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _results() {
    final total = _n('total_orders').toInt();
    final parts = [
      ('Completed', _n('successful_orders').toInt(), StaffTheme.deepGreen),
      ('Active', _n('active_orders').toInt(), StaffTheme.gold),
      ('Cancelled', _n('cancelled_orders').toInt(), StaffTheme.danger),
    ];
    return Panel(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text('$total ${total == 1 ? 'order' : 'orders'}', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 12),
          SizedBox(
            height: 22,
            child: Row(
              children: [
                if (total == 0) Expanded(child: _bar(StaffTheme.sage)),
                for (final (_, count, color) in parts)
                  if (count > 0) Expanded(flex: count, child: _bar(color)),
              ],
            ),
          ),
          const SizedBox(height: 10),
          for (final (label, count, color) in parts)
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 4),
              child: Row(
                children: [
                  Container(
                    width: 11,
                    height: 11,
                    decoration: BoxDecoration(color: color, borderRadius: BorderRadius.circular(4)),
                  ),
                  const SizedBox(width: 9),
                  Expanded(child: Text(label)),
                  Text('$count', style: sans(15, weight: FontWeight.w700)),
                  SizedBox(
                    width: 52,
                    child: Text(
                      total == 0 ? '0%' : '${(count * 100 / total).round()}%',
                      textAlign: TextAlign.end,
                      style: sans(13, color: StaffTheme.textSecondary),
                    ),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }

  Widget _bar(Color color) => Container(
        margin: const EdgeInsets.symmetric(horizontal: 1.5),
        decoration: BoxDecoration(color: color, borderRadius: BorderRadius.circular(6)),
      );

  Widget _payments() {
    final rows = _report?['payment_breakdown'] as List? ?? [];
    final total = rows.fold<num>(0, (sum, r) => sum + (r['amount'] as num));
    return Panel(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text('How customers paid', style: Theme.of(context).textTheme.titleLarge),
          if (rows.isEmpty)
            Padding(
              padding: const EdgeInsets.only(top: 8),
              child: Text('No orders in this period.', style: sans(15, color: StaffTheme.textSecondary)),
            ),
          for (final r in rows)
            Padding(
              padding: const EdgeInsets.only(top: 14),
              child: Column(
                children: [
                  Row(
                    children: [
                      Icon(
                        r['method'] == 'Cash' ? Icons.payments_outlined : Icons.credit_card_rounded,
                        size: 21,
                        color: StaffTheme.deepGreen,
                      ),
                      const SizedBox(width: 9),
                      Expanded(
                        child: Text.rich(
                          TextSpan(
                            text: r['method'].toString(),
                            children: [
                              TextSpan(text: '  ${r['count']}', style: sans(13, color: StaffTheme.textSecondary)),
                            ],
                          ),
                        ),
                      ),
                      Text(money(r['amount'] as num), style: sans(15, weight: FontWeight.w700)),
                    ],
                  ),
                  const SizedBox(height: 7),
                  LinearProgressIndicator(
                    value: total == 0 ? 0 : (r['amount'] as num) / total,
                    minHeight: 7,
                    borderRadius: BorderRadius.circular(4),
                    color: StaffTheme.gold,
                    backgroundColor: StaffTheme.border,
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }
}
