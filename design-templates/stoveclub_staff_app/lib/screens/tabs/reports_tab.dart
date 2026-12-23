import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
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

  static const _periods = [
    ('today', 'Today'),
    ('yesterday', 'Yesterday'),
    ('7days', 'Last 7 Days'),
    ('month', 'This Month'),
  ];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final data = await StaffApiService.instance.getReports(period: _period);
      if (mounted) setState(() => _report = data);
    } catch (e) {
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final revenue = (_report?['total_revenue'] as num?)?.toDouble() ?? 0;
    final totalOrders = (_report?['total_orders'] as num?)?.toInt() ?? 0;
    final successful = (_report?['successful_orders'] as num?)?.toInt() ?? 0;
    final cancelled = (_report?['cancelled_orders'] as num?)?.toInt() ?? 0;
    final active = (_report?['active_orders'] as num?)?.toInt() ?? 0;
    final avg = (_report?['avg_order_value'] as num?)?.toDouble() ?? 0;
    final fulfilment = (_report?['fulfilment_rate'] as num?)?.toDouble() ?? 0;
    final cancelRate = (_report?['cancellation_rate'] as num?)?.toDouble() ?? 0;
    final breakdown = (_report?['payment_breakdown'] as List<dynamic>? ?? []);

    return Column(
      children: [
        SizedBox(
          height: 54,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            itemCount: _periods.length,
            separatorBuilder: (_, _) => const SizedBox(width: 8),
            itemBuilder: (_, i) {
              final (key, label) = _periods[i];
              final selected = _period == key;
              return ChoiceChip(
                label: Text(label),
                selected: selected,
                selectedColor: StaffTheme.ink,
                backgroundColor: StaffTheme.surface,
                labelStyle: TextStyle(color: selected ? Colors.white : StaffTheme.ink, fontWeight: FontWeight.w700, fontSize: 12),
                checkmarkColor: StaffTheme.gold,
                shape: RoundedRectangleBorder(borderRadius: StaffTheme.radius),
                onSelected: (_) {
                  setState(() => _period = key);
                  _load();
                },
              );
            },
          ),
        ),
        Expanded(
          child: RefreshIndicator(
            onRefresh: _load,
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _error != null
                    ? Center(child: Text(_error!, style: const TextStyle(color: StaffTheme.danger)))
                    : ListView(
                        padding: const EdgeInsets.all(16),
                        children: [
                          Container(
                            padding: const EdgeInsets.all(18),
                            decoration: BoxDecoration(
                              color: StaffTheme.ink,
                              border: Border.all(color: StaffTheme.goldLine),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    const Text('TOTAL SALES REVENUE', style: TextStyle(color: Colors.white70, fontSize: 11, fontWeight: FontWeight.w700, letterSpacing: 0.8)),
                                    Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                      decoration: BoxDecoration(
                                        color: StaffTheme.deepGreen.withValues(alpha: 0.6),
                                        borderRadius: StaffTheme.radius,
                                      ),
                                      child: Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          const Icon(Icons.check_circle, color: StaffTheme.gold, size: 14),
                                          const SizedBox(width: 4),
                                          Text('${fulfilment.toStringAsFixed(1)}% Completed', style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.w700)),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                                const SizedBox(height: 10),
                                Text('${StaffConfig.currency} ${revenue.toStringAsFixed(0)}', style: const TextStyle(color: StaffTheme.gold, fontSize: 28, fontWeight: FontWeight.w900)),
                                const Divider(color: Colors.white24, height: 26),
                                Row(
                                  children: [
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text('Delivered Orders', style: TextStyle(color: Colors.white60, fontSize: 11)),
                                          const SizedBox(height: 3),
                                          Text('$successful of $totalOrders', style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w800, fontSize: 14)),
                                        ],
                                      ),
                                    ),
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text('Avg Order Value', style: TextStyle(color: Colors.white60, fontSize: 11)),
                                          const SizedBox(height: 3),
                                          Text('${StaffConfig.currency} ${avg.toStringAsFixed(0)}', style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w800, fontSize: 14)),
                                        ],
                                      ),
                                    ),
                                    ElevatedButton.icon(
                                      style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.gold, foregroundColor: StaffTheme.ink),
                                      onPressed: () {
                                        Clipboard.setData(ClipboardData(text: 'The Stove Club ($_period): Revenue ${StaffConfig.currency} ${revenue.toStringAsFixed(0)}, Orders $successful/$totalOrders'));
                                        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Report summary copied')));
                                      },
                                      icon: const Icon(Icons.share, size: 16),
                                      label: const Text('Share'),
                                    ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(height: 14),
                          Row(
                            children: [
                              Expanded(child: _kpiCard(Icons.receipt_long_outlined, StaffTheme.gold.withValues(alpha: 0.16), StaffTheme.gold, '$totalOrders', 'Total Orders', '$active currently in progress')),
                              const SizedBox(width: 12),
                              Expanded(child: _kpiCard(Icons.check_circle_outline, StaffTheme.sage, StaffTheme.deepGreen, '$successful', 'Successful Orders', '${fulfilment.toStringAsFixed(0)}% fulfilment rate')),
                            ],
                          ),
                          const SizedBox(height: 12),
                          Row(
                            children: [
                              Expanded(child: _kpiCard(Icons.cancel_outlined, StaffTheme.danger.withValues(alpha: 0.1), StaffTheme.danger, '$cancelled', 'Cancelled Orders', '${cancelRate.toStringAsFixed(1)}% cancellation rate')),
                              const SizedBox(width: 12),
                              Expanded(child: _kpiCard(Icons.soup_kitchen_outlined, StaffTheme.warning.withValues(alpha: 0.12), StaffTheme.warning, '$active', 'Active Orders', 'Kitchen & dispatched')),
                            ],
                          ),
                          const SizedBox(height: 18),
                          const SectionTitle('Payment Mode Breakdown'),
                          const SizedBox(height: 10),
                          if (breakdown.isEmpty)
                            const Card(child: Padding(padding: EdgeInsets.all(16), child: Text('No payment records for this period.')))
                          else
                            ...breakdown.map((b) => Card(
                                  child: ListTile(
                                    leading: const Icon(Icons.payments_outlined, color: StaffTheme.deepGreen),
                                    title: Text(b['method'].toString(), style: const TextStyle(fontWeight: FontWeight.w800)),
                                    subtitle: Text('${b['count']} orders'),
                                    trailing: Text('${StaffConfig.currency} ${(b['amount'] as num).toStringAsFixed(0)}', style: const TextStyle(fontWeight: FontWeight.w900)),
                                  ),
                                )),
                        ],
                      ),
          ),
        ),
      ],
    );
  }

  Widget _kpiCard(IconData icon, Color bg, Color fg, String value, String title, String sub) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: StaffTheme.surface,
        borderRadius: StaffTheme.radius,
        border: Border.all(color: StaffTheme.border),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(color: bg, borderRadius: StaffTheme.radius),
            child: Icon(icon, size: 18, color: fg),
          ),
          const SizedBox(height: 12),
          Text(value, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w900)),
          const SizedBox(height: 2),
          Text(title, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
          const SizedBox(height: 2),
          Text(sub, style: const TextStyle(color: StaffTheme.textSecondary, fontSize: 11)),
        ],
      ),
    );
  }
}
