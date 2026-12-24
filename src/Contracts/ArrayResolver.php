<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Contracts;

interface ArrayResolver extends TypeAsResolver
{
    public function resolve(mixed $value): ?array;
}
