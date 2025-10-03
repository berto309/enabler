<?php

declare(strict_types=1);

namespace Enabler\Domain\Workspace\Builders;

use Enabler\Infrastructure\Builder\ModelBuilder;

class WorkspaceBuilder extends ModelBuilder
{


    public function byCustomerID(string|int $id)
    {
       return  $this->where('customer_id', $id);

    }

    public function bySub(string $sub): self
    {
      return  $this->where('sub', $sub);
    }

    public function byDomain(?string $domain): self
    {
        return $this->where('domain', $domain);
    }
}
