<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Midtrans\Config;

class MidtransServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Config::$serverKey = config('midtrans_config.server_key');
        Config::$clientKey = config('midtrans_config.client_key');
        Config::$isProduction = config('midtrans_config.is_production');
        Config::$is3ds = config('midtrans_config.is_3ds');
        Config::$isSanitized = config('midtrans_config.is_sanitized');
    }

    public function register()
    {
        //
    }
}
