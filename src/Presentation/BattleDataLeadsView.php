<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataLeadsModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataLeadsView
{
    public function __construct(
        private BattleDataLeadsModel $model,
        private IntlFormatterFactory $formatterFactory,
        private MonthControlFormatter $monthControlFormatter,
    ) {}

    /**
     * Get data for the battle data leads page.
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
        $pokemons = [];
        foreach ($this->model->pokemons as $pokemon) {
            $pokemons[] = $pokemon->toArray($formatter);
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
            'text' => 'Leads',
        ]];

        return new JsonResponse(['data' => [
            'title' => 'Porydex - Battle Data - ' . $thisMonth['name'] . ' '
                . $format->name . ' - Leads',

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
            'speedName' => $this->model->speedName,
            'pokemons' => $pokemons,
            'months' => $months,
        ]]);
    }
}
