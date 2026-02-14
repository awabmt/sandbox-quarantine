import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

/// MERP brand colors – هوية MERP البصرية
class MerpColors {
  static const Color navyBlue = Color(0xFF1E3A5F);
  static const Color teal = Color(0xFF17A2B8);
  static const Color blue = Color(0xFF2563EB);
  static const Color success = Color(0xFF10B981);
  static const Color warning = Color(0xFFF59E0B);
  static const Color danger = Color(0xFFEF4444);
  static const Color info = Color(0xFF3B82F6);
  static const Color dark = Color(0xFF0F1F2E);
  static const Color darkGray = Color(0xFF475569);
  static const Color gray = Color(0xFF94A3B8);
  static const Color lightGray = Color(0xFFF1F5F9);
  static const Color light = Color(0xFFF8FAFC);
}

/// خط كايرو للهوية – Cairo font for MERP identity
TextStyle _cairo(TextStyle? base, {double? fontSize, FontWeight? fontWeight, Color? color}) {
  return GoogleFonts.cairo(
    textStyle: base,
    fontSize: fontSize ?? base?.fontSize,
    fontWeight: fontWeight ?? base?.fontWeight,
    color: color ?? base?.color,
  );
}

class MerpTheme {
  static ThemeData get light {
    final base = ThemeData(useMaterial3: true);
    final colorScheme = ColorScheme.fromSeed(
      seedColor: MerpColors.teal,
      primary: MerpColors.teal,
      secondary: MerpColors.blue,
      surface: MerpColors.light,
      error: MerpColors.danger,
      onPrimary: Colors.white,
      onSecondary: Colors.white,
      onSurface: MerpColors.dark,
      onError: Colors.white,
      brightness: Brightness.light,
    );
    final textTheme = GoogleFonts.cairoTextTheme(base.textTheme);

    return ThemeData(
      useMaterial3: true,
      colorScheme: colorScheme,
      textTheme: textTheme,
      primaryTextTheme: textTheme,
      scaffoldBackgroundColor: MerpColors.light,
      appBarTheme: AppBarTheme(
        backgroundColor: MerpColors.navyBlue,
        foregroundColor: Colors.white,
        elevation: 0,
        centerTitle: true,
        titleTextStyle: _cairo(const TextStyle(fontSize: 20, fontWeight: FontWeight.w600, color: Colors.white)),
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      cardTheme: CardThemeData(
        color: Colors.white,
        elevation: 0,
        shadowColor: MerpColors.gray.withValues(alpha: 0.08),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        margin: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
        clipBehavior: Clip.antiAlias,
      ),
      listTileTheme: ListTileThemeData(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 6),
        minLeadingWidth: 44,
        titleTextStyle: _cairo(const TextStyle(fontSize: 16, fontWeight: FontWeight.w500)),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: MerpColors.teal,
          foregroundColor: Colors.white,
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          elevation: 0,
          textStyle: _cairo(const TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
        ),
      ),
      filledButtonTheme: FilledButtonThemeData(
        style: FilledButton.styleFrom(
          backgroundColor: MerpColors.teal,
          foregroundColor: Colors.white,
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          textStyle: _cairo(const TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: MerpColors.lightGray,
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: MerpColors.gray),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: MerpColors.teal, width: 2),
        ),
        contentPadding: const EdgeInsets.symmetric(horizontal: 18, vertical: 16),
        labelStyle: _cairo(const TextStyle(color: MerpColors.darkGray)),
        hintStyle: _cairo(const TextStyle(color: MerpColors.gray)),
      ),
    );
  }

  static ThemeData get dark {
    final base = ThemeData(useMaterial3: true, brightness: Brightness.dark);
    final textTheme = GoogleFonts.cairoTextTheme(base.textTheme);
    return ThemeData(
      useMaterial3: true,
      brightness: Brightness.dark,
      textTheme: textTheme,
      colorScheme: ColorScheme.dark(
        primary: MerpColors.teal,
        secondary: MerpColors.blue,
        surface: MerpColors.dark,
        error: MerpColors.danger,
        onPrimary: Colors.white,
        onSecondary: Colors.white,
        onSurface: MerpColors.lightGray,
        onError: Colors.white,
      ),
      scaffoldBackgroundColor: MerpColors.dark,
      appBarTheme: AppBarTheme(
        backgroundColor: MerpColors.navyBlue,
        foregroundColor: Colors.white,
        elevation: 0,
        titleTextStyle: _cairo(const TextStyle(fontSize: 20, fontWeight: FontWeight.w600, color: Colors.white)),
      ),
      cardTheme: CardThemeData(
        color: MerpColors.navyBlue.withValues(alpha: 0.5),
        elevation: 0,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        margin: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: MerpColors.teal,
          foregroundColor: Colors.white,
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          textStyle: _cairo(const TextStyle(fontSize: 16, fontWeight: FontWeight.w600)),
        ),
      ),
    );
  }
}
