<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Contracts;

interface ClassResolver extends TypeAsResolver
{
    /**
     * @template TClass of object
     *
     * @param  class-string<TClass>  $class
     * @return TClass|null
     */
    public function resolve(string $class, mixed $value): ?object;
}
