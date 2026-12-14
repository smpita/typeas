<?php

namespace Smpita\TypeAs\Tests\Concerns\Instance;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\Tests\Testing\Stubs\Objects\MultiStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Objects\ParentClassStub;
use Smpita\TypeAs\TypeAs;

class HandlesTypeFactoryTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_array_resolver_does_not_leak_into_static_state(): void
    {
        $value = $this->faker->words(2);
        $expected = TypeAs::array($value);

        $resolver = new class () implements ArrayResolver {
            public function resolve(mixed $value, ?array $default = null, ?bool $wrap = true): ?array
            {
                return [];
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setArrayResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value), );
        $this->assertSame($instance->array($value), $resolver->resolve($value));
        $this->assertSame($instance->nullableArray($value), $resolver->resolve($value));

        // NonNullable
        $this->assertSame($expected, TypeAs::array($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asArray($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asArray($value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asArray(), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableArray($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableArray($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableArray($value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asArray(), 'Nullable fluent assertion failed');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_bool_resolver_does_not_leak_into_static_state(): void
    {
        $value = $this->faker->boolean();
        $expected = TypeAs::bool($value);

        $resolver = new class () implements BoolResolver {
            public function resolve(mixed $value, ?bool $default = null): ?bool
            {
                return ! $value;
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setBoolResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value));
        $this->assertSame($instance->bool($value), $resolver->resolve($value));
        $this->assertSame($instance->nullableBool($value), $resolver->resolve($value));

        // NonNullable
        $this->assertSame($expected, TypeAs::bool($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asBool($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asBool($value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asBool(), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableBool($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableBool($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableBool($value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asBool(), 'Nullable fluent assertion failed');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_class_resolver_does_not_leak_into_static_state(): void
    {
        $value = new ParentClassStub();
        $expected = TypeAs::class($value::class, $value);

        $resolver = new class () implements ClassResolver {
            private object $cache;
            public function resolve(string $class, mixed $value, ?object $default = null): ?object
            {
                return $this->cache ??= new MultiStub();
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setClassResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value::class, $value));
        $this->assertSame($instance->class($value::class, $value), $resolver->resolve($value::class, $value));
        $this->assertSame($instance->nullableClass($value::class, $value), $resolver->resolve($value::class, $value));

        // NonNullable
        $this->assertSame($expected, TypeAs::class($value::class, $value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asClass($value::class, $value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asClass($value::class, $value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asClass($value::class), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableClass($value::class, $value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableClass($value::class, $value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableClass($value::class, $value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asClass($value::class), 'Nullable fluent assertion failed');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_filter_bool_resolver_does_not_leak_into_static_state(): void
    {
        $value = $this->faker->boolean();
        $expected = TypeAs::filterBool($value);

        $resolver = new class () implements FilterBoolResolver {
            public function resolve(mixed $value, ?bool $default = null): ?bool
            {
                return ! TypeAs::filterBool($value);
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setFilterBoolResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value));
        $this->assertSame($instance->filterBool($value), $resolver->resolve($value));
        $this->assertSame($instance->nullableFilterBool($value), $resolver->resolve($value));

        // NonNullable
        $this->assertSame($expected, TypeAs::filterBool($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asFilterBool($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asFilterBool($value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asFilterBool(), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableFilterBool($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableFilterBool($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableFilterBool($value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asFilterBool(), 'Nullable fluent assertion failed');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_float_resolver_does_not_leak_into_static_state(): void
    {
        $value = $this->faker->randomFloat(2, 1, 1000);
        $expected = TypeAs::float($value);

        $resolver = new class () implements FloatResolver {
            public function resolve(mixed $value, ?float $default = null): ?float
            {
                return TypeAs::float($value) + 1;
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setFloatResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value));
        $this->assertSame($instance->float($value), $resolver->resolve($value));
        $this->assertSame($instance->nullableFloat($value), $resolver->resolve($value));

        // NonNullable
        $this->assertSame($expected, TypeAs::float($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asFloat($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asFloat($value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asFloat(), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableFloat($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableFloat($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableFloat($value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asFloat(), 'Nullable fluent assertion failed');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_int_resolver_does_not_leak_into_static_state(): void
    {
        $value = $this->faker->numberBetween(1, 1000);
        $expected = TypeAs::int($value);

        $resolver = new class () implements IntResolver {
            public function resolve(mixed $value, ?int $default = null): ?int
            {
                return TypeAs::int($value) + 1;
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setIntResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value));
        $this->assertSame($instance->int($value), $resolver->resolve($value));
        $this->assertSame($instance->nullableInt($value), $resolver->resolve($value));

        // NonNullable
        $this->assertSame($expected, TypeAs::int($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asInt($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asInt($value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asInt(), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableInt($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableInt($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableInt($value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asInt(), 'Nullable fluent assertion failed');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_string_resolver_does_not_leak_into_static_state(): void
    {
        $value = $this->faker->word();
        $expected = TypeAs::string($value);

        $resolver = new class () implements StringResolver {
            public function resolve(mixed $value, ?string $default = null): ?string
            {
                return TypeAs::string($value) . 'leaked';
            }
        };

        $instance = TypeAs::getInstance();
        $instance->resolvers()->setStringResolver($resolver);

        $this->assertNotSame($expected, $resolver->resolve($value));
        $this->assertSame($instance->string($value), $resolver->resolve($value));
        $this->assertSame($instance->nullableString($value), $resolver->resolve($value));

        // NonNullable
        $this->assertSame($expected, TypeAs::string($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asString($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asString($value), 'NonNullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, false)->asString(), 'NonNullable fluent assertion failed');

        // Nullable
        $this->assertSame($expected, TypeAs::nullableString($value), 'Nullable static assertion failed');
        $this->assertSame($expected, \asNullableString($value), 'Nullable helper assertion failed');
        $this->assertSame($expected, \Smpita\TypeAs\asNullableString($value), 'Nullable global helper assertion failed');
        $this->assertSame($expected, $this->builder($value, true)->asString(), 'Nullable fluent assertion failed');
    }
}
