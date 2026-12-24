<?php

namespace Smpita\TypeAs\Fluent;

use Smpita\TypeAs\Concerns\Fluent\HandlesFluentCalls;
use Smpita\TypeAs\TypeAs;

/**
 * @template TDefault = null
 */
class Nullable
{
    /** @use HandlesFluentCalls<TDefault> */
    use HandlesFluentCalls;

    /**
     * @return ($config is null
     *     ? self<null>
     *     : self<mixed>
     * )
     */
    public static function make(?TypeConfig $config = null): Nullable
    {
        return (new Nullable())->import($config ?? new TypeConfig());
    }

    public function asArray(): ?array
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableArray(
            value: $this->config()->fromValue,
            default: TypeAs::nullableArray($this->config()->defaultTo, wrap: false),
            resolver: $this->config()->resolvers()->arrayResolver(),
            wrap: $this->config()->arrayWrap,
        );
    }

    public function asBool(): ?bool
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableBool(
            value: $this->config()->fromValue,
            default: TypeAs::nullableBool($this->config()->defaultTo),
            resolver: $this->config()->resolvers()->boolResolver(),
        );
    }

    public function asFilterBool(): ?bool
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableFilterBool(
            value: $this->config()->fromValue,
            default: TypeAs::nullableFilterBool($this->config()->defaultTo),
            resolver: $this->config()->resolvers()->filterBoolResolver(),
        );
    }

    /**
     * @template TClass of object
     *
     * @param  class-string<TClass>  $class
     * @return TClass|null
     */
    public function asClass(string $class): ?object
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableClass(
            class: $class,
            value: $this->config()->fromValue,
            default: TypeAs::nullableClass(class: $class, value: $this->config()->defaultTo),
            resolver: $this->config()->resolvers()->classResolver(),
        );
    }

    public function asFloat(): ?float
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableFloat(
            value: $this->config()->fromValue,
            default: TypeAs::nullableFloat($this->config()->defaultTo),
            resolver: $this->config()->resolvers()->floatResolver(),
        );
    }

    public function asInt(): ?int
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableInt(
            value: $this->config()->fromValue,
            default: TypeAs::nullableInt($this->config()->defaultTo),
            resolver: $this->config()->resolvers()->intResolver(),
        );
    }

    public function asString(): ?string
    {
        return TypeAs::onError(
            message: $this->config()->throwMessage,
            exception: $this->config()->throwException,
        )->nullableString(
            value: $this->config()->fromValue,
            default: TypeAs::nullableString($this->config()->defaultTo),
            resolver: $this->config()->resolvers()->stringResolver(),
        );
    }
}
