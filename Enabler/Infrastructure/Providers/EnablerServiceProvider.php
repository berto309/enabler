<?php

namespace Enabler\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Enabler\Infrastructure\Actions\Action;
use Enabler\Infrastructure\Actions\GetWorkspaceName;

class EnablerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {

        $this->loadViewsFrom(base_path('Enabler/Domain/Auth/EnablerSSO/views') ,'enabler-sso');

        Action::init([
            'getWorkspaceName' => GetWorkspaceName::class,
        ]);

    }
}
