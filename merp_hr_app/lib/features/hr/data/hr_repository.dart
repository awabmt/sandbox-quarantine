import 'package:dio/dio.dart';

import '../../../../core/network/api_client.dart';
import 'hr_models.dart';

class HrRepository {
  HrRepository({required this.api});

  final ApiClient api;

  Future<HrProfile> getProfile() async {
    final res = await api.get<Map<String, dynamic>>('hr/profile');
    final data = res.data;
    if (data == null) throw DioException(requestOptions: res.requestOptions, message: 'Invalid profile response');
    return HrProfile.fromJson(data);
  }

  Future<({String date, AttendanceToday? attendance})> getAttendanceToday() async {
    final res = await api.get<Map<String, dynamic>>('hr/attendance/today');
    final data = res.data;
    if (data == null) throw DioException(requestOptions: res.requestOptions, message: 'Invalid response');
    final date = data['date'] as String? ?? '';
    final att = data['attendance'];
    return (date: date, attendance: att != null ? AttendanceToday.fromJson(att as Map<String, dynamic>) : null);
  }

  Future<void> checkIn({required double lat, required double lng, double? accuracy}) async {
    await api.post('hr/attendance/check-in', data: {
      'latitude': lat,
      'longitude': lng,
      'accuracy_meters': accuracy ?? 0,
      'source': 'mobile',
    });
  }

  Future<void> checkOut({required double lat, required double lng, double? accuracy}) async {
    await api.post('hr/attendance/check-out', data: {
      'latitude': lat,
      'longitude': lng,
      'accuracy_meters': accuracy ?? 0,
      'source': 'mobile',
    });
  }

  Future<({String from, String to, List<AttendanceToday> records})> getAttendanceHistory({String? from, String? to}) async {
    final now = DateTime.now();
    final f = from ?? DateTime(now.year, now.month, 1).toIso8601String().split('T')[0];
    final t = to ?? now.toIso8601String().split('T')[0];
    final res = await api.get<Map<String, dynamic>>('hr/attendance/history', queryParameters: {'from': f, 'to': t});
    final data = res.data;
    if (data == null) throw DioException(requestOptions: res.requestOptions, message: 'Invalid response');
    final list = data['records'] as List<dynamic>? ?? [];
    final records = list.map((e) => AttendanceToday.fromJson(e as Map<String, dynamic>)).toList();
    return (from: data['from'] as String? ?? f, to: data['to'] as String? ?? t, records: records);
  }

  Future<List<LeaveType>> getLeaveTypes() async {
    final res = await api.get<List<dynamic>>('hr/leave/types');
    final list = res.data ?? [];
    return list.map((e) => LeaveType.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<List<LeaveRequestItem>> getLeaveRequests() async {
    final res = await api.get<Map<String, dynamic>>('hr/leave/requests');
    final data = res.data;
    final list = data?['data'] as List<dynamic>? ?? [];
    return list.map((e) => LeaveRequestItem.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<void> createLeaveRequest({
    required String leaveType,
    required String startDate,
    required String endDate,
    required String reason,
  }) async {
    await api.post('hr/leave/requests', data: {
      'leave_type': leaveType,
      'start_date': startDate,
      'end_date': endDate,
      'reason': reason,
    });
  }

  Future<List<RequestTypeItem>> getRequestTypes() async {
    final res = await api.get<List<dynamic>>('hr/requests/types');
    final list = res.data ?? [];
    return list.map((e) => RequestTypeItem.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<List<HrRequestItem>> getRequests() async {
    final res = await api.get<Map<String, dynamic>>('hr/requests');
    final data = res.data;
    final list = data?['data'] as List<dynamic>? ?? [];
    return list.map((e) => HrRequestItem.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<void> createRequest({
    required String requestType,
    String? title,
    required String body,
  }) async {
    await api.post('hr/requests', data: {
      'request_type': requestType,
      if (title != null && title.isNotEmpty) 'title': title,
      'body': body,
    });
  }

  Future<List<ApprovalLeaveItem>> getApprovalsLeave() async {
    final res = await api.get<Map<String, dynamic>>('hr/approvals/leave');
    final list = res.data?['data'] as List<dynamic>? ?? [];
    return list.map((e) => ApprovalLeaveItem.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<List<ApprovalRequestItem>> getApprovalsRequests() async {
    final res = await api.get<Map<String, dynamic>>('hr/approvals/requests');
    final list = res.data?['data'] as List<dynamic>? ?? [];
    return list.map((e) => ApprovalRequestItem.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<void> approveLeave(String id) async {
    await api.post('hr/approvals/leave/$id/approve');
  }

  Future<void> rejectLeave(String id, {String? reason}) async {
    await api.post('hr/approvals/leave/$id/reject', data: reason != null ? {'rejection_reason': reason} : null);
  }

  Future<void> approveRequest(String id) async {
    await api.post('hr/approvals/requests/$id/approve');
  }

  Future<void> rejectRequest(String id, {String? reason}) async {
    await api.post('hr/approvals/requests/$id/reject', data: reason != null ? {'rejection_reason': reason} : null);
  }
}
