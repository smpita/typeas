<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers;

use Smpita\TypeAs\Data\ResolverRepository;

trait HandlesResolverRegistration
{
    public ?ResolverRepository $resolvers;

    public function resolvers(): ResolverRepository
    {
        return $this->resolvers ??= new ResolverRepository();
    }
}
