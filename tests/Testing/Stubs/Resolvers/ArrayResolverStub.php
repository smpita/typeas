<?php

namespace Smpita\TypeAs\Tests\Testing\Stubs\Resolvers;

use Smpita\TypeAs\Contracts\ArrayResolver;

class ArrayResolverStub implements ArrayResolver
{
    private string $id;

    public function resolve(mixed $value, ?bool $wrap = true): array
    {
        return [$this->id ??= uniqid()];
    }
}
