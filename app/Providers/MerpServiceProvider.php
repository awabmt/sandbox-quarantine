<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;

class MerpServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Merge MERP config
        $this->mergeConfigFrom(
            base_path('config/merp.php'), 'merp'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share common data with all views
        View::composer('*', function ($view) {
            $view->with('locale', app()->getLocale());
            $view->with('direction', app()->getLocale() === 'ar' ? 'rtl' : 'ltr');
        });

        // Custom Blade Directives
        
        // @money(100) => ١٠٠٫٠٠ ر.س
        Blade::directive('money', function ($amount) {
            return "<?php echo number_format($amount, 2) . ' ' . config('merp.currency.symbol'); ?>";
        });

        // @subscribed('hr')
        Blade::directive('subscribed', function ($packageCode) {
            return "<?php if(auth()->check() && auth()->user()->tenant && auth()->user()->tenant->isSubscribedTo($packageCode)): ?>";
        });

        Blade::directive('endsubscribed', function () {
            return "<?php endif; ?>";
        });

        // @owner
        Blade::directive('owner', function () {
            return "<?php if(auth()->check() && auth()->user()->isOwner()): ?>";
        });

        Blade::directive('endowner', function () {
            return "<?php endif; ?>";
        });

        // @admin
        Blade::directive('admin', function () {
            return "<?php if(auth()->check() && auth()->user()->isAdmin()): ?>";
        });

        Blade::directive('endadmin', function () {
            return "<?php endif; ?>";
        });
    }
}









