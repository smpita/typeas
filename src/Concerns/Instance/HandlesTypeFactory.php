<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Instance;

use Smpita\TypeAs\Exceptions\TypeAsResolutionException;
use Smpita\TypeAs\TypeFactory;

trait HandlesTypeFactory
{
    protected static TypeFactory $instance;

    protected static function instance(): TypeFactory
    {
        return static::$instance ??= new TypeFactory();
    }

    public static function getInstance(): TypeFactory
    {
        return clone static::instance();
    }

    /**
     * @param class-string<TypeAsResolutionException>|null $exception
     */
    public static function onError(?string $message = null, ?string $exception = null): TypeFactory
    {
        return (clone static::instance())
            ->setThrowMessage($message)
            ->setThrowException($exception);
    }
}
