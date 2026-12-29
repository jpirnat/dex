<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Moves\Targets;

use Jp\Dex\Domain\EntityId;

final class TargetId extends EntityId
{
    private const int ALL_ADJACENT_POKEMON = 4;
    private const int ALL_ADJACENT_OPPONENTS = 5;

    public bool $hitsMultiplePokemon {
        get => in_array($this->value, [
            self::ALL_ADJACENT_POKEMON,
            self::ALL_ADJACENT_OPPONENTS,
        ], true);
    }
}
