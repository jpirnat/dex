<?php
declare(strict_types=1);

namespace Jp\Dex\Application\Models;

use DateTimeImmutable;
use Jp\Dex\Application\Models\BattleDataAveragedPokemon\AbilityModel;
use Jp\Dex\Application\Models\BattleDataAveragedPokemon\ItemModel;
use Jp\Dex\Application\Models\BattleDataAveragedPokemon\MoveModel;
use Jp\Dex\Domain\BattleData\Usage\RatingQueriesInterface;
use Jp\Dex\Domain\Formats\FormatNotFoundException;
use Jp\Dex\Domain\Formats\FormatRepositoryInterface;
use Jp\Dex\Domain\Languages\LanguageId;
use Jp\Dex\Domain\Pokemon\ExpandedDexPokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\PokemonNotFoundException;
use Jp\Dex\Domain\Pokemon\PokemonRepositoryInterface;
use Jp\Dex\Domain\Pokemon\VgPokemonNotFoundException;
use Jp\Dex\Domain\Stats\DexStatRepositoryInterface;
use Jp\Dex\Domain\Types\DexType;
use Jp\Dex\Domain\Versions\VersionGroupNotFoundException;
use Jp\Dex\Domain\Versions\VersionGroupRepositoryInterface;
use Jp\Dex\Presentation\IntlFormatterFactory;
use Jp\Dex\Presentation\MonthControlFormatter;

final class AveragedPokemonModel
{
    private(set) string $redirect = '';

    private(set) string $title = '';
    private(set) array $format = [];
    private(set) array $versionGroup = [];
    private(set) array $breadcrumbs = [];
    /** @var int[] $ratings */
    private(set) array $ratings = [];
    private(set) int $rating = 0;
    private(set) array $startMonth = [];
    private(set) array $endMonth = [];

    private(set) array $pokemon = [];
    private(set) array $stats = [];
    private(set) array $abilities = [];
    private(set) array $items = [];
    private(set) array $moves = [];

    public function __construct(
        private readonly FormatRepositoryInterface $formatRepository,
        private readonly VersionGroupRepositoryInterface $vgRepository,
        private readonly PokemonRepositoryInterface $pokemonRepository,
        private readonly ExpandedDexPokemonRepositoryInterface $expandedDexPokemonRepository,
        private readonly IntlFormatterFactory $formatterFactory,
        private readonly MonthControlFormatter $monthFormatter,
        private readonly RatingQueriesInterface $ratingQueries,
        private readonly DexStatRepositoryInterface $dexStatRepository,
        private readonly AbilityModel $abilityModel,
        private readonly ItemModel $itemModel,
        private readonly MoveModel $moveModel,
    ) {}

    /**
     * Set individual Pokémon usage data averaged over multiple months.
     */
    public function setData(
        string $start,
        string $end,
        string $formatIdentifier,
        int $rating,
        string $pokemonIdentifier,
        LanguageId $languageId,
    ): void {
        $this->redirect = '';
        $this->title = '';
        $this->format = [];
        $this->versionGroup = [];
        $this->breadcrumbs = [];
        $this->ratings = [];
        $this->rating = 0;
        $this->startMonth = [];
        $this->endMonth = [];

        $this->pokemon = [];
        $this->stats = [];
        $this->abilities = [];
        $this->items = [];
        $this->moves = [];

        try {
            $format = $this->formatRepository->getByIdentifier(
                $formatIdentifier,
                $languageId,
            );
        } catch (FormatNotFoundException) {
            $this->redirect = '/battle-data';
            return;
        }

        try {
            $versionGroup = $this->vgRepository->getById($format->versionGroupId);
        } catch (VersionGroupNotFoundException) {
            $this->redirect = '/battle-data';
            return; // This shouldn't happen.
        }

        try {
            $pokemon = $this->pokemonRepository->getByIdentifier($pokemonIdentifier);
        } catch (PokemonNotFoundException) {
            $this->redirect = '/battle-data';
            return;
        }

        try {
            $expandedDexPokemon = $this->expandedDexPokemonRepository->getById(
                $format->versionGroupId,
                $pokemon->id,
                $languageId,
            );
        } catch (VgPokemonNotFoundException) {
            $this->redirect = '/battle-data';
            return;
        }

        $startMonth = new DateTimeImmutable("$start-01");
        $endMonth = new DateTimeImmutable("$end-01");

        $formatter = $this->formatterFactory->createFor($languageId);
        $this->startMonth = $this->monthFormatter->format($startMonth, $formatter);
        $this->endMonth = $this->monthFormatter->format($endMonth,   $formatter);

        $this->title = 'Porydex - Battle Data - ' . $this->startMonth['name']
            . ' through ' . $this->endMonth['name'] . ' ' . $format->name .
            ' - ' . $expandedDexPokemon->name;

        $this->format = [
            'identifier' => $format->identifier,
            'smogonGenerationIdentifier' => $format->smogonGenerationIdentifier,
            'smogonFormatIdentifier' => $format->smogonFormatIdentifier,
            'fieldSize' => $format->fieldSize,
        ];

        $this->versionGroup = [
            'identifier' => $versionGroup->identifier,
            'hasAbilities' => $versionGroup->hasAbilities,
            'hasHeldItems' => $versionGroup->id->hasHeldItems(),
        ];

        $this->breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ], [
            'text' => 'Formats',
        ], [
            'url' => "/battle-data/$start-to-$end/$format->identifier/$rating",
            'text' => $format->name,
        ], [
            'text' => $expandedDexPokemon->name,
        ]];

        $this->ratings = $this->ratingQueries->getByMonthsAndFormat(
            $startMonth,
            $endMonth,
            $format->id,
        );
        $this->rating = $rating;

        $this->pokemon = [
            'identifier' => $expandedDexPokemon->identifier,
            'name' => $expandedDexPokemon->name,
            'sprite' => $expandedDexPokemon->sprite,
            'types' => DexType::toArray($expandedDexPokemon->types),
            'baseStats' => $expandedDexPokemon->baseStats,
            'bst' => $expandedDexPokemon->bst,
            'smogonDexIdentifier' => $pokemon->smogonDexIdentifier,
        ];

        $this->stats = $this->dexStatRepository->getByVersionGroup(
            $versionGroup->id,
            $languageId,
        );

        // Get ability data.
        $this->abilities = $this->abilityModel->setData(
            $startMonth,
            $endMonth,
            $format,
            $rating,
            $pokemon->id,
            $languageId,
            $formatter,
        );

        // Get item data.
        $this->items = $this->itemModel->setData(
            $startMonth,
            $endMonth,
            $format,
            $rating,
            $pokemon->id,
            $languageId,
            $formatter,
        );

        // Get move data.
        $this->moves = $this->moveModel->setData(
            $startMonth,
            $endMonth,
            $format,
            $rating,
            $pokemon->id,
            $languageId,
            $formatter,
        );
    }
}
