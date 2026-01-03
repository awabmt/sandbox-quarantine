<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserModule;
use Illuminate\Http\Request;

class UserPermissionController extends Controller
{
    /**
     * صفحة صلاحيات المستخدم
     */
    public function edit(User $user)
    {
        $tenant = app('tenant');
        
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        // الباقات المفعلة للشركة
        $availablePackages = $tenant->activeSubscriptions()
            ->with('package')
            ->get()
            ->pluck('package')
            ->filter();

        // تحميل صلاحيات المستخدم الحالية
        $user->load('modules.package');

        return view('dashboard.users.permissions', compact('user', 'availablePackages'));
    }

    /**
     * تحديث صلاحيات المستخدم
     */
    public function update(Request $request, User $user)
    {
        $tenant = app('tenant');
        
        if ($user->tenant_id !== $tenant->id) {
            abort(403);
        }

        // منع تعديل صلاحيات المالك
        if ($user->isOwner()) {
            return back()->with('error', 'لا يمكن تعديل صلاحيات المالك');
        }

        $validated = $request->validate([
            'modules' => 'nullable|array',
            'modules.*.active' => 'nullable',
            'modules.*.permissions' => 'nullable|array',
            'modules.*.permissions.*' => 'in:read,create,update,delete',
        ]);

        // حذف جميع الصلاحيات الحالية
        $user->modules()->delete();

        // إضافة الصلاحيات الجديدة
        if (!empty($validated['modules'])) {
            foreach ($validated['modules'] as $packageId => $moduleData) {
                if (!empty($moduleData['active'])) {
                    UserModule::create([
                        'user_id' => $user->id,
                        'package_id' => $packageId,
                        'permissions' => $moduleData['permissions'] ?? [],
                        'is_active' => true,
                    ]);
                }
            }
        }

        return redirect()->route('users.index')
            ->with('success', 'تم تحديث صلاحيات المستخدم بنجاح');
    }
}







