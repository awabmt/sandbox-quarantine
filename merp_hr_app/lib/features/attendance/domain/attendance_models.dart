/// Site configuration from API (allowed check-in/out location).
class SiteConfig {
  const SiteConfig({
    required this.id,
    required this.name,
    required this.lat,
    required this.lng,
    required this.radiusMeters,
  });

  final String id;
  final String name;
  final double lat;
  final double lng;
  final double radiusMeters;

  factory SiteConfig.fromJson(Map<String, dynamic> json) {
    final lat = ((json['lat'] ?? json['latitude']) as num?)?.toDouble() ?? 0.0;
    final lng = ((json['lng'] ?? json['longitude']) as num?)?.toDouble() ?? 0.0;
    var radius = ((json['radius_meters'] ?? json['radius']) as num?)?.toDouble() ?? 0.0;
    if (radius < 50) radius = 100; // avoid "0 m" and blocking all check-ins
    return SiteConfig(
      id: json['id']?.toString() ?? json['site_id']?.toString() ?? '',
      name: json['name'] as String? ?? '',
      lat: lat,
      lng: lng,
      radiusMeters: radius,
    );
  }

  Map<String, dynamic> toJson() => {
        'id': id,
        'name': name,
        'lat': lat,
        'lng': lng,
        'radius_meters': radiusMeters,
      };
}

/// Current attendance state from API.
class AttendanceStatus {
  const AttendanceStatus({
    required this.isCheckedIn,
    this.lastCheckInAt,
    this.lastCheckOutAt,
    this.siteId,
  });

  final bool isCheckedIn;
  final String? lastCheckInAt;
  final String? lastCheckOutAt;
  final String? siteId;

  factory AttendanceStatus.fromJson(Map<String, dynamic> json) {
    return AttendanceStatus(
      isCheckedIn: json['is_checked_in'] as bool? ?? false,
      lastCheckInAt: json['last_check_in_at'] as String?,
      lastCheckOutAt: json['last_check_out_at'] as String?,
      siteId: json['site_id']?.toString(),
    );
  }

  Map<String, dynamic> toJson() => {
        'is_checked_in': isCheckedIn,
        'last_check_in_at': lastCheckInAt,
        'last_check_out_at': lastCheckOutAt,
        'site_id': siteId,
      };
}

/// Response from check-in or check-out API.
class CheckInResponse {
  const CheckInResponse({
    required this.ok,
    this.message,
    this.distanceMeters,
    this.allowedRadius,
    this.attendanceId,
  });

  final bool ok;
  final String? message;
  final double? distanceMeters;
  final double? allowedRadius;
  final String? attendanceId;

  factory CheckInResponse.fromJson(Map<String, dynamic> json) {
    return CheckInResponse(
      ok: json['ok'] as bool? ?? false,
      message: json['message'] as String?,
      distanceMeters: (json['distance_meters'] as num?)?.toDouble(),
      allowedRadius: (json['allowed_radius'] as num?)?.toDouble(),
      attendanceId: json['attendance_id']?.toString(),
    );
  }
}
