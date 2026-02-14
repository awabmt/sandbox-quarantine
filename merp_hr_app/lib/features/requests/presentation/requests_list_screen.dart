import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../hr/presentation/hr_provider.dart';
import '../../hr/data/hr_models.dart';

class RequestsListScreen extends ConsumerWidget {
  const RequestsListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);
    final async = ref.watch(requestsProvider);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(
        title: l10n.requests,
        actions: [
          IconButton(
            icon: const Icon(Icons.add_rounded),
            onPressed: () => context.push('/requests/create'),
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: () async => ref.invalidate(requestsProvider),
        child: async.when(
          data: (list) => list.isEmpty
              ? _EmptyState(l10n: l10n)
              : ListView.builder(
                  padding: const EdgeInsets.fromLTRB(20, 16, 20, 100),
                  itemCount: list.length,
                  itemBuilder: (_, i) => _RequestCard(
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
        onPressed: () => context.push('/requests/create'),
        backgroundColor: MerpColors.teal,
        icon: const Icon(Icons.add_rounded, color: Colors.white),
        label: Text(l10n.newRequest, style: GoogleFonts.cairo(color: Colors.white, fontWeight: FontWeight.w600)),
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
                color: MerpColors.teal.withValues(alpha: 0.1),
                shape: BoxShape.circle,
              ),
              child: Icon(Icons.assignment_outlined, size: 56, color: MerpColors.teal),
            ),
            const SizedBox(height: 20),
            Text(
              l10n.noRequests,
              textAlign: TextAlign.center,
              style: GoogleFonts.cairo(
                fontSize: 16,
                color: MerpColors.darkGray,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _RequestCard extends StatelessWidget {
  const _RequestCard({required this.item, required this.l10n});

  final HrRequestItem item;
  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context) {
    final statusColor = _statusColor(item.status);
    final statusBg = statusColor.withValues(alpha: 0.15);
    final iconData = _iconForType(item.requestType);
    final typeLabel = l10n.requestTypeLabel(item.requestType);
    final dateStr = item.createdAt != null ? _formatDate(item.createdAt!) : null;

    return Card(
      margin: const EdgeInsets.only(bottom: 16),
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
        side: BorderSide(color: statusColor.withValues(alpha: 0.25), width: 1),
      ),
      color: Colors.white,
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      colors: [
                        MerpColors.teal.withValues(alpha: 0.2),
                        MerpColors.blue.withValues(alpha: 0.15),
                      ],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Icon(iconData, size: 26, color: MerpColors.teal),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        typeLabel,
                        style: GoogleFonts.cairo(
                          fontSize: 17,
                          fontWeight: FontWeight.w700,
                          color: MerpColors.navyBlue,
                          height: 1.3,
                        ),
                      ),
                      if (dateStr != null) ...[
                        const SizedBox(height: 8),
                        Row(
                          children: [
                            Icon(Icons.calendar_today_rounded, size: 14, color: MerpColors.gray),
                            const SizedBox(width: 6),
                            Text(
                              '${l10n.appliedOn}: $dateStr',
                              style: GoogleFonts.cairo(
                                fontSize: 13,
                                color: MerpColors.darkGray,
                              ),
                            ),
                          ],
                        ),
                      ],
                      if (item.title != null && item.title!.isNotEmpty) ...[
                        const SizedBox(height: 6),
                        Text(
                          item.title!,
                          style: GoogleFonts.cairo(
                            fontSize: 14,
                            color: MerpColors.darkGray,
                            fontWeight: FontWeight.w500,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: statusBg,
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: statusColor.withValues(alpha: 0.4)),
                  ),
                  child: Text(
                    _statusLabel(item.status),
                    style: GoogleFonts.cairo(
                      fontSize: 12,
                      fontWeight: FontWeight.w700,
                      color: statusColor,
                    ),
                  ),
                ),
              ],
            ),
            if (item.body != null && item.body!.isNotEmpty) ...[
              const SizedBox(height: 14),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
                decoration: BoxDecoration(
                  color: MerpColors.teal.withValues(alpha: 0.06),
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: MerpColors.teal.withValues(alpha: 0.2)),
                ),
                child: Text(
                  item.body!,
                  style: GoogleFonts.cairo(
                    fontSize: 13,
                    color: MerpColors.darkGray,
                    height: 1.45,
                  ),
                  maxLines: 3,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Color _statusColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('approv') || s == 'موافق' || s == 'approved') return MerpColors.success;
    if (s.contains('reject') || s == 'مرفوض' || s == 'rejected') return MerpColors.danger;
    return MerpColors.warning;
  }

  String _statusLabel(String status) {
    final s = status.toLowerCase();
    if (s.contains('approv') || s == 'موافق' || s == 'approved') return l10n.approved;
    if (s.contains('reject') || s == 'مرفوض' || s == 'rejected') return l10n.rejected;
    return l10n.pending;
  }

  IconData _iconForType(String type) {
    final t = type.toLowerCase();
    if (t.contains('leave') || type.contains('إجازة')) return Icons.beach_access_rounded;
    if (t.contains('attendance') || type.contains('حضور')) return Icons.schedule_rounded;
    if (t.contains('remote') || t.contains('work')) return Icons.work_outline_rounded;
    if (t.contains('overtime')) return Icons.access_time_rounded;
    if (t.contains('permission')) return Icons.lock_open_rounded;
    if (t.contains('transfer')) return Icons.swap_horiz_rounded;
    if (type == 'residency_renewal') return Icons.badge_rounded;
    if (type == 'exit_return') return Icons.flight_takeoff_rounded;
    if (type == 'final_exit') return Icons.exit_to_app_rounded;
    if (type == 'transfer_sponsorship') return Icons.swap_horiz_rounded;
    return Icons.assignment_rounded;
  }

  String _formatDate(String dateStr) {
    try {
      final d = DateTime.tryParse(dateStr);
      if (d != null) return '${d.day}/${d.month}/${d.year}';
    } catch (_) {}
    return dateStr;
  }
}
