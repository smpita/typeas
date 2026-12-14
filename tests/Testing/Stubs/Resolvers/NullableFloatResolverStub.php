<?php

namespace Smpita\TypeAs\Tests\Testing\Stubs\Resolvers;

use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\TypeAs;

class NullableFloatResolverStub implements FloatResolver
{
    public function resolve(mixed $value, ?float $default = null): ?float
    {
        return TypeAs::float($value) + 1;
    }
}
