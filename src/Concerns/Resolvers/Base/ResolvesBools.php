<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Config\Resolvers;

trait ResolvesBools
{
    use ThrowsTypeAsResolutionExceptions;

    private BoolResolver $boolResolver;

    /**
     * @throws TypeAsResolutionException
     */
    public function bool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): bool
    {
        $resolver ??= $this->boolResolver ??= Resolvers::boolResolver();

        return $resolver->resolve(value: $value)
            ?? $default
            ?? static::throwResolutionException($value, $resolver);
    }

    public function nullableBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): ?bool
    {
        $resolver ??= $this->boolResolver ??= Resolvers::boolResolver();

        return $resolver->resolve(value: $value)
            ?? $default;
    }
}
