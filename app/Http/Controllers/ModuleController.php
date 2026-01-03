<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * تعريف البرامج
     */
    protected $modules = [
        'hr' => [
            'code' => 'hr',
            'name' => 'الموارد البشرية',
            'description' => 'إدارة شؤون الموظفين والرواتب والحضور',
            'icon' => 'bi-people-fill',
            'color' => '#6366f1',
        ],
        'accounting' => [
            'code' => 'accounting',
            'name' => 'الحسابات',
            'description' => 'إدارة الحسابات والفواتير والتقارير المالية',
            'icon' => 'bi-calculator-fill',
            'color' => '#10b981',
        ],
        'inventory' => [
            'code' => 'inventory',
            'name' => 'المخزون',
            'description' => 'إدارة المنتجات والمخازن والجرد',
            'icon' => 'bi-box-seam-fill',
            'color' => '#f59e0b',
        ],
        'sales' => [
            'code' => 'sales',
            'name' => 'المبيعات وخدمة العملاء',
            'description' => 'إدارة العملاء والمبيعات والطلبات',
            'icon' => 'bi-cart-fill',
            'color' => '#e94560',
        ],
        'projects' => [
            'code' => 'projects',
            'name' => 'إدارة المشاريع',
            'description' => 'تتبع المشاريع والمهام والفرق',
            'icon' => 'bi-kanban-fill',
            'color' => '#8b5cf6',
        ],
        'maintenance' => [
            'code' => 'maintenance',
            'name' => 'الصيانة والمتابعة',
            'description' => 'إدارة طلبات الصيانة والأصول',
            'icon' => 'bi-tools',
            'color' => '#0ea5e9',
        ],
    ];

    /**
     * عرض لوحة تحكم البرنامج
     */
    public function show(string $moduleCode)
    {
        if (!isset($this->modules[$moduleCode])) {
            abort(404);
        }

        $module = $this->modules[$moduleCode];

        return view('dashboard.modules.index', compact('module'));
    }
}









