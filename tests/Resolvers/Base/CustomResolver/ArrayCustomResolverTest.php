<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\ArrayResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableArrayResolverStub;
use Smpita\TypeAs\TypeAs;

class ArrayCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_array_resolver(): void
    {
        $value = $this->faker->sentence();
        $resolver = new ArrayResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver, 'wrap' => true];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_array_resolver(): void
    {
        $value = $this->faker->sentence();
        $resolver = new NullableArrayResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver, 'wrap' => true];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertSame($expected, TypeAs::array($value, ...$options), 'NonNullable static same assertion failed');
        $this->assertSame($expected, \asArray($value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asArray($value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: false, options: $options)->asArray(), 'NonNullable fluent same assertion failed');

        $this->assertSame($expected, TypeAs::nullableArray($value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertSame($expected, \asNullableArray($value, ...$options), 'Nullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableArray($value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: true, options: $options)->asArray(), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotSame($expected, TypeAs::array($value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotSame($expected, \asArray($value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asArray($value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: false, options: $options)->asArray(), 'NonNullable fluent diff assertion failed');

        $this->assertNotSame($expected, TypeAs::nullableArray($value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotSame($expected, \asNullableArray($value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asNullableArray($value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: true, options: $options)->asArray(), 'Nullable fluent diff assertion failed');
    }
}
