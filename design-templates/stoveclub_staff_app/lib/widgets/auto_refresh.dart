import 'dart:async';
import 'package:flutter/widgets.dart';

/// Calls [refresh] every 20 seconds while the app is on screen, and at once when it comes back.
mixin AutoRefresh<T extends StatefulWidget> on State<T> {
  Timer? _timer;
  AppLifecycleListener? _lifecycle;

  /// Must not show an error: the next try is only seconds away.
  Future<void> refresh();

  void startAutoRefresh() {
    _start();
    _lifecycle = AppLifecycleListener(
      onResume: () {
        refresh();
        _start();
      },
      onPause: () => _timer?.cancel(),
    );
  }

  void _start() {
    _timer?.cancel();
    _timer = Timer.periodic(const Duration(seconds: 20), (_) => refresh());
  }

  @override
  void dispose() {
    _timer?.cancel();
    _lifecycle?.dispose();
    super.dispose();
  }
}
