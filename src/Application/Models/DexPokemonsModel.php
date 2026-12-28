<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexPokemonsModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $pokemon = [];
    private(set) array $stats = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
    ) {}

    /**
     * Set data for the dex Pokémons page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->pokemon = [];
        $this->stats = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'text' => 'Pokémon',
        ]];

        $versionGroups = $this->vgRepository->getSinceGeneration(new GenerationId(1));
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
            'hasAbilities' => $versionGroup->hasAbilities,
            'hasBreeding' => $versionGroup->hasBreeding,
            'hasEvYields' => $versionGroup->hasEvYields,
            'hasEvBasedStats' => $versionGroup->hasEvBasedStats,
        ];

        $dexPokemons = $this->dexPokemonRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($dexPokemons as $dexPokemon) {
            $this->pokemon[] = $dexPokemon->asArray;
        }

        $this->stats = $this->dexStatRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
    }
}
