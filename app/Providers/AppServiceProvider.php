<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // <--- Import Gate (Gerbang Keamanan)
use Illuminate\Support\Facades\URL;

// Import Model
use App\Models\User;
use App\Models\Canteen;
use App\Models\Menu;
use App\Models\Order;

// Import Policy
use App\Policies\UserPolicy;
use App\Policies\CanteenPolicy;
use App\Policies\MenuPolicy;
use App\Policies\OrderPolicy;

// Import Logout Response (Fitur sebelumnya)
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;
use App\Http\Responses\LogoutResponse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Registrasi Logout Response Custom (agar kembali ke Home setelah logout)
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS URLs when using ngrok or reverse proxy
        if (config('app.env') === 'production' && request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        // --- PENDAFTARAN MANUAL POLICY (WAJIB DI LARAVEL 11) ---

        // 1. Aturan untuk User (Siapa yang boleh edit user?)
        Gate::policy(User::class, UserPolicy::class);

        // 2. Aturan untuk Kantin (Siapa yang boleh edit toko?)
        Gate::policy(Canteen::class, CanteenPolicy::class);

        // 3. Aturan untuk Menu (Siapa yang boleh masak/edit menu?)
        Gate::policy(Menu::class, MenuPolicy::class);

        // 4. Aturan untuk Order (Siapa yang boleh proses pesanan?)
        Gate::policy(Order::class, OrderPolicy::class);
    }
}