<?php

namespace Enabler\Domain\Customer\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Enabler\Domain\Workspace\Models\Workspace;
use Enabler\Domain\Customer\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Enabler\Domain\Customer\Builders\CustomerBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Enabler\Domain\Customer\Factories\CustomerModelFactory;
use Enabler\Domain\Member\Models\Member;

class Customer extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $connection = 'shared';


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

    public function newEloquentBuilder($query): CustomerBuilder
    {
        return new CustomerBuilder($query);
    }

    public function workspaces(): HasMany
    {
        return $this->hasMany(Workspace::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
