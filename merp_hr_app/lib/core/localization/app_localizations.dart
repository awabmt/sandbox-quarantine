import 'package:flutter/material.dart';

class AppLocalizations {
  AppLocalizations(this.locale);

  final Locale locale;

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  /// مثل of لكن يعيد null إن لم تكن الترجمة جاهزة (لتجنّب تعطّل التطبيق عند البداية).
  static AppLocalizations? maybeOf(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations);
  }

  static const supportedLocales = [Locale('en'), Locale('ar')];

  static final Map<String, Map<String, String>> _localizedValues = {
    'en': {
      'app_name': 'MERP HR',
      'login': 'Login',
      'company_code': 'Company Code',
      'email': 'Email',
      'password': 'Password',
      'logout': 'Logout',
      'dashboard': 'Dashboard',
      'profile': 'Profile',
      'attendance': 'Attendance',
      'check_in': 'Check In',
      'check_out': 'Check Out',
      'leave': 'Leave',
      'requests': 'Requests',
      'approvals': 'Approvals',
      'performance': 'Performance',
      'today': 'Today',
      'history': 'History',
      'new_leave': 'New Leave',
      'new_request': 'New Request',
      'notifications': 'Notifications',
      'language': 'Language',
      'arabic': 'Arabic',
      'english': 'English',
      'welcome': 'Welcome',
      'attendance_not_checked_in': 'Not checked in yet.',
      'attendance_checked_in_at': 'Checked in at',
      'attendance_checked_out_at': 'Checked out at',
      'attendance_working_hours': 'Working hours',
      'attendance_late_minutes': 'Late (min)',
      'employee_number': 'Employee No.',
      'department': 'Department',
      'position': 'Position',
      'hire_date': 'Hire Date',
      'phone': 'Phone',
      'status': 'Status',
      'error_network': 'Network error. Check your connection.',
      'error_unauthorized': 'Session expired. Please login again.',
      'error_unknown': 'Something went wrong.',
      'loading': 'Loading...',
      'submit': 'Submit',
      'cancel': 'Cancel',
      'save': 'Save',
      'back': 'Back',
      'remember_me': 'Remember me',
      'forgot_password': 'Forgot your password?',
      'version': 'Version',
      'applications': 'Applications',
      'pending': 'Pending',
      'history': 'History',
      'applicant': 'Applicant',
      'applied_on': 'Applied On',
      'type': 'Type',
      'last_action': 'Last Action',
      'my_profile': 'My Profile',
      'about_app': 'About MERP HR',
      'about_description': 'MERP HR is the employee self-service mobile application. It allows you to manage attendance, leave requests, HR requests, and view approvals from your organization.',
      'about_contact': 'Support',
      'about_contact_value': 'Contact your HR department for support.',
      'no_requests': 'No requests yet.',
      'pending_approvals': 'Pending approvals',
      'approve': 'Approve',
      'reject': 'Reject',
      'approved': 'Approved',
      'rejected': 'Rejected',
      'required': 'Required',
      'no_leave_types': 'No leave types from API.',
      'no_request_types': 'No request types from API.',
      'start_date': 'Start date',
      'end_date': 'End date',
      'reason': 'Reason',
      'body': 'Body',
      'title_optional': 'Title (optional)',
      'no_leave_pending': 'No leave requests pending approval.',
      'no_requests_pending': 'No requests pending approval.',
      'approval_from_panel_only': 'Approval from control panel only.',
      'no_pending_items': 'No pending items',
      'items_awaiting_approval': '{{count}} item(s) awaiting approval',
      'human_resources': 'Human Resources',
      'performance_placeholder': 'Performance cycles and your review forms will appear here. Managers can see pending reviews.',
      'no_leave_requests': 'No leave requests yet.',
      'no_attendance_history': 'No attendance records',
      'location_denied': 'Location permission is required for check-in/out.',
      'location_disabled': 'Please enable GPS to use attendance.',
      'outside_range': 'Outside range',
      'inside_range': 'Inside range',
      'meters_away': '{{meters}} m away',
      'meters_remaining': 'Move {{meters}} m closer to check in.',
      'open_maps': 'Open in Maps',
      'site_radius': 'Allowed radius: {{meters}} m',
      'no_site_configured': 'No site configured. Contact HR.',
      'update_distance': 'Update distance',
      'location_invalid_hint': 'Could not get your location. Enable GPS and high accuracy, then tap "Update distance".',
      'distance_unreasonable_hint': 'Distance seems wrong. Enable high accuracy location and tap "Update distance", or ask HR to check the attendance location in the panel.',
      'attendance_service_unavailable': 'Attendance service is not configured on the server. You can still view your log below.',
      'resident_requests': 'Resident requests',
      'residency_renewal': 'Residency renewal',
      'exit_return': 'Exit and return',
      'final_exit': 'Final exit',
      'transfer_sponsorship': 'Transfer of sponsorship',
      'other_request': 'Other request',
      'days_count': 'Days',
      'leave_annual': 'Annual Leave',
      'leave_sick': 'Sick Leave',
      'leave_emergency': 'Emergency Leave',
      'leave_unpaid': 'Unpaid Leave',
      'leave_maternity': 'Maternity Leave',
      'leave_paternity': 'Paternity Leave',
      'leave_hajj': 'Hajj Leave',
      'leave_bereavement': 'Bereavement Leave',
      'request_permission': 'Permission Request',
      'request_remote_work': 'Remote Work Request',
      'request_overtime': 'Overtime Request',
      'request_transfer': 'Transfer Request',
    },
    'ar': {
      'app_name': 'MERP الموارد البشرية',
      'login': 'تسجيل الدخول',
      'company_code': 'كود الشركة',
      'email': 'البريد الإلكتروني',
      'password': 'كلمة المرور',
      'logout': 'تسجيل الخروج',
      'dashboard': 'الرئيسية',
      'profile': 'الملف الشخصي',
      'attendance': 'الحضور',
      'check_in': 'تسجيل الحضور',
      'check_out': 'تسجيل الانصراف',
      'leave': 'الإجازات',
      'requests': 'الطلبات',
      'approvals': 'الموافقات',
      'performance': 'التقييم',
      'today': 'اليوم',
      'history': 'السجل',
      'new_leave': 'إجازة جديدة',
      'new_request': 'طلب جديد',
      'notifications': 'الإشعارات',
      'language': 'اللغة',
      'arabic': 'العربية',
      'english': 'الإنجليزية',
      'welcome': 'مرحباً',
      'attendance_not_checked_in': 'لم يسجّل الحضور بعد.',
      'attendance_checked_in_at': 'حضور الساعة',
      'attendance_checked_out_at': 'انصراف الساعة',
      'attendance_working_hours': 'ساعات العمل',
      'attendance_late_minutes': 'تأخر (دقيقة)',
      'employee_number': 'رقم الموظف',
      'department': 'القسم',
      'position': 'الوظيفة',
      'hire_date': 'تاريخ التعيين',
      'phone': 'الهاتف',
      'status': 'الحالة',
      'error_network': 'خطأ في الشبكة. تحقق من الاتصال.',
      'error_unauthorized': 'انتهت الجلسة. يرجى تسجيل الدخول مرة أخرى.',
      'error_unknown': 'حدث خطأ ما.',
      'loading': 'جاري التحميل...',
      'submit': 'إرسال',
      'cancel': 'إلغاء',
      'save': 'حفظ',
      'back': 'رجوع',
      'remember_me': 'تذكرني',
      'forgot_password': 'نسيت كلمة المرور؟',
      'version': 'الإصدار',
      'applications': 'الطلبات',
      'pending': 'قيد الانتظار',
      'history': 'السجل',
      'applicant': 'مقدم الطلب',
      'applied_on': 'تاريخ التقديم',
      'type': 'النوع',
      'last_action': 'آخر إجراء',
      'my_profile': 'ملفي الشخصي',
      'about_app': 'حول التطبيق',
      'about_description': 'MERP الموارد البشرية تطبيق الخدمة الذاتية للموظف. يتيح لك إدارة الحضور وطلبات الإجازات والطلبات الإدارية وعرض الموافقات من مؤسستك.',
      'about_contact': 'الدعم الفني',
      'about_contact_value': 'تواصل مع قسم الموارد البشرية في مؤسستك للدعم.',
      'no_requests': 'لا توجد طلبات بعد.',
      'pending_approvals': 'طلبات بانتظار الموافقة',
      'approve': 'موافقة',
      'reject': 'رفض',
      'approved': 'موافق عليه',
      'rejected': 'مرفوض',
      'required': 'مطلوب',
      'no_leave_types': 'لا توجد أنواع إجازات من الخادم.',
      'no_request_types': 'لا توجد أنواع طلبات من الخادم.',
      'start_date': 'تاريخ البداية',
      'end_date': 'تاريخ النهاية',
      'reason': 'السبب',
      'body': 'المحتوى',
      'title_optional': 'العنوان (اختياري)',
      'no_leave_pending': 'لا توجد إجازات بانتظار الموافقة.',
      'no_requests_pending': 'لا توجد طلبات بانتظار الموافقة.',
      'approval_from_panel_only': 'الموافقة من لوحة التحكم فقط.',
      'no_pending_items': 'لا توجد طلبات',
      'items_awaiting_approval': '{{count}} طلب بانتظار الموافقة',
      'human_resources': 'الموارد البشرية',
      'performance_placeholder': 'دورات التقييم ونماذج المراجعة ستظهر هنا. المدراء يمكنهم رؤية التقييمات المعلقة.',
      'no_leave_requests': 'لا توجد إجازات بعد.',
      'no_attendance_history': 'لا يوجد سجل حضور',
      'location_denied': 'صلاحية الموقع مطلوبة لتسجيل الحضور والانصراف.',
      'location_disabled': 'يرجى تفعيل GPS لاستخدام الحضور.',
      'outside_range': 'خارج النطاق',
      'inside_range': 'داخل النطاق',
      'meters_away': '{{meters}} م',
      'meters_remaining': 'اقترب {{meters}} م لتسجيل الحضور.',
      'open_maps': 'فتح في الخرائط',
      'site_radius': 'نطاق المسموح: {{meters}} م',
      'no_site_configured': 'لم يُضبط موقع العمل. تواصل مع الموارد البشرية.',
      'update_distance': 'تحديث المسافة',
      'location_invalid_hint': 'لم يتم الحصول على موقعك. فعّل GPS والدقة العالية ثم اضغط "تحديث المسافة".',
      'distance_unreasonable_hint': 'المسافة غير منطقية. فعّل دقة الموقع العالية واضغط "تحديث المسافة"، أو اطلب من HR التحقق من موقع الحضور في لوحة التحكم.',
      'attendance_service_unavailable': 'خدمة الحضور غير مفعّلة على الخادم. يمكنك عرض السجل أدناه.',
      'resident_requests': 'طلبات المقيم',
      'residency_renewal': 'تجديد إقامة',
      'exit_return': 'خروج وعودة',
      'final_exit': 'خروج نهائي',
      'transfer_sponsorship': 'نقل كفالة',
      'other_request': 'طلب آخر',
      'days_count': 'الأيام',
      'leave_annual': 'إجازة سنوية',
      'leave_sick': 'إجازة مرضية',
      'leave_emergency': 'إجازة طارئة',
      'leave_unpaid': 'إجازة بدون أجر',
      'leave_maternity': 'إجازة أمومة',
      'leave_paternity': 'إجازة أبوة',
      'leave_hajj': 'إجازة حج',
      'leave_bereavement': 'إجازة وفاة',
      'request_permission': 'طلب إذن',
      'request_remote_work': 'طلب عمل عن بُعد',
      'request_overtime': 'طلب عمل إضافي',
      'request_transfer': 'طلب نقل',
    },
  };

  String get appName => _localizedValues[locale.languageCode]!['app_name']!;
  String get login => _localizedValues[locale.languageCode]!['login']!;
  String get companyCode => _localizedValues[locale.languageCode]!['company_code']!;
  String get email => _localizedValues[locale.languageCode]!['email']!;
  String get password => _localizedValues[locale.languageCode]!['password']!;
  String get logout => _localizedValues[locale.languageCode]!['logout']!;
  String get dashboard => _localizedValues[locale.languageCode]!['dashboard']!;
  String get profile => _localizedValues[locale.languageCode]!['profile']!;
  String get attendance => _localizedValues[locale.languageCode]!['attendance']!;
  String get checkIn => _localizedValues[locale.languageCode]!['check_in']!;
  String get checkOut => _localizedValues[locale.languageCode]!['check_out']!;
  String get leave => _localizedValues[locale.languageCode]!['leave']!;
  String get requests => _localizedValues[locale.languageCode]!['requests']!;
  String get approvals => _localizedValues[locale.languageCode]!['approvals']!;
  String get performance => _localizedValues[locale.languageCode]!['performance']!;
  String get today => _localizedValues[locale.languageCode]!['today']!;
  String get history => _localizedValues[locale.languageCode]!['history']!;
  String get newLeave => _localizedValues[locale.languageCode]!['new_leave']!;
  String get newRequest => _localizedValues[locale.languageCode]!['new_request']!;
  String get notifications => _localizedValues[locale.languageCode]!['notifications']!;
  String get errorNetwork => _localizedValues[locale.languageCode]!['error_network']!;
  String get errorUnauthorized => _localizedValues[locale.languageCode]!['error_unauthorized']!;
  String get errorUnknown => _localizedValues[locale.languageCode]!['error_unknown']!;
  String get loading => _localizedValues[locale.languageCode]!['loading']!;
  String get submit => _localizedValues[locale.languageCode]!['submit']!;
  String get cancel => _localizedValues[locale.languageCode]!['cancel']!;
  String get save => _localizedValues[locale.languageCode]!['save']!;
  String get back => _localizedValues[locale.languageCode]!['back']!;
  String get language => _localizedValues[locale.languageCode]!['language']!;
  String get arabic => _localizedValues[locale.languageCode]!['arabic']!;
  String get english => _localizedValues[locale.languageCode]!['english']!;
  String get welcome => _localizedValues[locale.languageCode]!['welcome']!;
  String get attendanceNotCheckedIn => _localizedValues[locale.languageCode]!['attendance_not_checked_in']!;
  String get attendanceCheckedInAt => _localizedValues[locale.languageCode]!['attendance_checked_in_at']!;
  String get attendanceCheckedOutAt => _localizedValues[locale.languageCode]!['attendance_checked_out_at']!;
  String get attendanceWorkingHours => _localizedValues[locale.languageCode]!['attendance_working_hours']!;
  String get attendanceLateMinutes => _localizedValues[locale.languageCode]!['attendance_late_minutes']!;
  String get employeeNumber => _localizedValues[locale.languageCode]!['employee_number']!;
  String get department => _localizedValues[locale.languageCode]!['department']!;
  String get position => _localizedValues[locale.languageCode]!['position']!;
  String get hireDate => _localizedValues[locale.languageCode]!['hire_date']!;
  String get phone => _localizedValues[locale.languageCode]!['phone']!;
  String get status => _localizedValues[locale.languageCode]!['status']!;
  String get rememberMe => _localizedValues[locale.languageCode]!['remember_me']!;
  String get forgotPassword => _localizedValues[locale.languageCode]!['forgot_password']!;
  String get version => _localizedValues[locale.languageCode]!['version']!;
  String get applications => _localizedValues[locale.languageCode]!['applications']!;
  String get pending => _localizedValues[locale.languageCode]!['pending']!;
  String get historyLabel => _localizedValues[locale.languageCode]!['history']!;
  String get applicant => _localizedValues[locale.languageCode]!['applicant']!;
  String get appliedOn => _localizedValues[locale.languageCode]!['applied_on']!;
  String get type => _localizedValues[locale.languageCode]!['type']!;
  String get lastAction => _localizedValues[locale.languageCode]!['last_action']!;
  String get myProfile => _localizedValues[locale.languageCode]!['my_profile']!;
  String get aboutApp => _localizedValues[locale.languageCode]!['about_app']!;
  String get aboutDescription => _localizedValues[locale.languageCode]!['about_description']!;
  String get aboutContact => _localizedValues[locale.languageCode]!['about_contact']!;
  String get aboutContactValue => _localizedValues[locale.languageCode]!['about_contact_value']!;
  String get noRequests => _localizedValues[locale.languageCode]!['no_requests']!;
  String get pendingApprovals => _localizedValues[locale.languageCode]!['pending_approvals']!;
  String get approve => _localizedValues[locale.languageCode]!['approve']!;
  String get reject => _localizedValues[locale.languageCode]!['reject']!;
  String get approved => _localizedValues[locale.languageCode]!['approved']!;
  String get rejected => _localizedValues[locale.languageCode]!['rejected']!;
  String get required => _localizedValues[locale.languageCode]!['required']!;
  String get noLeaveTypes => _localizedValues[locale.languageCode]!['no_leave_types']!;
  String get noRequestTypes => _localizedValues[locale.languageCode]!['no_request_types']!;
  String get startDate => _localizedValues[locale.languageCode]!['start_date']!;
  String get endDate => _localizedValues[locale.languageCode]!['end_date']!;
  String get reason => _localizedValues[locale.languageCode]!['reason']!;
  String get body => _localizedValues[locale.languageCode]!['body']!;
  String get titleOptional => _localizedValues[locale.languageCode]!['title_optional']!;
  String get noLeavePending => _localizedValues[locale.languageCode]!['no_leave_pending']!;
  String get noRequestsPending => _localizedValues[locale.languageCode]!['no_requests_pending']!;
  String get approvalFromPanelOnly => _localizedValues[locale.languageCode]!['approval_from_panel_only']!;
  String get noPendingItems => _localizedValues[locale.languageCode]!['no_pending_items']!;
  String get humanResources => _localizedValues[locale.languageCode]!['human_resources']!;
  String get performancePlaceholder => _localizedValues[locale.languageCode]!['performance_placeholder']!;
  String get noLeaveRequests => _localizedValues[locale.languageCode]!['no_leave_requests']!;
  String get noAttendanceHistory => _localizedValues[locale.languageCode]!['no_attendance_history']!;
  String get locationDenied => _localizedValues[locale.languageCode]!['location_denied']!;
  String get locationDisabled => _localizedValues[locale.languageCode]!['location_disabled']!;
  String get outsideRange => _localizedValues[locale.languageCode]!['outside_range']!;
  String get insideRange => _localizedValues[locale.languageCode]!['inside_range']!;
  String get openMaps => _localizedValues[locale.languageCode]!['open_maps']!;
  String get noSiteConfigured => _localizedValues[locale.languageCode]!['no_site_configured']!;
  String get updateDistance => _localizedValues[locale.languageCode]!['update_distance']!;
  String get locationInvalidHint => _localizedValues[locale.languageCode]!['location_invalid_hint']!;
  String get distanceUnreasonableHint => _localizedValues[locale.languageCode]!['distance_unreasonable_hint']!;
  String get attendanceServiceUnavailable => _localizedValues[locale.languageCode]!['attendance_service_unavailable']!;
  String metersAway(int meters) =>
      (_localizedValues[locale.languageCode]!['meters_away']!).replaceAll('{{meters}}', '$meters');
  String metersRemaining(int meters) =>
      (_localizedValues[locale.languageCode]!['meters_remaining']!).replaceAll('{{meters}}', '$meters');
  String siteRadius(int meters) =>
      (_localizedValues[locale.languageCode]!['site_radius']!).replaceAll('{{meters}}', '$meters');
  String get residentRequests => _localizedValues[locale.languageCode]!['resident_requests']!;
  String get residencyRenewal => _localizedValues[locale.languageCode]!['residency_renewal']!;
  String get exitReturn => _localizedValues[locale.languageCode]!['exit_return']!;
  String get finalExit => _localizedValues[locale.languageCode]!['final_exit']!;
  String get transferSponsorship => _localizedValues[locale.languageCode]!['transfer_sponsorship']!;
  String get otherRequest => _localizedValues[locale.languageCode]!['other_request']!;
  String get daysCount => _localizedValues[locale.languageCode]!['days_count']!;

  String itemsAwaitingApproval(int count) =>
      (_localizedValues[locale.languageCode]!['items_awaiting_approval']!).replaceAll('{{count}}', '$count');

  /// اسم نوع الطلب (طلبات المقيم + أنواع من API) مترجم
  String requestTypeLabel(String codeOrName) {
    final k = _normalizeKey(codeOrName);
    final map = _localizedValues[locale.languageCode]!;
    switch (k) {
      case 'residency_renewal': return residencyRenewal;
      case 'exit_return': return exitReturn;
      case 'final_exit': return finalExit;
      case 'transfer_sponsorship': return transferSponsorship;
      case 'other':
      case 'other_request': return otherRequest;
      case 'permission_request':
      case 'permission': return map['request_permission'] ?? codeOrName;
      case 'remote_work_request':
      case 'remote_work': return map['request_remote_work'] ?? codeOrName;
      case 'overtime_request':
      case 'overtime': return map['request_overtime'] ?? codeOrName;
      case 'transfer_request':
      case 'transfer': return map['request_transfer'] ?? codeOrName;
      default: return codeOrName;
    }
  }

  /// اسم نوع الإجازة (من API) مترجم
  String leaveTypeLabel(String codeOrName) {
    final k = _normalizeKey(codeOrName);
    final map = _localizedValues[locale.languageCode]!;
    switch (k) {
      case 'annual_leave':
      case 'annual': return map['leave_annual'] ?? codeOrName;
      case 'sick_leave':
      case 'sick': return map['leave_sick'] ?? codeOrName;
      case 'emergency_leave':
      case 'emergency': return map['leave_emergency'] ?? codeOrName;
      case 'unpaid_leave':
      case 'unpaid': return map['leave_unpaid'] ?? codeOrName;
      case 'maternity_leave':
      case 'maternity': return map['leave_maternity'] ?? codeOrName;
      case 'paternity_leave':
      case 'paternity': return map['leave_paternity'] ?? codeOrName;
      case 'hajj_leave':
      case 'hajj': return map['leave_hajj'] ?? codeOrName;
      case 'bereavement_leave':
      case 'bereavement': return map['leave_bereavement'] ?? codeOrName;
      default: return codeOrName;
    }
  }

  static String _normalizeKey(String s) {
    return s.trim().toLowerCase().replaceAll(RegExp(r'\s+'), '_');
  }

  String t(String key) => _localizedValues[locale.languageCode]![key] ?? key;
}
