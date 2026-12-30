<?php
declare(strict_types=1);

namespace Jp\Dex\Presentation;

use Jp\Dex\Application\Models\BattleDataAbilityModel;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;

final readonly class BattleDataAbilityView
{
    public function __construct(
        private BattleDataAbilityModel $model,
        private IntlFormatterFactory $formatterFactory,
        private MonthControlFormatter $monthControlFormatter,
    ) {}

    /**
     * Get data for the battle data ability page.
     */
    public function getData(): ResponseInterface
    {
        $month = $this->model->month;
        $format = $this->model->format;
        $rating = $this->model->rating;
        $ability = $this->model->ability;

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
            'text' => $ability['name'],
        ]];

        return new JsonResponse(['data' => [
            'title' => 'Porydex - Battle Data - ' . $thisMonth['name'] . ' '
                . $format->name . ' - ' . $ability['name'],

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
            'ability' => [
                'identifier' => $ability['identifier'],
                'name' => $ability['name'],
                'description' => $ability['description'],
            ],
            'speedName' => $this->model->speedName,
            'pokemons' => $this->model->pokemons,
        ]]);
    }
}
