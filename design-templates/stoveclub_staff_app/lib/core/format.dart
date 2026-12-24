import 'package:intl/intl.dart';
import 'config.dart';

final _number = NumberFormat('#,##0');
final _orderTime = DateFormat('dd MMM yyyy, hh:mm a');

String money(num value) => '${StaffConfig.currency} ${_number.format(value)}';

/// 2.0 becomes "2", 2.5 stays "2.5".
String quantity(double value) => value == value.roundToDouble() ? value.toStringAsFixed(0) : value.toString();

/// The API sends hours as "09:00 - 02:00"; show "9:00 AM to 2:00 AM".
String friendlyHours(String? raw) {
  final times = RegExp(r'(\d{1,2}):(\d{2})').allMatches(raw ?? '').toList();
  if (times.length != 2) return raw ?? 'Hours not set';
  String clock(RegExpMatch m) => DateFormat('h:mm a').format(DateTime(2000, 1, 1, int.parse(m[1]!), int.parse(m[2]!)));
  return '${clock(times[0])} to ${clock(times[1])}';
}

/// How long ago an order came in. [createdAt] is Karachi time (UTC+5) from the API.
Duration? orderAge(String? createdAt, {DateTime? now}) {
  final created = _orderTime.tryParseUtc(createdAt ?? '');
  if (created == null) return null;
  final age = (now ?? DateTime.now()).toUtc().add(const Duration(hours: 5)).difference(created);
  return age.isNegative ? Duration.zero : age;
}

String shortAge(Duration age) {
  if (age.inMinutes < 60) return '${age.inMinutes} min';
  if (age.inHours < 24) return '${age.inHours} h';
  return '${age.inDays} d';
}

String roleName(String role) => switch (role) {
      'super-admin' => 'Admin',
      'Restaurant' => 'Restaurant owner',
      'branch' => 'Manager',
      'branch-cashier' => 'Cashier',
      'branch-kitchen' => 'Kitchen',
      'waiter' => 'Waiter',
      'rider' => 'Rider',
      _ => 'Staff',
    };

/// "half_day" becomes "Half day".
String sentence(String raw) {
  final text = raw.replaceAll(RegExp('[_-]'), ' ').trim().toLowerCase();
  return text.isEmpty ? '' : text[0].toUpperCase() + text.substring(1);
}

String orderStatusName(String status) => switch (status) {
      'pending' => 'New',
      'accepted' => 'Accepted',
      'preparing' => 'In kitchen',
      'dispatched' => 'On the way',
      _ => sentence(status),
    };
