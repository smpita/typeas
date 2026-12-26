<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\FloatResolver;

class AsFloat implements FloatResolver
{
    use ResolvesMethods;

    /** @var list<string> */
    protected const OBJECT_METHODS = ['__toFloat', 'toFloat'];

    public function resolve(mixed $value): ?float
    {
        if (\is_float($value)) {
            return $value;
        }

        if (\is_null($value)) {
            return null;
        }

        if (\is_object($value)) {
            if ($value instanceof BackedEnum) {
                return \floatval($value->value);
            }

            $resolved = $this->resolveMethods($value, static::OBJECT_METHODS);

            if (\is_float($resolved)) {
                return $resolved;
            }

            return null;
        }

        if (\is_bool($value)) {
            return \floatval($value);
        }

        if (\is_string($value)) {
            return \floatval($value);
        }

        if (\is_int($value)) {
            return \floatval($value);
        }

        if (\is_resource($value)) {
            return \floatval($value);
        }

        return null;
    }
}
