import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class StaffTheme {
  // Brand colors from The Stove Club theme
  static const Color gold = Color(0xFFBB961F);
  static const Color goldDark = Color(0xFF9A7B18);
  static const Color ink = Color(0xFF161616);
  static const Color cream = Color(0xFFF1F2EC);
  static const Color sage = Color(0xFFEEF0E9);
  static const Color deepGreen = Color(0xFF14532D);
  static const Color darkBg = Color(0xFF0E0E0B);
  static const Color surface = Colors.white;
  static const Color textSecondary = Color(0xFF5F6368);
  static const Color border = Color(0xFFE7E5DC);
  static const Color goldLine = Color(0x80C9A86A);
  static const Color danger = Color(0xFFB91C1C);
  static const Color warning = Color(0xFFD97706);

  /// The website uses square corners everywhere.
  static const BorderRadius radius = BorderRadius.zero;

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

    final buttonText = GoogleFonts.lato(fontWeight: FontWeight.w900, fontSize: 13, letterSpacing: 0.8);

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
          shape: const RoundedRectangleBorder(borderRadius: radius),
          textStyle: buttonText,
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: ink,
          side: const BorderSide(color: gold),
          shape: const RoundedRectangleBorder(borderRadius: radius),
          textStyle: buttonText,
        ),
      ),
      chipTheme: const ChipThemeData(
        side: BorderSide(color: border),
        shape: RoundedRectangleBorder(borderRadius: radius),
      ),
      navigationBarTheme: NavigationBarThemeData(
        indicatorShape: const RoundedRectangleBorder(borderRadius: radius),
        labelTextStyle: WidgetStatePropertyAll(
          GoogleFonts.lato(fontSize: 12, fontWeight: FontWeight.w700, color: ink),
        ),
      ),
      dialogTheme: const DialogThemeData(
        backgroundColor: surface,
        shape: RoundedRectangleBorder(borderRadius: radius),
      ),
      bottomSheetTheme: const BottomSheetThemeData(
        backgroundColor: surface,
        shape: RoundedRectangleBorder(borderRadius: radius),
      ),
      snackBarTheme: const SnackBarThemeData(backgroundColor: ink),
      dividerTheme: const DividerThemeData(color: border),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: surface,
        border: OutlineInputBorder(
          borderRadius: radius,
          borderSide: const BorderSide(color: border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: radius,
          borderSide: const BorderSide(color: border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: radius,
          borderSide: const BorderSide(color: gold, width: 2),
        ),
      ),
      cardTheme: CardThemeData(
        color: surface,
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: radius,
          side: const BorderSide(color: border),
        ),
      ),
    );
  }
}
