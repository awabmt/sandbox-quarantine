import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import '../theme/merp_theme.dart';

/// مسار شعار MERP (صورة)
const String kMerpLogoAsset = 'assets/images/merp_logo.png';

/// مسار شعار MERP للخلفية الداكنة (سلايدر / شريط علوي)
const String kMerpLogoDarkAsset = 'assets/images/merp_logo_dark.png';

/// شعار MERP كصورة – للشاشة الأولى والتحميل وتسجيل الدخول
class MerpLogoImage extends StatelessWidget {
  const MerpLogoImage({
    super.key,
    this.width,
    this.height,
    this.fit = BoxFit.contain,
  });

  final double? width;
  final double? height;
  final BoxFit fit;

  @override
  Widget build(BuildContext context) {
    return Image.asset(
      kMerpLogoAsset,
      width: width,
      height: height,
      fit: fit,
      errorBuilder: (_, __, ___) => MerpLogo(size: LogoSize.large, color: MerpColors.navyBlue, showHr: true),
    );
  }
}

/// شعار MERP – نص (كايرو) كبديل عند عدم توفر الصورة
class MerpLogo extends StatelessWidget {
  const MerpLogo({
    super.key,
    this.size = LogoSize.medium,
    this.color,
    this.showHr = true,
  });

  final LogoSize size;
  final Color? color;
  final bool showHr;

  @override
  Widget build(BuildContext context) {
    final c = color ?? MerpColors.light;
    final isSmall = size == LogoSize.small;
    final isLarge = size == LogoSize.large;
    final mainStyle = GoogleFonts.cairo(
      fontSize: isSmall ? 18 : (isLarge ? 28 : 22),
      fontWeight: FontWeight.bold,
      color: c,
      letterSpacing: 1.2,
    );
    final subStyle = GoogleFonts.cairo(
      fontSize: isSmall ? 12 : (isLarge ? 16 : 14),
      fontWeight: FontWeight.w600,
      color: c.withValues(alpha: 0.9),
      letterSpacing: 2,
    );
    return RichText(
      textAlign: TextAlign.center,
      text: TextSpan(
        style: mainStyle,
        children: [
          const TextSpan(text: 'MERP'),
          if (showHr) TextSpan(text: '  HR', style: subStyle),
        ],
      ),
    );
  }
}

enum LogoSize { small, medium, large }

/// شعار MERP للخلفية الداكنة – للاسلايدر العلوي (أبيض + أيقونة)
class MerpLogoDark extends StatelessWidget {
  const MerpLogoDark({
    super.key,
    this.width,
    this.height,
    this.fit = BoxFit.contain,
  });

  final double? width;
  final double? height;
  final BoxFit fit;

  @override
  Widget build(BuildContext context) {
    return Image.asset(
      kMerpLogoDarkAsset,
      width: width,
      height: height,
      fit: fit,
      errorBuilder: (_, __, ___) => MerpLogo(
        size: LogoSize.large,
        color: Colors.white,
        showHr: true,
      ),
    );
  }
}

/// شعار في صندوق للـ AppBar أو الدراور – يفضّل الصورة إن وُجدت
class MerpLogoBadge extends StatelessWidget {
  const MerpLogoBadge({super.key, this.compact = false});

  final bool compact;

  @override
  Widget build(BuildContext context) {
    final size = compact ? 36.0 : 44.0;
    return Container(
      padding: EdgeInsets.symmetric(horizontal: compact ? 8 : 10, vertical: compact ? 4 : 6),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.15),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.white.withValues(alpha: 0.3), width: 1),
      ),
      child: Image.asset(
        kMerpLogoAsset,
        width: size,
        height: size,
        fit: BoxFit.contain,
        errorBuilder: (_, __, ___) => MerpLogo(size: compact ? LogoSize.small : LogoSize.medium, color: Colors.white, showHr: true),
      ),
    );
  }
}
