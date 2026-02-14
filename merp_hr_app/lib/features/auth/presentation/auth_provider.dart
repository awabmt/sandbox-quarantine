import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../../core/network/api_client.dart';
import '../../../../core/storage/secure_storage.dart';
import '../data/auth_repository.dart';

final secureStorageProvider = Provider<SecureStorage>((ref) => SecureStorage());

final apiClientProvider = Provider<ApiClient>((ref) {
  final storage = ref.watch(secureStorageProvider);
  final baseUrl = ApiClient.baseUrlOverride ?? ApiClient.defaultBaseUrl();
  return ApiClient(baseUrl: baseUrl, secureStorage: storage);
});

final authRepositoryProvider = Provider<AuthRepository>((ref) {
  final api = ref.watch(apiClientProvider);
  final storage = ref.watch(secureStorageProvider);
  return AuthRepository(api: api, storage: storage);
});

final isLoggedInProvider = FutureProvider<bool>((ref) async {
  try {
    final repo = ref.watch(authRepositoryProvider);
    final token = await repo.getStoredToken();
    return token != null && token.isNotEmpty;
  } catch (_) {
    // تخزين مؤمن قد يفشل على الويب أو بيئات معينة — نعتبر المستخدم غير مسجّل
    return false;
  }
});
