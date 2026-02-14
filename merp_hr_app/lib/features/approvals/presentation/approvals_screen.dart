import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../hr/presentation/hr_provider.dart';
import '../../hr/data/hr_models.dart';

class ApprovalsScreen extends ConsumerWidget {
  const ApprovalsScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = AppLocalizations.of(context);
    final scope = MerpShellScope.of(context);

    return DefaultTabController(
      length: 2,
      child: Scaffold(
        backgroundColor: MerpColors.light,
        appBar: AppBar(
          leading: scope != null
              ? IconButton(icon: const Icon(Icons.menu_rounded), onPressed: scope.openDrawer)
              : null,
          title: Text(l10n.approvals, style: GoogleFonts.cairo(fontWeight: FontWeight.w700)),
          bottom: TabBar(
            tabs: [
              Tab(child: Text(l10n.leave, style: GoogleFonts.cairo())),
              Tab(child: Text(l10n.requests, style: GoogleFonts.cairo())),
            ],
            indicatorColor: Colors.white,
            labelColor: Colors.white,
            unselectedLabelColor: Colors.white70,
          ),
        ),
        body: TabBarView(
          children: [
            _LeaveApprovalsList(l10n: l10n),
            _RequestApprovalsList(l10n: l10n),
          ],
        ),
      ),
    );
  }
}

class _LeaveApprovalsList extends ConsumerWidget {
  const _LeaveApprovalsList({required this.l10n});

  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final async = ref.watch(approvalsLeaveProvider);

    return async.when(
      data: (list) => list.isEmpty
          ? _EmptyApprovals(
              message: l10n.noLeavePending,
              icon: Icons.beach_access_rounded,
            )
          : RefreshIndicator(
              onRefresh: () async => ref.invalidate(approvalsLeaveProvider),
              child: ListView.builder(
                padding: const EdgeInsets.fromLTRB(20, 16, 20, 24),
                itemCount: list.length,
                itemBuilder: (_, i) => _LeaveApprovalCard(item: list[i], l10n: l10n),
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
    );
  }

}

class _RequestApprovalsList extends ConsumerWidget {
  const _RequestApprovalsList({required this.l10n});

  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final async = ref.watch(approvalsRequestsProvider);

    return async.when(
      data: (list) => list.isEmpty
          ? _EmptyApprovals(
              message: l10n.noRequestsPending,
              icon: Icons.assignment_rounded,
            )
          : RefreshIndicator(
              onRefresh: () async => ref.invalidate(approvalsRequestsProvider),
              child: ListView.builder(
                padding: const EdgeInsets.fromLTRB(20, 16, 20, 24),
                itemCount: list.length,
                itemBuilder: (_, i) => _RequestApprovalCard(item: list[i], l10n: l10n),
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
    );
  }

}

class _EmptyApprovals extends StatelessWidget {
  const _EmptyApprovals({required this.message, required this.icon});

  final String message;
  final IconData icon;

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
              child: Icon(icon, size: 56, color: MerpColors.teal),
            ),
            const SizedBox(height: 20),
            Text(
              message,
              textAlign: TextAlign.center,
              style: GoogleFonts.cairo(fontSize: 16, color: MerpColors.darkGray),
            ),
          ],
        ),
      ),
    );
  }
}

class _LeaveApprovalCard extends StatelessWidget {
  const _LeaveApprovalCard({required this.item, required this.l10n});

  final ApprovalLeaveItem item;
  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context) {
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
                        item.employeeName ?? '—',
                        style: GoogleFonts.cairo(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: MerpColors.navyBlue,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '${l10n.leaveTypeLabel(item.leaveType)} • ${item.startDate} – ${item.endDate}',
                        style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.darkGray),
                      ),
                    ],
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
                  maxLines: 3,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
            const SizedBox(height: 12),
            Text(
              l10n.approvalFromPanelOnly,
              style: GoogleFonts.cairo(fontSize: 12, color: MerpColors.darkGray, fontStyle: FontStyle.italic),
            ),
          ],
        ),
      ),
    );
  }
}

class _RequestApprovalCard extends StatelessWidget {
  const _RequestApprovalCard({required this.item, required this.l10n});

  final ApprovalRequestItem item;
  final AppLocalizations l10n;

  @override
  Widget build(BuildContext context) {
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
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: MerpColors.navyBlue.withValues(alpha: 0.08),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Icon(Icons.assignment_rounded, size: 24, color: MerpColors.navyBlue),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        item.employeeName ?? '—',
                        style: GoogleFonts.cairo(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: MerpColors.navyBlue,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '${l10n.requestTypeLabel(item.requestType)}${item.title != null && item.title!.isNotEmpty ? ' • ${item.title}' : ''}',
                        style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.darkGray),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ],
                  ),
                ),
              ],
            ),
            if (item.body != null && item.body!.isNotEmpty) ...[
              const SizedBox(height: 12),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: MerpColors.lightGray.withValues(alpha: 0.6),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Text(
                  item.body!,
                  style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.darkGray, height: 1.4),
                  maxLines: 3,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
            const SizedBox(height: 12),
            Text(
              l10n.approvalFromPanelOnly,
              style: GoogleFonts.cairo(fontSize: 12, color: MerpColors.darkGray, fontStyle: FontStyle.italic),
            ),
          ],
        ),
      ),
    );
  }
}
