import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

/// Text style in the app font. Google Fonts ships one file per weight, so the
/// weight has to be asked for here instead of in a later copyWith.
TextStyle sans(double size, {FontWeight weight = FontWeight.w400, Color color = StaffTheme.ink, double? height, double? spacing}) {
  return GoogleFonts.albertSans(
    fontSize: size,
    fontWeight: weight,
    color: color,
    height: height,
    letterSpacing: spacing,
    fontFeatures: const [FontFeature.tabularFigures()],
  );
}

class StaffTheme {
  // Deep green and gold from The Stove Club logo.
  static const Color pine = Color(0xFF0C2F27);
  static const Color pineDark = Color(0xFF07211B);
  static const Color deepGreen = Color(0xFF1B5445);
  static const Color mint = Color(0xFFA9C3BA);
  static const Color gold = Color(0xFFDBA63F);
  static const Color goldDark = Color(0xFF86600F);
  static const Color ember = Color(0xFFE8602A);
  static const Color switchOn = Color(0xFF1F8A5F);
  static const Color ink = Color(0xFF13231E);
  static const Color cream = Color(0xFFF2F5F3);
  static const Color sage = Color(0xFFE2E9E5);
  static const Color surface = Colors.white;
  static const Color textSecondary = Color(0xFF5A6B65);
  static const Color border = Color(0xFFE0E7E3);
  static const Color danger = Color(0xFFC4372F);
  static const Color warning = Color(0xFFB2400F);

  static const BorderRadius radius = BorderRadius.all(Radius.circular(22));
  static const BorderRadius controlRadius = BorderRadius.all(Radius.circular(16));

  static Color statusColor(String status) {
    switch (status) {
      case 'pending':
      case 'late':
        return warning;
      case 'accepted':
      case 'preparing':
      case 'half_day':
        return goldDark;
      case 'ready':
      case 'dispatched':
      case 'delivered':
      case 'served':
      case 'present':
      case 'available':
        return deepGreen;
      case 'cancelled':
      case 'absent':
        return danger;
      default:
        return textSecondary;
    }
  }

  static ThemeData get lightTheme {
    const buttonShape = RoundedRectangleBorder(borderRadius: controlRadius);
    final buttonText = sans(15, weight: FontWeight.w700);

    return ThemeData(
      useMaterial3: true,
      colorScheme: ColorScheme.fromSeed(
        seedColor: pine,
        primary: pine,
        secondary: gold,
        surface: surface,
        error: danger,
      ),
      scaffoldBackgroundColor: cream,
      textTheme: GoogleFonts.albertSansTextTheme().apply(bodyColor: ink, displayColor: ink).copyWith(
            bodyMedium: sans(15, height: 1.35),
            titleLarge: sans(18, weight: FontWeight.w700),
            headlineSmall: sans(30, weight: FontWeight.w800, spacing: -0.6),
          ),
      appBarTheme: AppBarTheme(
        backgroundColor: cream,
        surfaceTintColor: Colors.transparent,
        foregroundColor: ink,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleTextStyle: sans(20, weight: FontWeight.w700),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: gold,
          foregroundColor: const Color(0xFF1D1503),
          disabledBackgroundColor: sage,
          disabledForegroundColor: textSecondary,
          elevation: 0,
          minimumSize: const Size(0, 48),
          padding: const EdgeInsets.symmetric(horizontal: 20),
          shape: buttonShape,
          textStyle: buttonText,
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: deepGreen,
          side: const BorderSide(color: border, width: 1.5),
          minimumSize: const Size(0, 48),
          padding: const EdgeInsets.symmetric(horizontal: 18),
          shape: buttonShape,
          textStyle: buttonText,
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(
          foregroundColor: deepGreen,
          minimumSize: const Size(0, 48),
          padding: const EdgeInsets.symmetric(horizontal: 12),
          shape: buttonShape,
          textStyle: buttonText,
        ),
      ),
      switchTheme: SwitchThemeData(
        thumbColor: const WidgetStatePropertyAll(Colors.white),
        thumbIcon: const WidgetStatePropertyAll(Icon(null)),
        trackColor: WidgetStateProperty.resolveWith(
          (s) => switch (s.contains(WidgetState.selected)) {
            // Paler when this role may not change it.
            true => s.contains(WidgetState.disabled) ? const Color(0xFFA5D0BF) : switchOn,
            false => s.contains(WidgetState.disabled) ? border : const Color(0xFFB9C6C0),
          },
        ),
        trackOutlineColor: const WidgetStatePropertyAll(Colors.transparent),
      ),
      dialogTheme: const DialogThemeData(
        backgroundColor: surface,
        surfaceTintColor: Colors.transparent,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.all(Radius.circular(26))),
      ),
      bottomSheetTheme: const BottomSheetThemeData(
        backgroundColor: surface,
        surfaceTintColor: Colors.transparent,
        showDragHandle: true,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(28))),
      ),
      snackBarTheme: SnackBarThemeData(
        backgroundColor: pine,
        behavior: SnackBarBehavior.floating,
        shape: buttonShape,
        contentTextStyle: sans(14, weight: FontWeight.w600, color: Colors.white),
      ),
      progressIndicatorTheme: const ProgressIndicatorThemeData(color: deepGreen),
      dividerTheme: const DividerThemeData(color: border, space: 1, thickness: 1),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: surface,
        hintStyle: sans(15, color: textSecondary),
        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 15),
        border: const OutlineInputBorder(borderRadius: controlRadius, borderSide: BorderSide.none),
        enabledBorder: const OutlineInputBorder(borderRadius: controlRadius, borderSide: BorderSide.none),
        focusedBorder: const OutlineInputBorder(
          borderRadius: controlRadius,
          borderSide: BorderSide(color: gold, width: 2),
        ),
      ),
      cardTheme: const CardThemeData(
        color: surface,
        elevation: 0,
        margin: EdgeInsets.zero,
        shape: RoundedRectangleBorder(borderRadius: radius),
      ),
    );
  }
}
