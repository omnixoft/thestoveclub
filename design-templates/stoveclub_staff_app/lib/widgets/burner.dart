import 'dart:math' as math;
import 'package:flutter/material.dart';
import '../core/theme.dart';

enum BurnerHeat { off, lit, hot }

/// One hob burner: the flame is lit while orders wait at this stage, and
/// flickers when new orders need an answer.
class Burner extends StatefulWidget {
  final int count;
  final String label;
  final BurnerHeat heat;
  final VoidCallback onTap;

  const Burner({super.key, required this.count, required this.label, required this.heat, required this.onTap});

  @override
  State<Burner> createState() => _BurnerState();
}

class _BurnerState extends State<Burner> with SingleTickerProviderStateMixin {
  late final AnimationController _flicker = AnimationController(vsync: this, duration: const Duration(milliseconds: 1400));

  void _sync() {
    final move = widget.heat == BurnerHeat.hot && !MediaQuery.disableAnimationsOf(context);
    if (move && !_flicker.isAnimating) _flicker.repeat();
    if (!move) _flicker.stop();
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    _sync();
  }

  @override
  void didUpdateWidget(Burner oldWidget) {
    super.didUpdateWidget(oldWidget);
    _sync();
  }

  @override
  void dispose() {
    _flicker.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final off = widget.heat == BurnerHeat.off;
    return Semantics(
      button: true,
      label: '${widget.label}, ${widget.count} orders',
      excludeSemantics: true,
      onTap: widget.onTap,
      child: InkWell(
        onTap: widget.onTap,
        borderRadius: BorderRadius.circular(20),
        child: Column(
          children: [
            AspectRatio(
              aspectRatio: 1,
              child: RepaintBoundary(
                child: CustomPaint(
                  painter: _BurnerPainter(widget.heat, _flicker),
                  child: Center(
                    child: Text(
                      '${widget.count}',
                      textScaler: TextScaler.noScaling,
                      style: sans(widget.count > 99 ? 17 : 22, weight: FontWeight.w800, color: off ? const Color(0xFFC3D6CE) : Colors.white),
                    ),
                  ),
                ),
              ),
            ),
            const SizedBox(height: 4),
            FittedBox(
              fit: BoxFit.scaleDown,
              child: Text(
                widget.label,
                style: sans(13, weight: FontWeight.w600, color: off ? StaffTheme.mint : Colors.white),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _BurnerPainter extends CustomPainter {
  final BurnerHeat heat;
  final Animation<double> flicker;

  _BurnerPainter(this.heat, this.flicker) : super(repaint: flicker);

  static const _flames = 28;
  static const _heights = [8.0, 11.0, 9.5, 12.0];

  @override
  void paint(Canvas canvas, Size size) {
    // Drawn on a 120 x 120 grid.
    canvas.scale(size.width / 120);
    canvas.translate(60, 60);
    canvas.drawCircle(Offset.zero, 55, Paint()..color = const Color(0xFF0F362D));

    final flameColor = heat == BurnerHeat.hot ? StaffTheme.ember : StaffTheme.gold;
    if (heat != BurnerHeat.off) {
      for (var i = 0; i < _flames; i++) {
        final wave = heat == BurnerHeat.hot ? math.sin(2 * math.pi * (flicker.value + i * 0.37)) : 0.0;
        final h = _heights[i % 4] * (1 + 0.16 * wave);
        final flame = Path()
          ..moveTo(-2.4, -34)
          ..cubicTo(-3.4, -34 - h * 0.5, -1, -34 - h * 0.7, 0, -34 - h)
          ..cubicTo(1, -34 - h * 0.7, 3.4, -34 - h * 0.5, 2.4, -34)
          ..close();
        canvas.save();
        canvas.rotate(2 * math.pi * i / _flames);
        canvas.drawPath(
          flame,
          Paint()..color = Color.lerp(flameColor, const Color(0xFFFFB347), heat == BurnerHeat.hot ? 0.25 + 0.25 * wave : 0)!,
        );
        canvas.restore();
      }
    }

    canvas.drawCircle(Offset.zero, 33, Paint()..color = StaffTheme.pineDark);
    canvas.drawCircle(
      Offset.zero,
      33,
      Paint()
        ..style = PaintingStyle.stroke
        ..strokeWidth = 3
        ..color = heat == BurnerHeat.off ? const Color(0xFF2A5548) : flameColor,
    );

    final grate = Paint()
      ..color = const Color(0xFF04150F)
      ..strokeWidth = 5
      ..strokeCap = StrokeCap.round;
    for (var i = 0; i < 4; i++) {
      canvas.save();
      canvas.rotate(math.pi / 4 + i * math.pi / 2);
      canvas.drawLine(const Offset(0, -55), const Offset(0, -33), grate);
      canvas.restore();
    }
  }

  @override
  bool shouldRepaint(_BurnerPainter old) => old.heat != heat;
}
