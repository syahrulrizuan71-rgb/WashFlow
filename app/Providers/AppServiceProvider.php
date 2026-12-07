<?php

namespace App\Providers;

use App\Models\Booking;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if (
            request()->header('x-forwarded-proto') === 'https'
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || str_contains((string) request()->getHost(), 'trycloudflare.com')
            || str_contains((string) request()->getHost(), 'ngrok')
        ) {
            URL::forceScheme('https');
        }

        View::composer('layouts.admin', function ($view) {
            try {
                $pendingBookingsCount = Booking::where('status', 'BOOKED')->count();
                $recentPendingBookings = Booking::with(['customer:id,name', 'vehicle:id,plate_number'])
                    ->where('status', 'BOOKED')
                    ->latest('id')
                    ->take(3)
                    ->get();
            } catch (\Throwable $e) {
                $pendingBookingsCount = 0;
                $recentPendingBookings = collect();
            }

            $view->with(compact('pendingBookingsCount', 'recentPendingBookings'));
        });
    }
}
