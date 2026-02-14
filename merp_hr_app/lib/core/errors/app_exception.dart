class AppException implements Exception {
  AppException(this.message, {this.statusCode, this.code});

  final String message;
  final int? statusCode;
  final String? code;

  @override
  String toString() => 'AppException: $message (code: $code, status: $statusCode)';
}

class NetworkException extends AppException {
  NetworkException(super.message, {super.statusCode, super.code});
}

class UnauthorizedException extends AppException {
  UnauthorizedException([String message = 'Unauthorized']) : super(message, statusCode: 401);
}

class ValidationException extends AppException {
  ValidationException(super.message, {Map<String, dynamic>? errors})
      : super(message, statusCode: 422, code: 'validation') {
    _errors = errors ?? {};
  }

  Map<String, dynamic> _errors = {};
  Map<String, dynamic> get errors => _errors;
}
