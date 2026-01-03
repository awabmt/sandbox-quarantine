<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'App\Http\Middleware\TenantMiddleware']);
        $this->middleware('App\Http\Middleware\CheckSubscription:maintenance');
    }

    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        return view('modules.maintenance.index', compact('tenant', 'user'));
    }
}







