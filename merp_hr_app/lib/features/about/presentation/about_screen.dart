import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/widgets/merp_logo.dart';
import '../../../../core/localization/app_localizations.dart';

/// صفحة معلومات التطبيق – حول MERP HR
class AboutScreen extends StatelessWidget {
  const AboutScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(
        title: l10n.aboutApp,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.fromLTRB(24, 24, 24, 40),
        child: Column(
          children: [
            const SizedBox(height: 20),
            Container(
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(24),
                boxShadow: [
                  BoxShadow(
                    color: MerpColors.teal.withValues(alpha: 0.12),
                    blurRadius: 20,
                    offset: const Offset(0, 8),
                  ),
                ],
                border: Border.all(
                  color: MerpColors.teal.withValues(alpha: 0.2),
                  width: 1,
                ),
              ),
              child: const Center(
                child: MerpLogoImage(height: 72, width: 180),
              ),
            ),
            const SizedBox(height: 28),
            Text(
              l10n.appName,
              style: GoogleFonts.cairo(
                fontSize: 24,
                fontWeight: FontWeight.w800,
                color: MerpColors.navyBlue,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              '${l10n.version} 1.0.0',
              style: GoogleFonts.cairo(
                fontSize: 14,
                color: MerpColors.gray,
                fontWeight: FontWeight.w500,
              ),
            ),
            const SizedBox(height: 32),
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: MerpColors.lightGray.withValues(alpha: 0.6),
                borderRadius: BorderRadius.circular(16),
                border: Border.all(
                  color: MerpColors.lightGray,
                ),
              ),
              child: Text(
                l10n.aboutDescription,
                textAlign: TextAlign.center,
                style: GoogleFonts.cairo(
                  fontSize: 15,
                  height: 1.6,
                  color: MerpColors.darkGray,
                ),
              ),
            ),
            const SizedBox(height: 24),
            _InfoRow(
              icon: Icons.support_agent_rounded,
              label: l10n.aboutContact,
              value: l10n.aboutContactValue,
            ),
          ],
        ),
      ),
    );
  }
}

class _InfoRow extends StatelessWidget {
  const _InfoRow({
    required this.icon,
    required this.label,
    required this.value,
  });

  final IconData icon;
  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: MerpColors.lightGray),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(
              color: MerpColors.teal.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(icon, size: 24, color: MerpColors.teal),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  label,
                  style: GoogleFonts.cairo(
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                    color: MerpColors.navyBlue,
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  value,
                  style: GoogleFonts.cairo(
                    fontSize: 14,
                    height: 1.4,
                    color: MerpColors.darkGray,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
