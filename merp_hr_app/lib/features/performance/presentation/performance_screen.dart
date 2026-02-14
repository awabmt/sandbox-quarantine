import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';

class PerformanceScreen extends ConsumerWidget {
  const PerformanceScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(title: l10n.performance),
      body: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          Card(
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(l10n.performance, style: Theme.of(context).textTheme.titleMedium?.copyWith(color: MerpColors.navyBlue, fontWeight: FontWeight.w600)),
                  const SizedBox(height: 12),
                  Text(
                    l10n.performancePlaceholder,
                    style: TextStyle(color: MerpColors.darkGray),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
