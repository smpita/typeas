<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Config;

use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Resolvers\Base\AsArray;
use Smpita\TypeAs\Resolvers\Base\AsBool;
use Smpita\TypeAs\Resolvers\Base\AsClass;
use Smpita\TypeAs\Resolvers\Base\AsFilterBool;
use Smpita\TypeAs\Resolvers\Base\AsFloat;
use Smpita\TypeAs\Resolvers\Base\AsInt;
use Smpita\TypeAs\Resolvers\Base\AsString;

enum Resolvers: string
{
    case ARRAY_RESOLVER = AsArray::class;
    case BOOL_RESOLVER = AsBool::class;
    case CLASS_RESOLVER = AsClass::class;
    case FILTER_BOOL_RESOLVER = AsFilterBool::class;
    case FLOAT_RESOLVER = AsFloat::class;
    case INT_RESOLVER = AsInt::class;
    case STRING_RESOLVER = AsString::class;

    public static function arrayResolver(): ArrayResolver
    {
        return new (self::ARRAY_RESOLVER->value);
    }

    public static function boolResolver(): BoolResolver
    {
        return new (self::BOOL_RESOLVER->value);
    }

    public static function classResolver(): ClassResolver
    {
        return new (self::CLASS_RESOLVER->value);
    }

    public static function filterBoolResolver(): FilterBoolResolver
    {
        return new (self::FILTER_BOOL_RESOLVER->value);
    }

    public static function floatResolver(): FloatResolver
    {
        return new (self::FLOAT_RESOLVER->value);
    }

    public static function intResolver(): IntResolver
    {
        return new (self::INT_RESOLVER->value);
    }

    public static function stringResolver(): StringResolver
    {
        return new (self::STRING_RESOLVER->value);
    }
}
