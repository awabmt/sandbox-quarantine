<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LauncherController extends Controller
{
    /**
     * عرض صفحة Launcher الرئيسية
     */
    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();

        // جميع البرامج
        $allModules = [
            [
                'code' => 'hr',
                'name' => app()->getLocale() === 'ar' ? 'الموارد البشرية' : 'HR',
                'icon' => 'bi-people-fill',
                'color' => '#6366f1',
            ],
            [
                'code' => 'accounting',
                'name' => app()->getLocale() === 'ar' ? 'الحسابات' : 'Accounting',
                'icon' => 'bi-calculator-fill',
                'color' => '#10b981',
            ],
            [
                'code' => 'inventory',
                'name' => app()->getLocale() === 'ar' ? 'المخزون' : 'Inventory',
                'icon' => 'bi-box-seam-fill',
                'color' => '#f59e0b',
            ],
            [
                'code' => 'sales',
                'name' => app()->getLocale() === 'ar' ? 'المبيعات' : 'Sales',
                'icon' => 'bi-cart-fill',
                'color' => '#e94560',
            ],
            [
                'code' => 'projects',
                'name' => app()->getLocale() === 'ar' ? 'المشاريع' : 'Projects',
                'icon' => 'bi-kanban-fill',
                'color' => '#8b5cf6',
            ],
            [
                'code' => 'maintenance',
                'name' => app()->getLocale() === 'ar' ? 'الصيانة' : 'Maintenance',
                'icon' => 'bi-tools',
                'color' => '#0ea5e9',
            ],
        ];

        // التحقق من الاشتراكات
        $activeSubscriptions = $tenant->activeSubscriptions()
            ->with('package')
            ->get()
            ->pluck('package.code')
            ->toArray();

        // إضافة حالة الاشتراك لكل برنامج
        $modules = array_map(function ($module) use ($activeSubscriptions, $user) {
            // التحقق من الاشتراك وصلاحية المستخدم
            $isSubscribed = in_array($module['code'], $activeSubscriptions);
            $canAccess = $user->canAccessPackage($module['code']);
            
            $module['subscribed'] = $isSubscribed && $canAccess;
            return $module;
        }, $allModules);

        return view('launcher.index', compact('tenant', 'modules'));
    }
}







