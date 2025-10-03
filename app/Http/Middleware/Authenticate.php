<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Enabler\Infrastructure\Helpers\HostHelper;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {

            $host =  $host = new HostHelper(
                host: $request->getHost(),
                path: $request->getPathInfo(),
            );

           return match($host->isOnOurDomain()) {
                true => route('login'),
                false =>route('enabler-sso.signin', ['customer_id' => $request->get('customer_id')]),
            };
        }

        return null;
    }
}
