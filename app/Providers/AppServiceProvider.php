<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Config;
use App\Models\Address;
use Illuminate\Support\Facades\URL;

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
        if (app()->environment('production')) {
        URL::forceScheme('https');
    }
        //
        $config_data = Config::first();
        // If there's a default address in addresses table, prefer that for display
        try {
            $defaultAddress = Address::where('is_default', true)->first();
            if ($defaultAddress && isset($config_data->address)) {
                $config_data->address = $defaultAddress->address;
                if ($defaultAddress->phone) {
                    $config_data->phone_no = $defaultAddress->phone;
                }
                if ($defaultAddress->email) {
                    $config_data->email = $defaultAddress->email;
                }
            }

            // share active addresses list for front-end use
            $addresses = Address::where('status', true)->orderByDesc('is_default')->get();
            view()->share('addresses', $addresses);

            // share all currently active announcements (by flag and date range)
            $now = now();
            $announcements = \App\Models\Announcement::where('is_active', true)
                ->where(function($q) use ($now){
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function($q) use ($now){
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                })
                ->orderByDesc('created_at')
                ->get();
            view()->share('announcements', $announcements);
        } catch (\Exception $e) {
            // ignore if tables not migrated yet
        }
        view()->share('config_data', $config_data);
         Schema::defaultStringLength(191);
    }
}
