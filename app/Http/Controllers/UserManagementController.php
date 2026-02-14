<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    /**
     * عرض جميع المستخدمين
     */
    public function index()
    {
        $tenant = app('tenant');
        
        $users = $tenant->users()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.users.index', compact('users'));
    }

    /**
     * صفحة إضافة مستخدم
     */
    public function create()
    {
        $tenant = app('tenant');
        
        // الباقات المفعلة للشركة
        $availablePackages = $tenant->activeSubscriptions()
            ->with('package')
            ->get()
            ->pluck('package')
            ->filter();

        return view('dashboard.users.create', compact('availablePackages'));
    }

    /**
     * حفظ مستخدم جديد
     */
    public function store(Request $request)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->where('tenant_id', $tenant->id)],
            'phone' => 'nullable|string|max:20',
            'job_title' => 'nullable|string|max:100',
            'role' => 'required|in:admin,user',
            'password' => ['required', 'confirmed', Password::min(12)],
            'modules' => 'nullable|array',
            'modules.*' => 'exists:packages,id',
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'job_title' => $validated['job_title'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        // إضافة البرامج المسموح بها للمستخدم
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $packageId) {
                \App\Models\UserModule::create([
                    'user_id' => $user->id,
                    'package_id' => $packageId,
                    'permissions' => ['read', 'create', 'update', 'delete'], // صلاحيات كاملة افتراضياً
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('users.index')
            ->with('success', 'تم إضافة المستخدم بنجاح.');
    }

    /**
     * صفحة تعديل مستخدم
     */
    public function edit(User $user)
    {
        $tenant = app('tenant');
        
        // التحقق من أن المستخدم تابع للحساب
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        return view('dashboard.users.edit', compact('user'));
    }

    /**
     * تحديث مستخدم
     */
    public function update(Request $request, User $user)
    {
        $tenant = app('tenant');
        
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'job_title' => 'nullable|string|max:100',
            'role' => 'required|in:admin,user',
            'is_active' => 'boolean',
        ]);

        // منع تغيير صلاحية المالك
        if ($user->isOwner()) {
            unset($validated['role']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'تم تحديث المستخدم بنجاح.');
    }

    /**
     * إعادة تعيين كلمة مرور المستخدم
     */
    public function resetPassword(Request $request, User $user)
    {
        $tenant = app('tenant');
        
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // إلغاء جميع الجلسات
        $user->incrementTokenVersion();

        return back()->with('success', 'تم إعادة تعيين كلمة المرور بنجاح.');
    }

    /**
     * تعطيل/تفعيل مستخدم
     */
    public function toggleStatus(User $user)
    {
        $tenant = app('tenant');
        
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        // منع تعطيل المالك
        if ($user->isOwner()) {
            return back()->with('error', 'لا يمكن تعطيل حساب المالك.');
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $status = $user->is_active ? 'تفعيل' : 'تعطيل';

        return back()->with('success', "تم {$status} المستخدم بنجاح.");
    }

    /**
     * حذف مستخدم
     */
    public function destroy(User $user)
    {
        $tenant = app('tenant');
        
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        // منع حذف المالك
        if ($user->isOwner()) {
            return back()->with('error', 'لا يمكن حذف حساب المالك.');
        }

        // منع حذف النفس
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الخاص.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح.');
    }
}



