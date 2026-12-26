<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Resolvers\Base;

use Smpita\TypeAs\Contracts\ClassResolver;

class AsClass implements ClassResolver
{
    /**
     * @template TClass of object
     *
     * @param  class-string<TClass>  $class
     * @return TClass|null
     */
    public function resolve(string $class, mixed $value): ?object
    {
        if ($value instanceof $class) {
            return $value;
        }

        return null;
    }
}
