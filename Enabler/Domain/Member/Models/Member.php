<?php

namespace Enabler\Domain\Member\Models;

use Enabler\Domain\Auth\EnablerSSO\Mail\PasswordReset;
use Enabler\Domain\Customer\Models\Customer;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Enabler\Domain\Workspace\Models\Workspace;
use Enabler\Domain\Member\Builders\MemberBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Enabler\Domain\Member\Factories\MemberModelFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Mail;

class Member extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * @var string
     */
    protected $connection = 'shared';

    public function scopeManager(Builder $builder): MemberModelFactory
    {
        return new MemberModelFactory($builder);
    }

    public function newEloquentBuilder($query): MemberBuilder
    {
        return new MemberBuilder($query);
    }

    public function sendPasswordResetNotification($token)
    {
        Mail::to($this->email)->send(
            mailable: new PasswordReset(
                email: request('email'),
                token: $token,
                customerID: request('customer_id')
            ));
    }

    public function workspaces(): BelongsToMany
    {
        return $this->belongsToMany(Workspace::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

}
