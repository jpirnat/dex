<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataItemModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataItemView
{
    public function __construct(
        private BattleDataItemModel $model,
        private IntlFormatterFactory $formatterFactory,
        private MonthControlFormatter $monthControlFormatter,
    ) {}

    /**
     * Get data for the battle data item page.
     */
    public function getData(): ResponseInterface
    {
        $month = $this->model->month;
        $format = $this->model->format;
        $rating = $this->model->rating;
        $item = $this->model->item;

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
                'itemPercent' => $pokemon->itemPercent,
                'itemPercentText' => $formatter->formatPercent($pokemon->itemPercent),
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
            'text' => $item['name'],
        ]];

        return new JsonResponse(['data' => [
            'title' => 'Porydex - Battle Data - ' . $thisMonth['name'] . ' '
                . $format->name . ' - ' . $item['name'],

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
            'item' => $item,
            'speedName' => $this->model->speedName,
            'pokemons' => $pokemons,
        ]]);
    }
}
