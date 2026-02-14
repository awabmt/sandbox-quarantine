import 'package:geolocator/geolocator.dart';

/// Result of getting current position; includes accuracy in meters when available.
class PositionResult {
  const PositionResult({
    required this.latitude,
    required this.longitude,
    this.accuracyMeters,
  });

  final double latitude;
  final double longitude;
  final double? accuracyMeters;
}

/// Service for location permission, current position, and distance calculation.
class LocationService {
  /// Check if location services (GPS) are enabled.
  Future<bool> isLocationServiceEnabled() async {
    return Geolocator.isLocationServiceEnabled();
  }

  /// Check current permission status.
  Future<LocationPermission> checkPermission() async {
    return Geolocator.checkPermission();
  }

  /// Request location permission. Returns the status after request.
  Future<LocationPermission> requestPermission() async {
    return Geolocator.requestPermission();
  }

  /// Ensure we have permission and location is enabled.
  /// Returns null if ok; otherwise an error message.
  Future<String?> ensureReady() async {
    final enabled = await isLocationServiceEnabled();
    if (!enabled) {
      return 'Location services are disabled. Please enable GPS.';
    }
    var permission = await checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await requestPermission();
    }
    if (permission == LocationPermission.deniedForever) {
      return 'Location permission was permanently denied. Open app settings to allow location.';
    }
    if (permission == LocationPermission.denied) {
      return 'Location permission is required for check-in/out.';
    }
    return null;
  }

  /// Get current position with high accuracy.
  /// Throws on permission/disabled errors; returns position and accuracy.
  Future<PositionResult> getCurrentPosition() async {
    final err = await ensureReady();
    if (err != null) throw Exception(err);

    final pos = await Geolocator.getCurrentPosition(
      desiredAccuracy: LocationAccuracy.best,
      timeLimit: const Duration(seconds: 25),
    );
    return PositionResult(
      latitude: pos.latitude,
      longitude: pos.longitude,
      accuracyMeters: pos.accuracy > 0 ? pos.accuracy : null,
    );
  }

  /// Distance in meters between two points (Haversine via Geolocator).
  double getDistanceMeters(
    double lat1,
    double lng1,
    double lat2,
    double lng2,
  ) {
    return Geolocator.distanceBetween(lat1, lng1, lat2, lng2).toDouble();
  }
}
