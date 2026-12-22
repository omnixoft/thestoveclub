import 'package:flutter/material.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';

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
    setState(() => _loading = true);
    try {
      final res = await StaffApiService.instance.getNotifications();
      if (mounted) setState(() => _items = res.items);
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifications'),
        actions: [
          TextButton(
            onPressed: () async {
              await StaffApiService.instance.markAllNotificationsRead();
              await _load();
            },
            child: const Text('Mark all read', style: TextStyle(color: StaffTheme.gold)),
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _items.isEmpty
                ? ListView(
                    children: const [
                      SizedBox(height: 120),
                      Center(child: Text('No notifications yet.')),
                    ],
                  )
                : ListView.builder(
                    padding: const EdgeInsets.all(14),
                    itemCount: _items.length,
                    itemBuilder: (_, i) {
                      final n = _items[i];
                      return Card(
                        color: n.isUnread ? StaffTheme.sage : StaffTheme.surface,
                        child: ListTile(
                          leading: Icon(
                            n.isUnread ? Icons.notifications_active : Icons.notifications_none,
                            color: n.isUnread ? StaffTheme.gold : StaffTheme.textSecondary,
                          ),
                          title: Text(n.title, style: const TextStyle(fontWeight: FontWeight.w800)),
                          subtitle: Text(n.body),
                          onTap: () async {
                            if (n.isUnread) {
                              await StaffApiService.instance.markNotificationRead(n.id);
                              await _load();
                            }
                          },
                        ),
                      );
                    },
                  ),
      ),
    );
  }
}
