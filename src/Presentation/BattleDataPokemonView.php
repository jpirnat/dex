<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataPokemon\BattleDataPokemonModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataPokemonView
{
    public function __construct(
        private BattleDataPokemonModel $model,
        private IntlFormatterFactory $formatterFactory,
        private MonthControlFormatter $monthControlFormatter,
        private DexFormatter $dexFormatter,
    ) {}

    /**
     * Get data for the battle data Pokémon page.
     */
    public function getData(): ResponseInterface
    {
        $month = $this->model->month;
        $format = $this->model->format;
        $rating = $this->model->rating;
        $pokemon = $this->model->pokemon;

        $formatter = $this->formatterFactory->createFor(
            $this->model->languageId
        );

        // Get the previous month and the next month.
        $dateModel = $this->model->dateModel;
        $prevMonth = $dateModel->prevMonth;
        $thisMonth = $dateModel->thisMonth;
        $nextMonth = $dateModel->nextMonth;
        $prevMonth = $this->monthControlFormatter->format($prevMonth, $formatter);
        $thisMonth = $this->monthControlFormatter->format($thisMonth, $formatter);
        $nextMonth = $this->monthControlFormatter->format($nextMonth, $formatter);

        $months = [];
        $allMonths = $this->model->months;
        foreach ($allMonths as $m) {
            $months[] = $this->monthControlFormatter->format($m, $formatter);
        }

        $prevRank = $this->model->prevRank;
        $thisRank = $this->model->thisRank;
        $nextRank = $this->model->nextRank;

        $movesetPokemon = $this->model->movesetPokemon;
        $movesetRatedPokemon = $this->model->movesetRatedPokemon;

        $rawCount = $movesetPokemon?->rawCount;
        $averageWeight = $movesetRatedPokemon?->averageWeight;
        $viabilityCeiling = $movesetPokemon?->viabilityCeiling;

        // Get miscellaneous Pokémon data.
        $pokemonModel = $this->model->pokemonModel;
        $dexPokemon = $pokemonModel->pokemon;
        $stats = $pokemonModel->stats;
        $versionGroup = $this->model->versionGroup;

        // Get abilities.
        $abilities = [];
        foreach ($this->model->abilities as $ability) {
            $abilities[] = $ability->toArray($formatter);
        }

        // Get items.
        $items = [];
        foreach ($this->model->items as $item) {
            $items[] = $item->toArray($formatter);
        }

        // Get spreads and sort by percent.
        $spreadModel = $this->model->spreadModel;
        $spreads = $spreadModel->spreads;
        foreach ($spreads as $i => $spread) {
            $percent = $formatter->formatPercent($spread['percent']);
            $spreads[$i]['percent'] = $percent;
        }

        // Get moves.
        $moves = [];
        foreach ($this->model->moves as $move) {
            $moves[] = $move->toArray($formatter, $versionGroup->id);
        }

        // Get Tera types.
        $teraTypes = [];
        foreach ($this->model->teraTypes as $teraType) {
            $teraTypes[] = $teraType->toArray($formatter);
        }

        // Get teammates.
        $teammates = [];
        foreach ($this->model->teammates as $teammate) {
            $teammates[] = $teammate->toArray($formatter);
        }

        // Get counters.
        $counters = [];
        foreach ($this->model->counters as $counter) {
            $counters[] = $counter->toArray($formatter);
        }

        // Navigation breadcrumbs.
        $formatIdentifier = $format->identifier;
        $breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ], [
            'url' => "/battle-data/$month",
            'text' => $thisMonth['name'],
        ], [
            'url' => "/battle-data/$month/$formatIdentifier/$rating",
            'text' => $format->name,
        ], [
            'text' => $dexPokemon->name,
        ]];

        return new JsonResponse(['data' => [
            'title' => 'Porydex - Battle Data - ' . $thisMonth['name'] . ' '
                . $format->name . ' - ' . $dexPokemon->name,

            'format' => [
                'identifier' => $format->identifier,
                'smogonGenerationIdentifier' => $format->smogonGenerationIdentifier,
                'smogonFormatIdentifier' => $format->smogonFormatIdentifier,
                'fieldSize' => $format->fieldSize,
            ],
            'rating' => $rating,
            'pokemon' => [
                'identifier' => $dexPokemon->identifier,
                'name' => $dexPokemon->name,
                'sprite' => $dexPokemon->sprite,
                'types' => $this->dexFormatter->formatDexTypes($dexPokemon->types),
                'baseStats' => $dexPokemon->baseStats,
                'bst' => $dexPokemon->bst,
                'smogonDexIdentifier' => $pokemon->smogonDexIdentifier,
            ],
            'stats' => $stats,

            'breadcrumbs' => $breadcrumbs,
            'prevMonth' => $prevMonth,
            'thisMonth' => $thisMonth,
            'nextMonth' => $nextMonth,
            'ratings' => $this->model->ratings,
            'prevRank' => $prevRank,
            'thisRank' => $thisRank,
            'nextRank' => $nextRank,

            'versionGroup' => [
                'identifier' => $versionGroup->identifier,
            ],
            'rawCount' => $rawCount,
            'averageWeight' => $averageWeight,
            'viabilityCeiling' => $viabilityCeiling,

            // The main data.
            'showAbilities' => $versionGroup->hasAbilities,
            'showItems' => $versionGroup->id->hasHeldItems(),
            'showTeraTypes' => $versionGroup->id->hasTeraTypes(),
            'abilities' => $abilities,
            'items' => $items,
            'spreads' => $spreads,
            'moves' => $moves,
            'teraTypes' => $teraTypes,
            'teammates' => $teammates,
            'counters' => $counters,

            'months' => $months,
        ]]);
    }
}
