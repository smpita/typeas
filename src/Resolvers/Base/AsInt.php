<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\IntResolver;

class AsInt implements IntResolver
{
    use ResolvesMethods;

    /** @var list<string> */
    protected const OBJECT_METHODS = ['__toInteger', '__toInt', 'toInteger', 'toInt'];

    public function resolve(mixed $value): ?int
    {
        if (\is_int($value)) {
            return $value;
        }

        if (\is_null($value)) {
            return null;
        }

        if (\is_object($value)) {
            if ($value instanceof BackedEnum) {
                return \intval($value->value);
            }

            $resolved = $this->resolveMethods($value, static::OBJECT_METHODS);

            if (\is_int($resolved)) {
                return $resolved;
            }

            return null;
        }

        if (\is_bool($value)) {
            return \intval($value);
        }

        if (\is_string($value)) {
            return \intval($value);
        }

        if (\is_float($value)) {
            return \intval($value);
        }

        if (\is_resource($value)) {
            return \intval($value);
        }

        return null;
    }
}
