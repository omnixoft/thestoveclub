import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:provider/provider.dart';
import '../../core/config.dart';
import '../../core/theme.dart';
import '../../providers/staff_auth_provider.dart';
import '../../services/staff_api_service.dart';
import '../../widgets/staff_common_widgets.dart';

class AttendanceScreen extends StatefulWidget {
  const AttendanceScreen({super.key});

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  Map<String, dynamic>? _myData;
  Map<String, dynamic>? _presentNow;
  Map<String, dynamic>? _report;
  bool _loading = true;
  bool _acting = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final auth = context.read<StaffAuthProvider>();
    try {
      final my = await StaffApiService.instance.getMyAttendance();
      Map<String, dynamic>? present;
      Map<String, dynamic>? rep;
      if (auth.hasCap('view_present_now')) {
        present = await StaffApiService.instance.getPresentNow();
      }
      if (auth.hasCap('attendance_report')) {
        rep = await StaffApiService.instance.getAttendanceReport();
      }
      if (mounted) {
        setState(() {
          _myData = my;
          _presentNow = present;
          _report = rep;
        });
      }
    } catch (_) {} finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<(double?, double?)> _tryGetLocation() async {
    try {
      var perm = await Geolocator.checkPermission();
      if (perm == LocationPermission.denied) {
        perm = await Geolocator.requestPermission();
      }
      if (perm == LocationPermission.denied || perm == LocationPermission.deniedForever) {
        return (null, null);
      }
      final pos = await Geolocator.getCurrentPosition().timeout(const Duration(seconds: 5));
      return (pos.latitude, pos.longitude);
    } catch (_) {
      return (null, null);
    }
  }

  Future<void> _checkIn() async {
    setState(() => _acting = true);
    try {
      final (lat, lng) = await _tryGetLocation();
      await StaffApiService.instance.checkIn(lat: lat, lng: lng);
      await _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Checked in successfully')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    } finally {
      if (mounted) setState(() => _acting = false);
    }
  }

  Future<void> _checkOut() async {
    setState(() => _acting = true);
    try {
      final (lat, lng) = await _tryGetLocation();
      await StaffApiService.instance.checkOut(lat: lat, lng: lng);
      await _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Checked out successfully')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(StaffApiService.instance.extractError(e)), backgroundColor: StaffTheme.danger),
        );
      }
    } finally {
      if (mounted) setState(() => _acting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final today = _myData?['today'] as Map<String, dynamic>?;
    final summary = _myData?['summary'] as Map<String, dynamic>?;
    final checkedIn = today != null && today['check_in_at'] != null;
    final checkedOut = today != null && today['check_out_at'] != null;

    return RefreshIndicator(
      onRefresh: _load,
      child: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                Card(
                  color: StaffTheme.ink,
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const Text('Today Attendance', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.w800)),
                            if (today != null) StatusBadge(label: today['status'].toString()),
                          ],
                        ),
                        const SizedBox(height: 12),
                        Row(
                          children: [
                            Expanded(
                              child: ElevatedButton.icon(
                                onPressed: (_acting || checkedIn) ? null : _checkIn,
                                icon: const Icon(Icons.login),
                                label: Text(checkedIn ? 'Checked In' : 'Check In'),
                              ),
                            ),
                            const SizedBox(width: 10),
                            Expanded(
                              child: OutlinedButton.icon(
                                style: OutlinedButton.styleFrom(foregroundColor: Colors.white, side: const BorderSide(color: Colors.white54)),
                                onPressed: (_acting || !checkedIn || checkedOut) ? null : _checkOut,
                                icon: const Icon(Icons.logout),
                                label: Text(checkedOut ? 'Checked Out' : 'Check Out'),
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                ),
                if (summary != null) ...[
                  const SizedBox(height: 14),
                  Card(
                    child: Padding(
                      padding: const EdgeInsets.all(14),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceAround,
                        children: [
                          _stat('Present', '${summary['present_days']}d'),
                          _stat('Late', '${summary['late_days']}d'),
                          _stat('Hours', '${summary['total_hours']}h'),
                        ],
                      ),
                    ),
                  ),
                ],
                if (_presentNow != null) ...[
                  const SizedBox(height: 18),
                  Text('Present Now (${_presentNow!['total_present']})', style: Theme.of(context).textTheme.titleLarge),
                  const SizedBox(height: 8),
                  ...(_presentNow!['records'] as List<dynamic>).map(
                    (r) => Card(
                      child: ListTile(
                        leading: const Icon(Icons.person, color: StaffTheme.deepGreen),
                        title: Text(r['user_name'].toString()),
                        subtitle: Text(r['role'].toString()),
                        trailing: StatusBadge(label: r['status'].toString()),
                      ),
                    ),
                  ),
                ],
                if (_report != null) ...[
                  const SizedBox(height: 18),
                  Text('Monthly Salary Report (${_report!['month']})', style: Theme.of(context).textTheme.titleLarge),
                  const SizedBox(height: 8),
                  ...(_report!['staff'] as List<dynamic>).map(
                    (s) => Card(
                      child: ListTile(
                        title: Text('${s['name']} (${s['role']})'),
                        subtitle: Text('Present: ${s['present_days']}d • Hours: ${s['total_hours']}h'),
                        trailing: Text(
                          '${StaffConfig.currency} ${(s['estimated_payable'] as num).toStringAsFixed(0)}',
                          style: const TextStyle(fontWeight: FontWeight.w900, color: StaffTheme.deepGreen),
                        ),
                      ),
                    ),
                  ),
                ],
              ],
            ),
    );
  }

  Widget _stat(String label, String value) {
    return Column(
      children: [
        Text(value, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w900)),
        Text(label, style: const TextStyle(fontSize: 12, color: StaffTheme.textSecondary)),
      ],
    );
  }
}
