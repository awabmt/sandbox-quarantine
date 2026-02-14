import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../../../core/localization/app_localizations.dart';
import '../../../../core/theme/merp_theme.dart';
import '../../hr/presentation/hr_provider.dart';
import '../../hr/data/hr_models.dart';

/// طلبات المقيم – ثابتة في التطبيق (تجديد إقامة، خروج وعودة، خروج نهائي، نقل كفالة، أخرى)
List<RequestTypeItem> getResidentRequestTypes(AppLocalizations l10n) {
  return [
    RequestTypeItem(code: 'residency_renewal', name: l10n.residencyRenewal),
    RequestTypeItem(code: 'exit_return', name: l10n.exitReturn),
    RequestTypeItem(code: 'final_exit', name: l10n.finalExit),
    RequestTypeItem(code: 'transfer_sponsorship', name: l10n.transferSponsorship),
    RequestTypeItem(code: 'other', name: l10n.otherRequest),
  ];
}

class RequestCreateScreen extends ConsumerStatefulWidget {
  const RequestCreateScreen({super.key});

  @override
  ConsumerState<RequestCreateScreen> createState() => _RequestCreateScreenState();
}

class _RequestCreateScreenState extends ConsumerState<RequestCreateScreen> {
  final _formKey = GlobalKey<FormState>();
  final _bodyController = TextEditingController();
  final _titleController = TextEditingController();
  String? _selectedType;
  bool _loading = false;
  String? _error;

  @override
  void dispose() {
    _bodyController.dispose();
    _titleController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (_selectedType == null) {
      setState(() => _error = AppLocalizations.of(context).required);
      return;
    }
    if (!_formKey.currentState!.validate()) return;
    setState(() { _error = null; _loading = true; });
    try {
      await ref.read(hrRepositoryProvider).createRequest(
        requestType: _selectedType!,
        title: _titleController.text.trim().isEmpty ? null : _titleController.text.trim(),
        body: _bodyController.text.trim(),
      );
      ref.invalidate(requestsProvider);
      if (mounted) context.pop();
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final typesAsync = ref.watch(requestTypesProvider);
    final residentTypes = getResidentRequestTypes(l10n);

    return Scaffold(
      backgroundColor: MerpColors.light,
      appBar: AppBar(
        title: Text(l10n.newRequest, style: GoogleFonts.cairo(fontWeight: FontWeight.w700)),
        leading: IconButton(icon: const Icon(Icons.arrow_back_rounded), onPressed: () => context.pop()),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            Text(
              l10n.residentRequests,
              style: GoogleFonts.cairo(
                fontSize: 16,
                fontWeight: FontWeight.w700,
                color: MerpColors.navyBlue,
              ),
            ),
            const SizedBox(height: 10),
            Wrap(
              spacing: 10,
              runSpacing: 10,
              children: residentTypes.map((t) {
                final selected = _selectedType == t.code;
                return FilterChip(
                  label: Text(t.name, style: GoogleFonts.cairo(fontSize: 14)),
                  selected: selected,
                  onSelected: (v) => setState(() => _selectedType = v ? t.code : null),
                  selectedColor: MerpColors.teal.withValues(alpha: 0.2),
                  checkmarkColor: MerpColors.teal,
                );
              }).toList(),
            ),
            const SizedBox(height: 24),
            typesAsync.when(
              data: (apiTypes) {
                if (apiTypes.isEmpty) return const SizedBox.shrink();
                return Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      l10n.type,
                      style: GoogleFonts.cairo(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                        color: MerpColors.darkGray,
                      ),
                    ),
                    const SizedBox(height: 8),
                    DropdownButtonFormField<String>(
                      value: _selectedType != null && apiTypes.any((t) => t.code == _selectedType) ? _selectedType : null,
                      decoration: InputDecoration(
                        labelText: l10n.requests,
                        border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                        filled: true,
                        fillColor: MerpColors.lightGray,
                      ),
                      items: apiTypes
                          .map((t) => DropdownMenuItem(
                                value: t.code,
                                child: Text(
                                  AppLocalizations.of(context).requestTypeLabel(t.name.isEmpty ? t.code : t.name),
                                  style: GoogleFonts.cairo(),
                                ),
                              ))
                          .toList(),
                      onChanged: (v) => setState(() => _selectedType = v),
                    ),
                  ],
                );
              },
              loading: () => const LinearProgressIndicator(color: MerpColors.teal),
              error: (_, __) => const SizedBox.shrink(),
            ),
            const SizedBox(height: 20),
            TextFormField(
              controller: _titleController,
              decoration: InputDecoration(
                labelText: l10n.titleOptional,
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                filled: true,
                fillColor: MerpColors.lightGray,
              ),
              style: GoogleFonts.cairo(),
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _bodyController,
              decoration: InputDecoration(
                labelText: l10n.body,
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
                filled: true,
                fillColor: MerpColors.lightGray,
                alignLabelWithHint: true,
              ),
              maxLines: 4,
              style: GoogleFonts.cairo(),
              validator: (v) => v == null || v.trim().isEmpty ? l10n.required : null,
            ),
            if (_error != null)
              Padding(
                padding: const EdgeInsets.only(top: 12),
                child: Text(_error!, style: GoogleFonts.cairo(color: MerpColors.danger, fontSize: 13)),
              ),
            const SizedBox(height: 24),
            FilledButton(
              onPressed: _loading ? null : _submit,
              style: FilledButton.styleFrom(
                backgroundColor: MerpColors.teal,
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
              ),
              child: _loading
                  ? const SizedBox(height: 24, width: 24, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                  : Text(l10n.submit, style: GoogleFonts.cairo(fontSize: 16, fontWeight: FontWeight.w600)),
            ),
          ],
        ),
      ),
    );
  }
}
