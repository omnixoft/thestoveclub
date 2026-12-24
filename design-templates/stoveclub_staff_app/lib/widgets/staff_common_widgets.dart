import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../core/config.dart';
import '../core/format.dart';
import '../core/theme.dart';
import '../models/staff_models.dart';
import '../providers/staff_auth_provider.dart';
import '../screens/shared/notifications_screen.dart';
import '../services/staff_api_service.dart';

void showMessage(BuildContext context, String text) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(SnackBar(content: Text(text)));
}

void showError(BuildContext context, Object error) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(
      SnackBar(content: Text(StaffApiService.instance.extractError(error)), backgroundColor: StaffTheme.danger),
    );
}

/// Asks before something that cannot be undone. True only when confirmed.
Future<bool> confirmAction(BuildContext context, {required String title, required String body, required String action}) async {
  final yes = await showDialog<bool>(
    context: context,
    builder: (ctx) => AlertDialog(
      title: Text(title, style: sans(20, weight: FontWeight.w700)),
      content: Text(body),
      actions: [
        TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Go back')),
        ElevatedButton(
          style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.danger, foregroundColor: Colors.white),
          onPressed: () => Navigator.pop(ctx, true),
          child: Text(action),
        ),
      ],
    ),
  );
  return yes ?? false;
}

/// White rounded panel that groups related content.
class Panel extends StatelessWidget {
  final Widget child;
  final EdgeInsetsGeometry padding;
  final Color color;

  const Panel({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.symmetric(horizontal: 18, vertical: 16),
    this.color = StaffTheme.surface,
  });

  @override
  Widget build(BuildContext context) {
    return Material(
      color: color,
      borderRadius: StaffTheme.radius,
      clipBehavior: Clip.antiAlias,
      child: Padding(padding: padding, child: child),
    );
  }
}

/// Rows inside one [Panel], separated by hairlines.
class PanelRows extends StatelessWidget {
  final List<Widget> children;

  const PanelRows({super.key, required this.children});

  @override
  Widget build(BuildContext context) {
    return Panel(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
      child: Column(
        children: [
          for (final (i, child) in children.indexed) ...[if (i > 0) const Divider(), child],
        ],
      ),
    );
  }
}

/// Icon, label and optional value, as used on the Store tab.
class InfoRow extends StatelessWidget {
  final IconData icon;
  final String title;
  final String? subtitle;
  final Widget? trailing;
  final VoidCallback? onTap;

  const InfoRow({super.key, required this.icon, required this.title, this.subtitle, this.trailing, this.onTap});

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      child: ConstrainedBox(
        constraints: const BoxConstraints(minHeight: 58),
        child: Padding(
          padding: const EdgeInsets.symmetric(vertical: 8),
          child: Row(
            children: [
              Icon(icon, color: StaffTheme.deepGreen, size: 23),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, style: sans(15, weight: FontWeight.w600)),
                    if (subtitle != null) Text(subtitle!, style: sans(13, color: StaffTheme.textSecondary, height: 1.35)),
                  ],
                ),
              ),
              if (trailing != null)
                trailing!
              else if (onTap != null)
                const Icon(Icons.chevron_right_rounded, color: StaffTheme.textSecondary),
            ],
          ),
        ),
      ),
    );
  }
}

/// Large title at the top of a tab, with round action buttons on the right.
class TabHeader extends StatelessWidget {
  final String title;
  final List<Widget> actions;

  const TabHeader(this.title, {super.key, this.actions = const []});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(18, 12, 18, 12),
      child: ConstrainedBox(
        constraints: const BoxConstraints(minHeight: 48),
        child: Row(
          children: [
            Expanded(
              child: Semantics(header: true, child: Text(title, style: Theme.of(context).textTheme.headlineSmall)),
            ),
            for (final a in actions) Padding(padding: const EdgeInsets.only(left: 10), child: a),
          ],
        ),
      ),
    );
  }
}

class RoundButton extends StatelessWidget {
  final IconData icon;
  final String tooltip;
  final VoidCallback? onPressed;
  final Color background;
  final Color foreground;

  const RoundButton({
    super.key,
    required this.icon,
    required this.tooltip,
    required this.onPressed,
    this.background = StaffTheme.surface,
    this.foreground = StaffTheme.ink,
  });

  @override
  Widget build(BuildContext context) {
    return IconButton(
      tooltip: tooltip,
      onPressed: onPressed,
      icon: Icon(icon, size: 23),
      style: IconButton.styleFrom(
        backgroundColor: background,
        foregroundColor: foreground,
        fixedSize: const Size(48, 48),
        shape: const CircleBorder(),
      ),
    );
  }
}

class SearchBox extends StatelessWidget {
  final String hint;
  final ValueChanged<String> onChanged;

  const SearchBox({super.key, required this.hint, required this.onChanged});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 18),
      child: TextField(
        onChanged: onChanged,
        textInputAction: TextInputAction.search,
        decoration: InputDecoration(
          hintText: hint,
          prefixIcon: const Icon(Icons.search_rounded, color: StaffTheme.textSecondary),
        ),
      ),
    );
  }
}

/// Horizontally scrolling filter pills. Each item is (key, label, count).
class FilterPills<T> extends StatelessWidget {
  final List<(T, String, int?)> items;
  final T selected;
  final ValueChanged<T> onSelected;

  const FilterPills({super.key, required this.items, required this.selected, required this.onSelected});

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 64,
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 11),
        itemCount: items.length,
        separatorBuilder: (_, _) => const SizedBox(width: 8),
        itemBuilder: (_, i) {
          final (key, label, count) = items[i];
          final on = key == selected;
          return Semantics(
            button: true,
            selected: on,
            child: Material(
              color: on ? StaffTheme.pine : StaffTheme.surface,
              shape: const StadiumBorder(),
              clipBehavior: Clip.antiAlias,
              child: InkWell(
                onTap: () => onSelected(key),
                child: Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 16),
                  child: Row(
                    children: [
                      Text(label, style: sans(14, weight: FontWeight.w600, color: on ? Colors.white : StaffTheme.ink)),
                      if (count != null) ...[
                        const SizedBox(width: 6),
                        Text(
                          '$count',
                          style: sans(14, weight: FontWeight.w700, color: on ? StaffTheme.gold : StaffTheme.textSecondary),
                        ),
                      ],
                    ],
                  ),
                ),
              ),
            ),
          );
        },
      ),
    );
  }
}

/// Two to four choices side by side, one always selected.
class SegmentBar<T> extends StatelessWidget {
  final List<(T, String)> items;
  final T selected;
  final ValueChanged<T> onSelected;

  const SegmentBar({super.key, required this.items, required this.selected, required this.onSelected});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 18),
      padding: const EdgeInsets.all(4),
      decoration: const BoxDecoration(color: StaffTheme.sage, borderRadius: StaffTheme.controlRadius),
      child: Row(
        children: [
          for (final (key, label) in items)
            Expanded(
              child: Semantics(
                button: true,
                selected: key == selected,
                child: GestureDetector(
                  behavior: HitTestBehavior.opaque,
                  onTap: () => onSelected(key),
                  child: AnimatedContainer(
                    duration: const Duration(milliseconds: 180),
                    height: 42,
                    alignment: Alignment.center,
                    decoration: BoxDecoration(
                      color: key == selected ? StaffTheme.surface : StaffTheme.surface.withValues(alpha: 0),
                      borderRadius: BorderRadius.circular(13),
                    ),
                    child: Text(
                      label,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: sans(
                        14,
                        weight: FontWeight.w600,
                        color: key == selected ? StaffTheme.ink : StaffTheme.textSecondary,
                      ),
                    ),
                  ),
                ),
              ),
            ),
        ],
      ),
    );
  }
}

/// Dish photo with a plate icon while loading or when there is no photo.
class DishPhoto extends StatelessWidget {
  final String? url;
  final bool faded;

  const DishPhoto({super.key, required this.url, this.faded = false});

  @override
  Widget build(BuildContext context) {
    const placeholder = ColoredBox(
      color: StaffTheme.sage,
      child: Center(child: Icon(Icons.restaurant_rounded, color: StaffTheme.deepGreen, size: 26)),
    );
    Widget photo = url == null || url!.isEmpty
        ? placeholder
        : Image.network(
            url!,
            fit: BoxFit.cover,
            cacheWidth: 200,
            errorBuilder: (_, _, _) => placeholder,
            loadingBuilder: (_, child, progress) => progress == null ? child : placeholder,
          );
    if (faded) {
      photo = Opacity(
        opacity: 0.5,
        child: ColorFiltered(
          colorFilter: const ColorFilter.mode(Colors.grey, BlendMode.saturation),
          child: photo,
        ),
      );
    }
    return ExcludeSemantics(
      child: ClipRRect(
        borderRadius: StaffTheme.controlRadius,
        child: SizedBox(width: 66, height: 66, child: photo),
      ),
    );
  }
}

/// Shown instead of a list when there is nothing in it. Scrolls so pull to refresh works.
class EmptyState extends StatelessWidget {
  final IconData icon;
  final String title;
  final String body;
  final Widget? action;

  const EmptyState({super.key, required this.icon, required this.title, required this.body, this.action});

  @override
  Widget build(BuildContext context) {
    return ListView(
      physics: const AlwaysScrollableScrollPhysics(),
      padding: const EdgeInsets.fromLTRB(36, 72, 36, 24),
      children: [
        Icon(icon, size: 52, color: StaffTheme.mint),
        const SizedBox(height: 14),
        Text(title, textAlign: TextAlign.center, style: sans(18, weight: FontWeight.w700)),
        const SizedBox(height: 6),
        Text(body, textAlign: TextAlign.center, style: sans(15, color: StaffTheme.textSecondary, height: 1.4)),
        if (action != null) ...[const SizedBox(height: 20), Center(child: action)],
      ],
    );
  }
}

/// Minus, count and plus; only a plus while the count is zero.
class QuantityStepper extends StatelessWidget {
  final String name;
  final int value;
  final ValueChanged<int> onChanged;

  const QuantityStepper({super.key, required this.name, required this.value, required this.onChanged});

  @override
  Widget build(BuildContext context) {
    Widget button(IconData icon, String tooltip, int next, Color color) => IconButton(
          tooltip: tooltip,
          onPressed: () => onChanged(next),
          icon: Icon(icon, size: 20),
          style: IconButton.styleFrom(
            backgroundColor: color,
            foregroundColor: StaffTheme.deepGreen,
            fixedSize: const Size(40, 40),
            minimumSize: const Size(40, 40),
            shape: const CircleBorder(),
          ),
        );

    if (value == 0) return button(Icons.add_rounded, 'Add $name', 1, StaffTheme.cream);
    return Container(
      decoration: const ShapeDecoration(color: StaffTheme.cream, shape: StadiumBorder()),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          button(Icons.remove_rounded, 'One less $name', value - 1, StaffTheme.surface),
          SizedBox(width: 22, child: Text('$value', textAlign: TextAlign.center, style: sans(16, weight: FontWeight.w700))),
          button(Icons.add_rounded, 'One more $name', value + 1, StaffTheme.surface),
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
      padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 6),
      decoration: BoxDecoration(color: c.withValues(alpha: 0.12), borderRadius: BorderRadius.circular(12)),
      child: Text(sentence(label), style: sans(13, weight: FontWeight.w700, color: c)),
    );
  }
}

String orderTitle(StaffOrder order) {
  final table = order.tableName;
  if (table != null && table.isNotEmpty) {
    return table.toLowerCase().contains('table') ? table : 'Table $table';
  }
  final name = order.customerName;
  return name != null && name.isNotEmpty ? name : order.orderId;
}

/// Waiting time for unfinished orders. New ones glow so they are seen first.
class AgeBadge extends StatelessWidget {
  final StaffOrder order;

  const AgeBadge(this.order, {super.key});

  @override
  Widget build(BuildContext context) {
    final age = orderAge(order.createdAt);
    if (age == null) return const SizedBox.shrink();
    final hot = order.status == 'pending';
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 8),
      decoration: BoxDecoration(
        color: hot ? const Color(0xFFFDE8DE) : StaffTheme.cream,
        borderRadius: BorderRadius.circular(12),
      ),
      child: Text(
        shortAge(age),
        style: sans(13, weight: FontWeight.w700, color: hot ? StaffTheme.warning : StaffTheme.textSecondary),
      ),
    );
  }
}

/// Order ticket: who, how far along, what to cook, and the next step.
class StaffOrderCard extends StatelessWidget {
  final StaffOrder order;

  /// Buttons beside the total, main action last.
  final List<Widget> actions;

  /// Optional full-width button under the total.
  final Widget? footer;

  const StaffOrderCard({super.key, required this.order, this.actions = const [], this.footer});

  static const _steps = {
    'pending': 1,
    'accepted': 2,
    'preparing': 2,
    'ready': 3,
    'dispatched': 4,
    'delivered': 4,
    'served': 4,
  };

  String get _payment {
    final method = switch (order.paymentMethod) {
      'card' => 'card',
      'online' => 'online',
      _ => 'cash',
    };
    if (order.paymentStatus == 'paid') return 'Paid by $method';
    if (order.paymentStatus == 'refunded') return 'Money returned';
    if (order.status == 'cancelled') return 'Not paid';
    return order.orderType == 'delivery' ? 'Not paid yet, cash on delivery' : 'Not paid yet';
  }

  @override
  Widget build(BuildContext context) {
    final finished = const {'delivered', 'served', 'cancelled'}.contains(order.status);
    final step = _steps[order.status] ?? 0;
    final quiet = sans(13, color: StaffTheme.textSecondary, height: 1.4);

    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Panel(
        padding: const EdgeInsets.fromLTRB(16, 15, 16, 14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(orderTitle(order), style: sans(17, weight: FontWeight.w700)),
                      Text('${order.orderId}, ${sentence(order.orderType).toLowerCase()}', style: quiet),
                    ],
                  ),
                ),
                const SizedBox(width: 10),
                if (!finished) AgeBadge(order),
              ],
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                if (order.status != 'cancelled')
                  for (var i = 0; i < 4; i++)
                    Expanded(
                      child: Container(
                        height: 5,
                        margin: const EdgeInsets.only(right: 5),
                        decoration: BoxDecoration(
                          color: i < step ? StaffTheme.gold : StaffTheme.border,
                          borderRadius: BorderRadius.circular(3),
                        ),
                      ),
                    ),
                if (order.status != 'cancelled') const SizedBox(width: 5),
                Text(
                  orderStatusName(order.status),
                  style: sans(13, weight: FontWeight.w700, color: StaffTheme.statusColor(order.status)),
                ),
              ],
            ),
            const SizedBox(height: 10),
            for (final item in order.items) _item(item),
            if (order.note != null && order.note!.isNotEmpty) ...[
              const SizedBox(height: 8),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 9),
                decoration: BoxDecoration(color: const Color(0xFFFBECC9), borderRadius: BorderRadius.circular(12)),
                child: Text(order.note!, style: sans(14, weight: FontWeight.w600, color: const Color(0xFF6F4E06))),
              ),
            ],
            if (order.orderType == 'delivery' && order.address != null) ...[
              const SizedBox(height: 8),
              Text([order.customerPhone, order.address].whereType<String>().join('\n'), style: quiet),
            ],
            if (order.riderName != null) ...[
              const SizedBox(height: 6),
              Text('Rider: ${order.riderName}', style: sans(14, weight: FontWeight.w600, color: StaffTheme.deepGreen)),
            ],
            const Divider(height: 24),
            Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      FittedBox(
                        fit: BoxFit.scaleDown,
                        child: Text(money(order.total), style: sans(19, weight: FontWeight.w700)),
                      ),
                      Text(_payment, style: quiet),
                      if (finished && order.createdAt != null) Text(order.createdAt!, style: quiet),
                    ],
                  ),
                ),
                for (final a in actions) Padding(padding: const EdgeInsets.only(left: 6), child: a),
              ],
            ),
            if (footer != null) ...[const SizedBox(height: 12), footer!],
          ],
        ),
      ),
    );
  }

  Widget _item(StaffOrderItem item) {
    final details = [item.variant, item.option, item.instructions].whereType<String>().where((d) => d.isNotEmpty).join(', ');
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 3),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 28,
            child: Text('${item.quantity}', style: sans(15, weight: FontWeight.w700, color: StaffTheme.deepGreen)),
          ),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(item.name, style: sans(15)),
                if (details.isNotEmpty) Text(details, style: sans(13, color: StaffTheme.textSecondary)),
              ],
            ),
          ),
          const SizedBox(width: 8),
          Text(money(item.totalPrice), style: sans(14, color: StaffTheme.textSecondary)),
        ],
      ),
    );
  }
}

class NotificationBellAction extends StatelessWidget {
  const NotificationBellAction({super.key});

  @override
  Widget build(BuildContext context) {
    final count = context.watch<StaffAuthProvider>().unreadNotifications;
    return Badge(
      isLabelVisible: count > 0,
      label: Text(count > 9 ? '9+' : '$count'),
      backgroundColor: StaffTheme.ember,
      offset: const Offset(-4, 4),
      child: RoundButton(
        icon: Icons.notifications_none_rounded,
        tooltip: count > 0 ? 'Notifications, $count unread' : 'Notifications',
        background: Colors.white.withValues(alpha: 0.08),
        foreground: Colors.white,
        onPressed: () async {
          final auth = context.read<StaffAuthProvider>();
          await Navigator.push(context, MaterialPageRoute<void>(builder: (_) => const NotificationsScreen()));
          auth.refreshUnreadCount();
        },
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
      title: Text('Server settings', style: sans(20, weight: FontWeight.w700)),
      content: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Leave this empty to use ${StaffConfig.apiBaseUrl}. To test on a phone, enter your laptop IP and port.',
            style: sans(14, color: StaffTheme.textSecondary, height: 1.35),
          ),
          const SizedBox(height: 12),
          TextField(
            controller: controller,
            keyboardType: TextInputType.url,
            decoration: const InputDecoration(hintText: '192.168.1.10:8000', fillColor: StaffTheme.cream),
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
