<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Carbon\Carbon;

class FixSubscriptions extends Command
{
    protected $signature = 'subscriptions:fix {--tenant= : Tenant ID to fix}';
    protected $description = 'Fix subscriptions with missing or invalid end_date';

    public function handle()
    {
        $tenantId = $this->option('tenant');
        
        $query = Subscription::where('status', 'active')
            ->where(function($q) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '<=', now());
            })
            ->with(['tenant', 'package']);

        if ($tenantId) {
            $query->where('tenant_id', $tenantId);
        }

        $subscriptions = $query->get();

        if ($subscriptions->isEmpty()) {
            $this->info('No subscriptions need fixing.');
            return 0;
        }

        $this->info("Found {$subscriptions->count()} subscription(s) that need fixing.");

        $fixed = 0;
        foreach ($subscriptions as $subscription) {
            $endDate = $subscription->billing_cycle === 'yearly' 
                ? now()->addYear() 
                : now()->addMonth();

            $subscription->update([
                'end_date' => $endDate,
                'start_date' => $subscription->start_date ?? now(),
            ]);

            $this->line("Fixed subscription #{$subscription->id} for tenant {$subscription->tenant->name} (Package: {$subscription->package->code})");
            $this->line("  - End date set to: {$endDate->format('Y-m-d H:i:s')}");
            $fixed++;
        }

        $this->info("Fixed {$fixed} subscription(s).");
        return 0;
    }
}
