<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Moves\Flags\MoveFlagNotFoundException;
use Jp\Dex\Domain\Moves\Flags\MoveFlagRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexMoveFlagModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $flag = [];
    private(set) array $moves = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly MoveFlagRepositoryInterface $flagRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
    ) {}

    /**
     * Set data for the dex move flag page.
     */
    public function setData(
        string $vgIdentifier,
        string $moveFlagIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->flag = [];
        $this->moves = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $flag = $this->flagRepository->getByIdentifier($moveFlagIdentifier);
        } catch (MoveFlagNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/moves";
            return;
        }

        $dexFlag = $this->flagRepository->getByIdPlural(
            $versionGroup->id,
            $flag->id,
            $languageId,
        );

        $this->title = "Porydex - Move Flags - $dexFlag->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/moves",
            'text' => 'Moves',
        ], [
            'url' => "/dex/$versionGroup->identifier/moves#flags",
            'text' => 'Flags',
        ], [
            'text' => $dexFlag->name,
        ]];

        $versionGroups = $this->vgRepository->getWithMoveFlag($flag->id);
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
            'hasMoveDescriptions' => $versionGroup->id->hasMoveDescriptions(),
        ];

        $this->flag = [
            'identifier' => $dexFlag->identifier,
            'name' => $dexFlag->name,
            'description' => $dexFlag->description,
        ];

        $dexMoves = $this->dexMoveRepository->getByVgAndFlag(
            $versionGroup->id,
            $flag->id,
            $languageId,
        );
        foreach ($dexMoves as $dexMove) {
            $this->moves[] = $dexMove->toArray;
        }
    }
}
