<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Support;

/**
 * Canonical PHPDoc return shapes for the array resolution APIs.
 *
 * @internal
 *
 * @template TValue
 * @template TDefault of array<array-key, mixed>|null = null
 * @template TWrap of bool|null = true
 *
 * @phpstan-type ArrayReturn (TValue is array
 *     ? TValue
 *     : (TWrap is false
 *         ? (TValue is object
 *             ? array<array-key, mixed>
 *             : (TDefault is array
 *                 ? TDefault
 *                 : never))
 *         : (TValue is null
 *             ? (TDefault is array
 *                 ? TDefault
 *                 : array{})
 *             : (TValue is object
 *                 ? array<array-key, mixed>
 *                 : array{TValue}))))
 *
 * @phpstan-type NullableArrayReturn (TValue is array
 *     ? TValue
 *     : (TWrap is false
 *         ? array<array-key, mixed>|null
 *         : (TValue is null
 *             ? (TDefault is array
 *                 ? TDefault
 *                 : array{})
 *             : (TValue is object
 *                 ? array<array-key, mixed>
 *                 : array{TValue}))))
 */
final class ArrayShape
{
}
