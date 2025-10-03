<?php

namespace Enabler\Domain\BannedSubdomain\Models;

use Enabler\Domain\BannedSubdomain\Factories\BannedSubdomainFactory;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannedSubdomain extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $connection = 'shared';

    public function scopemanager(Builder $builder): BannedSubdomainFactory
    {
        return new BannedSubdomainFactory($builder);
    }

    /**
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
