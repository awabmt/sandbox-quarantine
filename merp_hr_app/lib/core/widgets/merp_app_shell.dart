import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../features/auth/presentation/auth_provider.dart';
import '../localization/app_localizations.dart';
import '../localization/locale_provider.dart';
import '../theme/merp_theme.dart';
import 'merp_logo.dart';

/// يوفّر للمشاهد إمكانية فتح الدراور
class MerpShellScope extends InheritedWidget {
  const MerpShellScope({super.key, required this.openDrawer, required super.child});

  final VoidCallback openDrawer;

  static MerpShellScope? of(BuildContext context) {
    return context.dependOnInheritedWidgetOfExactType<MerpShellScope>();
  }

  @override
  bool updateShouldNotify(MerpShellScope oldWidget) => openDrawer != oldWidget.openDrawer;
}

/// هيكل التطبيق: دراور (شعار + قائمة) + المحتوى
class MerpAppShell extends StatelessWidget {
  const MerpAppShell({super.key, required this.navigationState, required this.child});

  final GoRouterState navigationState;
  final Widget child;

  @override
  Widget build(BuildContext context) {
    final scaffoldKey = GlobalKey<ScaffoldState>();
    return MerpShellScope(
      openDrawer: () => scaffoldKey.currentState?.openDrawer(),
      child: Scaffold(
        key: scaffoldKey,
        drawer: _MerpDrawer(currentPath: navigationState.uri.path),
        body: child,
      ),
    );
  }
}

/// شريط تطبيق موحّد: قائمة + شعار + عنوان
class MerpAppBar extends StatelessWidget implements PreferredSizeWidget {
  const MerpAppBar({super.key, required this.title, this.actions});

  final String title;
  final List<Widget>? actions;

  @override
  Size get preferredSize => const Size.fromHeight(kToolbarHeight);

  @override
  Widget build(BuildContext context) {
    final scope = MerpShellScope.of(context);
    return AppBar(
      leading: scope != null
          ? IconButton(
              icon: const Icon(Icons.menu_rounded),
              onPressed: scope.openDrawer,
            )
          : null,
      title: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          const MerpLogoDark(height: 34, width: 92),
          const SizedBox(width: 12),
          Flexible(child: Text(title, overflow: TextOverflow.ellipsis)),
        ],
      ),
      centerTitle: false,
      actions: actions,
    );
  }
}

class _MerpDrawer extends ConsumerWidget {
  const _MerpDrawer({required this.currentPath});

  final String currentPath;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final l10n = _L10n(context);
    final isAr = Localizations.localeOf(context).languageCode == 'ar';

    return Drawer(
      backgroundColor: Colors.white,
      child: Directionality(
        textDirection: isAr ? TextDirection.rtl : TextDirection.ltr,
        child: Column(
          children: [
            SafeArea(
              bottom: false,
              child: Padding(
                padding: const EdgeInsets.fromLTRB(24, 28, 24, 16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Center(
                      child: MerpLogoImage(height: 52, width: 140),
                    ),
                    const SizedBox(height: 12),
                    Center(
                      child: Text(
                        l10n.humanResources,
                        style: GoogleFonts.cairo(
                          color: MerpColors.darkGray,
                          fontSize: 14,
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),
                    Center(
                      child: Text(
                        '${l10n.version} 1.0.0',
                        style: GoogleFonts.cairo(
                          color: MerpColors.gray,
                          fontSize: 13,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const Divider(height: 24),
            Expanded(
              child: ListView(
                padding: const EdgeInsets.symmetric(vertical: 8, horizontal: 12),
                children: [
                  _NavTile(icon: Icons.person_rounded, label: l10n.myProfile, path: '/profile', current: currentPath, color: MerpColors.success),
                  _NavTile(icon: Icons.check_circle_rounded, label: l10n.approvals, path: '/approvals', current: currentPath, color: Colors.pink.shade300),
                  _NavTile(icon: Icons.assignment_rounded, label: l10n.applications, path: '/requests', current: currentPath, color: Colors.orange.shade400),
                  _NavTile(icon: Icons.dashboard_rounded, label: l10n.dashboard, path: '/dashboard', current: currentPath, color: MerpColors.teal),
                  _NavTile(icon: Icons.schedule_rounded, label: l10n.attendance, path: '/attendance', current: currentPath, color: MerpColors.blue),
                  _NavTile(icon: Icons.beach_access_rounded, label: l10n.leave, path: '/leave', current: currentPath, color: MerpColors.info),
                  _NavTile(icon: Icons.assessment_rounded, label: l10n.performance, path: '/performance', current: currentPath, color: MerpColors.warning),
                  const Divider(height: 24),
                  _NavTile(icon: Icons.help_outline_rounded, label: l10n.aboutApp, path: '/about', current: currentPath, color: MerpColors.gray),
                  ListTile(
                    leading: const Icon(Icons.logout_rounded, color: MerpColors.danger, size: 24),
                    title: Text(l10n.logout, style: GoogleFonts.cairo(color: MerpColors.danger, fontWeight: FontWeight.w600, fontSize: 16)),
                    onTap: () async {
                      Navigator.of(context).pop();
                      await ref.read(authRepositoryProvider).logout();
                      if (context.mounted) context.go('/login');
                    },
                  ),
                ],
              ),
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(24, 12, 24, 24),
              child: InkWell(
                onTap: () => ref.read(localeProvider.notifier).toggleLanguage(),
                child: Row(
                  children: [
                    Icon(Icons.language_rounded, size: 22, color: MerpColors.blue),
                    const SizedBox(width: 10),
                    Text(
                      isAr ? l10n.english : l10n.arabic,
                      style: GoogleFonts.cairo(fontSize: 16, fontWeight: FontWeight.w600, color: MerpColors.navyBlue),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _NavTile extends StatelessWidget {
  const _NavTile({required this.icon, required this.label, required this.path, required this.current, this.color});

  final IconData icon;
  final String label;
  final String path;
  final String current;
  final Color? color;

  @override
  Widget build(BuildContext context) {
    final selected = current == path || (path != '/dashboard' && current.startsWith(path));
    final iconColor = color ?? (selected ? MerpColors.teal : MerpColors.darkGray);
    return ListTile(
      leading: Icon(icon, size: 24, color: iconColor),
      title: Text(
        label,
        style: GoogleFonts.cairo(
          fontWeight: selected ? FontWeight.w600 : FontWeight.w500,
          color: selected ? MerpColors.teal : MerpColors.navyBlue,
          fontSize: 16,
        ),
      ),
      onTap: () {
        Navigator.of(context).pop();
        context.go(path);
      },
    );
  }
}

class _L10n {
  _L10n(this._context);
  final BuildContext _context;
  dynamic get dashboard => _t('dashboard');
  dynamic get attendance => _t('attendance');
  dynamic get leave => _t('leave');
  dynamic get requests => _t('requests');
  dynamic get approvals => _t('approvals');
  dynamic get performance => _t('performance');
  dynamic get profile => _t('profile');
  dynamic get logout => _t('logout');
  dynamic get myProfile => _t('my_profile');
  dynamic get applications => _t('applications');
  dynamic get aboutApp => _t('about_app');
  dynamic get version => _t('version');
  dynamic get humanResources => _t('human_resources');
  dynamic get english => _t('english');
  dynamic get arabic => _t('arabic');
  String _t(String key) {
    try {
      final l10n = AppLocalizations.of(_context);
      switch (key) {
        case 'dashboard': return l10n.dashboard;
        case 'attendance': return l10n.attendance;
        case 'leave': return l10n.leave;
        case 'requests': return l10n.requests;
        case 'approvals': return l10n.approvals;
        case 'performance': return l10n.performance;
        case 'profile': return l10n.profile;
        case 'logout': return l10n.logout;
        case 'my_profile': return l10n.myProfile;
        case 'applications': return l10n.applications;
        case 'about_app': return l10n.aboutApp;
        case 'version': return l10n.version;
        case 'human_resources': return l10n.humanResources;
        case 'english': return l10n.english;
        case 'arabic': return l10n.arabic;
      }
    } catch (_) {}
    return key;
  }
}

