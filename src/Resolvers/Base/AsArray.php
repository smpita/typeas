<?php

namespace Smpita\TypeAs\Resolvers\Base;

use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\ArrayResolver;

class AsArray implements ArrayResolver
{
    use ResolvesMethods;

    public function resolve(mixed $value): ?array
    {
        return match (gettype($value)) {
            'array' => $value,
            'object' => $this->fromObject($value),
            default => null,
        };
    }

    protected function fromObject(object $value): ?array
    {
        $resolved = $this->resolveMethods($value, ['__toArray', 'toArray']);

        return is_array($resolved)
            ? $resolved
            : null;
    }
}
