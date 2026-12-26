<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\StringResolver;

class AsString implements StringResolver
{
    use ResolvesMethods;

    /** @var list<string> */
    protected const OBJECT_METHODS = ['__toString', 'toString'];

    public function resolve(mixed $value): ?string
    {
        if (\is_string($value)) {
            return $value;
        }

        if (\is_null($value)) {
            return null;
        }

        if (\is_object($value)) {
            if ($value instanceof BackedEnum) {
                return \strval($value->value);
            }

            $resolved = $this->resolveMethods($value, static::OBJECT_METHODS);

            if (\is_string($resolved)) {
                return $resolved;
            }

            return null;
        }

        if (\is_bool($value)) {
            return \strval($value);
        }

        if (\is_int($value)) {
            return \strval($value);
        }

        if (\is_float($value)) {
            return \strval($value);
        }

        if (\is_resource($value)) {
            return \strval($value);
        }

        return null;
    }
}
