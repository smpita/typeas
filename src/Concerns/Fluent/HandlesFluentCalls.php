<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Fluent;

use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\Fluent\NonNullable;
use Smpita\TypeAs\Fluent\Nullable;
use Smpita\TypeAs\Fluent\TypeConfig;

/**
 * @template TDefault = null
 */
trait HandlesFluentCalls
{
    protected TypeConfig $config;

    public function __clone(): void
    {
        $this->config = clone $this->config;
    }

    /**
     * @return self<TDefault>
     */
    public function copy(): self
    {
        return clone $this;
    }

    /**
     * @return self<TDefault>
     */
    public function type(mixed $value): self
    {
        $this->config()->fromValue = $value;

        return $this;
    }

    /**
     * @template TNewDefault
     *
     * @param  TNewDefault  $default
     * @return self<TNewDefault>
     * @phpstan-this-out self<TNewDefault>
     */
    public function default(mixed $default): self
    {
        $this->config()->defaultTo = $default;

        return $this;
    }

    /**
     * @return self<TDefault>
     */
    public function using(
        ArrayResolver
        |BoolResolver
        |ClassResolver
        |FilterBoolResolver
        |FloatResolver
        |IntResolver
        |StringResolver
        |null $resolver
    ): self {
        match (true) {
            \is_null($resolver) => $this->config()->resolvers = null,
            $resolver instanceof ArrayResolver
                => $this->config()->resolvers()->setArrayResolver($resolver),
            $resolver instanceof BoolResolver
                => $this->config()->resolvers()->setBoolResolver($resolver),
            $resolver instanceof ClassResolver
                => $this->config()->resolvers()->setClassResolver($resolver),
            $resolver instanceof FilterBoolResolver
                => $this->config()->resolvers()->setFilterBoolResolver($resolver),
            $resolver instanceof FloatResolver
                => $this->config()->resolvers()->setFloatResolver($resolver),
            $resolver instanceof IntResolver
                => $this->config()->resolvers()->setIntResolver($resolver),
            $resolver instanceof StringResolver
                => $this->config()->resolvers()->setStringResolver($resolver),
        };

        return $this;
    }

    /**
     * @return self<TDefault>
     */
    public function wrap(?bool $enabled = true): self
    {
        $this->config()->arrayWrap = $enabled;

        return $this;
    }

    /**
     * @return self<TDefault>
     */
    public function noWrap(): self
    {
        return $this->wrap(false);
    }

    public function config(): TypeConfig
    {
        return $this->config ??= new TypeConfig();
    }

    /**
     * @return self<mixed>
     * @phpstan-this-out self<mixed>
     */
    public function import(TypeConfig $config): self
    {
        $this->config = $config;

        return $this;
    }

    /**
     * @return NonNullable<TDefault>
     */
    public function nonNullable(): NonNullable
    {
        /** @var NonNullable<TDefault> $builder */
        $builder = NonNullable::make($this->config());

        return $builder;
    }

    /**
     * @return Nullable<TDefault>
     */
    public function nullable(): Nullable
    {
        /** @var Nullable<TDefault> $builder */
        $builder = Nullable::make($this->config());

        return $builder;
    }

    /**
     * @param  class-string<TypeAsResolutionException>|null  $exception
     * @return self<TDefault>
     */
    public function onError(?string $message = null, ?string $exception = null): self
    {
        $this->config()->throwMessage = $message;
        $this->config()->throwException = $exception;

        return $this;
    }
}
