import 'dart:convert';

import 'package:dio/dio.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../core/location/location_service.dart';
import '../../../../core/network/api_client.dart';
import '../domain/attendance_models.dart';
import 'attendance_api.dart';

const _keySiteConfig = 'merp_attendance_site_config';
const _keyAttendanceStatus = 'merp_attendance_status';

/// Repository: geofence attendance API + location + persisted site/status.
class AttendanceRepository {
  AttendanceRepository({
    required ApiClient api,
    LocationService? locationService,
    SharedPreferences? prefs,
  })  : _api = AttendanceApi(api: api),
        _location = locationService ?? LocationService(),
        _prefs = prefs;

  final AttendanceApi _api;
  final LocationService _location;
  SharedPreferences? _prefs;

  Future<SharedPreferences> get _store async =>
      _prefs ??= await SharedPreferences.getInstance();

  LocationService get locationService => _location;

  /// Last persisted site config (from cache or null).
  Future<SiteConfig?> getLastSiteConfig() async {
    final store = await _store;
    final raw = store.getString(_keySiteConfig);
    if (raw == null) return null;
    try {
      return SiteConfig.fromJson(
        Map<String, dynamic>.from(jsonDecode(raw) as Map),
      );
    } catch (_) {
      return null;
    }
  }

  /// Persist site config.
  Future<void> saveSiteConfig(SiteConfig config) async {
    final store = await _store;
    await store.setString(_keySiteConfig, jsonEncode(config.toJson()));
  }

  /// Last persisted attendance status.
  Future<AttendanceStatus?> getLastStatus() async {
    final store = await _store;
    final raw = store.getString(_keyAttendanceStatus);
    if (raw == null) return null;
    try {
      return AttendanceStatus.fromJson(
        Map<String, dynamic>.from(jsonDecode(raw) as Map),
      );
    } catch (_) {
      return null;
    }
  }

  /// Persist attendance status.
  Future<void> saveStatus(AttendanceStatus status) async {
    final store = await _store;
    await store.setString(_keyAttendanceStatus, jsonEncode(status.toJson()));
  }

  /// Fetch site from API and persist. If API returns no site (e.g. invalid config), clear cache.
  Future<SiteConfig?> fetchSiteConfig() async {
    try {
      final site = await _api.getSite();
      if (site != null) {
        await saveSiteConfig(site);
      } else {
        final store = await _store;
        await store.remove(_keySiteConfig);
      }
      return site;
    } on DioException catch (_) {
      rethrow;
    }
  }

  /// Fetch status from API and persist.
  Future<AttendanceStatus> fetchStatus() async {
    try {
      final status = await _api.getStatus();
      await saveStatus(status);
      return status;
    } on DioException catch (_) {
      rethrow;
    }
  }

  /// Get current position (throws on permission/disabled).
  Future<PositionResult> getCurrentPosition() async {
    return _location.getCurrentPosition();
  }

  /// Distance in meters from user (lat, lng) to site.
  double distanceToSite(double userLat, double userLng, SiteConfig site) {
    return _location.getDistanceMeters(
      userLat,
      userLng,
      site.lat,
      site.lng,
    );
  }

  /// Check-in: get position, validate distance client-side, then call API (server re-checks).
  Future<CheckInResponse> checkIn(SiteConfig site) async {
    final pos = await getCurrentPosition();
    final distance = distanceToSite(pos.latitude, pos.longitude, site);
    if (distance > site.radiusMeters) {
      return CheckInResponse(
        ok: false,
        message: 'You are outside the allowed range.',
        distanceMeters: distance,
        allowedRadius: site.radiusMeters,
      );
    }
    try {
      final res = await _api.checkIn(
        siteId: site.id,
        lat: pos.latitude,
        lng: pos.longitude,
        accuracy: pos.accuracyMeters,
      );
      if (res.ok) await fetchStatus();
      return res;
    } on DioException catch (e) {
      final msg = e.response?.data is Map
          ? (e.response!.data as Map)['message']?.toString() ??
              e.message
          : e.message;
      return CheckInResponse(
        ok: false,
        message: msg ?? 'Check-in failed.',
        distanceMeters: distance,
        allowedRadius: site.radiusMeters,
      );
    }
  }

  /// Check-out: get position, optional client-side distance check, then call API.
  Future<CheckInResponse> checkOut(SiteConfig site) async {
    final pos = await getCurrentPosition();
    final distance = distanceToSite(pos.latitude, pos.longitude, site);
    if (distance > site.radiusMeters) {
      return CheckInResponse(
        ok: false,
        message: 'You are outside the allowed range.',
        distanceMeters: distance,
        allowedRadius: site.radiusMeters,
      );
    }
    try {
      final res = await _api.checkOut(
        siteId: site.id,
        lat: pos.latitude,
        lng: pos.longitude,
        accuracy: pos.accuracyMeters,
      );
      if (res.ok) await fetchStatus();
      return res;
    } on DioException catch (e) {
      final msg = e.response?.data is Map
          ? (e.response!.data as Map)['message']?.toString() ??
              e.message
          : e.message;
      return CheckInResponse(
        ok: false,
        message: msg ?? 'Check-out failed.',
        distanceMeters: distance,
        allowedRadius: site.radiusMeters,
      );
    }
  }

  /// Location permission / service check (returns error message or null).
  Future<String?> ensureLocationReady() async {
    return _location.ensureReady();
  }
}
