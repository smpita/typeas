<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Contracts;

interface FilterBoolResolver extends TypeAsResolver
{
    public function resolve(mixed $value): ?bool;
}
