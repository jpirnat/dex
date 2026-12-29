<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataUsageModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataUsageView
{
    public function __construct(
        private BattleDataUsageModel $model,
        private IntlFormatterFactory $formatterFactory,
        private MonthControlFormatter $monthControlFormatter,
    ) {}

    /**
     * Get data for the battle data usage page.
     */
    public function getData(): ResponseInterface
    {
        $month = $this->model->month;
        $format = $this->model->format;
        $rating = $this->model->rating;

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

        // Get the Pokémon usage data.
        $pokemonData = $this->model->pokemon;
        $pokemons = [];
        foreach ($pokemonData as $pokemon) {
            $pokemons[] = [
                'rank' => $pokemon->rank,
                'icon' => $pokemon->icon,
                'identifier' => $pokemon->identifier,
                'name' => $pokemon->name,
                'usagePercent' => $pokemon->usagePercent,
                'usagePercentText' => $formatter->formatPercent($pokemon->usagePercent),
                'usageChange' => $pokemon->usageChange,
                'usageChangeText' => $formatter->formatChange($pokemon->usageChange),
                'raw' => $pokemon->raw,
                'rawText' => $formatter->formatNumber($pokemon->raw),
                'rawPercent' => $pokemon->rawPercent,
                'rawPercentText' => $formatter->formatPercent($pokemon->rawPercent),
                'real' => $pokemon->real,
                'realText' => $formatter->formatNumber($pokemon->real),
                'realPercent' => $pokemon->realPercent,
                'realPercentText' => $formatter->formatPercent($pokemon->realPercent),
                'baseSpeed' => $pokemon->baseSpeed,
            ];
        }

        // Navigation breadcrumbs.
        $breadcrumbs = [[
            'url' => '/battle-data',
            'text' => 'Battle Data',
        ], [
            'url' => "/battle-data/$month",
            'text' => $thisMonth['name'],
        ], [
            'text' => $format->name,
        ]];

        return new JsonResponse(['data' => [
            'title' => 'Porydex - Battle Data - ' . $thisMonth['name'] . ' '
                . $format->name,
            'format' => [
                'identifier' => $format->identifier,
                'name' => $format->name,
            ],
            'rating' => $rating,
            'breadcrumbs' => $breadcrumbs,
            'prevMonth' => $prevMonth,
            'thisMonth' => $thisMonth,
            'nextMonth' => $nextMonth,
            'ratings' => $this->model->ratings,
            'showLeadsLink' => $this->model->showLeadsLink,
            'myFormat' => $this->model->myFormat,
            'myRating' => $this->model->myRating,
            'speedName' => $this->model->speedName,
            'pokemons' => $pokemons,
            'months' => $months,
        ]]);
    }
}
