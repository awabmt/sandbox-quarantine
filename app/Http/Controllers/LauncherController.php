<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LauncherController extends Controller
{
    public function __construct()
    {
        // حسب المواصفات MERP.1.2026.md: TenantContext → Auth → TenantMiddleware
        $this->middleware(['tenant.context', 'auth', 'tenant']);
    }

    /**
     * عرض صفحة Launcher الرئيسية
     */
    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();

        // جميع البرامج المتاحة
        $allModules = [
            [
                'code' => 'hr',
                'name' => app()->getLocale() === 'ar' ? 'الموارد البشرية' : 'HR',
                'description' => app()->getLocale() === 'ar' ? 'إدارة شؤون الموظفين والرواتب والحضور والإجازات' : 'Manage employees, payroll, attendance, and leaves',
                'icon' => 'bi-people-fill',
                'color' => '#6366f1',
            ],
            [
                'code' => 'accounting',
                'name' => app()->getLocale() === 'ar' ? 'الحسابات' : 'Accounting',
                'description' => app()->getLocale() === 'ar' ? 'إدارة الحسابات والفواتير والتقارير المالية' : 'Manage accounts, invoices, and financial reports',
                'icon' => 'bi-calculator-fill',
                'color' => '#10b981',
            ],
            [
                'code' => 'inventory',
                'name' => app()->getLocale() === 'ar' ? 'المخزون' : 'Inventory',
                'description' => app()->getLocale() === 'ar' ? 'إدارة المنتجات والمخازن والجرد والحركات' : 'Manage products, warehouses, inventory, and movements',
                'icon' => 'bi-box-seam-fill',
                'color' => '#f59e0b',
            ],
            [
                'code' => 'sales',
                'name' => app()->getLocale() === 'ar' ? 'المبيعات' : 'Sales',
                'description' => app()->getLocale() === 'ar' ? 'إدارة العملاء والمبيعات والطلبات والعروض' : 'Manage customers, sales, orders, and offers',
                'icon' => 'bi-cart-fill',
                'color' => '#e94560',
            ],
            [
                'code' => 'projects',
                'name' => app()->getLocale() === 'ar' ? 'المشاريع' : 'Projects',
                'description' => app()->getLocale() === 'ar' ? 'تتبع المشاريع والمهام والفرق والتقدم' : 'Track projects, tasks, teams, and progress',
                'icon' => 'bi-kanban-fill',
                'color' => '#8b5cf6',
            ],
            [
                'code' => 'maintenance',
                'name' => app()->getLocale() === 'ar' ? 'الصيانة' : 'Maintenance',
                'description' => app()->getLocale() === 'ar' ? 'إدارة طلبات الصيانة والأصول والمعدات' : 'Manage maintenance requests, assets, and equipment',
                'icon' => 'bi-tools',
                'color' => '#0ea5e9',
            ],
        ];

        // التحقق من الاشتراكات
        $activeSubscriptions = [];
        try {
            if ($tenant && method_exists($tenant, 'activeSubscriptions')) {
                $subscriptions = $tenant->activeSubscriptions()
                    ->with('package')
                    ->get();
                
                // استخراج أكواد الباقات من الاشتراكات
                $activeSubscriptions = $subscriptions->map(function ($subscription) {
                    return $subscription->package ? $subscription->package->code : null;
                })->filter()->toArray();
            }
        } catch (\Exception $e) {
            \Log::warning('Error loading active subscriptions: ' . $e->getMessage());
        }

        // إضافة حالة الاشتراك لكل برنامج
        $modules = [];
        foreach ($allModules as $module) {
            try {
                // التحقق من الاشتراك
                $isSubscribed = in_array($module['code'], $activeSubscriptions);
                
                // التحقق من صلاحية المستخدم
                $canAccess = true; // افتراضياً، نعرض جميع الباقات
                
                if ($user && method_exists($user, 'canAccessPackage')) {
                    try {
                        $canAccess = $user->canAccessPackage($module['code']);
                    } catch (\Exception $e) {
                        \Log::warning('Error checking canAccessPackage for ' . $module['code'] . ': ' . $e->getMessage());
                        $canAccess = true; // في حالة الخطأ، نعرض الباقة
                    }
                }
                
                // إذا كان المستخدم مالك أو مدير، يعطيه صلاحية كاملة
                if ($user) {
                    if (method_exists($user, 'isOwner') && $user->isOwner()) {
                        $canAccess = true;
                    } elseif (method_exists($user, 'isAdmin') && $user->isAdmin()) {
                        $canAccess = true;
                    }
                }
                
                $module['subscribed'] = $isSubscribed && $canAccess;
            } catch (\Exception $e) {
                \Log::warning('Error processing module ' . $module['code'] . ': ' . $e->getMessage());
                // في حالة الخطأ، نعرض البرنامج كمفعل (للمالك والمدير)
                $module['subscribed'] = ($user && method_exists($user, 'isOwner') && $user->isOwner()) || 
                                       ($user && method_exists($user, 'isAdmin') && $user->isAdmin());
            }
            
            $modules[] = $module;
        }

        // التأكد من أن $modules ليست فارغة
        if (empty($modules)) {
            \Log::error('No modules found in launcher! Using default modules.');
            // إضافة حالة subscribed افتراضية للباقات
            $modules = array_map(function ($module) use ($user) {
                $module['subscribed'] = ($user && method_exists($user, 'isOwner') && $user->isOwner()) || 
                                       ($user && method_exists($user, 'isAdmin') && $user->isAdmin());
                return $module;
            }, $allModules);
        }

        // التأكد من أن جميع الباقات لها subscribed
        $modules = array_map(function ($module) {
            if (!isset($module['subscribed'])) {
                $module['subscribed'] = false;
            }
            return $module;
        }, $modules);

        return view('launcher.index', compact('tenant', 'modules'));
    }
}







