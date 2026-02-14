import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../hr/presentation/hr_provider.dart';
import '../../hr/data/hr_models.dart';

class LeaveListScreen extends ConsumerWidget {
  const LeaveListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);
    final async = ref.watch(leaveRequestsProvider);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(
        title: l10n.leave,
        actions: [
          IconButton(
            icon: const Icon(Icons.add_rounded),
            onPressed: () => context.push('/leave/create'),
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: () async => ref.invalidate(leaveRequestsProvider),
        child: async.when(
          data: (list) => list.isEmpty
              ? _EmptyState(l10n: l10n)
              : ListView.builder(
                  padding: const EdgeInsets.fromLTRB(20, 16, 20, 100),
                  itemCount: list.length,
                  itemBuilder: (_, i) => _LeaveCard(
                    item: list[i],
                    l10n: l10n,
                  ),
                ),
          loading: () => const Center(child: CircularProgressIndicator(color: MerpColors.teal)),
          error: (_, __) => Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(Icons.error_outline_rounded, size: 48, color: MerpColors.danger),
                const SizedBox(height: 12),
                Text(l10n.errorUnknown, style: GoogleFonts.cairo(color: MerpColors.danger)),
              ],
            ),
          ),
        ),
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => context.push('/leave/create'),
        backgroundColor: MerpColors.teal,
        icon: const Icon(Icons.add_rounded, color: Colors.white),
        label: Text(l10n.newLeave, style: GoogleFonts.cairo(color: Colors.white, fontWeight: FontWeight.w600)),
      ),
    );
  }
}

class _EmptyState extends StatelessWidget {
  const _EmptyState({required this.l10n});

  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Container(
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                color: MerpColors.blue.withValues(alpha: 0.1),
                shape: BoxShape.circle,
              ),
              child: Icon(Icons.beach_access_rounded, size: 56, color: MerpColors.blue),
            ),
            const SizedBox(height: 20),
            Text(
              l10n.noLeaveRequests,
              textAlign: TextAlign.center,
              style: GoogleFonts.cairo(fontSize: 16, color: MerpColors.darkGray),
            ),
          ],
        ),
      ),
    );
  }
}

class _LeaveCard extends StatelessWidget {
  const _LeaveCard({required this.item, required this.l10n});

  final LeaveRequestItem item;
  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context) {
    final statusColor = _statusColor(item.status);
    final statusBg = statusColor.withValues(alpha: 0.12);

    return Card(
      margin: const EdgeInsets.only(bottom: 14),
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
        side: BorderSide(color: MerpColors.lightGray),
      ),
      child: Padding(
        padding: const EdgeInsets.all(18),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: MerpColors.blue.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Icon(Icons.beach_access_rounded, size: 24, color: MerpColors.blue),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        l10n.leaveTypeLabel(item.leaveType),
                        style: GoogleFonts.cairo(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: MerpColors.navyBlue,
                        ),
                      ),
                      const SizedBox(height: 6),
                      Text(
                        '${item.startDate} – ${item.endDate}',
                        style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.darkGray),
                      ),
                      if (item.daysCount != null) ...[
                        const SizedBox(height: 4),
                        Text(
                          '${l10n.daysCount}: ${item.daysCount}',
                          style: GoogleFonts.cairo(fontSize: 12, color: MerpColors.gray),
                        ),
                      ],
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                  decoration: BoxDecoration(
                    color: statusBg,
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Text(
                    _statusLabel(l10n, item.status),
                    style: GoogleFonts.cairo(
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      color: statusColor,
                    ),
                  ),
                ),
              ],
            ),
            if (item.reason != null && item.reason!.isNotEmpty) ...[
              const SizedBox(height: 12),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: MerpColors.lightGray.withValues(alpha: 0.6),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Text(
                  item.reason!,
                  style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.darkGray, height: 1.4),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  static Color _statusColor(String s) {
    if (s.contains('approved') || s.contains('موافق')) return MerpColors.success;
    if (s.contains('reject') || s.contains('مرفوض')) return MerpColors.danger;
    return MerpColors.warning;
  }

  static String _statusLabel(AppLocalizations l10n, String s) {
    if (s.contains('approved') || s.contains('موافق')) return l10n.approved;
    if (s.contains('reject') || s.contains('مرفوض')) return l10n.rejected;
    return l10n.pending;
  }
}
