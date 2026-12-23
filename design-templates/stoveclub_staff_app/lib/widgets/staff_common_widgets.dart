import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/config.dart';
import '../core/theme.dart';
import '../models/staff_models.dart';
import '../providers/staff_auth_provider.dart';
import '../screens/shared/notifications_screen.dart';
import '../services/staff_api_service.dart';

class SectionTitle extends StatelessWidget {
  final String text;

  const SectionTitle(this.text, {super.key});

  @override
  Widget build(BuildContext context) {
    return Text(text, style: Theme.of(context).textTheme.titleLarge?.copyWith(fontSize: 19));
  }
}

/// Dark banner with the logo, used at the top of Dashboard and Store.
class BrandBanner extends StatelessWidget {
  final String title;
  final String subtitle;
  final Widget? trailing;

  const BrandBanner({super.key, required this.title, required this.subtitle, this.trailing});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(color: StaffTheme.ink, border: Border.all(color: StaffTheme.goldLine)),
      child: Row(
        children: [
          Image.asset('assets/logo.jpg', width: 60, height: 60),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: Theme.of(context).textTheme.titleLarge?.copyWith(color: Colors.white, fontSize: 19),
                ),
                const SizedBox(height: 3),
                Text(subtitle, style: const TextStyle(color: Colors.white70, fontSize: 12)),
              ],
            ),
          ),
          ?trailing,
        ],
      ),
    );
  }
}

class StatusBadge extends StatelessWidget {
  final String label;
  final Color? color;

  const StatusBadge({super.key, required this.label, this.color});

  @override
  Widget build(BuildContext context) {
    final c = color ?? StaffTheme.statusColor(label);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: c.withValues(alpha: 0.12),
        borderRadius: StaffTheme.radius,
        border: Border.all(color: c.withValues(alpha: 0.4)),
      ),
      child: Text(
        label.toUpperCase(),
        style: TextStyle(color: c, fontSize: 11, fontWeight: FontWeight.w800),
      ),
    );
  }
}

class StaffOrderCard extends StatelessWidget {
  final StaffOrder order;
  final List<Widget> actions;

  const StaffOrderCard({
    super.key,
    required this.order,
    this.actions = const [],
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                    order.orderId,
                    style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 15),
                  ),
                ),
                StatusBadge(label: order.status),
              ],
            ),
            const SizedBox(height: 6),
            Wrap(
              spacing: 8,
              runSpacing: 4,
              children: [
                Chip(
                  label: Text(order.orderType.replaceAll('_', ' ').toUpperCase(), style: const TextStyle(fontSize: 11)),
                  visualDensity: VisualDensity.compact,
                  backgroundColor: StaffTheme.sage,
                ),
                if (order.tableName != null)
                  Chip(
                    label: Text('Table ${order.tableName}', style: const TextStyle(fontSize: 11)),
                    visualDensity: VisualDensity.compact,
                    backgroundColor: StaffTheme.sage,
                  ),
                Chip(
                  label: Text(
                    order.paymentStatus.toUpperCase(),
                    style: TextStyle(
                      fontSize: 11,
                      fontWeight: FontWeight.w700,
                      color: order.paymentStatus == 'paid' ? StaffTheme.deepGreen : StaffTheme.warning,
                    ),
                  ),
                  visualDensity: VisualDensity.compact,
                ),
              ],
            ),
            const SizedBox(height: 8),
            ...order.items.map(
              (item) => Padding(
                padding: const EdgeInsets.symmetric(vertical: 2),
                child: Row(
                  children: [
                    Text('${item.quantity}x ', style: const TextStyle(fontWeight: FontWeight.w800)),
                    Expanded(
                      child: Text(
                        '${item.name}${item.variant != null ? ' (${item.variant})' : ''}',
                        style: const TextStyle(fontSize: 13),
                      ),
                    ),
                    Text(
                      '${StaffConfig.currency} ${item.totalPrice.toStringAsFixed(0)}',
                      style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary),
                    ),
                  ],
                ),
              ),
            ),
            if (order.note != null && order.note!.isNotEmpty) ...[
              const SizedBox(height: 6),
              Text('Note: ${order.note}', style: const TextStyle(fontSize: 12, fontStyle: FontStyle.italic, color: StaffTheme.warning)),
            ],
            if (order.address != null && order.orderType == 'delivery') ...[
              const SizedBox(height: 6),
              Text('${order.customerName ?? ''} • ${order.customerPhone ?? ''}\n${order.address}', style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary)),
            ],
            if (order.riderName != null) ...[
              const SizedBox(height: 4),
              Text('Rider: ${order.riderName}', style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: StaffTheme.deepGreen)),
            ],
            const Divider(height: 18),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Total: ${StaffConfig.currency} ${order.total.toStringAsFixed(0)}',
                  style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 15),
                ),
                if (order.createdAt != null)
                  Text(order.createdAt!, style: const TextStyle(fontSize: 11, color: StaffTheme.textSecondary)),
              ],
            ),
            if (actions.isNotEmpty) ...[
              const SizedBox(height: 10),
              Wrap(spacing: 8, runSpacing: 8, children: actions),
            ],
          ],
        ),
      ),
    );
  }
}

class NotificationBellAction extends StatelessWidget {
  const NotificationBellAction({super.key});

  @override
  Widget build(BuildContext context) {
    final count = context.watch<StaffAuthProvider>().unreadNotifications;
    return IconButton(
      tooltip: 'Notifications',
      onPressed: () async {
        await Navigator.push(
          context,
          MaterialPageRoute(builder: (_) => const NotificationsScreen()),
        );
        if (context.mounted) {
          context.read<StaffAuthProvider>().refreshUnreadCount();
        }
      },
      icon: Stack(
        clipBehavior: Clip.none,
        children: [
          const Icon(Icons.notifications_outlined),
          if (count > 0)
            Positioned(
              right: -4,
              top: -4,
              child: Container(
                padding: const EdgeInsets.all(4),
                decoration: const BoxDecoration(color: StaffTheme.gold, shape: BoxShape.circle),
                child: Text(
                  count > 9 ? '9+' : '$count',
                  style: const TextStyle(color: StaffTheme.ink, fontSize: 10, fontWeight: FontWeight.w900),
                ),
              ),
            ),
        ],
      ),
    );
  }
}

Future<void> showServerConfigDialog(BuildContext context) async {
  final current = await StaffApiService.instance.getServerOverride();
  final controller = TextEditingController(text: current ?? '');
  if (!context.mounted) return;

  await showDialog<void>(
    context: context,
    builder: (ctx) => AlertDialog(
      title: const Text('Server (local testing)'),
      content: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Leave empty to use default (${StaffConfig.apiBaseUrl}).\nFor phone testing, enter laptop IP: e.g. 192.168.1.10:8000',
            style: TextStyle(fontSize: 12, color: StaffTheme.textSecondary),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: controller,
            decoration: const InputDecoration(
              labelText: 'Server URL or IP:Port',
              hintText: '192.168.1.10:8000',
            ),
          ),
        ],
      ),
      actions: [
        TextButton(
          onPressed: () async {
            await StaffApiService.instance.setServerOverride(null);
            if (ctx.mounted) Navigator.pop(ctx);
          },
          child: const Text('Reset'),
        ),
        ElevatedButton(
          onPressed: () async {
            await StaffApiService.instance.setServerOverride(controller.text);
            if (ctx.mounted) Navigator.pop(ctx);
          },
          child: const Text('Save'),
        ),
      ],
    ),
  );
}
