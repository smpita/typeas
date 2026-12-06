<?php

namespace Smpita\TypeAs\Tests\Resolvers\Base\CustomResolver;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Objects\ParentClassStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\ClassResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableClassResolverStub;
use Smpita\TypeAs\TypeAs;

class ClassCustomResolverTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_class_resolver(): void
    {
        $class = ParentClassStub::class;
        $value = new $class();
        $resolver = new ClassResolverStub();
        $resolved = $resolver->resolve($class, $value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved::class, $class, $value, $options);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_can_use_inline_nullable_class_resolver(): void
    {
        $class = ParentClassStub::class;
        $value = new $class();
        $resolver = new NullableClassResolverStub();
        $resolved = $resolver->resolve($class, $value);
        $options = ['resolver' => $resolver];

        $this->runCustomResolverAsserts($resolved::class, $class, $value, $options);
    }

    private function runCustomResolverAsserts(mixed $expected, string $class, mixed $value, array $options): void
    {
        $this->assertTrue(isset($options['resolver']));

        $this->assertInstanceOf($expected, TypeAs::class($class, $value, ...$options), 'NonNullable static same assertion failed');
        $this->assertInstanceOf($expected, \asClass($class, $value, ...$options), 'NonNullable helper same assertion failed');
        $this->assertInstanceOf($expected, \Smpita\TypeAs\asClass($class, $value, ...$options), 'NonNullable global helper same assertion failed');
        $this->assertInstanceOf($expected, $this->builder($value, false, $options)->asClass($class), 'NonNullable fluent same assertion failed');

        $this->assertInstanceOf($expected, TypeAs::nullableClass($class, $value, ...$options), 'Nullable fluent same assertion failed');
        $this->assertInstanceOf($expected, \asNullableClass($class, $value, ...$options), 'Nullable helper same assertion failed');
        $this->assertInstanceOf($expected, \Smpita\TypeAs\asNullableClass($class, $value, ...$options), 'Nullable global helper same assertion failed');
        $this->assertInstanceOf($expected, $this->builder($value, nullable: true, options: $options)->asClass($class), 'Nullable fluent same assertion failed');

        // Diff against standard resolver
        unset($options['resolver']);

        $this->assertNotInstanceOf($expected, TypeAs::class($class, $value, ...$options), 'NonNullable static diff assertion failed');
        $this->assertNotInstanceOf($expected, \asClass($class, $value, ...$options), 'NonNullable helper diff assertion failed');
        $this->assertNotInstanceOf($expected, \Smpita\TypeAs\asClass($class, $value, ...$options), 'NonNullable global helper diff assertion failed');
        $this->assertNotInstanceOf($expected, $this->builder($value, false, $options)->asClass($class), 'NonNullable fluent diff assertion failed');

        $this->assertNotInstanceOf($expected, TypeAs::nullableClass($class, $value, ...$options), 'Nullable static diff assertion failed');
        $this->assertNotInstanceOf($expected, \asNullableClass($class, $value, ...$options), 'Nullable helper diff assertion failed');
        $this->assertNotInstanceOf($expected, \Smpita\TypeAs\asNullableClass($class, $value, ...$options), 'Nullable global helper diff assertion failed');
        $this->assertNotInstanceOf($expected, $this->builder($value, true, $options)->asClass($class), 'Nullable fluent diff assertion failed');
    }
}
