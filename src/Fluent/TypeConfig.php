<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Fluent;

use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

final class TypeConfig
{
    public ?ArrayResolver $arrayResolver = null;

    public ?BoolResolver $boolResolver = null;

    public ?ClassResolver $classResolver = null;

    public ?FilterBoolResolver $filterBoolResolver = null;

    public ?FloatResolver $floatResolver = null;

    public ?IntResolver $intResolver = null;

    public ?StringResolver $stringResolver = null;

    /**
     * @param class-string<TypeAsResolutionException>|null $throwException
     */
    public function __construct(
        public mixed $fromValue = null,
        public mixed $defaultTo = null,
        public ?bool $arrayWrap = true,
        public ?string $throwException = null,
        public ?string $throwMessage = null,
    ) {
    }

    public function setResolver(
        ArrayResolver
        |BoolResolver
        |ClassResolver
        |FilterBoolResolver
        |FloatResolver
        |IntResolver
        |StringResolver
        |null $resolver
    ): self {
        match (true) {
            \is_null($resolver) => $this->resetResolvers(),
            $resolver instanceof ArrayResolver
                => $this->arrayResolver = $resolver,
            $resolver instanceof BoolResolver
                => $this->boolResolver = $resolver,
            $resolver instanceof ClassResolver
                => $this->classResolver = $resolver,
            $resolver instanceof FilterBoolResolver
                => $this->filterBoolResolver = $resolver,
            $resolver instanceof FloatResolver
                => $this->floatResolver = $resolver,
            $resolver instanceof IntResolver
                => $this->intResolver = $resolver,
            $resolver instanceof StringResolver
                => $this->stringResolver = $resolver,
        };

        return $this;
    }

    private function resetResolvers(): void
    {
        $this->arrayResolver = null;
        $this->boolResolver = null;
        $this->classResolver = null;
        $this->filterBoolResolver = null;
        $this->floatResolver = null;
        $this->intResolver = null;
        $this->stringResolver = null;
    }
}
