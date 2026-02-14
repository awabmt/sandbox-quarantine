import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../auth/presentation/auth_provider.dart';
import '../data/hr_repository.dart';
import '../data/hr_models.dart';

final hrRepositoryProvider = Provider<HrRepository>((ref) {
  final api = ref.watch(apiClientProvider);
  return HrRepository(api: api);
});

final profileProvider = FutureProvider<HrProfile?>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getProfile();
  } catch (_) {
    return null;
  }
});

final attendanceTodayProvider = FutureProvider<({String date, AttendanceToday? attendance})?>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getAttendanceToday();
  } catch (_) {
    return null;
  }
});

final attendanceHistoryProvider = FutureProvider<({String from, String to, List<AttendanceToday> records})?>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getAttendanceHistory();
  } catch (_) {
    return null;
  }
});

final leaveTypesProvider = FutureProvider<List<LeaveType>>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getLeaveTypes();
  } catch (_) {
    return [];
  }
});

final leaveRequestsProvider = FutureProvider<List<LeaveRequestItem>>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getLeaveRequests();
  } catch (_) {
    return [];
  }
});

final requestTypesProvider = FutureProvider<List<RequestTypeItem>>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getRequestTypes();
  } catch (_) {
    return [];
  }
});

final requestsProvider = FutureProvider<List<HrRequestItem>>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getRequests();
  } catch (_) {
    return [];
  }
});

final approvalsLeaveProvider = FutureProvider<List<ApprovalLeaveItem>>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getApprovalsLeave();
  } catch (_) {
    return [];
  }
});

final approvalsRequestsProvider = FutureProvider<List<ApprovalRequestItem>>((ref) async {
  try {
    final repo = ref.watch(hrRepositoryProvider);
    return await repo.getApprovalsRequests();
  } catch (_) {
    return [];
  }
});
