<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Contracts;

interface FloatResolver extends TypeAsResolver
{
    public function resolve(mixed $value): ?float;
}
