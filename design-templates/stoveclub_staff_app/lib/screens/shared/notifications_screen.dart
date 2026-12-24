import 'package:flutter/material.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class NotificationsScreen extends StatefulWidget {
  const NotificationsScreen({super.key});

  @override
  State<NotificationsScreen> createState() => _NotificationsScreenState();
}

class _NotificationsScreenState extends State<NotificationsScreen> {
  List<AppNotificationModel> _items = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    try {
      final res = await StaffApiService.instance.getNotifications();
      if (mounted) setState(() => _items = res.items);
    } catch (e) {
      if (mounted) showError(context, e);
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _markRead(Future<void> Function() action) async {
    try {
      await action();
      await _load();
    } catch (e) {
      if (mounted) showError(context, e);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifications'),
        actions: [
          if (_items.any((n) => n.isUnread))
            TextButton(
              onPressed: () => _markRead(StaffApiService.instance.markAllNotificationsRead),
              child: const Text('Mark all read'),
            ),
          const SizedBox(width: 6),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _items.isEmpty
                ? const EmptyState(
                    icon: Icons.notifications_none_rounded,
                    title: 'No notifications yet',
                    body: 'New orders and updates will show up here.',
                  )
                : ListView.separated(
                    physics: const AlwaysScrollableScrollPhysics(),
                    padding: const EdgeInsets.fromLTRB(18, 8, 18, 24),
                    itemCount: _items.length,
                    separatorBuilder: (_, _) => const SizedBox(height: 8),
                    itemBuilder: (_, i) => _tile(_items[i]),
                  ),
      ),
    );
  }

  Widget _tile(AppNotificationModel n) {
    return Material(
      color: n.isUnread ? StaffTheme.surface : StaffTheme.surface.withValues(alpha: 0.5),
      borderRadius: StaffTheme.radius,
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: n.isUnread ? () => _markRead(() => StaffApiService.instance.markNotificationRead(n.id)) : null,
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(n.title, style: sans(15, weight: n.isUnread ? FontWeight.w700 : FontWeight.w500)),
                    const SizedBox(height: 2),
                    Text(n.body, style: sans(14, color: StaffTheme.textSecondary, height: 1.4)),
                  ],
                ),
              ),
              if (n.isUnread)
                Container(
                  width: 10,
                  height: 10,
                  margin: const EdgeInsets.only(left: 12, top: 5),
                  decoration: const BoxDecoration(color: StaffTheme.ember, shape: BoxShape.circle),
                ),
            ],
          ),
        ),
      ),
    );
  }
}
