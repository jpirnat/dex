<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\DexMove;

use Jp\Dex\Domain\Categories\CategoryId;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveNotFoundException;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Moves\Flags\MoveFlagRepositoryInterface;
use Jp\Dex\Domain\Moves\Inflictions\InflictionId;
use Jp\Dex\Domain\Moves\MoveId;
use Jp\Dex\Domain\Moves\MoveNotFoundException;
use Jp\Dex\Domain\Moves\MoveRepositoryInterface;
use Jp\Dex\Domain\Moves\MoveType;
use Jp\Dex\Domain\Moves\VgMoveNotFoundException;
use Jp\Dex\Domain\Moves\VgMoveRepositoryInterface;
use Jp\Dex\Domain\Types\DexType;
use Jp\Dex\Domain\Types\DexTypeRepositoryInterface;
use Jp\Dex\Domain\Types\TypeId;
use Jp\Dex\Domain\Types\TypeIdentifier;
use Jp\Dex\Domain\Types\TypeMatchupRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroup;
use Jp\Dex\Domain\Versions\VersionGroupId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexMoveModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $move = [];
    private(set) array $detailedData = [];
    private(set) array $statChanges = [];
    private(set) array $types = [];

    /** @var float[] $damageDealt */
    private(set) array $damageDealt = [];

    private(set) array $flags = [];


    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly MoveRepositoryInterface $moveRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
        private readonly VgMoveRepositoryInterface $vgMoveRepository,
        private readonly DexTypeRepositoryInterface $dexTypeRepository,
        private readonly TypeMatchupRepositoryInterface $typeMatchupRepository,
        private readonly MoveFlagRepositoryInterface $flagRepository,
        private(set) readonly DexMovePokemonModel $dexMovePokemonModel,
    ) {}


    /**
     * Set data for the dex move page.
     */
    public function setData(
        string $vgIdentifier,
        string $moveIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = 'Porydex - Moves';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->move = [];
        $this->detailedData = [];
        $this->statChanges = [];
        $this->types = [];
        $this->damageDealt = [];
        $this->flags = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $move = $this->moveRepository->getByIdentifier($moveIdentifier);
        } catch (MoveNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/moves";
            return;
        }

        try {
            $dexMove = $this->dexMoveRepository->getById(
                $versionGroup->id,
                $move->id,
                $languageId,
            );
        } catch (DexMoveNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/moves";
            return;
        }

        $this->title = "Porydex - Moves - $dexMove->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/moves",
            'text' => 'Moves',
        ], [
            'text' => $dexMove->name,
        ]];


        $versionGroups = $this->vgRepository->getWithMove($move->id);
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'id' => $versionGroup->id->value,
            'identifier' => $versionGroup->identifier,
            'generationId' => $versionGroup->generationId->value,
            'hasAbilities' => $versionGroup->hasAbilities,
        ];

        $this->move = $dexMove->toArray;

        // Set the move's detailed data.
        $this->setDetailedData($versionGroup->id, $move->id, $languageId);

        if ($move->type->value === MoveType::Z_MOVE) {
            $zMoveImage = $this->vgMoveRepository->getZMoveImage($move->id, $languageId);
            $this->detailedData['zMoveImage'] = $zMoveImage;
        }

        $this->statChanges = $this->vgMoveRepository->getStatChanges(
            $versionGroup->id,
            $move->id,
            $languageId,
        );

        // Set the type matchups.
        $this->setMatchups($versionGroup, $move->id, $languageId);

        $this->setFlags($versionGroup->id, $move->id, $languageId);

        $this->dexMovePokemonModel->setData(
            $versionGroup->id,
            $move->id,
            $languageId,
        );
    }

    /**
     * Set the move's detailed data.
     */
    public function setDetailedData(
        VersionGroupId $versionGroupId,
        MoveId $moveId,
        LanguageId $languageId,
    ): void {
        try {
            $vgMove = $this->vgMoveRepository->getByVgAndMove($versionGroupId, $moveId);
        } catch (VgMoveNotFoundException) {
            return;
        }

        $infliction = null;
        if ($vgMove->inflictionId->value !== InflictionId::NONE) {
            $infliction = $this->vgMoveRepository->getInfliction(
                $vgMove->inflictionId,
                $languageId,
            );
            $infliction['percent'] = $vgMove->inflictionPercent;
        }

        $target = $this->vgMoveRepository->getTarget(
            $vgMove->targetId,
            $languageId,
        );

        $zMove = null;
        if ($vgMove->zMoveId !== null) {
            $zMove = $this->vgMoveRepository->getZMove(
                $vgMove->zMoveId,
                $languageId,
            );
            $zMove['power'] = $vgMove->zBasePower;
        }

        if ($vgMove->zPowerEffectId !== null) {
            $zPowerEffect = $this->vgMoveRepository->getZPowerEffect(
                $vgMove->zPowerEffectId,
                $languageId,
            );
            $zMove['zPowerEffect'] = $zPowerEffect;
        }

        $maxMove = null;
        if ($vgMove->maxMoveId !== null) {
            $maxMove = $this->vgMoveRepository->getMaxMove(
                $vgMove->maxMoveId,
                $languageId,
            );
            $maxMove['power'] = $vgMove->maxPower;
        }

        $this->detailedData = [
            'priority' => $vgMove->priority,
            'minHits' => $vgMove->minHits,
            'maxHits' => $vgMove->maxHits,
            'infliction' => $infliction,
            'minTurns' => $vgMove->minTurns,
            'maxTurns' => $vgMove->maxTurns,
            'critStage' => $vgMove->critStage,
            'flinchPercent' => $vgMove->flinchPercent,
            'effect' => $vgMove->effect,
            'effectPercent' => $vgMove->effectPercent,
            'recoilPercent' => $vgMove->recoilPercent,
            'healPercent' => $vgMove->healPercent,
            'target' => $target,
            'zMove' => $zMove,
            'maxMove' => $maxMove,
        ];
    }

    /**
     * Set the move's type matchups.
     */
    private function setMatchups(
        VersionGroup $versionGroup,
        MoveId $moveId,
        LanguageId $languageId,
    ): void {
        $this->types = [];
        $this->damageDealt = [];

        try {
            $vgMove = $this->vgMoveRepository->getByVgAndMove($versionGroup->id, $moveId);
        } catch (VgMoveNotFoundException) {
            return;
        }

        if ($vgMove->categoryId->value === CategoryId::STATUS) {
            // This move doesn't do damage. No matchups needed.
            return;
        }

        $dexTypes = $this->dexTypeRepository->getMainByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        $this->types = DexType::toArray($dexTypes);

        $attackingMatchups = $this->typeMatchupRepository->getByAttackingType(
            $versionGroup->generationId,
            $vgMove->typeId,
        );
        foreach ($attackingMatchups as $matchup) {
            $defendingTypeIdentifier = $matchup->defendingTypeIdentifier;
            $this->damageDealt[$defendingTypeIdentifier] = $matchup->multiplier;
        }

        if ($moveId->value === MoveId::FLYING_PRESS) {
            $attackingMatchups = $this->typeMatchupRepository->getByAttackingType(
                $versionGroup->generationId,
                new TypeId(TypeId::FLYING),
            );
            foreach ($attackingMatchups as $matchup) {
                $defendingTypeIdentifier = $matchup->defendingTypeIdentifier;
                $this->damageDealt[$defendingTypeIdentifier] *= $matchup->multiplier;
            }
        }

        if ($moveId->value === MoveId::FREEZE_DRY) {
            $this->damageDealt[TypeIdentifier::WATER] = 2;
        }

        if ($moveId->value === MoveId::THOUSAND_ARROWS) {
            $this->damageDealt[TypeIdentifier::FLYING] = 1;
        }
    }

    private function setFlags(
        VersionGroupId $versionGroupId,
        MoveId $moveId,
        LanguageId $languageId,
    ): void {
        $this->flags = [];

        $allFlags = $this->flagRepository->getByVersionGroupSingular(
            $versionGroupId,
            $languageId,
        );
        $moveFlagIds = $this->flagRepository->getByMove(
            $versionGroupId,
            $moveId,
        );

        foreach ($allFlags as $flagId => $flag) {
            $has = isset($moveFlagIds[$flagId]); // Does the move have this flag?

            $this->flags[] = [
                'identifier' => $flag->identifier,
                'name' => $flag->name,
                'description' => $flag->description,
                'has' => $has,
            ];
        }
    }
}
