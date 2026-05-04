<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Custom Blade directives
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo \App\Helpers\NumberHelper::rupiah($expression); ?>";
        });

        Blade::directive('role', function ($expression) {
            return "<?php if (auth()->user()->role->name === $expression): ?>";
        });

        Blade::directive('endrole', function () {
            return "<?php endif; ?>";
        });

        Blade::directive('roles', function ($expression) {
            return "<?php if (in_array(auth()->user()->role->name, $expression)): ?>";
        });

        Blade::directive('endroles', function () {
            return "<?php endif; ?>";
        });
    }
}
