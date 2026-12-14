<?php

namespace Smpita\TypeAs\Tests\Testing\Stubs\Resolvers;

use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\TypeAs;

class NullableFilterBoolResolverStub implements FilterBoolResolver
{
    public function resolve(mixed $value, ?bool $default = null): ?bool
    {
        return ! TypeAs::nullableFilterBool($value);
    }
}
