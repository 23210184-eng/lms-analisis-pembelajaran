<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;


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
        Carbon::setLocale(config('app.locale'));

        Blade::directive('score', function (string $expression) {
            return "<?php echo (static function (\$value) { if (\$value === null || \$value === '') { return '-'; } return rtrim(rtrim(number_format((float) \$value, 1, '.', ''), '0'), '.'); })($expression); ?>";
        });
    }
}
