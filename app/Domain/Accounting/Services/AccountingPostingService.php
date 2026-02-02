<?php

namespace App\Domain\Accounting\Services;

use App\Models\Accounting\Invoice;
use App\Models\Accounting\JournalEntry;
use App\Models\Accounting\JournalEntryLine;
use App\Models\Accounting\NumberSequence;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Sales invoice posting: Dr Customer AR Subaccount, Cr Revenue, Cr VAT Payable.
 * Uses Account Role Mapping only (no hardcoded codes).
 */
class AccountingPostingService
{
    public const SOURCE_TYPE_SALES_INVOICE = 'SalesInvoice';

    /**
     * Post a sales invoice. Idempotent: if already posted, returns existing journal.
     * Lock invoice row (FOR UPDATE). All in one DB transaction.
     */
    public function postSalesInvoice(string $invoiceId): array
    {
        return DB::transaction(function () use ($invoiceId) {
            $invoice = Invoice::with(['customer'])
                ->where('id', $invoiceId)
                ->lockForUpdate()
                ->firstOrFail();

            $tenantId = $invoice->tenant_id;

            if (!in_array($invoice->status, ['مسودة', 'draft'])) {
                return ['success' => false, 'message' => app()->getLocale() === 'ar' ? 'الفاتورة ليست في حالة مسودة' : 'Invoice is not in draft status'];
            }

            if ($invoice->journal_entry_id) {
                return [
                    'success' => true,
                    'message' => app()->getLocale() === 'ar' ? 'الفاتورة مُرحَّلة مسبقاً' : 'Invoice already posted',
                    'journal_entry_id' => $invoice->journal_entry_id,
                ];
            }

            $accountRoleService = app(AccountRoleService::class);
            try {
                $accountRoleService->ensureRequiredRoles($tenantId);
            } catch (ValidationException $e) {
                $msg = $e->validator->errors()->first('account_mapping') ?: $e->getMessage();
                \Log::warning('Post sales invoice: missing mapping', ['invoice_id' => $invoiceId, 'message' => $msg]);
                return ['success' => false, 'message' => $msg];
            }

            if (!$invoice->customer_id) {
                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'الفاتورة غير مرتبطة بعميل. يرجى تحديد العميل.'
                        : 'Invoice is not linked to a customer. Please select a customer.',
                ];
            }

            $customer = $invoice->customer;
            if (!$customer) {
                return ['success' => false, 'message' => app()->getLocale() === 'ar' ? 'العميل غير موجود' : 'Customer not found'];
            }

            try {
                $customerSubAccountService = app(CustomerSubAccountService::class);
                $customerSubAccountService->ensureCustomerReceivableAccount($customer);
                $customer->refresh();
            } catch (\Throwable $e) {
                \Log::error('Post sales invoice: ensure customer subaccount failed', ['invoice_id' => $invoiceId, 'error' => $e->getMessage()]);
                return ['success' => false, 'message' => $e->getMessage()];
            }

            $arCustomerAccountId = $customer->accounting_account_id;
            if (!$arCustomerAccountId) {
                return ['success' => false, 'message' => app()->getLocale() === 'ar' ? 'فشل إنشاء حساب فرعي للعميل' : 'Failed to create customer sub-account'];
            }

            $revenueAccountId = $accountRoleService->getAccountId($tenantId, \App\Models\AccountRoleMapping::ROLE_SALES_REVENUE);
            $vatPayableAccountId = $accountRoleService->getAccountId($tenantId, \App\Models\AccountRoleMapping::ROLE_VAT_PAYABLE);

            $total = (float) $invoice->total;
            $subtotalNet = (float) $invoice->subtotal - (float) $invoice->discount_amount;
            $vatAmount = (float) $invoice->vat_amount;

            $expectedTotal = $subtotalNet + $vatAmount;
            if (abs($total - $expectedTotal) > 0.01) {
                \Log::warning('Post sales invoice: totals mismatch', ['invoice_id' => $invoiceId, 'total' => $total, 'expected' => $expectedTotal]);
                return [
                    'success' => false,
                    'message' => app()->getLocale() === 'ar'
                        ? 'المجاميع غير متطابقة: الإجمالي يجب أن يساوي الصافي + الضريبة'
                        : 'Totals mismatch: total must equal subtotal + VAT',
                ];
            }

            $entry = JournalEntry::create([
                'tenant_id' => $tenantId,
                'entry_number' => NumberSequence::getNextNumber($tenantId, 'journal_entry', 'JE-'),
                'entry_date' => $invoice->invoice_date,
                'reference' => $invoice->invoice_number,
                'description' => (app()->getLocale() === 'ar' ? 'قيد فاتورة مبيعات: ' : 'Sales Invoice: ') . $invoice->invoice_number,
                'source_type' => self::SOURCE_TYPE_SALES_INVOICE,
                'source_id' => $invoice->id,
                'total_debit' => $total,
                'total_credit' => $total,
                'status' => 'مراجع',
                'posted_by' => auth()->id(),
                'posted_at' => now(),
                'created_by' => auth()->id(),
            ]);

            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $arCustomerAccountId,
                'debit' => $total,
                'credit' => 0,
                'description' => (app()->getLocale() === 'ar' ? 'ذمم مدينة - ' : 'AR - ') . $customer->name . ' - ' . $invoice->invoice_number,
            ]);

            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $revenueAccountId,
                'debit' => 0,
                'credit' => $subtotalNet,
                'description' => (app()->getLocale() === 'ar' ? 'إيرادات مبيعات - فاتورة ' : 'Sales Revenue - Invoice ') . $invoice->invoice_number,
            ]);

            if ($vatAmount > 0) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $vatPayableAccountId,
                    'debit' => 0,
                    'credit' => $vatAmount,
                    'description' => (app()->getLocale() === 'ar' ? 'ضريبة مخرجات - فاتورة ' : 'VAT Payable - Invoice ') . $invoice->invoice_number,
                ]);
            }

            $invoice->update([
                'journal_entry_id' => $entry->id,
                'receivable_account_id' => $arCustomerAccountId,
                'revenue_account_id' => $revenueAccountId,
                'vat_account_id' => $vatAmount > 0 ? $vatPayableAccountId : null,
                'status' => 'صادرة',
                'issued_by' => auth()->id(),
                'issued_at' => now(),
            ]);

            return ['success' => true, 'message' => '', 'journal_entry_id' => $entry->id];
        });
    }
}
