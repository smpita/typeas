<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Object;

trait ResolvesMethods
{
    /**
     * @param  iterable<string>  $methods
     */
    public function resolveMethods(object $value, iterable $methods): mixed
    {
        foreach ($methods as $method) {
            if (\method_exists($value, $method) && \is_callable([$value, $method])) {
                $resolved = $value->{$method}();

                if (! \is_null($resolved)) {
                    return $resolved;
                }
            }
        }

        return null;
    }

    public function resolveMethod(object $value, string $method): mixed
    {
        if (\method_exists($value, $method) && \is_callable([$value, $method])) {
            return $value->{$method}();
        }

        return null;
    }
}
