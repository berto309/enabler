<?php

declare(strict_types=1);

namespace Enabler\Infrastructure\Helpers;

use Illuminate\Support\Str;

class HostHelper
{
    private string $host;

    private array $hostParts;

    private string $path;

    private ?string $to;


    public function __construct(string $host, string $path, string $to = null)
    {
        $this->host = $host;
        $this->hostParts = explode('.', $host);
        $this->path = ltrim($path, '/');
        $this->to = $to;
    }

    public function isOnOurDomain(): bool
    {   
        return $this->isCustomDomain() && Str::endsWith($this->host, config('app.domain'));
    }

    public function isCustomDomain(): bool
    {
        return count($this->hostParts) <= 2 || Str::startsWith('www', $this->host);
    }

    public function getURL(): string
    {
        return  match ($this->isCustomDomain()) {
            true => app()->isProduction() ? 'https://'.$this->getDomain() : 'http://'.$this->getDomain(),
            false => app()->isProduction() ? 'https://'.$this->getSub().'.'.config('app.domain') : 'http://'.$this->getSub().'.'.config('app.domain')
        };

    }

    public function getSub(): string | null
    {
        if ($this->isOnOurDomain()) {
            return null;
        }

        return $this->hostParts[0];
    }

    public function getPath(): array
    {
        return explode('/', $this->path);
    }

    public function getDomain(): string
    {
        if (count($this->hostParts) <= 2) {
            return $this->host;
        }

        // shift off www if they have it because we don't need it
        $hostArr = $this->hostParts;
        if ('www' === Str::lower($this->hostParts[0])) {
            array_shift($hostArr);
        }

        return implode('.', $hostArr);
    }
}
