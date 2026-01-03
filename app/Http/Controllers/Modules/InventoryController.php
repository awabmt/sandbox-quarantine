<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'App\Http\Middleware\TenantMiddleware']);
        $this->middleware('App\Http\Middleware\CheckSubscription:inventory');
    }

    public function index()
    {
        $tenant = app('tenant');
        $user = auth()->user();
        
        return view('modules.inventory.index', compact('tenant', 'user'));
    }
}







