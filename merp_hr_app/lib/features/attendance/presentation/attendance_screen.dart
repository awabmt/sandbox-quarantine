import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../hr/presentation/hr_provider.dart';
import '../../hr/data/hr_models.dart';
import '../domain/attendance_models.dart';
import 'attendance_provider.dart';

class AttendanceScreen extends ConsumerStatefulWidget {
  const AttendanceScreen({super.key});

  @override
  ConsumerState<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends ConsumerState<AttendanceScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      ref.read(attendanceGeofenceProvider.notifier).refresh();
    });
  }

  Future<void> _openMaps(SiteConfig site) async {
    final uri = Uri.parse(
      'https://www.google.com/maps?q=${site.lat},${site.lng}',
    );
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final state = ref.watch(attendanceGeofenceProvider);
    final notifier = ref.read(attendanceGeofenceProvider.notifier);
    final todayAsync = ref.watch(attendanceTodayProvider);
    final historyAsync = ref.watch(attendanceHistoryProvider);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: MerpAppBar(title: l10n.attendance),
      body: RefreshIndicator(
        onRefresh: () async {
          notifier.refresh();
          ref.invalidate(attendanceTodayProvider);
          ref.invalidate(attendanceHistoryProvider);
        },
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            if (state.loading)
              const Center(
                child: Padding(
                  padding: EdgeInsets.all(24),
                  child: CircularProgressIndicator(color: MerpColors.teal),
                ),
              )
            else ...[
              _GeofenceCard(
                l10n: l10n,
                state: state,
                notifier: notifier,
                onOpenMaps: state.siteConfig != null ? () => _openMaps(state.siteConfig!) : null,
              ),
              if (state.error != null) ...[
                const SizedBox(height: 12),
                Builder(
                  builder: (context) {
                    final isServiceUnavailable = state.error == kErrorAttendanceServiceUnavailable;
                    final isLocationHint = state.error == kErrorLocationInvalid || state.error == kErrorDistanceUnreasonable;
                    final isHint = isServiceUnavailable || isLocationHint;
                    String message = state.error!;
                    if (state.error == kErrorAttendanceServiceUnavailable) message = l10n.attendanceServiceUnavailable;
                    else if (state.error == kErrorLocationInvalid) message = l10n.locationInvalidHint;
                    else if (state.error == kErrorDistanceUnreasonable) message = l10n.distanceUnreasonableHint;
                    return Material(
                      color: isHint ? MerpColors.warning.withValues(alpha: 0.12) : MerpColors.danger.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(12),
                      child: Padding(
                        padding: const EdgeInsets.all(14),
                        child: Row(
                          children: [
                            Icon(
                              isHint ? Icons.info_outline_rounded : Icons.error_outline_rounded,
                              color: isHint ? MerpColors.warning : MerpColors.danger,
                              size: 22,
                            ),
                            const SizedBox(width: 10),
                            Expanded(
                              child: Text(
                                message,
                                style: GoogleFonts.cairo(
                                  fontSize: 14,
                                  color: isHint ? MerpColors.darkGray : MerpColors.danger,
                                  fontWeight: FontWeight.w500,
                                ),
                              ),
                            ),
                            IconButton(
                              icon: const Icon(Icons.close_rounded, size: 20),
                              onPressed: notifier.clearError,
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ],
            ],
            const SizedBox(height: 24),
            Text(
              l10n.history,
              style: GoogleFonts.cairo(
                fontSize: 18,
                fontWeight: FontWeight.w700,
                color: MerpColors.navyBlue,
              ),
            ),
            const SizedBox(height: 12),
            historyAsync.when(
              data: (r) => r == null || r.records.isEmpty
                  ? Card(
                      elevation: 0,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(16),
                        side: BorderSide(color: MerpColors.lightGray),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(20),
                        child: Text(
                          l10n.noAttendanceHistory,
                          style: GoogleFonts.cairo(color: MerpColors.darkGray, fontSize: 15),
                        ),
                      ),
                    )
                  : ListView.builder(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: r.records.length,
                      itemBuilder: (_, i) {
                        final a = r.records[i];
                        return Card(
                          margin: const EdgeInsets.only(bottom: 10),
                          elevation: 0,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(14),
                            side: BorderSide(color: MerpColors.lightGray),
                          ),
                          child: ListTile(
                            title: Text(
                              a.date,
                              style: GoogleFonts.cairo(
                                fontWeight: FontWeight.w600,
                                color: MerpColors.navyBlue,
                              ),
                            ),
                            subtitle: Text(
                              '${a.checkIn ?? '—'} – ${a.checkOut ?? '—'}',
                              style: GoogleFonts.cairo(color: MerpColors.darkGray, fontSize: 13),
                            ),
                            trailing: a.workingHours > 0
                                ? Text(
                                    '${a.workingHours.toStringAsFixed(1)}h',
                                    style: GoogleFonts.cairo(
                                      color: MerpColors.teal,
                                      fontWeight: FontWeight.w700,
                                    ),
                                  )
                                : null,
                          ),
                        );
                      },
                    ),
              loading: () => const Center(
                child: Padding(
                  padding: EdgeInsets.all(24),
                  child: CircularProgressIndicator(color: MerpColors.teal),
                ),
              ),
              error: (_, __) => Card(
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Text(
                    l10n.errorUnknown,
                    style: GoogleFonts.cairo(color: MerpColors.danger),
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _GeofenceCard extends StatelessWidget {
  const _GeofenceCard({
    required this.l10n,
    required this.state,
    required this.notifier,
    this.onOpenMaps,
  });

  final AppLocalizations l10n;
  final AttendanceGeofenceState state;
  final AttendanceGeofenceNotifier notifier;
  final VoidCallback? onOpenMaps;

  @override
  Widget build(BuildContext context) {
    final site = state.siteConfig;
    final status = state.status;
    final isCheckedIn = status?.isCheckedIn ?? false;
    final hasCheckedOut = status?.lastCheckOutAt != null && (status!.lastCheckOutAt!.isNotEmpty);
    final distance = state.distanceMeters;
    final inRange = state.inRange;
    final loading = state.actionLoading;

    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(20),
        side: BorderSide(color: MerpColors.lightGray.withValues(alpha: 0.8)),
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
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        l10n.today,
                        style: GoogleFonts.cairo(
                          fontSize: 18,
                          fontWeight: FontWeight.w700,
                          color: MerpColors.navyBlue,
                        ),
                      ),
                      if (site != null)
                        Text(
                          site.name,
                          style: GoogleFonts.cairo(
                            fontSize: 13,
                            color: MerpColors.darkGray,
                          ),
                        ),
                    ],
                  ),
                ),
              ],
            ),
            if (site == null) ...[
              const SizedBox(height: 16),
              Text(
                l10n.noSiteConfigured,
                style: GoogleFonts.cairo(
                  fontSize: 14,
                  color: MerpColors.darkGray,
                ),
              ),
            ] else ...[
              const SizedBox(height: 16),
              Text(
                l10n.siteRadius(site.radiusMeters.round()),
                style: GoogleFonts.cairo(
                  fontSize: 13,
                  color: MerpColors.darkGray,
                ),
              ),
              if (distance != null) ...[
                const SizedBox(height: 10),
                Row(
                  children: [
                    Icon(
                      inRange ? Icons.check_circle_rounded : Icons.cancel_rounded,
                      size: 22,
                      color: inRange ? MerpColors.success : MerpColors.danger,
                    ),
                    const SizedBox(width: 8),
                    Text(
                      inRange ? l10n.insideRange : l10n.outsideRange,
                      style: GoogleFonts.cairo(
                        fontSize: 15,
                        fontWeight: FontWeight.w700,
                        color: inRange ? MerpColors.success : MerpColors.danger,
                      ),
                    ),
                    const SizedBox(width: 12),
                    Text(
                      l10n.metersAway(distance.round()),
                      style: GoogleFonts.cairo(
                        fontSize: 14,
                        color: MerpColors.darkGray,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                TextButton.icon(
                  onPressed: () => notifier.updateDistance(),
                  icon: const Icon(Icons.my_location_rounded, size: 18),
                  label: Text(
                    l10n.updateDistance,
                    style: GoogleFonts.cairo(fontSize: 13),
                  ),
                ),
              ],
              if (status != null && (status.lastCheckInAt != null || status.lastCheckOutAt != null)) ...[
                const SizedBox(height: 12),
                if (status.lastCheckInAt != null)
                  Text(
                    '${l10n.attendanceCheckedInAt}: ${status.lastCheckInAt}',
                    style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.navyBlue),
                  ),
                if (status.lastCheckOutAt != null) ...[
                  const SizedBox(height: 4),
                  Text(
                    '${l10n.attendanceCheckedOutAt}: ${status.lastCheckOutAt}',
                    style: GoogleFonts.cairo(fontSize: 13, color: MerpColors.navyBlue),
                  ),
                ],
              ],
              const SizedBox(height: 18),
              Row(
                children: [
                  Expanded(
                    child: FilledButton.icon(
                      onPressed: loading || isCheckedIn
                          ? null
                          : () async {
                              final ok = await notifier.checkIn();
                              if (ok && context.mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text(l10n.attendanceCheckedInAt, style: GoogleFonts.cairo(color: Colors.white)),
                                    backgroundColor: MerpColors.success,
                                    behavior: SnackBarBehavior.floating,
                                  ),
                                );
                              }
                            },
                      icon: loading && !isCheckedIn
                          ? const SizedBox(
                              width: 20,
                              height: 20,
                              child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                            )
                          : const Icon(Icons.login_rounded),
                      label: Text(l10n.checkIn),
                      style: FilledButton.styleFrom(
                        backgroundColor: MerpColors.success,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: FilledButton.icon(
                      onPressed: loading || !isCheckedIn || hasCheckedOut
                          ? null
                          : () async {
                              final ok = await notifier.checkOut();
                              if (ok && context.mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text(l10n.attendanceCheckedOutAt, style: GoogleFonts.cairo(color: Colors.white)),
                                    backgroundColor: MerpColors.teal,
                                    behavior: SnackBarBehavior.floating,
                                  ),
                                );
                              }
                            },
                      icon: const Icon(Icons.logout_rounded),
                      label: Text(l10n.checkOut),
                      style: FilledButton.styleFrom(
                        backgroundColor: MerpColors.teal,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                      ),
                    ),
                  ),
                ],
              ),
              if (onOpenMaps != null) ...[
                const SizedBox(height: 12),
                OutlinedButton.icon(
                  onPressed: onOpenMaps,
                  icon: const Icon(Icons.map_rounded, size: 20),
                  label: Text(l10n.openMaps, style: GoogleFonts.cairo()),
                  style: OutlinedButton.styleFrom(
                    foregroundColor: MerpColors.teal,
                    side: const BorderSide(color: MerpColors.teal),
                  ),
                ),
              ],
            ],
          ],
        ),
      ),
    );
  }
}
