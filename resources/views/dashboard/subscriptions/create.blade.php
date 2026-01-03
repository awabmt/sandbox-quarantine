@extends('layouts.dashboard')

@section('title', 'اشتراك جديد')
@section('page-title', 'اشتراك جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0" style="border-radius: 20px;">
            <div class="card-body p-5">
                <!-- Package Info -->
                <div class="text-center mb-5">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px; background: {{ $package->color }}; color: white; font-size: 2rem;">
                        <i class="bi {{ $package->icon }}"></i>
                    </div>
                    <h3 class="fw-bold mb-2">{{ $package->name }}</h3>
                    <p class="text-muted">{{ $package->description }}</p>
                </div>

                <form action="{{ route('subscriptions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="package_id" value="{{ $package->id }}">

                    <!-- Billing Cycle -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">اختر دورة الفوترة</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="billing_cycle" id="monthly" value="monthly" checked>
                                <label class="btn btn-outline-primary w-100 p-4 text-start" for="monthly">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block mb-1">شهري</strong>
                                            <span class="text-muted small">مرونة أكثر</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="h4 fw-bold mb-0">{{ number_format($package->price_monthly) }}</span>
                                            <span class="text-muted">ر.س/شهر</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="billing_cycle" id="yearly" value="yearly">
                                <label class="btn btn-outline-primary w-100 p-4 text-start position-relative" for="yearly">
                                    <span class="badge bg-success position-absolute" style="top: -10px; left: 10px;">وفر 20%</span>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block mb-1">سنوي</strong>
                                            <span class="text-muted small">توفير أكبر</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="h4 fw-bold mb-0">{{ number_format($package->price_yearly) }}</span>
                                            <span class="text-muted">ر.س/سنة</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">طريقة الدفع</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="payment_method" id="card" value="card" checked>
                                <label class="btn btn-outline-secondary w-100 p-3" for="card">
                                    <i class="bi bi-credit-card me-2"></i>
                                    بطاقة ائتمان
                                </label>
                            </div>
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="payment_method" id="bank" value="bank_transfer">
                                <label class="btn btn-outline-secondary w-100 p-3" for="bank">
                                    <i class="bi bi-bank me-2"></i>
                                    تحويل بنكي
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Features -->
                    @if($package->features)
                        <div class="mb-4">
                            <label class="form-label fw-bold">مميزات الباقة</label>
                            <ul class="list-unstyled">
                                @foreach($package->features as $feature)
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <hr class="my-4">

                    <!-- Summary -->
                    <div class="bg-light rounded-3 p-4 mb-4">
                        <h6 class="fw-bold mb-3">ملخص الطلب</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $package->name }}</span>
                            <span id="summary-price">{{ number_format($package->price_monthly) }} ر.س</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>ضريبة القيمة المضافة (15%)</span>
                            <span id="summary-vat">{{ number_format($package->price_monthly * 0.15, 2) }} ر.س</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>الإجمالي</strong>
                            <strong id="summary-total">{{ number_format($package->price_monthly * 1.15, 2) }} ر.س</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-merp w-100 py-3">
                        <i class="bi bi-lock me-2"></i>
                        متابعة للدفع الآمن
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const monthlyPrice = {{ $package->price_monthly }};
    const yearlyPrice = {{ $package->price_yearly }};
    
    document.querySelectorAll('input[name="billing_cycle"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const price = this.value === 'yearly' ? yearlyPrice : monthlyPrice;
            const vat = price * 0.15;
            const total = price * 1.15;
            
            document.getElementById('summary-price').textContent = price.toLocaleString() + ' ر.س';
            document.getElementById('summary-vat').textContent = vat.toLocaleString() + ' ر.س';
            document.getElementById('summary-total').textContent = total.toLocaleString() + ' ر.س';
        });
    });
</script>
@endsection









