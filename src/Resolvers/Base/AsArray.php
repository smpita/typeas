<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\ArrayResolver;

class AsArray implements ArrayResolver
{
    use ResolvesMethods;

    /** @var list<string> */
    protected const OBJECT_METHODS = ['__toArray', 'toArray'];

    /**
     * @template TValue
     *
     * @param  TValue  $value
     * @return (TValue is array
     *     ? TValue
     *     : array<array-key, mixed>|null
     * )
     */
    public function resolve(mixed $value): ?array
    {
        if (\is_array($value)) {
            return $value;
        }

        if (\is_object($value)) {
            $resolved = $this->resolveMethods($value, static::OBJECT_METHODS);

            if (\is_array($resolved)) {
                return $resolved;
            }

            return null;
        }

        return null;
    }
}
