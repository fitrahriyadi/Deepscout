<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Tambah ini

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Tambahkan kode ini:
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
