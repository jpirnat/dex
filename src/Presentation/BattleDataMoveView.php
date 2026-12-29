<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataMoveModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataMoveView
{
    public function __construct(
        private BattleDataMoveModel $model,
        private IntlFormatterFactory $formatterFactory,
        private MonthControlFormatter $monthControlFormatter,
    ) {}

    /**
     * Get data for the battle data move page.
     */
    public function getData(): ResponseInterface
    {
        $month = $this->model->month;
        $format = $this->model->format;
        $rating = $this->model->rating;
        $move = $this->model->move;

        $versionGroup = $this->model->versionGroup;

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

        // Get the Pokémon usage data.
        $pokemonData = $this->model->pokemon;
        $pokemons = [];
        foreach ($pokemonData as $pokemon) {
            $pokemons[] = [
                'icon' => $pokemon->icon,
                'identifier' => $pokemon->identifier,
                'name' => $pokemon->name,
                'pokemonPercent' => $pokemon->pokemonPercent,
                'pokemonPercentText' => $formatter->formatPercent($pokemon->pokemonPercent),
                'movePercent' => $pokemon->movePercent,
                'movePercentText' => $formatter->formatPercent($pokemon->movePercent),
                'usagePercent' => $pokemon->usagePercent,
                'usagePercentText' => $formatter->formatPercent($pokemon->usagePercent),
                'usageChange' => $pokemon->usageChange,
                'usageChangeText' => $formatter->formatChange($pokemon->usageChange),
                'baseSpeed' => $pokemon->baseSpeed,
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
            'text' => $move['name'],
        ]];

        return new JsonResponse(['data' => [
            'title' => 'Porydex - Battle Data - ' . $thisMonth['name'] . ' '
                . $format->name . ' - ' . $move['name'],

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

            'versionGroup' => [
                'identifier' => $versionGroup->identifier,
            ],
            'move' => [
                'identifier' => $move['identifier'],
                'name' => $move['name'],
                'description' => $move['description'],
            ],
            'speedName' => $this->model->speedName,
            'pokemons' => $pokemons,
        ]]);
    }
}
