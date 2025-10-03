<?php

namespace Enabler\Domain\Address\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

      /**
     * @var string
     */
    protected $connection = 'shared';
}
