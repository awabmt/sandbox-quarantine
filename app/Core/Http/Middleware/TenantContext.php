<?php

namespace App\Core\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TenantContext
{
    /**
     * تحديد tenant_id من subdomain ويضبطه في الـ session
     * 
     * حسب المواصفات في MERP.1.2026.md:
     * - TenantContext يحدد tenant_id من subdomain
     * - يضبطه في session
     * - يجب أن يكون قبل Auth middleware
     */
    public function handle(Request $request, Closure $next): Response
    {
        // محاولة استخراج subdomain من الطلب
        $subdomain = $this->extractSubdomain($request);
        
        // إذا لم يكن هناك subdomain، حاول الحصول من session (إذا كان موجوداً)
        if (!$subdomain && session()->has('tenant_subdomain')) {
            $subdomain = session('tenant_subdomain');
        }
        
        // إذا كان هناك subdomain، احصل على Tenant وضبطه في session
        if ($subdomain) {
            $tenant = Tenant::where('subdomain', $subdomain)
                ->where('status', 'active')
                ->first();
            
            if ($tenant) {
                // ضبط tenant_id في session
                session([
                    'tenant_id' => $tenant->id,
                    'tenant_subdomain' => $tenant->subdomain,
                ]);
                
                // ربط tenant في container (للاستخدام في TenantMiddleware لاحقاً)
                app()->instance('tenant', $tenant);
                
                Log::debug('[CorePlatform][TenantContext] Tenant context set from subdomain', [
                    'subdomain' => $subdomain,
                    'tenant_id' => $tenant->id,
                ]);
            } else {
                Log::warning('[CorePlatform][TenantContext] Tenant not found for subdomain', [
                    'subdomain' => $subdomain,
                ]);
            }
        }
        
        return $next($request);
    }
    
    /**
     * استخراج subdomain من الطلب
     */
    private function extractSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        
        // إذا كان localhost أو IP، لا يوجد subdomain
        if (in_array($host, ['localhost', '127.0.0.1']) || filter_var($host, FILTER_VALIDATE_IP)) {
            return null;
        }
        
        // استخراج subdomain من host
        $parts = explode('.', $host);
        
        // إذا كان هناك أكثر من جزئين (مثل: subdomain.example.com)
        if (count($parts) >= 3) {
            return $parts[0];
        }
        
        return null;
    }
}
