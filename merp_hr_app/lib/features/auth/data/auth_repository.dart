import 'package:dio/dio.dart';
import 'package:merp_hr_app/core/network/api_client.dart';
import 'package:merp_hr_app/core/storage/secure_storage.dart';

class AuthRepository {
  AuthRepository({required this.api, required this.storage});

  final ApiClient api;
  final SecureStorage storage;

  Future<void> login({
    required String companyCode,
    required String email,
    required String password,
  }) async {
    final res = await api.dio.post(
      'auth/login',
      data: {
        'company_code': companyCode,
        'email': email,
        'password': password,
      },
    );

    final token = res.data['access_token'] as String?;
    if (token == null || token.isEmpty) {
      throw DioException(
        requestOptions: RequestOptions(path: 'auth/login'),
        message: 'Missing access_token in response',
      );
    }

    await storage.writeToken(token);
    await storage.writeCompanyCode(companyCode);
  }

  Future<void> logout() async {
    await storage.clearAll();
  }

  Future<String?> getStoredToken() => storage.getAccessToken();
}
