import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../widgets/merp_app_shell.dart';
import '../../features/auth/presentation/login_screen.dart';
import '../../features/auth/presentation/splash_screen.dart';
import '../../features/dashboard/presentation/dashboard_screen.dart';
import '../../features/profile/presentation/profile_screen.dart';
import '../../features/attendance/presentation/attendance_screen.dart';
import '../../features/leave/presentation/leave_list_screen.dart';
import '../../features/leave/presentation/leave_create_screen.dart';
import '../../features/requests/presentation/requests_list_screen.dart';
import '../../features/requests/presentation/request_create_screen.dart';
import '../../features/approvals/presentation/approvals_screen.dart';
import '../../features/performance/presentation/performance_screen.dart';
import '../../features/about/presentation/about_screen.dart';

final _rootNavigatorKey = GlobalKey<NavigatorState>();
final _shellNavigatorKey = GlobalKey<NavigatorState>();

GoRouter createAppRouter({required bool isLoggedIn}) {
  return GoRouter(
    navigatorKey: _rootNavigatorKey,
    initialLocation: isLoggedIn ? '/dashboard' : '/login',
    routes: [
      GoRoute(
        path: '/splash',
        builder: (_, __) => const SplashScreen(),
      ),
      GoRoute(
        path: '/login',
        builder: (_, __) => const LoginScreen(),
      ),
      ShellRoute(
        navigatorKey: _shellNavigatorKey,
        builder: (context, state, child) => MerpAppShell(navigationState: state, child: child),
        routes: [
          GoRoute(
            path: '/dashboard',
            pageBuilder: (_, state) => const NoTransitionPage(child: DashboardScreen()),
          ),
          GoRoute(
            path: '/profile',
            pageBuilder: (_, state) => const NoTransitionPage(child: ProfileScreen()),
          ),
          GoRoute(
            path: '/attendance',
            pageBuilder: (_, state) => const NoTransitionPage(child: AttendanceScreen()),
          ),
          GoRoute(
            path: '/leave',
            pageBuilder: (_, state) => const NoTransitionPage(child: LeaveListScreen()),
          ),
          GoRoute(
            path: '/leave/create',
            builder: (_, __) => const LeaveCreateScreen(),
          ),
          GoRoute(
            path: '/requests',
            pageBuilder: (_, state) => const NoTransitionPage(child: RequestsListScreen()),
          ),
          GoRoute(
            path: '/requests/create',
            builder: (_, __) => const RequestCreateScreen(),
          ),
          GoRoute(
            path: '/approvals',
            pageBuilder: (_, state) => const NoTransitionPage(child: ApprovalsScreen()),
          ),
          GoRoute(
            path: '/performance',
            pageBuilder: (_, state) => const NoTransitionPage(child: PerformanceScreen()),
          ),
          GoRoute(
            path: '/about',
            pageBuilder: (_, state) => const NoTransitionPage(child: AboutScreen()),
          ),
        ],
      ),
    ],
  );
}
