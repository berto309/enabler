<?php
namespace Enabler\Domain\Auth\EnablerSSO\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class EnablerSSORouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

        /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'Enabler\Domain\Auth\EnablerSSO\Controllers';


    public function boot()
    {
        Route::pattern('domain', '[a-z0-9.\-]+');
        parent::boot();

        $this->configureRateLimiting();


        $this->routes(function () {
        $this->mapDomainWebRoutes();
        $this->mapEnablerSSOWebRoutes();
        });
    }


    private function mapEnablerSSOWebRoutes(): void
    {

            foreach (glob(base_path('Enabler\Domain\Auth\EnablerSSO\routes\web\*.php')) as $file) {
                Route::middleware('web')
                    ->namespace($this->namespace)
                    ->group($file);
            }

    }

    private function mapApiRoutes(): void
    {
        foreach (glob(base_path('Enabler\Domain\Auth\EnablerSSO\routes\api\*.php')) as $file) {
            Route::middleware('api')
                ->namespace($this->namespace)
                ->group($file);
        }
    }
    private function mapDomainWebRoutes(): void
    {
        $domainControllers = glob(base_path('Enabler\Domain\*\Controllers'));


        foreach (glob(base_path('Enabler\Domain\Marketing\routes\web\*.php')) as $index => $file) {
            Route::middleware('web')
                ->namespace($domainControllers[$index])
                ->group($file);
        }
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
