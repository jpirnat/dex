<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models\AdvancedMoveSearch;

use Jp\Dex\Domain\Categories\DexCategoryRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Moves\Flags\MoveFlagRepositoryInterface;
use Jp\Dex\Domain\Pokemon\DexPokemonRepositoryInterface;
use Jp\Dex\Domain\Types\DexTypeRepositoryInterface;
use Jp\Dex\Domain\Versions\GenerationId;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;

final class AdvancedMoveSearchIndexModel
{
    private(set) string $redirect = '';
    private(set) array $breadcrumbs = [];
    private(set) array $versionGroups = [];
    private(set) array $versionGroup = [];
    private(set) array $types = [];
    private(set) array $categories = [];
    private(set) array $flags = [];
    private(set) array $pokemons = [];

    public function __construct(
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly DexTypeRepositoryInterface $dexTypeRepository,
        private readonly DexCategoryRepositoryInterface $dexCategoryRepository,
        private readonly MoveFlagRepositoryInterface $flagRepository,
        private readonly DexPokemonRepositoryInterface $dexPokemonRepository,
    ) {}

    /**
     * Set data for the advanced move search page.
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
        $this->categories = [];
        $this->flags = [];
        $this->pokemons = [];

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
            'url' => "/dex/$versionGroup->identifier/moves",
            'text' => 'Moves',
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
            'hasMoveDescriptions' => $versionGroup->id->hasMoveDescriptions(),
        ];

        $dexTypes = $this->dexTypeRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($dexTypes as $dexType) {
            $this->types[] = $dexType->asArray;
        }
        $dexCategories = $this->dexCategoryRepository->getByLanguage(
            $languageId,
        );
        foreach ($dexCategories as $dexCategory) {
            $this->categories[] = $dexCategory->asArray;
        }

        $flags = $this->flagRepository->getByVersionGroupPlural(
            $versionGroup->id,
            $languageId,
        );
        foreach ($flags as $flag) {
            $this->flags[] = [
                'identifier' => $flag->identifier,
                'name' => $flag->name,
                'description' => strip_tags($flag->description),
            ];
        }

        $pokemons = $this->dexPokemonRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );
        foreach ($pokemons as $pokemon) {
            $this->pokemons[] = [
                'identifier' => $pokemon->identifier,
                'name' => $pokemon->name,
            ];
        }
        usort($this->pokemons, function (array $a, array $b): int {
            return $a['name'] <=> $b['name'];
        });
    }
}
