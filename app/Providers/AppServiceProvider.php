<?php

namespace App\Providers;

use App\Models\User;
use App\Services\CognitoTokenVerifier;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use UnexpectedValueException;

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
        Auth::viaRequest('cognito', function (Request $request): ?User {
            if (! $token = $request->bearerToken()) {
                return null;
            }

            try {
                $claims = app(CognitoTokenVerifier::class)->verify($token);
            } catch (UnexpectedValueException | DomainException | InvalidArgumentException) {
                return null;
            }

            return User::where('cognito_sub', $claims->sub)->first();
        });
    }
}
