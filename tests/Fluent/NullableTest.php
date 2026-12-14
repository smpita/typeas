<?php

namespace Smpita\TypeAs\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Smpita\TypeAs\Fluent\Nullable;
use Smpita\TypeAs\Fluent\TypeConfig;
use Smpita\TypeAs\Tests\Testing\Stubs\Objects\ParentClassStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\NullableArrayResolverStub;

class NullableTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_create_a_new_instance(): void
    {
        $this->assertInstanceOf(Nullable::class, Nullable::make());
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_copy_to_a_new_instance(): void
    {
        $instance = Nullable::make()
            ->type($this->faker->word())
            ->default($this->faker->word())
            ->using(new NullableArrayResolverStub())
            ->noWrap();

        $assignment = $instance;
        $copy = $instance->copy();
        $clone = clone $instance;

        $this->assertEquals($instance, $assignment);
        $this->assertEquals($instance, $copy);
        $this->assertEquals($instance, $clone);

        $instance->type(null)
            ->default(null)
            ->using(null)
            ->wrap();

        $this->assertEquals($instance, $assignment);
        $this->assertNotEquals($instance, $copy);
        $this->assertNotEquals($instance, $clone);
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_non_nullable_can_create_a_config(): void
    {
        $this->assertInstanceOf(TypeConfig::class, Nullable::make()->config());

        $this->assertInstanceOf(TypeConfig::class, (new Nullable())->config());
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_non_nullable_import_a_type_config(): void
    {
        $config = new TypeConfig(
            fromValue: $this->faker->word(),
        );

        $this->assertSame($config, Nullable::make($config)->config());

        $this->assertSame($config, (new Nullable())->import($config)->config());
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_array_default(): void
    {
        $default = [$this->faker->word];

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asArray(),
        );
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_array_wrap(): void
    {
        $string = $this->faker->sentence();

        $this->assertSame([$string], Nullable::make()->type($string)->wrap()->asArray());

        $this->assertNull(Nullable::make()->type($string)->wrap(enabled: false)->asArray());

        $this->assertNull(Nullable::make()->type($string)->noWrap()->asArray());
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_bool_default(): void
    {
        $default = true;

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asBool(),
        );
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_filter_bool_default(): void
    {
        $default = false;

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asFilterBool(),
        );
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_class_default(): void
    {
        $default = new ParentClassStub();

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asClass(ParentClassStub::class),
        );
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_float_default(): void
    {
        $default = $this->faker->randomFloat();

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asFloat(),
        );
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_int_default(): void
    {
        $default = $this->faker->randomNumber(4);

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asInt(),
        );
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_nullable_can_use_fluent_string_default(): void
    {
        $default = $this->faker->sentence();

        $this->assertSame(
            $default,
            Nullable::make()->type(null)->default($default)->asString(),
        );
    }
}
