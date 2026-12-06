<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\BoolResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableBoolResolverStub;
use Smpita\TypeAs\TypeAs;

class BoolCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_bool_resolver(): void
    {
        $value = $this->faker->sentence();
        $resolver = new BoolResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_bool_resolver(): void
    {
        $value = $this->faker->sentence();
        $resolver = new NullableBoolResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertSame($expected, TypeAs::bool($value, ...$options), 'NonNullable static same assertion failed');
        $this->assertSame($expected, \asBool($value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asBool($value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: false, options: $options)->asBool(), 'NonNullable fluent same assertion failed');

        $this->assertSame($expected, TypeAs::nullableBool($value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertSame($expected, \asNullableBool($value, ...$options), 'Nullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableBool($value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: true, options: $options)->asBool(), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotSame($expected, TypeAs::bool($value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotSame($expected, \asBool($value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asBool($value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: false, options: $options)->asBool(), 'NonNullable fluent diff assertion failed');

        $this->assertNotSame($expected, TypeAs::nullableBool($value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotSame($expected, \asNullableBool($value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asNullableBool($value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: true, options: $options)->asBool(), 'Nullable fluent diff assertion failed');
    }
}
