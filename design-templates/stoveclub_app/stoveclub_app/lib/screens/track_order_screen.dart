import 'package:flutter/material.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../models/models.dart';
import '../services/api_service.dart';
import '../widgets/app_widgets.dart';

class TrackOrderScreen extends StatefulWidget {
  const TrackOrderScreen({super.key, this.initialOrderId});

  final String? initialOrderId;

  @override
  State<TrackOrderScreen> createState() => _TrackOrderScreenState();
}

class _TrackOrderScreenState extends State<TrackOrderScreen> {
  final _controller = TextEditingController();
  final _api = ApiService();
  Map<String, dynamic>? _order;
  bool _loading = false;
  String? _error;

  static const _steps = ['pending', 'accepted', 'preparing', 'ready', 'dispatched', 'delivered'];

  @override
  void initState() {
    super.initState();
    if (widget.initialOrderId != null) {
      _controller.text = widget.initialOrderId!;
      _track();
    }
  }

  Future<void> _track() async {
    final id = _controller.text.trim();
    if (id.isEmpty) return;

    setState(() {
      _loading = true;
      _error = null;
      _order = null;
    });

    try {
      final data = await _api.trackOrder(id);
      if (mounted) setState(() => _order = data);
    } catch (e) {
      if (mounted) {
        setState(() => _error = e.toString().replaceFirst(RegExp(r'^Exception:\s*'), ''));
      }
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  int _stepIndex(String status) {
    final idx = _steps.indexOf(status);
    return idx >= 0 ? idx : 0;
  }

  String _statusLabel(String status) => switch (status) {
        'pending' => 'Order Received',
        'accepted' => 'Accepted',
        'preparing' => 'Preparing',
        'ready' => 'Ready',
        'dispatched' => 'On the Way',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        _ => status,
      };

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      appBar: AppBar(title: const Text('Order Receipt')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          if (widget.initialOrderId == null) ...[
            TextField(
              controller: _controller,
              decoration: InputDecoration(
                labelText: 'Order ID',
                hintText: 'ORD-XXXXXXXX',
                suffixIcon: IconButton(icon: const Icon(Icons.search), onPressed: _track),
              ),
              onSubmitted: (_) => _track(),
            ),
            const SizedBox(height: 20),
          ],
          if (_loading)
            const Center(
              child: Padding(
                padding: EdgeInsets.all(24),
                child: CircularProgressIndicator(color: AppTheme.primary),
              ),
            ),
          if (_error != null)
            AppEmptyState(
              icon: Icons.error_outline,
              title: 'Order not found',
              subtitle: _error,
              actionLabel: 'Retry',
              onAction: _track,
            ),
          if (_order != null) ...[
            _buildReceipt(),
            const SizedBox(height: 16),
            _buildProgress(),
          ],
        ],
      ),
    );
  }

  Widget _buildReceipt() {
    final order = _order!;
    final status = asString(order['status'], 'pending');
    final items = asList(order['items']).whereType<Map>().map(asMap).toList();

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.fromLTRB(18, 22, 18, 18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: AppTheme.border),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 14, offset: const Offset(0, 4)),
        ],
      ),
      child: Column(
        children: [
          Text(
            asString(order['restaurant_name'], 'THE STOVE CLUB').toUpperCase(),
            textAlign: TextAlign.center,
            style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w900, letterSpacing: 0.6),
          ),
          const SizedBox(height: 4),
          Text(
            '${asString(order['branch_name'], 'Main Branch')} Branch',
            style: const TextStyle(color: AppTheme.textSecondary, fontWeight: FontWeight.w600),
          ),
          const SizedBox(height: 8),
          Text(
            'Order #${asString(order['order_id'])}',
            style: const TextStyle(fontWeight: FontWeight.w800, color: AppTheme.primary),
          ),
          if (order['created_at'] != null)
            Text(
              asString(order['created_at']),
              style: const TextStyle(fontSize: 12, color: AppTheme.textSecondary),
            ),
          const SizedBox(height: 10),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            decoration: BoxDecoration(
              color: AppTheme.primarySoft,
              borderRadius: BorderRadius.circular(20),
            ),
            child: Text(
              _statusLabel(status).toUpperCase(),
              style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 12, color: AppTheme.primary),
            ),
          ),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 14),
            child: DashedDivider(),
          ),
          _receiptRow('Customer', asString(order['customer_name'])),
          _receiptRow('Phone', asString(order['customer_phone'])),
          _receiptRow('Type', asString(order['order_type'], 'delivery').toUpperCase()),
          if (asString(order['address']).isNotEmpty) _receiptRow('Address', asString(order['address'])),
          if (asString(order['area_name']).isNotEmpty)
            _receiptRow(
              'Area',
              '${asString(order['area_name'])}${asString(order['city_name']).isNotEmpty ? ' (${asString(order['city_name'])})' : ''}',
            ),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 14),
            child: DashedDivider(),
          ),
          const Row(
            children: [
              Expanded(child: Text('ITEM', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: AppTheme.textSecondary))),
              SizedBox(width: 40, child: Text('QTY', textAlign: TextAlign.center, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: AppTheme.textSecondary))),
              SizedBox(width: 70, child: Text('PRICE', textAlign: TextAlign.right, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w800, color: AppTheme.textSecondary))),
            ],
          ),
          const SizedBox(height: 8),
          ...items.map((item) {
            final name = asString(item['item_name_snapshot'] ?? item['name'], 'Item');
            final variant = asString(item['variant']);
            final qty = asInt(item['quantity'] ?? item['qty'], 1);
            final lineTotal = asDouble(item['total_price']);
            final unit = asDouble(item['price_snapshot'] ?? item['price']);
            final amount = lineTotal > 0 ? lineTotal : unit * qty;
            return Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(name, style: const TextStyle(fontWeight: FontWeight.w700)),
                        if (variant.isNotEmpty && variant != '-')
                          Text('• $variant', style: const TextStyle(fontSize: 11, color: AppTheme.textSecondary)),
                      ],
                    ),
                  ),
                  SizedBox(
                    width: 40,
                    child: Text('${qty}x', textAlign: TextAlign.center, style: const TextStyle(fontWeight: FontWeight.w600)),
                  ),
                  SizedBox(
                    width: 70,
                    child: Text(
                      '${AppConfig.currency} ${amount.toStringAsFixed(0)}',
                      textAlign: TextAlign.right,
                      style: const TextStyle(fontWeight: FontWeight.w800),
                    ),
                  ),
                ],
              ),
            );
          }),
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 8),
            child: DashedDivider(),
          ),
          _totalRow('Subtotal', asDouble(order['subtotal'])),
          _totalRow('Delivery', asDouble(order['delivery_fee'] ?? order['delivery_charges'])),
          const SizedBox(height: 6),
          _totalRow('TOTAL', asDouble(order['total']), bold: true),
          const SizedBox(height: 14),
          const Text(
            'Thank you for ordering!',
            style: TextStyle(fontWeight: FontWeight.w700, color: AppTheme.textSecondary),
          ),
        ],
      ),
    );
  }

  Widget _buildProgress() {
    final status = asString(_order!['status'], 'pending');
    if (status == 'cancelled') {
      return Container(
        width: double.infinity,
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(color: Colors.red.shade50, borderRadius: BorderRadius.circular(14)),
        child: const Text('This order was cancelled.', style: TextStyle(fontWeight: FontWeight.w700, color: Colors.red)),
      );
    }

    final currentStep = _stepIndex(status);
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(16)),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Order Progress', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800)),
          const SizedBox(height: 14),
          ...List.generate(_steps.length, (i) {
            final done = i <= currentStep;
            final active = i == currentStep;
            return Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Column(
                  children: [
                    Container(
                      width: 28,
                      height: 28,
                      decoration: BoxDecoration(
                        color: done ? AppTheme.primary : Colors.grey.shade200,
                        shape: BoxShape.circle,
                        border: active ? Border.all(color: AppTheme.primaryDark, width: 3) : null,
                      ),
                      child: done ? const Icon(Icons.check, color: Colors.white, size: 16) : null,
                    ),
                    if (i < _steps.length - 1)
                      Container(width: 2, height: 28, color: done ? AppTheme.primary : Colors.grey.shade200),
                  ],
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Padding(
                    padding: const EdgeInsets.only(bottom: 18, top: 4),
                    child: Text(
                      _statusLabel(_steps[i]),
                      style: TextStyle(
                        fontWeight: active ? FontWeight.w800 : FontWeight.w500,
                        color: done ? AppTheme.textPrimary : AppTheme.textSecondary,
                      ),
                    ),
                  ),
                ),
              ],
            );
          }),
        ],
      ),
    );
  }

  Widget _receiptRow(String label, String value) {
    if (value.isEmpty) return const SizedBox.shrink();
    return Padding(
      padding: const EdgeInsets.only(bottom: 6),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 78,
            child: Text(label, style: const TextStyle(fontSize: 12, color: AppTheme.textSecondary, fontWeight: FontWeight.w600)),
          ),
          Expanded(child: Text(value, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700))),
        ],
      ),
    );
  }

  Widget _totalRow(String label, double amount, {bool bold = false}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 3),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: TextStyle(fontWeight: bold ? FontWeight.w900 : FontWeight.w600, fontSize: bold ? 16 : 13)),
          Text(
            '${AppConfig.currency} ${amount.toStringAsFixed(0)}',
            style: TextStyle(
              fontWeight: FontWeight.w900,
              fontSize: bold ? 18 : 13,
              color: bold ? AppTheme.primary : AppTheme.textPrimary,
            ),
          ),
        ],
      ),
    );
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }
}

class DashedDivider extends StatelessWidget {
  const DashedDivider({super.key});

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        const dashWidth = 5.0;
        final dashCount = (constraints.maxWidth / (dashWidth * 2)).floor();
        return Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: List.generate(
            dashCount,
            (_) => const SizedBox(
              width: dashWidth,
              height: 1,
              child: DecoratedBox(decoration: BoxDecoration(color: Color(0xFFCBD5E1))),
            ),
          ),
        );
      },
    );
  }
}
