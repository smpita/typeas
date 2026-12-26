<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Config\Resolvers;

trait ResolvesStrings
{
    use ThrowsTypeAsResolutionExceptions;

    private StringResolver $stringResolver;

    /**
     * @throws TypeAsResolutionException
     */
    public function string(mixed $value, ?string $default = null, ?StringResolver $resolver = null): string
    {
        $resolver ??= $this->stringResolver ??= Resolvers::stringResolver();

        return $resolver->resolve(value: $value)
            ?? $default
            ?? static::throwResolutionException($value, $resolver);
    }

    public function nullableString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): ?string
    {
        $resolver ??= $this->stringResolver ??= Resolvers::stringResolver();

        return $resolver->resolve(value: $value)
            ?? $default;
    }
}
