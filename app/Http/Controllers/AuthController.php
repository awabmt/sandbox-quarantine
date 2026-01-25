<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * معالجة تسجيل الدخول
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // التحقق من أن المستخدم نشط
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'حسابك معطل. يرجى التواصل مع المدير.',
                ]);
            }

            // التحقق من أن الحساب نشط
            if ($user->tenant && !$user->tenant->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'الحساب معلق. يرجى التواصل مع الدعم الفني.',
                ]);
            }

            // تحديث آخر تسجيل دخول
            $user->updateLastLogin();

            $request->session()->regenerate();

            // توجيه المالك إلى Dashboard، والموظفين إلى Launcher
            if ($user->isOwner()) {
                return redirect()->intended(route('dashboard'));
            } else {
                return redirect()->intended(route('launcher'));
            }
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة.',
        ])->onlyInput('email');
    }

    /**
     * صفحة التسجيل
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * معالجة التسجيل
     */
    public function register(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'company_name' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'nullable|string|max:20',
                'password' => ['required', 'confirmed', Password::min(12)],
                'terms' => 'accepted',
            ]);

            // Start database transaction
            DB::beginTransaction();

            // إنشاء subdomain من اسم الشركة
            $subdomain = Str::slug($validated['company_name']);
            $originalSubdomain = $subdomain;
            $counter = 1;
            
            while (Tenant::where('subdomain', $subdomain)->exists()) {
                $subdomain = $originalSubdomain . '-' . $counter;
                $counter++;
            }

            // توليد كود الشركة الفريد
            $companyCode = \App\Services\CompanyCodeGenerator::generateFromName($validated['company_name']);

            // إنشاء الحساب (Tenant)
            $tenant = Tenant::create([
                'name' => $validated['company_name'],
                'subdomain' => $subdomain,
                'company_code' => $companyCode,
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'status' => 'active',
            ]);

            // إنشاء المستخدم (Owner)
            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'owner',
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
            ]);

            // Commit transaction
            DB::commit();

            // تسجيل الدخول تلقائياً
            Auth::login($user);

            // Log successful registration
            Log::info('[Registration] Successful registration', [
                'user_id' => $user->id,
                'tenant_id' => $tenant->id,
                'company_code' => $companyCode,
            ]);

            // عند التسجيل، المستخدم يكون owner دائماً، فيذهب إلى Dashboard
            return redirect()->route('dashboard')
                ->with('success', 'تم إنشاء حسابك بنجاح! كود شركتك هو: ' . $companyCode)
                ->with('company_code', $companyCode);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation errors are automatically handled by Laravel
            throw $e;
            
        } catch (\Illuminate\Database\QueryException $e) {
            // Database errors
            DB::rollBack();
            
            Log::error('[Registration] Database error', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'email' => $request->email ?? 'N/A',
            ]);

            // Check for specific database errors
            if ($e->getCode() == 23000) {
                // Duplicate entry error
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors([
                        'email' => 'البريد الإلكتروني مستخدم بالفعل. يرجى استخدام بريد آخر.',
                    ]);
            }

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'error' => 'حدث خطأ في قاعدة البيانات. يرجى المحاولة مرة أخرى أو التواصل مع الدعم الفني.',
                ]);

        } catch (\Exception $e) {
            // General errors
            DB::rollBack();
            
            Log::error('[Registration] Unexpected error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $request->email ?? 'N/A',
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'error' => 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى لاحقاً. إذا استمرت المشكلة، تواصل مع الدعم الفني.',
                ]);
        }
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * صفحة نسيت كلمة المرور
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * إرسال رابط إعادة تعيين كلمة المرور
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // TODO: إرسال البريد الإلكتروني

        return back()->with('success', 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني.');
    }
}
