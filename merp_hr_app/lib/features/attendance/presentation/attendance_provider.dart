import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/location/location_service.dart';
import '../../auth/presentation/auth_provider.dart';
import '../data/attendance_repository.dart';
import '../domain/attendance_models.dart';

/// Used so the UI can show a localized message instead of raw exception.
const String kErrorAttendanceServiceUnavailable = 'ATTENDANCE_SERVICE_UNAVAILABLE';
const String kErrorLocationInvalid = 'LOCATION_INVALID';
const String kErrorDistanceUnreasonable = 'DISTANCE_UNREASONABLE';

/// State for geofence attendance screen.
class AttendanceGeofenceState {
  const AttendanceGeofenceState({
    this.siteConfig,
    this.status,
    this.distanceMeters,
    this.error,
    this.loading = false,
    this.actionLoading = false,
  });

  final SiteConfig? siteConfig;
  final AttendanceStatus? status;
  final double? distanceMeters;
  final String? error;
  final bool loading;
  final bool actionLoading;

  bool get inRange {
    if (siteConfig == null || distanceMeters == null) return false;
    return distanceMeters! <= siteConfig!.radiusMeters;
  }

  AttendanceGeofenceState copyWith({
    SiteConfig? siteConfig,
    AttendanceStatus? status,
    double? distanceMeters,
    String? error,
    bool? loading,
    bool? actionLoading,
  }) {
    return AttendanceGeofenceState(
      siteConfig: siteConfig ?? this.siteConfig,
      status: status ?? this.status,
      distanceMeters: distanceMeters ?? this.distanceMeters,
      error: error,
      loading: loading ?? this.loading,
      actionLoading: actionLoading ?? this.actionLoading,
    );
  }
}

class AttendanceGeofenceNotifier extends StateNotifier<AttendanceGeofenceState> {
  AttendanceGeofenceNotifier(this._repo) : super(const AttendanceGeofenceState());

  final AttendanceRepository _repo;

  Future<void> refresh() async {
    state = state.copyWith(loading: true, error: null);
    try {
      SiteConfig? site = await _repo.fetchSiteConfig();
      if (site == null) site = await _repo.getLastSiteConfig();
      AttendanceStatus status;
      try {
        status = await _repo.fetchStatus();
      } catch (_) {
        status = await _repo.getLastStatus() ?? const AttendanceStatus(isCheckedIn: false);
      }
      state = state.copyWith(
        siteConfig: site,
        status: status,
        loading: false,
        error: site == null ? 'No site configured. Contact HR.' : null,
      );
      if (site != null) await _updateDistance();
    } catch (e) {
      final site = await _repo.getLastSiteConfig();
      final status = await _repo.getLastStatus();
      state = state.copyWith(
        siteConfig: site,
        status: status ?? const AttendanceStatus(isCheckedIn: false),
        loading: false,
        error: _userFriendlyError(e),
      );
      if (site != null) await _updateDistance();
    }
  }

  static String _userFriendlyError(Object e) {
    if (e is DioException) {
      final code = e.response?.statusCode;
      if (code == 404 || code == 501) return kErrorAttendanceServiceUnavailable;
      if (code != null && code >= 500) return 'Server error. Try again later.';
      if (e.type == DioExceptionType.connectionTimeout ||
          e.type == DioExceptionType.receiveTimeout ||
          e.type == DioExceptionType.connectionError) {
        return 'Network error. Check your connection.';
      }
    }
    return 'Something went wrong.';
  }

  Future<void> _updateDistance() async {
    final site = state.siteConfig;
    if (site == null) return;
    final err = await _repo.ensureLocationReady();
    if (err != null) {
      state = state.copyWith(distanceMeters: null, error: err);
      return;
    }
    try {
      PositionResult pos = await _repo.getCurrentPosition();
      double lat = pos.latitude;
      double lng = pos.longitude;
      // (0,0) often means GPS not fixed yet - retry once after a short delay
      if (lat.abs() < 0.0001 && lng.abs() < 0.0001) {
        await Future<void>.delayed(const Duration(seconds: 2));
        pos = await _repo.getCurrentPosition();
        lat = pos.latitude;
        lng = pos.longitude;
      }
      if (lat.abs() < 0.0001 && lng.abs() < 0.0001) {
        state = state.copyWith(distanceMeters: null, error: kErrorLocationInvalid);
        return;
      }
      if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
        state = state.copyWith(distanceMeters: null, error: kErrorLocationInvalid);
        return;
      }
      final distance = _repo.distanceToSite(lat, lng, site);
      // If distance is huge (> 50 km), likely wrong device position or wrong site config
      if (distance > 50000) {
        state = state.copyWith(
          distanceMeters: distance,
          error: kErrorDistanceUnreasonable,
        );
        return;
      }
      state = state.copyWith(distanceMeters: distance, error: null);
    } catch (e) {
      state = state.copyWith(
        distanceMeters: null,
        error: _userFriendlyError(e),
      );
    }
  }

  Future<void> updateDistance() async {
    if (state.siteConfig == null) return;
    await _updateDistance();
  }

  Future<bool> checkIn() async {
    final site = state.siteConfig;
    if (site == null) {
      state = state.copyWith(error: 'No site configured.');
      return false;
    }
    state = state.copyWith(actionLoading: true, error: null);
    try {
      final res = await _repo.checkIn(site);
      if (res.ok) {
        await refresh();
        return true;
      }
      state = state.copyWith(
        actionLoading: false,
        error: res.message ?? 'Check-in failed.',
        distanceMeters: res.distanceMeters ?? state.distanceMeters,
      );
      return false;
    } catch (e) {
      state = state.copyWith(
        actionLoading: false,
        error: _userFriendlyError(e),
      );
      return false;
    }
  }

  Future<bool> checkOut() async {
    final site = state.siteConfig;
    if (site == null) {
      state = state.copyWith(error: 'No site configured.');
      return false;
    }
    state = state.copyWith(actionLoading: true, error: null);
    try {
      final res = await _repo.checkOut(site);
      if (res.ok) {
        await refresh();
        return true;
      }
      state = state.copyWith(
        actionLoading: false,
        error: res.message ?? 'Check-out failed.',
        distanceMeters: res.distanceMeters ?? state.distanceMeters,
      );
      return false;
    } catch (e) {
      state = state.copyWith(
        actionLoading: false,
        error: _userFriendlyError(e),
      );
      return false;
    }
  }

  void clearError() {
    state = state.copyWith(error: null);
  }
}

final attendanceRepositoryProvider = Provider<AttendanceRepository>((ref) {
  final api = ref.watch(apiClientProvider);
  return AttendanceRepository(api: api);
});

final attendanceGeofenceProvider =
    StateNotifierProvider<AttendanceGeofenceNotifier, AttendanceGeofenceState>((ref) {
  final repo = ref.watch(attendanceRepositoryProvider);
  return AttendanceGeofenceNotifier(repo);
});
