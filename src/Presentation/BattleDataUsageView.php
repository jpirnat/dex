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
    ) {}

    /**
     * Get data for the battle data usage page.
     */
    public function getData(): ResponseInterface
    {
        return new JsonResponse(['data' => [
            'redirect' => $this->model->redirect,

            'title' => $this->model->title,
            'format' => $this->model->format,
            'breadcrumbs' => $this->model->breadcrumbs,
            'prevMonth' => $this->model->prevMonth,
            'thisMonth' => $this->model->thisMonth,
            'nextMonth' => $this->model->nextMonth,
            'ratings' => $this->model->ratings,
            'rating' => $this->model->rating,
            'showLeadsLink' => $this->model->showLeadsLink,
            'myFormat' => $this->model->myFormat,
            'myRating' => $this->model->myRating,
            'speedName' => $this->model->speedName,
            'pokemons' => $this->model->pokemons,
            'months' => $this->model->months,
        ]]);
    }
}
