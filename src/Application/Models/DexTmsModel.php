<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Items\DexItemRepositoryInterface;
use Jp\Dex\Domain\Items\TmRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\DexMoveRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexTmsModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $machines = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly TmRepositoryInterface $tmRepository,
        private readonly DexItemRepositoryInterface $dexItemRepository,
        private readonly DexMoveRepositoryInterface $dexMoveRepository,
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
        $this->machines = [];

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
            'text' => 'TMs',
        ]];

        $versionGroups = $this->vgRepository->getWithTms();
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
            'hasItemIcons' => $versionGroup->id->hasItemIcons(),
            'hasMoveDescriptions' => $versionGroup->id->hasMoveDescriptions(),
        ];

        $machines = $this->tmRepository->getByVersionGroup($versionGroup->id);
        $items = $this->dexItemRepository->getTmsByVg(
            $versionGroup->id,
            $languageId,
        );
        $moves = $this->dexMoveRepository->getTmsByVg(
            $versionGroup->id,
            $languageId,
        );

        foreach ($machines as $machine) {
            $itemId = $machine->itemId->value;
            $moveId = $machine->moveId->value;

            if (!isset($items[$itemId])) {
                // This is probably TM95 in BW, which is unavailable.
                continue;
            }

            $item = $items[$itemId];
            $move = $moves[$moveId];

            $this->machines[] = [
                'item' => [
                    'icon' => $item->icon,
                    'identifier' => $item->identifier,
                    'name' => $item->name,
                    'description' => $item->description,
                ],
                'move' => [
                    'identifier' => $move->identifier,
                    'name' => $move->name,
                    'type' => [
                        'identifier' => $move->type->identifier,
                        'name' => $move->type->name,
                        'icon' => $move->type->icon,
                    ],
                    'category' => [
                        'identifier' => $move->category->identifier,
                        'icon' => $move->category->icon,
                        'name' => $move->category->name,
                    ],
                    'pp' => $move->pp,
                    'power' => $move->power,
                    'accuracy' => $move->accuracy,
                    'description' => str_replace("\n", ' ', $move->description),
                ],
            ];
        }
    }
}
