<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Config\Resolvers;

trait ResolvesInts
{
    use ThrowsTypeAsResolutionExceptions;

    private IntResolver $intResolver;

    /**
     * @throws TypeAsResolutionException
     */
    public function int(mixed $value, ?int $default = null, ?IntResolver $resolver = null): int
    {
        $resolver ??= $this->intResolver ??= Resolvers::intResolver();

        return $resolver->resolve(value: $value)
            ?? $default
            ?? static::throwResolutionException($value, $resolver);
    }

    public function nullableInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): ?int
    {
        $resolver ??= $this->intResolver ??= Resolvers::intResolver();

        return $resolver->resolve(value: $value)
            ?? $default;
    }
}
