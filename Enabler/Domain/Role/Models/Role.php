<?php

namespace Enabler\Domain\Role\Models;

use Enabler\Domain\Customer\Enums\CustomerStatus;
use Enabler\Domain\Customer\Factories\CustomerModelFactory;
use Enabler\Domain\Lookup\Model\Lookup;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    /**
     * @var array
     */
    protected $casts = [
        'status' => CustomerStatus::class,
        'agreed_to_terms' => 'boolean',
        'agreed_to_privacy' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeManager(Builder $builder): CustomerModelFactory
    {
        return new CustomerModelFactory($builder);
    }

}
