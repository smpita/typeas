<?php

namespace Smpita\TypeAs\Tests\Testing\Concerns;

use Smpita\TypeAs\Fluent\NonNullable;
use Smpita\TypeAs\Fluent\Nullable;

trait HandlesFluentBuilder
{
    protected function builder(mixed $value, bool $nullable = false, array $options = []): NonNullable|Nullable
    {
        $builder = type($value);

        if ($nullable) {
            $builder = $builder->nullable();
        }

        if (array_key_exists('wrap', $options)) {
            $builder->wrap($options['wrap']);
        }

        if (isset($options['default'])) {
            $builder->default($options['default']);
        }

        if (isset($options['resolver'])) {
            $builder->using($options['resolver']);
        }

        return $builder;
    }
}
