import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/widgets/merp_logo.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../hr/presentation/hr_provider.dart';
import '../../hr/data/hr_models.dart';

class DashboardScreen extends ConsumerWidget {
  const DashboardScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);
    final profileAsync = ref.watch(profileProvider);
    final attendanceAsync = ref.watch(attendanceTodayProvider);
    final leaveApprovalsAsync = ref.watch(approvalsLeaveProvider);
    final requestApprovalsAsync = ref.watch(approvalsRequestsProvider);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(
        title: l10n.dashboard,
        actions: [
          IconButton(icon: const Icon(Icons.notifications_outlined), onPressed: () {}),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: () async {
          ref.invalidate(profileProvider);
          ref.invalidate(attendanceTodayProvider);
          ref.invalidate(approvalsLeaveProvider);
          ref.invalidate(approvalsRequestsProvider);
        },
        child: ListView(
          padding: EdgeInsets.zero,
          children: [
            const _TopSlider(),
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 20, 20, 24),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  profileAsync.when(
                    data: (profile) => _WelcomeHeader(l10n: l10n, name: profile?.fullName),
                    loading: () => _WelcomeHeader(l10n: l10n, name: null),
                    error: (_, __) => _WelcomeHeader(l10n: l10n, name: null),
                  ),
                  const SizedBox(height: 20),
                  attendanceAsync.when(
                    data: (result) => _AttendanceCard(l10n: l10n, result: result),
                    loading: () => _AttendanceCard(l10n: l10n, result: null),
                    error: (_, __) => _AttendanceCard(l10n: l10n, result: null),
                  ),
                  const SizedBox(height: 16),
                  _PendingApprovalsCard(
                    l10n: l10n,
                    leaveAsync: leaveApprovalsAsync,
                    requestsAsync: requestApprovalsAsync,
                  ),
                  const SizedBox(height: 24),
                  Text(
                    l10n.today,
                    style: GoogleFonts.cairo(
                      fontSize: 18,
                      fontWeight: FontWeight.w700,
                      color: MerpColors.navyBlue,
                    ),
                  ),
                  const SizedBox(height: 14),
                  GridView.count(
                    shrinkWrap: true,
                    physics: const NeverScrollableScrollPhysics(),
                    crossAxisCount: 2,
                    mainAxisSpacing: 14,
                    crossAxisSpacing: 14,
                    childAspectRatio: 0.95,
                    children: [
                      _ActionCard(
                        icon: Icons.login_rounded,
                        label: l10n.checkIn,
                        color: MerpColors.success,
                        onTap: () => context.push('/attendance'),
                      ),
                      _ActionCard(
                        icon: Icons.logout_rounded,
                        label: l10n.checkOut,
                        color: MerpColors.teal,
                        onTap: () => context.push('/attendance'),
                      ),
                      _ActionCard(
                        icon: Icons.beach_access_rounded,
                        label: l10n.newLeave,
                        color: MerpColors.blue,
                        onTap: () => context.push('/leave/create'),
                      ),
                      _ActionCard(
                        icon: Icons.assignment_rounded,
                        label: l10n.newRequest,
                        color: MerpColors.info,
                        onTap: () => context.push('/requests/create'),
                      ),
                    ],
                  ),
                  const SizedBox(height: 28),
                  _NavSection(l10n: l10n),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

/// الاسلايدر العلوي – خلفية زرقاء غامقة مع شعار MERP (نسخة داكنة)
class _TopSlider extends StatelessWidget {
  const _TopSlider();

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(vertical: 28, horizontal: 24),
      decoration: BoxDecoration(
        color: MerpColors.navyBlue,
        boxShadow: [
          BoxShadow(
            color: MerpColors.navyBlue.withValues(alpha: 0.3),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: const Center(
        child: MerpLogoDark(
          height: 44,
          width: 160,
        ),
      ),
    );
  }
}

class _WelcomeHeader extends StatelessWidget {
  const _WelcomeHeader({required this.l10n, this.name});

  final AppLocalizations l10n;
  final String? name;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 4),
      child: Text.rich(
        TextSpan(
          text: '${l10n.welcome} ',
          style: GoogleFonts.cairo(
            fontSize: 22,
            color: MerpColors.darkGray,
            fontWeight: FontWeight.w500,
          ),
          children: [
            TextSpan(
              text: name ?? '...',
              style: GoogleFonts.cairo(
                fontSize: 22,
                color: MerpColors.navyBlue,
                fontWeight: FontWeight.bold,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _AttendanceCard extends StatelessWidget {
  const _AttendanceCard({required this.l10n, this.result});

  final AppLocalizations l10n;
  final ({String date, AttendanceToday? attendance})? result;

  @override
  Widget build(BuildContext context) {
    final att = result?.attendance;

    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
        side: BorderSide(color: MerpColors.lightGray.withValues(alpha: 0.6)),
      ),
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: MerpColors.teal.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Icon(Icons.schedule_rounded, color: MerpColors.teal, size: 24),
                ),
                const SizedBox(width: 14),
                Text(
                  l10n.today,
                  style: GoogleFonts.cairo(
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                    color: MerpColors.navyBlue,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            if (att == null || !att.hasCheckedIn)
              Text(
                l10n.attendanceNotCheckedIn,
                style: GoogleFonts.cairo(
                  fontSize: 15,
                  color: MerpColors.darkGray,
                  height: 1.4,
                ),
              )
            else ...[
              _RowLabel(l10n.attendanceCheckedInAt, att.checkIn ?? '—'),
              if (att.hasCheckedOut) _RowLabel(l10n.attendanceCheckedOutAt, att.checkOut ?? '—'),
              const SizedBox(height: 8),
              Row(
                children: [
                  if (att.workingHours > 0)
                    _Chip(label: '${att.workingHours.toStringAsFixed(1)}h', color: MerpColors.success),
                  if (att.lateMinutes > 0) ...[
                    const SizedBox(width: 8),
                    _Chip(label: '${att.lateMinutes} ${l10n.attendanceLateMinutes}', color: MerpColors.warning),
                  ],
                ],
              ),
            ],
          ],
        ),
      ),
    );
  }
}

class _RowLabel extends StatelessWidget {
  const _RowLabel(this.label, this.value);

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 6),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: GoogleFonts.cairo(color: MerpColors.darkGray, fontSize: 14)),
          Text(value, style: GoogleFonts.cairo(color: MerpColors.navyBlue, fontWeight: FontWeight.w600, fontSize: 14)),
        ],
      ),
    );
  }
}

class _Chip extends StatelessWidget {
  const _Chip({required this.label, required this.color});

  final String label;
  final Color color;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.15),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Text(label, style: GoogleFonts.cairo(color: color, fontSize: 13, fontWeight: FontWeight.w600)),
    );
  }
}

class _ActionCard extends StatelessWidget {
  const _ActionCard({
    required this.icon,
    required this.label,
    required this.color,
    required this.onTap,
  });

  final IconData icon;
  final String label;
  final Color color;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
        side: BorderSide(color: MerpColors.lightGray.withValues(alpha: 0.8)),
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: onTap,
          borderRadius: BorderRadius.circular(20),
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 16),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: color.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: Icon(icon, size: 28, color: color),
                ),
                const SizedBox(height: 10),
                Text(
                  label,
                  textAlign: TextAlign.center,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: GoogleFonts.cairo(
                    fontSize: 13,
                    fontWeight: FontWeight.w700,
                    color: MerpColors.navyBlue,
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

/// بطاقة طلبات بانتظار الموافقة – تربط لوحة التحكم بقسم الموافقات
class _PendingApprovalsCard extends StatelessWidget {
  const _PendingApprovalsCard({
    required this.l10n,
    required this.leaveAsync,
    required this.requestsAsync,
  });

  final AppLocalizations l10n;
  final AsyncValue<List<ApprovalLeaveItem>> leaveAsync;
  final AsyncValue<List<ApprovalRequestItem>> requestsAsync;

  @override
  Widget build(BuildContext context) {
    final leaveCount = leaveAsync.valueOrNull?.length ?? 0;
    final requestsCount = requestsAsync.valueOrNull?.length ?? 0;
    final total = leaveCount + requestsCount;

    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
        side: BorderSide(color: MerpColors.lightGray.withValues(alpha: 0.6)),
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => context.push('/approvals'),
          borderRadius: BorderRadius.circular(20),
          child: Padding(
            padding: const EdgeInsets.all(18),
            child: Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: MerpColors.warning.withValues(alpha: 0.15),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Icon(Icons.pending_actions_rounded, size: 28, color: MerpColors.warning),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        l10n.pendingApprovals,
                        style: GoogleFonts.cairo(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: MerpColors.navyBlue,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        total == 0
                            ? l10n.noPendingItems
                            : l10n.itemsAwaitingApproval(total),
                        style: GoogleFonts.cairo(
                          fontSize: 13,
                          color: MerpColors.darkGray,
                        ),
                      ),
                    ],
                  ),
                ),
                if (total > 0)
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                    decoration: BoxDecoration(
                      color: MerpColors.teal.withValues(alpha: 0.12),
                      borderRadius: BorderRadius.circular(10),
                    ),
                    child: Text(
                      '$total',
                      style: GoogleFonts.cairo(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                        color: MerpColors.teal,
                      ),
                    ),
                  ),
                const SizedBox(width: 8),
                Icon(Icons.chevron_right_rounded, color: MerpColors.teal, size: 28),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _NavSection extends StatelessWidget {
  const _NavSection({required this.l10n});

  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context) {
    final items = [
      (Icons.person_outline_rounded, l10n.profile, '/profile'),
      (Icons.calendar_today_rounded, l10n.attendance, '/attendance'),
      (Icons.beach_access_rounded, l10n.leave, '/leave'),
      (Icons.assignment_rounded, l10n.requests, '/requests'),
      (Icons.check_circle_outline_rounded, l10n.approvals, '/approvals'),
      (Icons.assessment_rounded, l10n.performance, '/performance'),
    ];

    return Column(
      children: items
          .map((e) => Card(
                elevation: 0,
                margin: const EdgeInsets.only(bottom: 10),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(16),
                  side: BorderSide(color: MerpColors.lightGray.withValues(alpha: 0.6)),
                ),
                child: ListTile(
                  contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
                  leading: Icon(e.$1, color: MerpColors.teal, size: 24),
                  title: Text(
                    e.$2,
                    style: GoogleFonts.cairo(fontWeight: FontWeight.w600, fontSize: 16, color: MerpColors.navyBlue),
                  ),
                  trailing: const Icon(Icons.chevron_right_rounded, color: MerpColors.gray),
                  onTap: () => context.push(e.$3),
                ),
              ))
          .toList(),
    );
  }
}
