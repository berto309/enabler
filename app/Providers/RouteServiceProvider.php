<?php
namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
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
    protected $namespace = 'App\Http\Controllers';


    public function boot()
    {

        parent::boot();

        $this->configureRateLimiting();

        // $this->mapRoutes('web');

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

        $this->mapWebRoutes();
        });
    }

    /**
     * @param  null|string  ...$middleware
     */
    private function mapWebRoutes(): void
    {
        foreach (glob(base_path('routes/web/*.php')) as $file) {
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group($file);
        }


    }
    /**
     * @param  null|string  ...$middleware
     */
    private function mapApiRoutes(): void
    {
        foreach (glob(base_path('routes/api/*.php')) as $file) {
            Route::middleware('api')
                ->namespace($this->namespace)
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
