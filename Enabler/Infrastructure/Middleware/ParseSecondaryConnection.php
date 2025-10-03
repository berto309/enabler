<?php

declare(strict_types=1);

namespace App\Http\Middleware;

namespace Enabler\Infrastructure\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Enabler\Domain\Workspace\Models\Workspace;
use Enabler\Infrastructure\Helpers\HostHelper;
use Enabler\Infrastructure\Helpers\DatabaseHelper;
use Enabler\Domain\BannedSubdomain\Exceptions\SubdomainConnectionException;

class ParseSecondaryConnection extends BaseMiddleware
{
    protected array $except = [
        'storage',
        'horizon',
        'register',
        '_debugbar',
        'stripe',
        'search',
    ];

    public function handle(Request $request, Closure $next): mixed
    {
        $host = new HostHelper(
            host: $request->getHost(),
            path: $request->getPathInfo(),
        );

        if ($this->shouldIgnore($request->path()) || $host->isOnOurDomain()) {
            return $next($request);
        }

        try {

            DatabaseHelper::disconnect();

            $workspace = match ($host->getSub()) {
                config('path.subdomains.auth') => $this->connectFromAuthSubdomain($request),
                // config('path.subdomains.admin') => Workspace::byCustomerID($host->getPath()[0])->select(['id','customer_id','sub','domain','status'])->first(),
                default => $this->connectFromWorkspace($host)
            };



            if (is_null($workspace)) {
                throw new SubdomainConnectionException('Unable to find the site you are trying to connect to, please try searching for it instead');
            }


            $request->merge([
                'customer_id' => $workspace->customer_id,
                'workspace_id' => $workspace->id,
                'sub' => $workspace->sub,
                'domain' => $host->getDomain(),
            ]);

            DatabaseHelper::connect($request->workspace_id);
        } catch (SubdomainConnectionException $e) {
            return redirect()->route('search.index')->with('message', $e->getMessage());
        }

        return $next($request);
    }


    private function connectFromWorkspace($host)
    {
        return match ($host->isCustomDomain()) {
            true => Workspace::byDomain(request()->domain)->select(['id','customer_id','sub','domain','status'])->first(),
            false => Workspace::bySub($host->getSub())->select(['id','customer_id','sub','domain','status'])->first()
        };
    }

    private function connectFromAuthSubdomain($request)
    {

        $workspace = null;
        if ($request->query('customer_id') !== 'null' && !is_null($request->query('customer_id'))) {

            $workspace = Workspace::byCustomerID($request->query('customer_id'))
                                                        ->select(['id','customer_id','sub','domain','status'])->first();
        }

        if ( !is_null($request->query('to'))) {
            $workspace = Cache::remember(
                'workspace-sub', 300,
                fn() => Workspace::bySub($request->query('to'))
                                    ->select(['id','customer_id','sub','domain','status'])->first());
        }

        return $workspace;
    }
}
