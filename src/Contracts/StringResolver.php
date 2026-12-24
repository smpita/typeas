<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Contracts;

interface StringResolver extends TypeAsResolver
{
    public function resolve(mixed $value): ?string;
}
