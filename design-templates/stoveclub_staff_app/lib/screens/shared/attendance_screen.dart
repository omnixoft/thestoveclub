import 'dart:async';
import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../core/format.dart';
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

  String? _error;
  Timer? _clock;

  @override
  void initState() {
    super.initState();
    _load();
    // Keeps the worked time on screen up to date.
    _clock = Timer.periodic(const Duration(seconds: 30), (_) => setState(() {}));
  }

  @override
  void dispose() {
    _clock?.cancel();
    super.dispose();
  }

  Future<void> _load() async {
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
          _error = null;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _error = StaffApiService.instance.extractError(e));
    } finally {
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

  Future<void> _record({required bool arriving}) async {
    if (!arriving) {
      final yes = await confirmAction(
        context,
        title: 'Check out now?',
        body: 'Your work time stops here. You cannot check in again today.',
        action: 'Check out',
      );
      if (!yes || !mounted) return;
    }
    setState(() => _acting = true);
    try {
      final (lat, lng) = await _tryGetLocation();
      if (arriving) {
        await StaffApiService.instance.checkIn(lat: lat, lng: lng);
      } else {
        await StaffApiService.instance.checkOut(lat: lat, lng: lng);
      }
      await _load();
      if (mounted) showMessage(context, arriving ? 'You are checked in' : 'You are checked out');
    } catch (e) {
      if (mounted) showError(context, e);
    } finally {
      if (mounted) setState(() => _acting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Attendance')),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? EmptyState(
                    icon: Icons.cloud_off_rounded,
                    title: 'Attendance did not load',
                    body: _error!,
                    action: OutlinedButton(onPressed: _load, child: const Text('Try again')),
                  )
                : ListView(
                    physics: const AlwaysScrollableScrollPhysics(),
                    padding: const EdgeInsets.fromLTRB(18, 8, 18, 24),
                    children: [
                      _todayClock(),
                      const SizedBox(height: 18),
                      _month(),
                      if (_presentNow != null) ...[const SizedBox(height: 12), _atWork()],
                      if (_report != null) ...[const SizedBox(height: 12), _salaries()],
                    ],
                  ),
      ),
    );
  }

  DateTime? _time(Object? iso) => iso == null ? null : DateTime.tryParse(iso.toString())?.toLocal();

  Widget _todayClock() {
    final today = _myData?['today'] as Map<String, dynamic>?;
    final arrived = _time(today?['check_in_at']);
    final left = _time(today?['check_out_at']);
    final worked = arrived == null ? Duration.zero : (left ?? DateTime.now()).difference(arrived);
    final clock = DateFormat('h:mm a');
    final button = ElevatedButton.styleFrom(minimumSize: const Size.fromHeight(54));

    return Column(
      children: [
        SizedBox.square(
          dimension: 216,
          child: Stack(
            fit: StackFit.expand,
            children: [
              // A full ring is a 12 hour day.
              CircularProgressIndicator(
                value: (worked.inMinutes / 720).clamp(0.0, 1.0),
                strokeWidth: 12,
                strokeCap: StrokeCap.round,
                strokeAlign: CircularProgressIndicator.strokeAlignInside,
                color: StaffTheme.gold,
                backgroundColor: StaffTheme.sage,
              ),
              Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text(
                      arrived == null ? 'Not in yet' : '${worked.inHours}h ${worked.inMinutes % 60}m',
                      style: sans(arrived == null ? 24 : 33, weight: FontWeight.w800, spacing: -0.8),
                    ),
                    if (arrived != null)
                      Text(
                        left == null
                            ? 'since ${clock.format(arrived)}'
                            : '${clock.format(arrived)} to ${clock.format(left)}',
                        style: sans(13, color: StaffTheme.textSecondary),
                      ),
                    if (today?['status'] == 'late') ...[const SizedBox(height: 6), const StatusBadge(label: 'late')],
                  ],
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 18),
        if (arrived == null)
          ElevatedButton(
            style: button,
            onPressed: _acting ? null : () => _record(arriving: true),
            child: Text(_acting ? 'Checking in' : 'Check in'),
          )
        else
          ElevatedButton(
            style: button,
            onPressed: _acting || left != null ? null : () => _record(arriving: false),
            child: Text(left != null ? 'Done for today' : (_acting ? 'Checking out' : 'Check out')),
          ),
      ],
    );
  }

  Widget _month() {
    final summary = _myData?['summary'] as Map<String, dynamic>? ?? {};
    final now = DateTime.now();
    final statuses = {
      for (final r in _myData?['records'] as List? ?? [])
        DateTime.parse(r['attendance_date'].toString()).day: r['status'].toString(),
    };
    final first = now.day > 10 ? now.day - 9 : 1;

    return Panel(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text(DateFormat('MMMM').format(now), style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 12),
          Row(
            children: [
              for (var day = first; day < first + 10; day++)
                Expanded(child: day > now.day ? const SizedBox() : _day(day, statuses[day], day == now.day)),
            ],
          ),
          const SizedBox(height: 14),
          Row(
            children: [
              for (final (label, value, color) in [
                ('Present', '${summary['present_days'] ?? 0}', StaffTheme.deepGreen),
                ('Late', '${summary['late_days'] ?? 0}', StaffTheme.goldDark),
                ('Absent', '${summary['absent_days'] ?? 0}', StaffTheme.danger),
                ('Hours', quantity((summary['total_hours'] as num? ?? 0).toDouble()), StaffTheme.ink),
              ])
                Expanded(
                  child: Column(
                    children: [
                      FittedBox(
                        fit: BoxFit.scaleDown,
                        child: Text(value, style: sans(21, weight: FontWeight.w700, color: color)),
                      ),
                      Text(label, style: sans(13, color: StaffTheme.textSecondary)),
                    ],
                  ),
                ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _day(int day, String? status, bool today) {
    final (background, text) = switch (status) {
      'present' || 'auto_closed' => (const Color(0xFFDCEFE6), const Color(0xFF14523C)),
      'late' || 'half_day' => (const Color(0xFFFBECC9), const Color(0xFF6F4E06)),
      'absent' => (const Color(0xFFFBE0DC), const Color(0xFF9C231C)),
      _ => (StaffTheme.cream, StaffTheme.textSecondary),
    };
    return Semantics(
      label: '$day, ${status == null ? 'no record' : sentence(status)}',
      excludeSemantics: true,
      child: Container(
        height: 34,
        margin: const EdgeInsets.symmetric(horizontal: 2),
        alignment: Alignment.center,
        decoration: BoxDecoration(
          color: background,
          borderRadius: BorderRadius.circular(10),
          border: today ? Border.all(color: StaffTheme.pine, width: 2) : null,
        ),
        child: Text('$day', textScaler: TextScaler.noScaling, style: sans(13, weight: FontWeight.w700, color: text)),
      ),
    );
  }

  Widget _atWork() {
    final people = _presentNow!['records'] as List? ?? [];
    return Panel(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text('At work now (${people.length})', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 12),
          if (people.isEmpty)
            Text('Nobody has checked in yet.', style: sans(15, color: StaffTheme.textSecondary))
          else
            Wrap(
              spacing: 10,
              runSpacing: 12,
              children: [
                for (final r in people)
                  SizedBox(
                    width: 70,
                    child: Column(
                      children: [
                        CircleAvatar(
                          radius: 25,
                          backgroundColor: StaffTheme.deepGreen,
                          child: Text(
                            _initials(r['user_name'].toString()),
                            style: sans(15, weight: FontWeight.w700, color: Colors.white),
                          ),
                        ),
                        const SizedBox(height: 5),
                        Text(
                          r['user_name'].toString().split(' ').first,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: sans(13, weight: FontWeight.w600),
                        ),
                        Text(
                          r['status'] == 'late' ? 'Late' : roleName(r['role'].toString()),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: sans(12, color: r['status'] == 'late' ? StaffTheme.warning : StaffTheme.textSecondary),
                        ),
                      ],
                    ),
                  ),
              ],
            ),
        ],
      ),
    );
  }

  String _initials(String name) =>
      name.split(' ').where((w) => w.isNotEmpty).take(2).map((w) => w[0].toUpperCase()).join();

  Widget _salaries() {
    return Panel(
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text('Salary so far this month', style: Theme.of(context).textTheme.titleLarge),
          const SizedBox(height: 6),
          for (final s in _report!['staff'] as List? ?? [])
            Padding(
              padding: const EdgeInsets.symmetric(vertical: 8),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(s['name'].toString(), style: sans(15, weight: FontWeight.w600)),
                        Text(
                          '${roleName(s['role'].toString())}, ${s['present_days']} days, ${s['total_hours']} hours',
                          style: sans(13, color: StaffTheme.textSecondary),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 8),
                  Text(
                    money(s['estimated_payable'] as num),
                    style: sans(15, weight: FontWeight.w700, color: StaffTheme.deepGreen),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }
}
