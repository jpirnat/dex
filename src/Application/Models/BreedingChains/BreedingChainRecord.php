<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\BreedingChains;

use Jp\Dex\Domain\EggGroups\DexEggGroup;
use Jp\Dex\Domain\Pokemon\GenderRatio;
use Jp\Dex\Domain\Versions\DexVersionGroup;

final readonly class BreedingChainRecord
{
    public function __construct(
        private(set) string $icon,
        private(set) string $identifier,
        private(set) string $name,
        private(set) DexVersionGroup $versionGroup,
        /** @var DexEggGroup[] $eggGroups */ private(set) array $eggGroups,
        private(set) GenderRatio $genderRatio,
        private(set) int $eggCycles,
        private(set) int $stepsToHatch,
        private(set) string $moveMethod,
    ) {}
}
