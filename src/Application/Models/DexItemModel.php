<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use Jp\Dex\Domain\Evolutions\EvolutionRepositoryInterface;
use Jp\Dex\Domain\Items\DexItemNotFoundException;
use Jp\Dex\Domain\Items\DexItemRepositoryInterface;
use Jp\Dex\Domain\Items\ItemNotFoundException;
use Jp\Dex\Domain\Items\ItemRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class DexItemModel
{
    private(set) string $redirect = '';
    private(set) string $title = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $item = [];
    private(set) array $evolutions = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly ItemRepositoryInterface $itemRepository,
        private readonly DexItemRepositoryInterface $dexItemRepository,
        private readonly EvolutionRepositoryInterface $evolutionRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
    ) {}

    /**
     * Set data for the dex items page.
     */
    public function setData(
        string $vgIdentifier,
        string $itemIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = 'Porydex - Items';
        $this->breadcrumbs = [];
        $this->versionGroups = [];
        $this->versionGroup = [];
        $this->item = [];
        $this->evolutions = [];

        try {
            $versionGroup = $this->vgRepository->getByIdentifier($vgIdentifier);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/';
            return;
        }

        try {
            $item = $this->itemRepository->getByIdentifier($itemIdentifier);
        } catch (ItemNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/items";
            return;
        }

        try {
            $dexItem = $this->dexItemRepository->getById(
                $versionGroup->id,
                $item->id,
                $languageId,
            );
        } catch (DexItemNotFoundException) {
            $this->redirect = "/dex/$versionGroup->identifier/items";
            return;
        }

        $this->title = "Porydex - Items - $dexItem->name";
        $this->breadcrumbs = [[
            'url' => "/dex/$versionGroup->identifier",
            'text' => 'Dex',
        ], [
            'url' => "/dex/$versionGroup->identifier/items",
            'text' => 'Items',
        ], [
            'text' => $dexItem->name,
        ]];

        $versionGroups = $this->vgRepository->getWithItem($item->id);
        foreach ($versionGroups as $vg) {
            $this->versionGroups[] = [
                'identifier' => $vg->identifier,
                'name' => $vg->abbreviation,
            ];
        }

        $this->versionGroup = [
            'id' => $versionGroup->id->value,
            'identifier' => $versionGroup->identifier,
        ];

        $this->item = $dexItem->toArray;

        $evolutions = $this->evolutionRepository->getByItem(
            $versionGroup->id,
            $item->id,
        );
        foreach ($evolutions as $evolution) {
            $dexPokemon = $this->dexPokemonRepository->getById(
                $versionGroup->id,
                $evolution->evoFromId,
                $languageId,
            );

            $this->evolutions[] = [
                'icon' => $dexPokemon->icon,
                'identifier' => $dexPokemon->identifier,
                'name' => $dexPokemon->name,
            ];
        }
    }
}
