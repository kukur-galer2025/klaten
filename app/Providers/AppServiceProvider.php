<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        Paginator::defaultView('pagination.shelter');
        Paginator::defaultSimpleView('pagination.shelter');

        Blade::directive('rupiah', fn (string $expression): string => "<?php echo ((float) ({$expression}) < 0 ? '−' : '').'Rp'.number_format(abs((float) ({$expression})), 0, ',', '.'); ?>");
    }
}
