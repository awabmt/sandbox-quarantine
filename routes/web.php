<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TenantAuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===================================
// الموقع التسويقي (Public)
// ===================================
Route::get('/loading', function () {
    return view('website.loading');
})->name('website.loading');

// Test route to diagnose redirect issues
Route::get('/test', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Test route works',
        'auth' => auth()->check(),
        'session_id' => session()->getId()
    ]);
})->name('test');

Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/home', [WebsiteController::class, 'home']); // Alias for /home
Route::get('/features', [WebsiteController::class, 'features'])->name('features');
Route::get('/pricing', [WebsiteController::class, 'pricing'])->name('pricing');
Route::get('/packages', function () {
    return view('website.packages');
})->name('packages');
Route::get('/about', function () {
    return view('website.about');
})->name('about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
Route::post('/contact', [WebsiteController::class, 'sendContact'])->name('contact.send');
Route::get('/mobile-app', [WebsiteController::class, 'mobileApp'])->name('mobile-app');
Route::get('/mobile-app-preview', function () {
    return view('website.mobile-app-preview');
})->name('mobile-app-preview');
Route::get('/locale/{locale}', [WebsiteController::class, 'switchLocale'])->name('locale.switch');

// ===================================
// المصادقة (Auth) - Multi-Tenant
// ===================================
Route::middleware('guest')->group(function () {
    // تسجيل الدخول بكود الشركة (الطريقة الأساسية)
    Route::get('/login', [TenantAuthController::class, 'showLogin'])->name('login');
    Route::get('/company/login', [TenantAuthController::class, 'showLogin'])->name('tenant.login');
    Route::post('/company/login', [TenantAuthController::class, 'login'])->name('tenant.login.post');
    
    // تسجيل الدخول البسيط (بدون كود - للذين نسوا الكود)
    Route::get('/simple-login', [TenantAuthController::class, 'showSimpleLogin'])->name('tenant.simple-login');
    Route::post('/simple-login', [TenantAuthController::class, 'simpleLogin'])->name('tenant.simple-login.post');
    
    // التسجيل
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // نسيت كلمة المرور
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===================================
// لوحة التحكم (Dashboard) - محمية
// ===================================
Route::middleware(['auth', 'App\Http\Middleware\TenantMiddleware'])->group(function () {
    
    // Launcher - صفحة اختيار البرامج
    Route::get('/launcher', [\App\Http\Controllers\LauncherController::class, 'index'])->name('launcher');
    
    // لوحة التحكم الرئيسية
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile & Settings
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [DashboardController::class, 'changePassword'])->name('profile.password');
    
    // إعدادات الحساب (للمالك فقط)
    Route::middleware('App\Http\Middleware\CheckRole:owner')->group(function () {
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
    });
    
    // ===================================
    // الاشتراكات
    // ===================================
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [SubscriptionController::class, 'index'])->name('index');
        Route::get('/create', [SubscriptionController::class, 'create'])->name('create');
        Route::post('/', [SubscriptionController::class, 'store'])->name('store');
        Route::get('/{subscription}/checkout', [SubscriptionController::class, 'checkout'])->name('checkout');
        Route::post('/{subscription}/confirm', [SubscriptionController::class, 'confirmPayment'])->name('confirm');
        Route::delete('/{subscription}', [SubscriptionController::class, 'cancel'])->name('cancel');
        Route::get('/{subscription}/renew', [SubscriptionController::class, 'renew'])->name('renew');
    });
    
    // ===================================
    // إدارة المستخدمين (للمدير والمالك)
    // ===================================
    Route::middleware('App\Http\Middleware\CheckRole:owner,admin')->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::get('/{user}/permissions', [UserPermissionController::class, 'edit'])->name('permissions');
        Route::put('/{user}/permissions', [UserPermissionController::class, 'update'])->name('permissions.update');
        Route::put('/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('reset-password');
        Route::patch('/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });
    
    // ===================================
    // الحسابات (Accounting) - روابط منفصلة
    // ===================================
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Modules\AccountingController::class, 'index'])->name('index');
        Route::get('/chart-of-accounts', [\App\Http\Controllers\Modules\AccountingController::class, 'chartOfAccounts'])->name('chart-of-accounts');
        Route::post('/accounts', [\App\Http\Controllers\Modules\AccountingController::class, 'createAccount'])->name('accounts.create');
        Route::put('/accounts/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updateAccount'])->name('accounts.update');
        Route::delete('/accounts/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deleteAccount'])->name('accounts.delete');
        Route::patch('/accounts/{id}/toggle', [\App\Http\Controllers\Modules\AccountingController::class, 'toggleAccount'])->name('accounts.toggle');
        
        Route::get('/journal-entries', [\App\Http\Controllers\Modules\AccountingController::class, 'journalEntries'])->name('journal-entries');
        Route::get('/journal-entries/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createJournalEntry'])->name('journal-entry.create');
        Route::post('/journal-entries', [\App\Http\Controllers\Modules\AccountingController::class, 'storeJournalEntry'])->name('journal-entry.store');
        Route::get('/journal-entries/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showJournalEntry'])->name('journal-entry.show');
        Route::get('/journal-entries/{id}/print', [\App\Http\Controllers\Modules\AccountingController::class, 'printJournalEntry'])->name('journal-entry.print');
        Route::get('/journal-entries/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editJournalEntry'])->name('journal-entry.edit');
        Route::put('/journal-entries/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updateJournalEntry'])->name('journal-entry.update');
        Route::post('/journal-entries/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postJournalEntry'])->name('journal-entry.post');
        Route::post('/journal-entries/{id}/reverse', [\App\Http\Controllers\Modules\AccountingController::class, 'reverseJournalEntry'])->name('journal-entry.reverse');
        
        Route::get('/general-ledger', [\App\Http\Controllers\Modules\AccountingController::class, 'generalLedger'])->name('general-ledger');
        Route::get('/trial-balance', [\App\Http\Controllers\Modules\AccountingController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/financial-reports', [\App\Http\Controllers\Modules\AccountingController::class, 'financialReports'])->name('financial-reports');
        
        // Payment Vouchers (سندات الصرف)
        Route::get('/payment-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'paymentVouchers'])->name('payment-vouchers');
        Route::get('/payment-vouchers/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createPaymentVoucher'])->name('payment-voucher.create');
        Route::post('/payment-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'storePaymentVoucher'])->name('payment-voucher.store');
        Route::get('/payment-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showPaymentVoucher'])->name('payment-voucher.show');
        Route::post('/payment-vouchers/{id}/approve', [\App\Http\Controllers\Modules\AccountingController::class, 'approvePaymentVoucher'])->name('payment-voucher.approve');
        Route::post('/payment-vouchers/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postPaymentVoucher'])->name('payment-voucher.post');
        Route::get('/payment-vouchers/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editPaymentVoucher'])->name('payment-voucher.edit');
        Route::put('/payment-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updatePaymentVoucher'])->name('payment-voucher.update');
        Route::delete('/payment-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deletePaymentVoucher'])->name('payment-voucher.delete');
        
        // Receipt Vouchers (سندات القبض)
        Route::get('/receipt-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'receiptVouchers'])->name('receipt-vouchers');
        Route::get('/receipt-vouchers/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createReceiptVoucher'])->name('receipt-voucher.create');
        Route::post('/receipt-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'storeReceiptVoucher'])->name('receipt-voucher.store');
        Route::get('/receipt-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showReceiptVoucher'])->name('receipt-voucher.show');
        Route::post('/receipt-vouchers/{id}/approve', [\App\Http\Controllers\Modules\AccountingController::class, 'approveReceiptVoucher'])->name('receipt-voucher.approve');
        Route::post('/receipt-vouchers/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postReceiptVoucher'])->name('receipt-voucher.post');
        Route::get('/receipt-vouchers/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editReceiptVoucher'])->name('receipt-voucher.edit');
        Route::put('/receipt-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updateReceiptVoucher'])->name('receipt-voucher.update');
        Route::delete('/receipt-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deleteReceiptVoucher'])->name('receipt-voucher.delete');
        
        // Petty Cash (الصندوق الصغير)
        Route::get('/petty-cash', [\App\Http\Controllers\Modules\AccountingController::class, 'pettyCash'])->name('petty-cash');
        Route::get('/petty-cash/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createPettyCash'])->name('petty-cash.create');
        Route::post('/petty-cash', [\App\Http\Controllers\Modules\AccountingController::class, 'storePettyCash'])->name('petty-cash.store');
        Route::get('/petty-cash/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showPettyCash'])->name('petty-cash.show');
        Route::post('/petty-cash/{id}/approve', [\App\Http\Controllers\Modules\AccountingController::class, 'approvePettyCash'])->name('petty-cash.approve');
        Route::post('/petty-cash/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postPettyCash'])->name('petty-cash.post');
        Route::get('/petty-cash/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editPettyCash'])->name('petty-cash.edit');
        Route::put('/petty-cash/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updatePettyCash'])->name('petty-cash.update');
        Route::delete('/petty-cash/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deletePettyCash'])->name('petty-cash.delete');
        
        // Bank Reconciliation (التسوية البنكية)
        Route::get('/bank-reconciliation', [\App\Http\Controllers\Modules\AccountingController::class, 'bankReconciliation'])->name('bank-reconciliation');
        Route::get('/bank-reconciliation/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createBankReconciliation'])->name('bank-reconciliation.create');
        Route::post('/bank-reconciliation', [\App\Http\Controllers\Modules\AccountingController::class, 'storeBankReconciliation'])->name('bank-reconciliation.store');
        Route::get('/bank-reconciliation/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showBankReconciliation'])->name('bank-reconciliation.show');
        
        // Sales Invoices (فواتير المبيعات)
        Route::get('/sales-invoices', [\App\Http\Controllers\Modules\AccountingController::class, 'salesInvoices'])->name('sales-invoices');
        Route::get('/sales-invoices/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createSalesInvoice'])->name('sales-invoice.create');
        Route::post('/sales-invoices', [\App\Http\Controllers\Modules\AccountingController::class, 'storeSalesInvoice'])->name('sales-invoice.store');
        Route::get('/sales-invoices/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showSalesInvoice'])->name('sales-invoice.show');
        Route::post('/sales-invoices/{id}/issue', [\App\Http\Controllers\Modules\AccountingController::class, 'issueSalesInvoice'])->name('sales-invoice.issue');
        Route::delete('/sales-invoices/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deleteSalesInvoice'])->name('sales-invoice.delete');
    })->middleware(['auth', 'App\Http\Middleware\TenantMiddleware', 'App\Http\Middleware\CheckSubscription:accounting']);
    
    // ===================================
    // البرامج (Modules)
    // ===================================
    Route::prefix('modules')->name('modules.')->group(function () {
        // الموارد البشرية
        Route::prefix('hr')->name('hr.')->group(function () {
            // Dashboard (Main route - this creates modules.hr.index)
            Route::get('/', [\App\Http\Controllers\Modules\HRController::class, 'index'])->name('index');
            Route::get('/dashboard', [\App\Http\Controllers\Modules\HRController::class, 'dashboard'])->name('dashboard');
            
            // Employees
            Route::get('/employees', [\App\Http\Controllers\Modules\HRController::class, 'employees'])->name('employees');
            Route::get('/employees/create', [\App\Http\Controllers\Modules\HRController::class, 'employeesCreate'])->name('employees.create');
            Route::post('/employees', [\App\Http\Controllers\Modules\HRController::class, 'employeesStore'])->name('employees.store');
            Route::get('/employees/{id}/edit', [\App\Http\Controllers\Modules\HRController::class, 'employeesEdit'])->name('employees.edit');
            Route::put('/employees/{id}', [\App\Http\Controllers\Modules\HRController::class, 'employeesUpdate'])->name('employees.update');
            Route::get('/employees/{id}/create-password', [\App\Http\Controllers\Modules\HRController::class, 'employeeCreatePassword'])->name('employees.create-password');
            Route::post('/employees/{id}/create-password', [\App\Http\Controllers\Modules\HRController::class, 'employeeStorePassword'])->name('employees.store-password');
            
            // Organization
            Route::get('/organization-chart', [\App\Http\Controllers\Modules\HRController::class, 'organizationChart'])->name('organization-chart');
            
            // Departments
            Route::get('/departments', [\App\Http\Controllers\Modules\HRController::class, 'departments'])->name('departments');
            Route::get('/departments/create', [\App\Http\Controllers\Modules\HRController::class, 'departmentsCreate'])->name('departments.create');
            Route::post('/departments', [\App\Http\Controllers\Modules\HRController::class, 'departmentsStore'])->name('departments.store');
            
            // Positions
            Route::get('/positions', [\App\Http\Controllers\Modules\HRController::class, 'positions'])->name('positions');
            Route::get('/positions/create', [\App\Http\Controllers\Modules\HRController::class, 'positionsCreate'])->name('positions.create');
            Route::post('/positions', [\App\Http\Controllers\Modules\HRController::class, 'positionsStore'])->name('positions.store');
            
            // Contracts
            Route::get('/contracts', [\App\Http\Controllers\Modules\HRController::class, 'contracts'])->name('contracts');
            Route::get('/contracts/create', [\App\Http\Controllers\Modules\HRController::class, 'contractsCreate'])->name('contracts.create');
            Route::post('/contracts', [\App\Http\Controllers\Modules\HRController::class, 'contractsStore'])->name('contracts.store');
            
            // Attendance
            Route::get('/attendance', [\App\Http\Controllers\Modules\HRController::class, 'attendance'])->name('attendance');
            Route::post('/attendance/check', [\App\Http\Controllers\Modules\HRController::class, 'checkAttendance'])->name('attendance.check');
            Route::get('/attendance/records', [\App\Http\Controllers\Modules\HRController::class, 'attendanceRecords'])->name('attendance.records');
            Route::get('/attendance/sheets', [\App\Http\Controllers\Modules\HRController::class, 'attendanceSheets'])->name('attendance.sheets');
            Route::get('/attendance/days', [\App\Http\Controllers\Modules\HRController::class, 'workingDays'])->name('attendance.days');
            Route::get('/attendance/sessions', [\App\Http\Controllers\Modules\HRController::class, 'attendanceSessions'])->name('attendance.sessions');
            
            // Leaves
            Route::get('/leaves', [\App\Http\Controllers\Modules\HRController::class, 'leaves'])->name('leaves');
            Route::get('/leaves/requests', [\App\Http\Controllers\Modules\HRController::class, 'leaveRequests'])->name('leaves.requests');
            Route::get('/leaves/create', [\App\Http\Controllers\Modules\HRController::class, 'leavesCreate'])->name('leaves.create');
            Route::post('/leaves', [\App\Http\Controllers\Modules\HRController::class, 'leavesStore'])->name('leaves.store');
            Route::post('/leaves/{id}/approve', [\App\Http\Controllers\Modules\HRController::class, 'leaveApprove'])->name('leaves.approve');
            Route::post('/leaves/{id}/reject', [\App\Http\Controllers\Modules\HRController::class, 'leaveReject'])->name('leaves.reject');
            Route::get('/leaves/permissions', [\App\Http\Controllers\Modules\HRController::class, 'leavePermissions'])->name('leaves.permissions');
            Route::get('/leaves/balance', [\App\Http\Controllers\Modules\HRController::class, 'leaveBalance'])->name('leaves.balance');
            
            // Shifts
            Route::get('/shifts/manage', [\App\Http\Controllers\Modules\HRController::class, 'shiftsManage'])->name('shifts.manage');
            Route::get('/shifts/custom', [\App\Http\Controllers\Modules\HRController::class, 'shiftsCustom'])->name('shifts.custom');
            Route::get('/shifts/schedule', [\App\Http\Controllers\Modules\HRController::class, 'shiftsSchedule'])->name('shifts.schedule');
            
            // Payroll
            Route::get('/payroll', [\App\Http\Controllers\Modules\HRController::class, 'payroll'])->name('payroll');
            Route::post('/payroll/calculate', [\App\Http\Controllers\Modules\HRController::class, 'calculatePayroll'])->name('payroll.calculate');
            Route::post('/payroll/{id}/approve', [\App\Http\Controllers\Modules\HRController::class, 'payrollApprove'])->name('payroll.approve');
            Route::post('/payroll/{id}/pay', [\App\Http\Controllers\Modules\HRController::class, 'payrollPay'])->name('payroll.pay');
            Route::get('/payslips', [\App\Http\Controllers\Modules\HRController::class, 'payslips'])->name('payslips');
            Route::get('/gosi', [\App\Http\Controllers\Modules\HRController::class, 'gosi'])->name('gosi');
            
            // Mudad (WPS - Wage Protection System)
            Route::get('/mudad', [\App\Http\Controllers\Modules\HRController::class, 'mudad'])->name('mudad');
            Route::get('/mudad/create', [\App\Http\Controllers\Modules\HRController::class, 'mudadCreate'])->name('mudad.create');
            Route::post('/mudad', [\App\Http\Controllers\Modules\HRController::class, 'mudadStore'])->name('mudad.store');
            Route::get('/mudad/{id}/edit', [\App\Http\Controllers\Modules\HRController::class, 'mudadEdit'])->name('mudad.edit');
            Route::put('/mudad/{id}', [\App\Http\Controllers\Modules\HRController::class, 'mudadUpdate'])->name('mudad.update');
            Route::post('/mudad/{id}/submit', [\App\Http\Controllers\Modules\HRController::class, 'mudadSubmit'])->name('mudad.submit');
            Route::post('/mudad/{id}/approve', [\App\Http\Controllers\Modules\HRController::class, 'mudadApprove'])->name('mudad.approve');
            Route::post('/mudad/{id}/reject', [\App\Http\Controllers\Modules\HRController::class, 'mudadReject'])->name('mudad.reject');
            
            // Muqeem (Residence & Visa Management)
            Route::get('/muqeem', [\App\Http\Controllers\Modules\HRController::class, 'muqeem'])->name('muqeem');
            Route::get('/muqeem/manage', [\App\Http\Controllers\Modules\HRController::class, 'muqeemManage'])->name('muqeem.manage');
            Route::get('/muqeem/create', [\App\Http\Controllers\Modules\HRController::class, 'muqeemCreate'])->name('muqeem.create');
            Route::post('/muqeem', [\App\Http\Controllers\Modules\HRController::class, 'muqeemStore'])->name('muqeem.store');
            Route::get('/muqeem/{id}/edit', [\App\Http\Controllers\Modules\HRController::class, 'muqeemEdit'])->name('muqeem.edit');
            Route::put('/muqeem/{id}', [\App\Http\Controllers\Modules\HRController::class, 'muqeemUpdate'])->name('muqeem.update');
            Route::delete('/muqeem/{id}', [\App\Http\Controllers\Modules\HRController::class, 'muqeemDestroy'])->name('muqeem.destroy');
            Route::get('/muqeem/iqama-renewal', [\App\Http\Controllers\Modules\HRController::class, 'muqeemIqamaRenewal'])->name('muqeem.iqama-renewal');
            Route::get('/muqeem/exit-reentry', [\App\Http\Controllers\Modules\HRController::class, 'muqeemExitReentry'])->name('muqeem.exit-reentry');
            Route::get('/muqeem/final-exit', [\App\Http\Controllers\Modules\HRController::class, 'muqeemFinalExit'])->name('muqeem.final-exit');
            Route::post('/muqeem/{id}/submit', [\App\Http\Controllers\Modules\HRController::class, 'muqeemSubmit'])->name('muqeem.submit');
            Route::post('/muqeem/{id}/approve', [\App\Http\Controllers\Modules\HRController::class, 'muqeemApprove'])->name('muqeem.approve');
            Route::post('/muqeem/{id}/reject', [\App\Http\Controllers\Modules\HRController::class, 'muqeemReject'])->name('muqeem.reject');
            Route::post('/muqeem/{id}/complete', [\App\Http\Controllers\Modules\HRController::class, 'muqeemComplete'])->name('muqeem.complete');
            
            // Requests & Reports
            Route::get('/requests', [\App\Http\Controllers\Modules\HRController::class, 'requests'])->name('requests');
            Route::get('/reports', [\App\Http\Controllers\Modules\HRController::class, 'reports'])->name('reports');
            
            // Settings
            Route::get('/settings', [\App\Http\Controllers\Modules\HRController::class, 'settings'])->name('settings');
            Route::get('/settings/attendance', [\App\Http\Controllers\Modules\HRController::class, 'settingsAttendance'])->name('settings.attendance');
            Route::get('/settings/leaves', [\App\Http\Controllers\Modules\HRController::class, 'settingsLeaves'])->name('settings.leaves');
            Route::get('/settings/payroll', [\App\Http\Controllers\Modules\HRController::class, 'settingsPayroll'])->name('settings.payroll');
            Route::get('/settings/gosi', [\App\Http\Controllers\Modules\HRController::class, 'settingsGosi'])->name('settings.gosi');
        });
        
        // HR Alias Route (for backward compatibility - removed duplicate)
        // The modules.hr.index route is now defined explicitly above
        
        // الحسابات
        Route::prefix('accounting')->name('accounting.')->group(function () {
            // Dashboard (Main route)
            Route::get('/', [\App\Http\Controllers\Modules\AccountingController::class, 'index'])->name('index');
            
            // Chart of Accounts
            Route::get('/chart-of-accounts', [\App\Http\Controllers\Modules\AccountingController::class, 'chartOfAccounts'])->name('chart-of-accounts');
            Route::post('/accounts', [\App\Http\Controllers\Modules\AccountingController::class, 'createAccount'])->name('accounts.create');
            Route::put('/accounts/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updateAccount'])->name('accounts.update');
            Route::delete('/accounts/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deleteAccount'])->name('accounts.delete');
            
            // Journal Entries
            Route::get('/journal-entries', [\App\Http\Controllers\Modules\AccountingController::class, 'journalEntries'])->name('journal-entries');
            Route::get('/journal-entries/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createJournalEntry'])->name('journal-entry.create');
            Route::post('/journal-entries', [\App\Http\Controllers\Modules\AccountingController::class, 'storeJournalEntry'])->name('journal-entry.store');
            Route::get('/journal-entries/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showJournalEntry'])->name('journal-entry.show');
            Route::get('/journal-entries/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editJournalEntry'])->name('journal-entry.edit');
            Route::put('/journal-entries/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updateJournalEntry'])->name('journal-entry.update');
            Route::post('/journal-entries/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postJournalEntry'])->name('journal-entry.post');
            Route::post('/journal-entries/{id}/reverse', [\App\Http\Controllers\Modules\AccountingController::class, 'reverseJournalEntry'])->name('journal-entry.reverse');
            
            // General Ledger
            Route::get('/general-ledger', [\App\Http\Controllers\Modules\AccountingController::class, 'generalLedger'])->name('general-ledger');
            
            // Trial Balance
            Route::get('/trial-balance', [\App\Http\Controllers\Modules\AccountingController::class, 'trialBalance'])->name('trial-balance');
            
            // Financial Reports
            Route::get('/financial-reports', [\App\Http\Controllers\Modules\AccountingController::class, 'financialReports'])->name('financial-reports');
            
            // Payment Vouchers (سندات الصرف)
            Route::get('/payment-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'paymentVouchers'])->name('payment-vouchers');
            Route::get('/payment-vouchers/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createPaymentVoucher'])->name('payment-voucher.create');
            Route::post('/payment-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'storePaymentVoucher'])->name('payment-voucher.store');
            Route::get('/payment-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showPaymentVoucher'])->name('payment-voucher.show');
            Route::post('/payment-vouchers/{id}/approve', [\App\Http\Controllers\Modules\AccountingController::class, 'approvePaymentVoucher'])->name('payment-voucher.approve');
            Route::post('/payment-vouchers/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postPaymentVoucher'])->name('payment-voucher.post');
            Route::get('/payment-vouchers/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editPaymentVoucher'])->name('payment-voucher.edit');
            Route::put('/payment-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updatePaymentVoucher'])->name('payment-voucher.update');
            Route::delete('/payment-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deletePaymentVoucher'])->name('payment-voucher.delete');
            
            // Receipt Vouchers (سندات القبض)
            Route::get('/receipt-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'receiptVouchers'])->name('receipt-vouchers');
            Route::get('/receipt-vouchers/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createReceiptVoucher'])->name('receipt-voucher.create');
            Route::post('/receipt-vouchers', [\App\Http\Controllers\Modules\AccountingController::class, 'storeReceiptVoucher'])->name('receipt-voucher.store');
            Route::get('/receipt-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showReceiptVoucher'])->name('receipt-voucher.show');
            Route::post('/receipt-vouchers/{id}/approve', [\App\Http\Controllers\Modules\AccountingController::class, 'approveReceiptVoucher'])->name('receipt-voucher.approve');
            Route::post('/receipt-vouchers/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postReceiptVoucher'])->name('receipt-voucher.post');
            Route::get('/receipt-vouchers/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editReceiptVoucher'])->name('receipt-voucher.edit');
            Route::put('/receipt-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updateReceiptVoucher'])->name('receipt-voucher.update');
            Route::delete('/receipt-vouchers/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deleteReceiptVoucher'])->name('receipt-voucher.delete');
            
            // Petty Cash (الصندوق الصغير)
            Route::get('/petty-cash', [\App\Http\Controllers\Modules\AccountingController::class, 'pettyCash'])->name('petty-cash');
            Route::get('/petty-cash/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createPettyCash'])->name('petty-cash.create');
            Route::post('/petty-cash', [\App\Http\Controllers\Modules\AccountingController::class, 'storePettyCash'])->name('petty-cash.store');
            Route::get('/petty-cash/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showPettyCash'])->name('petty-cash.show');
            Route::post('/petty-cash/{id}/approve', [\App\Http\Controllers\Modules\AccountingController::class, 'approvePettyCash'])->name('petty-cash.approve');
            Route::post('/petty-cash/{id}/post', [\App\Http\Controllers\Modules\AccountingController::class, 'postPettyCash'])->name('petty-cash.post');
            Route::get('/petty-cash/{id}/edit', [\App\Http\Controllers\Modules\AccountingController::class, 'editPettyCash'])->name('petty-cash.edit');
            Route::put('/petty-cash/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'updatePettyCash'])->name('petty-cash.update');
            Route::delete('/petty-cash/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'deletePettyCash'])->name('petty-cash.delete');
            
            // Bank Reconciliation (التسوية البنكية)
            Route::get('/bank-reconciliation', [\App\Http\Controllers\Modules\AccountingController::class, 'bankReconciliation'])->name('bank-reconciliation');
            Route::get('/bank-reconciliation/create', [\App\Http\Controllers\Modules\AccountingController::class, 'createBankReconciliation'])->name('bank-reconciliation.create');
            Route::post('/bank-reconciliation', [\App\Http\Controllers\Modules\AccountingController::class, 'storeBankReconciliation'])->name('bank-reconciliation.store');
            Route::get('/bank-reconciliation/{id}', [\App\Http\Controllers\Modules\AccountingController::class, 'showBankReconciliation'])->name('bank-reconciliation.show');
        });
        
        // المخزون
        Route::get('/inventory', [\App\Http\Controllers\Modules\InventoryController::class, 'index'])->name('inventory');
        
        // المبيعات
        Route::get('/sales', [\App\Http\Controllers\Modules\SalesController::class, 'index'])->name('sales');
        
        // المشاريع
        Route::get('/projects', [\App\Http\Controllers\Modules\ProjectsController::class, 'index'])->name('projects');
        
        // الصيانة
        Route::get('/maintenance', [\App\Http\Controllers\Modules\MaintenanceController::class, 'index'])->name('maintenance');
    });
});
