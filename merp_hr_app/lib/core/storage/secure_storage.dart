import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class SecureStorage {
  SecureStorage({AndroidOptions? androidOptions})
      : _storage = FlutterSecureStorage(
          aOptions: androidOptions ?? const AndroidOptions(encryptedSharedPreferences: true),
        );

  static const _keyAccessToken = 'merp_access_token';
  static const _keyRefreshToken = 'merp_refresh_token';
  static const _keyCompany = 'merp_company_json';
  static const _keyCompanyCode = 'merp_company_code';
  static const _keyUser = 'merp_user_json';

  final FlutterSecureStorage _storage;

  Future<void> saveAccessToken(String token) => _storage.write(key: _keyAccessToken, value: token);

  Future<void> writeToken(String token) => _storage.write(key: _keyAccessToken, value: token);

  Future<String?> getAccessToken() => _storage.read(key: _keyAccessToken);

  Future<void> writeCompanyCode(String code) => _storage.write(key: _keyCompanyCode, value: code);

  Future<void> saveRefreshToken(String? token) async {
    if (token == null) {
      await _storage.delete(key: _keyRefreshToken);
    } else {
      await _storage.write(key: _keyRefreshToken, value: token);
    }
  }

  Future<void> saveCompanyJson(String json) => _storage.write(key: _keyCompany, value: json);

  Future<String?> getCompanyJson() => _storage.read(key: _keyCompany);

  Future<void> saveUserJson(String json) => _storage.write(key: _keyUser, value: json);

  Future<String?> getUserJson() => _storage.read(key: _keyUser);

  Future<void> clearTokens() async {
    await _storage.delete(key: _keyAccessToken);
    await _storage.delete(key: _keyRefreshToken);
  }

  Future<void> clearAll() async {
    await _storage.delete(key: _keyAccessToken);
    await _storage.delete(key: _keyRefreshToken);
    await _storage.delete(key: _keyCompany);
    await _storage.delete(key: _keyCompanyCode);
    await _storage.delete(key: _keyUser);
  }
}
