<?php

declare(strict_types=1);

namespace Smpita\TypeAs;

use Smpita\TypeAs\Concerns\Instance\HandlesTypeFactory;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsArray;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsBool;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsClass;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsFloat;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsInt;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsString;
use Smpita\TypeAs\Concerns\StaticDelegation\Base\ForwardsFilterBool;
use Smpita\TypeAs\Concerns\StaticDelegation\Fluent\ForwardsNonNullable;

/**
 * @see \Smpita\TypeAs\TypeFactory
 */
class TypeAs
{
    use HandlesTypeFactory;
    use ForwardsArray;
    use ForwardsBool;
    use ForwardsClass;
    use ForwardsFloat;
    use ForwardsInt;
    use ForwardsString;
    use ForwardsFilterBool;
    use ForwardsNonNullable;
}
