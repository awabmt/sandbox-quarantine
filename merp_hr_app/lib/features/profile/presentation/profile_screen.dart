import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../../../core/localization/locale_provider.dart';
import '../../hr/data/hr_models.dart';
import '../../hr/presentation/hr_provider.dart';

class ProfileScreen extends ConsumerWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);
    final profileAsync = ref.watch(profileProvider);
    final locale = ref.watch(localeProvider);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(title: l10n.profile),
      body: RefreshIndicator(
        onRefresh: () async => ref.invalidate(profileProvider),
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            profileAsync.when(
              data: (profile) => _ProfileHeader(profile: profile),
              loading: () => const _ProfileHeaderPlaceholder(),
              error: (_, __) => const _ProfileHeaderPlaceholder(),
            ),
            const SizedBox(height: 24),
            Card(
              child: Column(
                children: [
                  ListTile(
                    leading: const Icon(Icons.language_rounded, color: MerpColors.teal),
                    title: Text(l10n.language, style: const TextStyle(fontWeight: FontWeight.w500, color: MerpColors.navyBlue)),
                    subtitle: Text(locale?.languageCode == 'ar' ? l10n.arabic : l10n.english, style: TextStyle(color: MerpColors.darkGray, fontSize: 13)),
                    trailing: Switch(
                      value: locale?.languageCode == 'ar',
                      onChanged: (_) => ref.read(localeProvider.notifier).toggleLanguage(),
                      activeColor: MerpColors.teal,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 16),
            profileAsync.when(
              data: (profile) {
                if (profile == null) return const SizedBox.shrink();
                return _ProfileDetailsCard(l10n: l10n, profile: profile);
              },
              loading: () => const Center(child: Padding(padding: EdgeInsets.all(24), child: CircularProgressIndicator())),
              error: (_, __) => Card(
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Text(l10n.errorUnknown, style: TextStyle(color: MerpColors.danger)),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _ProfileHeader extends StatelessWidget {
  const _ProfileHeader({this.profile});

  final HrProfile? profile;

  @override
  Widget build(BuildContext context) {
    final name = profile?.fullName ?? '—';
    final position = profile?.positionTitle ?? '—';

    return Column(
      children: [
        CircleAvatar(
          radius: 48,
          backgroundColor: MerpColors.teal.withValues(alpha: 0.2),
          child: Text(
            name.isNotEmpty ? name.substring(0, 1).toUpperCase() : '?',
            style: const TextStyle(fontSize: 36, fontWeight: FontWeight.bold, color: MerpColors.teal),
          ),
        ),
        const SizedBox(height: 16),
        Text(
          name,
          style: Theme.of(context).textTheme.titleLarge?.copyWith(
                fontWeight: FontWeight.bold,
                color: MerpColors.navyBlue,
              ),
          textAlign: TextAlign.center,
        ),
        const SizedBox(height: 4),
        Text(
          position,
          style: TextStyle(color: MerpColors.darkGray, fontSize: 15),
          textAlign: TextAlign.center,
        ),
      ],
    );
  }
}

class _ProfileHeaderPlaceholder extends StatelessWidget {
  const _ProfileHeaderPlaceholder();

  @override
  Widget build(BuildContext context) {
    return const Column(
      children: [
        CircleAvatar(radius: 48, backgroundColor: MerpColors.lightGray, child: Icon(Icons.person, size: 48, color: MerpColors.gray)),
        SizedBox(height: 16),
        SizedBox(height: 24, width: 160, child: ColoredBox(color: MerpColors.lightGray)),
        SizedBox(height: 8),
        SizedBox(height: 18, width: 100, child: ColoredBox(color: MerpColors.lightGray)),
      ],
    );
  }
}

class _ProfileDetailsCard extends StatelessWidget {
  const _ProfileDetailsCard({required this.l10n, required this.profile});

  final AppLocalizations l10n;
  final HrProfile profile;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _Row(l10n.employeeNumber, profile.employeeNumber),
            _Row(l10n.email, profile.email),
            if (profile.phone != null && profile.phone.toString().isNotEmpty) _Row(l10n.phone, profile.phone.toString()),
            _Row(l10n.department, profile.departmentName ?? '—'),
            _Row(l10n.position, profile.positionTitle ?? '—'),
            if (profile.hireDate != null) _Row(l10n.hireDate, profile.hireDate!),
            _Row(l10n.status, profile.employmentStatus ?? '—'),
          ],
        ),
      ),
    );
  }
}

class _Row extends StatelessWidget {
  const _Row(this.label, this.value);

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 14),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 120,
            child: Text(label, style: TextStyle(color: MerpColors.darkGray, fontSize: 14)),
          ),
          Expanded(
            child: Text(value, style: const TextStyle(color: MerpColors.navyBlue, fontWeight: FontWeight.w500, fontSize: 14)),
          ),
        ],
      ),
    );
  }
}
