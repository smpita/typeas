<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Config\Resolvers;

trait ResolvesClasses
{
    use ThrowsTypeAsResolutionExceptions;

    private ClassResolver $classResolver;

    /**
     * @template TClass of object
     *
     * @param  class-string<TClass>  $class
     * @param  TClass|null  $default
     * @return TClass
     *
     * @throws TypeAsResolutionException
     */
    public function class(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): object
    {
        $resolver ??= $this->classResolver ??= Resolvers::classResolver();

        return $resolver->resolve(class: $class, value: $value)
            ?? $default
            ?? static::throwResolutionException($value, $resolver);
    }

    /**
     * @template TClass of object
     * @template TDefault of TClass|null = null
     *
     * @param  class-string<TClass>  $class
     * @param  TDefault  $default
     * @return (TDefault is null
     *     ? TClass|null
     *     : TClass|TDefault
     * )
     */
    public function nullableClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): ?object
    {
        $resolver ??= $this->classResolver ??= Resolvers::classResolver();

        return $resolver->resolve(class: $class, value: $value)
            ?? $default;
    }
}
