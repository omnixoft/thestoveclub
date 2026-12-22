import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import '../../core/theme.dart';
import '../../models/staff_models.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class RiderPanel extends StatefulWidget {
  const RiderPanel({super.key});

  @override
  State<RiderPanel> createState() => _RiderPanelState();
}

class _RiderPanelState extends State<RiderPanel> {
  List<StaffOrder> _orders = [];
  bool _loading = true;
  bool _sharingLocation = false;
  String? _locationMsg;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final list = await StaffApiService.instance.getOrders();
      if (mounted) setState(() => _orders = list);
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _shareLocation() async {
    setState(() {
      _sharingLocation = true;
      _locationMsg = null;
    });
    try {
      var permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }
      if (permission == LocationPermission.denied || permission == LocationPermission.deniedForever) {
        setState(() => _locationMsg = 'Location permission denied.');
        return;
      }
      final pos = await Geolocator.getCurrentPosition();
      await StaffApiService.instance.updateRiderLocation(pos.latitude, pos.longitude, isOnline: true);
      setState(() => _locationMsg = 'Location updated (${pos.latitude.toStringAsFixed(4)}, ${pos.longitude.toStringAsFixed(4)})');
    } catch (e) {
      setState(() => _locationMsg = StaffApiService.instance.extractError(e));
    } finally {
      if (mounted) setState(() => _sharingLocation = false);
    }
  }

  Future<void> _markDelivered(StaffOrder order) async {
    try {
      await StaffApiService.instance.updateOrderStatus(order.id, 'delivered');
      await _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('${order.orderId} marked delivered & paid')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _load,
      child: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            child: Padding(
              padding: const EdgeInsets.all(14),
              child: Row(
                children: [
                  const Icon(Icons.my_location, color: StaffTheme.deepGreen),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text('Live GPS Location', style: TextStyle(fontWeight: FontWeight.w800)),
                        Text(
                          _locationMsg ?? 'Tap Update GPS so manager & customer can track you.',
                          style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary),
                        ),
                      ],
                    ),
                  ),
                  ElevatedButton(
                    onPressed: _sharingLocation ? null : _shareLocation,
                    child: Text(_sharingLocation ? '...' : 'Update GPS'),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 12),
          Text('Assigned Deliveries (${_orders.length})', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 10),
          if (_loading)
            const Center(child: Padding(padding: EdgeInsets.all(32), child: CircularProgressIndicator()))
          else if (_orders.isEmpty)
            const Padding(
              padding: EdgeInsets.only(top: 48),
              child: Center(child: Text('No active deliveries assigned to you.')),
            )
          else
            ..._orders.map(
              (o) => StaffOrderCard(
                order: o,
                actions: [
                  if (o.status == 'dispatched')
                    ElevatedButton.icon(
                      style: ElevatedButton.styleFrom(backgroundColor: StaffTheme.deepGreen, foregroundColor: Colors.white),
                      onPressed: () => _markDelivered(o),
                      icon: const Icon(Icons.check, size: 18),
                      label: const Text('Mark Delivered (COD Collected)'),
                    ),
                ],
              ),
            ),
        ],
      ),
    );
  }
}
