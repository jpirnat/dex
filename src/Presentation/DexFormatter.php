<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\IvCalculator\IvCalculatorPokemon;
use Jp\Dex\Domain\Abilities\DexPokemonAbility;
use Jp\Dex\Domain\EggGroups\DexEggGroup;
use Jp\Dex\Domain\Moves\DexMove;
use Jp\Dex\Domain\Pokemon\DexPokemon;
use Jp\Dex\Domain\Types\DexType;
use Jp\Dex\Domain\Versions\DexVersion;
use Jp\Dex\Domain\Versions\DexVersionGroup;
use Jp\Dex\Domain\Versions\VersionGroup;

final readonly class DexFormatter
{
    /**
     * Transform an array of generation objects into a renderable data array.
     * This will most commonly be used for the version group control.
     *
     * @param VersionGroup[] $versionGroups
     */
    public function formatVersionGroups(array $versionGroups): array
    {
        $g = [];

        foreach ($versionGroups as $versionGroup) {
            $g[] = [
                'identifier' => $versionGroup->identifier,
                'name' => $versionGroup->abbreviation,
            ];
        }

        return $g;
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     *
     * @param DexVersionGroup[] $versionGroups
     */
    public function formatDexVersionGroups(array $versionGroups): array
    {
        $vg = [];

        foreach ($versionGroups as $versionGroup) {
            $vg[] = $this->formatDexVersionGroup($versionGroup);
        }

        return $vg;
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     */
    public function formatDexVersionGroup(DexVersionGroup $versionGroup): array
    {
        return [
            'identifier' => $versionGroup->identifier,
            'generationId' => $versionGroup->generationId->value,
            'name' => $versionGroup->name,
            'versions' => $this->formatDexVersions($versionGroup->versions),
        ];
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     *
     * @param DexVersion[] $versions
     */
    private function formatDexVersions(array $versions): array
    {
        $v = [];

        foreach ($versions as $version) {
            $v[] = $this->formatDexVersion($version);
        }

        return $v;
    }

    /**
     * Transform an array of version group objects into a renderable data array.
     */
    private function formatDexVersion(DexVersion $version): array
    {
        return [
            'abbreviation' => $version->abbreviation,
        ];
    }

    /**
     * Transform an array of dex Pokémon objects into a renderable data array.
     *
     * @param DexPokemon[] $dexPokemons
     */
    public function formatDexPokemon(array $dexPokemons): array
    {
        $pokemon = [];

        foreach ($dexPokemons as $dexPokemon) {
            $pokemon[] = $dexPokemon->asArray;
        }

        return $pokemon;
    }

    /**
     * Transform an array of dex type objects into a renderable data array.
     *
     * @param DexType[] $dexTypes
     */
    public function formatDexTypes(array $dexTypes): array
    {
        $types = [];

        foreach ($dexTypes as $dexType) {
            $types[] = $dexType->asArray;
        }

        return $types;
    }

    /**
     * Transform a dex category object into a renderable data array.
     */
    public function formatDexCategories(array $dexCategories): array
    {
        $categories = [];

        foreach ($dexCategories as $dexCategory) {
            $categories[] = $dexCategory->asArray;
        }

        return $categories;
    }

    /**
     * Transform an array of dex Pokémon ability objects into a renderable data array.
     *
     * @param DexPokemonAbility[] $dexPokemonAbilities
     */
    public function formatDexPokemonAbilities(array $dexPokemonAbilities): array
    {
        $abilities = [];

        foreach ($dexPokemonAbilities as $dexPokemonAbility) {
            $abilities[] = $dexPokemonAbility->asArray;
        }

        return $abilities;
    }

    /**
     * Transform an array of dex egg group objects into a renderable data array.
     *
     * @param DexEggGroup[] $dexEggGroups
     */
    public function formatDexEggGroups(array $dexEggGroups): array
    {
        $eggGroups = [];

        foreach ($dexEggGroups as $dexEggGroup) {
            $eggGroups[] = $dexEggGroup->asArray;
        }

        return $eggGroups;
    }

    /**
     * Transform an array of dex move objects into a renderable data array.
     *
     * @param DexMove[] $dexMoves
     */
    public function formatDexMoves(array $dexMoves): array
    {
        $moves = [];

        foreach ($dexMoves as $dexMove) {
            $moves[] = $dexMove->asArray;
        }

        return $moves;
    }

    /**
     * Transform an array of IV calculator Pokémon objects into a renderable data array.
     *
     * @param IvCalculatorPokemon[] $ivCalculatorPokemons
     */
    public function formatIvCalculatorPokemons(array $ivCalculatorPokemons): array
    {
        $pokemon = [];

        foreach ($ivCalculatorPokemons as $ivCalculatorPokemon) {
            $pokemon[] = $this->formatIvCalculatorPokemon($ivCalculatorPokemon);
        }

        return $pokemon;
    }

    /**
     * Transform an IV calculator Pokémon object into a renderable data array.
     */
    private function formatIvCalculatorPokemon(IvCalculatorPokemon $ivCalculatorPokemon): array
    {
        return [
            'identifier' => $ivCalculatorPokemon->getIdentifier(),
            'name' => $ivCalculatorPokemon->getName(),
            'sprite' => $ivCalculatorPokemon->getSprite(),
            'types' => $this->formatDexTypes($ivCalculatorPokemon->getTypes()),
            'baseStats' => $ivCalculatorPokemon->getBaseStats(),
            'bst' => $ivCalculatorPokemon->getBst(),
        ];
    }
}
