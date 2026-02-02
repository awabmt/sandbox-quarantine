<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        // حسب المواصفات MERP.1.2026.md: TenantContext → Auth → TenantMiddleware
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        
        // تقييد الوصول للمالك فقط
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->isOwner()) {
                // توجيه الموظفين والمديرين إلى Launcher
                return redirect()->route('launcher');
            }
            return $next($request);
        });
    }

    /**
     * لوحة التحكم الرئيسية - للمالك فقط
     */
    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();

        // جميع الباقات (النشطة وغير النشطة)
        $packages = Package::ordered()->get();
        
        // إذا لم توجد باقات، احصل على جميع الباقات بدون فلتر
        if ($packages->isEmpty()) {
            $packages = Package::all();
        }

        // الاشتراكات النشطة
        $activeSubscriptions = $tenant->subscriptions()
            ->with('package')
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->where('end_date', '>', now())
            ->get()
            ->keyBy('package_id');

        // إضافة حالة الاشتراك لكل باقة
        $packages = $packages->map(function ($package) use ($activeSubscriptions) {
            try {
                $subscription = $activeSubscriptions->get($package->id);
                $package->is_subscribed = (bool) $subscription;
                $package->subscription = $subscription;
            } catch (\Exception $e) {
                $package->is_subscribed = false;
                $package->subscription = null;
            }
            return $package;
        });

        // إحصائيات سريعة
        $stats = [
            'active_subscriptions' => $activeSubscriptions->count(),
            'total_users' => $tenant->users()->count(),
            'days_since_joined' => $tenant->created_at->diffInDays(now()),
        ];

        return view('dashboard.index', compact('packages', 'stats', 'user', 'tenant'));
    }

    /**
     * صفحة الملف الشخصي
     */
    public function profile()
    {
        $user = auth()->user();
        return view('dashboard.profile', compact('user'));
    }

    /**
     * تحديث الملف الشخصي
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'job_title' => 'nullable|string|max:100',
        ]);

        $user->update($validated);

        return back()->with('success', 'تم تحديث الملف الشخصي بنجاح.');
    }

    /**
     * تغيير كلمة المرور
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|confirmed|min:12',
        ]);

        auth()->user()->update([
            'password' => bcrypt($validated['password']),
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }

    /**
     * إعدادات الحساب (للمالك فقط)
     */
    public function settings()
    {
        $tenant = app('tenant');
        return view('dashboard.settings', compact('tenant'));
    }

    /**
     * تحديث إعدادات الحساب
     */
    public function updateSettings(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:50',
            'cr_number' => 'nullable|string|max:50',
        ]);

        $tenant->update($validated);

        return back()->with('success', 'تم تحديث إعدادات الحساب بنجاح.');
    }
}









