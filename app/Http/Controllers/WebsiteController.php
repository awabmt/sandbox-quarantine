<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    /**
     * الصفحة الرئيسية
     */
    public function home()
    {
        try {
            $packages = Package::active()->ordered()->get();
        } catch (\Exception $e) {
            // إذا لم يكن الجدول موجوداً، استخدم مصفوفة فارغة
            $packages = collect([]);
        }
        
        return view('website.home', compact('packages'));
    }

    /**
     * صفحة المميزات
     */
    public function features()
    {
        return view('website.features');
    }

    /**
     * صفحة الأسعار والباقات
     */
    public function pricing()
    {
        try {
            $plans = Package::active()->ordered()->get();
        } catch (\Exception $e) {
            // إذا لم يكن الجدول موجوداً، استخدم مصفوفة فارغة
            $plans = collect([]);
        }
        
        return view('website.pricing', compact('plans'));
    }

    /**
     * صفحة من نحن
     */
    public function about()
    {
        return view('website.about');
    }

    /**
     * صفحة تواصل معنا
     */
    public function contact()
    {
        return view('website.contact');
    }

    /**
     * صفحة التطبيق المحمول
     */
    public function mobileApp()
    {
        $appInfo = [
            'name' => 'MERP HR Mobile',
            'version' => '1.0.0',
            'platform' => 'Android & iOS',
            'location' => '/mobile_app',
            'description' => 'تطبيق موبايل شامل لإدارة الموارد البشرية'
        ];

        $colors = [
            'Primary' => '#2B5BA4',
            'Secondary' => '#1BB5A4',
            'Success' => '#10B981',
            'Warning' => '#F59E0B',
            'Danger' => '#EF4444'
        ];

        $features = [
            [
                'icon' => 'qr-code-scan',
                'title' => 'مسح الباركود',
                'items' => ['تسجيل الحضور', 'تسجيل الخروج', 'مسح سريع']
            ],
            [
                'icon' => 'calendar-check',
                'title' => 'إدارة الإجازات',
                'items' => ['طلب إجازة', 'متابعة الطلبات', 'رصيد الإجازات']
            ],
            [
                'icon' => 'wallet2',
                'title' => 'الرواتب',
                'items' => ['عرض الرواتب', 'سجل الرواتب', 'تفاصيل الراتب']
            ],
            [
                'icon' => 'clock-history',
                'title' => 'الحضور',
                'items' => ['تسجيل الحضور', 'سجل الحضور', 'إحصائيات']
            ]
        ];

        return view('website.mobile-app', compact('appInfo', 'colors', 'features'));
    }

    /**
     * إرسال رسالة تواصل
     */
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // TODO: إرسال البريد الإلكتروني أو حفظ الرسالة

        return back()->with('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
    }

    /**
     * تبديل اللغة
     */
    public function switchLocale(Request $request, string $locale)
    {
        if (in_array($locale, ['ar', 'en'])) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
        }

        return redirect()->back();
    }
}



