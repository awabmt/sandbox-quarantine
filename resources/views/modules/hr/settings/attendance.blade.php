@extends('layouts.hr-module')

@section('title', app()->getLocale() === 'ar' ? 'إعدادات الحضور' : 'Attendance Settings')

@section('content')
<div class="container-fluid py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('modules.hr.settings') }}" style="color: #00A89C;">{{ app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings' }}</a></li>
                    <li class="breadcrumb-item active">{{ app()->getLocale() === 'ar' ? 'إعدادات الحضور' : 'Attendance Settings' }}</li>
                </ol>
            </nav>
            <h2 style="color: #1e3a5f; font-weight: 800;">
                <i class="bi bi-clock me-2"></i>
                {{ app()->getLocale() === 'ar' ? 'إعدادات الحضور والانصراف' : 'Attendance Settings' }}
            </h2>
        </div>
        <a href="{{ route('modules.hr.settings') }}" class="btn btn-merp-outline">
            <i class="bi bi-arrow-left me-2"></i>
            {{ app()->getLocale() === 'ar' ? 'رجوع' : 'Back' }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-merp-modern">
                <h5 class="mb-4" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-clock-history me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'أوقات العمل' : 'Working Hours' }}
                </h5>
                
                <form>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت بداية العمل' : 'Work Start Time' }}</label>
                            <input type="time" class="form-control" value="08:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت نهاية العمل' : 'Work End Time' }}</label>
                            <input type="time" class="form-control" value="17:00">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت بداية الاستراحة' : 'Break Start Time' }}</label>
                            <input type="time" class="form-control" value="12:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'وقت نهاية الاستراحة' : 'Break End Time' }}</label>
                            <input type="time" class="form-control" value="13:00">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'ساعات العمل اليومية' : 'Daily Working Hours' }}</label>
                        <input type="number" class="form-control" value="8" min="1" max="24" step="0.5">
                    </div>

                    <hr>

                    <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                        {{ app()->getLocale() === 'ar' ? 'قواعد الحضور' : 'Attendance Rules' }}
                    </h6>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allowLateCheckIn" checked>
                            <label class="form-check-label" for="allowLateCheckIn">
                                {{ app()->getLocale() === 'ar' ? 'السماح بالتأخير مع تسجيل مخالفة' : 'Allow late check-in with violation record' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'حد التأخير المسموح (بالدقائق)' : 'Allowed Late Minutes' }}</label>
                        <input type="number" class="form-control" value="15" min="0">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="allowEarlyCheckOut" checked>
                            <label class="form-check-label" for="allowEarlyCheckOut">
                                {{ app()->getLocale() === 'ar' ? 'السماح بالانصراف المبكر مع تسجيل مخالفة' : 'Allow early check-out with violation record' }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'حد الانصراف المبكر المسموح (بالدقائق)' : 'Allowed Early Check-out Minutes' }}</label>
                        <input type="number" class="form-control" value="30" min="0">
                    </div>

                    <button type="submit" class="btn btn-merp">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ app()->getLocale() === 'ar' ? 'حفظ الإعدادات' : 'Save Settings' }}
                    </button>
                </form>
            </div>

            {{-- موقع تسجيل الحضور (للتطبيق) - Geofence --}}
            <div class="card-merp-modern mt-4">
                <h5 class="mb-4" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-geo-alt me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'موقع تسجيل الحضور (للتطبيق)' : 'Attendance Check-in Location (App)' }}
                </h5>
                <p class="text-muted small mb-4">
                    {{ app()->getLocale() === 'ar'
                        ? 'حدد الموقع الذي يسمح للموظفين بتسجيل الحضور والانصراف من تطبيق الموبايل. الصق رابط الموقع من Google Maps (شارك → نسخ الرابط).'
                        : 'Set the location where employees can check in/out from the mobile app. Paste the location link from Google Maps (Share → Copy link).' }}
                </p>

                @if(isset($attendanceSites) && $attendanceSites->isNotEmpty())
                    <div class="table-responsive mb-4">
                        <table class="table table-borderless mb-0">
                            <thead>
                                <tr style="border-bottom: 2px solid #e5e7eb;">
                                    <th class="fw-bold" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th>
                                    <th class="fw-bold" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الموقع' : 'Location' }}</th>
                                    <th class="fw-bold" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'نصف القطر (م)' : 'Radius (m)' }}</th>
                                    <th class="fw-bold" style="color: #1e3a5f;">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendanceSites as $site)
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td>{{ $site->name }}</td>
                                    <td>
                                        <a href="https://www.google.com/maps?q={{ (float)$site->latitude }},{{ (float)$site->longitude }}" target="_blank" rel="noopener" class="text-decoration-none">
                                            <i class="bi bi-geo-alt me-1"></i>{{ number_format((float)$site->latitude, 5) }}, {{ number_format((float)$site->longitude, 5) }}
                                        </a>
                                    </td>
                                    <td>{{ $site->radius_meters }} m</td>
                                    <td>
                                        @if($site->is_active)
                                            <span class="badge bg-success">{{ app()->getLocale() === 'ar' ? 'فعّال' : 'Active' }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ app()->getLocale() === 'ar' ? 'غير فعّال' : 'Inactive' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('modules.hr.settings.attendance.site.toggle', $site->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                {{ $site->is_active ? (app()->getLocale() === 'ar' ? 'إلغاء التفعيل' : 'Deactivate') : (app()->getLocale() === 'ar' ? 'تفعيل' : 'Activate') }}
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-primary ms-1" onclick="fillSiteForm('{{ $site->id }}', '{{ addslashes($site->name) }}', '{{ $site->latitude }}', '{{ $site->longitude }}', '{{ $site->radius_meters }}', {{ $site->is_active ? 'true' : 'false' }})">
                                            {{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <form action="{{ route('modules.hr.settings.attendance.site.store') }}" method="POST">
                    @csrf
                    @if(isset($attendanceSites) && $attendanceSites->isNotEmpty())
                        <input type="hidden" name="id" id="site_id" value="{{ old('id') }}">
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ app()->getLocale() === 'ar' ? 'يرجى تصحيح الأخطاء التالية:' : 'Please fix the following:' }}</strong>
                            <ul class="mb-0 mt-2 list-unstyled">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'اسم الموقع' : 'Site Name' }}</label>
                            <input type="text" name="name" id="site_name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: المقر الرئيسي' : 'e.g. Main Office' }}" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">{{ app()->getLocale() === 'ar' ? 'نصف القطر (متر)' : 'Radius (meters)' }}</label>
                            <input type="number" name="radius_meters" id="site_radius_meters" class="form-control {{ $errors->has('radius_meters') ? 'is-invalid' : '' }}" min="10" max="2000" value="{{ old('radius_meters', 150) }}" required>
                            @error('radius_meters')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">{{ app()->getLocale() === 'ar' ? 'المسافة المسموحة من المركز (10–2000 م)' : 'Allowed distance from center (10–2000 m)' }}</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-link-45deg me-1"></i>
                            {{ app()->getLocale() === 'ar' ? 'رابط موقع Google Maps' : 'Google Maps location link' }}
                        </label>
                        <input type="url" name="google_maps_url" id="site_google_maps_url" class="form-control {{ $errors->has('latitude') || $errors->has('longitude') ? 'is-invalid' : '' }}" placeholder="https://www.google.com/maps?q=24.7136,46.6753 أو انسخ الرابط من تطبيق الخرائط" dir="ltr" autocomplete="off" value="{{ old('google_maps_url') }}">
                        <small class="text-muted d-block mt-1">
                            {{ app()->getLocale() === 'ar' ? 'من Google Maps: انقر على الموقع → شارك → نسخ الرابط. تدعم الروابط الطويلة والقصيرة (maps.app.goo.gl).' : 'From Google Maps: tap location → Share → Copy link. Short links (maps.app.goo.gl) are supported.' }}
                        </small>
                        @if($errors->has('latitude') || $errors->has('longitude'))
                            <div class="invalid-feedback d-block">{{ $errors->first('latitude') ?: $errors->first('longitude') }}</div>
                        @endif
                        <div id="site_coords_feedback" class="mt-2 small" style="display: none;"></div>
                    </div>
                    <input type="hidden" name="latitude" id="site_latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="site_longitude" value="{{ old('longitude') }}">
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="site_is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="site_is_active">
                                {{ app()->getLocale() === 'ar' ? 'الموقع فعّال (يُستخدم في التطبيق)' : 'Site active (used by app)' }}
                            </label>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-merp">
                            <i class="bi bi-geo-alt me-2"></i>
                            {{ app()->getLocale() === 'ar' ? 'حفظ موقع تسجيل الحضور' : 'Save Attendance Location' }}
                        </button>
                        @if(isset($attendanceSites) && $attendanceSites->isNotEmpty())
                            <button type="button" class="btn btn-outline-secondary" onclick="clearSiteForm()">
                                <i class="bi bi-plus-circle me-2"></i>
                                {{ app()->getLocale() === 'ar' ? 'موقع جديد' : 'New location' }}
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-merp-modern">
                <h6 class="mb-3" style="color: #1e3a5f; font-weight: 800;">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ app()->getLocale() === 'ar' ? 'معلومات' : 'Information' }}
                </h6>
                <p class="text-muted small mb-0">
                    {{ app()->getLocale() === 'ar' 
                        ? 'قم بتكوين أوقات العمل وقواعد الحضور والانصراف. هذه الإعدادات ستطبق على جميع الموظفين ما لم يتم تحديد إعدادات خاصة لموظف معين.' 
                        : 'Configure working hours and attendance rules. These settings will apply to all employees unless specific settings are set for a particular employee.' }}
                </p>
                <hr>
                <p class="text-muted small mb-0">
                    <i class="bi bi-geo-alt me-1"></i>
                    {{ app()->getLocale() === 'ar' 
                        ? 'موقع تسجيل الحضور: يُستخدم من تطبيق الموبايل. الموظف يجب أن يكون ضمن النطاق المحدد (نصف القطر بالمتر) لتسجيل الحضور أو الانصراف.' 
                        : 'Attendance location: used by the mobile app. Employee must be within the set radius (meters) to check in or check out.' }}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
(function() {
    var urlInput = document.getElementById('site_google_maps_url');
    var latInput = document.getElementById('site_latitude');
    var lngInput = document.getElementById('site_longitude');
    var feedback = document.getElementById('site_coords_feedback');
    var siteForm = urlInput ? urlInput.closest('form') : null;

    function parseGoogleMapsUrl(url) {
        if (!url || typeof url !== 'string') return null;
        url = url.trim();
        var lat = null, lng = null;
        // ?q=24.7136,46.6753 or ?q=24.7136,46.6753&...
        var m = url.match(/[?&]q=([-\d.]+)[,%2C]+([-\d.]+)/i);
        if (m) { lat = parseFloat(m[1]); lng = parseFloat(m[2]); }
        // /@24.7136,46.6753, or /@24.7136,46.6753,
        if (lat == null && (m = url.match(/@([-\d.]+)[,%2C]\s*([-\d.]+)/))) { lat = parseFloat(m[1]); lng = parseFloat(m[2]); }
        // query=24.7136,46.6753 or query=24.7136%2C46.6753
        if (lat == null && (m = url.match(/query=([-\d.]+)(?:%2C|,)([-\d.]+)/i))) { lat = parseFloat(m[1]); lng = parseFloat(m[2]); }
        // /place/.../@24.7136,46.6753
        if (lat == null && (m = url.match(/@(-?\d+\.?\d*)[,%2C]\s*(-?\d+\.?\d*)/))) { lat = parseFloat(m[1]); lng = parseFloat(m[2]); }
        if (lat != null && lng != null && !isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180)
            return { lat: lat, lng: lng };
        return null;
    }

    function showFeedback(ok, text) {
        if (!feedback) return;
        feedback.style.display = 'block';
        feedback.className = 'mt-2 small ' + (ok ? 'text-success' : 'text-danger');
        feedback.textContent = text;
    }

    function isShortMapsLink(url) {
        return /^(https?:\/\/)?(maps\.app\.goo\.gl|goo\.gl\/maps)\//i.test((url || '').trim());
    }

    function tryResolveShortLink(url, done) {
        if (!url || !isShortMapsLink(url)) { done(null); return; }
        showFeedback(false, '{{ app()->getLocale() === "ar" ? "جاري فتح الرابط القصير واستخراج الموقع..." : "Resolving short link..." }}');
        fetch(url.trim(), { method: 'GET', redirect: 'follow', credentials: 'omit' })
            .then(function(r) { done(r.url); })
            .catch(function() { done(null); });
    }

    if (urlInput) {
        urlInput.addEventListener('input', function() {
            var val = this.value.trim();
            var parsed = parseGoogleMapsUrl(val);
            if (parsed) {
                latInput.value = parsed.lat;
                lngInput.value = parsed.lng;
                showFeedback(true, '{{ app()->getLocale() === "ar" ? "تم تحديد الموقع: " : "Location set: " }}' + parsed.lat.toFixed(5) + ', ' + parsed.lng.toFixed(5));
            } else if (val && isShortMapsLink(val)) {
                tryResolveShortLink(val, function(finalUrl) {
                    if (finalUrl) {
                        var coords = parseGoogleMapsUrl(finalUrl);
                        if (coords) {
                            latInput.value = coords.lat;
                            lngInput.value = coords.lng;
                            showFeedback(true, '{{ app()->getLocale() === "ar" ? "تم تحديد الموقع من الرابط القصير: " : "Location from short link: " }}' + coords.lat.toFixed(5) + ', ' + coords.lng.toFixed(5));
                        } else {
                            latInput.value = '';
                            lngInput.value = '';
                            showFeedback(false, '{{ app()->getLocale() === "ar" ? "لم نجد إحداثيات في الرابط بعد الفتح. استخدم رابطاً كاملاً: https://www.google.com/maps?q=خط_العرض,خط_الطول" : "No coordinates in resolved link. Use full URL: https://www.google.com/maps?q=lat,lng" }}');
                        }
                    } else {
                        latInput.value = '';
                        lngInput.value = '';
                        showFeedback(false, '{{ app()->getLocale() === "ar" ? "تعذر فتح الرابط من المتصفح. استخدم رابطاً كاملاً من Google Maps بصيغة: https://www.google.com/maps?q=خط_العرض,خط_الطول" : "Could not resolve link. Use full URL: https://www.google.com/maps?q=lat,lng" }}');
                    }
                });
            } else {
                latInput.value = '';
                lngInput.value = '';
                if (val) showFeedback(false, '{{ app()->getLocale() === "ar" ? "لم يتم التعرف على الإحداثيات. الصق رابط Google Maps (طويل أو قصير)." : "Coordinates not found. Paste a Google Maps link (full or short)." }}');
                else feedback.style.display = 'none';
            }
        });
        urlInput.addEventListener('paste', function() { setTimeout(function() { urlInput.dispatchEvent(new Event('input')); }, 10); });
    }

    if (siteForm) {
        siteForm.addEventListener('submit', function(e) {
            var hasCoords = latInput.value && lngInput.value;
            var urlVal = (urlInput && urlInput.value) ? urlInput.value.trim() : '';
            var isShort = isShortMapsLink(urlVal);
            if (!hasCoords && !(urlVal && isShort)) {
                e.preventDefault();
                showFeedback(false, '{{ app()->getLocale() === "ar" ? "الصق رابط موقع من Google Maps أولاً (طويل أو قصير مثل maps.app.goo.gl)." : "Paste a Google Maps link first (full or short like maps.app.goo.gl)." }}');
                if (urlInput) urlInput.focus();
                return false;
            }
        });
    }
    // If we have lat/lng (e.g. from old() or edit), show as Google Maps link
    if (latInput && lngInput && latInput.value && lngInput.value && urlInput && !urlInput.value) {
        urlInput.value = 'https://www.google.com/maps?q=' + latInput.value + ',' + lngInput.value;
        showFeedback(true, '{{ app()->getLocale() === "ar" ? "الموقع: " : "Location: " }}' + parseFloat(latInput.value).toFixed(5) + ', ' + parseFloat(lngInput.value).toFixed(5));
    }
})();

function fillSiteForm(id, name, lat, lng, radius, isActive) {
    var sid = document.getElementById('site_id');
    if (sid) sid.value = id;
    document.getElementById('site_name').value = name || '';
    document.getElementById('site_latitude').value = lat || '';
    document.getElementById('site_longitude').value = lng || '';
    document.getElementById('site_radius_meters').value = radius || 150;
    document.getElementById('site_is_active').checked = isActive;
    var urlInput = document.getElementById('site_google_maps_url');
    if (urlInput && lat && lng) urlInput.value = 'https://www.google.com/maps?q=' + lat + ',' + lng;
    var feedback = document.getElementById('site_coords_feedback');
    if (feedback) { feedback.style.display = 'block'; feedback.className = 'mt-2 small text-success'; feedback.textContent = '{{ app()->getLocale() === "ar" ? "الإحداثيات: " : "Coordinates: " }}' + parseFloat(lat).toFixed(5) + ', ' + parseFloat(lng).toFixed(5); }
    var btn = document.querySelector('.card-merp-modern .btn-merp');
    if (btn) btn.scrollIntoView({ behavior: 'smooth' });
}
function clearSiteForm() {
    var sid = document.getElementById('site_id');
    if (sid) sid.value = '';
    document.getElementById('site_name').value = '';
    document.getElementById('site_google_maps_url').value = '';
    document.getElementById('site_latitude').value = '';
    document.getElementById('site_longitude').value = '';
    document.getElementById('site_radius_meters').value = 150;
    document.getElementById('site_is_active').checked = true;
    var feedback = document.getElementById('site_coords_feedback');
    if (feedback) feedback.style.display = 'none';
}
</script>
@endsection


