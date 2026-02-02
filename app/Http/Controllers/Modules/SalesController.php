<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function __construct()
    {
        // حسب المواصفات MERP.1.2026.md: TenantContext → Auth → TenantMiddleware → CheckModuleEnabled → RBAC
        $this->middleware(['tenant.context', 'auth', 'tenant']);
        $this->middleware('module.enabled:sales');
    }

    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        return view('modules.sales.index', compact('tenant', 'user'));
    }
}







