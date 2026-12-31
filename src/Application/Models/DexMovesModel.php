<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Moves\Flags\MoveFlagRepositoryInterface;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexMovesModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $moves = [];
    private(set) array $flags = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
        private readonly MoveFlagRepositoryInterface $flagRepository,
    ) {}

    /**
     * Set data for the dex moves page.
     */
    public function setData(
        string $vgIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->moves = [];
        $this->flags = [];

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
            'text' => 'Moves',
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
            'hasMoveDescriptions' => $versionGroup->id->hasMoveDescriptions(),
        ];

        $dexMoves = $this->dexMoveRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($dexMoves as $dexMove) {
            $this->moves[] = $dexMove->toArray;
        }

        $flags = $this->flagRepository->getByVersionGroupPlural(
            $versionGroup->id,
            $languageId,
        );
        foreach ($flags as $flag) {
            $this->flags[] = [
                'identifier' => $flag->identifier,
                'name' => $flag->name,
                'description' => $flag->description,
            ];
        }
    }
}
