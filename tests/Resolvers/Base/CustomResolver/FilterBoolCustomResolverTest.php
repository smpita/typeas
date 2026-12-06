<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\FilterBoolResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableFilterBoolResolverStub;
use Smpita\TypeAs\TypeAs;

class FilterBoolCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_filter_bool_resolver(): void
    {
        $value = 'on';
        $resolver = new FilterBoolResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_filter_bool_resolver(): void
    {
        $value = 'on';
        $resolver = new NullableFilterBoolResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertSame($expected, TypeAs::filterBool($value, ...$options), 'NonNullable static same assertion failed');
        $this->assertSame($expected, \asFilterBool($value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asFilterBool($value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: false, options: $options)->asFilterBool(), 'NonNullable fluent same assertion failed');

        $this->assertSame($expected, TypeAs::nullableFilterBool($value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertSame($expected, \asNullableFilterBool($value, ...$options), 'Nullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableFilterBool($value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: true, options: $options)->asFilterBool(), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotSame($expected, TypeAs::filterBool($value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotSame($expected, \asFilterBool($value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asFilterBool($value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: false, options: $options)->asFilterBool(), 'NonNullable fluent diff assertion failed');

        $this->assertNotSame($expected, TypeAs::nullableFilterBool($value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotSame($expected, \asNullableFilterBool($value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asNullableFilterBool($value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: true, options: $options)->asFilterBool(), 'Nullable fluent diff assertion failed');
    }
}
