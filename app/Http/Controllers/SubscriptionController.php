<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    /**
     * عرض جميع الاشتراكات
     */
    public function index()
    {
        $tenant = app('tenant');
        
        $subscriptions = $tenant->subscriptions()
            ->with('package')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.subscriptions.index', compact('subscriptions'));
    }

    /**
     * صفحة الاشتراك في باقة
     */
    public function create(Request $request)
    {
        $packageCode = $request->get('package');
        $package = Package::where('code', $packageCode)->firstOrFail();
        $tenant = app('tenant');

        // التحقق من عدم وجود اشتراك نشط
        $existingSubscription = $tenant->subscriptions()
            ->where('package_id', $package->id)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->first();

        if ($existingSubscription) {
            return redirect()->route('subscriptions.index')
                ->with('info', 'أنت مشترك بالفعل في هذه الباقة.');
        }

        return view('dashboard.subscriptions.create', compact('package'));
    }

    /**
     * معالجة الاشتراك
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'billing_cycle' => 'required|in:monthly,yearly',
            'payment_method' => 'required|in:card,bank_transfer',
        ]);

        $tenant = app('tenant');
        $package = Package::findOrFail($validated['package_id']);

        // حساب السعر
        $price = $validated['billing_cycle'] === 'yearly' 
            ? $package->price_yearly 
            : $package->price_monthly;

        // إنشاء الاشتراك
        $subscription = Subscription::create([
            'tenant_id' => $tenant->id,
            'package_id' => $package->id,
            'billing_cycle' => $validated['billing_cycle'],
            'price' => $price,
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
        ]);

        // إنشاء سجل الدفع
        $payment = Payment::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'amount' => $price,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        // TODO: توجيه لبوابة الدفع الفعلية
        // حالياً نقوم بتفعيل الاشتراك مباشرة للتجربة
        
        return redirect()->route('subscriptions.checkout', $subscription->id);
    }

    /**
     * صفحة الدفع
     */
    public function checkout(Subscription $subscription)
    {
        // التحقق من ملكية الاشتراك
        $tenant = app('tenant');
        if ($subscription->tenant_id !== $tenant->id) {
            abort(403);
        }

        $subscription->load('package');

        return view('dashboard.subscriptions.checkout', compact('subscription'));
    }

    /**
     * تأكيد الدفع (للتجربة)
     */
    public function confirmPayment(Request $request, Subscription $subscription)
    {
        $tenant = app('tenant');
        if ($subscription->tenant_id !== $tenant->id) {
            abort(403);
        }

        // حساب تاريخ الانتهاء
        $endDate = $subscription->billing_cycle === 'yearly' 
            ? now()->addYear() 
            : now()->addMonth();

        // تفعيل الاشتراك - التأكد من تعيين جميع الحقول المطلوبة
        $subscription->update([
            'status' => 'active',
            'start_date' => now(),
            'end_date' => $endDate,
            'transaction_id' => 'TXN-' . strtoupper(uniqid()),
        ]);

        // تحديث الدفع
        $subscription->payments()->update([
            'status' => 'completed',
            'transaction_id' => $subscription->transaction_id,
        ]);

        // إعادة تحميل الاشتراك للتأكد من الحصول على البيانات المحدثة
        $subscription->refresh();
        $subscription->load('package');

        // Log للتحقق من نجاح التفعيل
        \Log::info('[Subscription] Activated successfully', [
            'subscription_id' => $subscription->id,
            'tenant_id' => $tenant->id,
            'package_code' => $subscription->package->code ?? 'N/A',
            'status' => $subscription->status,
            'start_date' => $subscription->start_date?->format('Y-m-d H:i:s'),
            'end_date' => $subscription->end_date?->format('Y-m-d H:i:s'),
        ]);

        // توجيه المالك إلى Dashboard، والموظفين إلى Launcher
        $user = auth()->user();
        $redirect = $user->isOwner() 
            ? redirect()->route('dashboard')
            : redirect()->route('launcher');
            
        return $redirect->with('success', 'تم تفعيل اشتراكك بنجاح! يمكنك الآن استخدام ' . $subscription->package->name);
    }

    /**
     * إلغاء الاشتراك
     */
    public function cancel(Subscription $subscription)
    {
        $tenant = app('tenant');
        if ($subscription->tenant_id !== $tenant->id) {
            abort(403);
        }

        $subscription->cancel();

        return back()->with('success', 'تم إلغاء الاشتراك. ستظل قادراً على استخدام الباقة حتى نهاية فترة الاشتراك الحالية.');
    }

    /**
     * تجديد الاشتراك
     */
    public function renew(Subscription $subscription)
    {
        $tenant = app('tenant');
        if ($subscription->tenant_id !== $tenant->id) {
            abort(403);
        }

        return redirect()->route('subscriptions.create', ['package' => $subscription->package->code]);
    }
}









