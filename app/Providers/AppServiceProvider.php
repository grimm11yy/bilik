<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai tampilan Bootstrap 5
        Paginator::useBootstrapFive();

        // Nama hari/bulan dalam bahasa Indonesia
        Carbon::setLocale('id');

        // @rupiah($angka) -> Rp 1.500.000
        Blade::directive('rupiah', function ($angka) {
            return "<?php echo 'Rp ' . number_format((float) ($angka), 0, ',', '.'); ?>";
        });
    }
}
