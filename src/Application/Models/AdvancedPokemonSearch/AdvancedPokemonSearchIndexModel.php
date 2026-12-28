<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\AdvancedPokemonSearch;

use Jp\Dex\Domain\Abilities\DexAbilityRepositoryInterface;
use Jp\Dex\Domain\EggGroups\DexEggGroupRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Pokemon\GenderRatio;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Types\DexTypeRepositoryInterface;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class AdvancedPokemonSearchIndexModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $types = [];
    private(set) array $abilities = [];
    private(set) array $eggGroups = [];
    private(set) array $genderRatios = [];
    private(set) array $moves = [];
    private(set) array $stats = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexTypeRepositoryInterface $dexTypeRepository,
        private readonly DexAbilityRepositoryInterface $dexAbilityRepository,
        private readonly DexEggGroupRepositoryInterface $dexEggGroupRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
    ) {}

    /**
     * Set data for the advanced Pokémon search page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->types = [];
        $this->abilities = [];
        $this->eggGroups = [];
        $this->genderRatios = [];
        $this->moves = [];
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
            'url' => "/dex/$versionGroup->identifier/pokemon",
            'text' => 'Pokemon',
        ], [
            'text' => 'Advanced Search',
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
            'hasTransferMoves' => $versionGroup->hasTransferMoves,
            'hasAbilities' => $versionGroup->hasAbilities,
            'hasBreeding' => $versionGroup->hasBreeding,
            'hasEvYields' => $versionGroup->hasEvYields,
            'hasEvBasedStats' => $versionGroup->hasEvBasedStats,
        ];

        $types = $this->dexTypeRepository->getMainByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($types as $type) {
            $this->types[] = [
                'identifier' => $type->identifier,
                'name' => $type->name,
            ];
        }

        $abilities = $this->dexAbilityRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($abilities as $ability) {
            $this->abilities[] = [
                'identifier' => $ability['identifier'],
                'name' => $ability['name'],
            ];
        }

        $eggGroups = $this->dexEggGroupRepository->getAll($languageId);
        foreach ($eggGroups as $eggGroup) {
            $this->eggGroups[] = [
                'identifier' => $eggGroup->identifier,
                'name' => $eggGroup->name,
            ];
        }

        $genderRatios = GenderRatio::getAll();
        foreach ($genderRatios as $genderRatio) {
            $this->genderRatios[] = [
                'value' => $genderRatio->value,
                'description' => $genderRatio->description,
            ];
        }

        $moves = $this->dexMoveRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($moves as $move) {
            $this->moves[] = [
                'identifier' => $move->identifier,
                'name' => $move->name,
            ];
        }

        $this->stats = $this->dexStatRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
    }
}
