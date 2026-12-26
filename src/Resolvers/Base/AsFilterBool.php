<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\FilterBoolResolver;

class AsFilterBool implements FilterBoolResolver
{
    use ResolvesMethods;

    /** @var list<string> */
    protected const OBJECT_METHODS = ['__toBool', 'toBool'];

    public function resolve(mixed $value): ?bool
    {
        if (\is_bool($value)) {
            return $value;
        }

        if (\is_null($value)) {
            return null;
        }

        if (\is_object($value)) {
            if ($value instanceof BackedEnum) {
                return \filter_var($value->value, \FILTER_VALIDATE_BOOL, \FILTER_NULL_ON_FAILURE);
            }

            $resolved = $this->resolveMethods($value, static::OBJECT_METHODS);

            if (\is_bool($resolved)) {
                return $resolved;
            }

            return null;
        }

        return \filter_var($value, \FILTER_VALIDATE_BOOL, \FILTER_NULL_ON_FAILURE);
    }
}
