<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Pokemon;

use Jp\Dex\Domain\Abilities\DexPokemonAbility;
use Jp\Dex\Domain\EggGroups\DexEggGroup;
use Jp\Dex\Domain\Types\DexType;

final class DexPokemon
{
    public function __construct(
        private(set) readonly string $icon,
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        /** @var DexType[] $types */
        private(set) readonly array $types,
        /** @var DexPokemonAbility[] $abilities */
        private(set) readonly array $abilities,
        /** @var int[] $baseStats Indexed by stat identifier. */
        private(set) readonly array $baseStats,
        private(set) readonly int $bst,
        /** @var DexEggGroup[] $eggGroups */
        private(set) readonly array $eggGroups,
        private(set) readonly GenderRatio $genderRatio,
        private(set) readonly int $eggCycles,
        private(set) readonly int $stepsToHatch,
        /** @var int[] $evYieldIndexed by stat identifier. */
        private(set) readonly array $evYield,
        private(set) readonly int $sort,
    ) {}

    public array $asArray {
        get {
            $types = [];
            foreach ($this->types as $type) {
                $types[] = $type->asArray;
            }

            $abilities = [];
            foreach ($this->abilities as $ability) {
                $abilities[] = $ability->asArray;
            }

            $eggGroups = [];
            foreach ($this->eggGroups as $eggGroup) {
                $eggGroups[] = $eggGroup->asArray;
            }

            return [
                'icon' => $this->icon,
                'identifier' => $this->identifier,
                'name' => $this->name,
                'types' => $types,
                'abilities' => $abilities,
                'baseStats' => $this->baseStats,
                'bst' => $this->bst,
                'eggGroups' => $eggGroups,
                'genderRatio' => [
                    'icon' => $this->genderRatio->icon,
                    'description' => $this->genderRatio->description,
                ],
                'eggCycles' => $this->eggCycles,
                'stepsToHatch' => $this->stepsToHatch,
                'evYield' => $this->evYield,
                'sort' => $this->sort,
            ];
        }
    }
}
