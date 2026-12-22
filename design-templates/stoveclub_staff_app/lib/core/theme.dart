import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class StaffTheme {
  // Brand colors from The Stove Club theme
  static const Color gold = Color(0xFFBB961F);
  static const Color ink = Color(0xFF161616);
  static const Color cream = Color(0xFFF1F2EC);
  static const Color sage = Color(0xFFEEF0E9);
  static const Color deepGreen = Color(0xFF14532D);
  static const Color darkBg = Color(0xFF0E0E0B);
  static const Color surface = Colors.white;
  static const Color textSecondary = Color(0xFF5F6368);
  static const Color border = Color(0xFFDDE0D5);
  static const Color danger = Color(0xFFB91C1C);
  static const Color warning = Color(0xFFD97706);

  static Color statusColor(String status) {
    switch (status) {
      case 'pending':
        return warning;
      case 'accepted':
        return const Color(0xFF2563EB);
      case 'preparing':
        return const Color(0xFF7C3AED);
      case 'ready':
        return deepGreen;
      case 'dispatched':
        return const Color(0xFF0284C7);
      case 'delivered':
      case 'served':
        return const Color(0xFF15803D);
      case 'cancelled':
        return danger;
      default:
        return textSecondary;
    }
  }

  static ThemeData get lightTheme {
    final bodyTheme = GoogleFonts.latoTextTheme().apply(
      bodyColor: ink,
      displayColor: ink,
    );

    return ThemeData(
      useMaterial3: true,
      colorScheme: ColorScheme.fromSeed(
        seedColor: gold,
        primary: gold,
        secondary: deepGreen,
        surface: surface,
        brightness: Brightness.light,
      ),
      scaffoldBackgroundColor: cream,
      textTheme: bodyTheme.copyWith(
        headlineSmall: GoogleFonts.playfairDisplay(
          fontWeight: FontWeight.w700,
          color: ink,
        ),
        titleLarge: GoogleFonts.playfairDisplay(
          fontWeight: FontWeight.w700,
          color: ink,
        ),
      ),
      appBarTheme: AppBarTheme(
        backgroundColor: ink,
        foregroundColor: Colors.white,
        elevation: 0,
        titleTextStyle: GoogleFonts.playfairDisplay(
          fontSize: 20,
          fontWeight: FontWeight.w700,
          color: Colors.white,
        ),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: gold,
          foregroundColor: ink,
          elevation: 0,
          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 13),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          textStyle: GoogleFonts.lato(fontWeight: FontWeight.w800, fontSize: 14),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: surface,
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: gold, width: 2),
        ),
      ),
      cardTheme: CardThemeData(
        color: surface,
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(14),
          side: const BorderSide(color: border),
        ),
      ),
    );
  }
}
