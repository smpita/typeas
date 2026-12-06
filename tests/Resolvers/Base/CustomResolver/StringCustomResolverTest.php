<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\StringResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableStringResolverStub;
use Smpita\TypeAs\TypeAs;

class StringCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_string_resolver(): void
    {
        $value = 1;
        $resolver = new StringResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_string_resolver(): void
    {
        $value = 1;
        $resolver = new NullableStringResolverStub();
        $resolved = $resolver->resolve($value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertSame($expected, TypeAs::string($value, ...$options), 'NonNullable static same assertion failed');
        $this->assertSame($expected, \asString($value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asString($value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: false, options: $options)->asString(), 'NonNullable fluent same assertion failed');

        $this->assertSame($expected, TypeAs::nullableString($value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertSame($expected, \asNullableString($value, ...$options), 'Nullable helper same assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableString($value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertSame($expected, $this->builder($value, nullable: true, options: $options)->asString(), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotSame($expected, TypeAs::string($value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotSame($expected, \asString($value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asString($value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: false, options: $options)->asString(), 'NonNullable fluent diff assertion failed');

        $this->assertNotSame($expected, TypeAs::nullableString($value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotSame($expected, \asNullableString($value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotSame($expected, \Smpita\TypeAs\asNullableString($value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotSame($expected, $this->builder($value, nullable: true, options: $options)->asString(), 'Nullable fluent diff assertion failed');
    }
}
