<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Object;

trait ResolvesMethods
{
    /** @var array<class-string, array<string, bool>> */
    private array $callableMethodsCache = [];

    /**
     * @param  array<string>  $methods
     */
    public function resolveMethods(object $value, array $methods): mixed
    {
        foreach ($methods as $method) {
            $resolved = $this->resolveMethod($value, $method);

            if ($resolved !== null) {
                return $resolved;
            }
        }

        return null;
    }

    public function resolveMethod(object $value, string $method): mixed
    {
        $class = \get_class($value);
        $callable = $this->callableMethodsCache[$class][$method]
            ??= \method_exists($value, $method) && \is_callable([$value, $method]);

        if ($callable) {
            return $value->{$method}();
        }

        return null;
    }
}
