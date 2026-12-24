<?php

namespace Smpita\TypeAs\Tests\Testing\Stubs\Resolvers;

use Smpita\TypeAs\Contracts\StringResolver;

class NullableStringResolverStub implements StringResolver
{
    private string $id;

    public function resolve(mixed $value): ?string
    {
        return $this->id ??= uniqid();
    }
}
