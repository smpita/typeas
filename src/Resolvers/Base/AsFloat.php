<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\FloatResolver;

class AsFloat implements FloatResolver
{
    use ResolvesMethods;

    public function resolve(mixed $value): ?float
    {
        return match (gettype($value)) {
            'double' => $value,
            'object' => $this->fromObject($value),
            'boolean', 'string', 'integer', 'resource' => floatval($value),
            default => null,
        };
    }

    protected function fromObject(object $value): ?float
    {
        if ($value instanceof BackedEnum) {
            return floatval($value->value);
        }

        $resolved = $this->resolveMethods($value, ['__toFloat', 'toFloat']);

        return is_float($resolved)
            ? $resolved
            : null;
    }
}
