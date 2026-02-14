<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Services\Zatca\ZatcaApiService;
use App\Services\Zatca\ZatcaCsrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ZatcaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('rbac:owner,admin,accountant');
    }

    /**
     * معالج إعداد ZATCA (Onboarding Wizard).
     */
    public function index()
    {
        $tenant = app('tenant');

        if (!Schema::hasTable('zatca_devices')) {
            return view('settings.zatca.migration-required', [
                'tenant' => $tenant,
                'sandbox' => config('zatca.sandbox', true),
            ]);
        }

        $devices = $tenant->zatcaDevices()->orderBy('created_at', 'desc')->get();
        $defaultDevice = $devices->firstWhere('status', config('zatca.sandbox') ? 'compliance_issued' : 'production_issued')
            ?? $devices->first();

        return view('settings.zatca.index', [
            'tenant' => $tenant,
            'devices' => $devices,
            'defaultDevice' => $defaultDevice,
            'sandbox' => config('zatca.sandbox', true),
        ]);
    }

    /**
     * توليد CSR + Private Key وحفظ الملفات.
     */
    public function generateCsr(Request $request, ZatcaCsrService $csrService)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'vat_number' => 'required|string|size:15|regex:/^3\d{13}3$/',
            'legal_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'invoice_type' => 'required|string|size:4|regex:/^\d{4}$/',
            'portal_device_uuid' => 'nullable|uuid',
        ], [
            'vat_number.regex' => __('VAT number must be 15 digits and start and end with 3'),
        ]);

        $result = $csrService->generateAndStore($tenant, $validated);

        if (!$result['success']) {
            return redirect()
                ->route('settings.zatca')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('settings.zatca')
            ->with('success', __('CSR and private key generated successfully. Proceed to Step 3: enter OTP from ZATCA portal.'));
    }

    /**
     * إرسال OTP وطلب شهادة الامتثال (Compliance CSID).
     */
    public function submitOtp(Request $request, ZatcaApiService $apiService)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'otp' => 'required|string|max:20',
            'device_id' => 'required|uuid|exists:zatca_devices,id',
        ]);

        $device = $tenant->zatcaDevices()->findOrFail($validated['device_id']);

        $result = $apiService->submitComplianceAndSave($device, $validated['otp']);

        if (!$result['success']) {
            return redirect()
                ->route('settings.zatca')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('settings.zatca')
            ->with('success', $result['message']);
    }

    /**
     * طلب شهادة الإنتاج (Production CSID).
     */
    public function requestProduction(Request $request, ZatcaApiService $apiService)
    {
        $tenant = app('tenant');

        $validated = $request->validate([
            'device_id' => 'required|uuid|exists:zatca_devices,id',
        ]);

        $device = $tenant->zatcaDevices()->findOrFail($validated['device_id']);

        $result = $apiService->submitProductionAndSave($device);

        if (!$result['success']) {
            return redirect()
                ->route('settings.zatca')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('settings.zatca')
            ->with('success', $result['message']);
    }
}
