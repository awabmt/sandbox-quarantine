<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'الموارد البشرية',
                'name_en' => 'Human Resources',
                'code' => 'hr',
                'description' => 'إدارة شاملة لشؤون الموظفين والرواتب والحضور والإجازات',
                'description_en' => 'Complete HR management including payroll, attendance and leaves',
                'price_monthly' => 299,
                'price_yearly' => 2870,
                'icon' => 'bi-people-fill',
                'color' => '#6366f1',
                'features' => [
                    'إدارة بيانات الموظفين',
                    'نظام الحضور والانصراف',
                    'إدارة الإجازات',
                    'مسير الرواتب',
                    'تقييم الأداء',
                    'التقارير والإحصائيات',
                ],
                'sort_order' => 1,
            ],
            [
                'name' => 'الحسابات',
                'name_en' => 'Accounting',
                'code' => 'accounting',
                'description' => 'نظام محاسبي متكامل مع دعم الفوترة الإلكترونية ZATCA',
                'description_en' => 'Complete accounting system with ZATCA e-invoicing support',
                'price_monthly' => 399,
                'price_yearly' => 3830,
                'icon' => 'bi-calculator-fill',
                'color' => '#10b981',
                'features' => [
                    'دفتر الأستاذ العام',
                    'إدارة الفواتير',
                    'فوترة إلكترونية ZATCA',
                    'تقارير مالية',
                    'إدارة المصروفات',
                    'ضريبة القيمة المضافة',
                ],
                'sort_order' => 2,
            ],
            [
                'name' => 'المخزون',
                'name_en' => 'Inventory',
                'code' => 'inventory',
                'description' => 'إدارة المخزون والمنتجات والمستودعات بكفاءة عالية',
                'description_en' => 'Efficient inventory and warehouse management',
                'price_monthly' => 249,
                'price_yearly' => 2390,
                'icon' => 'bi-box-seam-fill',
                'color' => '#f59e0b',
                'features' => [
                    'إدارة المنتجات',
                    'تعدد المستودعات',
                    'تتبع المخزون',
                    'تنبيهات النفاد',
                    'الباركود',
                    'تقارير المخزون',
                ],
                'sort_order' => 3,
            ],
            [
                'name' => 'المبيعات وخدمة العملاء',
                'name_en' => 'Sales & CRM',
                'code' => 'sales',
                'description' => 'إدارة المبيعات والعملاء وعروض الأسعار والطلبات',
                'description_en' => 'Sales, customer and order management',
                'price_monthly' => 349,
                'price_yearly' => 3350,
                'icon' => 'bi-cart-fill',
                'color' => '#e94560',
                'features' => [
                    'إدارة العملاء',
                    'عروض الأسعار',
                    'إدارة الطلبات',
                    'متابعة المبيعات',
                    'خدمة العملاء',
                    'تقارير المبيعات',
                ],
                'sort_order' => 4,
            ],
            [
                'name' => 'إدارة المشاريع',
                'name_en' => 'Projects',
                'code' => 'projects',
                'description' => 'تخطيط وتتبع المشاريع والمهام والفرق',
                'description_en' => 'Project planning, task and team tracking',
                'price_monthly' => 199,
                'price_yearly' => 1910,
                'icon' => 'bi-kanban-fill',
                'color' => '#8b5cf6',
                'features' => [
                    'إدارة المشاريع',
                    'لوحة كانبان',
                    'تتبع المهام',
                    'إدارة الفرق',
                    'الجداول الزمنية',
                    'تقارير الإنجاز',
                ],
                'sort_order' => 5,
            ],
            [
                'name' => 'الصيانة والمتابعة',
                'name_en' => 'Maintenance',
                'code' => 'maintenance',
                'description' => 'إدارة طلبات الصيانة والأصول والجدولة',
                'description_en' => 'Maintenance requests, assets and scheduling',
                'price_monthly' => 179,
                'price_yearly' => 1720,
                'icon' => 'bi-tools',
                'color' => '#0ea5e9',
                'features' => [
                    'طلبات الصيانة',
                    'إدارة الأصول',
                    'جدولة الصيانة',
                    'تتبع الفنيين',
                    'سجل الصيانة',
                    'التقارير',
                ],
                'sort_order' => 6,
            ],
        ];

        foreach ($packages as $package) {
            Package::updateOrCreate(
                ['code' => $package['code']],
                array_merge($package, ['is_active' => true])
            );
        }
    }
}









