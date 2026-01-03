@extends('layouts.dashboard')

@section('title', 'الاشتراكات')
@section('page-title', 'إدارة الاشتراكات')

@section('content')
<div class="row g-4">
    <!-- Active Subscriptions -->
    <div class="col-12">
        <div class="card border-0" style="border-radius: 20px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">اشتراكاتي</h5>
                <a href="{{ route('pricing') }}" class="btn btn-merp btn-sm">
                    <i class="bi bi-plus-lg me-2"></i>
                    إضافة باقة
                </a>
            </div>
            <div class="card-body p-4">
                @if($subscriptions->isEmpty())
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-credit-card-2-back text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-2">لا توجد اشتراكات</h5>
                        <p class="text-muted mb-4">لم تشترك في أي باقة بعد. اختر الباقات المناسبة لعملك.</p>
                        <a href="{{ route('pricing') }}" class="btn btn-merp">
                            <i class="bi bi-grid me-2"></i>
                            تصفح الباقات
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-merp">
                            <thead>
                                <tr>
                                    <th>الباقة</th>
                                    <th>الحالة</th>
                                    <th>دورة الفوترة</th>
                                    <th>السعر</th>
                                    <th>تاريخ الانتهاء</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subscriptions as $subscription)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 40px; height: 40px; background: {{ $subscription->package->color }}; color: white;">
                                                    <i class="bi {{ $subscription->package->icon }}"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $subscription->package->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $subscription->package->code }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($subscription->isActive())
                                                <span class="badge bg-success">نشط</span>
                                            @elseif($subscription->status === 'pending')
                                                <span class="badge bg-warning">قيد الانتظار</span>
                                            @elseif($subscription->status === 'cancelled')
                                                <span class="badge bg-secondary">ملغي</span>
                                            @else
                                                <span class="badge bg-danger">منتهي</span>
                                            @endif
                                        </td>
                                        <td>{{ $subscription->billing_cycle === 'yearly' ? 'سنوي' : 'شهري' }}</td>
                                        <td>{{ number_format($subscription->price) }} ر.س</td>
                                        <td>
                                            @if($subscription->end_date)
                                                {{ $subscription->end_date->format('Y/m/d') }}
                                                @if($subscription->isActive())
                                                    <br>
                                                    <small class="text-muted">متبقي {{ $subscription->daysRemaining() }} يوم</small>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($subscription->status === 'pending')
                                                <a href="{{ route('subscriptions.checkout', $subscription) }}" class="btn btn-sm btn-merp">
                                                    إكمال الدفع
                                                </a>
                                            @elseif($subscription->isActive())
                                                <form action="{{ route('subscriptions.cancel', $subscription) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('هل أنت متأكد من إلغاء الاشتراك؟')">
                                                        إلغاء
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('subscriptions.renew', $subscription) }}" class="btn btn-sm btn-merp-outline">
                                                    تجديد
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection









