<?php

namespace Enabler\Domain\Workspace\Models;

use Illuminate\Database\Eloquent\Model;
use Enabler\Domain\Member\Models\Member;
use Enabler\Domain\Workspace\Enum\WorkspaceStatus;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Enabler\Domain\Workspace\Builders\WorkspaceBuilder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Enabler\Domain\Workspace\Factories\WorkspaceModelFactory;

class Workspace extends Model
{
    use HasFactory;

    protected $connection = 'shared';

    /**
     * @var array
     */
    protected $casts = [
        'status' => WorkspaceStatus::class,
        'created_at' => 'datetime',
        'activation_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function scopeManager(Builder $builder): WorkspaceModelFactory
    {
        return new WorkspaceModelFactory($builder);
    }

    public function newEloquentBuilder($query): WorkspaceBuilder
    {
        return new WorkspaceBuilder($query);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class);
    }

    
}
