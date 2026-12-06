<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\FloatResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableFloatResolverStub;
use Smpita\TypeAs\TypeAs;

class FloatCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_float_resolver(): void
    {
        $value = 1;
        $resolver = new FloatResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_float_resolver(): void
    {
        $value = 1;
        $resolver = new NullableFloatResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertSame($expected, TypeAs::float($value, ...$options), 'NonNullable static same assertion failed');
        $this->assertSame($expected, \asFloat($value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asFloat($value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: false, options: $options)->asFloat(), 'NonNullable fluent same assertion failed');

        $this->assertSame($expected, TypeAs::nullableFloat($value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertSame($expected, \asNullableFloat($value, ...$options), 'Nullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableFloat($value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: true, options: $options)->asFloat(), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotSame($expected, TypeAs::float($value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotSame($expected, \asFloat($value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asFloat($value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: false, options: $options)->asFloat(), 'NonNullable fluent diff assertion failed');

        $this->assertNotSame($expected, TypeAs::nullableFloat($value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotSame($expected, \asNullableFloat($value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asNullableFloat($value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: true, options: $options)->asFloat(), 'Nullable fluent diff assertion failed');
    }
}
