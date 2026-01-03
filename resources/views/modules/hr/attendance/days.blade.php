@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'أيام العمل' : 'Working Days')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e3a5f; font-weight: 800;">
            <i class="bi bi-calendar-week me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'أيام العمل' : 'Working Days' }}
        </h2>
        <button class="btn btn-merp">
            <i class="bi bi-plus-circle me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'إعدادات أيام العمل' : 'Working Days Settings' }}
        </button>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card-merp-modern">
                <h5 class="mb-4" style="color: #1e3a5f; font-weight: 800;">
                    {{ app()->getLocale() === 'ar' ? 'أيام العمل الأسبوعية' : 'Weekly Working Days' }}
                </h5>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'اليوم' : 'Day' }}</th>
                                <th style="font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'نوع اليوم' : 'Day Type' }}</th>
                                <th style="font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'وقت الدخول' : 'Check In' }}</th>
                                <th style="font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'وقت الخروج' : 'Check Out' }}</th>
                                <th style="font-weight: 800;">{{ app()->getLocale() === 'ar' ? 'ساعات العمل' : 'Working Hours' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $days = [
                                'saturday' => app()->getLocale() === 'ar' ? 'السبت' : 'Saturday',
                                'sunday' => app()->getLocale() === 'ar' ? 'الأحد' : 'Sunday',
                                'monday' => app()->getLocale() === 'ar' ? 'الإثنين' : 'Monday',
                                'tuesday' => app()->getLocale() === 'ar' ? 'الثلاثاء' : 'Tuesday',
                                'wednesday' => app()->getLocale() === 'ar' ? 'الأربعاء' : 'Wednesday',
                                'thursday' => app()->getLocale() === 'ar' ? 'الخميس' : 'Thursday',
                                'friday' => app()->getLocale() === 'ar' ? 'الجمعة' : 'Friday',
                            ];
                            @endphp
                            @foreach($days as $key => $day)
                            <tr>
                                <td><strong>{{ $day }}</strong></td>
                                <td>
                                    <span class="badge {{ in_array($key, ['friday']) ? 'bg-danger' : 'bg-success' }}">
                                        {{ in_array($key, ['friday']) ? (app()->getLocale() === 'ar' ? 'عطلة' : 'Holiday') : (app()->getLocale() === 'ar' ? 'يوم عمل' : 'Working Day') }}
                                    </span>
                                </td>
                                <td>08:00</td>
                                <td>17:00</td>
                                <td><strong>8 {{ app()->getLocale() === 'ar' ? 'ساعات' : 'hours' }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-merp-modern">
                <h5 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    {{ app()->getLocale() === 'ar' ? 'إحصائيات' : 'Statistics' }}
                </h5>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ app()->getLocale() === 'ar' ? 'أيام العمل' : 'Working Days' }}</span>
                        <strong>6</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: 85.7%; background: linear-gradient(90deg, #17a2b8 0%, #2563eb 100%);"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ app()->getLocale() === 'ar' ? 'أيام العطلة' : 'Holidays' }}</span>
                        <strong>1</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: 14.3%;"></div>
                    </div>
                </div>
                <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);">
                    <div class="text-center">
                        <h3 class="mb-0" style="color: #17a2b8; font-weight: 900;">48</h3>
                        <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'ساعة عمل أسبوعية' : 'Weekly Working Hours' }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




