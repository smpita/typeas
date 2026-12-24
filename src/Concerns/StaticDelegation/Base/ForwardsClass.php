<?php

namespace Smpita\TypeAs\Concerns\StaticDelegation\Base;

use Smpita\TypeAs\Concerns\Instance\HandlesTypeFactory;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

trait ForwardsClass
{
    use HandlesTypeFactory;

    /**
     * @template TClass of object
     * @template TDefault of TClass|null = null
     *
     * @param  class-string<TClass>  $class
     * @param  TDefault  $default
     * @return (TDefault is null
     *     ? TClass
     *     : TClass|TDefault
     * )
     *
     * @throws TypeAsResolutionException
     */
    public static function class(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): object
    {
        return static::instance()->class(class: $class, value: $value, default: $default, resolver: $resolver);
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
    public static function nullableClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): ?object
    {
        return static::instance()->nullableClass(class: $class, value: $value, default: $default, resolver: $resolver);
    }
}
