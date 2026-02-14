import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:go_router/go_router.dart';

import 'core/theme/merp_theme.dart';
import 'core/router/app_router.dart';
import 'core/localization/app_localizations.dart';
import 'core/localization/locale_provider.dart';
import 'core/network/api_client.dart';
import 'features/auth/presentation/splash_screen.dart';
import 'features/auth/presentation/auth_provider.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  // واجهة API المنصة (merpsyatem.com). قاعدة البيانات تُدار من phpMyAdmin على hstgr.io ولا يُربط بها التطبيق مباشرة.
  ApiClient.baseUrlOverride = 'https://merpsyatem.com/api/v1';
  runApp(
    const ProviderScope(
      child: MerpHrApp(),
    ),
  );
}

class MerpHrApp extends ConsumerStatefulWidget {
  const MerpHrApp({super.key});

  @override
  ConsumerState<MerpHrApp> createState() => _MerpHrAppState();
}

class _MerpHrAppState extends ConsumerState<MerpHrApp> {
  GoRouter? _router;
  bool? _lastLoggedIn;

  @override
  Widget build(BuildContext context) {
    final authAsync = ref.watch(isLoggedInProvider);

    final locale = ref.watch(localeProvider);
    final deviceLocale = WidgetsBinding.instance.platformDispatcher.locale;
    final effectiveLocale = locale ??
        (AppLocalizations.supportedLocales.any((l) => l.languageCode == deviceLocale.languageCode)
            ? Locale(deviceLocale.languageCode)
            : const Locale('en'));

    return authAsync.when(
      loading: () => MaterialApp(
        title: 'MERP HR',
        theme: MerpTheme.light,
        darkTheme: MerpTheme.dark,
        locale: effectiveLocale,
        debugShowCheckedModeBanner: false,
        home: const SplashScreen(),
        localizationsDelegates: const [
          AppLocalizationsDelegate(),
          GlobalMaterialLocalizations.delegate,
          GlobalWidgetsLocalizations.delegate,
          GlobalCupertinoLocalizations.delegate,
        ],
        supportedLocales: AppLocalizations.supportedLocales,
      ),
      data: (isLoggedIn) {
        if (_router == null || _lastLoggedIn != isLoggedIn) {
          _lastLoggedIn = isLoggedIn;
          _router = createAppRouter(isLoggedIn: isLoggedIn);
        }
        return MaterialApp.router(
          title: 'MERP HR',
          theme: MerpTheme.light,
          darkTheme: MerpTheme.dark,
          locale: effectiveLocale,
          debugShowCheckedModeBanner: false,
          routerConfig: _router!,
          localizationsDelegates: const [
            AppLocalizationsDelegate(),
            GlobalMaterialLocalizations.delegate,
            GlobalWidgetsLocalizations.delegate,
            GlobalCupertinoLocalizations.delegate,
          ],
          supportedLocales: AppLocalizations.supportedLocales,
        );
      },
      error: (_, __) {
        // عند خطأ (مثلاً تخزين مؤمن غير متاح) نعرض تسجيل الدخول
        final router = createAppRouter(isLoggedIn: false);
        return MaterialApp.router(
          title: 'MERP HR',
          theme: MerpTheme.light,
          darkTheme: MerpTheme.dark,
          locale: effectiveLocale,
          debugShowCheckedModeBanner: false,
          routerConfig: router,
          localizationsDelegates: const [
            AppLocalizationsDelegate(),
            GlobalMaterialLocalizations.delegate,
            GlobalWidgetsLocalizations.delegate,
            GlobalCupertinoLocalizations.delegate,
          ],
          supportedLocales: AppLocalizations.supportedLocales,
        );
      },
    );
  }
}

class AppLocalizationsDelegate extends LocalizationsDelegate<AppLocalizations> {
  const AppLocalizationsDelegate();

  @override
  bool isSupported(Locale locale) =>
      AppLocalizations.supportedLocales.any((l) => l.languageCode == locale.languageCode);

  @override
  Future<AppLocalizations> load(Locale locale) async => AppLocalizations(locale);

  @override
  bool shouldReload(AppLocalizationsDelegate old) => false;
}
