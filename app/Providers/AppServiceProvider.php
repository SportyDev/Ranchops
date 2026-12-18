<?php
namespace App\Providers;

use Filament\Http\Responses\Auth\Contracts\LogoutResponse; // <- Agregar esta línea
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Reemplazamos la acción de Logout por defecto de Filament
        $this->app->bind(LogoutResponse::class, function () {
            return new class implements LogoutResponse {
                public function toResponse($request)
                {
                    return redirect()->route('login');
                }
            };
        });
    }

    public function boot(): void
    {
        //
    }
}
