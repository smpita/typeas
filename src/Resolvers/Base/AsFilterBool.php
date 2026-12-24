<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\FilterBoolResolver;

class AsFilterBool implements FilterBoolResolver
{
    use ResolvesMethods;

    public function resolve(mixed $value): ?bool
    {
        return match (gettype($value)) {
            'boolean' => $value,
            'NULL' => null,
            'object' => $this->fromObject($value),
            default => $this->filterBool($value),
        };
    }

    protected function fromObject(object $value): ?bool
    {
        if ($value instanceof BackedEnum) {
            return $this->filterBool($value->value);
        }

        $resolved = $this->resolveMethods($value, ['__toBool', 'toBool']);

        return is_bool($resolved)
            ? $resolved
            : null;
    }

    protected function filterBool(mixed $value): ?bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
    }
}
