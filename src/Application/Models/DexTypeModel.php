<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Types\DexTypeRepositoryInterface;
use Jp\Dex\Domain\Types\TypeMatchupRepositoryInterface;
use Jp\Dex\Domain\Types\TypeNotFoundException;
use Jp\Dex\Domain\Types\TypeRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexTypeModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $type = [];
    private(set) array $types = [];

    /** @var float[] $damageDealt */
    private(set) array $damageDealt = [];

    /** @var float[] $damageTaken */
    private(set) array $damageTaken = [];

    private(set) array $pokemon = [];
    private(set) array $stats = [];
    private(set) array $moves = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly TypeRepositoryInterface $typeRepository,
        private readonly DexTypeRepositoryInterface $dexTypeRepository,
        private readonly TypeMatchupRepositoryInterface $typeMatchupRepository,
        private readonly DexStatRepositoryInterface $dexStatRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
    ) {}

    /**
     * Set data for the dex type page.
     */
    public function setData(
        string $vgIdentifier,
        string $typeIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = 'Porydex - Types';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->type = [];
        $this->types = [];
        $this->damageDealt = [];
        $this->damageTaken = [];
        $this->pokemon = [];
        $this->stats = [];
        $this->moves = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $type = $this->typeRepository->getByIdentifier($typeIdentifier);
        } catch (TypeNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/types";
            return;
        }

        $dexType = $this->dexTypeRepository->getById(
            $type->id,
            $languageId,
        );

        $this->title = "Porydex - Types - $dexType->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/types",
            'text' => 'Types',
        ], [
            'text' => $dexType->name,
        ]];

        $versionGroups = $this->vgRepository->getWithType($type->id);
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
            'hasMoveDescriptions' => $versionGroup->id->hasMoveDescriptions(),
        ];

        $this->type = [
            'identifier' => $dexType->identifier,
            'name' => $dexType->name,
        ];

        // Get the type matchups.
        $dexTypes = $this->dexTypeRepository->getMainByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($dexTypes as $dexType) {
            $this->types[] = $dexType->asArray;
        }

        $this->damageDealt = [];
        $this->damageTaken = [];
        $attackingMatchups = $this->typeMatchupRepository->getByAttackingType(
            $versionGroup->generationId,
            $type->id,
        );
        $defendingMatchups = $this->typeMatchupRepository->getByDefendingType(
            $versionGroup->generationId,
            $type->id,
        );
        foreach ($attackingMatchups as $matchup) {
            $defendingTypeIdentifier = $matchup->defendingTypeIdentifier;
            $this->damageDealt[$defendingTypeIdentifier] = $matchup->multiplier;
        }
        foreach ($defendingMatchups as $matchup) {
            $attackingTypeIdentifier = $matchup->attackingTypeIdentifier;
            $this->damageTaken[$attackingTypeIdentifier] = $matchup->multiplier;
        }

        // Get Pokémon with this type.
        $dexPokemons = $this->dexPokemonRepository->getByType(
            $versionGroup->id,
            $type->id,
            $languageId,
        );
        foreach ($dexPokemons as $dexPokemon) {
            $this->pokemon[] = $dexPokemon->asArray;
        }

        $this->stats = $this->dexStatRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );

        // Get moves with this type.
        $dexMoves = $this->dexMoveRepository->getByType(
            $versionGroup->id,
            $type->id,
            $languageId,
        );
        foreach ($dexMoves as $dexMove) {
            $this->moves[] = $dexMove->asArray;
        }
    }
}
