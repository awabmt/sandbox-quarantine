<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TenantAuthController extends Controller
{
    /**
     * صفحة تسجيل الدخول الخاصة بالشركة
     */
    public function showLogin(Request $request)
    {
        return view('auth.tenant-login');
    }

    /**
     * معالجة تسجيل الدخول للشركة
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'company_code' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'company_code.required' => app()->getLocale() === 'ar' ? 'كود الشركة مطلوب' : 'Company code is required',
        ]);

        // البحث عن الشركة بالكود
        $tenant = Tenant::where('company_code', strtoupper($validated['company_code']))->first();
        
        if (!$tenant) {
            return back()->withErrors([
                'company_code' => app()->getLocale() === 'ar' ? 'كود الشركة غير صحيح' : 'Invalid company code',
            ])->onlyInput('email', 'company_code');
        }

        if (!$tenant || !$tenant->isActive()) {
            return back()->withErrors([
                'company' => 'هذه الشركة غير نشطة أو معلقة.',
            ])->onlyInput('email', 'company');
        }

        // البحث عن المستخدم في هذه الشركة
        $user = User::where('email', $validated['email'])
            ->where('tenant_id', $tenant->id)
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'بيانات الدخول غير صحيحة.',
            ])->onlyInput('email', 'company');
        }

        // التحقق من أن المستخدم نشط
        if (!$user->is_active) {
            return back()->withErrors([
                'email' => 'حسابك معطل. يرجى التواصل مع المدير.',
            ])->onlyInput('email', 'company');
        }

        // تسجيل الدخول
        Auth::login($user, $request->boolean('remember'));
        
        // تحديث آخر تسجيل دخول
        $user->updateLastLogin();

        // حفظ معلومات الشركة في الجلسة
        session([
            'tenant_id' => $tenant->id,
            'tenant_subdomain' => $tenant->subdomain,
            'tenant_company_code' => $tenant->company_code,
        ]);

        $request->session()->regenerate();

        // توجيه إلى Launcher بدلاً من Dashboard
        return redirect()->intended(route('launcher'));
    }

    /**
     * صفحة تسجيل الدخول البسيطة (بدون كود الشركة)
     * للمستخدمين الذين نسوا كود الشركة
     */
    public function showSimpleLogin()
    {
        return view('auth.simple-login');
    }

    /**
     * تسجيل دخول بسيط (بدون كود الشركة)
     * يبحث عن المستخدم في جميع الشركات
     */
 
public function simpleLogin(Request $request)
{
    // التحقق من المدخلات
    $validated = $request->validate([
        'email' => ['required', 'string', 'email'],
        'password' => ['required', 'string'],
    ]);

    // البحث عن المستخدم النشط
    $user = User::where('email', $validated['email'])
        ->where('is_active', 1)
        ->first();

    // التحقق من كلمة المرور
    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return back()
            ->withErrors(['email' => 'بيانات الدخول غير صحيحة.'])
            ->withInput($request->only('email'));
    }

    // التحقق من أن الشركة (Tenant) نشطة
    if (!$user->tenant || !$user->tenant->isActive()) {
        return back()
            ->withErrors(['email' => 'الحساب معلق. يرجى التواصل مع الدعم الفني.'])
            ->withInput($request->only('email'));
    }

    // تسجيل الدخول
    Auth::login($user, $request->boolean('remember'));

    // تحديث آخر تسجيل دخول
    $user->updateLastLogin();

    // حفظ بيانات الشركة في الجلسة
    session([
        'tenant_id'           => $user->tenant->id,
        'tenant_subdomain'    => $user->tenant->subdomain,
        'tenant_company_code' => $user->tenant->company_code,
    ]);

    // تجديد الجلسة للحماية
    $request->session()->regenerate();

    // إعادة التوجيه
    return redirect()
        ->route('launcher')
        ->with('info', 'كود شركتك هو: ' . $user->tenant->company_code);
}
}

