<?php

namespace App\Providers;

use App\Models\StoreSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bagikan pengaturan toko (alamat, jam operasional, WA, Google Maps) ke seluruh view
        View::composer('*', function ($view) {
            static $setting = null;
            if ($setting === null) {
                $setting = StoreSetting::current();
            }
            $view->with('storeSetting', $setting);
        });
    }
}
