<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Enabler\Domain\Auth\Fortify\CreateNewUser;
use Enabler\Domain\Auth\Fortify\ResetUserPassword;
use Enabler\Domain\Auth\Fortify\UpdateUserPassword;
use Enabler\Domain\Auth\Fortify\UpdateUserProfileInformation;
use Enabler\Infrastructure\Helpers\HostHelper;

class FortifyServiceProvider extends ServiceProvider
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
        $this->handleFortifyConfiguration();

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }

    private function handleFortifyConfiguration(): void
    {
        $hostHelper = new HostHelper(request()->getHost(), request()->getPathInfo());

        // any other domain other than config('app.domain')
        if (!$hostHelper->isOnOurDomain()) {
            config([
                'fortify.guard' => 'member',
                'fortify.domain' => 'auth.' . config('app.domain')
            ]);
        }
    }
}
