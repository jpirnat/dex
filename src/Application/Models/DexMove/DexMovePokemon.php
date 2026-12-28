<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\DexMove;

use Jp\Dex\Domain\Abilities\DexPokemonAbility;
use Jp\Dex\Domain\Types\DexType;

final class DexMovePokemon
{
    /**
     * Constructor.
     *
     * @param DexType[] $types
     * @param DexPokemonAbility[] $abilities
     * @param int[] $baseStats
     */
    public function __construct(
        private(set) readonly array $versionGroupData,
        private(set) readonly string $icon,
        private(set) readonly string $identifier,
        private(set) readonly string $name,
        private(set) readonly array $types,
        private(set) readonly array $abilities,
        private(set) readonly array $baseStats,
        private(set) readonly int $baseStatTotal,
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

            return [
                'vgData' => $this->versionGroupData,
                'icon' => $this->icon,
                'identifier' => $this->identifier,
                'name' => $this->name,
                'types' => $types,
                'abilities' => $abilities,
                'baseStats' => $this->baseStats,
                'bst' => $this->baseStatTotal,
                'sort' => $this->sort,
            ];
        }
    }
}
