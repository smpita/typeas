<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use BackedEnum;
use Smpita\TypeAs\Concerns\Resolvers\Object\ResolvesMethods;
use Smpita\TypeAs\Contracts\StringResolver;

class AsString implements StringResolver
{
    use ResolvesMethods;

    public function resolve(mixed $value): ?string
    {
        return match (gettype($value)) {
            'string' => $value,
            'object' => $this->fromObject($value),
            'boolean', 'integer', 'double', 'resource' => strval($value),
            default => null,
        };
    }

    protected function fromObject(object $value): ?string
    {
        if ($value instanceof BackedEnum) {
            return strval($value->value);
        }

        $resolved = $this->resolveMethods($value, ['__toString', 'toString']);

        return is_string($resolved)
            ? $resolved
            : null;
    }
}
