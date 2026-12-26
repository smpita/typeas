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
 * @template TConfig = null
 */
trait HandlesFluentCalls
{
    protected TypeConfig $config;

    public function __clone(): void
    {
        $this->config = clone $this->config;
    }

    /**
     * @return self<TConfig>
     */
    public function copy(): self
    {
        return clone $this;
    }

    /**
     * @return self<TConfig>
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
     * @return self<TConfig>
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
        $this->config()->setResolver($resolver);

        return $this;
    }

    /**
     * @return self<TConfig>
     */
    public function wrap(?bool $enabled = true): self
    {
        $this->config()->arrayWrap = $enabled;

        return $this;
    }

    /**
     * @return self<TConfig>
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
     * @phpstan-this-out self<TConfig>
     */
    public function import(TypeConfig $config): self
    {
        $this->config = $config;

        return $this;
    }

    /**
     * @return NonNullable<TConfig>
     */
    public function nonNullable(): NonNullable
    {
        /** @var NonNullable<TConfig> $builder */
        $builder = NonNullable::make($this->config());

        return $builder;
    }

    /**
     * @return Nullable<TConfig>
     */
    public function nullable(): Nullable
    {
        /** @var Nullable<TConfig> $builder */
        $builder = Nullable::make($this->config());

        return $builder;
    }

    /**
     * @param  class-string<TypeAsResolutionException>|null  $exception
     * @return self<TConfig>
     */
    public function onError(?string $message = null, ?string $exception = null): self
    {
        $this->config()->throwMessage = $message;
        $this->config()->throwException = $exception;

        return $this;
    }
}
