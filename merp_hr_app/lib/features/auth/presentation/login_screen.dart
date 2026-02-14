import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/localization/app_localizations.dart';
import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_logo.dart';
import '../../../../core/localization/locale_provider.dart';
import '../data/auth_repository.dart';
import '../data/login_request.dart';
import 'auth_provider.dart';

/// شاشة تسجيل الدخول – نفس التصميم المرجعي (بطاقة بيضاء، شعار، تذكرني، زر دائري)
class LoginScreen extends ConsumerStatefulWidget {
  const LoginScreen({super.key});

  @override
  ConsumerState<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends ConsumerState<LoginScreen> {
  final _formKey = GlobalKey<FormState>();
  final _companyCodeController = TextEditingController();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();

  bool _loading = false;
  bool _rememberMe = true;
  String? _errorMessage;

  @override
  void dispose() {
    _companyCodeController.dispose();
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }

  String _loginErrorMessage(Object e) {
    if (e is DioException) {
      final code = e.response?.statusCode;
      final data = e.response?.data;
      final serverMessage = data is Map && data['message'] != null
          ? data['message'].toString()
          : null;
      if (code == 404) {
        return serverMessage ?? 'رابط تسجيل الدخول غير موجود (404). تأكد من تشغيل الخادم.';
      }
      if (code == 401) return serverMessage ?? 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
      if (code == 422 && data is Map && data['errors'] != null) {
        final err = data['errors'] as Map;
        final first = err.values.isNotEmpty ? (err.values.first as List?)?.first?.toString() : null;
        return first ?? serverMessage ?? 'بيانات غير صحيحة.';
      }
      return serverMessage ?? e.message ?? 'حدث خطأ في الاتصال.';
    }
    return e.toString().replaceFirst(RegExp(r'^[A-Za-z]+Exception: '), '').split('\n').first;
  }

  Future<void> _submit() async {
    setState(() {
      _errorMessage = null;
      _loading = true;
    });
    try {
      final repo = ref.read(authRepositoryProvider);
      final req = LoginRequest(
        companyCode: _companyCodeController.text.trim(),
        email: _emailController.text.trim(),
        password: _passwordController.text,
      );
      await repo.login(
        companyCode: req.companyCode,
        email: req.email,
        password: req.password,
      );
      if (mounted) {
        ref.invalidate(isLoggedInProvider);
        context.go('/dashboard');
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _errorMessage = _loginErrorMessage(e);
          _loading = false;
        });
      }
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final isAr = Localizations.localeOf(context).languageCode == 'ar';

    return Scaffold(
      backgroundColor: MerpColors.dark,
      body: SafeArea(
        child: Directionality(
          textDirection: isAr ? TextDirection.rtl : TextDirection.ltr,
          child: Stack(
            children: [
              // زر الإغلاق (X) في الزاوية – كالتصميم المرجعي
              Positioned(
                top: 8,
                right: isAr ? null : 16,
                left: isAr ? 16 : null,
                child: IconButton(
                  icon: const Icon(Icons.close, color: Colors.white, size: 28),
                  onPressed: () {},
                ),
              ),
              Center(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 40),
                  child: Container(
                    width: double.infinity,
                    padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 32),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.only(
                        topLeft: const Radius.circular(28),
                        topRight: const Radius.circular(28),
                        bottomLeft: const Radius.circular(20),
                        bottomRight: const Radius.circular(20),
                      ),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withValues(alpha: 0.15),
                          blurRadius: 24,
                          offset: const Offset(0, 8),
                        ),
                      ],
                    ),
                    child: Form(
                      key: _formKey,
                      child: Column(
                        mainAxisSize: MainAxisSize.min,
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: [
                          // الشعار في الأعلى
                          Center(
                            child: MerpLogoImage(
                              height: 56,
                              width: 160,
                            ),
                          ),
                          const SizedBox(height: 28),
                          // حقل كود الشركة
                          TextFormField(
                            controller: _companyCodeController,
                            decoration: InputDecoration(
                              hintText: l10n.companyCode,
                              prefixIcon: const Icon(Icons.business_rounded, color: MerpColors.darkGray, size: 22),
                              filled: true,
                              fillColor: MerpColors.lightGray,
                              border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                              enabledBorder: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(14),
                                borderSide: const BorderSide(color: MerpColors.gray),
                              ),
                              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                            ),
                            textCapitalization: TextCapitalization.characters,
                            style: GoogleFonts.cairo(),
                            validator: (v) => v == null || v.trim().isEmpty ? l10n.required : null,
                          ),
                          const SizedBox(height: 14),
                          // البريد
                          TextFormField(
                            controller: _emailController,
                            decoration: InputDecoration(
                              hintText: l10n.email,
                              prefixIcon: const Icon(Icons.person_outline_rounded, color: MerpColors.darkGray, size: 22),
                              filled: true,
                              fillColor: MerpColors.lightGray,
                              border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                              enabledBorder: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(14),
                                borderSide: const BorderSide(color: MerpColors.gray),
                              ),
                              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                            ),
                            keyboardType: TextInputType.emailAddress,
                            style: GoogleFonts.cairo(),
                            validator: (v) => v == null || v.trim().isEmpty ? l10n.required : null,
                          ),
                          const SizedBox(height: 14),
                          // كلمة المرور
                          TextFormField(
                            controller: _passwordController,
                            decoration: InputDecoration(
                              hintText: l10n.password,
                              prefixIcon: const Icon(Icons.lock_outline_rounded, color: MerpColors.darkGray, size: 22),
                              filled: true,
                              fillColor: MerpColors.lightGray,
                              border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                              enabledBorder: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(14),
                                borderSide: const BorderSide(color: MerpColors.gray),
                              ),
                              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                            ),
                            obscureText: true,
                            style: GoogleFonts.cairo(),
                            validator: (v) => v == null || v.isEmpty ? l10n.required : null,
                          ),
                          if (_errorMessage != null) ...[
                            const SizedBox(height: 12),
                            Text(
                              _errorMessage!,
                              style: GoogleFonts.cairo(color: MerpColors.danger, fontSize: 13),
                              maxLines: 3,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ],
                          const SizedBox(height: 20),
                          // صف تذكرني + زر الدخول الدائري
                          Row(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              Expanded(
                                child: Row(
                                  children: [
                                    SizedBox(
                                      width: 24,
                                      height: 24,
                                      child: Checkbox(
                                        value: _rememberMe,
                                        onChanged: (v) => setState(() => _rememberMe = v ?? true),
                                        activeColor: MerpColors.teal,
                                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
                                      ),
                                    ),
                                    const SizedBox(width: 8),
                                    Text(
                                      l10n.rememberMe,
                                      style: GoogleFonts.cairo(fontSize: 14, color: MerpColors.dark),
                                    ),
                                  ],
                                ),
                              ),
                              Material(
                                color: MerpColors.navyBlue,
                                shape: const CircleBorder(),
                                child: InkWell(
                                  onTap: _loading ? null : () {
                                    if (_formKey.currentState?.validate() ?? false) _submit();
                                  },
                                  customBorder: const CircleBorder(),
                                  child: SizedBox(
                                    width: 56,
                                    height: 56,
                                    child: _loading
                                        ? const Padding(
                                            padding: EdgeInsets.all(14),
                                            child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                                          )
                                        : const Icon(Icons.arrow_forward_rounded, color: Colors.white, size: 28),
                                  ),
                                ),
                              ),
                            ],
                          ),
                          const SizedBox(height: 16),
                          Center(
                            child: TextButton(
                              onPressed: () {},
                              child: Text(
                                l10n.forgotPassword,
                                style: GoogleFonts.cairo(color: MerpColors.blue, fontSize: 14),
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ),
              // أسفل الشاشة: معلومات + إصدار + اللغة
              Positioned(
                bottom: 24,
                left: 0,
                right: 0,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Icon(Icons.info_outline_rounded, color: Colors.white.withValues(alpha: 0.8), size: 22),
                    Text(
                      '${l10n.version} 1.0.0',
                      style: GoogleFonts.cairo(color: Colors.white.withValues(alpha: 0.9), fontSize: 13),
                    ),
                    GestureDetector(
                      onTap: () => ref.read(localeProvider.notifier).toggleLanguage(),
                      child: Text(
                        isAr ? l10n.english : l10n.arabic,
                        style: GoogleFonts.cairo(
                          color: Colors.white,
                          fontSize: 14,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
