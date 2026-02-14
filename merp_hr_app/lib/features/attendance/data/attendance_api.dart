import 'package:dio/dio.dart';

import '../../../../core/network/api_client.dart';
import '../domain/attendance_models.dart';

/// API layer for geofence attendance endpoints.
class AttendanceApi {
  AttendanceApi({required this.api});

  final ApiClient api;

  /// GET /attendance/site – current site config for user/company.
  Future<SiteConfig?> getSite() async {
    final res = await api.get<Map<String, dynamic>>('attendance/site');
    final data = res.data;
    if (data == null) return null;
    final site = data['site'];
    if (site == null || site is! Map<String, dynamic>) return null;
    return SiteConfig.fromJson(site);
  }

  /// GET /attendance/status – current attendance state.
  Future<AttendanceStatus> getStatus() async {
    final res = await api.get<Map<String, dynamic>>('attendance/status');
    final data = res.data;
    if (data == null) {
      return const AttendanceStatus(isCheckedIn: false);
    }
    return AttendanceStatus.fromJson(data);
  }

  /// POST /attendance/check-in
  Future<CheckInResponse> checkIn({
    required String siteId,
    required double lat,
    required double lng,
    double? accuracy,
  }) async {
    final res = await api.post<Map<String, dynamic>>(
      'attendance/check-in',
      data: {
        'site_id': siteId,
        'lat': lat,
        'lng': lng,
        if (accuracy != null) 'accuracy': accuracy,
      },
    );
    final data = res.data ?? {};
    return CheckInResponse.fromJson(data);
  }

  /// POST /attendance/check-out
  Future<CheckInResponse> checkOut({
    required String siteId,
    required double lat,
    required double lng,
    double? accuracy,
  }) async {
    final res = await api.post<Map<String, dynamic>>(
      'attendance/check-out',
      data: {
        'site_id': siteId,
        'lat': lat,
        'lng': lng,
        if (accuracy != null) 'accuracy': accuracy,
      },
    );
    final data = res.data ?? {};
    return CheckInResponse.fromJson(data);
  }
}
