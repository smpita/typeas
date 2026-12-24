<?php

namespace Smpita\TypeAs\Tests\Testing\Stubs\Resolvers;

use Smpita\TypeAs\Contracts\ClassResolver;

class ClassResolverStub implements ClassResolver
{
    /**
     * @template TClass of object
     *
     * @param  class-string<TClass>  $class
     * @return TClass
     *
     * @throws \Smpita\TypeAs\Exceptions\TypeAsResolutionException
     */
    public function resolve(string $class, mixed $value): object
    {
        return $this;
    }
}
