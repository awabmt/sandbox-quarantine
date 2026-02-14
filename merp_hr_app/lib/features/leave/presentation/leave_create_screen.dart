import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/theme/merp_theme.dart';
import '../../../../core/widgets/merp_app_shell.dart';
import '../../../../core/localization/app_localizations.dart';
import '../../hr/presentation/hr_provider.dart';

class LeaveCreateScreen extends ConsumerStatefulWidget {
  const LeaveCreateScreen({super.key});

  @override
  ConsumerState<LeaveCreateScreen> createState() => _LeaveCreateScreenState();
}

class _LeaveCreateScreenState extends ConsumerState<LeaveCreateScreen> {
  final _formKey = GlobalKey<FormState>();
  final _reasonController = TextEditingController();
  String? _selectedType;
  DateTime? _startDate;
  DateTime? _endDate;
  bool _loading = false;
  String? _error;

  @override
  void dispose() {
    _reasonController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate() || _selectedType == null || _startDate == null || _endDate == null) return;
    setState(() { _error = null; _loading = true; });
    try {
      await ref.read(hrRepositoryProvider).createLeaveRequest(
        leaveType: _selectedType!,
        startDate: _startDate!.toIso8601String().split('T')[0],
        endDate: _endDate!.toIso8601String().split('T')[0],
        reason: _reasonController.text.trim(),
      );
      ref.invalidate(leaveRequestsProvider);
      if (mounted) context.pop();
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final typesAsync = ref.watch(leaveTypesProvider);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: AppBar(
        title: Text(l10n.newLeave, style: GoogleFonts.cairo(fontWeight: FontWeight.w700)),
        leading: IconButton(icon: const Icon(Icons.arrow_back_rounded), onPressed: () => context.pop()),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            typesAsync.when(
              data: (types) => types.isEmpty
                  ? Padding(padding: const EdgeInsets.only(bottom: 16), child: Text(l10n.noLeaveTypes, style: GoogleFonts.cairo(color: MerpColors.darkGray)))
                  : DropdownButtonFormField<String>(
                      value: _selectedType,
                      decoration: InputDecoration(
                        labelText: l10n.leave,
                        filled: true,
                        fillColor: MerpColors.lightGray,
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                      ),
                      items: types.map((t) => DropdownMenuItem(
                        value: t.code,
                        child: Text(l10n.leaveTypeLabel(t.name.isEmpty ? t.code : t.name)),
                      )).toList(),
                      onChanged: (v) => setState(() => _selectedType = v),
                      validator: (v) => v == null ? l10n.required : null,
                    ),
              loading: () => const LinearProgressIndicator(),
              error: (_, __) => const SizedBox.shrink(),
            ),
            const SizedBox(height: 16),
            _DateField(
              label: l10n.startDate,
              value: _startDate,
              onTap: () async {
                final d = await showDatePicker(context: context, initialDate: DateTime.now(), firstDate: DateTime.now(), lastDate: DateTime.now().add(const Duration(days: 365)));
                if (d != null) setState(() => _startDate = d);
              },
            ),
            const SizedBox(height: 12),
            _DateField(
              label: l10n.endDate,
              value: _endDate,
              onTap: () async {
                final d = await showDatePicker(context: context, initialDate: _startDate ?? DateTime.now(), firstDate: _startDate ?? DateTime.now(), lastDate: DateTime.now().add(const Duration(days: 365)));
                if (d != null) setState(() => _endDate = d);
              },
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _reasonController,
              decoration: InputDecoration(
                labelText: l10n.reason,
                filled: true,
                fillColor: MerpColors.lightGray,
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
              ),
              style: GoogleFonts.cairo(),
              maxLines: 3,
              validator: (v) => v == null || v.trim().isEmpty ? l10n.required : null,
            ),
            if (_error != null) Padding(padding: const EdgeInsets.only(top: 12), child: Text(_error!, style: GoogleFonts.cairo(color: MerpColors.danger))),
            const SizedBox(height: 24),
            FilledButton(
              onPressed: _loading ? null : _submit,
              style: FilledButton.styleFrom(backgroundColor: MerpColors.teal, padding: const EdgeInsets.symmetric(vertical: 16), shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14))),
              child: _loading ? const SizedBox(height: 24, width: 24, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white)) : Text(l10n.submit, style: GoogleFonts.cairo(fontWeight: FontWeight.w700)),
            ),
          ],
        ),
      ),
    );
  }
}

/// حقل تاريخ مع لون خط واضح وخلفية وظل حدود
class _DateField extends StatelessWidget {
  const _DateField({
    required this.label,
    required this.value,
    required this.onTap,
  });

  final String label;
  final DateTime? value;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final isSelected = value != null;
    return Material(
      color: MerpColors.lightGray,
      borderRadius: BorderRadius.circular(14),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(14),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
          decoration: BoxDecoration(
            color: MerpColors.lightGray,
            borderRadius: BorderRadius.circular(14),
            border: Border.all(
              color: MerpColors.teal.withValues(alpha: 0.5),
              width: 1.5,
            ),
          ),
          child: Row(
            children: [
              Icon(
                Icons.calendar_today_rounded,
                color: MerpColors.teal,
                size: 22,
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text(
                      label,
                      style: GoogleFonts.cairo(
                        fontSize: 12,
                        color: MerpColors.darkGray,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      isSelected ? value!.toIso8601String().split('T')[0] : '—',
                      style: GoogleFonts.cairo(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: isSelected ? MerpColors.navyBlue : MerpColors.gray,
                      ),
                    ),
                  ],
                ),
              ),
              Icon(Icons.chevron_right_rounded, color: MerpColors.teal, size: 24),
            ],
          ),
        ),
      ),
    );
  }
}
