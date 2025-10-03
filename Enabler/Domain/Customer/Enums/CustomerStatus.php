<?php declare(strict_types=1);
namespace Enabler\Domain\Customer\Enums;

use Enabler\Infrastructure\Traits\InteractsWithEnums;

enum CustomerStatus :int
{
    use InteractsWithEnums;

   case ACTIVE = 1;
   case INACTIVE = 2;
   case LOCKED = 3;
   case CLOSED = 4;
   case PENDING = 5;
   case REVIEW_REQUIRED = 6;
   case BANNED = 7;

}
