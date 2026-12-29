<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataPokemon\BattleDataPokemonModel;
use Jp\Dex\Domain\Versions\VersionGroupId;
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
        $abilitiesData = $this->model->abilities;
        $abilities = [];
        foreach ($abilitiesData as $ability) {
            $abilities[] = [
                'identifier' => $ability->identifier,
                'name' => $ability->name,
                'percent' => $ability->percent,
                'percentText' => $formatter->formatPercent($ability->percent),
                'change' => $ability->change,
                'changeText' => $formatter->formatChange($ability->change),
            ];
        }

        // Get items.
        $itemsData = $this->model->items;
        $items = [];
        foreach ($itemsData as $item) {
            $items[] = [
                'icon' => $item->icon,
                'identifier' => $item->identifier,
                'name' => $item->name,
                'percent' => $item->percent,
                'percentText' => $formatter->formatPercent($item->percent),
                'change' => $item->change,
                'changeText' => $formatter->formatChange($item->change),
            ];
        }

        // Get spreads and sort by percent.
        $spreadModel = $this->model->spreadModel;
        $spreads = $spreadModel->spreads;
        foreach ($spreads as $i => $spread) {
            $percent = $formatter->formatPercent($spread['percent']);
            $spreads[$i]['percent'] = $percent;
        }

        // Get moves.
        $movesData = $this->model->moves;
        $moves = [];
        foreach ($movesData as $move) {
            $moves[] = [
                'identifier' => $move->identifier,
                'name' => $move->name,
                'percent' => $move->percent,
                'percentText' => $formatter->formatPercent($move->percent),
                'change' => $move->change,
                'changeText' => $formatter->formatChange($move->change),
                'type' => $move->type->asArray,
                'category' => $move->category->asArray,
                'pp' => $move->pp * ($versionGroup->id->value !== VersionGroupId::CHAMPIONS ? 1.6 : 1),
                'power' => $move->power,
                'accuracy' => $move->accuracy,
                'priority' => $move->priority,
                'hitsMultiplePokemon' => $move->targetId->hitsMultiplePokemon(),
            ];
        }

        // Get Tera types.
        $teraTypesData = $this->model->teraTypes;
        $teraTypes = [];
        foreach ($teraTypesData as $teraType) {
            $teraTypes[] = [
                'icon' => $teraType->icon,
                'identifier' => $teraType->identifier,
                'name' => $teraType->name,
                'percent' => $teraType->percent,
                'percentText' => $formatter->formatPercent($teraType->percent),
                'change' => $teraType->change,
                'changeText' => $formatter->formatChange($teraType->change),
            ];
        }

        // Get teammates.
        $teammatesData = $this->model->teammates;
        $teammates = [];
        foreach ($teammatesData as $teammate) {
            $teammates[] = [
                'icon' => $teammate->icon,
                'showMovesetLink' => true, // TODO
                'identifier' => $teammate->identifier,
                'name' => $teammate->name,
                'percent' => $teammate->percent,
                'percentText' => $formatter->formatPercent($teammate->percent),
            ];
        }

        // Get counters.
        $countersData = $this->model->counters;
        $counters = [];
        foreach ($countersData as $counter) {
            $counters[] = [
                'icon' => $counter->icon,
                'showMovesetLink' => true, // TODO
                'identifier' => $counter->identifier,
                'name' => $counter->name,
                'score' => $counter->score,
                'scoreText' => $formatter->formatNumber($counter->score),
                'percent' => $counter->percent,
                'percentText' => $formatter->formatPercent($counter->percent),
                'standardDeviation' => $counter->standardDeviation,
                'standardDeviationText' => $formatter->formatNumber($counter->standardDeviation),
                'percentKnockedOut' => $counter->percentKnockedOut,
                'percentKnockedOutText' => $formatter->formatPercent($counter->percentKnockedOut),
                'percentSwitchedOut' => $counter->percentSwitchedOut,
                'percentSwitchedOutText' => $formatter->formatPercent($counter->percentSwitchedOut),
            ];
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

        return new JsonResponse([
            'data' => [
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
            ]
        ]);
    }
}
