<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\IntResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableIntResolverStub;
use Smpita\TypeAs\TypeAs;

class IntCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_int_resolver(): void
    {
        $value = 1;
        $resolver = new IntResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_int_resolver(): void
    {
        $value = 1;
        $resolver = new NullableIntResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertSame($expected, TypeAs::int($value, ...$options), 'NonNullable static same assertion failed');
        $this->assertSame($expected, \asInt($value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asInt($value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: false, options: $options)->asInt(), 'NonNullable fluent same assertion failed');

        $this->assertSame($expected, TypeAs::nullableInt($value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertSame($expected, \asNullableInt($value, ...$options), 'Nullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableInt($value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: true, options: $options)->asInt(), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotSame($expected, TypeAs::int($value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotSame($expected, \asInt($value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asInt($value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: false, options: $options)->asInt(), 'NonNullable fluent diff assertion failed');

        $this->assertNotSame($expected, TypeAs::nullableInt($value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotSame($expected, \asNullableInt($value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asNullableInt($value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: true, options: $options)->asInt(), 'Nullable fluent diff assertion failed');
    }
}
