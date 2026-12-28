<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Abilities\AbilityDescriptionRepositoryInterface;
use Jp\Dex\Domain\Abilities\AbilityId;
use Jp\Dex\Domain\Abilities\AbilityNameRepositoryInterface;
use Jp\Dex\Domain\Abilities\AbilityNotFoundException;
use Jp\Dex\Domain\Abilities\AbilityRepositoryInterface;
use Jp\Dex\Domain\Abilities\Flags\AbilityFlagRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexAbilityModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $ability = [];
    private(set) array $flags = [];
    private(set) array $stats = [];
    private(set) array $pokemon = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly AbilityRepositoryInterface $abilityRepository,
        private readonly AbilityNameRepositoryInterface $abilityNameRepository,
        private readonly AbilityDescriptionRepositoryInterface $abilityDescriptionRepository,
        private readonly AbilityFlagRepositoryInterface $flagRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
    ) {}

    /**
     * Set data for the dex ability page.
     */
    public function setData(
        string $vgIdentifier,
        string $abilityIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = 'Porydex - Abilities';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->ability = [];
        $this->flags = [];
        $this->stats = [];
        $this->pokemon = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $ability = $this->abilityRepository->getByIdentifier($abilityIdentifier);
        } catch (AbilityNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/abilities";
            return;
        }

        $abilityName = $this->abilityNameRepository->getByLanguageAndAbility(
            $languageId,
            $ability->id,
        );

        $abilityDescription = $this->abilityDescriptionRepository->getByAbility(
            $versionGroup->id,
            $languageId,
            $ability->id,
        );

        $this->title = "Porydex - Abilities - $abilityName->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/abilities",
            'text' => 'Abilities',
        ], [
            'text' => $abilityName->name,
        ]];

        $versionGroups = $this->vgRepository->getWithAbility($ability->id);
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

        $this->ability = [
            'identifier' => $ability->identifier,
            'name' => $abilityName->name,
            'description' => $abilityDescription->description,
        ];

        $this->setFlags($versionGroup->id, $ability->id, $languageId);

        $this->stats = $this->dexStatRepository->getByVersionGroup($versionGroup->id, $languageId);

        $dexPokemons = $this->dexPokemonRepository->getWithAbility(
            $versionGroup->id,
            $ability->id,
            $languageId,
        );
        foreach ($dexPokemons as $dexPokemon) {
            $this->pokemon[] = $dexPokemon->asArray;
        }
    }

    private function setFlags(
        VersionGroupId $versionGroupId,
        AbilityId $abilityId,
        LanguageId $languageId,
    ): void {
        $this->flags = [];

        $allFlags = $this->flagRepository->getByVersionGroupSingular(
            $versionGroupId,
            $languageId,
        );
        $abilityFlagIds = $this->flagRepository->getByAbility(
            $versionGroupId,
            $abilityId,
        );

        foreach ($allFlags as $flagId => $flag) {
            $has = isset($abilityFlagIds[$flagId]); // Does the ability have this flag?

            $this->flags[] = [
                'identifier' => $flag->identifier,
                'name' => $flag->name,
                'description' => $flag->description,
                'has' => $has,
            ];
        }
    }
}
