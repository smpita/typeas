<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Data;

use Smpita\TypeAs\Config\Resolvers;
use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Contracts\StringResolver;

final class ResolverRepository
{
    private ?ArrayResolver $arrayResolver = null;
    private ?BoolResolver $boolResolver = null;
    private ?ClassResolver $classResolver = null;
    private ?FilterBoolResolver $filterBoolResolver = null;
    private ?FloatResolver $floatResolver = null;
    private ?IntResolver $intResolver = null;
    private ?StringResolver $stringResolver = null;

    public function arrayResolver(): ArrayResolver
    {
        return $this->arrayResolver ??= Resolvers::arrayResolver();
    }

    public function boolResolver(): BoolResolver
    {
        return $this->boolResolver ??= Resolvers::boolResolver();
    }

    public function classResolver(): ClassResolver
    {
        return $this->classResolver ??= Resolvers::classResolver();
    }

    public function filterBoolResolver(): FilterBoolResolver
    {
        return $this->filterBoolResolver ??= Resolvers::filterBoolResolver();
    }

    public function floatResolver(): FloatResolver
    {
        return $this->floatResolver ??= Resolvers::floatResolver();
    }

    public function intResolver(): IntResolver
    {
        return $this->intResolver ??= Resolvers::intResolver();
    }

    public function stringResolver(): StringResolver
    {
        return $this->stringResolver ??= Resolvers::stringResolver();
    }

    public function setArrayResolver(?ArrayResolver $resolver): void
    {
        $this->arrayResolver = $resolver;
    }

    public function setBoolResolver(?BoolResolver $resolver): void
    {
        $this->boolResolver = $resolver;
    }

    public function setClassResolver(?ClassResolver $resolver): void
    {
        $this->classResolver = $resolver;
    }

    public function setFilterBoolResolver(?FilterBoolResolver $resolver): void
    {
        $this->filterBoolResolver = $resolver;
    }

    public function setFloatResolver(?FloatResolver $resolver): void
    {
        $this->floatResolver = $resolver;
    }

    public function setIntResolver(?IntResolver $resolver): void
    {
        $this->intResolver = $resolver;
    }

    public function setStringResolver(?StringResolver $resolver): void
    {
        $this->stringResolver = $resolver;
    }
}
