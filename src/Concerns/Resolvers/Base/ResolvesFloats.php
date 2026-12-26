<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Config\Resolvers;

trait ResolvesFloats
{
    use ThrowsTypeAsResolutionExceptions;

    private FloatResolver $floatResolver;

    /**
     * @throws TypeAsResolutionException
     */
    public function float(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): float
    {
        $resolver ??= $this->floatResolver ??= Resolvers::floatResolver();

        return $resolver->resolve(value: $value)
            ?? $default
            ?? static::throwResolutionException($value, $resolver);
    }

    public function nullableFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): ?float
    {
        $resolver ??= $this->floatResolver ??= Resolvers::floatResolver();

        return $resolver->resolve(value: $value)
            ?? $default;
    }
}
