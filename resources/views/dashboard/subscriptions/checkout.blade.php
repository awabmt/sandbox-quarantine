@extends('layouts.dashboard')

@section('title', 'إتمام الدفع')
@section('page-title', 'إتمام الدفع')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0" style="border-radius: 20px;">
            <div class="card-body p-5 text-center">
                <div class="mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px; background: {{ $subscription->package->color }}; color: white; font-size: 2rem;">
                        <i class="bi {{ $subscription->package->icon }}"></i>
                    </div>
                </div>

                <h4 class="fw-bold mb-2">{{ $subscription->package->name }}</h4>
                <p class="text-muted mb-4">{{ $subscription->billing_cycle === 'yearly' ? 'اشتراك سنوي' : 'اشتراك شهري' }}</p>

                <div class="bg-light rounded-3 p-4 mb-4 text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span>السعر</span>
                        <span>{{ number_format($subscription->price) }} ر.س</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>ضريبة القيمة المضافة (15%)</span>
                        <span>{{ number_format($subscription->price * 0.15, 2) }} ر.س</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>الإجمالي</strong>
                        <strong class="text-merp-accent">{{ number_format($subscription->price * 1.15, 2) }} ر.س</strong>
                    </div>
                </div>

                <div class="alert alert-info text-start">
                    <i class="bi bi-info-circle me-2"></i>
                    هذه صفحة دفع تجريبية. في الإنتاج، سيتم توجيهك لبوابة الدفع الفعلية.
                </div>

                <form action="{{ route('subscriptions.confirm', $subscription) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-merp w-100 py-3">
                        <i class="bi bi-check-circle me-2"></i>
                        تأكيد الدفع (تجريبي)
                    </button>
                </form>

                <a href="{{ route('subscriptions.index') }}" class="btn btn-link mt-3">
                    إلغاء والعودة
                </a>
            </div>
        </div>
    </div>
</div>
@endsection









