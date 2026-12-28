<?php
declare(strict_types=1);

namespace Jp\Dex\Domain\Pokemon;

use Jp\Dex\Domain\Abilities\ExpandedDexPokemonAbility;
use Jp\Dex\Domain\EggGroups\DexEggGroup;
use Jp\Dex\Domain\ExperienceGroups\DexExperienceGroup;
use Jp\Dex\Domain\Types\DexType;

final class ExpandedDexPokemon
{
    /**
     * @param DexType[] $types
     * @param ExpandedDexPokemonAbility[] $abilities
     * @param int[] $baseStats
     * @param DexEggGroup[] $eggGroups
     * @param int[] $evYield
     */
    public function __construct(
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly string $sprite,
        /** @var DexType[] $types */
        private(set) readonly array $types,
        /** @var ExpandedDexPokemonAbility[] $abilities */
        private(set) readonly array $abilities,
        /** @var int[] $baseStats Indexed by stat identifier. */
        private(set) readonly array $baseStats,
        private(set) readonly int $bst,
        private(set) readonly int $baseExperience,
        /** @var int[] $evYield Indexed by stat identifier. */
        private(set) readonly array $evYield,
        private(set) readonly int $evTotal,
        private(set) readonly int $catchRate,
        private(set) readonly int $baseFriendship,
        private(set) readonly DexExperienceGroup $experienceGroup,
        /** @var DexEggGroup[] $eggGroups */
        private(set) readonly array $eggGroups,
        private(set) readonly GenderRatio $genderRatio,
        private(set) readonly int $eggCycles,
        private(set) readonly int $stepsToHatch,
    ) {}

    public function withoutAbilities(): self
    {
        return new self(
            $this->identifier,
            $this->name,
            $this->sprite,
            $this->types,
            [],
            $this->baseStats,
            $this->bst,
            $this->baseExperience,
            $this->evYield,
            $this->evTotal,
            $this->catchRate,
            $this->baseFriendship,
            $this->experienceGroup,
            $this->eggGroups,
            $this->genderRatio,
            $this->eggCycles,
            $this->stepsToHatch,
        );
    }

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
                'identifier' => $this->identifier,
                'name' => $this->name,
                'sprite' => $this->sprite,
                'types' => $types,
                'abilities' => $abilities,
                'baseStats' => $this->baseStats,
                'bst' => $this->bst,
                'baseExperience' => $this->baseExperience,
                'evYield' => $this->evYield,
                'evTotal' => $this->evTotal,
                'catchRate' => $this->catchRate,
                'baseFriendship' => $this->baseFriendship,
                'experienceGroup' => [
                    'name' => $this->experienceGroup->name,
                    'points' => $this->experienceGroup->points,
                ],
                'eggGroups' => $eggGroups,
                'genderRatio' => [
                    'icon' => $this->genderRatio->icon,
                    'description' => $this->genderRatio->description,
                ],
                'eggCycles' => $this->eggCycles,
                'stepsToHatch' => $this->stepsToHatch,
            ];
        }
    }
}
