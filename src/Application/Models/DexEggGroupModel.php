<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\EggGroups\DexEggGroupRepositoryInterface;
use Jp\Dex\Domain\EggGroups\EggGroupNotFoundException;
use Jp\Dex\Domain\EggGroups\EggGroupRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexEggGroupModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $eggGroup = [];
    private(set) array $stats = [];
    private(set) array $pokemon = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly EggGroupRepositoryInterface $eggGroupRepository,
        private readonly DexEggGroupRepositoryInterface $dexEggGroupRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
    ) {}

    /**
     * Set data for the dex egg group page.
     */
    public function setData(
        string $vgIdentifier,
        string $eggGroupIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = 'Porydex - Egg Groups';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->eggGroup = [];
        $this->stats = [];
        $this->pokemon = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $eggGroup = $this->eggGroupRepository->getByIdentifier($eggGroupIdentifier);
        } catch (EggGroupNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/egg-groups";
            return;
        }

        $dexEggGroup = $this->dexEggGroupRepository->getById(
            $eggGroup->id,
            $languageId,
        );

        $this->title = "Porydex - Egg Groups - $dexEggGroup->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/egg-groups",
            'text' => 'Egg Groups',
        ], [
            'text' => $dexEggGroup->name,
        ]];

        $versionGroups = $this->vgRepository->getWithBreeding();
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

        $this->eggGroup = [
            'identifier' => $dexEggGroup->identifier,
            'name' => $dexEggGroup->name,
        ];

        $this->stats = $this->dexStatRepository->getByVersionGroup($versionGroup->id, $languageId);

        $dexPokemons = $this->dexPokemonRepository->getInEggGroup(
            $versionGroup->id,
            $eggGroup->id,
            $languageId,
        );
        foreach ($dexPokemons as $dexPokemon) {
            $this->pokemon[] = $dexPokemon->asArray;
        }
    }
}
