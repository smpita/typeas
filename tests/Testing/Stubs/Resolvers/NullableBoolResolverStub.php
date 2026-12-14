<?php

namespace Smpita\TypeAs\Tests\Testing\Stubs\Resolvers;

use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\TypeAs;

class NullableBoolResolverStub implements BoolResolver
{
    public function resolve(mixed $value, ?bool $default = null): ?bool
    {
        return ! TypeAs::bool($value);
    }
}
