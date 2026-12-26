<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Config\Resolvers;

trait ResolvesFilterBools
{
    use ThrowsTypeAsResolutionExceptions;

    private FilterBoolResolver $filterBoolResolver;

    /**
     * @throws TypeAsResolutionException
     */
    public function filterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): bool
    {
        $resolver ??= $this->filterBoolResolver ??= Resolvers::filterBoolResolver();

        return $resolver->resolve(value: $value)
            ?? $default
            ?? static::throwResolutionException($value, $resolver);
    }

    public function nullableFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): ?bool
    {
        $resolver ??= $this->filterBoolResolver ??= Resolvers::filterBoolResolver();

        return $resolver->resolve(value: $value)
            ?? $default;
    }
}
