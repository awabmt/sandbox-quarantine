/// Employee profile from GET /hr/profile
class HrProfile {
  const HrProfile({
    required this.id,
    required this.employeeNumber,
    required this.firstName,
    required this.lastName,
    required this.fullName,
    required this.email,
    this.phone,
    this.departmentName,
    this.positionTitle,
    this.hireDate,
    this.employmentStatus,
    this.photoPath,
  });

  final String id;
  final String employeeNumber;
  final String firstName;
  final String lastName;
  final String fullName;
  final String email;
  final String? phone;
  final String? departmentName;
  final String? positionTitle;
  final String? hireDate;
  final String? employmentStatus;
  final String? photoPath;

  factory HrProfile.fromJson(Map<String, dynamic> json) {
    final dept = json['department'] as Map<String, dynamic>?;
    final pos = json['position'] as Map<String, dynamic>?;
    return HrProfile(
      id: json['id'].toString(),
      employeeNumber: json['employee_number'] as String? ?? '',
      firstName: json['first_name'] as String? ?? '',
      lastName: json['last_name'] as String? ?? '',
      fullName: json['full_name'] as String? ?? '',
      email: json['email'] as String? ?? '',
      phone: json['phone'] as String?,
      departmentName: dept?['name'] as String?,
      positionTitle: pos?['title'] as String?,
      hireDate: json['hire_date'] as String?,
      employmentStatus: json['employment_status'] as String?,
      photoPath: json['photo_path'] as String?,
    );
  }
}

/// Today's attendance from GET /hr/attendance/today
class AttendanceToday {
  const AttendanceToday({
    required this.date,
    this.checkIn,
    this.checkOut,
    this.status,
    this.lateMinutes = 0,
    this.workingHours = 0,
  });

  final String date;
  final String? checkIn;
  final String? checkOut;
  final String? status;
  final int lateMinutes;
  final double workingHours;

  factory AttendanceToday.fromJson(Map<String, dynamic> json) {
    return AttendanceToday(
      date: json['date'] as String? ?? '',
      checkIn: json['check_in'] as String?,
      checkOut: json['check_out'] as String?,
      status: json['status'] as String?,
      lateMinutes: (json['late_minutes'] as num?)?.toInt() ?? 0,
      workingHours: (json['working_hours'] as num?)?.toDouble() ?? 0,
    );
  }

  bool get hasCheckedIn => checkIn != null && checkIn!.isNotEmpty;
  bool get hasCheckedOut => checkOut != null && checkOut!.isNotEmpty;
}

/// Leave type from GET /hr/leave/types
class LeaveType {
  const LeaveType({required this.code, required this.name});
  final String code;
  final String name;
  factory LeaveType.fromJson(Map<String, dynamic> json) =>
      LeaveType(code: json['code'] as String? ?? '', name: json['name'] as String? ?? '');
}

/// Leave request from GET /hr/leave/requests
class LeaveRequestItem {
  const LeaveRequestItem({
    required this.id,
    required this.leaveType,
    required this.startDate,
    required this.endDate,
    this.daysCount,
    required this.status,
    this.reason,
  });
  final String id;
  final String leaveType;
  final String startDate;
  final String endDate;
  final num? daysCount;
  final String status;
  final String? reason;
  factory LeaveRequestItem.fromJson(Map<String, dynamic> json) => LeaveRequestItem(
        id: json['id'].toString(),
        leaveType: json['leave_type'] as String? ?? '',
        startDate: json['start_date'] as String? ?? '',
        endDate: json['end_date'] as String? ?? '',
        daysCount: json['days_count'] as num?,
        status: json['status'] as String? ?? 'pending',
        reason: json['reason'] as String?,
      );
}

/// Request type from GET /hr/requests/types
class RequestTypeItem {
  const RequestTypeItem({required this.code, required this.name});
  final String code;
  final String name;
  factory RequestTypeItem.fromJson(Map<String, dynamic> json) =>
      RequestTypeItem(code: json['code'] as String? ?? '', name: json['name'] as String? ?? '');
}

/// HR request from GET /hr/requests
class HrRequestItem {
  const HrRequestItem({
    required this.id,
    required this.requestType,
    this.title,
    this.body,
    required this.status,
    this.createdAt,
  });
  final String id;
  final String requestType;
  final String? title;
  final String? body;
  final String status;
  final String? createdAt;
  factory HrRequestItem.fromJson(Map<String, dynamic> json) => HrRequestItem(
        id: json['id'].toString(),
        requestType: json['request_type'] as String? ?? '',
        title: json['title'] as String?,
        body: json['body'] as String?,
        status: json['status'] as String? ?? 'pending',
        createdAt: json['created_at'] as String?,
      );
}

/// Pending leave approval from GET /hr/approvals/leave
class ApprovalLeaveItem {
  const ApprovalLeaveItem({
    required this.id,
    this.employeeName,
    required this.leaveType,
    required this.startDate,
    required this.endDate,
    this.daysCount,
    this.reason,
    required this.status,
  });
  final String id;
  final String? employeeName;
  final String leaveType;
  final String startDate;
  final String endDate;
  final num? daysCount;
  final String? reason;
  final String status;
  factory ApprovalLeaveItem.fromJson(Map<String, dynamic> json) {
    final emp = json['employee'] as Map<String, dynamic>?;
    return ApprovalLeaveItem(
      id: json['id'].toString(),
      employeeName: emp?['full_name'] as String? ?? json['employee_name'] as String?,
      leaveType: json['leave_type'] as String? ?? '',
      startDate: json['start_date'] as String? ?? '',
      endDate: json['end_date'] as String? ?? '',
      daysCount: json['days_count'] as num?,
      reason: json['reason'] as String?,
      status: json['status'] as String? ?? 'pending',
    );
  }
}

/// Pending request approval from GET /hr/approvals/requests
class ApprovalRequestItem {
  const ApprovalRequestItem({
    required this.id,
    this.employeeName,
    required this.requestType,
    this.title,
    this.body,
    required this.status,
  });
  final String id;
  final String? employeeName;
  final String requestType;
  final String? title;
  final String? body;
  final String status;
  factory ApprovalRequestItem.fromJson(Map<String, dynamic> json) {
    final emp = json['employee'] as Map<String, dynamic>?;
    return ApprovalRequestItem(
      id: json['id'].toString(),
      employeeName: emp?['full_name'] as String? ?? json['employee_name'] as String?,
      requestType: json['request_type'] as String? ?? '',
      title: json['title'] as String?,
      body: json['body'] as String?,
      status: json['status'] as String? ?? 'pending',
    );
  }
}
