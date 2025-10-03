<?php declare(strict_types=1);
namespace Enabler\Domain\Workspace\Enum;
use Enabler\Infrastructure\Traits\InteractsWithEnums;

enum WorkspaceStatus :int
{
    use InteractsWithEnums;

   case ACTIVE = 1;
   case PENDING = 2;
   case INACTIVE = 3;
   case VERIFIED = 4;
   case LOCKED = 5;
   case REMOVED = 6;
   case ARCHIVED = 7;
   case ONBOARDED = 8;


   public function isPending(): bool
   {
        return self::PENDING === $this;
   }

   public function isActive(): bool
   {
        return self::ACTIVE === $this;
   }

   public function isOnboared(): bool
   {
        return self::ONBOARDED === $this;
   }

}
